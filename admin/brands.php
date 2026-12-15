<?php $pageTitle='الماركات'; $managerOnly=true; require __DIR__.'/_layout.php'; require dirname(__DIR__).'/includes/admin_crud.php';
admin_crud('brands',['name'=>['label'=>'الاسم','type'=>'text','required'=>1],'slug'=>['label'=>'Slug (فارغ=تلقائي)','type'=>'text'],
'logo'=>['label'=>'شعار','type'=>'image'],'sort_order'=>['label'=>'ترتيب','type'=>'number'],'visible'=>['label'=>'ظاهرة','type'=>'checkbox']],'الماركات');
require __DIR__.'/_foot.php';
