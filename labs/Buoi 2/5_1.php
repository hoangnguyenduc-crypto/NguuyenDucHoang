<?php
$a = 10; // Ví dụ giá trị của a
$b = 3;  // Ví dụ giá trị của b

// Tính phần nguyên và phần dư
$quotient = intdiv($a, $b);  // Phần nguyên của phép chia
$remainder = $a % $b;        // Phần dư của phép chia

echo "Phần nguyên của $a / $b là: $quotient<br/>";
echo "Phần dư của $a / $b là: $remainder<br/>";
?>
