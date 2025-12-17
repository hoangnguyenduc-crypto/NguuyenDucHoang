<?php
// product_detail.php - trang chi tiết sản phẩm laptop đơn giản

include 'config.php';
session_start();

// Lấy user_id nếu đã đăng nhập
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Lấy id sản phẩm từ URL: product_detail.php?id=5
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('location: shop.php');
    exit;
}

$product_id = (int)$_GET['id'];

// Lấy thông tin sản phẩm
$stmt = mysqli_prepare($conn, "SELECT * FROM `products` WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result  = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    $error_message = 'Không tìm thấy sản phẩm!';
}

function text_or_default($value, $default = 'Đang cập nhật') {
    $value = trim((string)$value);
    return $value !== '' ? htmlspecialchars($value) : $default;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chi tiết sản phẩm - Laptop Shop</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .product-detail-wrapper {
            max-width: 1100px;
            margin: 20px auto 40px;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: grid;
            grid-template-columns: minmax(240px, 360px) 1fr;
            gap: 24px;
        }
        .product-detail-image {
            text-align: center;
        }
        .product-detail-image img {
            max-width: 100%;
            max-height: 360px;
            object-fit: contain;
        }
        .product-detail-info h2 {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }
        .product-detail-price {
            font-size: 2rem;
            font-weight: 700;
            color: #e67e22;
            margin-bottom: 12px;
        }
        .product-detail-meta {
            font-size: 1.4rem;
            margin-bottom: 10px;
        }
        .product-detail-meta span {
            display: inline-block;
            margin-right: 20px;
        }
        .spec-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 1.4rem;
        }
        .spec-table th,
        .spec-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
        }
        .spec-table th {
            width: 160px;
            text-align: left;
            background: #f8f8f8;
            font-weight: 600;
        }
        .product-detail-actions {
            margin-top: 16px;
        }
        .product-detail-actions .qty {
            width: 80px;
            text-align: center;
            margin-right: 10px;
        }
        .back-link {
            margin-top: 20px;
        }
        @media (max-width: 768px) {
            .product-detail-wrapper {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<?php include 'header.php'; ?>

<section class="products" style="min-height: 70vh;">
    <h1 class="title">Chi tiết sản phẩm</h1>

    <?php if (!empty($error_message)): ?>
        <p class="empty"><?php echo $error_message; ?></p>
        <div style="text-align:center; margin-top: 20px;">
            <a href="shop.php" class="option-btn">← Quay lại cửa hàng</a>
        </div>
    <?php else: ?>
        <div class="product-detail-wrapper">
            <div class="product-detail-image">
                <img src="images/product/<?php echo htmlspecialchars($product['image']); ?>"
                     alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>

            <div class="product-detail-info">
                <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                <div class="product-detail-price">
                    <?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ
                </div>

                <div class="product-detail-meta">
                    <span><strong>Mã sản phẩm:</strong> #<?php echo $product['id']; ?></span>
                    <span><strong>Tồn kho:</strong> <?php echo (int)$product['stock']; ?></span>
                    <span><strong>Đã bán:</strong> <?php echo (int)$product['sold']; ?></span>
                </div>

                <h3 style="margin-top:10px; font-size:1.6rem;">Thông số kỹ thuật</h3>
                <table class="spec-table">
                    <tr>
                        <th>CPU</th>
                        <td><?php echo text_or_default($product['cpu']); ?></td>
                    </tr>
                    <tr>
                        <th>RAM</th>
                        <td><?php echo text_or_default($product['ram']); ?></td>
                    </tr>
                    <tr>
                        <th>Ổ cứng</th>
                        <td><?php echo text_or_default($product['storage']); ?></td>
                    </tr>
                    <tr>
                        <th>Card đồ họa</th>
                        <td><?php echo text_or_default($product['vga']); ?></td>
                    </tr>
                    <tr>
                        <th>Màn hình</th>
                        <td><?php echo text_or_default($product['screen']); ?></td>
                    </tr>
                    <tr>
                        <th>Hệ điều hành</th>
                        <td><?php echo text_or_default($product['os']); ?></td>
                    </tr>
                </table>

                <?php if (!empty(trim((string)$product['description']))): ?>
                    <h3 style="margin-top:10px; font-size:1.6rem;">Mô tả chi tiết</h3>
                    <p style="font-size:1.4rem; line-height:1.5;">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>
                <?php endif; ?>

                <form action="shop.php" method="post" class="product-detail-actions">
                    <input type="number" min="1" name="product_quantity" value="1" class="qty">

                    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                    <input type="hidden" name="product_price" value="<?php echo (int)$product['price']; ?>">
                    <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($product['image']); ?>">

                    <input type="submit" value="Thêm vào giỏ hàng" name="add_to_cart" class="btn">
                    <a href="shop.php" class="option-btn back-link">← Quay lại cửa hàng</a>
                </form>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php include 'footer.php'; ?>

<script src="./js/script.js"></script>
</body>
</html>
