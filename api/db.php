// db.php - اتصال به دیتابیس
<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'todo_db';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

// get_tasks.php - دریافت لیست تسک‌ها
<?php
require 'db.php';

$sql = "SELECT * FROM todos";
$result = $conn->query($sql);

$tasks = [];
while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode($tasks);
?>

// add_task.php - اضافه کردن تسک جدید
<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$title = $data['title'];

$sql = "INSERT INTO todos (title) VALUES (?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $title);
$stmt->execute();

echo json_encode(["message" => "Task added successfully"]);
?>

// update_task.php - ویرایش تسک
<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];
$title = $data['title'];

$sql = "UPDATE todos SET title = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $title, $id);
$stmt->execute();

echo json_encode(["message" => "Task updated successfully"]);
?>

// delete_task.php - حذف تسک
<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];

$sql = "DELETE FROM todos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

echo json_encode(["message" => "Task deleted successfully"]);
?>
