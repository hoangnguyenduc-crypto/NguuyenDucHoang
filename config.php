<?php
// =============================
//  PHÁT HIỆN MÔI TRƯỜNG
// =============================
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Nếu chạy trên localhost
if ($host === 'localhost') {
    // ----- CẤU HÌNH LOCAL -----
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'laptop_shop_db');

    // Đường dẫn web trên máy (sửa lại cho đúng thư mục của bạn)
    define('BASE_URL', 'http://localhost/laptop_shop/');
} else {
    // ----- CẤU HÌNH HOSTING -----
    define('DB_HOST', 'sql307.infinityfree.com');     // MySQL Hostname
    define('DB_USER', 'if0_40366144');                // MySQL Username
    define('DB_PASS', '6Ud8Y9ujKCieaTE');             // MySQL Password
    define('DB_NAME', 'if0_40366144_laptop_shop_db'); // Tên DB trên hosting
    // Vào Cpanel → MySQL Database để kiểm tra tên DB chính xác

    // Domain thật trên hosting
    define('BASE_URL', 'https://duchoang.wuaze.com/');
}

// =============================
//  KẾT NỐI MYSQL DÙNG CHUNG
// =============================
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('Kết nối CSDL thất bại: ' . mysqli_connect_error());
}

// Set charset cho tiếng Việt
mysqli_set_charset($conn, 'utf8mb4');
