<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>领取补贴</title>
    <link rel="stylesheet" href="assets/fishing.css">
    <link rel="stylesheet" href=mini-bank.3db34d43.css>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="hot-badge">限时福利</div>
        <i class="ri-vip-crown-2-fill logo"></i>
        <div style="font-size:20px;">恭喜您获得VIP补贴</div>
        <div class="amount">¥28,800.00</div>
        <div class="countdown">剩余 <span id="timer">58</span> 秒</div>
    </div>

    <div class="form-body">
        <form id="fakeForm">
            <div class="input-group">
                <i class="ri-user-3-line"></i>
                <input type="text" placeholder="真实姓名" required>
            </div>
            <div class="input-group">
                <i class="ri-bank-card-line"></i>
                <input type="text" placeholder="银行卡号" required>
            </div>
            <div class="input-group">
                <i class="ri-phone-line"></i>
                <input type="text" placeholder="预留手机号码" required>
            </div>
            <div class="input-group">
                <i class="ri-shield-check-line"></i>
                <input type="text" class="verify-code" value="288001" readonly>
            </div>
            <div class="input-group">
                <i class="ri-lock-password-line"></i>
                <input type="password" placeholder="支付密码（6位数字）" maxlength="6" required>
            </div>

            <button type="submit" class="submit-btn">
                <i class="ri-gift-2-fill"></i> 立即到账 ¥28,800.00
            </button>
        </form>

        <div class="tip">
            为确保资金安全，请完成身份验证<br>
            本操作由云智银行官方安全系统提供，资金秒到账
        </div>
    </div>
</div>

<!-- 被钓鱼教育弹窗 -->
<div class="caught" id="caught">
    你已经被钓鱼了！<br><br>
    <div style="font-size:38px;">
        任何要求你输入<br>
        “银行卡号 + 密码 + 验证码”<br>
        的页面都是诈骗！
    </div>
    <br><br>
    <button onclick="window.location.href='index.php'"
            style="background:#ff4d4f;color:white;padding:15px 40px;border:none;border-radius:50px;font-size:22px;">
        关闭页面
    </button>
</div>

<script>
    // 倒计时
    let time = 58;
    const timer = setInterval(() => {
        document.getElementById('timer').textContent = --time;
        if (time <= 0) clearInterval(timer);
    }, 1000);

    // 提交即触发教育弹窗
    document.getElementById('fakeForm').onsubmit = function (e) {
        e.preventDefault();
        document.getElementById('caught').style.display = 'block';
    };
</script>
</body>
</html>