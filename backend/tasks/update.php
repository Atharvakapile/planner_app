<?php
require "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id"] ?? "";
$title = $data["title"] ?? "";
$description = $data["description"] ?? "";
$due_date = $data["due_date"] ?? null;
$priority = $data["priority"] ?? "medium";
$status = $data["status"] ?? "pending";

if (!$id) {
    echo json_encode(["error" => "Task ID required"]);
    exit;
}

/* update task */
$stmt = $conn->prepare("
    UPDATE tasks
    SET title=?, description=?, due_date=?, priority=?, status=?
    WHERE id=?
");

$stmt->bind_param("sssssi", $title, $description, $due_date, $priority, $status, $id);

if ($stmt->execute()) {
    echo json_encode(["message" => "Task updated successfully"]);
} else {
    echo json_encode(["error" => "Update failed"]);
}
?>
