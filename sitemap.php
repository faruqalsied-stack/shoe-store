<?php require __DIR__.'/includes/functions.php';
header('Content-Type: application/xml; charset=utf-8');
$base=rtrim(setting('public_url'),'/'); if(!$base) $base=(isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].rtrim(dirname($_SERVER['SCRIPT_NAME']),'/');
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach(['','products.php','brands.php','about.php','track.php'] as $u) echo "<url><loc>$base/$u</loc></url>";
foreach(q("SELECT slug FROM products WHERE visible=1") as $p) echo "<url><loc>$base/product.php?slug=".e($p['slug'])."</loc></url>";
echo '</urlset>';
