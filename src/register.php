<?php
session_start();
header('Content-Type: application/json');

$pdo = require __DIR__ . '/../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

if ($username === '' || strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => '请输入有效用户名，密码至少 6 位']);
    exit;
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetchColumn()) {
    echo json_encode(['success' => false, 'message' => '该用户名已被占用']);
    exit;
}

$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("INSERT INTO users (username, password, total_asset) VALUES (?, ?, 10000)");
$stmt->execute([$username, $hash]);

echo json_encode(['success' => true, 'message' => '注册成功，请登录']);
exit;
