<?php $pageTitle='تحرير منتج'; require __DIR__.'/_layout.php'; check_csrf();
$id=(int)($_GET['id']??0); $p=$id?q1("SELECT * FROM products WHERE id=?",[$id]):null;
if($_SERVER['REQUEST_METHOD']==='POST'){
 $img=upload_image('image_file') ?: trim($_POST['image']);
 $data=[trim($_POST['name']), trim($_POST['slug'])?:slugify($_POST['name']), trim($_POST['short_desc']), trim($_POST['description']),
  trim($_POST['specs']), (int)$_POST['category_id'], (int)$_POST['brand_id']?:null, trim($_POST['sku']),
  (float)$_POST['price'], (float)$_POST['old_price'], (int)$_POST['stock'], (float)$_POST['cost'], $img, trim($_POST['gallery']),
  isset($_POST['visible'])?1:0, isset($_POST['featured'])?1:0, isset($_POST['is_new'])?1:0, (int)$_POST['sort_order'],
  trim($_POST['seo_title']), trim($_POST['seo_desc'])];
 if($id){ ex("UPDATE products SET name=?,slug=?,short_desc=?,description=?,specs=?,category_id=?,brand_id=?,sku=?,price=?,old_price=?,stock=?,cost=?,image=?,gallery=?,visible=?,featured=?,is_new=?,sort_order=?,seo_title=?,seo_desc=? WHERE id=?",[...$data,$id]); }
 else { ex("INSERT INTO products(name,slug,short_desc,description,specs,category_id,brand_id,sku,price,old_price,stock,cost,image,gallery,visible,featured,is_new,sort_order,seo_title,seo_desc,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",[...$data,now()]); $id=(int)db()->lastInsertId(); }
 // توليفات مقاس×لون: سطر لكل توليفة مقاس|لون|مخزون|سعر(اختياري)
 ex("DELETE FROM variants WHERE product_id=?",[$id]); $tot=0;
 foreach(explode("\n",trim($_POST['variants'])) as $line){ $parts=array_map('trim',explode('|',$line));
   if(count($parts)>=3 && $parts[0]!==''){ ex("INSERT INTO variants(product_id,size,color,stock,price,sku) VALUES(?,?,?,?,?,?)",
     [$id,$parts[0],$parts[1],(int)$parts[2],(float)($parts[3]??0),trim($_POST['sku']).'-'.$parts[0]]); $tot+=(int)$parts[2]; } }
 ex("UPDATE products SET stock=? WHERE id=?",[$tot,$id]);
 flash('حُفظ المنتج'); redirect('product-edit.php?id='.$id);
}
$varText=''; if($p) foreach(variants_of($id) as $v) $varText.="{$v['size']}|{$v['color']}|{$v['stock']}|{$v['price']}\n";
$f=function($k,$d='')use($p){ return e($p[$k]??$d); };
?>
<h1><?=$p?'تعديل: '.e($p['name']):'منتج جديد'?></h1>
<form method="post" enctype="multipart/form-data" class="bg-white rounded-4 p-4"><?=csrf_field()?>
<h4>معلومات أساسية</h4><div class="row g-3">
<div class="col-md-6"><label class="form-label">الاسم *</label><input name="name" class="form-control" required value="<?=$f('name')?>"></div>
<div class="col-md-3"><label class="form-label">Slug (فارغ=تلقائي)</label><input name="slug" class="form-control" value="<?=$f('slug')?>"></div>
<div class="col-md-3"><label class="form-label">SKU</label><input name="sku" class="form-control" value="<?=$f('sku')?>"></div>
<div class="col-md-6"><label class="form-label">وصف مختصر</label><input name="short_desc" class="form-control" value="<?=$f('short_desc')?>"></div>
<div class="col-md-3"><label class="form-label">التصنيف *</label><select name="category_id" class="form-select" required>
<?php foreach(q("SELECT * FROM categories ORDER BY sort_order") as $c): ?><option value="<?=$c['id']?>" <?=($p['category_id']??0)==$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label">الماركة</label><select name="brand_id" class="form-select"><option value="">—</option>
<?php foreach(q("SELECT * FROM brands ORDER BY sort_order") as $b): ?><option value="<?=$b['id']?>" <?=($p['brand_id']??0)==$b['id']?'selected':''?>><?=e($b['name'])?></option><?php endforeach; ?></select></div>
<div class="col-12"><label class="form-label">وصف كامل</label><textarea name="description" class="form-control" rows="3"><?=$f('description')?></textarea></div>
<div class="col-12"><label class="form-label">مواصفات (سطر لكل مواصفة: الاسم: القيمة)</label><textarea name="specs" class="form-control" rows="3"><?=$f('specs')?></textarea></div>
</div>
<h4 class="mt-4">السعر والمخزون</h4><div class="row g-3">
<div class="col-md-3"><label class="form-label">السعر *</label><input type="number" step="0.01" name="price" class="form-control" required value="<?=$f('price')?>"></div>
<div class="col-md-3"><label class="form-label">قبل الخصم</label><input type="number" step="0.01" name="old_price" class="form-control" value="<?=$f('old_price','0')?>"></div>
<div class="col-md-3"><label class="form-label">كمية (تُحسب من التوليفات)</label><input type="number" name="stock" class="form-control" value="<?=$f('stock','0')?>"></div>
<div class="col-md-3"><label class="form-label">تكلفة الشراء (سرية، لتقارير الربح)</label><input type="number" step="0.01" name="cost" class="form-control" value="<?=$f('cost','0')?>"></div>
<div class="col-12"><label class="form-label">توليفات المقاس واللون — سطر لكل توليفة: <code>مقاس|لون|مخزون|سعر اختياري</code></label>
<textarea name="variants" class="form-control" rows="8" placeholder="42|أسود|5&#10;42|أبيض|3&#10;43|أسود|4"><?=e($varText)?></textarea></div>
</div>
<h4 class="mt-4">الصور</h4><div class="row g-3">
<div class="col-md-4"><?php if($p&&$p['image']): ?><img src="<?=e(img_url($p['image']))?>" class="rounded mb-2" width="140"><?php endif; ?>
<label class="form-label">رفع صورة رئيسية</label><input type="file" name="image_file" class="form-control" accept="image/*"></div>
<div class="col-md-4"><label class="form-label">أو رابط/مسار الصورة</label><input name="image" class="form-control" value="<?=$f('image')?>"></div>
<div class="col-md-4"><label class="form-label">معرض (رابط في كل سطر)</label><textarea name="gallery" class="form-control" rows="3"><?=$f('gallery')?></textarea></div>
</div>
<h4 class="mt-4">الظهور وSEO</h4><div class="row g-3">
<div class="col-md-3 form-check pt-4"><input type="checkbox" name="visible" class="form-check-input" id="vis" <?=(!$p||$p['visible'])?'checked':''?>><label for="vis">ظاهر</label></div>
<div class="col-md-3 form-check pt-4"><input type="checkbox" name="featured" class="form-check-input" id="fea" <?=($p['featured']??0)?'checked':''?>><label for="fea">مميز للرئيسية</label></div>
<div class="col-md-3 form-check pt-4"><input type="checkbox" name="is_new" class="form-check-input" id="new" <?=($p['is_new']??0)?'checked':''?>><label for="new">شارة جديد</label></div>
<div class="col-md-3"><label class="form-label">ترتيب العرض</label><input type="number" name="sort_order" class="form-control" value="<?=$f('sort_order','0')?>"></div>
<div class="col-md-6"><label class="form-label">عنوان SEO</label><input name="seo_title" class="form-control" value="<?=$f('seo_title')?>"></div>
<div class="col-md-6"><label class="form-label">وصف SEO</label><input name="seo_desc" class="form-control" value="<?=$f('seo_desc')?>"></div>
</div>
<button class="btn btn-accent btn-lg mt-4">حفظ المنتج</button> <a href="products.php" class="btn btn-outline-secondary rounded-pill">عودة</a>
</form>
<?php require __DIR__.'/_foot.php'; ?>
