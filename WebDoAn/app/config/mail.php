<?php
return [
    // --- LỰA CHỌN 1: Dùng Gmail Thật (Cần Mật khẩu ứng dụng) ---
    'host' => 'smtp.gmail.com',
    'username' => 'your_email@gmail.com',
    'password' => 'your_app_password',
    'port' => 587,

    // --- LỰA CHỌN 2: Dùng Laragon (Nếu bạn đang dùng Laragon Mail Catcher) ---
    // 'host' => 'localhost',
    // 'username' => '',
    // 'password' => '',
    // 'port' => 1025,

    'from_email' => 'WebDoAn@test.com',
    'from_name' => 'WebDoAn Support'
];


