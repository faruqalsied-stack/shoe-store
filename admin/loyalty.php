<?php $pageTitle='الولاء وVIP'; $managerOnly=true; require __DIR__.'/_layout.php'; check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $keys=['loyalty_on','point_value','points_per_100','points_min_redeem','points_max_pct','vip_on',
 'vip_silver_min','vip_silver_pct','vip_gold_min','vip_gold_pct','vip_platinum_min','vip_platinum_pct'];
 foreach($keys as $k) set_setting($k, in_array($k,['loyalty_on','vip_on'])?(isset($_POST[$k])?'1':'0'):trim($_POST[$k]??''));
 flash('حُفظت إعدادات الولاء'); redirect('loyalty.php'); }
$f=function($k){return e(setting($k));};
?>
<h1>الولاء وVIP</h1>
<form method="post" class="bg-white rounded-4 p-4"><?=csrf_field()?>
<h4>النقاط</h4><div class="row g-3">
<div class="col-md-3 form-check pt-4"><input type="checkbox" name="loyalty_on" class="form-check-input" id="lo" <?=setting('loyalty_on')==='1'?'checked':''?>><label for="lo">تفعيل النقاط</label></div>
<div class="col-md-2"><label class="form-label">قيمة النقطة (<?=e(setting('currency'))?>)</label><input name="point_value" type="number" step="0.01" class="form-control" value="<?=$f('point_value')?>"></div>
<div class="col-md-2"><label class="form-label">نقاط لكل 100</label><input name="points_per_100" type="number" class="form-control" value="<?=$f('points_per_100')?>"></div>
<div class="col-md-2"><label class="form-label">حد أدنى استبدال</label><input name="points_min_redeem" type="number" class="form-control" value="<?=$f('points_min_redeem')?>"></div>
<div class="col-md-3"><label class="form-label">أقصى نسبة خصم بالنقاط %</label><input name="points_max_pct" type="number" class="form-control" value="<?=$f('points_max_pct')?>"></div></div>
<h4 class="mt-4">مستويات VIP (خصم تلقائي عند الدفع حسب إجمالي المشتريات)</h4>
<div class="form-check mb-2"><input type="checkbox" name="vip_on" class="form-check-input" id="vip" <?=setting('vip_on')==='1'?'checked':''?>><label for="vip">تفعيل VIP</label></div>
<div class="row g-3"><?php foreach(['silver'=>'فضي','gold'=>'ذهبي','platinum'=>'بلاتيني'] as $k=>$v): ?>
<div class="col-md-4"><div class="border rounded-3 p-3"><b><?=$v?></b>
<label class="form-label">حد أدنى مشتريات</label><input name="vip_<?=$k?>_min" type="number" class="form-control mb-2" value="<?=$f('vip_'.$k.'_min')?>">
<label class="form-label">نسبة الخصم %</label><input name="vip_<?=$k?>_pct" type="number" step="0.1" class="form-control" value="<?=$f('vip_'.$k.'_pct')?>"></div></div><?php endforeach; ?></div>
<button class="btn btn-accent mt-4">حفظ</button></form>
<div class="bg-white rounded-4 p-4 mt-4"><h4>أعلى الزبائن نقاطاً</h4>
<table class="table"><tr><th>زبون</th><th>نقاط</th><th>إجمالي مشتريات</th><th>المستوى</th></tr>
<?php foreach(q("SELECT * FROM customers ORDER BY points DESC LIMIT 10") as $c): [$n]=vip_tier($c); ?>
<tr><td><?=e($c['name'])?> (<?=e($c['phone'])?>)</td><td><?=$c['points']?></td><td><?=money($c['total_spent'])?></td><td><?=$n?:'—'?></td></tr><?php endforeach; ?></table></div>
<?php require __DIR__.'/_foot.php';
