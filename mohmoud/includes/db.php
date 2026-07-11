<?php
// إعدادات الاتصال بقاعدة البيانات
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fashion_store';

$db = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($db->connect_errno) {
    die('فشل الاتصال بقاعدة البيانات: ' . $db->connect_error);
}
$db->set_charset('utf8mb4');

function db_prepare($sql) {
    global $db;
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        die('خطأ في جملة SQL: ' . $db->error);
    }
    return $stmt;
}
