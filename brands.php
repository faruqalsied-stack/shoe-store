<?php $pageTitle='الماركات'; require __DIR__.'/includes/header.php';
$brands=q("SELECT b.*,COUNT(p.id) cnt FROM brands b LEFT JOIN products p ON p.brand_id=b.id AND p.visible=1 WHERE b.visible=1 GROUP BY b.id ORDER BY b.sort_order"); ?>
<div class="container py-4"><h1>الماركات</h1><div class="row g-3">
<?php foreach($brands as $b): ?><div class="col-6 col-md-3"><a href="products.php?brand=<?=e($b['slug'])?>" class="benefit d-block text-decoration-none text-reset reveal">
<?php if($b['logo']): ?><img src="<?=e(img_url($b['logo']))?>" height="60"><?php endif; ?>
<h3><?=e($b['name'])?></h3><span class="text-muted"><?=$b['cnt']?> منتج</span></a></div><?php endforeach; ?>
</div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
