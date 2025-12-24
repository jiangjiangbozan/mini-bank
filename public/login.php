<div class="card" data-aos="zoom-in" data-aos-duration="800" data-aos-easing="ease-out-cubic">
    <h2 data-aos="fade-down" data-aos-delay="100">系统登录</h2>
    <?php if (!empty($_SESSION['login_error'] ?? '')): ?>
        <div class="alert error" data-aos="fade-up" data-aos-delay="150">
            <?php echo htmlspecialchars($_SESSION['login_error']);
            unset($_SESSION['login_error']); ?>
        </div>
    <?php endif; ?>

    <form action="./api/login.php" method="post">
        <div class="input-group" data-aos="fade-right" data-aos-delay="200">
            <i class="ri-user-3-line"></i>
            <label>
                <input type="text" name="username" placeholder="用户名" required autofocus>
            </label>
        </div>
        <div class="input-group" data-aos="fade-left" data-aos-delay="250">
            <i class="ri-lock-password-line"></i>
            <label>
                <input type="password" name="password" placeholder="密码" required>
            </label>
        </div>
        <div class="options" data-aos="fade-up" data-aos-delay="300">
            <label><input type="checkbox" name="remember"> 记住我</label>
        </div>
        <button type="submit" class="btn login" data-aos="zoom-in" data-aos-delay="350">
            <i class="ri-login-circle-line"></i> 立即登录
        </button>
    </form>

    <div class="tips" data-aos="fade-up" data-aos-delay="400">
        <p><i class="ri-information-line"></i> 测试账号：admin / 123456</p>
        <p><i class="ri-user-add-line"></i> 还没有账号？ <a href="register.php">立即注册</a></p>
    </div>
</div>