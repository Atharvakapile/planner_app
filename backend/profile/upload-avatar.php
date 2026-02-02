<?php
require_once __DIR__ . "/../config/db.php";

header("Content-Type: application/json");

$user_id = $_POST["user_id"] ?? null;

if (!$user_id || !isset($_FILES["avatar"])) {
    echo json_encode(["error" => "Invalid request"]);
    exit;
}

$uploadDir = "../../uploads/avatars/";

$ext = pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION);
$filename = "avatar_" . $user_id . "_" . time() . "." . $ext;

$targetPath = $uploadDir . $filename;

if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetPath)) {

    $stmt = $conn->prepare("
        UPDATE user_profiles
        SET avatar=?
        WHERE user_id=?
    ");

    $stmt->bind_param("si", $filename, $user_id);
    $stmt->execute();

    echo json_encode([
        "message" => "Uploaded",
        "avatar" => $filename
    ]);

} else {
    echo json_encode(["error" => "Upload failed"]);
}
