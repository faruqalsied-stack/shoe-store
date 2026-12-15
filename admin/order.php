<?php $pageTitle='تفاصيل طلب'; require __DIR__.'/_layout.php'; check_csrf();
$o=q1("SELECT * FROM orders WHERE id=?",[(int)($_GET['id']??0)]); if(!$o){ echo 'الطلب غير موجود'; require __DIR__.'/_foot.php'; exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){
 ex("UPDATE orders SET status=?, admin_notes=? WHERE id=?",[$_POST['status'],trim($_POST['admin_notes']),$o['id']]);
 flash('حُدثت حالة الطلب — سيظهر التغيير للزبون في صفحة التتبع'); redirect('order.php?id='.$o['id']);
}
$items=q("SELECT * FROM order_items WHERE order_id=?",[$o['id']]);
$labels=['new'=>'جديد','confirmed'=>'مؤكد','shipped'=>'تم الشحن','completed'=>'تم التوصيل','cancelled'=>'ملغي'];
?>
<div class="d-flex justify-content-between flex-wrap"><h1>طلب <?=e($o['order_no'])?></h1>
<button class="btn btn-outline-dark rounded-pill" onclick="window.print()"><i class="bi bi-printer"></i> طباعة فاتورة</button></div>
<div class="row g-4"><div class="col-lg-7"><div class="bg-white rounded-4 p-4">
<h4>المنتجات</h4><?php foreach($items as $i): ?>
<div class="d-flex justify-content-between border-bottom py-2"><span><?=e($i['name'])?> — مقاس <?=e($i['size'])?> <?=e($i['color'])?> ×<?=$i['qty']?></span><b><?=money($i['price']*$i['qty'])?></b></div><?php endforeach; ?>
<div class="pt-2">
<div class="d-flex justify-content-between"><span>المجموع الفرعي</span><span><?=money($o['subtotal'])?></span></div>
<?php if($o['discount']>0): ?><div class="d-flex justify-content-between text-success"><span>خصم كوبون <?=e($o['coupon_code'])?></span><span>-<?=money($o['discount'])?></span></div><?php endif; ?>
<?php if($o['points_discount']>0): ?><div class="d-flex justify-content-between text-success"><span>نقاط ولاء (<?=$o['points_used']?>)</span><span>-<?=money($o['points_discount'])?></span></div><?php endif; ?>
<?php if($o['vip_discount']>0): ?><div class="d-flex justify-content-between text-success"><span>خصم VIP</span><span>-<?=money($o['vip_discount'])?></span></div><?php endif; ?>
<div class="d-flex justify-content-between"><span>التوصيل</span><span><?=money($o['delivery_fee'])?></span></div>
<div class="d-flex justify-content-between fs-5 fw-bold border-top pt-2"><span>الإجمالي</span><span><?=money($o['total'])?></span></div></div>
</div></div>
<div class="col-lg-5"><div class="bg-white rounded-4 p-4">
<h4>الزبون</h4><p><b><?=e($o['name'])?></b><br><?=e($o['phone'])?><br><?=e($o['city'])?> — <?=e($o['address'])?><br>
الدفع: <?=e($o['payment'])?><br>التاريخ: <?=e($o['created_at'])?>
<?php if($o['notes']): ?><br>ملاحظات الزبون: <?=e($o['notes'])?><?php endif; ?></p>
<a class="btn btn-success w-100 mb-3" target="_blank" href="https://wa.me/218<?=e(ltrim($o['phone'],'0'))?>?text=<?=urlencode('مرحباً '.$o['name'].'، بخصوص طلبك '.$o['order_no'])?>"><i class="bi bi-whatsapp"></i> مراسلة واتساب</a>
<form method="post"><?=csrf_field()?>
<label class="form-label">حالة الطلب</label><select name="status" class="form-select mb-2">
<?php foreach($labels as $k=>$v): ?><option value="<?=$k?>" <?=$o['status']===$k?'selected':''?>><?=$v?></option><?php endforeach; ?></select>
<label class="form-label">ملاحظات داخلية</label><textarea name="admin_notes" class="form-control mb-3"><?=e($o['admin_notes'])?></textarea>
<button class="btn btn-accent w-100">حفظ</button></form>
</div></div></div>
<?php require __DIR__.'/_foot.php'; ?>
