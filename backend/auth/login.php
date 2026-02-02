<?php
require "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"] ?? "";
$password = $data["password"] ?? "";

if (!$email || !$password) {
    echo json_encode(["error" => "Email and password required"]);
    exit;
}

/* find user */
$stmt = $conn->prepare("SELECT id,name,email,password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["error" => "User not found"]);
    exit;
}

$user = $result->fetch_assoc();

/* verify password */
if (!password_verify($password, $user["password"])) {
    echo json_encode(["error" => "Invalid password"]);
    exit;
}

/* success */
echo json_encode([
    "message" => "Login successful",
    "user" => [
        "id" => $user["id"],
        "name" => $user["name"],
        "email" => $user["email"]
    ]
]);
?>
