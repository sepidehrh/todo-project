<?php
require 'db.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // دریافت وضعیت فعلی
    $stmt = $conn->prepare("SELECT status FROM todos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $task = $result->fetch_assoc();

    if ($task) {
        $new_status = $task['status'] ? 0 : 1; // اگر ۱ بود، ۰ کن و برعکس
        $stmt = $conn->prepare("UPDATE todos SET status = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_status, $id);
        $stmt->execute();
    }
}

header("Location: index.php");
exit();
?>
