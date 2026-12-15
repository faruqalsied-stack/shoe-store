<?php $pageTitle='السلات المهجورة'; $managerOnly=true; require __DIR__.'/_layout.php'; check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){ ex("UPDATE abandoned_carts SET status=? WHERE id=?",[$_POST['status'],(int)$_POST['id']]); redirect('abandoned.php'); }
$labels=['waiting'=>'بانتظار التذكير','reminded'=>'تم التذكير','converted'=>'تم التحويل لطلب','ignored'=>'مهملة'];
$where='1=1'; $params=[];
if(!empty($_GET['status'])){ $where='status=?'; $params[]=$_GET['status']; }
if(!empty($_GET['q'])){ $where.=' AND (name LIKE ? OR phone LIKE ?)'; $params[]='%'.$_GET['q'].'%'; $params[]='%'.$_GET['q'].'%'; }
$rows=q("SELECT * FROM abandoned_carts WHERE $where ORDER BY id DESC",$params);
?>
<h1>السلات المهجورة</h1><p class="text-muted">زبائن أدخلوا رقمهم عند إتمام الطلب ولم يكملوا — تواصل معهم واتساب لاسترداد البيع.</p>
<form method="get" class="row g-2 mb-3"><div class="col-md-3"><input name="q" class="form-control" placeholder="بحث" value="<?=e($_GET['q']??'')?>"></div>
<div class="col-md-3"><select name="status" class="form-select"><option value="">كل الحالات</option>
<?php foreach($labels as $k=>$v): ?><option value="<?=$k?>" <?=($_GET['status']??'')===$k?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><button class="btn btn-dark">بحث</button></div></form>
<div class="table-responsive bg-white rounded-4 p-2"><table class="table align-middle">
<tr><th>زبون</th><th>هاتف</th><th>السلة</th><th>القيمة</th><th>الحالة</th><th>التاريخ</th><th>إجراءات</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['items'])?></td>
<td><?=money($r['value'])?></td><td><span class="badge bg-<?=$r['status']==='waiting'?'warning text-dark':'secondary'?>"><?=$labels[$r['status']]?></span></td><td><?=e($r['created_at'])?></td>
<td class="text-nowrap"><a class="btn btn-sm btn-success" target="_blank" href="https://wa.me/218<?=e(ltrim($r['phone'],'0'))?>?text=<?=urlencode('مرحباً، لاحظنا أنك لم تكمل طلبك في '.setting('store_name').' — هل نساعدك؟')?>"><i class="bi bi-whatsapp"></i> استرداد</a>
<?php foreach(['reminded'=>'تم التذكير','converted'=>'تحويل','ignored'=>'تجاهل'] as $k=>$v): ?>
<form method="post" class="d-inline"><?=csrf_field()?><input type="hidden" name="id" value="<?=$r['id']?>"><input type="hidden" name="status" value="<?=$k?>"><button class="btn btn-sm btn-outline-dark"><?=$v?></button></form><?php endforeach; ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7" class="text-center text-muted py-4">لا سلات مهجورة</td></tr><?php endif; ?></table></div>
<?php require __DIR__.'/_foot.php'; ?>
