<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in – Accounting Excellence Award 2027</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&family=Noto+Sans+Arabic:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* center the card on the page */
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* the small white card */
        .login-card {
            width: 100%;
            max-width: 380px;
            background: white;
            border-radius: 12px;
            padding: 32px 28px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border-top: 4px solid #C8202F;
            text-align: center;
        }

        .login-card img { height: 56px; margin-bottom: 10px; }
        .login-card h1 { font-size: 20px; font-weight: 500; margin: 0; }
        .login-card .sub { font-size: 13px; color: #888; margin: 4px 0 24px; }

        /* fields aligned left inside the centered card */
        .login-card form { text-align: start; }
        .login-card .btn { width: 100%; margin-top: 6px; }

        .login-card .back {
            display: inline-block;
            margin-top: 18px;
            font-size: 13px;
            color: #888;
            text-decoration: none;
        }
        .login-card .back:hover { color: #C8202F; }
    </style>
</head>
<body>

<div class="login-page">
    <div class="login-card">
        <img src="{{ asset('images/logo.png') }}" alt="BAAA logo">
        <h1>Sign in</h1>
        <p class="sub">For judges and administrators</p>

        @if ($errors->any())
            <div class="errors" style="text-align:start;">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="field">
                <label>PIN / Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn">Sign in</button>
        </form>

        <a href="/" class="back">← Back to the award page</a>
    </div>
</div>

</body>
</html>