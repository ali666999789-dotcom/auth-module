<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد رمز التحقق</title>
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
            margin-bottom: 20px;
        }

        .alert-status {
            padding: 11px 14px;
            margin-bottom: 14px;
            font-size: 14px;
            color: #1c4e80;
            background: #eef6ff;
            border: 1px solid #c3defc;
            border-radius: 9px;
        }

        .alert-success {
            padding: 11px 14px;
            margin-bottom: 14px;
            font-size: 14px;
            color: #1e5631;
            background: #edf9f1;
            border: 1px solid #bde5c8;
            border-radius: 9px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #2c323d;
        }

        input[name="code"] {
            width: 100%;
            padding: 12px 14px;
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            letter-spacing: 8px;
            color: #1f242d;
            background: #fcfbfa;
            border: 1px solid #d5cfc7;
            border-radius: 9px;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        input[name="code"]:focus {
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

        .btn-verify {
            width: 100%;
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

        .btn-verify:hover {
            filter: brightness(1.05);
        }

        .btn-verify:active {
            transform: scale(0.99);
        }

        .resend-form {
            margin-top: 14px;
        }

        .btn-resend {
            width: 100%;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 600;
            color: #cf3f23;
            background: #fcf6f3;
            border: 1px solid #e85d2a;
            border-radius: 9px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, opacity 0.2s;
        }

        .btn-resend:hover:not(:disabled) {
            color: #ffffff;
            background: #e85d2a;
        }

        .btn-resend:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <h1 class="auth-title">تأكيد البريد الإلكتروني</h1>
        <p class="auth-subtitle">أدخل رمز التحقق المكوّن من 6 أرقام الذي تم إرساله إلى بريدك الإلكتروني.</p>

        @if (session('status'))
            <div class="alert-status">
                {{ session('status') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.code.verify') }}">
            @csrf

            <div class="form-group">
                <label for="code">رمز التحقق (6 أرقام)</label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code') }}"
                    maxlength="6"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    required
                >

                @error('code')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-verify">تأكيد الرمز</button>
        </form>

        <form method="POST" action="{{ route('verification.code.resend') }}" class="resend-form">
            @csrf
            <button type="submit" id="resend-btn" class="btn-resend" @if ($remainingSeconds > 0) disabled @endif>
                @if ($remainingSeconds > 0)
                    إعادة إرسال الرمز بعد <span id="countdown">{{ $remainingSeconds }}</span> ثانية
                @else
                    إعادة إرسال الرمز
                @endif
            </button>
        </form>
    </div>

    <script>
        (function () {
            let remaining = {{ (int) ($remainingSeconds ?? 0) }};
            const btn = document.getElementById('resend-btn');
            const countdownEl = document.getElementById('countdown');

            if (!btn || remaining <= 0) {
                return;
            }

            const timer = setInterval(function () {
                remaining--;

                if (remaining <= 0) {
                    clearInterval(timer);
                    btn.disabled = false;
                    btn.textContent = 'إعادة إرسال الرمز';
                    return;
                }

                if (countdownEl) {
                    countdownEl.textContent = remaining;
                }
            }, 1000);
        })();
    </script>
</body>
</html>