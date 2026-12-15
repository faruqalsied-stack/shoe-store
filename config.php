<?php
// إعدادات قاعدة البيانات — متغيرات البيئة تتجاوز كل شيء (Render/استضافة)
if (getenv('DB_HOST')) {
    return ['driver'=>'mysql','sqlite_path'=>getenv('SQLITE_PATH') ?: __DIR__.'/data/store.sqlite',
        'mysql'=>['host'=>getenv('DB_HOST'),'name'=>getenv('DB_NAME')?:'shoe_store',
        'user'=>getenv('DB_USER')?:'root','pass'=>getenv('DB_PASS')?:'','charset'=>'utf8mb4']];
}
if (getenv('SQLITE_PATH') || getenv('DB_DRIVER')) {
    return ['driver'=>getenv('DB_DRIVER') ?: 'sqlite','sqlite_path'=>getenv('SQLITE_PATH') ?: __DIR__.'/data/store.sqlite',
        'mysql'=>['host'=>'localhost','name'=>'shoe_store','user'=>'root','pass'=>'','charset'=>'utf8mb4']];
}
$local = __DIR__ . '/config.local.php';
if (file_exists($local)) { return require $local; }
return ['driver'=>getenv('DB_DRIVER') ?: 'sqlite',
    'sqlite_path'=>getenv('SQLITE_PATH') ?: __DIR__ . '/data/store.sqlite',
    'mysql'=>['host'=>'localhost','name'=>'shoe_store','user'=>'root','pass'=>'','charset'=>'utf8mb4']];
