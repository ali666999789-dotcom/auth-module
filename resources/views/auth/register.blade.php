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
        </form>

        <p class="auth-footer">
            لديك حساب بالفعل؟ <a href="{{ route('login') }}">تسجيل الدخول</a>
        </p>
    </div>
</body>
</html>