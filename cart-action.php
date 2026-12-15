<?php require __DIR__.'/includes/functions.php'; check_csrf();
$action=$_POST['action']??'';
if($action==='add'||$action==='buy_now'){
    $vid=(int)($_POST['variant_id']??0); $qty=max(1,min(20,(int)($_POST['qty']??1)));
    $v=q1("SELECT * FROM variants WHERE id=?",[$vid]);
    if($v && $v['stock']>0){ $_SESSION['cart'][$vid]=min($v['stock'],($_SESSION['cart'][$vid]??0)+$qty); }
    if($action==='buy_now') redirect('checkout.php');
    ob_start(); include __DIR__.'/includes/drawer.php'; $html=ob_get_clean();
    header('Content-Type: application/json'); echo json_encode(['cart_count'=>cart_count(),'drawer_html'=>$html]); exit;
}
if($action==='remove'){ unset($_SESSION['cart'][(int)$_POST['variant_id']]);
    ob_start(); include __DIR__.'/includes/drawer.php'; $html=ob_get_clean();
    header('Content-Type: application/json'); echo json_encode(['cart_count'=>cart_count(),'drawer_html'=>$html]); exit; }
if($action==='update'){ foreach($_POST['qty']??[] as $vid=>$qty){ $qty=(int)$qty;
    if($qty<=0) unset($_SESSION['cart'][(int)$vid]); else $_SESSION['cart'][(int)$vid]=min(20,$qty); }
    redirect('cart.php'); }
if($action==='wish'){ $pid=(int)$_POST['product_id'];
    $ids=$_SESSION['wish']??[];
    if(in_array($pid,$ids)){ $ids=array_diff($ids,[$pid]); if(!empty($_SESSION['customer_id'])) ex("DELETE FROM wishlist WHERE customer_id=? AND product_id=?",[$_SESSION['customer_id'],$pid]); }
    else { $ids[]=$pid; if(!empty($_SESSION['customer_id']) && !qv("SELECT COUNT(*) FROM wishlist WHERE customer_id=? AND product_id=?",[$_SESSION['customer_id'],$pid])) ex("INSERT INTO wishlist(customer_id,product_id) VALUES(?,?)",[$_SESSION['customer_id'],$pid]); }
    $_SESSION['wish']=array_values($ids);
    header('Content-Type: application/json'); echo json_encode(['wish_count'=>count(wishlist_ids()),'reload'=>str_contains($_SERVER['HTTP_REFERER']??'','wishlist')]); exit; }
redirect('index.php');
