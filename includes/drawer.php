<?php $items=cart_items(); $free=(float)setting('free_shipping_over'); $tot=cart_total(); ?>
<?php if(!$items): ?><p class="text-muted text-center py-4">سلتك فارغة</p>
<?php else: foreach($items as $i): ?>
<div class="d-flex gap-2 align-items-center mb-3">
<img src="<?=e(img_url($i['image']?:$i['p_image']))?>" width="64" height="64" class="rounded object-fit-cover">
<div class="flex-grow-1"><b><?=e($i['name'])?></b><br><small>مقاس <?=e($i['size'])?> — <?=e($i['color'])?> × <?=$i['qty']?></small><br><span class="price"><?=money($i['line'])?></span></div>
<form method="post" action="<?=url('cart-action.php')?>" data-ajax><?=csrf_field()?><input type="hidden" name="action" value="remove"><input type="hidden" name="variant_id" value="<?=$i['id']?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
</div><?php endforeach; ?>
<?php if($free>0): ?><div class="progress mb-2" style="height:10px"><div class="progress-bar bg-danger" style="width:<?=min(100,$tot/$free*100)?>%"></div></div>
<p class="small"><?=$tot>=$free?'مبروك! الشحن مجاني':'أضف '.money($free-$tot).' للحصول على شحن مجاني'?></p><?php endif; ?>
<div class="d-flex justify-content-between fw-bold fs-5"><span>المجموع الفرعي</span><span><?=money($tot)?></span></div>
<p class="small text-muted">رسوم التوصيل تُحسب عند إتمام الطلب</p>
<a href="<?=url('checkout.php')?>" class="btn btn-accent w-100 mb-2">إتمام الطلب</a>
<a href="<?=url('products.php')?>" class="btn btn-outline-dark w-100">متابعة التسوق</a>
<?php endif; ?>
