<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Tính tổng các số trong chuỗi</title>
</head>
<body>
<?php
// Hàm tính tổng các số trong chuỗi
function tinhTongCacSo($str) {
    // Sử dụng preg_match_all để tìm tất cả các chuỗi con là số
    preg_match_all('/\d+/', $str, $matches);
    
    // Mảng $matches chứa tất cả các số tìm được, ta cần cộng chúng lại
    $sum = 0;
    foreach ($matches[0] as $match) {
        $sum += (int)$match; // Chuyển đổi chuỗi con thành số nguyên và cộng vào tổng
    }
    
    return $sum;
}

// Ví dụ chuỗi
$chuoi = "ngay15thang7nam2015";

// Tính tổng các số trong chuỗi
$tong = tinhTongCacSo($chuoi);

// In kết quả
echo "Tổng các số có trong chuỗi '$chuoi' là: $tong";
?>
</body>
</html>
