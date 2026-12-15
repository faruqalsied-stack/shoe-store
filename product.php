<?php require __DIR__.'/includes/functions.php';
if(!installed()) redirect('install.php');
$p=q1("SELECT p.*,c.name cat_name,b.name brand_name FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN brands b ON b.id=p.brand_id WHERE p.slug=? AND p.visible=1",[$_GET['slug']??'']);
if(!$p){ http_response_code(404); exit('المنتج غير موجود'); }
check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='review'){
    ex("INSERT INTO reviews(product_id,customer_id,name,rating,comment,approved,created_at) VALUES(?,?,?,?,?,0,?)",
       [$p['id'],$_SESSION['customer_id']??null,trim($_POST['name']),max(1,min(5,(int)$_POST['rating'])),trim($_POST['comment']),now()]);
    flash('شكراً! سيظهر تقييمك بعد اعتماده'); redirect('product.php?slug='.$p['slug']);
}
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='stock_alert'){
    ex("INSERT INTO stock_alerts(product_id,variant_id,name,phone,created_at) VALUES(?,?,?,?,?)",
       [$p['id'],(int)($_POST['variant_id']??0)?:null,trim($_POST['name']),trim($_POST['phone']),now()]);
    flash('سنعلمك عند توفر المنتج'); redirect('product.php?slug='.$p['slug']);
}
$pageTitle=$p['seo_title']?:$p['name'].' — '.setting('store_name'); $pageDesc=$p['seo_desc']?:$p['short_desc'];
require __DIR__.'/includes/header.php';
$vars=variants_of((int)$p['id']);
$sizes=array_values(array_unique(array_column($vars,'size'))); $colors=array_values(array_unique(array_column($vars,'color')));
$gallery=array_filter(array_merge([$p['image']],explode("\n",$p['gallery']??'')));
$reviews=q("SELECT * FROM reviews WHERE product_id=? AND approved=1 ORDER BY id DESC",[$p['id']]);
$related=product_query('p.visible=1 AND p.category_id=? AND p.id<>?',[$p['category_id'],$p['id']],'p.sales DESC','LIMIT 4');
$waBase='https://wa.me/'.preg_replace('/\D/','',setting('whatsapp')).'?text='.urlencode('مرحباً، أريد طلب: '.$p['name'].' بسعر '.money($p['price']));
?>
<div class="container py-4"><?=flashes()?>
<nav class="small text-muted mb-3"><a href="index.php">الرئيسية</a> / <a href="products.php?cat=<?=e(qv("SELECT slug FROM categories WHERE id=?",[$p['category_id']]))?>"><?=e($p['cat_name'])?></a> / <?=e($p['name'])?></nav>
<div class="row g-4">
<div class="col-lg-6"><div class="position-relative bg-white rounded-4 p-3 reveal in">
<?php if(discount_pct($p)): ?><span class="p-badge">-<?=discount_pct($p)?>%</span><?php endif; ?>
<img id="rotateImg" src="<?=e(img_url($p['image']))?>" class="w-100 rounded-4" style="height:420px;object-fit:cover;cursor:grab" alt="<?=e($p['name'])?>">
<p class="text-center text-muted small mt-2"><i class="bi bi-arrow-repeat"></i> اسحب للتدوير 360°</p>
<div class="d-flex gap-2"><?php foreach($gallery as $g): ?><img src="<?=e(img_url(trim($g)))?>" width="80" height="80" class="rounded object-fit-cover" onclick="document.getElementById('rotateImg').src=this.src"><?php endforeach; ?></div>
</div></div>
<div class="col-lg-6">
<small class="text-muted"><?=e($p['cat_name'])?> · <?=e($p['brand_name'])?> · SKU: <?=e($p['sku'])?></small>
<h1><?=e($p['name'])?></h1>
<div class="stars fs-5"><?=str_repeat('★',round($p['rating']))?><?=str_repeat('☆',5-round($p['rating']))?> <span class="text-muted">(<?=$p['rating_count']?> تقييم)</span></div>
<div class="my-3"><span class="price fs-2 variant-price"><?=money($p['price'])?></span>
<?php if($p['old_price']>$p['price']): ?><span class="old-price fs-5"><?=money($p['old_price'])?></span> <span class="badge bg-danger">وفّر <?=discount_pct($p)?>%</span><?php endif; ?></div>
<p><?=e($p['short_desc'])?></p>

<div data-variant-picker data-currency="<?=e(setting('currency'))?>" data-variants='<?=e(json_encode(array_map(fn($v)=>['id'=>(int)$v['id'],'size'=>$v['size'],'color'=>$v['color'],'stock'=>(int)$v['stock'],'price'=>(float)$v['price']],$vars)))?>'>
<div class="mb-2"><b>المقاس:</b></div><div class="d-flex flex-wrap gap-2 mb-3">
<?php foreach($sizes as $s): $has=array_filter($vars,fn($v)=>$v['size']===$s&&$v['stock']>0); ?>
<button type="button" class="size-btn" data-size="<?=e($s)?>" <?=$has?'':'disabled'?>><?=e($s)?></button><?php endforeach; ?></div>
<div class="mb-2"><b>اللون:</b></div><div class="d-flex flex-wrap gap-2 mb-3">
<?php foreach($colors as $c): ?><button type="button" class="color-btn" data-color="<?=e($c)?>"><?=e($c)?></button><?php endforeach; ?></div>
<p class="variant-stock fw-bold text-success"></p>
<form method="post" action="cart-action.php" data-ajax class="d-flex gap-2 flex-wrap align-items-center">
<?=csrf_field()?><input type="hidden" name="action" value="add"><input type="hidden" name="variant_id" value="">
<input type="number" name="qty" value="1" min="1" max="20" class="form-control" style="width:90px">
<button class="btn btn-accent btn-lg flex-grow-1"><i class="bi bi-bag-plus"></i> أضف إلى السلة</button></form>
<form method="post" action="cart-action.php" class="mt-2"><?=csrf_field()?><input type="hidden" name="action" value="buy_now"><input type="hidden" name="variant_id" value="" class="buy-variant">
<button class="btn btn-dark btn-lg w-100 rounded-pill" onclick="this.form.querySelector('.buy-variant').value=document.querySelector('[data-variant-picker] [name=variant_id]').value">اشتري الآن</button></form>
<div class="d-flex gap-2 mt-2">
<a class="btn btn-success btn-lg flex-grow-1 rounded-pill wa-order" data-base="<?=e($waBase)?>" href="<?=e($waBase)?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> اطلب عبر واتساب</a>
<form method="post" action="cart-action.php" data-ajax><?=csrf_field()?><input type="hidden" name="action" value="wish"><input type="hidden" name="product_id" value="<?=$p['id']?>">
<button class="btn btn-outline-danger btn-lg rounded-pill" title="المفضلة"><i class="bi bi-heart"></i></button></form>
<button class="btn btn-outline-secondary btn-lg rounded-pill" onclick="navigator.share?navigator.share({title:document.title,url:location.href}):(navigator.clipboard.writeText(location.href),alert('نُسخ الرابط'))" title="مشاركة"><i class="bi bi-share"></i></button>
</div></div>

<div class="row g-2 mt-4 text-center">
<div class="col-4"><div class="benefit"><i class="bi bi-patch-check"></i><div class="small">ضمان عيوب الصناعة</div></div></div>
<div class="col-4"><div class="benefit"><i class="bi bi-truck"></i><div class="small">توصيل لكل المدن</div></div></div>
<div class="col-4"><div class="benefit"><i class="bi bi-arrow-counterclockwise"></i><div class="small">إرجاع <?=e(setting('return_days'))?> يوم</div></div></div></div>

<details class="mt-4 bg-white rounded-4 p-3"><summary class="fw-bold">دليل المقاسات</summary>
<table class="table table-sm mt-2"><tr><th>المقاس</th><th>طول القدم (سم)</th></tr>
<?php foreach([[40,24.5],[41,25.2],[42,25.7],[43,26.4],[44,27.1],[45,27.8]] as $r): ?><tr><td><?=$r[0]?></td><td><?=$r[1]?></td></tr><?php endforeach; ?></table></details>

<div class="mt-4"><h4>الوصف</h4><p><?=nl2br(e($p['description']))?></p>
<?php if($p['specs']): ?><h4>المواصفات</h4><table class="table bg-white rounded">
<?php foreach(explode("\n",$p['specs']) as $line): $kv=explode(':',$line,2); if(count($kv)===2): ?><tr><th style="width:35%"><?=e(trim($kv[0]))?></th><td><?=e(trim($kv[1]))?></td></tr><?php endif; endforeach; ?></table><?php endif; ?></div>

<div class="mt-4 bg-white rounded-4 p-3"><h5>أعلمني عند التوفر</h5>
<form method="post" class="row g-2"><?=csrf_field()?><input type="hidden" name="action" value="stock_alert">
<div class="col-5"><input name="name" class="form-control" placeholder="اسمك" required></div>
<div class="col-5"><input name="phone" class="form-control" placeholder="09xxxxxxxx" pattern="09[0-9]{8}" required></div>
<div class="col-2"><button class="btn btn-dark w-100">أعلمني</button></div></form></div>
</div></div>

<section class="mt-5"><h2>تقييمات العملاء</h2>
<?php if(!$reviews): ?><p class="text-muted">لا تقييمات بعد، كن أول من يقيّم.</p><?php endif; ?>
<?php foreach($reviews as $r): ?><div class="bg-white rounded-4 p-3 mb-2"><b><?=e($r['name'])?></b> <span class="stars"><?=str_repeat('★',$r['rating'])?></span><p class="m-0"><?=e($r['comment'])?></p></div><?php endforeach; ?>
<form method="post" class="bg-white rounded-4 p-3 mt-3"><?=csrf_field()?><input type="hidden" name="action" value="review">
<h5>اكتب تقييمك</h5><div class="row g-2">
<div class="col-md-4"><input name="name" class="form-control" placeholder="اسمك" required value="<?=e(customer()['name']??'')?>"></div>
<div class="col-md-2"><select name="rating" class="form-select"><?php for($i=5;$i>=1;$i--): ?><option value="<?=$i?>"><?=$i?> نجوم</option><?php endfor; ?></select></div>
<div class="col-md-6"><input name="comment" class="form-control" placeholder="تعليقك" required></div></div>
<button class="btn btn-accent mt-3">إرسال التقييم</button> <small class="text-muted">يظهر بعد اعتماد الإدارة</small></form></section>

<?php if($related): ?><section class="mt-5"><h2 class="mb-4">منتجات ذات صلة</h2><div class="row g-3">
<?php foreach($related as $p): ?><div class="col-6 col-md-3"><?php include __DIR__.'/includes/card.php'; ?></div><?php endforeach; ?></div></section><?php endif; ?>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
