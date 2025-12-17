<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Upload Hình Ảnh</title>
</head>
<body>
    <h2>Form Upload Hình Ảnh</h2>

    <form method="post" enctype="multipart/form-data" action="">
        <label>Chọn hình ảnh để tải lên:</label><br>
        <input type="file" name="image" accept="image/*"><br><br>
        <input type="submit" value="Tải lên">
    </form>

    <hr>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $fileName = $_FILES['image']['name'];
            $fileType = $_FILES['image']['type'];
            $tempPath = $_FILES['image']['tmp_name'];
            $fileSize = $_FILES['image']['size'];

            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp'];

            if (in_array($fileType, $allowedTypes)) {
                // Tạo thư mục uploads nếu chưa có
                if (!is_dir('uploads')) {
                    mkdir('uploads', 0755, true);
                }

                $destination = "uploads/" . basename($fileName);

                if (move_uploaded_file($tempPath, $destination)) {
                    echo "<p style='color:green;'>File đã được tải lên thành công!</p>";
                    echo "<p>Hình ảnh:</p><img src='$destination' width='200'>";
                } else {
                    echo "<p style='color:red;'>Lỗi khi di chuyển file!</p>";
                }
            } else {
                echo "<p style='color:red;'>Không phải file hình ảnh hợp lệ! Chỉ chấp nhận JPG, PNG, GIF, BMP.</p>";
            }
        } else {
            echo "<p style='color:red;'>Có lỗi xảy ra khi tải file!</p>";
        }
    }
    ?>
</body>
</html>
