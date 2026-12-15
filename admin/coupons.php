<?php $pageTitle='أكواد الخصم'; $managerOnly=true; require __DIR__.'/_layout.php'; require dirname(__DIR__).'/includes/admin_crud.php';
admin_crud('coupons',['code'=>['label'=>'الكود','type'=>'text','required'=>1],
'type'=>['label'=>'النوع','type'=>'select','options'=>['percent'=>'نسبة %','fixed'=>'مبلغ ثابت']],
'value'=>['label'=>'القيمة','type'=>'number'],'min_order'=>['label'=>'حد أدنى للطلب','type'=>'number'],
'max_uses'=>['label'=>'أقصى استخدامات (0=بلا حد)','type'=>'number'],'used'=>['label'=>'استُخدم','type'=>'number'],
'expires'=>['label'=>'تاريخ انتهاء YYYY-MM-DD','type'=>'text'],'active'=>['label'=>'مفعل','type'=>'checkbox']],'أكواد الخصم','id DESC');
require __DIR__.'/_foot.php';
