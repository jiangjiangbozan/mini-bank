document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('registerForm');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const data = {
            username: formData.get('username'),
            password: formData.get('password')
        };

        try {
            const response = await fetch('./api/register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            showMessage(result.success, result.message);

            if (result.success) {
                setTimeout(() => {
                    window.location.href = "index.php";
                }, 2000);
            }
        } catch (err) {
            showMessage(false, '服务器异常，请稍后重试');
        }
    });

    function showMessage(success, text) {
        let box = document.querySelector('.dynamic-msg');
        if (!box) {
            box = document.createElement('div');
            box.className = 'alert dynamic-msg';
            document.querySelector('.card').insertBefore(box, document.querySelector('#registerForm'));
        }

        box.classList.remove('error', 'success');
        box.classList.add(success ? 'success' : 'error');
        box.textContent = text;
        box.style.display = 'block';
    }
});
