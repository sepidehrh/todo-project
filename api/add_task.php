<?php
header("Content-Type: application/json");
require '../db.php';

$data = json_decode(file_get_contents("php://input"), true);
$title = $data['title'] ?? '';

if (!empty($title)) {
    $stmt = $conn->prepare("INSERT INTO todos (title) VALUES (?)");
    $stmt->bind_param("s", $title);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "تسک اضافه شد"]);
    } else {
        echo json_encode(["status" => "error", "message" => "خطا در اضافه کردن تسک"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "عنوان تسک خالی است"]);
}
?>