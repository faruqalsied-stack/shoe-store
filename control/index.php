<?php require_once dirname(__DIR__).'/includes/functions.php';
if(!installed()) redirect(url('install.php'));
$me=require_control(); check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $act=$_POST['act']??'';
 if($act==='credentials'){
   if(!password_verify($_POST['current']??'',$me['password_hash'])) flash('كلمة المرور الحالية غير صحيحة','danger');
   elseif(empty($_POST['new_username']) && empty($_POST['new_password'])) flash('غيّر حقلاً واحداً على الأقل','warning');
   elseif(!empty($_POST['new_password']) && strlen($_POST['new_password'])<16) flash('كلمة المرور الجديدة 16 حرفاً على الأقل','danger');
   elseif(!empty($_POST['new_password']) && $_POST['new_password']!==$_POST['confirm']) flash('التأكيد غير مطابق','danger');
   else { ex("UPDATE control_users SET username=?, password_hash=?, is_default=0 WHERE id=?",
     [trim($_POST['new_username'])?:$me['username'],
      !empty($_POST['new_password'])?password_hash($_POST['new_password'],PASSWORD_DEFAULT):$me['password_hash'],$me['id']]);
     unset($_SESSION['control_id']); flash('حُفظت البيانات، سجّل دخولك من جديد'); redirect('login.php'); }
   redirect('index.php'); }
 if($act==='policy'){
   if(!password_verify($_POST['current']??'',$me['password_hash'])) flash('كلمة المرور الحالية مطلوبة لحفظ السياسة','danger');
   else { save_settings(['login_max_fail'=>max(3,min(20,(int)$_POST['login_max_fail'])),
     'login_lock_min'=>max(1,min(120,(int)$_POST['login_lock_min'])),
     'login_idle_min'=>max(5,min(240,(int)$_POST['login_idle_min'])),
     'login_remember_days'=>max(1,min(30,(int)$_POST['login_remember_days']))]);
     flash('حُفظت سياسة الدخول للوحتين'); }
   redirect('index.php'); }
 if($act==='totp_setup'){
   if(!password_verify($_POST['current']??'',$me['password_hash'])) flash('كلمة المرور الحالية مطلوبة','danger');
   else $_SESSION['totp_pending']=totp_secret();
   redirect('index.php'); }
 if($act==='totp_enable'){
   if(!empty($_SESSION['totp_pending']) && totp_verify($_SESSION['totp_pending'],$_POST['code']??'')){
     ex("UPDATE control_users SET totp_secret=? WHERE id=?",[$_SESSION['totp_pending'],$me['id']]);
     unset($_SESSION['totp_pending']); flash('فُعّلت المصادقة بخطوتين');
   } else flash('الرمز غير صحيح','danger');
   redirect('index.php'); }
 if($act==='totp_disable'){
   if(password_verify($_POST['current']??'',$me['password_hash'])){
     ex("UPDATE control_users SET totp_secret=NULL WHERE id=?",[$me['id']]); flash('عُطّلت المصادقة بخطوتين');
   } else flash('كلمة المرور الحالية مطلوبة','danger');
   redirect('index.php'); }
 if($act==='telegram_test'){
   if(setting('telegram_token') && setting('telegram_chat')){
     http_post_json('https://api.telegram.org/bot'.setting('telegram_token').'/sendMessage',
       ['chat_id'=>setting('telegram_chat'),'text'=>'رسالة تجريبية من '.setting('store_name').' ✅']);
     flash('أُرسلت الرسالة التجريبية (تحقق من تيليجرام)');
   } else flash('هيّئ Bot Token وChat ID أولاً ثم احفظ','warning');
   redirect('index.php'); }
 if($act==='save'){
   $text=['store_name','store_desc','copyright','phone','whatsapp','email','address','hours','maps_link',
   'facebook','instagram','tiktok','public_url','meta_pixel','tiktok_pixel','ga_id','resend_from','resend_to',
   'telegram_chat','maintenance_msg','about_intro','about_delivery','about_returns','return_days',
   'intro_badge','intro_title','intro_desc','intro_opacity','intro_btn','intro_link'];
   foreach($text as $k) if(isset($_POST[$k])) set_setting($k,trim($_POST[$k]));
   set_setting('maintenance',isset($_POST['maintenance'])?'1':'0');
   set_setting('intro_on',isset($_POST['intro_on'])?'1':'0');
   foreach(['resend_key','telegram_token'] as $k) if(!empty($_POST[$k])) set_setting($k,trim($_POST[$k])); // أسرار: لا تُعرض، فارغ=إبقاء
   $logo=upload_image('intro_logo_file'); if($logo) set_setting('intro_logo',$logo);
   flash('حُفظت إعدادات الموقع'); redirect('index.php'); }
}
$f=function($k){return e(setting($k));};
$inp=function($k,$label,$col='col-md-6')use($f){ echo '<div class="'.$col.'"><label class="form-label">'.$label.'</label><input name="'.$k.'" class="form-control" value="'.$f($k).'"></div>'; };
$card=function($title){ echo '<div class="bg-white rounded-4 p-4 mb-3"><h4>'.$title.'</h4>'; };
$log=q("SELECT * FROM login_log ORDER BY id DESC LIMIT 100");
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>إعدادات موقع <?=e(setting('store_name'))?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?=url('assets/css/style.css')?>" rel="stylesheet"></head><body>
<header class="site"><div class="container d-flex justify-content-between align-items-center py-3">
<h4 class="m-0">إعدادات موقع <?=e(setting('store_name'))?></h4>
<span><a href="<?=url('index.php')?>" class="btn btn-outline-light btn-sm rounded-pill">عرض المتجر</a>
<a href="logout.php" class="btn btn-accent btn-sm">خروج</a></span></div></header>
<div class="container py-4" style="max-width:960px"><?=flashes()?>

<?php $card('1) بيانات دخول الكنترول'); ?>
<?php if($me['is_default']): ?><div class="alert alert-danger">تنبيه: بيانات دخول الكنترول ما تزال افتراضية — غيّرها قبل استقبال الزوار.</div><?php endif; ?>
<p>المصادقة بخطوتين: <span class="badge bg-<?=$me['totp_secret']?'success':'secondary'?>"><?=$me['totp_secret']?'مفعلة':'غير مفعلة'?></span>
<small class="text-muted">تُحفظ كلمات المرور كبصمات آمنة فقط، وتغييرها ينهي جلسات الكنترول.</small></p>
<form method="post" class="row g-3"><?=csrf_field()?><input type="hidden" name="act" value="credentials">
<div class="col-md-6"><label class="form-label">اسم مستخدم جديد (اختياري)</label><input name="new_username" class="form-control" placeholder="<?=e($me['username'])?>"></div>
<div class="col-md-6"><label class="form-label">كلمة المرور الحالية *</label><input type="password" name="current" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">كلمة مرور جديدة (اختيارية، 16+ حرفاً)</label><input type="password" name="new_password" class="form-control"></div>
<div class="col-md-6"><label class="form-label">تأكيد الجديدة</label><input type="password" name="confirm" class="form-control"></div>
<div class="col-12"><button class="btn btn-dark">حفظ البيانات وتسجيل الخروج</button></div></form></div>

<?php $card('2) أمان تسجيل الدخول'); ?>
<p class="text-muted">الجلسة تنتهي بالخمول حتى مع «تذكرني». السياسة تطبق على لوحتي الأدمن والكنترول.</p>
<?php if($me['totp_secret']): ?>
<form method="post" class="row g-2 mb-3"><?=csrf_field()?><input type="hidden" name="act" value="totp_disable">
<div class="col-md-6"><input type="password" name="current" class="form-control" placeholder="كلمة المرور الحالية لتعطيل المصادقة"></div>
<div class="col-md-3"><button class="btn btn-outline-danger">تعطيل المصادقة بخطوتين</button></div></form>
<?php elseif(!empty($_SESSION['totp_pending'])): ?>
<div class="alert alert-info">أضف هذا المفتاح في تطبيق المصادقة (Google Authenticator مثلاً): <b dir="ltr"><?=$_SESSION['totp_pending']?></b>
<br><small>otpauth://totp/<?=e(setting('store_name'))?>?secret=<?=$_SESSION['totp_pending']?>&issuer=<?=e(setting('store_name'))?></small></div>
<form method="post" class="row g-2 mb-3"><?=csrf_field()?><input type="hidden" name="act" value="totp_enable">
<div class="col-md-4"><input name="code" class="form-control" placeholder="الرمز من التطبيق"></div>
<div class="col-md-3"><button class="btn btn-success">تفعيل</button></div></form>
<?php else: ?>
<form method="post" class="row g-2 mb-3"><?=csrf_field()?><input type="hidden" name="act" value="totp_setup">
<div class="col-md-6"><input type="password" name="current" class="form-control" placeholder="كلمة المرور الحالية لإعداد المصادقة"></div>
<div class="col-md-3"><button class="btn btn-outline-dark">إعداد تطبيق المصادقة</button></div></form>
<?php endif; ?>
<form method="post" class="row g-3"><?=csrf_field()?><input type="hidden" name="act" value="policy">
<div class="col-md-3"><label class="form-label">محاولات فاشلة (3-20)</label><input type="number" name="login_max_fail" class="form-control" value="<?=$f('login_max_fail')?>"></div>
<div class="col-md-3"><label class="form-label">قفل (دقيقة 1-120)</label><input type="number" name="login_lock_min" class="form-control" value="<?=$f('login_lock_min')?>"></div>
<div class="col-md-3"><label class="form-label">خمول (دقيقة 5-240)</label><input type="number" name="login_idle_min" class="form-control" value="<?=$f('login_idle_min')?>"></div>
<div class="col-md-3"><label class="form-label">تذكرني (يوم 1-30)</label><input type="number" name="login_remember_days" class="form-control" value="<?=$f('login_remember_days')?>"></div>
<div class="col-md-6"><label class="form-label">كلمة المرور الحالية لحفظ السياسة</label><input type="password" name="current" class="form-control"></div>
<div class="col-md-3 align-self-end"><button class="btn btn-dark">حفظ السياسة</button></div></form>
<h6 class="mt-4">آخر 100 عملية دخول (يُحتفظ بالسجل 90 يوماً)</h6>
<div class="table-responsive" style="max-height:300px;overflow:auto"><table class="table table-sm">
<tr><th>حساب/لوحة</th><th>وقت</th><th>نتيجة</th><th>متصفح/جهاز</th></tr>
<?php foreach($log as $l): ?><tr><td><?=e($l['username'])?> (<?=e($l['panel'])?>)</td><td><?=e($l['created_at'])?></td>
<td><?=$l['success']?'✅ نجاح':'❌ فشل'?></td><td class="small"><?=e(mb_substr($l['ua'],0,60))?></td></tr><?php endforeach; ?></table></div></div>

<form method="post" enctype="multipart/form-data"><?=csrf_field()?><input type="hidden" name="act" value="save">
<?php $card('3) هوية المتجر'); ?><div class="row g-3"><?php $inp('store_name','اسم المتجر'); $inp('copyright','نص حقوق أسفل الصفحة'); ?>
<div class="col-12"><label class="form-label">وصف مختصر</label><input name="store_desc" class="form-control" value="<?=$f('store_desc')?>"></div></div></div>

<?php $card('4) التواصل'); ?><div class="row g-3"><?php $inp('phone','الهاتف','col-md-4'); $inp('whatsapp','واتساب دولي بلا +','col-md-4'); $inp('email','البريد','col-md-4'); ?></div></div>

<?php $card('5) موقع المحل'); ?><div class="row g-3"><?php $inp('address','العنوان'); $inp('hours','أوقات العمل');
$inp('maps_link','رابط Google Maps (فارغ=إخفاء زر الخريطة)','col-12'); ?></div></div>

<?php $card('6) روابط التواصل الاجتماعي'); ?><div class="row g-3"><?php $inp('facebook','فيسبوك','col-md-4'); $inp('instagram','إنستغرام','col-md-4'); $inp('tiktok','تيك توك','col-md-4'); ?></div></div>

<?php $card('7) التتبع والتحليلات'); ?><div class="row g-3"><?php $inp('public_url','رابط المتجر العلني','col-12');
$inp('meta_pixel','Meta Pixel ID','col-md-4'); $inp('tiktok_pixel','TikTok Pixel ID','col-md-4'); $inp('ga_id','Google Analytics ID','col-md-4'); ?></div></div>

<?php $card('8) إشعارات البريد Resend'); ?>
<p class="text-muted">رسائل الطلبات للمتجر والزبون وإشعارات التوفر عبر Resend. يحتاج دوميناً موثقاً؛ للتجربة يمكن استخدام onboarding@resend.dev كمرسل.</p>
<div class="row g-3">
<div class="col-md-4"><label class="form-label">مفتاح API <?=setting('resend_key')?'(محفوظ)':''?></label><input name="resend_key" class="form-control" placeholder="••••••"></div>
<?php $inp('resend_from','عنوان المرسل','col-md-4'); $inp('resend_to','بريد استلام الطلبات (اختياري)','col-md-4'); ?></div></div>

<?php $card('9) إشعارات الطلبات — تيليجرام'); ?><div class="row g-3">
<?php $inp('telegram_chat','Chat ID','col-md-6'); ?>
<div class="col-md-6"><label class="form-label">Bot Token <?=setting('telegram_token')?'(محفوظ)':''?></label><input name="telegram_token" class="form-control" placeholder="••••••"></div>
</div></div>

<?php $card('10) وضع الصيانة'); ?>
<div class="form-check mb-2"><input type="checkbox" name="maintenance" class="form-check-input" id="maint" <?=setting('maintenance')==='1'?'checked':''?>>
<label for="maint">إغلاق المتجر للزوار (مشرف الأدمن يتصفح عادياً)</label></div>
<label class="form-label">رسالة الإغلاق</label><input name="maintenance_msg" class="form-control" value="<?=$f('maintenance_msg')?>"></div>

<?php $card('11) صفحة من نحن'); ?>
<label class="form-label">نبذة المتجر</label><textarea name="about_intro" class="form-control mb-2"><?=$f('about_intro')?></textarea>
<label class="form-label">سياسة التوصيل</label><textarea name="about_delivery" class="form-control mb-2"><?=$f('about_delivery')?></textarea>
<label class="form-label">سياسة الاستبدال والإرجاع</label><textarea name="about_returns" class="form-control mb-2"><?=$f('about_returns')?></textarea>
<label class="form-label">مدة الإرجاع (يوم) — تُستخدم في كل المتجر</label><input name="return_days" type="number" class="form-control" style="width:140px" value="<?=$f('return_days')?>"></div>

<?php $card('12) المقدمة الافتتاحية قبل السلايدر'); ?>
<p class="text-muted">شاشة افتتاحية بخلفية تتبع الوضع الليلي/النهاري. فارغ = اسم/وصف المتجر. الشرائح والمزايا تُعدل من الأدمن.</p>
<div class="form-check mb-2"><input type="checkbox" name="intro_on" class="form-check-input" id="introOn" <?=setting('intro_on')==='1'?'checked':''?>><label for="introOn">تفعيل المقدمة</label></div>
<div class="row g-3"><?php $inp('intro_title','عنوان كبير'); $inp('intro_badge','شارة صغيرة'); ?>
<div class="col-12"><label class="form-label">وصف قصير</label><input name="intro_desc" class="form-control" value="<?=$f('intro_desc')?>"></div>
<div class="col-md-6"><label class="form-label">شعار خلفية (PNG/JPG/WebP/SVG بشفافية)</label><input type="file" name="intro_logo_file" class="form-control" accept="image/*">
<?php if(setting('intro_logo')): ?><img src="<?=e(img_url(setting('intro_logo')))?>" height="50" class="mt-2"><?php endif; ?></div>
<div class="col-md-6"><label class="form-label">شفافية الشعار %</label>
<input type="range" name="intro_opacity" min="0" max="100" class="form-range" value="<?=$f('intro_opacity')?>" oninput="this.nextElementSibling.textContent=this.value+'%'"><span><?=$f('intro_opacity')?>%</span></div>
<?php $inp('intro_btn','نص الزر'); $inp('intro_link','رابط الزر'); ?></div></div>

<div class="d-flex gap-2 flex-wrap pb-5">
<button class="btn btn-accent btn-lg">حفظ الإعدادات</button>
<button class="btn btn-outline-primary btn-lg rounded-pill" form="tgTest">إرسال رسالة تجريبية عبر تيليجرام</button>
</div></form>
<form method="post" id="tgTest"><?=csrf_field()?><input type="hidden" name="act" value="telegram_test"></form>
</div></body></html>
