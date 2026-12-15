<?php $pageTitle='البنرات الترويجية'; $managerOnly=true; require __DIR__.'/_layout.php'; require dirname(__DIR__).'/includes/admin_crud.php';
admin_crud('banners',['title'=>['label'=>'عنوان','type'=>'text','required'=>1],'subtitle'=>['label'=>'نص فرعي','type'=>'textarea'],
'btn_text'=>['label'=>'نص الزر','type'=>'text'],'btn_link'=>['label'=>'رابط الزر','type'=>'text'],'image'=>['label'=>'صورة','type'=>'image'],
'sort_order'=>['label'=>'ترتيب','type'=>'number'],'visible'=>['label'=>'ظاهر','type'=>'checkbox']],'البنرات الترويجية');
require __DIR__.'/_foot.php';
