<?php
$a = 3.5; // Bạn có thể thử với cả số nguyên và số thực

if (is_int($a)) {
    echo "$a là số nguyên.<br/>";
} elseif (is_float($a)) {
    echo "$a là số thực.<br/>";
} else {
    echo "$a không phải là số nguyên cũng không phải là số thực.<br/>";
}
?>
