<?php
function postIndex($index, $value="")
{
    if (!isset($_POST[$index])) return $value;
    return trim($_POST[$index]);
}

function checkUserName($string)
{
    // Kiểm tra Username: chỉ cho phép ký tự a-z, A-Z, số 0-9, ký tự ., _ và -
    if (preg_match("/^[a-zA-Z0-9._-]*$/", $string)) 
        return true;
    return false;
}

function checkPassword($password)
{
    // Mật khẩu phải có ít nhất 8 ký tự, một ký tự số, một ký tự hoa, một ký tự thường
    if (preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,}$/", $password)) 
        return true;
    return false;
}

function checkEmail($string)
{
    // Kiểm tra định dạng email
    if (preg_match("/^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/", $string)) 
        return true;
    return false;
}

function checkPhone($phone)
{
    // Kiểm tra số điện thoại chỉ chứa các ký tự số
    if (preg_match("/^\d+$/", $phone)) 
        return true;
    return false;
}

function checkBirthDate($date)
{
    // Kiểm tra ngày sinh phải theo định dạng dd/mm/yyyy hoặc dd-mm-yyyy
    if (preg_match("/^(0[1-9]|[12][0-9]|3[01])[-\/](0[1-9]|1[0-2])[-\/](\d{4})$/", $date)) 
        return true;
    return false;
}

$sm = postIndex("submit");
$username = postIndex("username");
$password = postIndex("password");
$email = postIndex("email");
$phone = postIndex("phone");
$date = postIndex("date");

// Biến flag để kiểm tra xem tất cả dữ liệu có hợp lệ không
$isValid = true;
$errors = []; // Mảng lưu lỗi nếu có

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>vd4.2</title>
<style>
fieldset{width:50%; margin:100px auto;}
.info{width:600px; color:#006; background:#6FC; margin:0 auto}
#frm1 input{width:300px}
</style>
</head>

<body>
<fieldset>
<legend style="margin:0 auto">Đăng ký thông tin </legend>
<form action="vd4.2.php" method="post" enctype="multipart/form-data" id='frm1'>
<table align="center">
    <tr>
        <td width="88">UserName</td>
        <td width="317"><input type="text" name="username" value="<?php echo $username; ?>" />*</td>
    </tr>
    <tr>
        <td>Mật khẩu</td>
        <td><input type="password" name="password" id="password" />*</td>
    </tr>
    <tr>
        <td>Email</td>
        <td><input type="text" name="email" value="<?php echo $email; ?>" />*</td>
    </tr>
    <tr>
        <td>Ngày sinh</td>
        <td><input type="text" name="date" value="<?php echo $date; ?>" />*</td>
    </tr>
    <tr>
        <td>Điện thoại</td>
        <td><input type="text" name="phone" value="<?php echo $phone; ?>" /></td>
    </tr>
    <tr>
        <td colspan="2" align="center"><input type="submit" value="submit" name="submit"></td>
    </tr>
</table>
</form>
</fieldset>

<?php
if ($sm != "") {
    $isValid = true; // Đặt lại biến flag là true

    // Xử lý kiểm tra lỗi
    if (checkUserName($username) == false) {
        $errors[] = "Username: Các ký tự được phép: a-z, A-Z, số 0-9, ký tự ., _ và - <br>";
        $isValid = false;
    }

    if (checkPassword($password) == false) {
        $errors[] = "Mật khẩu phải có ít nhất 8 ký tự, bao gồm ít nhất một ký tự số, một ký tự hoa và một ký tự thường.<br>";
        $isValid = false;
    }

    if (checkEmail($email) == false) {
        $errors[] = "Định dạng email sai!<br>";
        $isValid = false;
    }

    if (checkPhone($phone) == false) {
        $errors[] = "Số điện thoại chỉ chứa ký tự số!<br>";
        $isValid = false;
    }

    if (checkBirthDate($date) == false) {
        $errors[] = "Ngày sinh phải theo định dạng dd/mm/yyyy hoặc dd-mm-yyyy!<br>";
        $isValid = false;
    }

    // Nếu có lỗi, hiển thị tất cả lỗi
    if (!$isValid) {
        echo "<div class='info'>Lỗi<br />";
        echo implode("", $errors); // Kết nối các lỗi thành một chuỗi
        echo "</div>";
    }

    // Nếu không có lỗi, hiển thị thông báo thành công
    if ($isValid) {
        echo "<div class='info'>✔️ Đăng kí thành công</div>";
    }
}
?>

</body>
</html>
