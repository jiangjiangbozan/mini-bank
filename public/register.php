<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>注册</title>
    <link rel="stylesheet" href="assets/register.css">
    <link rel="stylesheet" href="assets/global.css">
    <link rel="stylesheet" href=mini-bank.3db34d43.css>
    <link rel=stylesheet href=mini-bank.b2d428f6.css>
</head>
<body>

<div class="card" data-aos="zoom-in" data-aos-duration="800" data-aos-easing="ease-out-cubic">
    <h2 data-aos="fade-down" data-aos-delay="100">用户注册</h2>

    <?php if (!empty($_SESSION['register_error'] ?? '')): ?>
        <div class="alert error" data-aos="fade-up" data-aos-delay="150">
            <?= htmlspecialchars($_SESSION['register_error']); unset($_SESSION['register_error']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['register_success'] ?? '')): ?>
        <div class="alert success" data-aos="fade-up" data-aos-delay="150">
            <?= htmlspecialchars($_SESSION['register_success']) ?>
        </div>
        <?php unset($_SESSION['register_success']); ?>
    <?php endif; ?>

    <form id="registerForm">

        <div class="input-group" data-aos="fade-right" data-aos-delay="200">
            <i class="ri-user-add-line"></i>
            <label>
                <input type="text" name="username" placeholder="用户名（唯一）" required>
            </label>
        </div>

        <div class="input-group" data-aos="fade-left" data-aos-delay="250">
            <i class="ri-lock-2-line"></i>
            <label>
                <input type="password" name="password" placeholder="密码（至少 6 位）" required>
            </label>
        </div>

        <button type="submit" class="btn register" data-aos="zoom-in" data-aos-delay="300">
            <i class="ri-user-smile-line"></i> 创建账户
        </button>
    </form>

    <div class="tips" data-aos="fade-up" data-aos-delay="400">
        <p><i class="ri-arrow-go-back-line"></i> 已有账号？
            <a href="index.php">立即登录</a>
        </p>
    </div>
</div>

<script src=mini-bank.a626c0d9.js></script>
<script src="./js/register.js"></script>
<script>
    

    AOS.init();</script>
<?php if (!empty($_GET['success'])): ?>
    <script>
        // 延迟 3 秒后跳转到登录页
        setTimeout(() => {
            window.location.href = "index.php";
        }, 3000);
    </script>
<?php endif; ?>
</body>
</html>
