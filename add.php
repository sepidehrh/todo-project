<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    
    $user_id = $_SESSION['id']; // دریافت شناسه کاربر از سشن
    
    
    if (!empty($title)) {
        $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); // جلوگیری از XSS

        $stmt = $conn->prepare("INSERT INTO todos (title, user_id, status) VALUES (?, ?, 0)");
        $stmt->bind_param("si", $title, $user_id);

        if ($stmt->execute()) {
            header("Location: index.php?success=1"); // موفقیت‌آمیز بودن ثبت
            exit();
        } else {
            echo "خطا در افزودن تسک: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "عنوان تسک نمی‌تواند خالی باشد!";
    }
}

$conn->close();
?>