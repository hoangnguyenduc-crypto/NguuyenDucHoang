<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>VD5_2</title>
</head>
<body>
<?php
// Hàm kiểm tra chuỗi có đối xứng không
function kiemtrachuoidoixung($str) {
    // Xóa các ký tự không phải là chữ cái và chuyển sang chữ thường
    $str = strtolower(preg_replace("/[^a-zA-Z0-9]/", "", $str));

    // Lấy chiều dài chuỗi
    $length = strlen($str);
    
    // So sánh ký tự từ đầu và cuối chuỗi
    for ($i = 0; $i < $length / 2; $i++) {
        if ($str[$i] !== $str[$length - $i - 1]) {
            return false; // Nếu có sự khác biệt, không phải chuỗi đối xứng
        }
    }
    return true; // Nếu không có sự khác biệt, là chuỗi đối xứng
}

// Kiểm tra ví dụ
$chuoi1 = "abcba";
$chuoi2 = "abcdba";

// In kết quả kiểm tra
echo "Chuỗi '$chuoi1' " . (kiemtrachuoidoixung($chuoi1) ? "là chuỗi đối xứng" : "không phải chuỗi đối xứng") . "<br/>";
echo "Chuỗi '$chuoi2' " . (kiemtrachuoidoixung($chuoi2) ? "là chuỗi đối xứng" : "không phải chuỗi đối xứng") . "<br/>";

?>
</body>
</html>
