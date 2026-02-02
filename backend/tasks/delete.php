<?php
require "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id"] ?? "";

if (!$id) {
    echo json_encode(["error" => "Task ID required"]);
    exit;
}

/* delete task */
$stmt = $conn->prepare("DELETE FROM tasks WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["message" => "Task deleted successfully"]);
} else {
    echo json_encode(["error" => "Delete failed"]);
}
?>
