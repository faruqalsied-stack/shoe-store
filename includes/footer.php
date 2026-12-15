<?php $catsF=q("SELECT * FROM categories WHERE visible=1 ORDER BY sort_order"); ?>
</main>
<footer class="site"><div class="container"><div class="row g-4">
<div class="col-md-4"><div class="logo text-white"><?=e(setting('store_name'))?><span>.</span></div>
<p class="mt-2"><?=e(setting('store_desc'))?></p>
<div class="d-flex gap-3 fs-4">
<?php foreach(['facebook'=>'bi-facebook','instagram'=>'bi-instagram','tiktok'=>'bi-tiktok','telegram_link'=>'bi-telegram'] as $k=>$ic): if(setting($k)): ?><a href="<?=e(setting($k))?>" target="_blank" rel="noopener"><i class="bi <?=$ic?>"></i></a><?php endif; endforeach; ?>
<?php if(setting('maps_link')): ?><a href="<?=e(setting('maps_link'))?>" target="_blank" rel="noopener" title="موقع المحل"><i class="bi bi-geo-alt"></i></a><?php endif; ?>
</div></div>
<div class="col-md-2"><h5 class="text-white">التصنيفات</h5><?php foreach($catsF as $c): ?><a href="<?=url('products.php?cat='.e($c['slug']))?>"><?=e($c['name'])?></a><?php endforeach; ?></div>
<div class="col-md-2"><h5 class="text-white">روابط سريعة</h5>
<a href="<?=url('products.php')?>">كل المنتجات</a><a href="<?=url('products.php?offers=1')?>">العروض</a>
<a href="<?=url('track.php')?>">تتبع طلبك</a><a href="<?=url('cart.php')?>">سلة التسوق</a><a href="<?=url('about.php')?>">من نحن</a></div>
<div class="col-md-4"><h5 class="text-white">تواصل معنا</h5>
<p><i class="bi bi-telephone"></i> <?=e(setting('phone'))?><br><i class="bi bi-envelope"></i> <?=e(setting('email'))?><br>
<i class="bi bi-geo-alt"></i> <?=e(setting('address'))?><br><i class="bi bi-clock"></i> <?=e(setting('hours'))?></p>
<p>الدفع عند الاستلام متاح لكل المدن — إرجاع خلال <?=e(setting('return_days'))?> يوم</p></div>
</div><hr class="border-secondary"><div class="text-center"><?=e(setting('copyright'))?></div></div></footer>

<div class="drawer-overlay" id="drawerOverlay"></div>
<aside class="cart-drawer" id="cartDrawer"><div class="d-flex justify-content-between align-items-center p-3 border-bottom">
<h5 class="m-0">سلة التسوق</h5><button class="btn-close" data-close-cart></button></div>
<div class="p-3 flex-grow-1 overflow-auto" id="drawerBody"><?php include __DIR__.'/drawer.php'; ?></div></aside>

<?php if(setting('whatsapp')): ?><a class="wa-float" target="_blank" rel="noopener" href="https://wa.me/<?=e(preg_replace('/\D/','',setting('whatsapp')))?>?text=<?=urlencode('مرحباً '.setting('store_name').'، أستفسر عن منتج')?>" title="واتساب"><i class="bi bi-whatsapp"></i></a><?php endif; ?>

<?php if(setting('popup_on')==='1'): ?>
<div class="modal fade" id="discountPopup" data-delay="<?=e(setting('popup_delay'))?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content text-center p-4">
<h3><?=e(setting('popup_title'))?></h3><p><?=e(setting('popup_text'))?></p>
<div class="fs-3 fw-bold text-danger border border-dashed rounded py-2"><?=e(setting('popup_coupon'))?></div>
<button class="btn btn-accent mt-3" data-bs-dismiss="modal">تسوق الآن</button></div></div></div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?=url('assets/js/app.js')?>"></script>
</body></html>
