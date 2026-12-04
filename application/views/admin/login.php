<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Banno Technologies Admin - Login</title>
    <link rel="icon" href="<?= media(setting('favicon')) ?>">
    <!-- Google Fonts & Font Awesome Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700;800&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --itzone-font: "Nunito", sans-serif;
            --itzone-font-two: "Barlow", sans-serif;
            --itzone-gray: #666666;
            --itzone-gray-rgb: 102, 102, 102;
            --itzone-base: #009FE3;
            --itzone-base-rgb: 0, 159, 227;
            --itzone-black: #070d1a;
            --itzone-black-rgb: 7, 13, 26;
            --itzone-extra: #edf0fa;
            --itzone-extra-rgb: 237, 240, 250;
            --itzone-secondary: #F0F4FF;
            --itzone-secondary-rgb: 240, 244, 255;
            --itzone-white: #ffffff;
            --itzone-white-rgb: 255, 255, 255;
            --itzone-bdr-radius: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: var(--itzone-font);
        }

        body {
            min-height: 100vh;
            background-color: var(--itzone-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: var(--itzone-black);
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: var(--itzone-white);
            border: 1px solid rgba(var(--itzone-base-rgb), 0.15);
            border-radius: calc(var(--itzone-bdr-radius) * 2);
            padding: 44px 36px 36px;
            box-shadow: 0 20px 40px -15px rgba(7, 13, 26, 0.08);
            position: relative;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-header .brand-logo {
            max-width: 100%;
            width: 240px;
            height: auto;
            margin-bottom: 18px;
        }

        .brand-header h1 {
            font-family: var(--itzone-font-two);
            font-size: 28px;
            font-weight: 800;
            color: var(--itzone-black);
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .brand-header h1 span {
            color: var(--itzone-base);
        }

        .brand-header p {
            font-size: 15px;
            color: var(--itzone-gray);
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: var(--itzone-black);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i.left-icon {
            position: absolute;
            left: 16px;
            color: rgba(var(--itzone-gray-rgb), 0.7);
            font-size: 16px;
            transition: color 0.3s;
        }

        .input-wrapper input {
            width: 100%;
            padding: 15px 16px 15px 48px;
            background: var(--itzone-extra);
            border: 1.5px solid transparent;
            border-radius: var(--itzone-bdr-radius);
            color: var(--itzone-black);
            font-size: 15px;
            font-weight: 600;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-wrapper input::placeholder {
            color: rgba(var(--itzone-gray-rgb), 0.6);
            font-weight: 400;
        }

        .input-wrapper input:focus {
            background: var(--itzone-white);
            border-color: var(--itzone-base);
            box-shadow: 0 0 0 4px rgba(var(--itzone-base-rgb), 0.15);
        }

        .input-wrapper input:focus ~ i.left-icon {
            color: var(--itzone-base);
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            color: rgba(var(--itzone-gray-rgb), 0.7);
            cursor: pointer;
            font-size: 16px;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: var(--itzone-black);
        }

        /* Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            font-size: 14px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--itzone-gray);
            cursor: pointer;
            font-weight: 600;
        }

        .remember-me input {
            accent-color: var(--itzone-base);
            width: 17px;
            height: 17px;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--itzone-base);
            text-decoration: none;
            font-weight: 700;
            transition: opacity 0.3s;
        }

        .forgot-link:hover {
            opacity: 0.8;
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background-color: var(--itzone-base);
            border: none;
            border-radius: var(--itzone-bdr-radius);
            color: var(--itzone-white);
            font-family: var(--itzone-font-two);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(var(--itzone-base-rgb), 0.3);
        }

        .btn-submit:hover {
            background-color: #0088c4;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(var(--itzone-base-rgb), 0.4);
        }

        /* Error Message Box */
        .alert-error {
            padding: 14px 16px;
            border-radius: var(--itzone-bdr-radius);
            font-size: 14px;
            margin-bottom: 22px;
            background: #FEF2F2;
            border: 1px solid #FCA5A5;
            color: #DC2626;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .trust-section {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid var(--itzone-extra);
        }


        .footer-text {
            text-align: center;
            font-size: 12px;
            color: var(--itzone-gray);
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="brand-header">
            <a href="<?= base_url() ?>" title="Go to website"><img src="<?= base_url('assets/admin/images/logo.png'); ?>" width="290" alt=" Logo" class="brand-logo"></a>
            
            <h1>Welcome <span>Back</span></h1>
            <p>To Banno Technologies Admin Dashboard</p>
        </div>

        <!-- Flash Error Message Handling -->
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?= e($this->session->flashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('Admin_login/login'); ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="email">Admin Email</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope left-icon"></i>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock left-icon"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
                </div>
            </div>

            <div class="form-actions">
                <label class="remember-me">
                    <input type="checkbox" name="remember" value="1">
                    <span>Remember me</span>
                </label>
                <a href="#" class="forgot-link" onclick="document.getElementById('forgotHelp').hidden=false;return false;">Forgot Password?</a>
            </div>

            <p id="forgotHelp" hidden style="font-size:13px;color:var(--itzone-gray);margin:-14px 0 20px;line-height:1.6">Ask the server administrator to run this in the project folder:<br><code>php index.php tools reset_password &lt;email&gt; &lt;new-password&gt;</code></p>

            <button type="submit" class="btn-submit">
                <span>Login to Dashboard</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <!-- Modern Security Pill Cards Section -->
        <div class="trust-section">
            
            <div class="footer-text">
                &copy; 2026 Banno Technologies. All Rights Reserved.
            </div>
        </div>
        
    </div>

    <!-- Toggle Password Script -->
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');

        if(togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }
    </script>
</body>
</html>