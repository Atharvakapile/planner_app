<?php

$host = "localhost";
$user = "root";
$pass = "";        // XAMPP default is empty
$db   = "planner_app";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed"]));
}

header("Content-Type: application/json");

?>
