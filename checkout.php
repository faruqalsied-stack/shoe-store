<?php require __DIR__.'/includes/functions.php';
if(!installed()) redirect('install.php');
check_csrf(); $cust=customer(); $items=cart_items();
if(setting('force_account')==='1' && !$cust){ flash('يجب إنشاء حساب لإتمام الطلب','warning'); redirect('account.php'); }
if(!$items && $_SERVER['REQUEST_METHOD']!=='POST'){ flash('سلتك فارغة','warning'); redirect('products.php'); }

// التقاط سلة مهجورة عند إدخال الهاتف دون إتمام
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='lead'){
    $phone=trim($_POST['phone']??'');
    if(preg_match('/^09[0-9]{8}$/',$phone) && $items){
        $desc=implode('، ',array_map(fn($i)=>$i['name'].' مقاس '.$i['size'].' ×'.$i['qty'],$items));
        if(!qv("SELECT COUNT(*) FROM abandoned_carts WHERE phone=? AND status='waiting' AND created_at>?",[$phone,date('Y-m-d H:i:s',time()-3600)]))
            ex("INSERT INTO abandoned_carts(name,phone,items,value,created_at) VALUES(?,?,?,?,?)",[trim($_POST['name']??''),$phone,$desc,cart_total(),now()]);
    }
    header('Content-Type: application/json'); echo json_encode(['ok'=>true]); exit;
}

$error='';
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='order'){
    $name=trim($_POST['name']??''); $phone=trim($_POST['phone']??''); $cityName=trim($_POST['city']??'');
    $address=trim($_POST['address']??''); $notes=trim($_POST['notes']??''); $payment=trim($_POST['payment']??'الدفع عند الاستلام');
    $city=q1("SELECT * FROM cities WHERE name=? AND visible=1",[$cityName]);
    $subtotal=cart_total();
    if(!$name||!$address||!$city) $error='املأ الاسم والمدينة والعنوان بالتفصيل';
    elseif(!preg_match('/^09[0-9]{8}$/',$phone)) $error='رقم الهاتف يجب أن يكون بصيغة 09xxxxxxxx';
    elseif((float)setting('min_order')>0 && $subtotal<(float)setting('min_order')) $error='الحد الأدنى للطلب '.money(setting('min_order'));
    else {
        // كوبون
        $discount=0; $couponCode=trim($_POST['coupon']??'');
        if($couponCode){ $cp=q1("SELECT * FROM coupons WHERE code=? AND active=1",[$couponCode]);
            if($cp && $subtotal>=(float)$cp['min_order'] && (!$cp['max_uses']||$cp['used']<$cp['max_uses']) && (!$cp['expires']||$cp['expires']>=date('Y-m-d')))
                $discount=$cp['type']==='percent'?$subtotal*$cp['value']/100:min((float)$cp['value'],$subtotal);
            else $couponCode=''; }
        // نقاط ولاء + VIP
        $pointsUsed=0; $pointsDiscount=0; $vipDiscount=0;
        if($cust){
            [, $vipPct]=vip_tier($cust); $vipDiscount=$subtotal*$vipPct/100;
            if(setting('loyalty_on')==='1' && !empty($_POST['use_points'])){
                $maxByPct=$subtotal*(float)setting('points_max_pct')/100;
                $want=min((int)$cust['points'],(int)floor($maxByPct/max(0.0001,(float)setting('point_value'))));
                if($want>=(int)setting('points_min_redeem')){ $pointsUsed=$want; $pointsDiscount=$want*(float)setting('point_value'); }
            }
        }
        $fee=setting('delivery_enabled')==='1'?(float)$city['fee']:0;
        $free=(float)setting('free_shipping_over'); if($free>0 && $subtotal>=$free) $fee=0;
        $total=max(0,$subtotal-$discount-$pointsDiscount-$vipDiscount)+$fee;
        $orderNo='STP-'.random_int(100000,999999);
        while(qv("SELECT COUNT(*) FROM orders WHERE order_no=?",[$orderNo])) $orderNo='STP-'.random_int(100000,999999);
        // ربط/إنشاء زبون ضيف بالهاتف
        $cid=$cust['id']??qv("SELECT id FROM customers WHERE phone=?",[$phone]);
        if(!$cid){ ex("INSERT INTO customers(name,phone,city,address,created_at) VALUES(?,?,?,?,?)",[$name,$phone,$cityName,$address,now()]); $cid=db()->lastInsertId(); }
        ex("INSERT INTO orders(order_no,customer_id,name,phone,city,address,notes,payment,status,subtotal,delivery_fee,discount,coupon_code,points_used,points_discount,vip_discount,total,created_at) VALUES(?,?,?,?,?,?,?,?, 'new',?,?,?,?,?,?,?,?,?)",
           [$orderNo,$cid,$name,$phone,$cityName,$address,$notes,$payment,$subtotal,$fee,$discount,$couponCode,$pointsUsed,$pointsDiscount,$vipDiscount,$total,now()]);
        $oid=(int)db()->lastInsertId();
        foreach($items as $i){
            ex("INSERT INTO order_items(order_id,product_id,variant_id,name,size,color,price,qty) VALUES(?,?,?,?,?,?,?,?)",
               [$oid,$i['product_id'],$i['id'],$i['name'],$i['size'],$i['color'],$i['unit'],$i['qty']]);
            ex("UPDATE variants SET stock=stock-? WHERE id=?",[$i['qty'],$i['id']]);
            ex("UPDATE variants SET stock=0 WHERE id=? AND stock<0",[$i['id']]);
            ex("UPDATE products SET stock=stock-?, sales=sales+? WHERE id=?",[$i['qty'],$i['qty'],$i['product_id']]);
            ex("UPDATE products SET stock=0 WHERE id=? AND stock<0",[$i['product_id']]);
        }
        if($couponCode) ex("UPDATE coupons SET used=used+1 WHERE code=?",[$couponCode]);
        $earn=setting('loyalty_on')==='1'?(int)floor($subtotal/100*(float)setting('points_per_100')):0;
        ex("UPDATE customers SET points=points-?+?, total_spent=total_spent+? WHERE id=?",[$pointsUsed,$earn,$total,$cid]);
        ex("UPDATE abandoned_carts SET status='converted' WHERE phone=? AND status='waiting'",[$phone]);
        $order=q1("SELECT * FROM orders WHERE id=?",[$oid]);
        notify_order($order,q("SELECT * FROM order_items WHERE order_id=?",[$oid]));
        $_SESSION['cart']=[]; $_SESSION['last_order']=$orderNo;
        redirect('order-success.php?no='.$orderNo);
    }
}
$pageTitle='إتمام الطلب'; require __DIR__.'/includes/header.php';
$cities=q("SELECT * FROM cities WHERE visible=1 ORDER BY sort_order");
$methods=[]; if(setting('cod_enabled')==='1') $methods[]='الدفع عند الاستلام';
foreach(array_filter(array_map('trim',explode("\n",setting('payment_methods')))) as $m) $methods[]=$m;
$subtotal=cart_total(); $free=(float)setting('free_shipping_over');
?>
<div class="container py-4"><h1>إتمام الطلب</h1><?=flashes()?>
<?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?>
<?php if(!$cust): ?><div class="alert alert-info">تشتري كزائر — <a href="account.php">سجّل دخولك</a> للتعبئة التلقائية وتتبع طلباتك وكسب نقاط الولاء.</div><?php endif; ?>
<form method="post" id="checkoutForm"><?=csrf_field()?><input type="hidden" name="action" value="order">
<div class="row g-4"><div class="col-lg-7"><div class="bg-white rounded-4 p-4">
<h4>بيانات التوصيل</h4><div class="row g-3">
<div class="col-md-6"><label class="form-label">الاسم الكامل *</label><input name="name" class="form-control" required value="<?=e($cust['name']??'')?>"></div>
<div class="col-md-6"><label class="form-label">رقم الهاتف *</label><input name="phone" id="coPhone" class="form-control" required pattern="09[0-9]{8}" placeholder="09xxxxxxxx" value="<?=e($cust['phone']??'')?>"></div>
<div class="col-md-6"><label class="form-label">المدينة *</label><select name="city" id="coCity" class="form-select" required><option value="">اختر المدينة</option>
<?php foreach($cities as $c): ?><option value="<?=e($c['name'])?>" data-fee="<?=$c['fee']?>" <?=($cust['city']??'')===$c['name']?'selected':''?>><?=e($c['name'])?> — توصيل <?=money($c['fee'])?> (<?=e($c['duration'])?>)</option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">العنوان بالتفصيل *</label><input name="address" class="form-control" required value="<?=e($cust['address']??'')?>"></div>
<div class="col-12"><label class="form-label">ملاحظات (اختياري)</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
</div>
<h4 class="mt-4">طريقة الدفع</h4>
<?php foreach($methods as $i=>$m): ?><div class="form-check border rounded-3 p-3 mb-2">
<input class="form-check-input" type="radio" name="payment" value="<?=e($m)?>" id="pay<?=$i?>" <?=$i===0?'checked':''?>>
<label class="form-check-label fw-bold" for="pay<?=$i?>"><?=e($m)?></label></div><?php endforeach; ?>
<p class="text-muted small">سيتواصل معك فريقنا هاتفياً لتأكيد الطلب قبل الشحن. لا تُدخل بيانات بطاقة هنا.</p>
<?php if($cust && setting('loyalty_on')==='1'): [$vipName,$vipPct]=vip_tier($cust); ?>
<div class="alert alert-warning">نقاطك: <b><?=$cust['points']?></b> نقطة (قيمة النقطة <?=money(setting('point_value'))?>، حد أدنى للاستبدال <?=setting('points_min_redeem')?>)
<?php if($vipName): ?><br>مستواك <b><?=$vipName?> VIP</b> — خصم تلقائي <?=$vipPct?>%<?php endif; ?>
<div class="form-check mt-2"><input type="checkbox" name="use_points" value="1" class="form-check-input" id="usePts"><label for="usePts">استبدال نقاطي في هذا الطلب</label></div></div>
<?php endif; ?>
</div></div>
<div class="col-lg-5"><div class="bg-white rounded-4 p-4 position-sticky" style="top:90px">
<h4>ملخص الطلب</h4>
<?php foreach($items as $i): ?><div class="d-flex justify-content-between border-bottom py-2">
<span><?=e($i['name'])?> <small class="text-muted">مقاس <?=e($i['size'])?> ×<?=$i['qty']?></small></span><b><?=money($i['line'])?></b></div><?php endforeach; ?>
<div class="input-group my-3"><input name="coupon" class="form-control" placeholder="كود الخصم (جرّب STEP10)"><span class="input-group-text">يُطبق عند التأكيد</span></div>
<?php if($free>0): ?><div class="progress mb-2" style="height:10px"><div class="progress-bar bg-danger" style="width:<?=min(100,$subtotal/$free*100)?>%"></div></div>
<p class="small"><?=$subtotal>=$free?'الشحن مجاني لطلبك':'أضف '.money($free-$subtotal).' لشحن مجاني'?></p><?php endif; ?>
<div class="d-flex justify-content-between"><span>المجموع الفرعي</span><b><?=money($subtotal)?></b></div>
<div class="d-flex justify-content-between"><span>رسوم التوصيل</span><b id="feeOut">تُحسب بالمدينة</b></div>
<div class="d-flex justify-content-between fs-5 fw-bold border-top pt-2 mt-2"><span>الإجمالي</span><span id="totalOut"><?=money($subtotal)?></span></div>
<button class="btn btn-accent btn-lg w-100 mt-3" id="confirmBtn">تأكيد الطلب</button>
</div></div></div></form></div>
<script>
const sub=<?=$subtotal?>,free=<?=$free?>;
function upd(){const s=document.getElementById('coCity'),fee=s.selectedOptions[0]?.dataset.fee?+s.selectedOptions[0].dataset.fee:0;
 const f=(free>0&&sub>=free)?0:fee;
 document.getElementById('feeOut').textContent=s.value?f+' <?=e(setting('currency'))?>':'تُحسب بالمدينة';
 document.getElementById('totalOut').textContent=(sub+f)+' <?=e(setting('currency'))?>';
 document.getElementById('confirmBtn').textContent='تأكيد الطلب — '+(sub+f)+' <?=e(setting('currency'))?>';}
document.getElementById('coCity').addEventListener('change',upd);upd();
document.getElementById('coPhone').addEventListener('blur',e=>{
 const fd=new FormData();fd.append('_csrf','<?=csrf()?>');fd.append('action','lead');fd.append('phone',e.target.value);
 fd.append('name',document.querySelector('[name=name]').value);
 fetch('checkout.php',{method:'POST',body:fd});});
</script>
<?php require __DIR__.'/includes/footer.php'; ?>
