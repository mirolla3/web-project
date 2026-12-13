<?php
session_start();

// مسح كل بيانات الـ Session
$_SESSION = [];

// حذف ملف الـ Session Cookie من المتصفح لو موجود
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// إنهاء الـ Session بالكامل
session_destroy();

// تحويل المستخدم لصفحة تسجيل الدخول
header("Location: login.php");
exit;