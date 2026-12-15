<?php require __DIR__.'/includes/functions.php'; if(!installed()) redirect('install.php'); check_csrf();
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $a=$_POST['action']??'';
 if($a==='register'){ $name=trim($_POST['name']);$phone=trim($_POST['phone']);$pass=$_POST['password'];
   if(!preg_match('/^09[0-9]{8}$/',$phone)) $err='رقم الهاتف بصيغة 09xxxxxxxx';
   elseif(strlen($pass)<6) $err='كلمة المرور 6 أحرف على الأقل';
   else { $ex=q1("SELECT * FROM customers WHERE phone=?",[$phone]);
     if($ex && $ex['password_hash']) $err='يوجد حساب بهذا الرقم، سجّل دخولك';
     elseif($ex){ ex("UPDATE customers SET name=?,password_hash=? WHERE id=?",[$name,password_hash($pass,PASSWORD_DEFAULT),$ex['id']]); $_SESSION['customer_id']=(int)$ex['id']; redirect('account.php'); }
     else { ex("INSERT INTO customers(name,phone,password_hash,created_at) VALUES(?,?,?,?)",[$name,$phone,password_hash($pass,PASSWORD_DEFAULT),now()]);
       $_SESSION['customer_id']=(int)db()->lastInsertId(); redirect('account.php'); } } }
 if($a==='login'){ $c=q1("SELECT * FROM customers WHERE phone=?",[trim($_POST['phone'])]);
   if($c && $c['password_hash'] && password_verify($_POST['password'],$c['password_hash'])){ $_SESSION['customer_id']=(int)$c['id']; session_regenerate_id(true); redirect('account.php'); }
   $err='بيانات الدخول غير صحيحة'; }
 if($a==='logout'){ unset($_SESSION['customer_id']); redirect('account.php'); }
 if($a==='profile' && customer()){ ex("UPDATE customers SET name=?,email=?,city=?,address=? WHERE id=?",
   [trim($_POST['name']),trim($_POST['email']),trim($_POST['city']),trim($_POST['address']),$_SESSION['customer_id']]);
   if(!empty($_POST['password'])&&strlen($_POST['password'])>=6) ex("UPDATE customers SET password_hash=? WHERE id=?",[password_hash($_POST['password'],PASSWORD_DEFAULT),$_SESSION['customer_id']]);
   flash('حُفظ ملفك'); redirect('account.php'); }
}
$pageTitle='حسابي'; require __DIR__.'/includes/header.php'; $cust=customer(); ?>
<div class="container py-4"><?=flashes()?><?php if($err): ?><div class="alert alert-danger"><?=e($err)?></div><?php endif; ?>
<?php if(!$cust): ?>
<div class="row justify-content-center"><div class="col-md-6"><div class="bg-white rounded-4 p-4">
<ul class="nav nav-tabs"><li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#loginTab">تسجيل الدخول</button></li>
<li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#regTab">حساب جديد</button></li></ul>
<div class="tab-content pt-3">
<div class="tab-pane fade show active" id="loginTab"><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="login">
<label class="form-label">رقم الهاتف</label><input name="phone" class="form-control mb-2" required pattern="09[0-9]{8}">
<label class="form-label">كلمة المرور</label><input type="password" name="password" class="form-control mb-3" required>
<button class="btn btn-accent w-100">دخول</button></form></div>
<div class="tab-pane fade" id="regTab"><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="register">
<label class="form-label">الاسم</label><input name="name" class="form-control mb-2" required>
<label class="form-label">رقم الهاتف</label><input name="phone" class="form-control mb-2" required pattern="09[0-9]{8}">
<label class="form-label">كلمة المرور (6+)</label><input type="password" name="password" class="form-control mb-3" required minlength="6">
<button class="btn btn-accent w-100">إنشاء حساب</button></form></div>
</div></div></div></div>
<?php else: [$vipName,$vipPct]=vip_tier($cust); ?>
<h1>مرحباً <?=e($cust['name'])?></h1>
<div class="row g-3 mb-4">
<div class="col-6 col-md-3"><div class="stat-card"><div class="num"><?=$cust['points']?></div>نقطة ولاء</div></div>
<div class="col-6 col-md-3"><div class="stat-card"><div class="num"><?=money($cust['total_spent'])?></div>إجمالي مشترياتك</div></div>
<div class="col-6 col-md-3"><div class="stat-card"><div class="num"><?=$vipName?:'—'?></div>مستوى VIP <?=$vipPct?"(خصم $vipPct%)":''?></div></div>
<div class="col-6 col-md-3"><div class="stat-card"><div class="num"><?=qv("SELECT COUNT(*) FROM orders WHERE customer_id=?",[$cust['id']])?></div>طلباتك</div></div></div>
<div class="row g-4"><div class="col-lg-7"><div class="bg-white rounded-4 p-4"><h4>طلباتي</h4>
<?php $orders=q("SELECT * FROM orders WHERE customer_id=? ORDER BY id DESC",[$cust['id']]);
$labels=['new'=>'جديد','confirmed'=>'مؤكد','shipped'=>'تم الشحن','completed'=>'تم التوصيل','cancelled'=>'ملغي'];
if(!$orders): ?><p class="text-muted">لا طلبات بعد</p><?php endif;
foreach($orders as $o): ?><div class="d-flex justify-content-between border-bottom py-2 flex-wrap">
<span><b><?=e($o['order_no'])?></b> — <?=e($o['created_at'])?></span><span class="badge bg-dark"><?=$labels[$o['status']]??$o['status']?></span>
<b><?=money($o['total'])?></b><a href="track.php?no=<?=e($o['order_no'])?>&phone=<?=e($o['phone'])?>">تتبع</a></div><?php endforeach; ?>
</div></div>
<div class="col-lg-5"><div class="bg-white rounded-4 p-4"><h4>ملفي الشخصي</h4>
<form method="post"><?=csrf_field()?><input type="hidden" name="action" value="profile">
<label class="form-label">الاسم</label><input name="name" class="form-control mb-2" value="<?=e($cust['name'])?>">
<label class="form-label">البريد</label><input name="email" class="form-control mb-2" value="<?=e($cust['email'])?>">
<label class="form-label">المدينة</label><input name="city" class="form-control mb-2" value="<?=e($cust['city'])?>">
<label class="form-label">العنوان</label><input name="address" class="form-control mb-2" value="<?=e($cust['address'])?>">
<label class="form-label">كلمة مرور جديدة (اختياري)</label><input type="password" name="password" class="form-control mb-3">
<button class="btn btn-accent w-100">حفظ</button></form>
<form method="post" class="mt-2"><?=csrf_field()?><input type="hidden" name="action" value="logout"><button class="btn btn-outline-danger w-100 rounded-pill">تسجيل الخروج</button></form>
</div></div></div>
<?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
