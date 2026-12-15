<?php $pageTitle='لوحة المعلومات'; require __DIR__.'/_layout.php';
$today=date('Y-m-d'); $week=date('Y-m-d',strtotime('-7 days')); $month=date('Y-m-01');
$stat=function($label,$val,$icon,$link=''){ echo '<div class="col-6 col-lg-3"><div class="stat-card"><i class="bi '.$icon.' fs-3 text-danger"></i><div class="num">'.$val.'</div>'.$label.($link?' <a href="'.$link.'">عرض</a>':'').'</div></div>'; };
$visitsToday=(int)qv("SELECT COALESCE(SUM(cnt),0) FROM visits WHERE day=?",[$today]);
$visitsWeek=(int)qv("SELECT COALESCE(SUM(cnt),0) FROM visits WHERE day>=?",[$week]);
$ordersWeek=(int)qv("SELECT COUNT(*) FROM orders WHERE created_at>=?",[$week]);
$conv=$visitsWeek?round($ordersWeek/$visitsWeek*100,1):0;
$days=(int)($_GET['days']??7); if(!in_array($days,[7,30])) $days=7;
$chart=[]; for($i=$days-1;$i>=0;$i--){ $d=date('Y-m-d',strtotime("-$i days"));
 $chart[$d]=(float)qv("SELECT COALESCE(SUM(total),0) FROM orders WHERE created_at LIKE ? AND status<>'cancelled'",[$d.'%']); }
$max=max(1,max($chart)); $pts=''; $i=0;
foreach($chart as $d=>$v){ $x=$days>1?$i/($days-1)*560+20:300; $y=180-($v/$max*150); $pts.="$x,$y "; $i++; }
?>
<h1>لوحة المعلومات</h1>
<div class="row g-3">
<?php $stat('مبيعات اليوم',money(qv("SELECT COALESCE(SUM(total),0) FROM orders WHERE created_at LIKE ? AND status<>'cancelled'",[$today.'%'])),'bi-cash-stack');
$stat('طلبات اليوم',qv("SELECT COUNT(*) FROM orders WHERE created_at LIKE ?",[$today.'%']),'bi-receipt');
$stat('طلبات جديدة',$newOrders,'bi-bell','orders.php?status=new');
$stat('معدل التحويل الأسبوعي',$conv.'%','bi-graph-up');
$stat('إجمالي المبيعات',money(qv("SELECT COALESCE(SUM(total),0) FROM orders WHERE status<>'cancelled'")),'bi-wallet2');
$stat('كل الطلبات',qv("SELECT COUNT(*) FROM orders"),'bi-box-seam','orders.php');
$stat('المنتجات',qv("SELECT COUNT(*) FROM products"),'bi-tags','products.php');
$stat('زيارات اليوم / الأسبوع',"$visitsToday / $visitsWeek",'bi-eye');
$stat('سلات مهجورة بانتظار التذكير',qv("SELECT COUNT(*) FROM abandoned_carts WHERE status='waiting'"),'bi-cart-x','abandoned.php');
$stat('حسابات الزبائن',qv("SELECT COUNT(*) FROM customers WHERE password_hash IS NOT NULL AND password_hash<>''"),'bi-people','customers.php');
?>
</div>
<div class="row g-3 mt-2">
<div class="col-lg-7"><div class="stat-card"><div class="d-flex justify-content-between"><h5>المبيعات</h5>
<span><a href="?days=7" class="btn btn-sm <?=$days===7?'btn-dark':'btn-outline-dark'?>">7 أيام</a> <a href="?days=30" class="btn btn-sm <?=$days===30?'btn-dark':'btn-outline-dark'?>">30 يوم</a></span></div>
<svg viewBox="0 0 600 200" class="w-100"><polyline points="<?=trim($pts)?>" fill="none" stroke="#e63329" stroke-width="3"/></svg>
<small class="text-muted">أعلى يوم: <?=money($max)?></small></div></div>
<div class="col-lg-5"><div class="stat-card"><h5>طلبات حسب الحالة (هذا الشهر)</h5>
<?php foreach(['new'=>'جديد','confirmed'=>'مؤكد','shipped'=>'تم الشحن','completed'=>'تم التوصيل','cancelled'=>'ملغي'] as $k=>$v): ?>
<div class="d-flex justify-content-between border-bottom py-2"><a href="orders.php?status=<?=$k?>"><?=$v?></a><b><?=qv("SELECT COUNT(*) FROM orders WHERE status=? AND created_at>=?",[$k,$month])?></b></div><?php endforeach; ?>
<h5 class="mt-3">أكثر الصفحات زيارة (7 أيام)</h5>
<?php foreach(q("SELECT page,SUM(cnt) c FROM visits WHERE day>=? GROUP BY page ORDER BY c DESC LIMIT 5",[$week]) as $v): ?>
<div class="d-flex justify-content-between"><span><?=e($v['page'])?></span><b><?=$v['c']?></b></div><?php endforeach; ?>
</div></div>
<div class="col-lg-4"><div class="stat-card"><h5>أكثر المنتجات مبيعاً (30 يوم)</h5>
<?php foreach(q("SELECT oi.name,SUM(oi.qty) q FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE o.created_at>=? GROUP BY oi.name ORDER BY q DESC LIMIT 5",[date('Y-m-d',strtotime('-30 days'))]) as $r): ?>
<div class="d-flex justify-content-between"><span><?=e($r['name'])?></span><b><?=$r['q']?></b></div><?php endforeach; ?>
<?php if(!qv("SELECT COUNT(*) FROM order_items")): ?><p class="text-muted">لا مبيعات بعد</p><?php endif; ?></div></div>
<div class="col-lg-4"><div class="stat-card"><h5>مخزون منخفض</h5>
<?php foreach(q("SELECT v.stock,v.size,v.color,p.name,p.id FROM variants v JOIN products p ON p.id=v.product_id WHERE v.stock<=2 ORDER BY v.stock LIMIT 8") as $r): ?>
<div class="d-flex justify-content-between"><a href="product-edit.php?id=<?=$r['id']?>"><?=e($r['name'])?> <?=e($r['size'])?>/<?=e($r['color'])?></a><b class="text-danger"><?=$r['stock']?></b></div><?php endforeach; ?>
</div></div>
<div class="col-lg-4"><div class="stat-card"><h5>أحدث الطلبات</h5>
<?php foreach(q("SELECT * FROM orders ORDER BY id DESC LIMIT 6") as $o): ?>
<div class="d-flex justify-content-between"><a href="order.php?id=<?=$o['id']?>"><?=e($o['order_no'])?></a><span><?=e($o['name'])?></span><b><?=money($o['total'])?></b></div><?php endforeach; ?>
<?php if(!qv("SELECT COUNT(*) FROM orders")): ?><p class="text-muted">لا طلبات بعد</p><?php endif; ?></div></div>
</div>
<?php require __DIR__.'/_foot.php'; ?>
