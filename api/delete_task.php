<?php
header("Content-Type: application/json");
require '../db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? '';

if (!empty($id)) {
    $stmt = $conn->prepare("DELETE FROM todos WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "تسک حذف شد"]);
    } else {
        echo json_encode(["status" => "error", "message" => "خطا در حذف تسک"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID ارسال نشده است"]);
}
?>