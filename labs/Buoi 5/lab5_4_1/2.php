<?php
// Kiểm tra nếu có tham số id được gửi qua URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    echo "Giá trị id nhận được là: " . htmlspecialchars($id);
} else {
    echo "Không có id được gửi.";
}
?>
