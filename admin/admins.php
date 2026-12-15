<?php $pageTitle='المشرفون'; $managerOnly=true; require __DIR__.'/_layout.php'; check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if($_POST['act']==='add'){ if(qv("SELECT COUNT(*) FROM admins WHERE username=?",[trim($_POST['username'])])) flash('اسم المستخدم موجود','danger');
   else { ex("INSERT INTO admins(username,password_hash,role,created_at) VALUES(?,?,?,?)",
     [trim($_POST['username']),password_hash($_POST['password'],PASSWORD_DEFAULT),$_POST['role'],now()]); flash('أُضيف المشرف'); } }
 if($_POST['act']==='pass'){ if($_POST['password']!==$_POST['confirm']) flash('كلمتا المرور غير متطابقتين','danger');
   else { ex("UPDATE admins SET password_hash=? WHERE id=?",[password_hash($_POST['password'],PASSWORD_DEFAULT),(int)$_POST['id']]); flash('غُيرت كلمة المرور'); } }
 if($_POST['act']==='delete' && (int)$_POST['id']!==$admin['id']){ ex("DELETE FROM admins WHERE id=?",[(int)$_POST['id']]); flash('حُذف المشرف'); }
 redirect('admins.php'); }
?>
<h1>المشرفون</h1>
<div class="row g-4"><div class="col-lg-7"><div class="table-responsive bg-white rounded-4 p-2"><table class="table align-middle">
<tr><th>مستخدم</th><th>الدور</th><th>تاريخ إنشاء</th><th>تغيير كلمة المرور</th><th></th></tr>
<?php foreach(q("SELECT * FROM admins ORDER BY id") as $a): ?><tr><td><b><?=e($a['username'])?></b></td>
<td><?=$a['role']==='manager'?'مدير (كامل)':'موظف (طلبات ومنتجات)'?></td><td><?=e($a['created_at'])?></td>
<td><form method="post" class="d-flex gap-1"><?=csrf_field()?><input type="hidden" name="act" value="pass"><input type="hidden" name="id" value="<?=$a['id']?>">
<input type="password" name="password" class="form-control form-control-sm" placeholder="جديدة" required>
<input type="password" name="confirm" class="form-control form-control-sm" placeholder="تأكيد" required>
<button class="btn btn-sm btn-dark">حفظ</button></form></td>
<td><?php if($a['id']!==$admin['id']): ?><form method="post" onsubmit="return confirm('حذف؟')"><?=csrf_field()?><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?=$a['id']?>"><button class="btn btn-sm btn-outline-danger">حذف</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</table></div></div>
<div class="col-lg-5"><form method="post" class="bg-white rounded-4 p-4"><?=csrf_field()?><input type="hidden" name="act" value="add"><h5>مشرف جديد</h5>
<label class="form-label">اسم المستخدم</label><input name="username" class="form-control mb-2" required>
<label class="form-label">كلمة المرور</label><input type="password" name="password" class="form-control mb-2" required>
<label class="form-label">الدور</label><select name="role" class="form-select mb-3">
<option value="manager">مدير — صلاحيات كاملة</option><option value="employee">موظف — طلبات ومنتجات فقط</option></select>
<button class="btn btn-accent w-100">إضافة</button></form></div></div>
<?php require __DIR__.'/_foot.php'; ?>
