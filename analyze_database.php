<?php
// Kiểm tra cấu trúc database
include 'config.php';

echo "=== PHÂN TÍCH CẤU TRÚC DATABASE ===\n\n";

// Lấy danh sách tất cả bảng
$tables_result = mysqli_query($conn, "SHOW TABLES");
echo "📋 Danh sách bảng:\n";
while($table = mysqli_fetch_array($tables_result)) {
    echo "- " . $table[0] . "\n";
}

echo "\n=== CHI TIẾT CẤU TRÚC CÁC BẢNG LIÊN QUAN ĐẶT HÀNG ===\n\n";

// Kiểm tra bảng products
echo "🛍️ BẢNG PRODUCTS:\n";
$result = mysqli_query($conn, "DESCRIBE products");
while($row = mysqli_fetch_assoc($result)) {
    echo "  " . $row['Field'] . " - " . $row['Type'] . " (" . $row['Null'] . ")\n";
}

// Kiểm tra bảng orders
echo "\n📦 BẢNG ORDERS:\n";
$result = mysqli_query($conn, "DESCRIBE orders");
while($row = mysqli_fetch_assoc($result)) {
    echo "  " . $row['Field'] . " - " . $row['Type'] . " (" . $row['Null'] . ")\n";
}

// Kiểm tra bảng cart
echo "\n🛒 BẢNG CART:\n";
$result = mysqli_query($conn, "DESCRIBE cart");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        echo "  " . $row['Field'] . " - " . $row['Type'] . " (" . $row['Null'] . ")\n";
    }
} else {
    echo "  ❌ Bảng cart không tồn tại\n";
}

// Kiểm tra bảng users
echo "\n👤 BẢNG USERS:\n";
$result = mysqli_query($conn, "DESCRIBE users");
while($row = mysqli_fetch_assoc($result)) {
    echo "  " . $row['Field'] . " - " . $row['Type'] . " (" . $row['Null'] . ")\n";
}

echo "\n=== MẪU DỮ LIỆU ===\n\n";

// Lấy mẫu đơn hàng
echo "📋 SAMPLE ORDERS (3 đơn gần nhất):\n";
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC LIMIT 3");
while($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['id'] . " | User: " . $row['user_id'] . " | Total: " . $row['total_price'] . " | Status: " . $row['payment_status'] . "\n";
    echo "  Products: " . $row['total_products'] . "\n";
    echo "  Date: " . $row['placed_on'] . "\n\n";
}

mysqli_close($conn);
?>