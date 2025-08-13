<?php
$host = "localhost"; // آدرس سرور MySQL
$user = "root"; // نام کاربری MySQL (معمولاً root هست)
$pass = "123456789"; // اگه پسوردی گذاشتی، اینجا وارد کن
$dbname = "todo_db"; // اسم دیتابیس که قبلاً ساختیم

// اتصال به دیتابیس
$conn = new mysqli( $host, $user, $pass, $dbname);

// بررسی اتصال
if ($conn->connect_error) {
    die("اتصال به دیتابیس ناموفق: " . $conn->connect_error);
}

// تنظیم کاراکتر UTF-8 برای پشتیبانی از فارسی
$conn->set_charset("utf8");

// پیام موفقیت (برای تست)
//echo "اتصال به دیتابیس با موفقیت انجام شد!";
?>
