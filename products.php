<?php $pageTitle='كل المنتجات'; require __DIR__.'/includes/header.php';
$where=['p.visible=1']; $params=[];
if(!empty($_GET['cat'])){ $where[]='c.slug=?'; $params[]=$_GET['cat']; }
if(!empty($_GET['brand'])){ $where[]='b.slug=?'; $params[]=$_GET['brand']; }
if(!empty($_GET['offers'])) $where[]='p.old_price>p.price';
if(!empty($_GET['featured'])) $where[]='p.featured=1';
if(!empty($_GET['q'])){ $where[]='(p.name LIKE ? OR p.short_desc LIKE ?)'; $params[]='%'.$_GET['q'].'%'; $params[]='%'.$_GET['q'].'%'; }
if(isset($_GET['min'])&&$_GET['min']!==''){ $where[]='p.price>=?'; $params[]=(float)$_GET['min']; }
if(isset($_GET['max'])&&$_GET['max']!==''){ $where[]='p.price<=?'; $params[]=(float)$_GET['max']; }
if(!empty($_GET['size'])){ $where[]='EXISTS(SELECT 1 FROM variants v WHERE v.product_id=p.id AND v.size=? AND v.stock>0)'; $params[]=$_GET['size']; }
if(!empty($_GET['color'])){ $where[]='EXISTS(SELECT 1 FROM variants v WHERE v.product_id=p.id AND v.color=? AND v.stock>0)'; $params[]=$_GET['color']; }
$sorts=['popular'=>'p.sales DESC','newest'=>'p.id DESC','price_asc'=>'p.price ASC','price_desc'=>'p.price DESC','rating'=>'p.rating DESC'];
$order=$sorts[$_GET['sort']??'popular']??$sorts['popular'];
$products=product_query(implode(' AND ',$where),$params,$order);
$brands=q("SELECT * FROM brands WHERE visible=1 ORDER BY sort_order");
$sizes=q("SELECT DISTINCT size FROM variants ORDER BY size"); $colors=q("SELECT DISTINCT color FROM variants ORDER BY color");
?>
<div class="container py-4">
<h1 class="reveal in"><?=!empty($_GET['offers'])?'العروض':(!empty($_GET['q'])?'نتائج البحث: '.e($_GET['q']):'كل المنتجات')?></h1>
<div class="toolbar"><div class="d-flex flex-wrap gap-2 align-items-center">
<a class="pill <?=empty($_GET['cat'])?'active':''?>" href="products.php">الكل</a>
<?php foreach($cats as $c): ?><a class="pill <?=($_GET['cat']??'')===$c['slug']?'active':''?>" href="products.php?cat=<?=e($c['slug'])?>"><?=e($c['name'])?></a><?php endforeach; ?>
<button class="pill" data-bs-toggle="collapse" data-bs-target="#filters"><i class="bi bi-funnel"></i> فلاتر</button>
</div>
<div class="collapse <?=array_intersect(array_keys($_GET),['brand','size','color','min','max','offers'])?'show':''?>" id="filters">
<form method="get" class="row g-2 mt-2 align-items-end">
<?php if(!empty($_GET['cat'])): ?><input type="hidden" name="cat" value="<?=e($_GET['cat'])?>"><?php endif; ?>
<div class="col-6 col-md-2"><label class="form-label small">الماركة</label><select name="brand" class="form-select"><option value="">الكل</option>
<?php foreach($brands as $b): ?><option value="<?=e($b['slug'])?>" <?=($_GET['brand']??'')===$b['slug']?'selected':''?>><?=e($b['name'])?></option><?php endforeach; ?></select></div>
<div class="col-6 col-md-2"><label class="form-label small">المقاس</label><select name="size" class="form-select"><option value="">الكل</option>
<?php foreach($sizes as $s): ?><option <?=($_GET['size']??'')===$s['size']?'selected':''?>><?=e($s['size'])?></option><?php endforeach; ?></select></div>
<div class="col-6 col-md-2"><label class="form-label small">اللون</label><select name="color" class="form-select"><option value="">الكل</option>
<?php foreach($colors as $c): ?><option <?=($_GET['color']??'')===$c['color']?'selected':''?>><?=e($c['color'])?></option><?php endforeach; ?></select></div>
<div class="col-6 col-md-2"><label class="form-label small">السعر من</label><input type="number" name="min" class="form-control" value="<?=e($_GET['min']??'')?>"></div>
<div class="col-6 col-md-2"><label class="form-label small">إلى</label><input type="number" name="max" class="form-control" value="<?=e($_GET['max']??'')?>"></div>
<div class="col-6 col-md-1 form-check pt-4"><input type="checkbox" name="offers" value="1" class="form-check-input" id="off" <?=!empty($_GET['offers'])?'checked':''?>><label for="off">عروض فقط</label></div>
<div class="col-6 col-md-2"><label class="form-label small">ترتيب</label><select name="sort" class="form-select">
<?php foreach(['popular'=>'الأكثر شعبية','newest'=>'الأحدث','price_asc'=>'السعر: من الأقل','price_desc'=>'السعر: من الأعلى','rating'=>'الأعلى تقييماً'] as $k=>$v): ?>
<option value="<?=$k?>" <?=($_GET['sort']??'')===$k?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
<div class="col-12 d-flex gap-2"><button class="btn btn-accent">تطبيق الفلاتر</button><a href="products.php" class="btn btn-outline-secondary rounded-pill">مسح الفلاتر</a></div>
</form>
<div class="mt-3 bg-white rounded-4 p-3"><b>دليل المقاسات التفاعلي:</b> أدخل طول قدمك بالسم
<input type="number" step="0.1" id="sizeGuideCm" class="form-control d-inline-block" style="width:110px" placeholder="مثال 26.4">
<span id="sizeGuideOut" class="fw-bold text-danger"></span></div>
</div></div>
<p class="text-muted mt-3"><?=count($products)?> منتج</p>
<?php if(!$products): ?><div class="text-center py-5"><i class="bi bi-search fs-1 text-muted"></i><h3>لا توجد نتائج</h3><a href="products.php" class="btn btn-accent">إعادة تعيين الفلاتر</a></div>
<?php else: ?><div class="row g-3"><?php foreach($products as $p): ?><div class="col-6 col-md-4 col-lg-3"><?php include __DIR__.'/includes/card.php'; ?></div><?php endforeach; ?></div><?php endif; ?>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
