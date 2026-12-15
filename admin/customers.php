<?php $pageTitle='الزبائن'; $managerOnly=true; require __DIR__.'/_layout.php'; check_csrf(); $generated='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pass=$_POST['password']?:bin2hex(random_bytes(4)); $generated=$_POST['password']?'':$pass;
 ex("INSERT INTO customers(name,phone,email,city,address,password_hash,created_at) VALUES(?,?,?,?,?,?,?)",
   [trim($_POST['name']),trim($_POST['phone']),trim($_POST['email']),trim($_POST['city']),trim($_POST['address']),password_hash($pass,PASSWORD_DEFAULT),now()]);
 flash('أُنشئ الزبون'.($generated?" — كلمة المرور المولدة (تظهر مرة واحدة): $generated":'')); redirect('customers.php');
}
$tab=$_GET['tab']??'registered'; $q=$_GET['q']??'';
$where=$tab==='registered'?"password_hash IS NOT NULL AND password_hash<>''":"(password_hash IS NULL OR password_hash='')";
$params=[]; if($q){ $where.=' AND (name LIKE ? OR phone LIKE ? OR email LIKE ?)'; $params=['%'.$q.'%','%'.$q.'%','%'.$q.'%']; }
$rows=q("SELECT c.*,COUNT(o.id) orders_count,MAX(o.created_at) last_order FROM customers c LEFT JOIN orders o ON o.customer_id=c.id WHERE $where GROUP BY c.id ORDER BY c.id DESC",$params);
?>
<h1>الزبائن</h1>
<ul class="nav nav-pills mb-3">
<li class="nav-item"><a class="nav-link <?=$tab==='registered'?'active':''?>" href="?tab=registered">حسابات مسجلة</a></li>
<li class="nav-item"><a class="nav-link <?=$tab==='guest'?'active':''?>" href="?tab=guest">عملاء بدون حساب</a></li></ul>
<p class="text-muted small">طلبات الضيف تُربط تلقائياً عند إنشاء حساب بنفس رقم الهاتف.</p>
<form method="get" class="row g-2 mb-3"><input type="hidden" name="tab" value="<?=e($tab)?>">
<div class="col-md-4"><input name="q" class="form-control" placeholder="بحث اسم/هاتف/بريد" value="<?=e($q)?>"></div>
<div class="col-md-2"><button class="btn btn-dark">بحث</button></div></form>
<div class="row g-4"><div class="col-lg-8"><div class="table-responsive bg-white rounded-4 p-2"><table class="table align-middle">
<tr><th>زبون</th><th>هاتف</th><th>مدينة</th><th>طلبات</th><th>إجمالي مشتريات</th><th>نقاط</th><th>آخر طلب</th></tr>
<?php foreach($rows as $c): ?><tr><td><b><?=e($c['name'])?></b><br><small><?=e($c['email'])?></small></td><td><?=e($c['phone'])?></td>
<td><?=e($c['city'])?></td><td><?=$c['orders_count']?></td><td><?=money($c['total_spent'])?></td><td><?=$c['points']?></td><td><?=e($c['last_order']??'—')?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7" class="text-center text-muted py-4">لا زبائن</td></tr><?php endif; ?></table></div></div>
<div class="col-lg-4"><form method="post" class="bg-white rounded-4 p-4"><?=csrf_field()?><h5>زبون جديد</h5>
<label class="form-label">الاسم *</label><input name="name" class="form-control mb-2" required>
<label class="form-label">الهاتف *</label><input name="phone" class="form-control mb-2" required>
<label class="form-label">البريد</label><input name="email" class="form-control mb-2">
<label class="form-label">المدينة</label><input name="city" class="form-control mb-2">
<label class="form-label">العنوان</label><input name="address" class="form-control mb-2">
<label class="form-label">كلمة مرور (فارغة=توليد تلقائي يظهر مرة واحدة)</label><input name="password" class="form-control mb-3">
<button class="btn btn-accent w-100">إنشاء</button></form></div></div>
<?php require __DIR__.'/_foot.php'; ?>
