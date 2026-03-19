<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
     <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/view.app.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/style.laravel.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/admin/app.css') }}">

</head>

<body>
    <div class="container">
        <aside class="sidebar">
            <div style="font-size: 30px"> Logo</div>
            <ul class="menu">
                <li class="title">Quản lý bài đăng</li>
                <li><a href="#">Chuyên mục</a></li>
                <li><a href="#">Đăng bài viết</a></li>
                <li><a href="#">Danh sách bài viết</a></li>

                <li class="title">Quản lý người dùng</li>
                <li><a href="#">Quản trị viên</a></li>
                <li><a href="#">Cộng tác viên</a></li>
                <li><a href="#">Thành viên</a></li>
            </ul>
        </aside>

        <div class="main">
            <header class="header">
                <div class="left">
                    <button class="menu-btn">☰</button>
                </div>
                <div class="right">
                    <li class="user-info">
                        <div class="user-text">
                            <span class="user-name">Quang Huy Ng</span>
                            <span class="user-role">Tư vấn</span>
                        </div>

                        <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee" class="user-avt">
                    </li>
                </div>
            </header>

            <div class="content">
                àasgjasgas
            </div>
        </div>
    </div>
</body>

</html>
