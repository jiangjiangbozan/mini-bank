<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    exit;
}

// 接收用户偏好：是否希望关闭验证码校验
$prefer_no_captcha = ($_POST['prefer_no_captcha'] ?? '0') === '1';

$_SESSION['prefer_no_captcha'] = $prefer_no_captcha;  // 存入 Session

echo json_encode(["success" => true]);
?>