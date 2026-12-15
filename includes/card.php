<?php // بطاقة منتج — $p مطلوب
$wish=in_array((int)$p['id'],wishlist_ids()); $firstVar=q1("SELECT * FROM variants WHERE product_id=? AND stock>0 ORDER BY size LIMIT 1",[$p['id']]); ?>
<div class="p-card reveal"><div class="imgwrap">
<?php if(discount_pct($p)): ?><span class="p-badge">-<?=discount_pct($p)?>%</span><?php endif; ?>
<?php if($p['is_new']): ?><span class="p-badge alt">جديد</span><?php elseif($p['featured']): ?><span class="p-badge alt">الأكثر مبيعاً</span><?php endif; ?>
<form method="post" action="<?=url('cart-action.php')?>" data-ajax><?=csrf_field()?><input type="hidden" name="action" value="wish"><input type="hidden" name="product_id" value="<?=$p['id']?>">
<button class="wish-btn <?=$wish?'active':''?>" title="المفضلة"><i class="bi bi-heart<?=$wish?'-fill':''?>"></i></button></form>
<a href="<?=url('product.php?slug='.e($p['slug']))?>"><img src="<?=e(img_url($p['image']))?>" alt="<?=e($p['name'])?>" loading="lazy"></a></div>
<div class="p-3">
<small class="text-muted"><?=e($p['cat_name']??'')?> · <?=e($p['brand_name']??'')?></small>
<a class="d-block fw-bold text-decoration-none text-reset" href="<?=url('product.php?slug='.e($p['slug']))?>"><?=e($p['name'])?></a>
<div class="stars"><?=str_repeat('★',round($p['rating']))?><?=str_repeat('☆',5-round($p['rating']))?> <span class="text-muted">(<?=$p['rating_count']?>)</span></div>
<div class="my-1"><span class="price"><?=money($p['price'])?></span> <?php if($p['old_price']>$p['price']): ?><span class="old-price"><?=money($p['old_price'])?></span><?php endif; ?></div>
<div class="d-flex gap-2">
<?php if($firstVar): ?><form method="post" action="<?=url('cart-action.php')?>" data-ajax class="flex-grow-1"><?=csrf_field()?><input type="hidden" name="action" value="add"><input type="hidden" name="variant_id" value="<?=$firstVar['id']?>"><button class="btn btn-accent w-100 btn-sm py-2"><i class="bi bi-bag-plus"></i> أضف للسلة</button></form>
<?php else: ?><button class="btn btn-secondary w-100 btn-sm py-2" disabled>نافد</button><?php endif; ?>
<button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#quick<?=$p['id']?>" title="عرض سريع"><i class="bi bi-eye"></i></button>
</div></div></div>
<div class="modal fade" id="quick<?=$p['id']?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body">
<button class="btn-close float-start" data-bs-dismiss="modal"></button>
<img src="<?=e(img_url($p['image']))?>" class="w-100 rounded mb-3" style="height:240px;object-fit:cover">
<h5><?=e($p['name'])?></h5><p class="text-muted"><?=e($p['short_desc'])?></p>
<div class="price mb-3"><?=money($p['price'])?></div>
<a href="<?=url('product.php?slug='.e($p['slug']))?>" class="btn btn-accent w-100">اختر المقاس واللون</a>
</div></div></div></div>
