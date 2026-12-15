<?php require __DIR__.'/includes/header.php';
$slides=q("SELECT * FROM hero_slides WHERE visible=1 ORDER BY sort_order");
$banners=q("SELECT * FROM banners WHERE visible=1 ORDER BY sort_order");
$count=max(1,(int)setting('sec_count','8'));
$heroP=product_query('p.visible=1 AND p.featured=1',[],'p.sales DESC','LIMIT 1')[0] ?? product_query()[0] ?? null;
function section_products(string $title,string $where,string $order,$count,$link){ if(!$where) return;
 $ps=product_query($where,[],$order,"LIMIT $count"); if(!$ps) return; ?>
<section class="container py-5"><div class="d-flex justify-content-between align-items-end mb-4 reveal">
<h2 class="m-0"><?=$title?></h2><a href="<?=$link?>" class="text-danger fw-bold text-decoration-none">عرض الكل ←</a></div>
<div class="row g-3"><?php foreach($ps as $p): ?><div class="col-6 col-md-4 col-lg-3"><?php include __DIR__.'/includes/card.php'; ?></div><?php endforeach; ?></div></section>
<?php } ?>

<?php if(setting('intro_on')==='1'): ?>
<section class="intro"><div class="bg-logo"><?php if(setting('intro_logo')): ?><img src="<?=e(img_url(setting('intro_logo')))?>" style="opacity:<?=((int)setting('intro_opacity','18'))/100?>"><?php endif; ?></div>
<div class="container text-center position-relative reveal in">
<span class="hero-badge"><?=e(setting('intro_badge'))?></span>
<h1 style="font-size:clamp(3rem,9vw,6.5rem)"><?=e(setting('intro_title')?:setting('store_name'))?></h1>
<p class="lead mx-auto" style="max-width:640px"><?=e(setting('intro_desc')?:setting('store_desc'))?></p>
<a href="<?=e(setting('intro_link'))?>" class="btn btn-accent btn-lg mt-3"><?=e(setting('intro_btn'))?></a>
<div class="scroll-hint mt-5"><i class="bi bi-chevron-down fs-3"></i></div>
</div></section>
<?php endif; ?>

<section class="hero"><div class="container"><div class="row align-items-center g-5">
<div class="col-lg-6 reveal in">
<span class="hero-badge">🔥 تشكيلة الموسم — دفع عند الاستلام</span>
<h1>خطوتك القادمة<br><span class="grad-text">تبدأ من هنا</span></h1>
<p class="lead text-light-emphasis">أحذية رياضية وكلاسيكية للرجال والنساء والأطفال، توصيل لكل المدن وإرجاع خلال <?=e(setting('return_days'))?> يوم.</p>
<div class="d-flex gap-2 flex-wrap my-4">
<a href="products.php" class="btn btn-accent btn-lg">تسوق الآن</a>
<a href="products.php?offers=1" class="btn btn-outline-light btn-lg rounded-pill">شاهد العروض</a></div>
<div class="d-flex align-items-center gap-2"><span class="small">إضاءة:</span>
<?php foreach(['#e63329','#ff7a1a','#0ea5e9','#8b5cf6','#16a34a'] as $i=>$g): ?><button class="colorway <?=$i===0?'active':''?>" data-glow="<?=$g?>" style="background:<?=$g?>"></button><?php endforeach; ?></div>
<div class="row text-center mt-5 g-2">
<div class="col-4"><div class="fs-3 fw-bold">+<?=qv("SELECT COUNT(*) FROM products WHERE visible=1")?></div><small>منتج</small></div>
<div class="col-4"><div class="fs-3 fw-bold">+<?=qv("SELECT COUNT(*) FROM cities WHERE visible=1")?></div><small>مدينة توصيل</small></div>
<div class="col-4"><div class="fs-3 fw-bold">4.9★</div><small>تقييم الزبائن</small></div></div>
</div>
<div class="col-lg-6"><div class="shoe-stage">
<div class="ring" style="width:420px;height:420px"></div><div class="ring" style="width:520px;height:520px;animation-direction:reverse"></div>
<span class="chip" style="top:8%;inset-inline-start:6%">شحن مجاني فوق <?=money(setting('free_shipping_over'))?></span>
<span class="chip" style="bottom:10%;inset-inline-end:4%;animation-delay:1.2s">إرجاع <?=e(setting('return_days'))?> يوم</span>
<?php if($heroP): ?><div class="shoe-card" id="shoeCard"><a href="product.php?slug=<?=e($heroP['slug'])?>"><img src="<?=e(img_url($heroP['image']))?>" alt="<?=e($heroP['name'])?>"></a></div><?php endif; ?>
</div></div></div></div></section>
<div class="marquee"><div><?=str_repeat(' &nbsp;✦&nbsp; دفع عند الاستلام &nbsp;✦&nbsp; توصيل لكل المدن &nbsp;✦&nbsp; منتجات أصلية &nbsp;✦&nbsp; إرجاع '.e(setting('return_days')).' يوم',4)?></div></div>

<?php if($slides): ?>
<section class="container py-5"><div id="heroCarousel" class="carousel slide reveal" data-bs-ride="carousel"><div class="carousel-inner rounded-4 overflow-hidden">
<?php foreach($slides as $i=>$s): ?><div class="carousel-item <?=$i===0?'active':''?> position-relative">
<img src="<?=e(img_url($s['image']))?>" class="d-block w-100" style="height:380px;object-fit:cover">
<div class="position-absolute bottom-0 p-4 text-white" style="background:linear-gradient(transparent,rgba(0,0,0,.8));inset-inline:0">
<h2><?=e($s['title'])?></h2><p><?=e($s['subtitle'])?></p><a href="<?=e($s['btn_link'])?>" class="btn btn-accent"><?=e($s['btn_text'])?></a></div></div><?php endforeach; ?>
</div><button class="carousel-control-prev" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
<button class="carousel-control-next" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button></div></section>
<?php endif; ?>

<section class="container pb-2"><div class="row g-3">
<?php foreach([['bi-truck','شحن مجاني','للطلبات فوق '.money(setting('free_shipping_over'))],['bi-patch-check','منتجات أصلية','بضمان المتجر ضد عيوب الصناعة'],['bi-arrow-counterclockwise','إرجاع سهل','خلال '.setting('return_days').' يوم بحالة أصلية'],['bi-shield-lock','دفع آمن','عند الاستلام أو بالبطاقة']] as $b): ?>
<div class="col-6 col-lg-3 reveal"><div class="benefit"><i class="bi <?=$b[0]?>"></i><h6 class="mt-2"><?=$b[1]?></h6><small class="text-muted"><?=e($b[2])?></small></div></div><?php endforeach; ?>
</div></section>

<?php if(setting('sec_categories')==='1'): ?>
<section class="collections mt-5"><div class="container">
<h2 class="mb-1 reveal">المجموعات</h2><p class="text-light-emphasis mb-4">مرّر لاستكشاف تشكيلاتنا</p>
<div class="hscroll row"><?php foreach($cats as $c): $cp=product_query('p.visible=1 AND p.category_id=?',[$c['id']],'p.sales DESC','LIMIT 1')[0]??null; ?>
<div class="col-12 col-md-6 col-lg-4 col-card-wrap"><a class="col-card reveal" href="products.php?cat=<?=e($c['slug'])?>">
<img src="<?=e(img_url($c['image']?:($cp['image']??null)))?>"><div class="cap"><h3><?=e($c['name'])?></h3>
<span><?=qv("SELECT COUNT(*) FROM products WHERE category_id=? AND visible=1",[$c['id']])?> منتج ←</span></div></a></div><?php endforeach; ?>
</div></div></section>
<?php endif; ?>

<?php if(setting('sec_bestsellers')==='1') section_products('الأكثر مبيعاً','p.visible=1','p.sales DESC',$count,'products.php?sort=popular'); ?>
<?php if(setting('sec_offers')==='1') section_products('عروض خاصة','p.visible=1 AND p.old_price>p.price','(p.old_price-p.price) DESC',$count,'products.php?offers=1'); ?>
<?php if(setting('sec_featured')==='1') section_products('مميزة لك','p.visible=1 AND p.featured=1','p.sort_order',$count,'products.php?featured=1'); ?>
<?php if(setting('sec_new')==='1') section_products('وصل حديثاً','p.visible=1 AND p.is_new=1','p.id DESC',$count,'products.php?sort=newest'); ?>

<?php if(setting('sec_banners')==='1' && $banners): ?><section class="container py-3"><div class="row g-3">
<?php foreach($banners as $b): ?><div class="col-12"><div class="position-relative rounded-4 overflow-hidden reveal">
<img src="<?=e(img_url($b['image']))?>" class="w-100" style="height:260px;object-fit:cover">
<div class="position-absolute bottom-0 p-4 text-white" style="background:linear-gradient(transparent,rgba(0,0,0,.85));inset-inline:0">
<h3><?=e($b['title'])?></h3><p><?=e($b['subtitle'])?></p><a href="<?=e($b['btn_link'])?>" class="btn btn-accent"><?=e($b['btn_text'])?></a></div></div></div><?php endforeach; ?>
</div></section><?php endif; ?>

<?php if(setting('sec_brands')==='1'): $brands=q("SELECT * FROM brands WHERE visible=1 ORDER BY sort_order"); ?>
<section class="container py-5 text-center"><h2 class="mb-4 reveal">ماركاتنا</h2><div class="d-flex flex-wrap justify-content-center gap-3">
<?php foreach($brands as $b): ?><a class="pill fs-5 px-4 py-2" href="products.php?brand=<?=e($b['slug'])?>"><?=e($b['name'])?></a><?php endforeach; ?>
</div></section><?php endif; ?>

<?php if(setting('sec_why')==='1'): ?>
<section class="container py-4"><h2 class="text-center mb-4 reveal">لماذا <?=e(setting('store_name'))?>؟</h2><div class="row g-3">
<?php foreach([['bi-gem','جودة أصلية 100%','خامات مختارة بعناية وضمان ضد عيوب الصناعة'],['bi-truck','توصيل 24-72 ساعة','لكل المدن مع الدفع عند الاستلام'],['bi-headset','دعم عبر الهاتف وواتساب','في أوقات العمل '.setting('hours')],['bi-arrow-repeat','استبدال المقاس','تبديل سهل خلال '.setting('return_days').' يوم']] as $w): ?>
<div class="col-6 col-lg-3 reveal"><div class="benefit"><i class="bi <?=$w[0]?>"></i><h6 class="mt-2"><?=$w[1]?></h6><small class="text-muted"><?=e($w[2])?></small></div></div><?php endforeach; ?>
</div></section><?php endif; ?>

<?php if(setting('sec_testimonials')==='1'): $ts=q("SELECT * FROM testimonials WHERE visible=1 ORDER BY sort_order"); if($ts): ?>
<section class="container py-5"><h2 class="text-center mb-4 reveal">آراء زبائننا</h2><div class="row g-3">
<?php foreach($ts as $t): ?><div class="col-md-4 reveal"><div class="benefit text-start"><div class="stars fs-5"><?=str_repeat('★',$t['rating'])?></div>
<p>“<?=e($t['text'])?>”</p><b><?=e($t['name'])?></b></div></div><?php endforeach; ?></div></section><?php endif; endif; ?>

<?php $faqs=q("SELECT * FROM faqs WHERE visible=1 ORDER BY sort_order"); if($faqs): ?>
<section class="container py-4" style="max-width:820px"><h2 class="text-center mb-4 reveal">أسئلة شائعة</h2>
<div class="accordion" id="faqAcc"><?php foreach($faqs as $i=>$f): ?>
<div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button <?=$i?'collapsed':''?>" data-bs-toggle="collapse" data-bs-target="#faq<?=$i?>"><?=e($f['question'])?></button></h3>
<div id="faq<?=$i?>" class="accordion-collapse collapse <?=$i?'':'show'?>" data-bs-parent="#faqAcc"><div class="accordion-body"><?=e($f['answer'])?></div></div></div>
<?php endforeach; ?></div></section><?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
