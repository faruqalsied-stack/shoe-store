<?php $pageTitle='التقييمات'; $managerOnly=true; require __DIR__.'/_layout.php'; check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if($_POST['act']==='approve') ex("UPDATE reviews SET approved=1 WHERE id=?",[(int)$_POST['id']]);
 if($_POST['act']==='hide') ex("UPDATE reviews SET approved=0 WHERE id=?",[(int)$_POST['id']]);
 if($_POST['act']==='delete') ex("DELETE FROM reviews WHERE id=?",[(int)$_POST['id']]);
 redirect('reviews.php?tab='.($_GET['tab']??'pending')); }
$tab=$_GET['tab']??'pending';
$where=$tab==='pending'?'r.approved=0':($tab==='approved'?'r.approved=1':'1=1');
$rows=q("SELECT r.*,p.name pname FROM reviews r JOIN products p ON p.id=r.product_id WHERE $where ORDER BY r.id DESC");
?>
<h1>التقييمات</h1><p class="text-muted">تظهر في صفحة المنتج بعد الاعتماد فقط.</p>
<ul class="nav nav-pills mb-3"><?php foreach(['pending'=>'بانتظار الاعتماد','approved'=>'معتمدة','all'=>'الكل'] as $k=>$v): ?>
<li class="nav-item"><a class="nav-link <?=$tab===$k?'active':''?>" href="?tab=<?=$k?>"><?=$v?></a></li><?php endforeach; ?></ul>
<div class="table-responsive bg-white rounded-4 p-2"><table class="table align-middle">
<tr><th>منتج</th><th>زبون</th><th>تقييم</th><th>تعليق</th><th>تاريخ</th><th>إجراءات</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=e($r['pname'])?></td><td><?=e($r['name'])?></td>
<td class="stars"><?=str_repeat('★',$r['rating'])?></td><td><?=e($r['comment'])?></td><td><?=e($r['created_at'])?></td>
<td class="text-nowrap"><?php foreach($r['approved']?[['hide','إخفاء','warning'],['delete','حذف','danger']]:[['approve','اعتماد','success'],['delete','حذف','danger']] as $b): ?>
<form method="post" class="d-inline"><?=csrf_field()?><input type="hidden" name="id" value="<?=$r['id']?>"><input type="hidden" name="act" value="<?=$b[0]?>"><button class="btn btn-sm btn-outline-<?=$b[2]?>"><?=$b[1]?></button></form><?php endforeach; ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">لا تقييمات</td></tr><?php endif; ?></table></div>
<?php require __DIR__.'/_foot.php';
