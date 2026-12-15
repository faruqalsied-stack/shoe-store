<?php require_once dirname(__DIR__).'/includes/functions.php';
if(!installed()) redirect(url('install.php')); check_csrf(); $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $u=trim($_POST['username']);
 if(login_locked('admin',$u)) $err='تم قفل الدخول مؤقتاً بسبب محاولات فاشلة، حاول لاحقاً';
 else { $a=q1("SELECT * FROM admins WHERE username=?",[$u]);
  if($a && password_verify($_POST['password'],$a['password_hash'])){
    $_SESSION['admin_id']=(int)$a['id']; $_SESSION['admin_last']=time(); session_regenerate_id(true);
    log_login('admin',$u,true);
    if(!empty($_POST['remember'])) setcookie('admin_remember','1',time()+(int)setting('login_remember_days','7')*86400,'/','',false,true);
    redirect('index.php');
  } log_login('admin',$u,false); $err='بيانات الدخول غير صحيحة'; }
}
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>دخول الأدمن</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="<?=url('assets/css/style.css')?>" rel="stylesheet"></head>
<body style="background:#0b0b10"><div class="container py-5" style="max-width:420px">
<div class="bg-white rounded-4 p-4 mt-5"><h2 class="text-center">لوحة الأدمن</h2><p class="text-center text-muted"><?=e(setting('store_name'))?></p>
<?php if($err): ?><div class="alert alert-danger"><?=e($err)?></div><?php endif; ?>
<?php if(isset($_GET['idle'])): ?><div class="alert alert-warning">انتهت الجلسة بسبب الخمول</div><?php endif; ?>
<form method="post"><?=csrf_field()?>
<label class="form-label">اسم المستخدم</label><input name="username" class="form-control mb-2" required>
<label class="form-label">كلمة المرور</label><input type="password" name="password" class="form-control mb-2" required>
<div class="form-check mb-3"><input type="checkbox" name="remember" class="form-check-input" id="rem"><label for="rem">تذكرني</label></div>
<button class="btn btn-accent w-100 btn-lg">تسجيل الدخول</button></form>
<a href="<?=url('index.php')?>" class="d-block text-center mt-3">← العودة للمتجر</a>
</div></div></body></html>
