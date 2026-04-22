<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/view.app.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/style.laravel.css') }}">


</head>
<header>
    <nav class="nav-left">
        <ul>
            <li><a href="#">Mua nhà </a></li>
            <li><a href="#">Thuê nhà</a></li>
            <li><a href="#">Khám phá</a></li>
            <li><a href="{{ route('home') }}" class="active underline-active">Blog</a></li>
        </ul>
    </nav>
    <nav>
        <ul>
            <li>
                <div class="menu-toggle">
                    <i class="fa-duotone fa-solid fa-bars"></i>
                </div>
            </li>
            <li>
                <div style="font-size: 30px; cursor: pointer;" onclick="window.location.href='{{ route('home') }}'">
                    Logo</div>
            </li>
        </ul>
    </nav>
    <nav class="nav-right">
        <ul>
            <li><i class='fas fa-bell'></i></li>
            <li class="upload"><button type="button" class="btn-upload">Đăng bài</button></li>
            @auth
                {{-- đã đăng nhập --}}
                <li class="user-info" style="cursor: pointer;" onclick="window.location.href='{{ route('profile') }}'">
                    <div class="user-text">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <span
                            class="user-role">{{ Auth::user()->role_id == 1 ? 'Admin' : (Auth::user()->role_id == 2 ? 'Contributor' : 'Thành viên') }}</span>
                    </div>
                    <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee" class="user-avt">
                </li>
            @else
                {{-- chưa đăng nhập --}}
                <li class="auth-button"><button type="button" onclick="window.location.href='{{ route('login') }}'"
                        class="btn-login">Đăng nhập</button></li>
                <li class="auth-button"><button type="button" onclick="window.location.href='{{ route('register') }}'"
                        class="btn-reg">Đăng ký</button></li>
                <li class="avt-none">
                    <img src="https://images.spiderum.com/sp-images/9ae85f405bdf11f0a7b6d5c38c96eb0e.jpeg" class="user-avt">
                </li>
            @endauth
        </ul>
    </nav>


</header>
<div class="mobile-menu">
    <div class="mobile-header">
        <div style="font-size: 30px; cursor: pointer;" onclick="window.location.href='{{ route('home') }}'"> Logo</div>
        <i class="fas fa-times close-menu"></i>
    </div>
    <ul>
        <li>Mua nhà</li>
        <li>Thuê nhà</li>
        <li class="active">Khám phá</li>
        <li><a href="{{ route('home') }}" style="text-decoration: none; color: inherit;">Blog</a></li>
    </ul>

    <div class="btn-mobile-menu">
        <button class="btn-upload">Đăng bài</button>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Đăng xuất</button>
            </form>
        @else
            <a href="{{ route('login') }}"><button type="button" class="btn-login">Đăng nhập</button></a>
            <a href="{{ route('register') }}"><button type="button" class="btn-reg">Đăng ký</button></a>
        @endauth
    </div>
</div>

<script>
    const toggle = document.querySelector('.menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');
    const closeButton = document.querySelector('.close-menu');

    toggle.onclick = () => {
        mobileMenu.classList.add('active');
    };

    closeButton.onclick = () => {
        mobileMenu.classList.remove('active');
    };
</script>