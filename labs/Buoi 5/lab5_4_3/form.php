<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đăng ký thành viên</title>
</head>
<body>
    <h2>Form Đăng Ký Thành Viên</h2>

    <?php
    $errors = [];
    $username = $gender = $province = "";
    $hobbies = [];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lấy dữ liệu từ form
        $username = trim($_POST["username"]);
        $password = $_POST["password"];
        $repassword = $_POST["repassword"];
        $gender = $_POST["gender"] ?? "";
        $province = $_POST["province"];
        $hobbies = $_POST["hobbies"] ?? [];

        // Kiểm tra dữ liệu bắt buộc
        if (empty($username)) {
            $errors[] = "Tên đăng nhập là bắt buộc.";
        }
        if (empty($password)) {
            $errors[] = "Mật khẩu là bắt buộc.";
        }
        if (empty($repassword)) {
            $errors[] = "Vui lòng nhập lại mật khẩu.";
        }
        if ($password !== $repassword) {
            $errors[] = "Mật khẩu và nhập lại mật khẩu không khớp.";
        }
        if (empty($gender)) {
            $errors[] = "Vui lòng chọn giới tính.";
        }
        if ($province == "chon") {
            $errors[] = "Vui lòng chọn tỉnh.";
        }

        // Kiểm tra hình ảnh nếu có
        $imageName = "";
        if (isset($_FILES["avatar"]) && $_FILES["avatar"]["error"] == 0) {
            $allowedTypes = ["image/jpeg", "image/png", "image/bmp", "image/gif"];
            if (!in_array($_FILES["avatar"]["type"], $allowedTypes)) {
                $errors[] = "File hình ảnh không hợp lệ. Chỉ chấp nhận .jpg, .png, .bmp, .gif.";
            } else {
                $imageName = $_FILES["avatar"]["name"];
                // Bạn có thể thêm lệnh move_uploaded_file() nếu muốn lưu ảnh
            }
        }

        // Hiển thị kết quả
        if (empty($errors)) {
            echo "<h3>Thông tin đăng ký:</h3>";
            echo "Tên đăng nhập: <strong>$username</strong><br>";
            echo "Giới tính: <strong>$gender</strong><br>";
            echo "Tỉnh: <strong>$province</strong><br>";
            echo "Sở thích: <strong>" . (!empty($hobbies) ? implode(", ", $hobbies) : "Không có") . "</strong><br>";
            if ($imageName) {
                echo "Hình ảnh: <strong>$imageName</strong><br>";
            }
        } else {
            echo "<h3 style='color:red;'>Lỗi:</h3><ul>";
            foreach ($errors as $err) {
                echo "<li>$err</li>";
            }
            echo "</ul>";
        }
    }
    ?>

    <form method="post" action="lab5_4_3.php" enctype="multipart/form-data">
        <label>Tên đăng nhập (*):</label><br>
        <input type="text" name="username" value="<?= htmlspecialchars($username) ?>"><br><br>

        <label>Mật khẩu (*):</label><br>
        <input type="password" name="password"><br><br>

        <label>Nhập lại mật khẩu (*):</label><br>
        <input type="password" name="repassword"><br><br>

        <label>Giới tính (*):</label><br>
        <input type="radio" name="gender" value="Nam" <?= ($gender == "Nam") ? "checked" : "" ?>> Nam
        <input type="radio" name="gender" value="Nữ" <?= ($gender == "Nữ") ? "checked" : "" ?>> Nữ<br><br>

        <label>Sở thích:</label><br>
        <input type="checkbox" name="hobbies[]" value="Đọc sách"> Đọc sách
        <input type="checkbox" name="hobbies[]" value="Du lịch"> Du lịch
        <input type="checkbox" name="hobbies[]" value="Thể thao"> Thể thao
        <input type="checkbox" name="hobbies[]" value="Âm nhạc"> Âm nhạc<br><br>

        <label>Hình ảnh (tùy chọn):</label><br>
        <input type="file" name="avatar"><br><br>

        <label>Tỉnh (*):</label><br>
        <select name="province">
            <option value="chon">-- Chọn tỉnh --</option>
            <option value="Hà Nội" <?= ($province == "Hà Nội") ? "selected" : "" ?>>Hà Nội</option>
            <option value="TP. HCM" <?= ($province == "TP. HCM") ? "selected" : "" ?>>TP. HCM</option>
            <option value="Đà Nẵng" <?= ($province == "Đà Nẵng") ? "selected" : "" ?>>Đà Nẵng</option>
            <option value="Cần Thơ" <?= ($province == "Cần Thơ") ? "selected" : "" ?>>Cần Thơ</option>
        </select><br><br>

        <input type="submit" value="Đăng ký">
        <input type="reset" value="Làm lại">
    </form>
</body>
</html>
