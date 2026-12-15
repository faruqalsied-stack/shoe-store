<?php $pageTitle='سلة التسوق'; require __DIR__.'/includes/header.php'; $items=cart_items(); ?>
<div class="container py-4"><h1>سلة التسوق</h1><?=flashes()?>
<?php if(!$items): ?><div class="text-center py-5"><i class="bi bi-bag fs-1 text-muted"></i><h3>سلتك فارغة</h3><a href="products.php" class="btn btn-accent">ابدأ التسوق</a></div>
<?php else: ?><form method="post" action="cart-action.php"><?=csrf_field()?><input type="hidden" name="action" value="update">
<div class="bg-white rounded-4 p-3"><?php foreach($items as $i): ?>
<div class="d-flex gap-3 align-items-center border-bottom py-3 flex-wrap">
<img src="<?=e(img_url($i['image']?:$i['p_image']))?>" width="90" height="90" class="rounded object-fit-cover">
<div class="flex-grow-1"><b><?=e($i['name'])?></b><br><small class="text-muted">مقاس <?=e($i['size'])?> — <?=e($i['color'])?></small><br><span class="price"><?=money($i['unit'])?></span></div>
<input type="number" name="qty[<?=$i['id']?>]" value="<?=$i['qty']?>" min="0" max="<?=$i['stock']?>" class="form-control" style="width:90px">
<b><?=money($i['line'])?></b></div><?php endforeach; ?>
<div class="d-flex justify-content-between fs-5 fw-bold pt-3"><span>المجموع الفرعي</span><span><?=money(cart_total())?></span></div>
<p class="text-muted small">رسوم التوصيل تُحسب عند إتمام الطلب حسب المدينة</p>
<div class="d-flex gap-2 flex-wrap"><button class="btn btn-outline-dark rounded-pill">تحديث الكميات</button>
<a href="checkout.php" class="btn btn-accent">إتمام الطلب</a><a href="products.php" class="btn btn-outline-secondary rounded-pill">متابعة التسوق</a></div>
</div></form><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
