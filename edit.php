<?php
require 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // دریافت اطلاعات تسک
    $stmt = $conn->prepare("SELECT * FROM todos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $task = $result->fetch_assoc();
    
    if (!$task) {
        die("تسک یافت نشد!");
    }
} else {
    die("خطا: ID مشخص نشده است!");
}

// ذخیره تغییرات
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_task = $_POST['title'];

    $stmt = $conn->prepare("UPDATE todos SET title = ? WHERE id = ?");
    $stmt->bind_param("si", $new_task, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ویرایش تسک</title>
</head>
<body>

    <h1>ویرایش تسک</h1>
    <form action="" method="POST">
        <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
        <button type="submit">ذخیره تغییرات</button>
    </form>
    
   
</body>
</html>
