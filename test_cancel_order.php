<?php
// Mô phỏng test chức năng hủy đơn hàng
include 'config.php';
session_start();

// Giả lập user đăng nhập
$_SESSION['user_id'] = 16; // User ID từ đơn hàng test

echo "=== TEST CHỨC NĂNG HỦY ĐƠN HÀNG ===\n\n";

// Kiểm tra đơn hàng trước khi hủy
$order_id = 56; // ID đơn hàng test
$user_id = $_SESSION['user_id'];

echo "1. Kiểm tra đơn hàng ID: $order_id của User: $user_id\n";

$check_order = mysqli_query($conn, "SELECT * FROM `orders` WHERE id = '$order_id' AND user_id = '$user_id' AND payment_status = 'Đang duyệt'");

if (mysqli_num_rows($check_order) > 0) {
    $order_data = mysqli_fetch_assoc($check_order);
    echo "✅ Đơn hàng hợp lệ để hủy:\n";
    echo "   - Khách hàng: " . $order_data['name'] . "\n";
    echo "   - Tổng tiền: " . number_format($order_data['total_price']) . " VND\n";
    echo "   - Trạng thái: " . $order_data['payment_status'] . "\n\n";
    
    // Test hủy đơn (chỉ hiển thị, không thực thi)
    echo "2. Mô phỏng hủy đơn hàng...\n";
    echo "   SQL sẽ chạy: DELETE FROM orders WHERE id = '$order_id'\n";
    echo "   ✅ Đơn hàng có thể được hủy thành công!\n";
    
} else {
    echo "❌ Không thể hủy đơn hàng này!\n";
    echo "   - Đơn hàng không thuộc về user này\n";
    echo "   - Hoặc đơn hàng không ở trạng thái 'Đang duyệt'\n";
}

echo "\n=== HƯỚNG DẪN SỬ DỤNG ===\n";
echo "1. Đăng nhập vào website với user ID: 16\n";
echo "2. Truy cập: http://localhost/techshop/orders.php\n";
echo "3. Tìm đơn hàng có trạng thái 'Đang duyệt'\n";
echo "4. Nhấn nút 'Hủy đơn hàng' màu đỏ\n";
echo "5. Xác nhận hủy đơn trong popup\n";
echo "6. Đơn hàng sẽ bị xóa khỏi hệ thống\n";
?>