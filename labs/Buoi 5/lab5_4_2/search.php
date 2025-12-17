<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sản phẩm</title>
</head>
<body>
    <h2>Form Tìm Kiếm Sản Phẩm</h2>
    <form method="get" action="search.php">
        <label for="product_name">Tên sản phẩm:</label>
        <input type="text" id="product_name" name="product_name"><br><br>

        <label>Cách tìm:</label>
        <input type="radio" id="approx" name="search_type" value="gan" checked>
        <label for="approx">Gần đúng</label>
        <input type="radio" id="exact" name="search_type" value="chinhxac">
        <label for="exact">Chính xác</label><br><br>

        <label for="category">Loại sản phẩm:</label>
        <select id="category" name="category">
            <option value="tatca">Tất cả</option>
            <option value="loai1">Loại 1</option>
            <option value="loai2">Loại 2</option>
            <option value="loai3">Loại 3</option>
        </select><br><br>

        <input type="submit" value="Tìm kiếm">
    </form>

    <?php
    // Kiểm tra nếu có dữ liệu GET được gửi
    if (isset($_GET['product_name']) && isset($_GET['search_type']) && isset($_GET['category'])) {
        $product_name = htmlspecialchars($_GET['product_name']);
        $search_type = $_GET['search_type'] == 'chinhxac' ? 'Chính xác' : 'Gần đúng';
        $category = $_GET['category'];

        echo "<h3>Kết quả tìm kiếm:</h3>";
        echo "Tên sản phẩm: <strong>$product_name</strong><br>";
        echo "Cách tìm: <strong>$search_type</strong><br>";

        if ($category != 'tatca') {
            echo "Loại sản phẩm: <strong>" . ucfirst($category) . "</strong><br>";
        }
    }
    ?>
</body>
</html>
