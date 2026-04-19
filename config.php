<?php
// إعدادات الاتصال بقاعدة البيانات
$host = 'localhost';
$db_name = 'center_db';
$username = 'root';
$password = ''; // افتراضي في xampp

try {
    // إنشاء اتصال باستخدام PDO
    $pdo = new PDO("mysql:host={$host};dbname={$db_name};charset=utf8mb4", $username, $password, [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
    ]);
    $pdo->exec("SET CHARACTER SET utf8mb4");
    
    // إعداد نمط الأخطاء ليكون عبر الاستثناءات
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // جلب إعدادات الموقع
    $stmtSettings = $pdo->query("SELECT setting_key, setting_value FROM settings");
    $site_settings = [];
    while ($row = $stmtSettings->fetch(PDO::FETCH_ASSOC)) {
        $site_settings[$row['setting_key']] = $row['setting_value'];
    }

} catch (PDOException $e) {
    // في حال فشل الاتصال، عرض رسالة الخطأ
    // في بيئة الإنتاج يجب إخفاء الخطأ وتسجيله في ملف
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>
