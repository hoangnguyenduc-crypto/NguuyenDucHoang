<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Loại bỏ khoảng trắng dư thừa</title>
</head>
<body>
<?php
// Hàm loại bỏ các khoảng trắng dư thừa
function loaiBoKhoangTrangDu($str) {
    // Loại bỏ khoảng trắng ở đầu và cuối chuỗi
    $str = trim($str);
    
    // Thay tất cả các khoảng trắng thừa giữa các từ thành một khoảng trắng duy nhất
    $str = preg_replace('/\s+/', ' ', $str);
    
    return $str;
}

// Ví dụ chuỗi
$chuoi = "  Đây    là   một   chuỗi   với   khoảng trắng   dư thừa   ";

// Loại bỏ khoảng trắng dư thừa
$ketQua = loaiBoKhoangTrangDu($chuoi);

// In kết quả
echo "Chuỗi sau khi loại bỏ khoảng trắng dư thừa: '$ketQua'";
?>
</body>
</html>
