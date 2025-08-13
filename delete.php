<?php
session_start();
require 'db.php'; // اتصال به دیتابیس

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id']; // دریافت ID تسک
    $user_id = $_SESSION['id']; // شناسه کاربر لاگین‌شده

    $stmt = $conn->prepare("DELETE FROM todos WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id,$user_id);
    $stmt->execute();
    $stmt->close();
}
    header("Location: index.php"); // بازگشت به صفحه اصلی
    exit();

?>