<?php $pageTitle='تم استلام طلبك'; require __DIR__.'/includes/header.php';
$o=q1("SELECT * FROM orders WHERE order_no=?",[$_GET['no']??'']); ?>
<div class="container py-5 text-center" style="max-width:640px">
<i class="bi bi-check-circle-fill text-success" style="font-size:5rem"></i>
<h1>تم استلام طلبك بنجاح!</h1>
<?php if($o): ?><p class="lead">رقم طلبك: <b class="text-danger"><?=e($o['order_no'])?></b><br>
الإجمالي: <b><?=money($o['total'])?></b> — الدفع: <?=e($o['payment'])?></p>
<p class="text-muted">سيتواصل معك فريقنا على <?=e($o['phone'])?> لتأكيد الطلب قبل الشحن.</p>
<a href="track.php?no=<?=e($o['order_no'])?>&phone=<?=e($o['phone'])?>" class="btn btn-accent btn-lg">تتبع طلبك</a>
<?php endif; ?> <a href="products.php" class="btn btn-outline-dark btn-lg rounded-pill">متابعة التسوق</a>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
