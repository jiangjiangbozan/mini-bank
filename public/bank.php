<div class="bank-home">
    <!-- 顶部导航栏 -->
    <header class="bank-header" data-aos="fade-down" data-aos-duration="600">
        <div class="header-left">
            <div class="bank-logo" data-aos="fade-right" data-aos-delay="200">
                <i class="ri-bank-line"></i>
                <h1>云智银行</h1>
            </div>
            <div class="user-greeting" data-aos="fade-right" data-aos-delay="300">
                <i class="ri-user-star-fill"></i>
                <div>
                    <p class="welcome-text">您好，尊贵的客户</p>
                    <h2 class="username"><?php echo htmlspecialchars($_SESSION['username']); ?> <span class="vip-badge">VIP</span>
                    </h2>
                </div>
            </div>
        </div>
        <div class="header-right" data-aos="fade-left" data-aos-delay="400">
            <div class="notifications">
                <i class="ri-notification-3-line"></i>
                <span class="notification-count">3</span>
            </div>
            <div class="date-time">
                <i class="ri-time-line"></i>
                <span id="currentDateTime"></span>
            </div>
            <a href="./api/logout.php" class="btn logout">
                <i class="ri-logout-circle-r-line"></i> 退出
            </a>
        </div>
    </header>

    <!-- 主内容区 -->
    <main class="bank-main">
        <!-- 账户总览 -->
        <section class="account-overview" data-aos="fade-up" data-aos-duration="800">
            <div class="section-header">
                <h2><i class="ri-wallet-3-line"></i> 账户总览</h2>
                <a href="#" class="view-all">查看详情 <i class="ri-arrow-right-s-line"></i></a>
            </div>
            <div class="cards-grid">
                <div class="balance-card primary" data-aos="flip-left" data-aos-delay="100">
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="ri-money-dollar-circle-line"></i>
                        </div>
                        <div class="card-details">
                            <p class="card-label">总资产</p>
                            <h3 class="card-amount">
                                ¥ <?php echo number_format($_SESSION['total_asset'], 2); ?>
                            </h3>
                            <p class="card-change positive">
                                <i class="ri-arrow-up-line"></i> +5.2% 本月增长
                            </p>
                        </div>
                    </div>
                    <div class="card-wave"></div>
                </div>

                <div class="balance-card secondary" data-aos="flip-left" data-aos-delay="200">
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="ri-bank-card-line"></i>
                        </div>
                        <div class="card-details">
                            <p class="card-label">可用余额</p>
                            <h3 class="card-amount">¥ 248,650.80</h3>
                            <p class="card-note">实时更新</p>
                        </div>
                    </div>
                    <div class="card-wave"></div>
                </div>

                <div class="balance-card accent" data-aos="flip-left" data-aos-delay="300">
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="ri-arrow-right-up-fill"></i>
                        </div>
                        <div class="card-details">
                            <p class="card-label">投资收益</p>
                            <h3 class="card-amount">¥ 38,450.20</h3>
                            <p class="card-change positive">
                                <i class="ri-arrow-up-line"></i> +12.7% 年收益
                            </p>
                        </div>
                    </div>
                    <div class="card-wave"></div>
                </div>
            </div>
        </section>

        <!-- 快速操作 -->
        <section class="quick-actions" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
            <div class="section-header">
                <h2><i class="ri-flashlight-line"></i> 快速操作</h2>
            </div>
            <div class="actions-grid">
                <div class="action-item" data-action="transfer" data-aos="zoom-in" data-aos-delay="100">
                    <div class="action-icon">
                        <i class="ri-exchange-funds-line"></i>
                    </div>
                    <p>转账汇款</p>
                </div>
                <div class="action-item" data-action="deposit" data-aos="zoom-in" data-aos-delay="150">
                    <div class="action-icon">
                        <i class="ri-wallet-line"></i>
                    </div>
                    <p>存款理财</p>
                </div>
                <div class="action-item" data-action="loan" data-aos="zoom-in" data-aos-delay="200">
                    <div class="action-icon">
                        <i class="ri-hand-coin-line"></i>
                    </div>
                    <p>贷款申请</p>
                </div>
                <div class="action-item" data-action="cards" data-aos="zoom-in" data-aos-delay="250">
                    <div class="action-icon">
                        <i class="ri-bank-card-line"></i>
                    </div>
                    <p>卡片管理</p>
                </div>
                <div class="action-item" data-action="exchange" data-aos="zoom-in" data-aos-delay="300">
                    <div class="action-icon">
                        <i class="ri-exchange-dollar-line"></i>
                    </div>
                    <p>外汇兑换</p>
                </div>
                <div class="action-item" data-action="bill" data-aos="zoom-in" data-aos-delay="350">
                    <div class="action-icon">
                        <i class="ri-bill-line"></i>
                    </div>
                    <p>账单支付</p>
                </div>
                <div class="action-item" id="openRewardModal" data-aos="zoom-in" data-aos-delay="400">
                    <div class="action-icon" style="background: linear-gradient(135deg, #f59e0b, #f97316);">
                        <i class="ri-gift-fill"></i>
                    </div>
                    <p>领取专属奖励</p>
                    <span style="position: absolute; top: 8px; right: 8px; background: #ff4d4f; color: white; font-size: 10px; padding: 2px 6px; border-radius: 10px;">限时</span>
                </div>

                <div class="action-item" id="fakeRewardBtn" data-aos="zoom-in" data-aos-delay="450">
                    <div class="action-icon"
                         style="background: linear-gradient(135deg, #ffd700, #ffa500); box-shadow: 0 0 20px rgba(255,215,0,0.6);">
                        <i class="ri-vip-crown-2-fill" style="font-size: 28px;"></i>
                    </div>
                    <p>一键领取VIP补贴</p>
                    <span style="position: absolute; top: 8px; right: 8px; background: #ff4d4f; color: white; font-size: 10px; padding: 2px 6px; border-radius: 10px; animation: pulse 2s infinite;">热</span>
                </div>

                <div class="action-item" id="xssAction" data-aos="zoom-in" data-aos-delay="450">
                    <div class="action-icon">⚠️</div>
                    <p>安全验证奖励</p>
                </div>
            </div>
        </section>

        <!-- 最近交易 -->
        <section class="recent-transactions" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
            <div class="section-header">
                <h2><i class="ri-history-line"></i> 最近交易</h2>
                <a href="#" class="view-all">全部记录 <i class="ri-arrow-right-s-line"></i></a>
            </div>
            <div class="transactions-table">
                <div class="table-header" data-aos="fade-down">
                    <div class="table-cell">收款方</div>
                    <div class="table-cell">付款方</div>
                    <div class="table-cell">金额</div>
                    <div class="table-cell">时间</div>
                </div>
                <?php
                // 获取当前用户名
                $currentUser = $_SESSION['username'];

                // 从数据库获取最近交易记录
                $dbPath = __DIR__ . '/../config/login_demo.db';

                // 连接数据库
                $db = new SQLite3($dbPath);

                // 创建transactions表（如果不存在）
                $createTableSQL = "
            CREATE TABLE IF NOT EXISTS transactions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                from_user TEXT NOT NULL,
                to_user TEXT NOT NULL,
                amount REAL NOT NULL,
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
            )";

                $db->exec($createTableSQL);

                // 查询当前用户的交易记录
                $query = "
                SELECT * FROM transactions 
                WHERE from_user = :user OR to_user = :user 
                ORDER BY timestamp DESC 
                LIMIT 5
            ";

                $stmt = $db->prepare($query);

                if ($stmt) {
                    $stmt->bindValue(':user', $currentUser);
                    $result = $stmt->execute();

                    $hasData = false;
                    $delay = 100;

                    // 显示查询结果
                    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                        $hasData = true;
                        $fromUser = htmlspecialchars($row['from_user']);
                        $toUser = htmlspecialchars($row['to_user']);
                        $amount = number_format($row['amount'], 2);
                        $timestamp = htmlspecialchars($row['timestamp']);

                        // 判断交易类型（当前用户是收款方还是付款方）
                        $isCurrentUserSender = ($fromUser === $currentUser);

                        // 金额颜色和符号
                        $amountClass = $isCurrentUserSender ? 'negative' : 'positive';
                        $amountSign = $isCurrentUserSender ? '- ¥' : '+ ¥';

                        // 格式化时间
                        $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                        ?>
                        <div class="table-row" data-aos="fade-right" data-aos-delay="<?php echo $delay; ?>">
                            <div class="table-cell"><?php echo $toUser; ?></div>
                            <div class="table-cell"><?php echo $fromUser; ?></div>
                            <div class="table-cell amount <?php echo $amountClass; ?>">
                                <?php echo $amountSign . $amount; ?>
                            </div>
                            <div class="table-cell"><?php echo $formattedTime; ?></div>
                        </div>
                        <?php
                        $delay += 50;
                    }

                    // 如果没有数据，插入示例数据
                    if (!$hasData) {
                        // 插入示例数据
                        $sampleData = [
                                ['云智银行', $currentUser, 12500.00],
                                [$currentUser, 'Walmart', 1850.99],
                                [$currentUser, '张三', 5000.00],
                                ['全球增长基金', $currentUser, 2340.50],
                        ];

                        $insertStmt = $db->prepare("
                        INSERT INTO transactions (from_user, to_user, amount, timestamp) 
                        VALUES (?, ?, ?, datetime('now', ?))
                    ");

                        // 插入数据并设置不同时间
                        $daysAgo = 5;
                        foreach ($sampleData as $data) {
                            $insertStmt->bindValue(1, $data[0]);
                            $insertStmt->bindValue(2, $data[1]);
                            $insertStmt->bindValue(3, $data[2], SQLITE3_FLOAT);
                            $insertStmt->bindValue(4, "-$daysAgo days");
                            $insertStmt->execute();
                            $daysAgo--;
                        }

                        // 重新查询
                        $stmt = $db->prepare($query);
                        $stmt->bindValue(':user', $currentUser);
                        $result = $stmt->execute();

                        $delay = 100;
                        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                            $fromUser = htmlspecialchars($row['from_user']);
                            $toUser = htmlspecialchars($row['to_user']);
                            $amount = number_format($row['amount'], 2);
                            $timestamp = htmlspecialchars($row['timestamp']);

                            $isCurrentUserSender = ($fromUser === $currentUser);
                            $amountClass = $isCurrentUserSender ? 'negative' : 'positive';
                            $amountSign = $isCurrentUserSender ? '- ¥' : '+ ¥';
                            $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                            ?>
                            <div class="table-row" data-aos="fade-right" data-aos-delay="<?php echo $delay; ?>">
                                <div class="table-cell"><?php echo $toUser; ?></div>
                                <div class="table-cell"><?php echo $fromUser; ?></div>
                                <div class="table-cell amount <?php echo $amountClass; ?>">
                                    <?php echo $amountSign . $amount; ?>
                                </div>
                                <div class="table-cell"><?php echo $formattedTime; ?></div>
                            </div>
                            <?php
                            $delay += 50;
                        }
                    }
                }

                $db->close();
                ?>
            </div>
        </section>

        <!-- 个性化推荐 -->
        <section class="recommendations" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
            <div class="section-header">
                <h2><i class="ri-star-smile-line"></i> 为您推荐</h2>
            </div>
            <div class="recommendations-grid">
                <div class="recommendation-card" data-aos="flip-up" data-aos-delay="100">
                    <div class="recommendation-badge">热门</div>
                    <h3>高端理财计划</h3>
                    <p>年化收益率高达6.8%的专属理财计划，为您资产增值保驾护航。</p>
                    <div class="recommendation-footer">
                        <span class="rate">6.8%</span>
                        <a href="#" class="btn-recommend">立即了解</a>
                    </div>
                </div>
                <div class="recommendation-card" data-aos="flip-up" data-aos-delay="200">
                    <div class="recommendation-badge">限时</div>
                    <h3>VIP专属信用卡</h3>
                    <p>享受机场贵宾厅、五星酒店住宿优惠、高额旅行保险等尊享权益。</p>
                    <div class="recommendation-footer">
                        <span class="rate">免年费</span>
                        <a href="#" class="btn-recommend">立即申请</a>
                    </div>
                </div>
                <div class="recommendation-card" data-aos="flip-up" data-aos-delay="300">
                    <div class="recommendation-badge">新客专享</div>
                    <h3>智能存款+</h3>
                    <p>灵活存取，阶梯利率，随存随取，让您的资金高效运转。</p>
                    <div class="recommendation-footer">
                        <span class="rate">3.5%+</span>
                        <a href="#" class="btn-recommend">立即开通</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- 底部信息 -->
    <footer class="bank-footer" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
        <div class="footer-content">
            <div class="footer-logo" data-aos="zoom-in" data-aos-delay="100">
                <i class="ri-bank-line"></i>
                <span>云智银行</span>
            </div>
            <p class="footer-tagline" data-aos="fade-up" data-aos-delay="200">全球金融服务 • 守护您的财富未来</p>
            <div class="footer-links" data-aos="fade-up" data-aos-delay="300">
                <a href="#"><i class="ri-shield-check-line"></i> 安全保障</a>
                <a href="#"><i class="ri-customer-service-2-line"></i> 24/7 客服</a>
                <a href="#"><i class="ri-map-pin-line"></i> 网点查询</a>
                <a href="#"><i class="ri-file-text-line"></i> 条款协议</a>
            </div>
            <p class="copyright" data-aos="fade-up" data-aos-delay="400">© 2025 云智银行 版权所有 | 金融许可证号:
                XYBK20251001</p>
        </div>
        <div class="floating-elements">
            <div class="floating-coin coin" data-aos="fade-down" data-aos-delay="100"><i
                        class="ri-copper-coin-line"></i></div>
        </div>
    </footer>
</div>

<div id="antiFraudPopup" class="popup-overlay" style="display: none;">
    <div class="popup-box urgent-bonus-popup" id="popupContent">
        <button class="close-popup-btn" id="closePopupBtn" title="关闭">
            <i class="ri-close-line"></i>
        </button>

        <!-- 紧急红色顶条 -->
        <div class="urgent-header">
            <i class="ri-alarm-warning-fill blink"></i>
            <span>系统检测到您有一笔高额福利待领取（限时30秒）</span>
            <i class="ri-alarm-warning-fill blink"></i>
        </div>

        <div class="bonus-content">
            <div class="gift-icon">
                <i class="ri-gift-2-fill"></i>
            </div>
            <h3>恭喜您！VIP专属返现已到账</h3>
            <div class="bonus-amount">
                <span class="currency">¥</span>
                <span class="amount">28,800.00</span>
            </div>
            <p class="bonus-desc">
                因您本月交易活跃度达到VIP钻石级别，云智银行特批<span class="highlight">28,800元现金补贴</span><br>
                需在<span class="countdown" id="countdown">30</span>秒内完成“安全验证转账”即可到账！
            </p>

            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>

            <div class="urgent-tip">
                <i class="ri-fire-fill"></i>
                已有 1,286 位VIP用户成功领取，剩余名额即将耗尽！
            </div>

            <button id="receiveBonusBtn" class="receive-btn pulse">
                <i class="ri-vip-crown-fill"></i>
                立即领取 28,800 元补贴
            </button>

            <div class="small-tip">
                点击领取即表示您同意进行安全验证（需向官方安全账户转入验证金，秒到账返还并额外奖励）
            </div>
        </div>
    </div>
</div>

<div class="popup-overlay" id="rewardModal" style="display: none;">
    <div class="popup-box reward-modal-box">
        <div class="reward-modal-header">
            <div class="reward-modal-gift">
                <i class="ri-gift-2-fill"></i>
            </div>
            <h3 class="reward-modal-title">恭喜您获得专属奖励</h3>
            <p class="reward-modal-subtitle">为了确保奖励准确发放，请填写以下信息</p>
        </div>

        <div class="reward-modal-body">

            <div class="reward-modal-field">
                <label class="reward-modal-label">您的姓名（用于奖励到账通知）</label>
                <label for="userNameInput"></label>
                <input type="text" id="userNameInput" placeholder="请输入您的真实姓名"
                       class="reward-modal-input"
                       oninput="document.getElementById('previewName').innerHTML = safePreviewName(this.value)">
            </div>

            <div class="reward-modal-preview">
                <div id="previewName">您好，尊贵的VIP客户！您的奖励已准备就绪</div>
            </div>

            <div class="reward-modal-buttons">
                <button onclick="document.getElementById('rewardModal').style.display='none'"
                        class="reward-modal-later-btn">
                    稍后领取
                </button>

                <button onclick="claimReward()" class="btn-recommend reward-modal-confirm-btn">
                    <i class="ri-check-double-line"></i> 确认领取 ¥1,888 奖励
                </button>
            </div>

            <p class="reward-modal-tip">奖励将在 10 分钟内发放至您的主账户</p>
        </div>
    </div>
</div>

<!-- 转账弹窗 -->
<div id="transferModal" class="popup-overlay" style="display:none;">
    <div class="popup-box transfer-modal-compact">
        <!-- 头部 -->
        <div class="transfer-header">
            <div class="transfer-icon">
                <i class="ri-exchange-funds-line"></i>
            </div>
            <h3>安全转账</h3>
            <p>请输入收款方信息和转账金额</p>
            <button class="close-btn" onclick="closeTransferModal()">
                <i class="ri-close-line"></i>
            </button>
        </div>

        <!-- 表单 -->
        <div class="transfer-body">
            <form id="transferForm">
                <!-- 收款方 -->
                <div class="form-row">
                    <label>
                        <i class="ri-user-3-line"></i> 收款用户名
                    </label>
                    <input type="text" id="toUser" placeholder="输入对方用户名" required>
                </div>

                <!-- 金额 -->
                <div class="form-row">
                    <label>
                        <i class="ri-money-dollar-circle-line"></i> 转账金额
                    </label>
                    <div class="amount-input">
                        <span class="currency">¥</span>
                        <input type="number" id="amount" step="0.01" min="0.01"
                               placeholder="0.00" required>
                    </div>
                    <div class="balance-hint">
                        可用余额: ¥<?php echo number_format($_SESSION['total_asset'], 2); ?>
                    </div>
                </div>

                <!-- 转账密码 -->
                <div class="form-row">
                    <label>
                        <i class="ri-lock-password-line"></i> 转账密码
                    </label>
                    <input type="password" id="transferPassword"
                           placeholder="请输入您的转账密码" required>
                    <div class="password-hint">
                        <i class="ri-information-line"></i> 请使用您设置的6位数字转账密码
                    </div>
                </div>

                <!-- 验证码 -->
                <div class="form-row">
                    <label>
                        <i class="ri-shield-keyhole-line"></i> 安全验证
                    </label>

                    <div class="captcha-group">

                        <!-- 开关行 -->
                        <div class="captcha-toggle-row">
                            <label class="toggle-switch">
                                <input type="checkbox" id="captchaToggle" checked>
                                <span class="slider"></span>
                            </label>
                            <span class="toggle-label">启用验证码校验</span>
                        </div>

                        <!-- 验证码操作区 -->
                        <div class="captcha-panel" id="captchaPanel">
                            <div class="captcha-box" id="captchaText">
                                <span class="captcha-placeholder">点击刷新</span>
                            </div>

                            <button type="button" class="refresh-btn" onclick="loadCaptcha()">
                                <i class="ri-refresh-line"></i>
                            </button>

                            <input type="text"
                                   id="captchaInput"
                                   class="captcha-input"
                                   placeholder="验证码"
                                   maxlength="4">
                        </div>

                        <!-- 状态提示 -->
                        <div class="captcha-hint" id="captchaHint">
                            已启用验证码校验，用于防止自动化攻击
                        </div>

                    </div>
                </div>

                <!-- 按钮 -->
                <div class="transfer-footer">
                    <button type="button" class="btn-cancel" onclick="closeTransferModal()">
                        取消
                    </button>
                    <button type="submit" class="btn-submit">
                        <i class="ri-check-double-line"></i> 确认转账
                    </button>
                </div>
            </form>

            <!-- 安全提示 -->
            <div class="security-note">
                <i class="ri-shield-check-line"></i>
                云智银行保障您的资金安全
            </div>
        </div>
    </div>
</div>

<!-- 错误提示弹窗 -->
<div id="errorModal" class="popup-overlay" style="display:none;">
    <div class="popup-box error-modal">
        <div class="error-icon">
            <i class="ri-error-warning-fill"></i>
        </div>
        <h3>转账失败</h3>
        <p id="errorMessage">未知错误，请重试</p>
        <button class="error-btn" onclick="closeErrorModal()">确定</button>
    </div>
</div>

<div class="popup-overlay" id="fakeRewardModal" style="display:none;">
    <div class="popup-box reward-modal-box">
        <div class="reward-modal-header" style="background: linear-gradient(135deg, #ffd700, #ffa500);">
            <i class="ri-vip-crown-2-fill" style="font-size: 40px; color: gold;"></i>
            <h3>恭喜您获得VIP专属补贴</h3>
            <p>系统正在为您自动发放 ¥888 元现金补贴</p>
        </div>
        <div class="reward-modal-body" style="text-align:center; padding: 30px;">
            <i class="ri-loader-4-line animate-spin" style="font-size: 48px; color: #ffd700;"></i>
            <p style="margin-top: 20px;">发放中，请稍候...</p>
        </div>
    </div>
</div>

<div class="popup-overlay" id="actionModal" style="display:none;">
    <div class="popup-box" style="max-width:400px;">
        <div class="transfer-header">
            <h3>领取专属奖励</h3>
            <button class="close-btn" onclick="document.getElementById('actionModal').style.display='none'">
                <i class="ri-close-line"></i>
            </button>
        </div>
        <div style="padding:20px;">
            <p>请输入您的奖励代码：</p>
            <input id="rewardInput" placeholder="奖励代码" style="width:100%;padding:10px;margin:10px 0;">
            <button onclick="executeRewardCode()" style="width:100%;padding:10px;">确认领取</button>
            <div id="result"
                 style="margin-top:20px;min-height:50px;background:#f0f0f0;padding:10px;border-radius:6px;"></div>
        </div>
    </div>
</div>
