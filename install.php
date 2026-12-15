<?php
// مثبّت المتجر — احذف هذا الملف بعد التثبيت!
require_once __DIR__.'/includes/schema.php';
$lock=__DIR__.'/data/installed.lock'; $err=''; $done=false;
if(file_exists($lock) && !isset($_GET['force'])){ $err='المتجر مثبّت مسبقاً. احذف install.php الآن. لإعادة التثبيت احذف data/installed.lock ثم افتح ?force=1'; }
elseif($_SERVER['REQUEST_METHOD']==='POST'){
 try{
  $driver=$_POST['driver']??'sqlite';
  if($driver==='mysql'){
    $pdo=new PDO("mysql:host={$_POST['db_host']};charset=utf8mb4",$_POST['db_user'],$_POST['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `".str_replace('`','',$_POST['db_name'])."` CHARACTER SET utf8mb4");
    $pdo->exec("USE `".str_replace('`','',$_POST['db_name'])."`");
    $cfg=['driver'=>'mysql','sqlite_path'=>__DIR__.'/data/store.sqlite','mysql'=>['host'=>$_POST['db_host'],'name'=>$_POST['db_name'],'user'=>$_POST['db_user'],'pass'=>$_POST['db_pass'],'charset'=>'utf8mb4']];
  } else {
    @mkdir(__DIR__.'/data',0777,true);
    $pdo=new PDO('sqlite:'.__DIR__.'/data/store.sqlite',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $cfg=['driver'=>'sqlite','sqlite_path'=>__DIR__.'/data/store.sqlite','mysql'=>['host'=>'localhost','name'=>'shoe_store','user'=>'root','pass'=>'','charset'=>'utf8mb4']];
  }
  create_schema($pdo,$driver);
  seed_demo($pdo,trim($_POST['admin_user']),$_POST['admin_pass'],trim($_POST['control_user']),$_POST['control_pass'],trim($_POST['store_name'])?:'الخطوة');
  file_put_contents(__DIR__.'/config.local.php',"<?php\nreturn ".var_export($cfg,true).";\n");
  @mkdir(__DIR__.'/data',0777,true); file_put_contents($lock,date('c'));
  $done=true;
 }catch(Throwable $e){ $err='خطأ: '.$e->getMessage(); }
}
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>تثبيت متجر الأحذية</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head>
<body style="background:#0b0b10"><div class="container py-5" style="max-width:640px">
<div class="bg-white rounded-4 p-4"><h2 class="text-center">تثبيت متجر الأحذية</h2>
<?php if($done): ?><div class="alert alert-success"><b>تم التثبيت بنجاح!</b><br>
المتجر: <a href="index.php">/</a> — الأدمن: <a href="admin/login.php">/admin/login</a> — إعدادات الموقع: <a href="control/">/control</a><br>
<b class="text-danger">احذف install.php الآن</b> وغيّر كلمات المرور الافتراضية من اللوحتين.</div>
<?php else: if($err): ?><div class="alert alert-warning"><?=htmlspecialchars($err)?></div><?php endif; ?>
<form method="post">
<label class="form-label">اسم المتجر</label><input name="store_name" class="form-control mb-2" value="الخطوة">
<label class="form-label">قاعدة البيانات</label><select name="driver" class="form-select mb-2" onchange="document.getElementById('mysqlBox').style.display=this.value==='mysql'?'block':'none'">
<option value="mysql">MySQL (إنتاج/استضافة/XAMPP)</option><option value="sqlite">SQLite (تجربة محلية سريعة)</option></select>
<div id="mysqlBox"><div class="row g-2">
<div class="col-6"><label class="form-label">المضيف</label><input name="db_host" class="form-control" value="localhost"></div>
<div class="col-6"><label class="form-label">اسم القاعدة</label><input name="db_name" class="form-control" value="shoe_store"></div>
<div class="col-6"><label class="form-label">المستخدم</label><input name="db_user" class="form-control" value="root"></div>
<div class="col-6"><label class="form-label">كلمة مرور القاعدة</label><input type="password" name="db_pass" class="form-control"></div></div></div>
<hr><h5>حساب الأدمن (/admin/login)</h5><div class="row g-2">
<div class="col-6"><label class="form-label">اسم المستخدم</label><input name="admin_user" class="form-control" value="admin" required></div>
<div class="col-6"><label class="form-label">كلمة المرور</label><input name="admin_pass" class="form-control" value="admin12345" required></div></div>
<h5 class="mt-3">حساب إعدادات الموقع (/control)</h5><div class="row g-2">
<div class="col-6"><label class="form-label">اسم المستخدم</label><input name="control_user" class="form-control" value="control" required></div>
<div class="col-6"><label class="form-label">كلمة المرور</label><input name="control_pass" class="form-control" value="control12345" required></div></div>
<p class="text-danger small mt-2">⚠️ كلمات المرور أعلاه تجريبية — غيّرها هنا قبل التثبيت أو من اللوحتين بعده مباشرة.</p>
<button class="btn btn-accent btn-lg w-100">تثبيت مع بيانات تجريبية</button></form><?php endif; ?>
</div></div></body></html>
