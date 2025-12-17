<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>VD5_1</title>
</head>

<body>
<?php
// Hàm kiểm tra số nguyên tố
function kiemtranguyento($x)
{
    if($x < 2) return false; // Số nhỏ hơn 2 không phải nguyên tố
    if($x == 2) return true; // 2 là số nguyên tố
    
    // Thay vòng lặp for bằng do...while
    $i = 2;
    do {
        if($x % $i == 0) {
            return false; // Nếu chia hết cho i thì không phải số nguyên tố
        }
        $i++;
    } while ($i <= sqrt($x)); // Chạy đến căn bậc hai của x
    
    return true; // Nếu không chia hết, thì là số nguyên tố
}

// Hàm xuất n số nguyên tố đầu tiên
function xuatnnguyento($n)
{
    $count = 0; // Đếm số lượng số nguyên tố đã xuất
    $num = 2;   // Bắt đầu từ số nguyên tố đầu tiên là 2
    
    echo "Các số nguyên tố đầu tiên $n là: <br/>";
    
    // Lặp cho đến khi đã tìm đủ n số nguyên tố
    while ($count < $n) {
        if (kiemtranguyento($num)) { // Kiểm tra nếu num là số nguyên tố
            echo $num . " ";
            $count++; // Tăng số lượng số nguyên tố đã tìm
        }
        $num++; // Kiểm tra số tiếp theo
    }
}

// Gọi hàm để xuất 10 số nguyên tố đầu tiên
xuatnnguyento(10);

?>
</body>
</html>
