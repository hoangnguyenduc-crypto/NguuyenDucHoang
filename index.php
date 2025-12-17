<?php

include 'config.php';

session_start();

// Check if user is logged in
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

if (isset($_POST['add_to_cart'])) {

    // Nếu chưa đăng nhập thì chuyển hướng
    if ($user_id === null) {
        header('Location: login.php');
        exit();
    }

    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_image = mysqli_real_escape_string($conn, $_POST['product_image']);
    $product_quantity = (int)$_POST['product_quantity'];

    // Lấy số lượng tồn kho từ bảng products
    $check_stock = mysqli_query($conn, "SELECT stock FROM `products` WHERE name = '$product_name' LIMIT 1") or die(mysqli_error($conn));
    $stock_data = mysqli_fetch_assoc($check_stock);
    $available_stock = (int)$stock_data['stock'];


    if ($product_quantity > $available_stock) {
        $_SESSION['cart_message'] = "Số lượng bạn chọn vượt quá số lượng tồn kho! (Còn lại $available_stock sản phẩm)";
    } else {
        // Kiểm tra sản phẩm đã có trong giỏ chưa
        $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

        if (mysqli_num_rows($check_cart_numbers) > 0) {
            $_SESSION['cart_message'] = 'Sản phẩm đã có trong giỏ hàng!';
        } else {
            mysqli_query($conn, "INSERT INTO `cart`(user_id, name, price, quantity, image) 
                                 VALUES('$user_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
            $_SESSION['cart_message'] = 'Sản phẩm đã được thêm vào giỏ hàng!';
        }
    }

    // Redirect để hiển thị alert
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <!-- <link rel="icon" href="images/avt1.png" type="image/png" /> -->

    <!-- Font Awesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS File Link -->
    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="js/script.js">
    <style>
    /* CSS để ẩn các sản phẩm sau sản phẩm thứ 5 */
    .products .box-container .box:nth-child(n+10) {
        display: none;
    }

    /* brand-logo  */
    .brands-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 32px;
        justify-content: center;
        align-items: center;
        margin-top: 32px;
    }



    .brand-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 120px;
        text-decoration: none;
        color: #444;
        transition: transform 0.2s;
    }

    .brand-item:hover {
        transform: translateY(-6px) scale(1.07);
    }

    .brand-icon {
        width: 90px;
        height: 90px;
        background: #f5f5f7;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        font-size: 2.8rem;
        color: #888;
        transition: box-shadow 0.2s, color 0.2s, background 0.2s;
    }

    .brand-item:hover .brand-icon {
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.13);
        color: #007bff;
        background: #fff;
    }

    .brand-label {
        margin-top: 4px;
        font-size: 1.3rem;
        color: #444;
        text-align: center;
        font-weight: 500;
    }

    .brands-row,
    .brands-row2 {
        display: flex;
        justify-content: center;
        gap: 50px;
        margin: 40px 10px;
    }

    .brands-row2 {
        margin-bottom: -20px;
    }

    .home {
        position: relative;
        min-height: 83vh;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .slide {
        position: absolute;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        top: 0;
        left: 0;
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
    }

    .slide.show {
        opacity: 1;
    }

    .content {
        position: relative;
        color: white;
        text-align: center;
        z-index: 2;
    }

    /* Nút chuyển ảnh */
    .nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 2rem;
        background-color: rgba(0, 0, 0, 0.4);
        color: white;
        border: none;
        padding: 10px 15px;
        cursor: pointer;
        z-index: 3;
        transition: background-color 0.3s;
    }

    .nav-btn:hover {
        background-color: rgba(0, 0, 0, 0.7);
    }

    .nav-btn.prev {
        left: 10px;
    }

    .nav-btn.next {
        right: 10px;
    }

    .slide.active {
        opacity: 1;
        z-index: 2;
    }
    
    /* Highlight section */
    .highlight-section{
        padding:4rem 2rem 2rem;
        background: var(--light-bg);
    }
    .highlight-section .title{
        text-align:center;
        margin-bottom:2rem;
        color:var(--black);
        font-weight:600;
        letter-spacing:.05em;
    }
    .highlight-grid{
        max-width:1200px;
        margin:0 auto;
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
        gap:2rem;
    }
    .highlight-card{
        border:var(--border);
        border-radius:1.2rem;
        padding:2rem;
        background:var(--white);
        box-shadow:var(--box-shadow);
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease;
    }
    .highlight-card h3{
        font-size:2.2rem;
        margin-bottom:1rem;
        color:var(--primary);
    }
    .highlight-card p{
        font-size:1.6rem;
        color:var(--light-color);
        margin-bottom:1.5rem;
    }
    .highlight-card.gaming{
        border-top:4px solid #dc3545;
    }
    .highlight-card.office{
        border-top:4px solid #0d6efd;
    }
    .highlight-card.accessory{
        border-top:4px solid #20c997;
    }
    .highlight-card:hover{
        transform:translateY(-4px);
        box-shadow:0 .9rem 2rem rgba(15,23,42,.16);
        background:var(--secondary, #e9f2ff);
    }
    .brands {
    text-align: center;
    padding: 3rem 1rem;
}

.brand-grid {
    max-width: 1000px;
    margin: 2rem auto 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 1.2rem;
}

.brand-box {
    padding: 1rem 1.2rem;
    border: var(--border);
    border-radius: .7rem;
    background: var(--white);
    font-size: 1.7rem;
    font-weight: 500;
    color: var(--primary);
    text-decoration: none;
    transition: 0.2s ease;
    box-shadow: var(--box-shadow);
}

.brand-box:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-3px);
}


    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <section class="home">
        <!-- Các slide ảnh nền -->
        <div class="slide show"
            style="background-image: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.2)),url('images/img_nền/slide-1.jpg')">
        </div>
        <div class="slide"
            style="background-image:linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.2)),url('images/img_nền/slide-2.jpg')">
        </div>
        <div class="slide"
            style="background-image: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.2)),url('images/img_nền/slide-3.jpg')">
        </div>

        <!-- Nút điều hướng -->
        <button class="nav-btn prev">&#10094;</button>
        <button class="nav-btn next">&#10095;</button>

        <!-- Nội dung hiển thị -->
        <div class="content">
            <h3>LAPTOP MACBOOK • GAMING • VĂN PHÒNG</h3>
            <p>Chọn ngay chiếc laptop phù hợp cho công việc văn phòng, chiến game cực đã
                hoặc học tập mượt mà với các dòng máy mới nhất.</p>
            <a href="sanpham.php" class="white-btn">XEM SẢN PHẨM</a>
        </div>
    </section>


<!-- Section các hãng laptop -->
<section class="brands">
    <h2 class="title">THƯƠNG HIỆU LAPTOP</h2>

    <div class="brand-grid">
        <a href="shop.php?brand=Asus" class="brand-box">Asus</a>
        <a href="shop.php?brand=MSI" class="brand-box">MSI</a>
        <a href="shop.php?brand=Lenovo" class="brand-box">Lenovo</a>
        <a href="shop.php?brand=Dell" class="brand-box">Dell</a>
        <a href="shop.php?brand=Acer" class="brand-box">Acer</a>

        <a href="shop.php?brand=LG" class="brand-box">LG</a>
        <a href="shop.php?brand=Surface" class="brand-box">Surface</a>
        <a href="shop.php?brand=Gigabyte" class="brand-box">Gigabyte</a>
        <a href="shop.php?brand=HP" class="brand-box">HP</a>
        <a href="shop.php?brand=Apple" class="brand-box">Apple</a>
    </div>
</section>



    <!-- Section nổi bật -->
    <section class="highlight-section">
        <h2 class="title">KHUYÊN DÙNG CHO BẠN</h2>
        <div class="highlight-grid">
            <div class="highlight-card gaming">
                <h3>Laptop Gaming</h3>
                <p>Cấu hình mạnh, card đồ họa rời, tản nhiệt tốt cho trải nghiệm chơi game mượt mà.</p>
                <a href="sanpham.php" class="btn">Xem laptop gaming</a>
            </div>
            <div class="highlight-card office">
                <h3>Laptop Văn Phòng</h3>
                <p>Thiết kế mỏng nhẹ, pin trâu, tối ưu cho công việc học tập và làm việc mỗi ngày.</p>
                <a href="sanpham.php" class="btn">Xem laptop văn phòng</a>
            </div>
            <div class="highlight-card accessory">
                <h3>Phụ Kiện Công Nghệ</h3>
                <p>Chuột, balo, bàn phím, tai nghe và nhiều phụ kiện giúp tối ưu góc làm việc của bạn.</p>
                <a href="sanpham.php" class="btn">Xem phụ kiện</a>
            </div>
        </div>
    </section>

    <section class="products">

        <h1 class="title">SẢN PHẨM MỚI NHẤT!!</h1>

        <div class="box-container">
            <?php
            $select_products = mysqli_query($conn, "SELECT * FROM `products` ORDER BY id DESC LIMIT 8") or die('query failed');
            if (mysqli_num_rows($select_products) > 0) {
                while ($fetch_products = mysqli_fetch_assoc($select_products)) {
            ?>
            <form action="" method="post" class="box">
                <img class="image" src="images/product/<?php echo $fetch_products['image']; ?>" alt="">
                <div class="name"><?php echo $fetch_products['name']; ?></div>
                <div class="price"><?php echo number_format($fetch_products['price'], 0, ',', '.'); ?> VNĐ</div>
                <div class="actions-row">
                    <input type="number" min="1" name="product_quantity" value="1" class="qty">
                    <input type="submit" value="Thêm Vào Giỏ Hàng" name="add_to_cart" class="btn">
                </div>
                <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
                <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
                <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
            </form>
            <?php
                }
            } else {
                echo '<p class="empty">Chưa có sản phẩm!</p>';
            }
            ?>
        </div>

        <div class="load-more" style="margin-top: 2rem; text-align:center">
            <a href="shop.php" class="option-btn">Xem thêm</a>
        </div>

    </section>

    <section class="about">

        <div class="flex">

            <div class="image">
                <img src="images/img_nền/preview_img.jpg" alt="" ">
            </div>

            <div class=" content">
                <h3>VỀ CHÚNG TÔI</h3>
                <p>Chúng tôi đánh giá cao sự quan tâm của bạn đến bộ sưu tập laptop của chúng tôi. Nếu bạn có bất kỳ
                    câu hỏi hoặc cần hỗ trợ, xin vui lòng liên hệ với chúng tôi. Chúng tôi mong được phục vụ bạn.</p>
                <a href="about.php" class="btn">Xem thêm</a>
            </div>

        </div>

    </section>

    <section class="home-contact">

        <div class="content">
            <h3>BẠN CÓ CÂU HỎI NÀO KHÔNG?</h3>
            <p>Chúng tôi rất trân trọng sự quan tâm của bạn đến bộ sưu tập laptop của chúng tôi. Nếu bạn có bất kỳ câu
                hỏi nào hoặc muốn để lại đánh giá, xin vui lòng liên hệ với chúng tôi. Chúng tôi luôn sẵn sàng hỗ trợ
                bạn!</p>
            <a href="contact.php" class="white-btn">LIÊN HỆ</a>
        </div>

    </section>

    <?php include 'footer.php'; ?>

    <!-- Custom JS File Link -->
    <script src="js/script.js"></script>

    <!-- JavaScript to show alert messages -->
    <script>
    <?php if (isset($_SESSION['cart_message'])): ?>
    alert("<?php echo $_SESSION['cart_message']; ?>");
    <?php unset($_SESSION['cart_message']); // Clear message after displaying 
            ?>
    <?php endif; ?>
    </script>

</body>

</html>