<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>VD5_3</title>
</head>
<body>
<?php
// Hàm tính tổng các chữ số có trong chuỗi
function tongChusoTrongChuoI($str) {
    $sum = 0; // Biến lưu tổng các chữ số
    
    // Duyệt qua từng ký tự trong chuỗi
    for ($i = 0; $i < strlen($str); $i++) {
        // Kiểm tra xem ký tự có phải là chữ số không
        if (is_numeric($str[$i])) {
            // Nếu là chữ số, cộng vào tổng
            $sum += $str[$i];
        }
    }
    
    return $sum;
}

// Ví dụ chuỗi
$chuoi = "ngay15thang7nam2015";

// Tính tổng các chữ số trong chuỗi
$tong = tongChusoTrongChuoI($chuoi);

// In kết quả
echo "Tổng các chữ số có trong chuỗi '$chuoi' là: $tong";
?>
</body>
</html>
