<?php
	include("lab2_5a.php");
    include("lab2_5b.php");//xoa
	include("lab2_5b.php");//xoa
    //Warning: include(lab2_5b.php): failed to open stream: No such file or directory in ... on line X
    //gia tri cua 4_6 la 10


    echo"Warning: include(lab2_5b.php): failed to open stream: No such file or directory in ... on line X<br/>";
    echo"gia tri cua 4_6 la 10<br/>";

    require("lab2_5a.php");
	require("lab2_5b.php");//xoa
	require("lab2_5b.php");//xoa
    //Fatal error: require(): Failed opening required 'lab2_5b.php' (include_path='...') in ... on line X
    //Script se dung lai ngay lap tuc va khong in ra gia tri cua $x.

     echo"Fatal error: require(): Failed opening required 'lab2_5b.php' (include_path='...') in ... on line X<br/>";
    echo"Script se dung lai ngay lap tuc va khong in ra gia tri cua $x<br/>";


   //include chi canh bao va tiep tuc thuc thi khi khong tim thay file.
   //require gay loi fatal va dung toan bo script khi khong tim thay file.

   echo"include chi canh bao va tiep tuc thuc thi khi khong tim thay file.<br/>";
   echo"require gay loi fatal va dung toan bo script khi khong tim thay file.<br/>";

?>
