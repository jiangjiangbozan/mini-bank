<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(["success" => false, "message" => "未登录"]);
    exit;
}

$username = $_SESSION['username'];

// 接收参数
$toUser = trim($_POST['to_user'] ?? '');
$password = trim($_POST['password'] ?? '');
$captcha = trim($_POST['captcha'] ?? '');
$amount = (float)($_POST['amount'] ?? 0);
$captcha_disabled = ($_POST['captcha_disabled'] ?? '0') === '1';  // 是否用户主动关闭

// 情况1：用户明确关闭了验证码（通过 captcha_disabled=1）
if ($captcha_disabled) {
    // 允许跳过验证码（用户主动选择低安全模式）
} else {
    // 情况2：用户没有关闭滑块 → 必须提供正确验证码
    if ($captcha === '' || !isset($_SESSION['captcha_code']) || $captcha !== $_SESSION['captcha_code']) {
        echo json_encode(["success" => false, "message" => "验证码错误或未填写"]);
        exit;
    }
}

// 基本校验
if ($toUser === '' || $password === '' || $amount <= 0) {
    echo json_encode(["success" => false, "message" => "参数错误"]);
    exit;
}

$dbPath = dirname(__DIR__) . '/config/login_demo.db';

// 检查数据库文件是否存在
if (!file_exists($dbPath)) {
    echo json_encode(["success" => false, "message" => "系统错误：数据库文件不存在"]);
    exit;
}

// 打开数据库
try {
    $db = new SQLite3($dbPath);
    $db->enableExceptions(true); // 启用异常，便于调试
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "系统错误：数据库连接失败"]);
    exit;
}

// 验证密码
$stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
$stmt->bindValue(':username', $username);
$result = $stmt->execute();

if (!$result) {
    echo json_encode(["success" => false, "message" => "系统错误：查询失败"]);
    exit;
}

$userData = $result->fetchArray(SQLITE3_ASSOC);

if (!$userData) {
    echo json_encode(["success" => false, "message" => "用户不存在"]);
    exit;
}

if (!password_verify($password, $userData['password'])) {
    echo json_encode(["success" => false, "message" => "密码错误"]);
    exit;
}

// 检查对方账户是否存在
$stmt2 = $db->prepare("SELECT * FROM users WHERE username = :toUser");
$stmt2->bindValue(':toUser', $toUser);
$toResult = $stmt2->execute();

if (!$toResult) {
    echo json_encode(["success" => false, "message" => "系统错误：查询失败"]);
    exit;
}

$toRow = $toResult->fetchArray(SQLITE3_ASSOC);

if (!$toRow) {
    echo json_encode(["success" => false, "message" => "收款人不存在"]);
    exit;
}

// 检查是否转给自己
if ($username === $toUser) {
    echo json_encode(["success" => false, "message" => "不能转账给自己"]);
    exit;
}

// 检查余额
if ($userData['total_asset'] < $amount) {
    echo json_encode(["success" => false, "message" => "余额不足"]);
    exit;
}

// 开始事务
$db->exec("BEGIN TRANSACTION");

try {
    // 扣款
    $update1 = $db->prepare("UPDATE users SET total_asset = total_asset - :amt WHERE username = :u");
    $update1->bindValue(":amt", $amount);
    $update1->bindValue(":u", $username);

    if (!$update1->execute()) {
        throw new RuntimeException("扣款失败");
    }

    // 加款
    $update2 = $db->prepare("UPDATE users SET total_asset = total_asset + :amt WHERE username = :u");
    $update2->bindValue(":amt", $amount);
    $update2->bindValue(":u", $toUser);

    if (!$update2->execute()) {
        throw new RuntimeException("加款失败");
    }

    // 提交事务
    $db->exec("COMMIT");

    // 更新 session 里的余额
    $_SESSION['total_asset'] -= $amount;

    // 记录转账记录
    $logStmt = $db->prepare("INSERT INTO transactions (from_user, to_user, amount, timestamp) VALUES (:from, :to, :amt, :time)");
    $logStmt->bindValue(':from', $username);
    $logStmt->bindValue(':to', $toUser);
    $logStmt->bindValue(':amt', $amount);
    $logStmt->bindValue(':time', date('Y-m-d H:i:s'));
    $logStmt->execute();

    echo json_encode(["success" => true, "message" => "转账成功"]);

} catch (Exception $e) {
    // 回滚事务
    $db->exec("ROLLBACK");
    echo json_encode(["success" => false, "message" => "系统错误，请稍后再试"]);
}

// 关闭数据库连接
$db->close();