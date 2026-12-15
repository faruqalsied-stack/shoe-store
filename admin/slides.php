<?php $pageTitle='شرائح الرئيسية'; $managerOnly=true; require __DIR__.'/_layout.php'; require dirname(__DIR__).'/includes/admin_crud.php';
echo '<p class="text-muted">روابط مقترحة: products.php — products.php?offers=1 — products.php?featured=1</p>';
admin_crud('hero_slides',['title'=>['label'=>'عنوان','type'=>'text','required'=>1],'subtitle'=>['label'=>'نص فرعي','type'=>'textarea'],
'btn_text'=>['label'=>'نص الزر','type'=>'text'],'btn_link'=>['label'=>'رابط الزر','type'=>'text'],'image'=>['label'=>'صورة','type'=>'image'],
'sort_order'=>['label'=>'ترتيب','type'=>'number'],'visible'=>['label'=>'ظاهرة','type'=>'checkbox']],'شرائح الرئيسية');
require __DIR__.'/_foot.php';
