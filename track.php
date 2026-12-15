<?php $pageTitle='تتبع طلبك'; require __DIR__.'/includes/header.php';
$o=null; if(!empty($_GET['no'])&&!empty($_GET['phone']))
$o=q1("SELECT * FROM orders WHERE order_no=? AND phone=?",[trim($_GET['no']),trim($_GET['phone'])]);
$steps=['new'=>'جديد','confirmed'=>'مؤكد','shipped'=>'تم الشحن','completed'=>'تم التوصيل'];
$idx=$o?array_search($o['status'],array_keys($steps)):false; ?>
<div class="container py-5" style="max-width:760px"><h1 class="text-center">تتبع طلبك</h1>
<form method="get" class="bg-white rounded-4 p-4 row g-2">
<div class="col-md-5"><input name="no" class="form-control" placeholder="رقم الطلب STP-123456" required value="<?=e($_GET['no']??'')?>"></div>
<div class="col-md-5"><input name="phone" class="form-control" placeholder="رقم الهاتف" required value="<?=e($_GET['phone']??'')?>"></div>
<div class="col-md-2"><button class="btn btn-accent w-100">تتبع</button></div></form>
<?php if(isset($_GET['no'])&&!$o): ?><div class="alert alert-danger mt-3">لم نجد طلباً بهذا الرقم والهاتف</div><?php endif; ?>
<?php if($o): ?><div class="bg-white rounded-4 p-4 mt-3">
<h4>طلب <?=e($o['order_no'])?></h4>
<?php if($o['status']==='cancelled'): ?><div class="alert alert-danger">هذا الطلب ملغي</div>
<?php else: ?><div class="timeline"><?php $i=0; foreach($steps as $k=>$label): ?>
<div class="step <?=$i<=$idx?'done':''?>"><div class="dot"><i class="bi bi-<?=$i<=$idx?'check':'circle'?>"></i></div><small><?=$label?></small></div><?php $i++; endforeach; ?></div><?php endif; ?>
<?php foreach(q("SELECT * FROM order_items WHERE order_id=?",[$o['id']]) as $i): ?>
<div class="d-flex justify-content-between border-bottom py-2"><span><?=e($i['name'])?> مقاس <?=e($i['size'])?> ×<?=$i['qty']?></span><b><?=money($i['price']*$i['qty'])?></b></div><?php endforeach; ?>
<div class="d-flex justify-content-between fw-bold pt-2"><span>الإجمالي (شامل التوصيل)</span><span><?=money($o['total'])?></span></div>
<p class="text-muted small">المدينة: <?=e($o['city'])?> — الدفع: <?=e($o['payment'])?> — تاريخ الطلب: <?=e($o['created_at'])?></p>
</div><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
