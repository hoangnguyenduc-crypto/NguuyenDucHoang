<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>VD5_4</title>
</head>
<body>
<?php
// Hàm xuất ra hình chữ nhật rỗng
function xuatHinhChuNhat($d, $r) {
    // Dòng đầu tiên: in tất cả dấu *
    for ($i = 0; $i < $d; $i++) {
        echo "* ";
    }
    echo "<br/>"; // Chuyển sang dòng mới

    // Các dòng ở giữa
    for ($i = 0; $i < $r - 2; $i++) {
        echo "* "; // Dấu * ở đầu dòng
        for ($j = 0; $j < $d - 2; $j++) {
            echo "&nbsp;&nbsp;"; // In khoảng trắng
        }
        echo "* "; // Dấu * ở cuối dòng
        echo "<br/>"; // Chuyển sang dòng mới
    }

    // Dòng cuối cùng (giống dòng đầu tiên)
    for ($i = 0; $i < $d; $i++) {
        echo "* ";
    }
}

// Thử xuất ra hình chữ nhật rỗng với chiều dài d=6 và chiều rộng r=4
xuatHinhChuNhat(6, 4);
?>
</body>
</html>
