<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>4_1</title>
</head>

<body>
<?php
$a=1;
$kq=0;
function f()
{
	$GLOBALS['b']=2;
	//global $kq; 
    //Nếu xóa dòng global $kq; thì trong hàm f(), biến $kq sẽ là biến cục bộ, không ảnh hưởng đến biến $kq toàn cục.
	$kq=$GLOBALS['a']+$GLOBALS['b'];
}
f();
echo "a = $a<br/>";
echo "b = $b<br/>";
echo "kq = $kq<br/>";
echo "Nếu xóa dòng global $kq; thì trong hàm f(), biến $kq sẽ là biến cục bộ, không ảnh hưởng đến biến $kq toàn cục.<br/>";
?>
</body>
</html>