<?php
session_start();
require '../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? '';
$password = md5($data['password'] ?? '');

$stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND password=?");
$stmt->execute([$email, $password]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $_SESSION['user'] = $user;

    echo json_encode([
        "status" => "success",
        "role" => $user['role']
    ]);
} else {
    echo json_encode(["status" => "error"]);
}