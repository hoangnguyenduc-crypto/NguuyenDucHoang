<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>VD4_4</title>
<style>
    #banco{border:solid; padding:15px; background:#E8E8E8}
    #banco .cellBlack{width:50px; height:50px; background:black; float:left; }
    #banco .cellWhite{width:50px; height:50px; background:white; float:left}
    .clear{clear:both}
</style>
</head>

<body>

<?php
// Hàm tạo bảng cửu chương
function BCC($n, $color="green") {
    // Tạo bảng cửu chương
    $output = "<table bgcolor='$color'>";
    $output .= "<tr><td colspan='3'>Bảng cửu chương $n</td></tr>";

    for ($i = 1; $i <= 10; $i++) {
        $output .= "<tr><td>$n</td><td>$i</td><td>" . $n * $i . "</td></tr>";
    }

    $output .= "</table>";
    return $output;
}

// Hàm tạo bàn cờ vua
function BanCo($size = 8) {
    $output = "<div id='banco'>";
    
    for ($i = 1; $i <= $size; $i++) {
        for ($j = 1; $j <= $size; $j++) {
            $classCss = (($i + $j) % 2) == 0 ? "cellWhite" : "cellBlack";
            $output .= "<div class='$classCss'> $i - $j</div>";
        }
        $output .= "<div class='clear' /></div>";
    }

    $output .= "</div>";
    return $output;
}

// Hàm tổng hợp gọi các hàm BCC và BanCo
function aggregateFunctions() {
    // Tạo chuỗi chứa tên các hàm
    $functions = [
        'BCC' => function() {
            return BCC(6, "red"); // Gọi bảng cửu chương với n = 6 và màu đỏ
        },
        'BanCo' => function() {
            return BanCo(); // Gọi bàn cờ vua mặc định với kích thước 8x8
        }
    ];
    
    // Khởi tạo chuỗi kết quả
    $result = "";
    
    // Lặp qua các hàm và gọi chúng
    foreach ($functions as $function) {
        $result .= $function() . "<br>"; // Gọi hàm và thêm vào chuỗi
    }

    // Trả về chuỗi đã tổng hợp
    return $result;
}

// Gọi hàm tổng hợp và in kết quả
echo aggregateFunctions();

?>

</body>
</html>
