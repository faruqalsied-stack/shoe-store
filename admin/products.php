<?php $pageTitle='المنتجات'; require __DIR__.'/_layout.php'; check_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $ids=array_map('intval',$_POST['ids']??[]); $act=$_POST['bulk']??'';
 if($ids && $act){ $in=implode(',',$ids);
   if($act==='show') ex("UPDATE products SET visible=1 WHERE id IN ($in)");
   if($act==='hide') ex("UPDATE products SET visible=0 WHERE id IN ($in)");
   if($act==='feature') ex("UPDATE products SET featured=1 WHERE id IN ($in)");
   if($act==='unfeature') ex("UPDATE products SET featured=0 WHERE id IN ($in)");
   if($act==='delete'){ ex("DELETE FROM variants WHERE product_id IN ($in)"); ex("DELETE FROM products WHERE id IN ($in)"); }
   flash('تم تنفيذ الإجراء'); }
 if(($_POST['row']??'')==='toggle'){ ex("UPDATE products SET visible=1-visible WHERE id=?",[(int)$_POST['id']]); }
 if(($_POST['row']??'')==='delete'){ ex("DELETE FROM variants WHERE product_id=?",[(int)$_POST['id']]); ex("DELETE FROM products WHERE id=?",[(int)$_POST['id']]); flash('حُذف المنتج'); }
 if(($_POST['row']??'')==='copy'){ $p=q1("SELECT * FROM products WHERE id=?",[(int)$_POST['id']]);
   if($p){ unset($p['id']); $p['name'].=' (نسخة)'; $p['slug']=slugify($p['name']).'-'.time(); $p['sku'].='-C';
     $cols=implode(',',array_keys($p)); $ph=implode(',',array_fill(0,count($p),'?'));
     ex("INSERT INTO products($cols) VALUES($ph)",array_values($p)); $nid=db()->lastInsertId();
     foreach(variants_of((int)$_POST['id']) as $v) ex("INSERT INTO variants(product_id,size,color,stock,price,image,sku) VALUES(?,?,?,?,?,?,?)",[$nid,$v['size'],$v['color'],$v['stock'],$v['price'],$v['image'],$v['sku']]);
     flash('نُسخ المنتج'); } }
 redirect('products.php');
}
$where=['1=1']; $params=[];
if(!empty($_GET['q'])){ $where[]='(p.name LIKE ? OR p.sku LIKE ?)'; $params[]='%'.$_GET['q'].'%'; $params[]='%'.$_GET['q'].'%'; }
if(!empty($_GET['cat'])){ $where[]='p.category_id=?'; $params[]=(int)$_GET['cat']; }
if(($_GET['status']??'')==='visible') $where[]='p.visible=1';
if(($_GET['status']??'')==='hidden') $where[]='p.visible=0';
if(($_GET['status']??'')==='out') $where[]='NOT EXISTS(SELECT 1 FROM variants v WHERE v.product_id=p.id AND v.stock>0)';
$sorts=['newest'=>'p.id DESC','price'=>'p.price','stock'=>'p.stock','name'=>'p.name'];
$page=max(1,(int)($_GET['page']??1)); $per=25; $off=($page-1)*$per;
$total=(int)qv("SELECT COUNT(*) FROM products p WHERE ".implode(' AND ',$where),$params);
$rows=product_query(implode(' AND ',$where),$params,$sorts[$_GET['sort']??'newest']??'p.id DESC',"LIMIT $per OFFSET $off");
?>
<div class="d-flex justify-content-between flex-wrap"><h1>المنتجات</h1><a href="product-edit.php" class="btn btn-accent">+ منتج جديد</a></div>
<form method="get" class="row g-2 mb-3">
<div class="col-md-3"><input name="q" class="form-control" placeholder="بحث اسم/SKU" value="<?=e($_GET['q']??'')?>"></div>
<div class="col-md-2"><select name="cat" class="form-select"><option value="">كل التصنيفات</option>
<?php foreach(q("SELECT * FROM categories ORDER BY sort_order") as $c): ?><option value="<?=$c['id']?>" <?=($_GET['cat']??'')==$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><select name="status" class="form-select"><option value="">كل الحالات</option>
<?php foreach(['visible'=>'ظاهر','hidden'=>'مخفي','out'=>'نافد'] as $k=>$v): ?><option value="<?=$k?>" <?=($_GET['status']??'')===$k?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><select name="sort" class="form-select">
<?php foreach(['newest'=>'الأحدث','price'=>'السعر','stock'=>'المخزون','name'=>'الاسم'] as $k=>$v): ?><option value="<?=$k?>" <?=($_GET['sort']??'')===$k?'selected':''?>><?=$v?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><button class="btn btn-dark">تطبيق</button> <a href="products.php" class="btn btn-outline-secondary">مسح</a></div></form>
<form method="post"><?=csrf_field()?>
<div class="mb-2 d-flex gap-2"><select name="bulk" class="form-select" style="width:200px">
<option value="">إجراء جماعي…</option><option value="show">إظهار</option><option value="hide">إخفاء</option>
<option value="feature">تمييز</option><option value="unfeature">إلغاء التمييز</option><option value="delete">حذف</option></select>
<button class="btn btn-dark">تنفيذ</button></div>
<div class="table-responsive bg-white rounded-4 p-2"><table class="table align-middle">
<tr><th><input type="checkbox" onclick="document.querySelectorAll('[name=&quot;ids[]&quot;]').forEach(c=>c.checked=this.checked)"></th>
<th>منتج</th><th>SKU</th><th>تصنيف</th><th>سعر</th><th>مخزون</th><th>حالة</th><th>إجراءات</th></tr>
<?php foreach($rows as $p): $stock=qv("SELECT COALESCE(SUM(stock),0) FROM variants WHERE product_id=?",[$p['id']]); ?>
<tr><td><input type="checkbox" name="ids[]" value="<?=$p['id']?>"></td>
<td><img src="<?=e(img_url($p['image']))?>" width="48" height="48" class="rounded object-fit-cover"> <b><?=e($p['name'])?></b><?=$p['featured']?' ⭐':''?></td>
<td><?=e($p['sku'])?></td><td><?=e($p['cat_name'])?></td><td><?=money($p['price'])?></td>
<td class="<?=$stock<=2?'text-danger fw-bold':''?>"><?=$stock?></td>
<td><span class="badge bg-<?=$p['visible']?'success':'secondary'?>"><?=$p['visible']?'ظاهر':'مخفي'?></span></td>
<td class="text-nowrap"><a class="btn btn-sm btn-outline-dark" href="product-edit.php?id=<?=$p['id']?>">تعديل</a>
<button class="btn btn-sm btn-outline-secondary" name="row" value="copy" formaction="products.php" onclick="this.form.querySelector('[name=id]').value=<?=$p['id']?>">نسخ</button>
<button class="btn btn-sm btn-outline-warning" name="row" value="toggle" onclick="this.form.querySelector('[name=id]').value=<?=$p['id']?>"><?=$p['visible']?'إخفاء':'إظهار'?></button>
<button class="btn btn-sm btn-outline-danger" name="row" value="delete" onclick="if(!confirm('حذف؟'))return false;this.form.querySelector('[name=id]').value=<?=$p['id']?>">حذف</button></td></tr>
<?php endforeach; ?></table></div><input type="hidden" name="id" value=""></form>
<nav class="mt-3"><ul class="pagination"><?php for($i=1;$i<=ceil($total/$per);$i++): ?>
<li class="page-item <?=$i===$page?'active':''?>"><a class="page-link" href="?<?=e(http_build_query(array_merge($_GET,['page'=>$i])))?>"><?=$i?></a></li><?php endfor; ?></ul></nav>
<?php require __DIR__.'/_foot.php'; ?>
