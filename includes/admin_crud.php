<?php
// CRUD عام لصفحات الأدمن البسيطة
function admin_crud(string $table,array $fields,string $title,string $order='sort_order, id'): void {
    check_csrf();
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $act=$_POST['act']??'';
        if($act==='save'){ $vals=[]; foreach($fields as $k=>$f){
            if($f['type']==='checkbox') $vals[$k]=isset($_POST[$k])?1:0;
            elseif($f['type']==='image') $vals[$k]=upload_image($k.'_file') ?: trim($_POST[$k]??'');
            elseif($f['type']==='number') $vals[$k]=(float)($_POST[$k]??0);
            else $vals[$k]=trim($_POST[$k]??'');
            if($k==='slug' && $vals[$k]==='') $vals[$k]=slugify($_POST['name']??'item');
        }
        $id=(int)($_POST['id']??0);
        if($id){ $set=implode(',',array_map(fn($k)=>"$k=?",array_keys($vals))); ex("UPDATE $table SET $set WHERE id=?",[...array_values($vals),$id]); }
        else { $cols=implode(',',array_keys($vals)); $ph=implode(',',array_fill(0,count($vals),'?')); ex("INSERT INTO $table($cols) VALUES($ph)",array_values($vals)); }
        flash('تم الحفظ'); redirect(basename($_SERVER['SCRIPT_NAME'])); }
        if($act==='delete'){ ex("DELETE FROM $table WHERE id=?",[(int)$_POST['id']]); flash('تم الحذف'); redirect(basename($_SERVER['SCRIPT_NAME'])); }
        if($act==='toggle' && isset($fields['visible'])){ ex("UPDATE $table SET visible=1-visible WHERE id=?",[(int)$_POST['id']]); redirect(basename($_SERVER['SCRIPT_NAME'])); }
    }
    $edit=isset($_GET['edit'])?q1("SELECT * FROM $table WHERE id=?",[(int)$_GET['edit']]):null;
    $rows=q("SELECT * FROM $table ORDER BY $order");
    echo "<h1>".e($title)."</h1><div class='row g-4'><div class='col-lg-5'><form method='post' enctype='multipart/form-data' class='bg-white rounded-4 p-4'>".csrf_field();
    echo "<input type='hidden' name='act' value='save'><input type='hidden' name='id' value='".(int)($edit['id']??0)."'>";
    echo "<h5>".($edit?'تعديل':'إضافة جديد')."</h5>";
    foreach($fields as $k=>$f){ $v=e($edit[$k]??($f['default']??''));
        if($f['type']==='checkbox') echo "<div class='form-check my-2'><input type='checkbox' name='$k' class='form-check-input' id='f$k' ".((!$edit&&($f['default']??1))||($edit&&$edit[$k])?'checked':'')."><label for='f$k'>".e($f['label'])."</label></div>";
        elseif($f['type']==='textarea') echo "<label class='form-label'>".e($f['label'])."</label><textarea name='$k' class='form-control mb-2'>$v</textarea>";
        elseif($f['type']==='image') echo "<label class='form-label'>".e($f['label'])." (رفع أو رابط)</label><input type='file' name='{$k}_file' class='form-control mb-1' accept='image/*'><input name='$k' class='form-control mb-2' value='$v' placeholder='رابط أو مسار'>";
        elseif($f['type']==='select'){ echo "<label class='form-label'>".e($f['label'])."</label><select name='$k' class='form-select mb-2'>";
            foreach($f['options'] as $ov=>$ol) echo "<option value='".e($ov)."' ".(($edit[$k]??'')==$ov?'selected':'').">".e($ol)."</option>"; echo "</select>"; }
        else echo "<label class='form-label'>".e($f['label'])."</label><input name='$k' type='".($f['type']==='number'?'number':'text')."' step='any' class='form-control mb-2' value='$v' ".(!empty($f['required'])?'required':'').">";
    }
    echo "<button class='btn btn-accent w-100'>حفظ</button></form></div>";
    echo "<div class='col-lg-7'><div class='table-responsive bg-white rounded-4 p-2'><table class='table align-middle'><tr>";
    foreach($fields as $f) echo "<th>".e($f['label'])."</th>"; echo "<th>إجراءات</th></tr>";
    foreach($rows as $r){ echo "<tr>";
        foreach($fields as $k=>$f){ $v=$r[$k]??'';
            if($f['type']==='image') echo "<td>".($v?"<img src='".e(img_url($v))."' width='56' height='40' class='rounded object-fit-cover'>":'—')."</td>";
            elseif($f['type']==='checkbox') echo "<td>".($v?'✅':'—')."</td>";
            else echo "<td>".e(mb_substr((string)$v,0,60))."</td>"; }
        echo "<td class='text-nowrap'><a class='btn btn-sm btn-outline-dark' href='?edit={$r['id']}'>تعديل</a> ";
        if(isset($fields['visible'])) echo "<form method='post' class='d-inline'>".csrf_field()."<input type='hidden' name='act' value='toggle'><input type='hidden' name='id' value='{$r['id']}'><button class='btn btn-sm btn-outline-warning'>".($r['visible']?'إخفاء':'إظهار')."</button></form> ";
        echo "<form method='post' class='d-inline' onsubmit='return confirm(\"حذف؟\")'>".csrf_field()."<input type='hidden' name='act' value='delete'><input type='hidden' name='id' value='{$r['id']}'><button class='btn btn-sm btn-outline-danger'>حذف</button></form></td></tr>";
    }
    echo "</table></div></div></div>";
}
