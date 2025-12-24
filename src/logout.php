<?php
session_start();

// 清空 session 数组
$_SESSION = [];

// 删除 session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

// 销毁 session
session_destroy();

// 删除 "记住我" Cookie
setcookie('remember_token', '', [
    'expires' => time() - 3600,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// 重定向到登录页
header("Location: /index.php");
exit;
