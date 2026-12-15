<?php require __DIR__.'/includes/functions.php';
$q=trim($_GET['q']??''); header('Content-Type: application/json; charset=utf-8');
if(mb_strlen($q)<2){ echo '[]'; exit; }
$rows=q("SELECT name,slug,price,image FROM products WHERE visible=1 AND name LIKE ? LIMIT 8",['%'.$q.'%']);
echo json_encode(array_map(fn($r)=>['name'=>$r['name'],'url'=>'product.php?slug='.$r['slug'],'price'=>money($r['price']),'img'=>img_url($r['image'])],$rows),JSON_UNESCAPED_UNICODE);
