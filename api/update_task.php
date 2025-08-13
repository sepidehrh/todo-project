<?php
header("Content-Type: application/json");
require '../db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? '';
$title = $data['title'] ?? '';

if (!empty($id) && !empty($title)) {
    $stmt = $conn->prepare("UPDATE todos SET title = ? WHERE id = ?");
    $stmt->bind_param("si", $title, $id);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "تسک ویرایش شد"]);
    } else {
        echo json_encode(["status" => "error", "message" => "خطا در ویرایش تسک"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "اطلاعات کافی نیست"]);
}
?>