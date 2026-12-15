<?php require_once dirname(__DIR__).'/includes/functions.php';
if(!installed()) redirect(url('install.php')); check_csrf(); $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!empty($_SESSION['control_pending'])){ // خطوة TOTP
   $u=q1("SELECT * FROM control_users WHERE id=?",[$_SESSION['control_pending']]);
   if($u && totp_verify($u['totp_secret']??'',$_POST['totp']??'')){
     $_SESSION['control_id']=(int)$u['id']; $_SESSION['control_last']=time(); unset($_SESSION['control_pending']);
     session_regenerate_id(true); log_login('control',$u['username'],true); redirect('index.php');
   } $err='رمز المصادقة غير صحيح'; log_login('control',$u['username']??'',false);
 } else {
   $un=trim($_POST['username']);
   if(login_locked('control',$un)) $err='تم قفل الدخول مؤقتاً بسبب محاولات فاشلة';
   else { $u=q1("SELECT * FROM control_users WHERE username=?",[$un]);
     if($u && password_verify($_POST['password'],$u['password_hash'])){
       if(!empty($_POST['remember'])) setcookie('control_remember','1',time()+(int)setting('login_remember_days','7')*86400,'/','',false,true);
       if($u['totp_secret']){ $_SESSION['control_pending']=(int)$u['id']; }
       else { $_SESSION['control_id']=(int)$u['id']; $_SESSION['control_last']=time(); session_regenerate_id(true);
              log_login('control',$un,true); redirect('index.php'); }
     } else { log_login('control',$un,false); $err='بيانات الدخول غير صحيحة'; } }
 }
}
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>إعدادات الموقع — دخول</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="<?=url('assets/css/style.css')?>" rel="stylesheet"></head>
<body style="background:#0b0b10"><div class="container py-5" style="max-width:420px">
<div class="bg-white rounded-4 p-4 mt-5"><h2 class="text-center">إعدادات الموقع</h2>
<p class="text-center text-muted"><?=e(setting('store_name'))?> — لوحة الكنترول</p>
<?php if($err): ?><div class="alert alert-danger"><?=e($err)?></div><?php endif; ?>
<?php if(isset($_GET['idle'])): ?><div class="alert alert-warning">انتهت الجلسة بسبب الخمول</div><?php endif; ?>
<form method="post"><?=csrf_field()?>
<?php if(!empty($_SESSION['control_pending'])): ?>
<label class="form-label">رمز تطبيق المصادقة (6 أرقام)</label><input name="totp" class="form-control mb-3" inputmode="numeric" required>
<button class="btn btn-accent w-100 btn-lg">تحقق</button>
<?php else: ?>
<label class="form-label">اسم المستخدم</label><input name="username" class="form-control mb-2" required>
<label class="form-label">كلمة المرور</label><input type="password" name="password" class="form-control mb-2" required>
<div class="form-check mb-3"><input type="checkbox" name="remember" class="form-check-input" id="rem"><label for="rem">تذكرني</label></div>
<button class="btn btn-accent w-100 btn-lg">تسجيل الدخول</button><?php endif; ?></form>
<a href="<?=url('index.php')?>" class="d-block text-center mt-3">← العودة للمتجر</a>
</div></div></body></html>
