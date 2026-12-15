<?php
// مخطط قاعدة البيانات + بيانات تجريبية (Demo) — تُستخدم من install.php
function schema_tables(): array {
    // name => columns (بدون id) بصيغة محمولة بين MySQL وSQLite
    return [
    'settings' => "k VARCHAR(120) PRIMARY KEY, v TEXT",
    'categories' => "name VARCHAR(160), slug VARCHAR(160), description TEXT, image VARCHAR(500), sort_order INT DEFAULT 0, visible INT DEFAULT 1",
    'brands' => "name VARCHAR(160), slug VARCHAR(160), logo VARCHAR(500), sort_order INT DEFAULT 0, visible INT DEFAULT 1",
    'products' => "name VARCHAR(220), slug VARCHAR(220), short_desc TEXT, description TEXT, specs TEXT, category_id INT, brand_id INT, sku VARCHAR(80), price DECIMAL(12,2) DEFAULT 0, old_price DECIMAL(12,2) DEFAULT 0, stock INT DEFAULT 0, cost DECIMAL(12,2) DEFAULT 0, image VARCHAR(500), gallery TEXT, visible INT DEFAULT 1, featured INT DEFAULT 0, is_new INT DEFAULT 0, sort_order INT DEFAULT 0, rating DECIMAL(3,2) DEFAULT 0, rating_count INT DEFAULT 0, sales INT DEFAULT 0, seo_title VARCHAR(220), seo_desc TEXT, created_at VARCHAR(30)",
    'variants' => "product_id INT, size VARCHAR(20), color VARCHAR(60), stock INT DEFAULT 0, price DECIMAL(12,2) DEFAULT 0, image VARCHAR(500), sku VARCHAR(80)",
    'customers' => "name VARCHAR(160), phone VARCHAR(30), email VARCHAR(160), city VARCHAR(120), address TEXT, password_hash VARCHAR(255), points INT DEFAULT 0, total_spent DECIMAL(12,2) DEFAULT 0, created_at VARCHAR(30)",
    'orders' => "order_no VARCHAR(30), customer_id INT, name VARCHAR(160), phone VARCHAR(30), city VARCHAR(120), address TEXT, notes TEXT, payment VARCHAR(80), status VARCHAR(30) DEFAULT 'new', subtotal DECIMAL(12,2), delivery_fee DECIMAL(12,2), discount DECIMAL(12,2) DEFAULT 0, coupon_code VARCHAR(60), points_used INT DEFAULT 0, points_discount DECIMAL(12,2) DEFAULT 0, vip_discount DECIMAL(12,2) DEFAULT 0, total DECIMAL(12,2), admin_notes TEXT, created_at VARCHAR(30)",
    'order_items' => "order_id INT, product_id INT, variant_id INT, name VARCHAR(220), size VARCHAR(20), color VARCHAR(60), price DECIMAL(12,2), qty INT",
    'coupons' => "code VARCHAR(60), type VARCHAR(20), value DECIMAL(12,2), min_order DECIMAL(12,2) DEFAULT 0, max_uses INT DEFAULT 0, used INT DEFAULT 0, expires VARCHAR(30), active INT DEFAULT 1",
    'reviews' => "product_id INT, customer_id INT, name VARCHAR(160), rating INT, comment TEXT, approved INT DEFAULT 0, created_at VARCHAR(30)",
    'wishlist' => "customer_id INT, product_id INT",
    'abandoned_carts' => "name VARCHAR(160), phone VARCHAR(30), items TEXT, value DECIMAL(12,2), status VARCHAR(30) DEFAULT 'waiting', created_at VARCHAR(30)",
    'stock_alerts' => "product_id INT, variant_id INT, name VARCHAR(160), phone VARCHAR(30), status VARCHAR(30) DEFAULT 'waiting', created_at VARCHAR(30)",
    'hero_slides' => "title VARCHAR(220), subtitle TEXT, btn_text VARCHAR(80), btn_link VARCHAR(300), image VARCHAR(500), sort_order INT DEFAULT 0, visible INT DEFAULT 1",
    'banners' => "title VARCHAR(220), subtitle TEXT, btn_text VARCHAR(80), btn_link VARCHAR(300), image VARCHAR(500), sort_order INT DEFAULT 0, visible INT DEFAULT 1",
    'cities' => "name VARCHAR(120), fee DECIMAL(12,2), duration VARCHAR(80), sort_order INT DEFAULT 0, visible INT DEFAULT 1",
    'admins' => "username VARCHAR(80), password_hash VARCHAR(255), role VARCHAR(30) DEFAULT 'manager', created_at VARCHAR(30)",
    'control_users' => "username VARCHAR(80), password_hash VARCHAR(255), totp_secret VARCHAR(120), is_default INT DEFAULT 1, created_at VARCHAR(30)",
    'login_log' => "panel VARCHAR(30), username VARCHAR(120), success INT, ip VARCHAR(60), ua VARCHAR(300), created_at VARCHAR(30)",
    'visits' => "page VARCHAR(200), day VARCHAR(20), cnt INT DEFAULT 0",
    'testimonials' => "name VARCHAR(160), text TEXT, rating INT DEFAULT 5, sort_order INT DEFAULT 0, visible INT DEFAULT 1",
    'faqs' => "question VARCHAR(300), answer TEXT, sort_order INT DEFAULT 0, visible INT DEFAULT 1",
    ];
}
function create_schema(PDO $pdo, string $driver): void {
    foreach (schema_tables() as $t => $cols) {
        if ($t === 'settings') { $ddl = "CREATE TABLE IF NOT EXISTS settings ($cols)"; }
        elseif ($driver === 'mysql') { $ddl = "CREATE TABLE IF NOT EXISTS `$t` (id INT AUTO_INCREMENT PRIMARY KEY, $cols) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"; }
        else { $ddl = "CREATE TABLE IF NOT EXISTS $t (id INTEGER PRIMARY KEY AUTOINCREMENT, $cols)"; }
        $pdo->exec($ddl);
    }
}
function mysql_schema_sql(): string {
    $out = "-- متجر الأحذية — مخطط MySQL\nSET NAMES utf8mb4;\n";
    foreach (schema_tables() as $t => $cols) {
        if ($t === 'settings') $out .= "CREATE TABLE IF NOT EXISTS settings ($cols) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;\n";
        else $out .= "CREATE TABLE IF NOT EXISTS `$t` (id INT AUTO_INCREMENT PRIMARY KEY, $cols) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;\n";
    }
    return $out;
}
function seed_demo(PDO $pdo, string $adminUser, string $adminPass, string $controlUser, string $controlPass, string $storeName = 'الخطوة'): void {
    $now = date('Y-m-d H:i:s');
    $ins = function($sql, $p) use ($pdo) { $pdo->prepare($sql)->execute($p); return (int)$pdo->lastInsertId(); };
    // حسابات
    if (!$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn())
        $ins("INSERT INTO admins(username,password_hash,role,created_at) VALUES(?,?,?,?)", [$adminUser, password_hash($adminPass, PASSWORD_DEFAULT), 'manager', $now]);
    if (!$pdo->query("SELECT COUNT(*) FROM control_users")->fetchColumn())
        $ins("INSERT INTO control_users(username,password_hash,is_default,created_at) VALUES(?,?,1,?)", [$controlUser, password_hash($controlPass, PASSWORD_DEFAULT), $now]);
    if ($pdo->query("SELECT COUNT(*) FROM products")->fetchColumn()) return;
    // تصنيفات أحذية
    $cats = [];
    foreach ([['رجالي','men'],['نسائي','women'],['رياضي','sport'],['أطفال','kids'],['كلاسيك','classic']] as $i=>$c)
        $cats[$c[1]] = $ins("INSERT INTO categories(name,slug,description,sort_order,visible) VALUES(?,?,?,?,1)", [$c[0],$c[1],'تشكيلة '.$c[0].' (بيانات تجريبية)',$i]);
    $brands = [];
    foreach (['On Running','Nike','Adidas','New Balance','Puma','Asics','Hoka','Skechers'] as $i=>$b)
        $brands[] = $ins("INSERT INTO brands(name,slug,sort_order,visible) VALUES(?,?,?,1)", [$b, strtolower($b), $i]);
    // 12 منتجاً تجريبياً
    $demo = [
        ['On Running Cloudtilt','sport',349,449,1,1],['On Running Cloudmonster','men',299,0,1,0],
        ['Nike Running أبيض','classic',459,549,0,0],['Adidas Run 70s','women',279,349,1,1],
        ['New Balance سنيكرز','sport',399,0,0,1],['Puma Running','kids',149,199,0,1],
        ['Asics GT-2160','men',499,599,1,0],['Hoka Running','women',329,0,0,0],
        ['Skechers مريح','sport',319,399,0,0],['سنيكرز نسائي عصري','classic',389,0,1,0],
        ['سنيكرز أطفال ملون','kids',169,219,0,1],['حذاء كلاسيك جلد','men',249,299,0,0],
    ];
    $colors = ['أسود','أبيض','أحمر'];
    foreach ($demo as $i=>$d) {
        $img = 'assets/img/shoe'.($i+1).'.jpg';
        $pid = $ins("INSERT INTO products(name,slug,short_desc,description,specs,category_id,brand_id,sku,price,old_price,stock,cost,image,visible,featured,is_new,sort_order,rating,rating_count,sales,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,1,?,?,?,?,?,?,?)",
            [$d[0],'shoe-'.($i+1),'حذاء مريح بخامات عالية الجودة (منتج تجريبي)','وصف تفصيلي تجريبي: نعل مرن، بطانة مريحة، مناسب للاستخدام اليومي. استبدل هذا النص بوصف منتجك الحقيقي من لوحة الأدمن.',
             "الخامة: شبك وجلد صناعي\nالنعل: EVA مرن\nالاستخدام: يومي ورياضي", $cats[$d[1]], $brands[$i%8], 'SH-'.(1001+$i), $d[2], $d[3], 60, round($d[2]*0.55), $img, $d[4], $d[5], $i, 4.5+($i%5)*0.1, 12+$i*3, 40-$i*2, $now]);
        $sizes = $d[1]==='kids' ? [28,29,30,31,32,33] : [40,41,42,43,44,45];
        foreach ($sizes as $s) foreach (array_slice($colors,0,2) as $c)
            $ins("INSERT INTO variants(product_id,size,color,stock,price,sku) VALUES(?,?,?,?,0,?)", [$pid,(string)$s,$c,($s+$i)%7+1,'SH-'.(1001+$i).'-'.$s]);
        $ins("INSERT INTO reviews(product_id,name,rating,comment,approved,created_at) VALUES(?,?,?,?,1,?)", [$pid,'زبون تجريبي',5,'مريح جداً والمقاس مضبوط (تقييم تجريبي)',$now]);
    }
    // مدن ليبية 26 برسوم الجرد
    $cities = [['طرابلس',10],['بنغازي',25],['مصراتة',20],['الزاوية',15],['زليتن',18],['الخمس',15],['سبها',35],['البيضاء',30],['طبرق',40],['درنة',35],['أجدابيا',30],['سرت',25],['غريان',15],['ترهونة',15],['بني وليد',20],['نالوت',20],['يفرن',18],['جادو',18],['الزنتان',20],['رقدالين',25],['زوارة',20],['صبراتة',18],['صرمان',18],['قصر بن غشير',20],['المرج',28],['الكفرة',45]];
    foreach ($cities as $i=>$c) $ins("INSERT INTO cities(name,fee,duration,sort_order,visible) VALUES(?,?,?, ?,1)", [$c[0],$c[1], $c[1]<=15?'24-48 ساعة':'2-4 أيام', $i]);
    // شرائح وبنرات
    foreach ([['تشكيلة 2026 وصلت','أحذية رياضية وكلاسيكية بألوان جديدة','تسوق الآن','products.php','assets/img/shoe1.jpg'],
              ['عروض حتى 25%','خصومات على مختارات الموسم لفترة محدودة','شاهد العروض','products.php?offers=1','assets/img/shoe4.jpg'],
              ['الدفع عند الاستلام','اطلب الآن وادفع عند وصول طلبك لباب البيت','اطلب الآن','products.php','assets/img/shoe7.jpg']] as $i=>$s)
        $ins("INSERT INTO hero_slides(title,subtitle,btn_text,btn_link,image,sort_order,visible) VALUES(?,?,?,?,?,?,1)", [...$s,$i]);
    $ins("INSERT INTO banners(title,subtitle,btn_text,btn_link,image,sort_order,visible) VALUES(?,?,?,?,?,0,1)", ['خصم إضافي عند الدفع عند الاستلام','توصيل سريع داخل طرابلس خلال 24-48 ساعة','تسوق الآن','products.php','assets/img/shoe2.jpg']);
    $ins("INSERT INTO coupons(code,type,value,min_order,max_uses,active) VALUES('STEP10','percent',10,0,0,1)", []);
    foreach ([['أحمد (تجريبي)','الحذاء مريح والتوصيل وصل بسرعة، تجربة ممتازة.'],['سارة (تجريبي)','المقاسات مضبوطة والجودة أفضل مما توقعت.'],['محمد (تجريبي)','تعامل راقٍ وتبديل المقاس كان سهلاً.']] as $i=>$t)
        $ins("INSERT INTO testimonials(name,text,rating,sort_order,visible) VALUES(?,?,5,?,1)", [$t[0],$t[1],$i]);
    foreach ([['هل المنتجات أصلية؟','نعم، جميع منتجاتنا أصلية وبضمان المتجر ضد عيوب الصناعة.'],
              ['كم مدة التوصيل؟','داخل طرابلس 24-48 ساعة، وباقي المدن 2-4 أيام حسب المدينة.'],
              ['ما طرق الدفع؟','الدفع عند الاستلام، حوالة مصرفية، أو بالبطاقة (مصرفية/تداول/سداد) ويؤكد فريقنا الطلب هاتفياً قبل الشحن.'],
              ['هل يمكن الإرجاع أو الاستبدال؟','يمكن الاستبدال والإرجاع خلال مدة الإرجاع المعلنة في المتجر بحالة المنتج الأصلية.'],
              ['كيف أختار مقاسي؟','استخدم دليل المقاسات في صفحة المنتج، وإذا احترت بين مقاسين اختر الأكبر.']] as $i=>$f)
        $ins("INSERT INTO faqs(question,answer,sort_order,visible) VALUES(?,?,?,1)", [$f[0],$f[1],$i]);
    // إعدادات افتراضية
    $defaults = default_settings(); $defaults['store_name'] = $storeName;
    $st = $pdo->prepare("INSERT INTO settings(k,v) VALUES(?,?)");
    foreach ($defaults as $k=>$v) { try { $st->execute([$k,(string)$v]); } catch (Throwable $e) {} }
}
function default_settings(): array { return [
    'store_name'=>'الخطوة','store_desc'=>'متجر أحذية — بيانات تجريبية قابلة للتعديل من لوحة الأدمن','currency'=>'د.ل',
    'phone'=>'+218910000000','whatsapp'=>'218910000000','email'=>'info@example.ly','address'=>'طرابلس، ليبيا',
    'hours'=>'السبت-الخميس 10ص-10م','copyright'=>'© 2026 الخطوة — جميع الحقوق محفوظة','logo'=>'',
    'facebook'=>'','instagram'=>'','tiktok'=>'','telegram_link'=>'','maps_link'=>'','public_url'=>'',
    'topbar_show'=>'1','topbar_text'=>'توصيل سريع لكل المدن الليبية — شحن مجاني فوق {free_shipping} — الدفع عند الاستلام في {store}',
    'free_shipping_over'=>'500','delivery_enabled'=>'1','default_fee'=>'20','return_days'=>'14',
    'sec_categories'=>'1','sec_featured'=>'1','sec_new'=>'1','sec_bestsellers'=>'1','sec_offers'=>'1','sec_banners'=>'1','sec_brands'=>'1','sec_testimonials'=>'1','sec_why'=>'1','sec_count'=>'8','theme_preset'=>'paper','glow_color'=>'#e63329',
    'cod_enabled'=>'1','payment_methods'=>"حوالة مصرفية\nبطاقة مصرفية / تداول / سداد",'force_account'=>'0','prices_include_delivery'=>'0','min_order'=>'0',
    'sound_alert'=>'1','notify_email'=>'','notify_email_on'=>'0','notify_whatsapp'=>'','notify_whatsapp_on'=>'0','callmebot_key'=>'',
    'seo_title'=>'الخطوة — متجر أحذية','seo_desc'=>'أحذية رياضية وكلاسيكية مع توصيل لكل المدن والدفع عند الاستلام','seo_keywords'=>'أحذية,سنيكرز,رياضي,كلاسيك','og_image'=>'',
    'ga_id'=>'','meta_pixel'=>'','tiktok_pixel'=>'','custom_head'=>'',
    'popup_on'=>'0','popup_title'=>'خصم خاص لك!','popup_text'=>'استخدم الكود التالي عند إتمام الطلب','popup_coupon'=>'STEP10','popup_delay'=>'5',
    'maintenance'=>'0','maintenance_msg'=>'المتجر مغلق مؤقتاً للصيانة، نعود قريباً',
    'about_intro'=>'متجر أحذية يقدم تشكيلات رياضية وكلاسيكية للرجال والنساء والأطفال (نص تجريبي قابل للتعديل).',
    'about_delivery'=>'التوصيل خلال 24-72 ساعة حسب المدينة، والدفع عند الاستلام متاح لكل المدن.',
    'about_returns'=>'الاستبدال والإرجاع خلال مدة الإرجاع المعلنة بحالة المنتج الأصلية، وعيوب الصناعة مشمولة بالضمان.',
    'intro_on'=>'1','intro_badge'=>'تشكيلة 2026 الجديدة','intro_title'=>'','intro_desc'=>'','intro_logo'=>'','intro_opacity'=>'18','intro_btn'=>'تسوق الآن','intro_link'=>'products.php',
    'resend_key'=>'','resend_from'=>'','resend_to'=>'','telegram_chat'=>'','telegram_token'=>'',
    'loyalty_on'=>'1','point_value'=>'0.1','points_per_100'=>'10','points_min_redeem'=>'100','points_max_pct'=>'20',
    'vip_on'=>'1','vip_silver_min'=>'1000','vip_silver_pct'=>'3','vip_gold_min'=>'3000','vip_gold_pct'=>'5','vip_platinum_min'=>'7000','vip_platinum_pct'=>'10',
    'login_max_fail'=>'5','login_lock_min'=>'15','login_idle_min'=>'30','login_remember_days'=>'7',
];}
