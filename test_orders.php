<?php
include 'config.php';

echo "=== KIỂM TRA ĐƠN HÀNG CÓ TRẠNG THÁI 'ĐANG DUYỆT' ===\n\n";

$result = mysqli_query($conn, "SELECT id, user_id, name, payment_status, total_price FROM orders WHERE payment_status = 'Đang duyệt' LIMIT 5");

if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row['id'] . " | User: " . $row['user_id'] . " | Khách: " . $row['name'] . " | Status: " . $row['payment_status'] . " | Price: " . number_format($row['total_price']) . " VND\n";
    }
} else {
    echo "Không có đơn hàng nào đang chờ duyệt.\n";
}

echo "\n=== KIỂM TRA TẤT CẢ TRẠNG THÁI ĐƠN HÀNG ===\n\n";
$result2 = mysqli_query($conn, "SELECT payment_status, COUNT(*) as count FROM orders GROUP BY payment_status");
while($row = mysqli_fetch_assoc($result2)) {
    echo "Trạng thái: " . $row['payment_status'] . " - Số lượng: " . $row['count'] . "\n";
}
?>