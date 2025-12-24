// 登录相关JS
document.addEventListener('DOMContentLoaded', function () {
    // 刷新AOS动画
    if (typeof AOS !== 'undefined') {
        AOS.refresh();
    }

    // 为登录表单添加提交事件
    const loginForm = document.querySelector('form');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLoginSubmit);
    }
});

// 处理登录表单提交
async function handleLoginSubmit(e) {
    e.preventDefault(); // 阻止表单默认提交刷新页面

    const formData = new FormData(this);
    const submitBtn = this.querySelector('button');

    // UI 交互：禁用按钮防止重复提交
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="ri-loader-4-line"></i> 登录中...';

    try {
        const response = await fetch(this.action, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            // 登录成功：显示成功并刷新
            submitBtn.style.backgroundColor = '#10b981';
            submitBtn.innerText = result.message;
            // 添加成功动画
            submitBtn.setAttribute('data-aos', 'zoom-in');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            // 登录失败：显示错误信息
            showAlert(result.message, 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="ri-mini-bank-circle-line"></i> 立即登录';
        }
    } catch (error) {
        showAlert('网络错误，请稍后再试', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="ri-mini-bank-circle-line"></i> 立即登录';
    }
}

// 动态创建/更新警告框的辅助函数
function showAlert(msg, type) {
    let alertBox = document.querySelector('.alert');
    if (!alertBox) {
        alertBox = document.createElement('div');
        alertBox.className = `alert ${type}`;
        alertBox.setAttribute('data-aos', 'fade-up');
        document.querySelector('h2').after(alertBox);
    }
    alertBox.innerText = msg;

    // 刷新AOS以触发新元素的动画
    if (typeof AOS !== 'undefined') {
        AOS.refresh();
    }
}