<?php
session_start();
include 'config.php';

header('Content-Type: application/json; charset=utf-8');

// Chỉ cho admin truy cập
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden: admin only'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Lấy đơn hàng thanh toán thành công trong 7 ngày gần đây
$recent_query = "
    SELECT total_products, placed_on 
    FROM `orders` 
    WHERE payment_status = 'Thành công' 
      AND placed_on >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
    ORDER BY placed_on DESC
";

$recent_result = mysqli_query($conn, $recent_query);

if (!$recent_result) {
    http_response_code(500);
    echo json_encode(['error' => mysqli_error($conn)], JSON_UNESCAPED_UNICODE);
    exit;
}

$recent_counts = [];

// total_products dạng: "Tên SP 1 (2), Tên SP 2 (1), ..."
while ($order = mysqli_fetch_assoc($recent_result)) {
    $total_products = $order['total_products'];

    // Tách theo dấu phẩy
    $products = explode(',', $total_products);

    foreach ($products as $product) {
        $product = trim($product);
        if (empty($product)) continue;

        // Bắt pattern "Tên sản phẩm (số lượng)"
        if (preg_match('/(.+?)\s*\((\d+)\)/u', $product, $m)) {
            $pname = trim($m[1]);
            $qty   = (int)$m[2];

            if ($pname === '') continue;

            if (isset($recent_counts[$pname])) {
                $recent_counts[$pname] += $qty;
            } else {
                $recent_counts[$pname] = $qty;
            }
        }
    }
}

// Sắp xếp giảm dần theo số lượng
arsort($recent_counts);

// Lấy top 5
$recent_top = array_slice($recent_counts, 0, 5, true);

// Trả JSON
echo json_encode(
    [
        'recent_top' => $recent_top,
        'all_counts' => $recent_counts
    ],
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);
