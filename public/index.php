<?php
session_start();

require '../config/config.php';

// 判断登录状态
$welcome = !empty($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($welcome): ?>
        <title>首页</title>
    <?php else: ?>
        <title>登录</title>
    <?php endif; ?>
    <!-- 第三方库 -->
    <link rel=stylesheet href=mini-bank.b2d428f6.css>
    <link rel=stylesheet href=mini-bank.b8f765d3.css>
    <link rel=stylesheet href=mini-bank.3db34d43.css>
    <!-- 全局样式 -->
    <link rel="stylesheet" href="assets/global.css">
    <!-- 页面样式 -->
    <?php if ($welcome): ?>
        <link rel="stylesheet" href="assets/bank.css">
    <?php else: ?>
        <link rel="stylesheet" href="assets/login.css">
    <?php endif; ?>
</head>
<body>
<?php if ($welcome): ?>
    <?php include 'bank.php'; ?>
<?php else: ?>
    <?php include 'login.php'; ?>
<?php endif; ?>

<?php if ($welcome): ?>
    <div class="modal" id="actionModal">
        <div class="modal-content" data-aos="zoom-in">
            <span class="close-modal">&times;</span>
            <div class="modal-header">
                <h3 id="modalTitle">操作详情</h3>
            </div>
            <div class="modal-body">
                <p id="modalMessage">这里将显示操作详情...</p>
            </div>
            <div class="modal-footer">
                <button class="btn confirm">确认</button>
                <button class="btn cancel">取消</button>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($welcome): ?>
    <script src="js/bank.js"></script>
<?php else: ?>
    <script src="js/login.js"></script>
<?php endif; ?>
<script src=mini-bank.a626c0d9.js></script>
<script>

    // 初始化AOS
    AOS.init({
        duration: 800, // 动画持续时间（毫秒）
        easing: 'ease-out-cubic', // 缓动函数
        once: false, // 动画是否只执行一次
        mirror: true, // 滚动回来时是否再次执行动画
        offset: 100, // 触发动画的偏移量（像素）
        delay: 100, // 延迟（毫秒）
    });
</script>
</body>
</html>