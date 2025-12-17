<?php
// URL nguồn
$url = "http://thethao.vnexpress.net/";

// Lấy nội dung HTML từ trang
$content = @file_get_contents($url);

if ($content !== false) {

    // -----------------------------------------------
    // Biểu thức chính quy tìm tất cả các thẻ div có
    // phần tử con chứa class="title_news"
    // -----------------------------------------------
    $pattern = '/<div[^>]*>.*?<[^>]*class=["\']title_news["\'][^>]*>.*?<\/div>/is';

    // Mảng lưu kết quả
    preg_match_all($pattern, $content, $arr);

    // -----------------------------------------------
    // In kết quả
    // -----------------------------------------------
    if (!empty($arr[0])) {

        foreach ($arr[0] as $divContent) {
            echo "Nội dung tìm được:<br>";
            echo "<pre>" . htmlspecialchars($divContent) . "</pre><br>";
        }

    } else {
        echo "Không tìm thấy các thẻ chứa class='title_news'.";
    }

} else {
    echo "Không thể tải nội dung trang.";
}
?>
