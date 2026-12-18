<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background: #f6f4f2;
            color: #1f242d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            line-height: 1.6;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #e7e2dc;
            border-top: 4px solid #e85d2a;
            border-radius: 14px;
            padding: 32px 28px;
            box-shadow: 0 12px 30px rgba(31, 36, 45, 0.07);
        }

        .auth-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #181c22;
        }

        .auth-subtitle {
            font-size: 14px;
            color: #636b78;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #2c323d;
        }

        input {
            width: 100%;
            padding: 11px 13px;
            font-size: 15px;
            color: #1f242d;
            background: #fcfbfa;
            border: 1px solid #d5cfc7;
            border-radius: 9px;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        input:focus {
            outline: none;
            background: #ffffff;
            border-color: #e85d2a;
            box-shadow: 0 0 0 3px rgba(232, 93, 42, 0.15);
        }

        .error {
            margin-top: 6px;
            font-size: 13px;
            color: #c92a2a;
        }

        button[type="submit"] {
            width: 100%;
            margin-top: 8px;
            padding: 12px 16px;
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, #e85d2a, #cf3f23);
            border: none;
            border-radius: 9px;
            cursor: pointer;
            transition: transform 0.15s, filter 0.2s;
        }

        button[type="submit"]:hover {
            filter: brightness(1.05);
        }

        button[type="submit"]:active {
            transform: scale(0.99);
        }

        .auth-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 18px 0 14px;
            color: #7a8290;
            font-size: 13px;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #e7e2dc;
        }

        .auth-divider span {
            padding: 0 12px;
        }

        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            height: 44px;
            padding: 0 16px;
            background: #ffffff;
            color: #1f242d;
            border: 1px solid #d5cfc7;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(31, 36, 45, 0.04);
            transition: background-color 0.15s, border-color 0.15s, box-shadow 0.15s, transform 0.12s;
        }

        .google-btn:hover {
            background: #fcfbfa;
            border-color: #e85d2a;
            box-shadow: 0 4px 10px rgba(232, 93, 42, 0.1);
        }

        .google-btn:active {
            transform: scale(0.99);
        }

        .google-icon {
            width: 20px;
            height: 20px;
            min-width: 20px;
            min-height: 20px;
            flex-shrink: 0;
            display: block;
        }

        .auth-footer {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #eee9e3;
            text-align: center;
            font-size: 14px;
            color: #636b78;
        }

        .auth-footer a {
            color: #d64522;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <h1 class="auth-title">إنشاء حساب جديد</h1>
        <p class="auth-subtitle">أدخل بياناتك لبدء استخدام النظام وتأكيد بريدك.</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" id="name" required>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" id="email" required>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Password" id="password" required>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm Password" id="password_confirmation" required>
                @error('password_confirmation')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Register</button>

            <div class="auth-divider">
                <span>أو</span>
            </div>

            <a href="{{ route('google.redirect') }}" class="google-btn">
                <svg class="google-icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                </svg>
                <span>المتابعة عبر Google</span>
            </a>
        </form>

        <p class="auth-footer">
            لديك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل الدخول</a>
        </p>
    </div>
</body>
</html>