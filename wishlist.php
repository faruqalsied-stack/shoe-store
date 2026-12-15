<?php $pageTitle='المفضلة'; require __DIR__.'/includes/header.php';
$ids=wishlist_ids(); $ps=$ids?product_query('p.visible=1 AND p.id IN ('.implode(',',array_map('intval',$ids)).')'):[]; ?>
<div class="container py-4"><h1>المفضلة</h1>
<?php if(!$ps): ?><div class="text-center py-5"><i class="bi bi-heart fs-1 text-muted"></i><h3>مفضلتك فارغة</h3><a href="products.php" class="btn btn-accent">تصفح المنتجات</a></div>
<?php else: ?><div class="row g-3"><?php foreach($ps as $p): ?><div class="col-6 col-md-4 col-lg-3"><?php include __DIR__.'/includes/card.php'; ?></div><?php endforeach; ?></div><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
