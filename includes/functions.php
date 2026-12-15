<?php
// نواة المتجر: جلسة، قاعدة بيانات، إعدادات، أمان، سلة، إشعارات
declare(strict_types=1);
define('ROOT', dirname(__DIR__));
if (session_status() === PHP_SESSION_NONE) {
    $https=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')||(($_SERVER['HTTP_X_FORWARDED_PROTO']??'')==='https');
    session_set_cookie_params(['lifetime'=>86400,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>$https]);
    session_start();
}
require_once ROOT . '/includes/schema.php';

function cfg(): array { static $c=null; if($c===null) $c=require ROOT.'/config.php'; return $c; }
function db(): PDO {
    static $pdo=null; if ($pdo) return $pdo;
    $c = cfg();
    if (($c['driver']??'sqlite') === 'mysql') {
        $m=$c['mysql']; $pdo=new PDO("mysql:host={$m['host']};dbname={$m['name']};charset={$m['charset']}",$m['user'],$m['pass']);
    } else {
        @mkdir(dirname($c['sqlite_path']),0777,true);
        $pdo=new PDO('sqlite:'.$c['sqlite_path']);
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    return $pdo;
}
function installed(): bool {
    try { return (bool)db()->query("SELECT COUNT(*) FROM admins")->fetchColumn(); } catch(Throwable $e){ return false; }
}
function q(string $sql,array $p=[]): array { $s=db()->prepare($sql); $s->execute($p); return $s->fetchAll(); }
function q1(string $sql,array $p=[]): ?array { $r=q($sql,$p); return $r[0]??null; }
function qv(string $sql,array $p=[]) { $s=db()->prepare($sql); $s->execute($p); return $s->fetchColumn(); }
function ex(string $sql,array $p=[]): int { $s=db()->prepare($sql); $s->execute($p); return $s->rowCount(); }

function settings_all(): array {
    static $s=null; if($s!==null) return $s;
    $s=default_settings();
    try { foreach(q("SELECT k,v FROM settings") as $r) $s[$r['k']]=$r['v']; } catch(Throwable $e){}
    return $s;
}
function setting(string $k,string $d=''): string { $s=settings_all(); return (string)($s[$k]??$d); }
function set_setting(string $k,string $v): void {
    try { ex("INSERT INTO settings(k,v) VALUES(?,?)",$k===''?'':[$k,$v]); }
    catch(Throwable $e){ ex("UPDATE settings SET v=? WHERE k=?",[$v,$k]); }
}
function save_settings(array $pairs): void { foreach($pairs as $k=>$v) set_setting($k,(string)$v); }

function e($v): string { return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
function money($v): string { return number_format((float)$v, (float)$v==floor((float)$v)?0:2) . ' ' . setting('currency','د.ل'); }
function slugify(string $s): string { $s=preg_replace('/[^\p{L}\p{N}]+/u','-',trim($s)); return trim(mb_strtolower($s),'-') ?: 'item-'.time(); }
function base(): string { // مسار نسبي من جذر المشروع حسب عمق الصفحة
    $dir = str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'/'));
    $root = rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'/')),'/');
    // نحسب العمق من مجلد admin/control
    $script = $_SERVER['SCRIPT_FILENAME']??'';
    $rel = str_replace(ROOT,'',$script);
    $depth = substr_count(trim(dirname($rel),'/'),'/') + (trim(dirname($rel),'/')!==''?1:0);
    return str_repeat('../',$depth);
}
function url(string $p=''): string { return base().$p; }
function img_url(?string $p): string { if(!$p) return url('assets/img/shoe1.svg'); if(preg_match('#^https?://#',$p)) return $p; return url($p); }

function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="'.csrf().'">'; }
function check_csrf(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'',$_POST['_csrf']??'')) { $_SESSION['csrf']=bin2hex(random_bytes(16)); $back=$_SERVER['HTTP_REFERER']??($_SERVER['REQUEST_URI']??'/'); header('Location: '.$back); exit; } }
function flash(string $msg,string $type='success'): void { $_SESSION['flash'][]=[$type,$msg]; }
function flashes(): string { $h=''; foreach($_SESSION['flash']??[] as $f) $h.='<div class="alert alert-'.e($f[0]).' py-2">'.e($f[1]).'</div>'; unset($_SESSION['flash']); return $h; }
function redirect(string $to): void { header('Location: '.$to); exit; }
function now(): string { return date('Y-m-d H:i:s'); }

// ---------- منتجات ----------
function product_query(string $where='p.visible=1',array $p=[],string $order='p.sort_order ASC, p.id DESC',string $limit=''): array {
    return q("SELECT p.*, c.name cat_name, b.name brand_name FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN brands b ON b.id=p.brand_id WHERE $where ORDER BY $order $limit",$p);
}
function discount_pct(array $p): int { return ($p['old_price']>$p['price'] && $p['old_price']>0) ? (int)round(100-($p['price']/$p['old_price']*100)) : 0; }
function variants_of(int $pid): array { return q("SELECT * FROM variants WHERE product_id=? ORDER BY size, color",[$pid]); }

// ---------- سلة ومفضلة (جلسة) ----------
function cart(): array { return $_SESSION['cart']??[]; } // variant_id => qty
function cart_items(): array {
    $items=[]; foreach(cart() as $vid=>$qty){
        $v=q1("SELECT v.*, p.name, p.slug, p.image p_image, p.price p_price FROM variants v JOIN products p ON p.id=v.product_id WHERE v.id=?",[(int)$vid]);
        if(!$v) continue; $v['qty']=(int)$qty; $v['unit']=(float)($v['price']>0?$v['price']:$v['p_price']); $v['line']=$v['unit']*$qty; $items[]=$v;
    } return $items;
}
function cart_total(): float { return array_sum(array_column(cart_items(),'line')); }
function cart_count(): int { return array_sum(cart()); }
function wishlist_ids(): array {
    $ids=$_SESSION['wish']??[];
    if(!empty($_SESSION['customer_id'])) foreach(q("SELECT product_id FROM wishlist WHERE customer_id=?",[$_SESSION['customer_id']]) as $r) $ids[]=(int)$r['product_id'];
    return array_values(array_unique(array_map('intval',$ids)));
}

// ---------- حسابات وأمان دخول ----------
function log_login(string $panel,string $user,bool $ok): void {
    try{ ex("INSERT INTO login_log(panel,username,success,ip,ua,created_at) VALUES(?,?,?,?,?,?)",[$panel,$user,$ok?1:0,$_SERVER['REMOTE_ADDR']??'',substr($_SERVER['HTTP_USER_AGENT']??'',0,300),now()]); }catch(Throwable $e){}
}
function login_locked(string $panel,string $user): bool {
    $max=(int)setting('login_max_fail','5'); $lock=(int)setting('login_lock_min','15');
    $since=date('Y-m-d H:i:s',time()-$lock*60);
    $fails=(int)qv("SELECT COUNT(*) FROM login_log WHERE panel=? AND username=? AND success=0 AND created_at>?",[$panel,$user,$since]);
    return $fails>=$max;
}
function customer(): ?array { return !empty($_SESSION['customer_id']) ? q1("SELECT * FROM customers WHERE id=?",[$_SESSION['customer_id']]) : null; }
function admin_user(): ?array { return !empty($_SESSION['admin_id']) ? q1("SELECT * FROM admins WHERE id=?",[$_SESSION['admin_id']]) : null; }
function require_admin(bool $managerOnly=false): array {
    $a=admin_user(); if(!$a) redirect(url('admin/login.php'));
    // خمول الجلسة
    $idle=(int)setting('login_idle_min','30')*60;
    if(!empty($_SESSION['admin_last']) && time()-$_SESSION['admin_last']>$idle && empty($_COOKIE['admin_remember'])){ session_destroy(); redirect(url('admin/login.php?idle=1')); }
    $_SESSION['admin_last']=time();
    if($managerOnly && $a['role']!=='manager'){ flash('هذه الصفحة للمدير فقط','warning'); redirect(url('admin/index.php')); }
    return $a;
}
function require_control(): array {
    if(empty($_SESSION['control_id'])) redirect(url('control/login.php'));
    $idle=(int)setting('login_idle_min','30')*60;
    if(!empty($_SESSION['control_last']) && time()-$_SESSION['control_last']>$idle && empty($_COOKIE['control_remember'])){ unset($_SESSION['control_id']); redirect(url('control/login.php?idle=1')); }
    $_SESSION['control_last']=time();
    return q1("SELECT * FROM control_users WHERE id=?",[$_SESSION['control_id']]) ?: redirect(url('control/login.php'));
}
function vip_tier(array $cust): array { // [name, pct]
    if(setting('vip_on')!=='1') return ['',0];
    $spent=(float)$cust['total_spent'];
    foreach([['بلاتيني','vip_platinum'],['ذهبي','vip_gold'],['فضي','vip_silver']] as $t)
        if($spent>=(float)setting($t[1].'_min','999999')) return [$t[0],(float)setting($t[1].'_pct','0')];
    return ['',0];
}

// ---------- زيارات ----------
function track_visit(): void {
    try{ $page=basename($_SERVER['SCRIPT_NAME']??'index.php'); $day=date('Y-m-d');
        if(ex("UPDATE visits SET cnt=cnt+1 WHERE page=? AND day=?",[$page,$day])===0) ex("INSERT INTO visits(page,day,cnt) VALUES(?,?,1)",[$page,$day]);
    }catch(Throwable $e){}
}

// ---------- رفع صور ----------
function upload_image(string $field): ?string {
    if(empty($_FILES[$field]) || $_FILES[$field]['error']!==UPLOAD_ERR_OK) return null;
    $f=$_FILES[$field]; if($f['size']>5*1024*1024) return null;
    $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
    if(!in_array($ext,['jpg','jpeg','png','webp','gif','svg'])) return null;
    $name='uploads/'.date('Ymd').'-'.bin2hex(random_bytes(6)).'.'.$ext;
    return move_uploaded_file($f['tmp_name'],ROOT.'/'.$name) ? $name : null;
}

// ---------- TOTP ----------
function totp_secret(): string { $a='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $s=''; for($i=0;$i<16;$i++) $s.=$a[random_int(0,31)]; return $s; }
function totp_code(string $secret,int $t): string {
    $a='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $bits='';
    foreach(str_split(strtoupper($secret)) as $ch){ $v=strpos($a,$ch); if($v===false) continue; $bits.=str_pad(decbin($v),5,'0',STR_PAD_LEFT); }
    $key=''; foreach(str_split($bits,8) as $b) if(strlen($b)===8) $key.=chr(bindec($b));
    $counter=pack('N*',0).pack('N*',$t);
    $hash=hash_hmac('sha1',$counter,$key,true); $off=ord($hash[19])&0xf;
    $code=((ord($hash[$off])&0x7f)<<24)|((ord($hash[$off+1])&0xff)<<16)|((ord($hash[$off+2])&0xff)<<8)|(ord($hash[$off+3])&0xff);
    return str_pad((string)($code%1000000),6,'0',STR_PAD_LEFT);
}
function totp_verify(string $secret,string $code): bool { $t=intdiv(time(),30); foreach([-1,0,1] as $d) if(hash_equals(totp_code($secret,$t+$d),trim($code))) return true; return false; }

// ---------- إشعارات (اختيارية، لا تعطّل الطلب أبداً) ----------
function http_post_json(string $url,array $data,array $headers=[]): void {
    try{ $ctx=stream_context_create(['http'=>['method'=>'POST','header'=>"Content-Type: application/json\r\n".implode("\r\n",$headers),'content'=>json_encode($data,JSON_UNESCAPED_UNICODE),'timeout'=>5,'ignore_errors'=>true]]);
        @file_get_contents($url,false,$ctx); }catch(Throwable $e){}
}
function notify_order(array $order,array $items): void {
    $lines=["طلب جديد {$order['order_no']} — ".setting('store_name'),"الزبون: {$order['name']} ({$order['phone']})","المدينة: {$order['city']}","الدفع: {$order['payment']}","الإجمالي: ".money($order['total'])];
    foreach($items as $i) $lines[]="- {$i['name']} مقاس {$i['size']} {$i['color']} × {$i['qty']}";
    $text=implode("\n",$lines);
    if(setting('telegram_token') && setting('telegram_chat'))
        http_post_json('https://api.telegram.org/bot'.setting('telegram_token').'/sendMessage',['chat_id'=>setting('telegram_chat'),'text'=>$text]);
    if(setting('notify_whatsapp_on')==='1' && setting('callmebot_key') && setting('notify_whatsapp'))
        @file_get_contents('https://api.callmebot.com/whatsapp.php?phone='.urlencode(setting('notify_whatsapp')).'&text='.urlencode($text).'&apikey='.urlencode(setting('callmebot_key')),false,stream_context_create(['http'=>['timeout'=>5,'ignore_errors'=>true]]));
    $to=setting('resend_to') ?: setting('notify_email');
    if(setting('resend_key') && setting('resend_from') && $to)
        http_post_json('https://api.resend.com/emails',['from'=>setting('resend_from'),'to'=>[$to],'subject'=>'طلب جديد '.$order['order_no'],'text'=>$text],['Authorization: Bearer '.setting('resend_key')]);
    elseif(setting('notify_email_on')==='1' && setting('notify_email'))
        @mail(setting('notify_email'),'طلب جديد '.$order['order_no'],$text);
}
function maintenance_guard(): void {
    if(setting('maintenance')==='1' && empty($_SESSION['admin_id']) && empty($_SESSION['control_id'])){
        http_response_code(503);
        echo '<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>صيانة</title></head><body style="font-family:sans-serif;text-align:center;padding:80px 20px;background:#0b0b10;color:#f7f5f1"><h1>'.e(setting('store_name')).'</h1><p>'.e(setting('maintenance_msg')).'</p></body></html>';
        exit;
    }
}

// وضع التجربة (Render): إنشاء الجداول وزرع بيانات تجريبية تلقائياً عند أول تشغيل
function ensure_demo(): void {
    try {
        if (installed()) return;
        $driver = cfg()['driver'] ?? 'sqlite';
        create_schema(db(), $driver);
        seed_demo(db(), getenv('DEMO_ADMIN_USER') ?: 'admin', getenv('DEMO_ADMIN_PASS') ?: 'admin12345',
                  getenv('DEMO_CONTROL_USER') ?: 'control', getenv('DEMO_CONTROL_PASS') ?: 'control12345');
    } catch (Throwable $e) { /* يظهر المثبّت كبديل */ }
}
if (getenv('DEMO_MODE') === '1') ensure_demo();
