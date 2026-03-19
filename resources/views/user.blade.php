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

            <div class="cover"></div>

            <div class="container">

                <div class="profile">

                    <img class="avatar" src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee">

                    <div class="username">mp3.vn.990</div>

                    <div class="email">mp3.vn.990@gmail.com</div>

                    <div class="role">ADMIN</div>

                    <div class="money">240,000đ</div>

                </div>


                <div class="title">Thông tin tài khoản</div>
                <div class="line"></div>

                <table>

                    <tr>
                        <th>ID của bạn:</th>
                        <td>MP3.VN.990</td>
                    </tr>

                    <tr>
                        <th>Họ và tên:</th>
                        <td>TEST MAIL QMK</td>
                    </tr>

                    <tr>
                        <th>Số dư tài khoản:</th>
                        <td class="text-red">240,000đ</td>
                    </tr>

                    <tr>
                        <th>Email:</th>
                        <td>mp3.vn.990@gmail.com</td>
                    </tr>

                    <tr>
                        <th>Chức vụ:</th>
                        <td class="text-red">ADMIN</td>
                    </tr>

                    <tr>
                        <th>Ngày tham gia:</th>
                        <td>01/01/2024</td>
                    </tr>

                </table>

            </div>

        </body>

        </html>
