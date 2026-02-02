<?php
require "../config/db.php";

$user_id = $_GET["user_id"] ?? "";

if (!$user_id) {
    echo json_encode(["error" => "User ID required"]);
    exit;
}

/* fetch tasks */
$stmt = $conn->prepare("
    SELECT id, title, description, due_date, priority, status, created_at
    FROM tasks
    WHERE user_id = ?
    ORDER BY created_at DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$tasks = [];

while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode($tasks);
?>
