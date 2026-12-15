<?php $pageTitle='من نحن'; require __DIR__.'/includes/header.php'; ?>
<div class="container py-5" style="max-width:900px">
<h1 class="text-center">من نحن — <?=e(setting('store_name'))?></h1>
<p class="lead text-center"><?=e(setting('about_intro'))?></p>
<div class="row g-3 my-4 text-center">
<div class="col-6 col-md-3"><div class="stat-card"><div class="num">+<?=qv("SELECT COUNT(*) FROM products WHERE visible=1")?></div>منتج</div></div>
<div class="col-6 col-md-3"><div class="stat-card"><div class="num">+5000</div>عميل سعيد</div></div>
<div class="col-6 col-md-3"><div class="stat-card"><div class="num"><?=qv("SELECT COUNT(*) FROM cities WHERE visible=1")?></div>مدينة توصيل</div></div>
<div class="col-6 col-md-3"><div class="stat-card"><div class="num">4.9★</div>تقييمنا</div></div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h3>سياسة التوصيل</h3><p><?=nl2br(e(setting('about_delivery')))?></p></div>
<div class="bg-white rounded-4 p-4 mb-3"><h3>سياسة الاستبدال والإرجاع (<?=e(setting('return_days'))?> يوم)</h3><p><?=nl2br(e(setting('about_returns')))?></p></div>
<div class="bg-white rounded-4 p-4"><h3>تواصل معنا</h3>
<p><i class="bi bi-telephone"></i> <?=e(setting('phone'))?> · <i class="bi bi-envelope"></i> <?=e(setting('email'))?><br>
<i class="bi bi-geo-alt"></i> <?=e(setting('address'))?> · <i class="bi bi-clock"></i> <?=e(setting('hours'))?></p>
<?php if(setting('maps_link')): ?><a class="btn btn-accent" target="_blank" rel="noopener" href="<?=e(setting('maps_link'))?>"><i class="bi bi-geo-alt"></i> موقعنا على Google Maps</a><?php endif; ?>
<a class="btn btn-success rounded-pill" target="_blank" rel="noopener" href="https://wa.me/<?=e(preg_replace('/\D/','',setting('whatsapp')))?>"><i class="bi bi-whatsapp"></i> واتساب</a>
</div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
