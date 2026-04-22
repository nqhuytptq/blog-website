<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập </title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/style.laravel.css') }}">
</head>

<body class="bg-gray-100 antialiased">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white shadow p-8 mx-auto" style="width: 100%; max-width: 400px; border-radius: 20px;">

            <div style="text-align: center; margin-bottom: 30px;">
                <h1 style="font-size: 28px; font-weight: 700; color: #3b4144;">LOGO</h1>
                <p style="color: #666; margin-top: 5px;">Chào mừng bạn quay trở lại</p>
            </div>

            @if ($errors->any())
                <div
                    style="background: #fff5f5; color: #c53030; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="flex flex-col mt-4">
                    <label for="email" style="font-weight: 600; font-size: 14px; color: #3b4144;">Email / SĐT</label>
                    <input id="email" type="text" name="email" value="{{ old('email') }}" required autofocus
                        style="width: 100%; margin-top: 8px; padding: 14px; border: 1.5px solid #eee; border-radius: 12px; outline: none; font-family: 'Montserrat';">
                </div>
                <div class="flex flex-col mt-4">
                    <label for="password" style="font-weight: 600; font-size: 14px; color: #3b4144;">Mật khẩu</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        style="width: 100%; margin-top: 8px; padding: 14px; border: 1.5px solid #eee; border-radius: 12px; outline: none; font-family: 'Montserrat';">
                </div>

                <div class="flex items-center justify-center mt-8">
                    <button type="submit" class="btn-reg"
                        style="width: 100%; height: 50px; font-size: 16px; font-weight: 700; border-radius: 12px;">
                        Đăng nhập
                    </button>
                </div>

                <div style="text-align: center; margin-top: 25px; font-size: 14px; color: #666;">
                    Bạn chưa có tài khoản?
                    <a href="{{ route('register') }}"
                        style="color: #007882; font-weight: 700; text-decoration: underline;">Đăng ký</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>