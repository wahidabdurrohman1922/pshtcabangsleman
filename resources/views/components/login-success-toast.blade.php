@if (session('login_success'))
    <div id="loginSuccessToast" class="login-toast">
        <span class="toast-icon">✓</span>
        <span>{{ session('login_success') }}</span>
    </div>

    <style>
        .login-toast {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 99999;

            display: flex;
            align-items: center;
            gap: 12px;

            padding: 14px 22px;
            border-radius: 12px;

            background: rgba(15, 15, 15, .96);
            color: #f5d77e;

            border: 1px solid #d4ad45;

            box-shadow:
                0 0 15px rgba(212,173,69,.25),
                0 8px 30px rgba(0,0,0,.4);

            font-size: 14px;
            font-weight: bold;

            animation: toastEnter .45s ease forwards;
        }

        .toast-icon {
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #d4ad45;
            color: #111;
        }

        @keyframes toastEnter {
            from {
                opacity: 0;
                transform: translateX(35px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .toast-hide {
            opacity: 0;
            transform: translateX(35px);
            transition: .4s ease;
        }
    </style>

    <script>
        setTimeout(() => {
            const toast = document.getElementById('loginSuccessToast');

            if (toast) {
                toast.classList.add('toast-hide');

                setTimeout(() => toast.remove(), 450);
            }
        }, 2500);
    </script>
@endif