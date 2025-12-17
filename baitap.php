<?php
require 'config.php';      // Kết nối database
session_start();           // Khởi động session

// Gán user_id an toàn để header.php khỏi báo lỗi
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Lab</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        
        /* Header Style */
        .header { text-align: center; margin-bottom: 30px; }
        h1 { color: #2c3e50; margin: 0; }
        .breadcrumb { margin-top: 10px; color: #666; font-size: 0.9em; }
        
        /* Button Quay lại */
        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .btn-back:hover { background-color: #5a6268; }

        /* Grid Layout */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        /* Card Style */
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            text-align: center;
            border: 1px solid #e1e4e8;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.1);
            border-color: #007bff;
        }
        .card a {
            display: block;
            padding: 30px 20px;
            text-decoration: none;
            color: #333;
        }
        .icon { font-size: 3em; display: block; margin-bottom: 15px; }
        .title { font-weight: bold; font-size: 1.1em; word-wrap: break-word;}
        .meta { font-size: 0.8em; color: #888; margin-top: 5px; display: block;}

        /* Màu icon riêng biệt */
        .folder-icon { color: #f1c40f; }
        .php-icon { color: #8892bf; }
        .html-icon { color: #e44d26; }
        .img-icon { color: #2ecc71; }
        
        .empty-msg { text-align: center; width: 100%; grid-column: 1 / -1; color: #999; padding: 40px; }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="container">
    <?php
    // --- CẤU HÌNH ---
    $baseDir = 'labs'; // Thư mục chứa các buổi Lab

    // Lấy tham số folder
    $currentFolder = isset($_GET['folder']) ? $_GET['folder'] : null;

    // Chặn truy cập trái phép
    if ($currentFolder && (strpos($currentFolder, '..') !== false || strpos($currentFolder, '/') !== false)) {
        die("Đường dẫn không hợp lệ!");
    }

    // --- TRƯỜNG HỢP 1: HIỂN THỊ FILE TRONG BUỔI ---
    if ($currentFolder && is_dir($baseDir . '/' . $currentFolder)) {
        
        $fullPath = $baseDir . '/' . $currentFolder;
        
        echo "<div class='header'>
                <h1>📂 $currentFolder</h1>
                <div class='breadcrumb'>Danh sách bài tập</div>
              </div>";
        
        echo "<a href='baitap.php' class='btn-back'>⬅️ Quay lại</a>";
        
        echo "<div class='grid-container'>";
        
        $files = glob("$fullPath/*");
        natsort($files);

        if ($files) {
            foreach ($files as $filePath) {
                
                if (is_dir($filePath)) continue;

                $fileName = basename($filePath);
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $icon = '📄'; $iconClass = '';
                if ($ext == 'php') { $icon = '🐘'; $iconClass = 'php-icon'; }
                elseif ($ext == 'html') { $icon = '🌐'; $iconClass = 'html-icon'; }
                elseif (in_array($ext, ['jpg','jpeg','png','gif'])) { $icon = '🖼️'; $iconClass = 'img-icon'; }

                echo "
                <div class='card'>
                    <a href='$filePath' target='_blank'>
                        <span class='icon $iconClass'>$icon</span>
                        <span class='title'>$fileName</span>
                        <span class='meta'>Click để chạy</span>
                    </a>
                </div>";
            }
        } else {
            echo "<div class='empty-msg'>Chưa có file nào trong buổi này.</div>";
        }

        echo "</div>";

    } 
    // --- TRƯỜNG HỢP 2: DANH SÁCH CÁC BUỔI ---
    else {

        echo "<div class='header'>
                <h1>DANH SÁCH BÀI TẬP LAB</h1>
                <div class='breadcrumb'>Chọn buổi học để xem bài</div>
              </div>";

        echo "<div class='grid-container'>";

        if (is_dir($baseDir)) {

            $folders = glob("$baseDir/*", GLOB_ONLYDIR);
            natsort($folders);

            if ($folders) {
                foreach ($folders as $folderPath) {
                    $folderName = basename($folderPath);
                    $link = "?folder=" . urlencode($folderName);

                    echo "
                    <div class='card'>
                        <a href='$link'>
                            <span class='icon folder-icon'>📁</span>
                            <span class='title'>$folderName</span>
                            <span class='meta'>Mở thư mục</span>
                        </a>
                    </div>";
                }
            } else {
                echo "<div class='empty-msg'>Thư mục '$baseDir' trống.</div>";
            }

        } else {
            echo "<div class='empty-msg' style='color:red'>Không tìm thấy thư mục '$baseDir'!</div>";
        }

        echo "</div>";
    }
    ?>
</div>

</body>
</html>
