<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>VD4_2</title>
</head>

<body>
<?php
	// Sử dụng WHILE để tìm n nhỏ nhất sao cho tổng > 1000
	$n = 1;
	$total = 0;

	while ($total <= 1000) {
		$total += $n;
		$n++;
	}

	echo "Số n nhỏ nhất sao cho tổng 1 + 2 + ... + n > 1000 là n = " . ($n - 1) . "<br/>";
?>


<?php
	// Sử dụng DO...WHILE để tìm n nhỏ nhất sao cho tổng > 1000
	/*
	$n = 1;
	$total = 0;

	do {
		$total += $n;
		$n++;
	} while ($total <= 1000);

	echo "Số n nhỏ nhất sao cho tổng 1 + 2 + ... + n > 1000 là n = " . ($n - 1) . "<br/>";*/
?>

</body>
</html>
