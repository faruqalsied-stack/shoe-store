<?php $pageTitle='التوصيل والمدن'; $managerOnly=true; require __DIR__.'/_layout.php'; require dirname(__DIR__).'/includes/admin_crud.php';
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['act']??'')==='general'){ check_csrf();
 set_setting('delivery_enabled',isset($_POST['delivery_enabled'])?'1':'0');
 set_setting('default_fee',trim($_POST['default_fee'])); set_setting('free_shipping_over',trim($_POST['free_shipping_over']));
 flash('حُفظت إعدادات التوصيل'); redirect('shipping.php'); }
?>
<form method="post" class="bg-white rounded-4 p-4 mb-4"><?=csrf_field()?><input type="hidden" name="act" value="general">
<h4>إعدادات عامة</h4><div class="row g-3 align-items-end">
<div class="col-md-3 form-check pt-4"><input type="checkbox" name="delivery_enabled" class="form-check-input" id="de" <?=setting('delivery_enabled')==='1'?'checked':''?>><label for="de">تفعيل التوصيل</label></div>
<div class="col-md-3"><label class="form-label">رسوم افتراضية</label><input name="default_fee" type="number" step="0.01" class="form-control" value="<?=e(setting('default_fee'))?>"></div>
<div class="col-md-3"><label class="form-label">مجاني فوق مبلغ (0=معطل)</label><input name="free_shipping_over" type="number" step="0.01" class="form-control" value="<?=e(setting('free_shipping_over'))?>"></div>
<div class="col-md-3"><button class="btn btn-accent">حفظ</button></div></div></form>
<?php admin_crud('cities',['name'=>['label'=>'المدينة','type'=>'text','required'=>1],
'fee'=>['label'=>'رسوم التوصيل','type'=>'number'],'duration'=>['label'=>'مدة التوصيل','type'=>'text'],
'sort_order'=>['label'=>'ترتيب','type'=>'number'],'visible'=>['label'=>'ظاهرة','type'=>'checkbox']],'المدن (تظهر في إتمام الطلب)');
require __DIR__.'/_foot.php'; ?>
