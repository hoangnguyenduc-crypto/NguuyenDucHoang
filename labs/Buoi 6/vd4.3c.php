<?php
$url = 'https://vnexpress.net/the-thao';

// Khởi tạo cURL
$ch = curl_init();

// Thiết lập cURL
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // cho phép redirect
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // bỏ kiểm tra SSL nếu server yếu

// **THIẾT LẬP USER-AGENT GIẢ LẬP TRÌNH DUYỆT**
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122 Safari/537.36'
]);

// Thực thi
$content = curl_exec($ch);

// Kiểm tra lỗi
if ($content === false) {
    echo "Lỗi cURL: " . curl_error($ch);
    curl_close($ch);
    exit;
}

curl_close($ch);

// In HTML trả về
echo "<h2>HTML lấy từ $url</h2>";
echo "<pre>";
echo htmlspecialchars($content);
echo "</pre>";
?>
