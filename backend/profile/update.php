<?php
require_once __DIR__ . "/../config/db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$user_id   = $data["user_id"] ?? null;
$phone     = $data["phone"] ?? "";
$bio       = $data["bio"] ?? "";
$college   = $data["college"] ?? "";
$department= $data["department"] ?? "";

if (!$user_id) {
    echo json_encode(["error" => "User id required"]);
    exit;
}

/* check if exists */
$check = $conn->prepare("SELECT id FROM user_profiles WHERE user_id=?");
$check->bind_param("i", $user_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {

    /* update */
    $stmt = $conn->prepare("
        UPDATE user_profiles
        SET phone=?, bio=?, college=?, department=?
        WHERE user_id=?
    ");

    $stmt->bind_param("ssssi", $phone, $bio, $college, $department, $user_id);
    $stmt->execute();

} else {

    /* insert */
    $stmt = $conn->prepare("
        INSERT INTO user_profiles (user_id, phone, bio, college, department)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("issss", $user_id, $phone, $bio, $college, $department);
    $stmt->execute();
}

echo json_encode(["message" => "Profile saved"]);
