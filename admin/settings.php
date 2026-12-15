<?php $pageTitle='الإعدادات'; $managerOnly=true; require __DIR__.'/_layout.php'; check_csrf();
if(isset($_GET['backup'])){
 $data=[]; foreach(array_keys(schema_tables()) as $t) $data[$t]=q("SELECT * FROM $t");
 header('Content-Type: application/json'); header('Content-Disposition: attachment; filename=backup-'.date('Ymd-His').'.json');
 echo json_encode($data,JSON_UNESCAPED_UNICODE); exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(($_POST['act']??'')==='restore' && !empty($_FILES['backup_file']['tmp_name'])){
   $data=json_decode(file_get_contents($_FILES['backup_file']['tmp_name']),true);
   if(is_array($data)){ foreach($data as $t=>$rows){ if(!isset(schema_tables()[$t])) continue;
     ex("DELETE FROM $t"); foreach($rows as $r){ $cols=implode(',',array_keys($r)); $ph=implode(',',array_fill(0,count($r),'?'));
       try{ ex("INSERT INTO $t($cols) VALUES($ph)",array_values($r)); }catch(Throwable $e){} } }
     flash('استُعيدت النسخة الاحتياطية'); } else flash('ملف غير صالح','danger');
   redirect('settings.php'); }
 $text=['store_name','store_desc','currency','phone','email','address','hours','whatsapp','facebook','instagram','tiktok','telegram_link',
 'topbar_text','payment_methods','min_order','notify_email','notify_whatsapp','seo_title','seo_desc','seo_keywords','og_image',
 'ga_id','meta_pixel','custom_head','popup_title','popup_text','popup_coupon','popup_delay','maintenance_msg','return_days','sec_count','theme_preset','glow_color'];
 foreach($text as $k) if(isset($_POST[$k])) set_setting($k,trim($_POST[$k]));
 $checks=['topbar_show','sec_categories','sec_featured','sec_new','sec_bestsellers','sec_offers','sec_banners','sec_brands',
 'sec_testimonials','sec_why','cod_enabled','force_account','prices_include_delivery','sound_alert','notify_email_on','notify_whatsapp_on','popup_on','maintenance'];
 foreach($checks as $k) set_setting($k,isset($_POST[$k])?'1':'0');
 if(!empty($_POST['callmebot_key'])) set_setting('callmebot_key',trim($_POST['callmebot_key']));
 $logo=upload_image('logo_file'); if($logo) set_setting('logo',$logo);
 elseif(isset($_POST['logo'])) set_setting('logo',trim($_POST['logo']));
 flash('حُفظت الإعدادات'); redirect('settings.php');
}
$f=function($k){return e(setting($k));};
$chk=function($k,$label){ echo '<div class="col-md-3 form-check pt-2"><input type="checkbox" name="'.$k.'" class="form-check-input" id="'.$k.'" '.(setting($k)==='1'?'checked':'').'><label for="'.$k.'">'.$label.'</label></div>'; };
$inp=function($k,$label,$col='col-md-4')use($f){ echo '<div class="'.$col.'"><label class="form-label">'.$label.'</label><input name="'.$k.'" class="form-control" value="'.$f($k).'"></div>'; };
?>
<h1>الإعدادات</h1>
<form method="post" enctype="multipart/form-data"><?=csrf_field()?>
<button class="btn btn-accent mb-3">حفظ الإعدادات</button>
<div class="bg-white rounded-4 p-4 mb-3"><h4>معلومات المتجر</h4><div class="row g-3">
<?php $inp('store_name','اسم المتجر'); $inp('currency','العملة','col-md-2'); $inp('phone','الهاتف','col-md-3'); $inp('email','البريد','col-md-3');
$inp('store_desc','وصف المتجر','col-md-8'); $inp('address','العنوان'); $inp('hours','ساعات العمل'); $inp('return_days','مدة الإرجاع (يوم)','col-md-2'); ?>
<div class="col-md-4"><label class="form-label">الشعار (رفع)</label><input type="file" name="logo_file" class="form-control" accept="image/*">
<?php if(setting('logo')): ?><img src="<?=e(img_url(setting('logo')))?>" height="44" class="mt-2"><?php endif; ?></div>
<?php $inp('logo','أو رابط الشعار (فارغ=إزالة)','col-md-4'); ?>
</div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h4>ألوان الخلفية والإضاءة</h4>
<p class="text-muted">خلفية موحّدة للترويسة وجميع أقسام الصفحات. اختر مزيج الألوان ولون الإضاءة، ويُطبّق على المتجر فور الحفظ.</p>
<div class="row g-3">
<?php $presets=['paper'=>['ورقي فاتح','#f7f5f1','#e63329'],'dark'=>['داكن سينمائي','#0b0b10','#e63329'],'sand'=>['رملي','#f3ead9','#b45309'],'mint'=>['نعناعي','#eef7f2','#059669'],'sky'=>['سماوي','#eef4fb','#2563eb'],'rose'=>['وردي','#fbf0f2','#e11d48'],'violet'=>['بنفسجي','#f3f0fb','#7c3aed'],'graphite'=>['غرافيت ذهبي','#1c1c22','#f59e0b']];
foreach($presets as $k=>$v): ?>
<div class="col-6 col-md-3"><label class="d-block border rounded-4 p-3 h-100" style="cursor:pointer;background:<?=$v[1]?>">
<input type="radio" name="theme_preset" value="<?=$k?>" <?=setting('theme_preset','paper')===$k?'checked':''?>>
<span class="d-inline-block rounded-circle ms-1" style="width:22px;height:22px;background:<?=$v[2]?>;vertical-align:middle"></span>
<b style="color:<?=in_array($k,['dark','graphite'])?'#fff':'#222'?>"><?=$v[0]?></b></label></div>
<?php endforeach; ?>
<div class="col-md-6"><label class="form-label">لون الإضاءة (توهّج لوحة العرض والدوائر)</label>
<div class="d-flex gap-2 align-items-center flex-wrap">
<?php foreach(['#e63329','#ff7a1a','#0ea5e9','#8b5cf6','#16a34a','#eab308','#ec4899'] as $g): ?>
<label style="cursor:pointer"><input type="radio" name="glow_color" value="<?=$g?>" class="d-none" <?=setting('glow_color','#e63329')===$g?'checked':''?> onclick="document.getElementById('glowCustom').value='<?=$g?>'">
<span class="d-inline-block rounded-circle border border-2" style="width:34px;height:34px;background:<?=$g?>"></span></label>
<?php endforeach; ?>
<input type="color" id="glowCustom" class="form-control form-control-color" value="<?=e(setting('glow_color','#e63329'))?>" onchange="document.querySelectorAll('input[name=glow_color]').forEach(r=>r.checked=false);let h=document.getElementById('glowHidden');h.name='glow_color';h.value=this.value">
<input type="hidden" id="glowHidden" value="">
</div><small class="text-muted">اختر لوناً جاهزاً أو لوناً مخصصاً من المنتقي، ثم احفظ.</small></div>
</div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h4>روابط التواصل</h4><div class="row g-3">
<?php $inp('whatsapp','واتساب (دولي بلا +)'); $inp('facebook','فيسبوك'); $inp('instagram','إنستغرام'); $inp('tiktok','تيك توك'); $inp('telegram_link','تيليجرام'); ?>
</div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h4>الشريط العلوي</h4><div class="row g-3">
<?php $chk('topbar_show','إظهار الشريط'); $inp('topbar_text','النص — يدعم {free_shipping} و{store}','col-md-9'); ?>
</div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h4>أقسام الرئيسية</h4><div class="row g-2">
<?php foreach(['sec_categories'=>'التصنيفات','sec_featured'=>'المميزة','sec_new'=>'وصل حديثاً','sec_bestsellers'=>'الأكثر مبيعاً','sec_offers'=>'العروض','sec_banners'=>'البنرات','sec_brands'=>'الماركات','sec_testimonials'=>'آراء الزبائن','sec_why'=>'لماذا نحن'] as $k=>$v) $chk($k,$v);
$inp('sec_count','منتجات كل قسم','col-md-3'); ?>
</div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h4>الطلبات والدفع</h4><div class="row g-3">
<?php $chk('cod_enabled','الدفع عند الاستلام'); $chk('force_account','إلزام إنشاء حساب'); $chk('prices_include_delivery','الأسعار شاملة التوصيل'); $inp('min_order','حد أدنى لقيمة الطلب','col-md-3'); ?>
<div class="col-12"><label class="form-label">طرق دفع أخرى (سطر لكل طريقة)</label><textarea name="payment_methods" class="form-control" rows="3"><?=$f('payment_methods')?></textarea></div>
</div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h4>التنبيهات عند طلب جديد</h4><div class="row g-3">
<?php $chk('sound_alert','تنبيه صوتي'); $chk('notify_email_on','إرسال بريد'); $inp('notify_email','بريد التنبيهات');
$chk('notify_whatsapp_on','إشعار واتساب'); $inp('notify_whatsapp','رقم واتساب التنبيهات'); ?>
<div class="col-md-4"><label class="form-label">مفتاح CallMeBot API <?=setting('callmebot_key')?'(محفوظ — اتركه فارغاً للإبقاء)':''?></label>
<input name="callmebot_key" class="form-control" placeholder="••••••">
<small class="text-muted">الإعداد: أرسل «I allow callmebot to send me messages» إلى بوت CallMeBot على واتساب لتحصل على مفتاحك.</small></div>
</div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h4>SEO وأكواد التتبع</h4><div class="row g-3">
<?php $inp('seo_title','عنوان الموقع','col-md-6'); $inp('seo_keywords','كلمات مفتاحية','col-md-6'); ?>
<div class="col-12"><label class="form-label">وصف الموقع</label><textarea name="seo_desc" class="form-control"><?=$f('seo_desc')?></textarea></div>
<?php $inp('og_image','صورة مشاركة OG'); $inp('ga_id','Google Analytics ID'); $inp('meta_pixel','Meta Pixel ID'); ?>
<div class="col-12"><label class="form-label">كود مخصص في head</label><textarea name="custom_head" class="form-control" rows="3"><?=$f('custom_head')?></textarea></div>
</div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h4>النافذة المنبثقة (خصم)</h4><div class="row g-3">
<?php $chk('popup_on','تفعيل نافذة الخصم'); $inp('popup_title','العنوان'); $inp('popup_coupon','كود الخصم','col-md-2'); $inp('popup_delay','تأخير (ثوانٍ)','col-md-2'); ?>
<div class="col-12"><label class="form-label">النص</label><input name="popup_text" class="form-control" value="<?=$f('popup_text')?>"></div>
</div></div>
<div class="bg-white rounded-4 p-4 mb-3"><h4>وضع الصيانة</h4><div class="row g-3">
<?php $chk('maintenance','تفعيل الصيانة (المدير يتصفح عادياً)'); $inp('maintenance_msg','رسالة الإغلاق','col-md-9'); ?>
</div></div>
<button class="btn btn-accent btn-lg">حفظ الإعدادات</button></form>
<div class="bg-white rounded-4 p-4 mt-3"><h4>النسخ الاحتياطي</h4>
<a href="?backup=1" class="btn btn-dark">تنزيل نسخة JSON لكل البيانات</a>
<form method="post" enctype="multipart/form-data" class="d-inline-flex gap-2 mt-2"><?=csrf_field()?><input type="hidden" name="act" value="restore">
<input type="file" name="backup_file" class="form-control" accept=".json" required>
<button class="btn btn-outline-danger" onclick="return confirm('الاستعادة تستبدل البيانات الحالية، متابعة؟')">استعادة من ملف</button></form></div>
<?php require __DIR__.'/_foot.php'; ?>
