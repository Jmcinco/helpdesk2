<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT Service Desk | Sign in</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f3f3f3;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 960px;
            min-height: 560px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.12);
        }

        .left-panel {
            background: #000000;
            color: #ffffff;
            padding: 56px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-box {
            width: 72px;
            height: 72px;
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 24px;
        }

        .left-panel h1 {
            font-size: 36px;
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .left-panel p {
            color: rgba(255,255,255,0.78);
            font-size: 15px;
            line-height: 1.8;
            max-width: 420px;
            margin-bottom: 30px;
        }

        .right-panel {
            padding: 48px 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }

        .login-card {
            width: 100%;
            max-width: 360px;
        }

        .login-card h2 {
            font-size: 30px;
            color: #111111;
            margin-bottom: 10px;
        }

        .login-card .subtitle {
            color: #666666;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .alert {
            padding: 13px 14px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .alert-error {
            background: #fdeaea;
            border: 1px solid #f5c2c7;
            color: #842029;
        }

        .alert-success {
            background: #e8f6ee;
            border: 1px solid #badbcc;
            color: #0f5132;
        }

        /* Login Form Styles */
        .login-form {
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #dadce0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .form-input:focus {
            outline: none;
            border-color: #333;
            box-shadow: 0 0 0 3px rgba(51, 51, 51, 0.1);
        }

        .form-input::placeholder {
            color: #999;
        }

        .login-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 24px;
            background: #333;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .login-btn:hover {
            background: #222;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .login-btn i {
            font-size: 18px;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 24px 0;
            color: #999;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dadce0;
        }

        .divider span {
            padding: 0 16px;
            font-size: 13px;
            font-weight: 600;
        }

        .google-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-decoration: none;
            padding: 14px 16px;
            border: 1px solid #dcdcdc;
            border-radius: 12px;
            background: #ffffff;
            color: #111111;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .google-btn:hover {
            background: #f7f7f7;
            border-color: #cfcfcf;
            transform: translateY(-1px);
        }

        .google-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .helper-text {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            color: #777777;
            line-height: 1.6;
        }

        .footer-note {
            margin-top: 28px;
            text-align: center;
            font-size: 12px;
            color: #9a9a9a;
        }

        @media (max-width: 860px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .left-panel {
                display: none;
            }

            .right-panel {
                padding: 36px 24px;
            }

            .login-card h2 {
                font-size: 26px;
            }
        }
    </style>
        <?= $this->renderSection('styles') ?>
</head>
<body>
        <?= $this->renderSection('content') ?>
</body>
</html>