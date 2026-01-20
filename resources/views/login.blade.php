<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f5f6f8;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: #ffffff;
            width: 380px;
            padding: 36px;
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
            text-align: center;
        }

        .login-box h2 {
            margin: 0 0 6px;
            font-size: 24px;
            font-weight: 600;
            color: #111827;
        }

        .login-box p {
            margin: 0 0 28px;
            font-size: 14px;
            color: #6b7280;
        }

        .google-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #ffffff;
            text-decoration: none;
            color: #111827;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .google-login:hover {
            background: #f9fafb;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
            transform: translateY(-1px);
        }

        .note {
            margin-top: 20px;
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>Login</h2>
        <p>Sign in using your Google account</p>

        <a href="/auth/google" class="google-login">
            <img src="https://developers.google.com/identity/images/g-logo.png" width="18" alt="Google">
            Login with Google
        </a>

        <div class="note">
            Secure authentication powered by Google
        </div>
    </div>

</body>
</html>
