<?php
require_once __DIR__ . "/../config/db.php";

header("Content-Type: application/json");

$user_id = $_GET["user_id"] ?? null;

if (!$user_id) {
    echo json_encode(["error" => "User id required"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT u.name, u.email, p.phone, p.bio, p.college, p.department
    FROM users u
    LEFT JOIN user_profiles p ON u.id = p.user_id
    WHERE u.id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$profile = $result->fetch_assoc();

echo json_encode($profile ?: []);
