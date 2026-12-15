<?php
require_once __DIR__.'/functions.php';
if(!installed()){ header('Location: '.url('install.php')); exit; }
maintenance_guard(); track_visit();
$pageTitle = $pageTitle ?? setting('seo_title'); $pageDesc = $pageDesc ?? setting('seo_desc');
$cats = q("SELECT * FROM categories WHERE visible=1 ORDER BY sort_order");
$topbar = str_replace(['{free_shipping}','{store}'],[money(setting('free_shipping_over')),setting('store_name')],setting('topbar_text'));
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($pageTitle)?></title><meta name="description" content="<?=e($pageDesc)?>">
<meta name="keywords" content="<?=e(setting('seo_keywords'))?>">
<meta property="og:title" content="<?=e($pageTitle)?>"><meta property="og:description" content="<?=e($pageDesc)?>">
<?php if(setting('og_image')): ?><meta property="og:image" content="<?=e(setting('og_image'))?>"><?php endif; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;800;900&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
<link href="<?=url('assets/css/style.css')?>" rel="stylesheet">
<?php
$themes=['paper'=>['#f7f5f1','#14141c','#e63329','#ff7a1a'],'dark'=>['#0b0b10','#f7f5f1','#e63329','#ff7a1a'],'sand'=>['#f3ead9','#2a2118','#b45309','#f59e0b'],'mint'=>['#eef7f2','#12332a','#059669','#34d399'],'sky'=>['#eef4fb','#12263d','#2563eb','#38bdf8'],'rose'=>['#fbf0f2','#3d1220','#e11d48','#fb7185'],'violet'=>['#f3f0fb','#24123d','#7c3aed','#c084fc'],'graphite'=>['#1c1c22','#f2f2f5','#f59e0b','#fbbf24']];
$th=$themes[setting('theme_preset','paper')]??$themes['paper']; $glow=setting('glow_color','#e63329'); ?>
<style>:root{--paper:<?=$th[0]?>;--ink:<?=$th[1]?>;--accent:<?=$th[2]?>;--accent2:<?=$th[3]?>;--glow:<?=e($glow)?>}</style>

<?php if(setting('ga_id')): ?><script async src="https://www.googletagmanager.com/gtag/js?id=<?=e(setting('ga_id'))?>"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?=e(setting('ga_id'))?>')</script><?php endif; ?>
<?php if(setting('meta_pixel')): ?><script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?=e(setting('meta_pixel'))?>');fbq('track','PageView')</script><?php endif; ?>
<?php if(setting('tiktok_pixel')): ?><script>!function(w,d,t){w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.load=function(id){var s=d.createElement('script');s.async=!0;s.src='https://analytics.tiktok.com/i18n/pixel/events.js?sdkid='+id;d.head.appendChild(s)};ttq.load('<?=e(setting('tiktok_pixel'))?>');ttq.page()}(window,document,'ttq')</script><?php endif; ?>
<?=setting('custom_head') /* كود مخصص من إعدادات المدير فقط */?>
</head><body>
<?php if(setting('topbar_show')==='1'): ?><div class="topbar"><?=e($topbar)?></div><?php endif; ?>
<header class="site"><div class="container d-flex align-items-center gap-2 py-1 flex-nowrap">
<a class="logo" href="<?=url('index.php')?>"><?php if(setting('logo')): ?><img src="<?=e(img_url(setting('logo')))?>" height="40" alt=""><?php endif; ?> <?=e(setting('store_name'))?><span>.</span></a>
<nav class="d-none d-lg-flex gap-3 mx-3 flex-wrap main-nav">
<a class="nav-link" href="<?=url('index.php')?>">الرئيسية</a>
<a class="nav-link" href="<?=url('products.php')?>">جميع المنتجات</a>
<a class="nav-link" href="<?=url('brands.php')?>">الماركات</a>
<?php foreach(array_slice($cats,0,5) as $c): ?><a class="nav-link" href="<?=url('products.php?cat='.e($c['slug']))?>"><?=e($c['name'])?></a><?php endforeach; ?>
<a class="nav-link" href="<?=url('about.php')?>">من نحن</a>
<a class="nav-link" href="<?=url('track.php')?>">تتبع طلبك</a>
</nav>
<div class="header-actions">
<button class="icon-btn" id="searchBtn" title="البحث" aria-label="البحث"><i class="bi bi-search"></i></button>
<a class="icon-btn" href="<?=url('wishlist.php')?>" title="المفضلة"><i class="bi bi-heart"></i><span class="badge wish-count"><?=count(wishlist_ids())?></span></a>
<a class="icon-btn" href="<?=url('account.php')?>" title="تسجيل الدخول"><i class="bi bi-person"></i></a>
<button class="icon-btn" data-open-cart title="السلة"><i class="bi bi-bag"></i><span class="badge cart-count"><?=cart_count()?></span></button>
<button class="icon-btn d-lg-none" id="menuBtn" title="القائمة" aria-label="القائمة"><i class="bi bi-list"></i></button>
</div>
</div>
<div class="search-bar" id="searchBar"><div class="container"><div class="search-wrap">
<form action="<?=url('products.php')?>" method="get"><input id="searchInput" data-api="<?=url('search-api.php')?>" name="q" class="form-control rounded-pill" placeholder="ابحث عن حذاء أو ماركة…" autocomplete="off"></form>
<div id="searchResults" class="search-results"></div></div></div></div>
</header>
<div class="drawer-overlay" id="menuOverlay"></div>
<aside class="menu-drawer" id="menuDrawer">
<div class="d-flex justify-content-between align-items-center p-3 border-bottom"><b><?=e(setting('store_name'))?></b><button class="icon-btn" id="menuClose" aria-label="إغلاق"><i class="bi bi-x-lg"></i></button></div>
<nav class="p-3 d-flex flex-column gap-1">
<a href="<?=url('index.php')?>">🏠 الرئيسية</a>
<a href="<?=url('products.php')?>">👟 جميع المنتجات</a>
<a href="<?=url('brands.php')?>">🏷️ الماركات</a>
<?php foreach($cats as $c): ?><a href="<?=url('products.php?cat='.e($c['slug']))?>">• <?=e($c['name'])?></a><?php endforeach; ?>
<a href="<?=url('wishlist.php')?>">❤️ المفضلة</a>
<a href="<?=url('account.php')?>">👤 حسابي</a>
<a href="<?=url('track.php')?>">📦 تتبع طلبك</a>
<a href="<?=url('about.php')?>">ℹ️ من نحن</a>
</nav></aside>

<main>
