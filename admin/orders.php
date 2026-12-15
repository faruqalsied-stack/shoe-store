<?php $pageTitle='الطلبات'; require __DIR__.'/_layout.php'; check_csrf();
$where=['1=1']; $params=[];
if(!empty($_GET['status'])){ $where[]='status=?'; $params[]=$_GET['status']; }
if(!empty($_GET['q'])){ $where[]='(order_no LIKE ? OR name LIKE ? OR phone LIKE ?)'; $params[]='%'.$_GET['q'].'%'; $params[]='%'.$_GET['q'].'%'; $params[]='%'.$_GET['q'].'%'; }
$period=$_GET['period']??'all';
if($period==='today'){ $where[]='created_at LIKE ?'; $params[]=date('Y-m-d').'%'; }
if($period==='7'){ $where[]='created_at>=?'; $params[]=date('Y-m-d',strtotime('-7 days')); }
if($period==='30'){ $where[]='created_at>=?'; $params[]=date('Y-m-d',strtotime('-30 days')); }
if(isset($_GET['export'])){
    $ids=array_map('intval',explode(',',$_GET['ids']??''));
    $sql="SELECT * FROM orders WHERE ".implode(' AND ',$where).($ids&&$_GET['ids']?' AND id IN ('.implode(',',$ids).')':'')." ORDER BY id DESC";
    header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename=orders.csv');
    echo "\xEF\xBB\xBF"; $out=fopen('php://output','w');
    fputcsv($out,['رقم الطلب','الزبون','الهاتف','المدينة','الإجمالي','الحالة','الدفع','التاريخ']);
    foreach(q($sql,$params) as $o) fputcsv($out,[$o['order_no'],$o['name'],$o['phone'],$o['city'],$o['total'],$o['status'],$o['payment'],$o['created_at']]);
    exit;
}
$orders=q("SELECT * FROM orders WHERE ".implode(' AND ',$where)." ORDER BY id DESC",$params);
$labels=['new'=>'جديدة','confirmed'=>'مؤكدة','shipped'=>'مشحونة','completed'=>'مكتملة','cancelled'=>'ملغية'];
?>
<h1>الطلبات</h1>
<ul class="nav nav-pills mb-3"><li class="nav-item"><a class="nav-link <?=empty($_GET['status'])?'active':''?>" href="orders.php">الكل</a></li>
<?php foreach($labels as $k=>$v): ?><li class="nav-item"><a class="nav-link <?=($_GET['status']??'')===$k?'active':''?>" href="?status=<?=$k?>"><?=$v?> (<?=qv("SELECT COUNT(*) FROM orders WHERE status=?",[$k])?>)</a></li><?php endforeach; ?></ul>
<form method="get" class="row g-2 mb-3">
<div class="col-md-4"><input name="q" class="form-control" placeholder="بحث رقم/اسم/هاتف" value="<?=e($_GET['q']??'')?>"></div>
<div class="col-md-3"><select name="period" class="form-select">
<?php foreach(['all'=>'كل الفترات','today'=>'اليوم','7'=>'آخر 7 أيام','30'=>'آخر 30 يوم'] as $k=>$v): ?><option value="<?=$k?>" <?=$period===$k?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
<div class="col-md-5"><button class="btn btn-dark">بحث</button>
<a class="btn btn-outline-success" href="?<?=e(http_build_query(array_merge($_GET,['export'=>1])))?>">تصدير CSV</a>
<button type="button" class="btn btn-outline-success" onclick="const ids=[...document.querySelectorAll('[name=&quot;ids[]&quot;]:checked')].map(c=>c.value).join(',');location='?export=1&ids='+ids">تصدير المحدد</button></div></form>
<div class="table-responsive bg-white rounded-4 p-2"><table class="table align-middle">
<tr><th><input type="checkbox" onclick="document.querySelectorAll('[name=&quot;ids[]&quot;]').forEach(c=>c.checked=this.checked)"></th>
<th>رقم الطلب</th><th>الزبون</th><th>المدينة</th><th>الإجمالي</th><th>الحالة</th><th>التاريخ</th><th></th></tr>
<?php foreach($orders as $o): ?><tr><td><input type="checkbox" name="ids[]" value="<?=$o['id']?>"></td>
<td><b><?=e($o['order_no'])?></b></td><td><?=e($o['name'])?><br><small><?=e($o['phone'])?></small></td><td><?=e($o['city'])?></td>
<td><?=money($o['total'])?></td><td><span class="badge bg-<?=$o['status']==='new'?'danger':($o['status']==='cancelled'?'secondary':'success')?>"><?=$labels[$o['status']]?></span></td>
<td><?=e($o['created_at'])?></td><td><a class="btn btn-sm btn-dark" href="order.php?id=<?=$o['id']?>">التفاصيل</a></td></tr><?php endforeach; ?>
<?php if(!$orders): ?><tr><td colspan="8" class="text-center text-muted py-4">لا طلبات</td></tr><?php endif; ?>
</table></div>
<?php require __DIR__.'/_foot.php'; ?>
