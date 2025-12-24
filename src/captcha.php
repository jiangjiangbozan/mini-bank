<?php
session_start();

// 生成 4 位随机验证码
$code = strval(rand(1000, 9999));

// 写到 session
$_SESSION['captcha_code'] = $code;

// 返回 JSON
echo json_encode([
    "code" => $code
]);
