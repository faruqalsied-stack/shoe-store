<?php $pageTitle='التصنيفات'; $managerOnly=true; require __DIR__.'/_layout.php'; require dirname(__DIR__).'/includes/admin_crud.php';
admin_crud('categories',['name'=>['label'=>'الاسم','type'=>'text','required'=>1],'slug'=>['label'=>'Slug (فارغ=تلقائي)','type'=>'text'],
'description'=>['label'=>'وصف','type'=>'textarea'],'image'=>['label'=>'صورة','type'=>'image'],
'sort_order'=>['label'=>'ترتيب','type'=>'number'],'visible'=>['label'=>'ظاهر','type'=>'checkbox']],'التصنيفات');
require __DIR__.'/_foot.php';
