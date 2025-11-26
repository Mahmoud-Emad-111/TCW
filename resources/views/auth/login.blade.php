<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - GetLearn</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Lato', sans-serif;
            background: linear-gradient(125deg, rgba(183, 146, 79, 0.90) 0%, rgba(183, 146, 79, 0.82) 14%, rgba(183, 146, 79, 0.30) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-box {
            background: #fff;
            width: 450px;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .login-box img {
            width: 180px;
            margin-bottom: 40px;
        }
        .login-box .form-control {
            background: #f6f6f6;
            border: none;
            padding: 18px 16px;
            border-radius: 35px;
            margin-bottom: 20px;
            width: 100%;
            font-size: 16px;
            color: #757575;
        }
        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
            color: #757575;
        }
        .options input[type="checkbox"] {
            margin-right: 6px;
        }
        .login-btn {
            background: #000;
            color: #fff;
            border: none;
            padding: 18px;
            border-radius: 40px;
            font-size: 18px;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
        }
        .login-btn:hover {
            background: #333;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo">
            <img src="{{ asset('public/assets/img/TCW White 2 (1).png') }}" alt="Logo">
        </div>

        <form action="{{ route('authenticate') }}" method="POST">
            @csrf
            <input type="text" name="email" class="form-control" placeholder="Email or phone number" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>

            <div class="options">
                <label><input type="checkbox" name="remember"> Remember me</label>
                <a href="#" style="color:black; text-decoration:none;">Forgot Password ?</a>
            </div>

            <button type="submit" class="login-btn">Log in</button>
        </form>
    </div>
</body>
</html>
