<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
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
            padding: 28px 20px;
            line-height: 1.6;
        }

        .dashboard-container {
            max-width: 780px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e7e2dc;
            border-top: 4px solid #e85d2a;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 12px 30px rgba(31, 36, 45, 0.07);
        }

        .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee9e3;
        }

        h1 {
            font-size: 24px;
            font-weight: 700;
            color: #181c22;
        }

        .dashboard-sub {
            font-size: 14px;
            color: #636b78;
            margin-top: 4px;
        }

        .btn-logout {
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            color: #c92a2a;
            background: #fff5f5;
            border: 1px solid #ffc9c9;
            border-radius: 9px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }

        .btn-logout:hover {
            color: #ffffff;
            background: #c92a2a;
            border-color: #c92a2a;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div>
                <h1>أهلاً {{ auth()->user()->name }}</h1>
                <p class="dashboard-sub">تم تسجيل الدخول وتأكيد بريدك الإلكتروني بنجاح.</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">تسجيل الخروج</button>
            </form>
        </div>
    </div>
</body>
</html>