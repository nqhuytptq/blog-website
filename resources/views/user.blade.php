@include('layout.head')

<style>
    .cover {
        width: 100%;
        height: 350px;
        background: url('https://images.unsplash.com/photo-1523217582562-09d0def993a6') center/cover no-repeat;
    }

    .profile {
        text-align: center;
        margin-top: -120px;
    }

    .avatar {
        width: 260px;
        height: 260px;
        border: 6px solid #fff;
        border-radius: 6px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .container {
        max-width: 900px;
        margin: auto;
        padding: 20px;
    }
</style>
</head>

<body class="antialiased">

    @auth
        <div class="cover"></div>

        <div class="container">

            <div class="profile">

                <img class="avatar" src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee">

                <div class="username" style="font-size: 22px; font-weight: bold; margin-top: 10px;">{{ Auth::user()->name }}
                </div>

                <div class="email" style="color: gray;">{{ Auth::user()->email }}</div>

                <div class="role" style="color: #e83d28; font-weight: bold;">
                    {{ Auth::user()->role_id == 1 ? 'QUẢN TRỊ VIÊN' : (Auth::user()->role_id == 2 ? 'CỘNG TÁC VIÊN' : 'THÀNH VIÊN') }}
                </div>
            </div>

            <div class="actions"
                style="text-align: center; margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
                @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2)
                    <a href="/admin" class="btn-upload"
                        style="padding: 10px 20px; text-decoration: none; border-radius: 30px; display: inline-block;">Quản
                        trị</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout" style="height: 36px; padding: 0 20px;">Đăng xuất</button>
                </form>
            </div>


            <div class="title" style="font-size: 20px; font-weight: bold; margin-top: 30px;">Thông tin tài khoản</div>
            <div class="line" style="border-bottom: 2px solid #eee; margin-bottom: 20px;"></div>

            <table style="width: 100%; text-align: left; line-height: 2;">

                <tr>
                    <th style="width: 200px;">ID của bạn:</th>
                    <td>#{{ Auth::user()->id }}</td>
                </tr>

                <tr>
                    <th>Họ và tên:</th>
                    <td>{{ Auth::user()->name }}</td>
                </tr>

                <tr>
                    <th>Email:</th>
                    <td>{{ Auth::user()->email }}</td>
                </tr>

                <tr>
                    <th>Chức vụ:</th>
                    <td class="text-red" style="color: #e83d28; font-weight: bold;">
                        {{ Auth::user()->role_id == 1 ? 'ADMIN' : (Auth::user()->role_id == 2 ? 'CONTRIBUTOR' : 'MEMBER') }}
                    </td>
                </tr>

                <tr>
                    <th>Ngày tham gia:</th>
                    <td>{{ Auth::user()->created_at->format('d/m/Y') }}</td>
                </tr>l

            </table>

        </div>
    @else
        <div class="container" style="text-align: center; margin-top: 100px; padding: 50px;">
            <h2 style="font-size: 24px; font-weight: bold; color: #3b3a3c;">Bạn chưa đăng nhập</h2>
            <li class="auth-button"><button type="button" onclick="window.location.href='{{ route('login') }}'"
                    class="btn-login">Đăng nhập</button></li>
        </div>
    @endauth

</body>

</html>