<?php
require "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data["user_id"] ?? "";
$title = $data["title"] ?? "";
$description = $data["description"] ?? "";
$due_date = $data["due_date"] ?? null;
$priority = $data["priority"] ?? "medium";

/* validation */
if (!$user_id || !$title) {
    echo json_encode(["error" => "User ID and title required"]);
    exit;
}

/* insert */
$stmt = $conn->prepare("
    INSERT INTO tasks (user_id, title, description, due_date, priority)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param("issss", $user_id, $title, $description, $due_date, $priority);

if ($stmt->execute()) {
    echo json_encode(["message" => "Task created successfully"]);
} else {
    echo json_encode(["error" => "Failed to create task"]);
}
?>
