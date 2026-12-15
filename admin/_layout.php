<?php require_once dirname(__DIR__).'/includes/functions.php';
if(!installed()) redirect(url('install.php'));
$admin=require_admin($managerOnly??false);
$lowStock=(int)qv("SELECT COUNT(*) FROM variants WHERE stock<=2");
$newOrders=(int)qv("SELECT COUNT(*) FROM orders WHERE status='new'");
$links=[['index.php','bi-speedometer2','لوحة المعلومات',0],['products.php','bi-box-seam','المنتجات',$lowStock],
['categories.php','bi-tags','التصنيفات',0],['brands.php','bi-award','الماركات',0],
['orders.php','bi-receipt','الطلبات',$newOrders],['customers.php','bi-people','الزبائن',0],
['abandoned.php','bi-cart-x','السلات المهجورة',0],['coupons.php','bi-ticket-perforated','أكواد الخصم',0],
['loyalty.php','bi-star','الولاء وVIP',0],['reviews.php','bi-chat-square-text','التقييمات',0],
['stock-alerts.php','bi-bell','إشعارات التوفر',0],['slides.php','bi-images','شرائح الرئيسية',0],
['banners.php','bi-megaphone','البنرات الترويجية',0],['shipping.php','bi-truck','التوصيل والمدن',0],
['settings.php','bi-gear','الإعدادات',0],['admins.php','bi-shield-lock','المشرفون',0]];
$cur=basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($pageTitle??'الأدمن')?> — <?=e(setting('store_name'))?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;800&family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
<link href="<?=url('assets/css/style.css')?>" rel="stylesheet"></head><body>
<div class="d-flex">
<aside class="admin-side p-3 d-none d-md-block" style="width:250px;flex-shrink:0">
<div class="logo text-white mb-3"><?=e(setting('store_name'))?><span>.</span></div>
<?php foreach($links as $l): if($admin['role']!=='manager' && !in_array($l[0],['index.php','products.php','orders.php'])) continue; ?>
<a href="<?=$l[0]?>" class="<?=$cur===$l[0]?'active':''?>"><i class="bi <?=$l[1]?>"></i> <?=$l[2]?>
<?php if($l[3]): ?><span class="badge bg-danger float-start"><?=$l[3]?></span><?php endif; ?></a><?php endforeach; ?>
<hr class="border-secondary"><a href="<?=url('index.php')?>"><i class="bi bi-shop"></i> عرض المتجر</a>
<a href="logout.php"><i class="bi bi-box-arrow-right"></i> تسجيل الخروج (<?=e($admin['username'])?>)</a></aside>
<div class="flex-grow-1 p-3 p-md-4" style="min-width:0">
<div class="d-md-none mb-3"><select class="form-select" onchange="location=this.value">
<?php foreach($links as $l): ?><option value="<?=$l[0]?>" <?=$cur===$l[0]?'selected':''?>><?=$l[2]?></option><?php endforeach; ?>
<option value="logout.php">تسجيل الخروج</option></select></div>
<?=flashes()?>
<?php if(setting('sound_alert')==='1' && $newOrders>0): ?>
<script>/* تنبيه صوتي لطلب جديد */try{const a=new(window.AudioContext||window.webkitAudioContext)();const o=a.createOscillator();o.frequency.value=880;o.connect(a.destination);o.start();o.stop(a.currentTime+.25)}catch(e){}</script>
<?php endif; ?>
