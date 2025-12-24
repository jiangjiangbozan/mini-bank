<?php

use Random\RandomException;

session_start();
// 加载 PDO
$pdo = require __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputUsername = trim($_POST['username'] ?? '');
    $inputPassword = $_POST['password'] ?? '';
    $shouldRemember = !empty($_POST['remember']);

    if ($inputUsername !== '' && $inputPassword !== '') {
        $statement = $pdo->prepare("SELECT id, username, password, total_asset FROM users WHERE username = ? LIMIT 1");
        $statement->execute([$inputUsername]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($inputPassword, $user['password'])) {
            // 登录成功：设置 Session
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['total_asset'] = (float)$user['total_asset'];

            // 记住我功能 (Cookie)
            if ($shouldRemember) {
                try {
                    $token = bin2hex(random_bytes(32));
                } catch (RandomException $e) {
                    // 1. 记录异常日志
                    error_log('生成记住我Token失败：' . $e->getMessage() . ' | 行号：' . $e->getLine());
                    // 2. 兜底生成Token（避免token为空，保障功能可用）
                    $token = bin2hex(openssl_random_pseudo_bytes(32));
                }
                setcookie('remember_token', $token, [
                    'expires' => time() + 3600 * 24 * 7, // 设置过期时间
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            }

            echo json_encode(['success' => true, 'message' => '登录成功，正在跳转...']);
            exit;
        }
    }

    // 登录失败 JSON
    http_response_code(401); // 设置 HTTP 状态码为未授权
    echo json_encode(['success' => false, 'message' => '用户名或密码错误']);
    exit;
}