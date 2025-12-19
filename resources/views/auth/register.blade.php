<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        :root {
            --bg: #0f1b2d;
            --panel: #141f33;
            --accent: #f2b84b;
            --text: #e9eef8;
            --muted: #a5b3cc;
            --input: #1b2a45;
            --danger: #ff6b6b;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Palatino Linotype", "Book Antiqua", Palatino, serif;
            background: radial-gradient(1200px 800px at 15% 10%, #1a2b47 0%, var(--bg) 60%);
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            background: linear-gradient(160deg, #16233b 0%, var(--panel) 100%);
            border: 1px solid rgba(242, 184, 75, 0.2);
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
        }
        .auth-header {
            margin: 0 0 18px;
            font-size: 28px;
            letter-spacing: 0.3px;
        }
        .auth-subtitle {
            margin: 0 0 22px;
            color: var(--muted);
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            background: var(--input);
            color: var(--text);
            border: 1px solid transparent;
            border-radius: 10px;
            outline: none;
        }
        input:focus {
            border-color: rgba(242, 184, 75, 0.6);
            box-shadow: 0 0 0 3px rgba(242, 184, 75, 0.15);
        }
        .actions {
            margin-top: 20px;
        }
        .btn {
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            background: var(--accent);
            color: #1a1a1a;
            font-weight: 600;
            cursor: pointer;
        }
        .error-box {
            background: rgba(255, 107, 107, 0.12);
            border: 1px solid rgba(255, 107, 107, 0.4);
            color: var(--danger);
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 16px;
            font-size: 13px;
        }
        .error-box ul {
            margin: 0;
            padding-left: 16px;
        }
    </style>
</head>
<body>
    <main class="auth-card">
        <h1 class="auth-header">Register</h1>
        <p class="auth-subtitle">Create your account to access the dashboard.</p>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Register</button>
            </div>
        </form>
    </main>
</body>
</html>
