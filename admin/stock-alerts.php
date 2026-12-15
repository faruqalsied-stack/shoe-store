<?php $pageTitle='إشعارات التوفر'; $managerOnly=true; require __DIR__.'/_layout.php'; check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){ ex("UPDATE stock_alerts SET status=? WHERE id=?",[$_POST['status'],(int)$_POST['id']]); redirect('stock-alerts.php'); }
$rows=q("SELECT s.*,p.name pname FROM stock_alerts s JOIN products p ON p.id=s.product_id ORDER BY s.id DESC");
?>
<h1>إشعارات التوفر</h1>
<div class="table-responsive bg-white rounded-4 p-2"><table class="table align-middle">
<tr><th>منتج</th><th>زبون</th><th>هاتف</th><th>حالة</th><th>تاريخ</th><th>إجراءات</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=e($r['pname'])?></td><td><?=e($r['name'])?></td><td><?=e($r['phone'])?></td>
<td><?=e($r['status']==='waiting'?'بانتظار التوفر':'تم الإعلام')?></td><td><?=e($r['created_at'])?></td>
<td class="text-nowrap"><a class="btn btn-sm btn-success" target="_blank" href="https://wa.me/218<?=e(ltrim($r['phone'],'0'))?>?text=<?=urlencode('مرحباً، المنتج الذي طلبته أصبح متوفراً في '.setting('store_name'))?>">واتساب</a>
<form method="post" class="d-inline"><?=csrf_field()?><input type="hidden" name="id" value="<?=$r['id']?>"><input type="hidden" name="status" value="notified"><button class="btn btn-sm btn-outline-dark">تم الإعلام</button></form></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">لا إشعارات</td></tr><?php endif; ?></table></div>
<?php require __DIR__.'/_foot.php';
