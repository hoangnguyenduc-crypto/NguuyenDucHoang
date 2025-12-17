<?php
$a = 1; // Ví dụ giá trị của a
$b = -3; // Ví dụ giá trị của b
$c = 2; // Ví dụ giá trị của c

// Tính delta
$delta = $b * $b - 4 * $a * $c;

if ($delta > 0) {
    // Hai nghiệm phân biệt
    $x1 = (-$b + sqrt($delta)) / (2 * $a);
    $x2 = (-$b - sqrt($delta)) / (2 * $a);
    echo "Phương trình có hai nghiệm phân biệt: x1 = $x1 và x2 = $x2<br/>";
} elseif ($delta == 0) {
    // Nghiệm kép
    $x = -$b / (2 * $a);
    echo "Phương trình có nghiệm kép: x = $x<br/>";
} else {
    // Không có nghiệm thực
    echo "Phương trình vô nghiệm thực.<br/>";
}
?>
