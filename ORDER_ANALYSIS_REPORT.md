# BÁO CÁO PHÂN TÍCH HỆ THỐNG ĐẶT HÀNG - WATCHSHOP

## 📊 TỔNG QUAN HỆ THỐNG

**Watchshop** là một hệ thống bán hàng đồng hồ online với đầy đủ chức năng từ quản lý sản phẩm đến xử lý đơn hàng.

---

## 🗄️ 1. CẤU TRÚC DATABASE

### Các bảng chính:
- **`products`**: Quản lý sản phẩm (id, name, price, stock, sold, image)
- **`cart`**: Giỏ hàng tạm thời (id, user_id, name, price, quantity, image)
- **`orders`**: Đơn hàng đã đặt (id, user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status, order_type)
- **`users`**: Thông tin người dùng (id, name, email, password, user_type)
- **`message`**: Tin nhắn liên hệ

### Mối quan hệ:
- User (1) → (n) Cart
- User (1) → (n) Orders
- Products ←→ Cart (thông qua name)
- Products ←→ Orders (thông qua total_products string)

---

## 🛒 2. QUY TRÌNH ĐẶT HÀNG CHI TIẾT

### A. THÊM SẢN PHẨM VÀO GIỎ HÀNG

**Files liên quan:** `home.php`, `shop.php`, `search_page.php`

**Flow:**
1. **Kiểm tra đăng nhập**: Nếu chưa đăng nhập → redirect đến `login.php`
2. **Lấy thông tin sản phẩm** từ form:
   - `product_name`, `product_price`, `product_image`, `product_quantity`
3. **Kiểm tra tồn kho**:
   ```sql
   SELECT stock FROM products WHERE name = '$product_name'
   ```
4. **Validation**:
   - Nếu số lượng yêu cầu > tồn kho → Thông báo lỗi
   - Nếu sản phẩm đã có trong giỏ → "Sản phẩm đã có trong giỏ hàng!"
5. **Thêm vào cart**:
   ```sql
   INSERT INTO cart(user_id, name, price, quantity, image) 
   VALUES('$user_id', '$product_name', '$product_price', '$product_quantity', '$product_image')
   ```

### B. QUẢN LÝ GIỎ HÀNG

**File:** `cart.php`

**Chức năng:**
1. **Hiển thị giỏ hàng**: Lấy tất cả items của user
2. **Cập nhật số lượng**:
   - Kiểm tra tồn kho trước khi cập nhật
   - Giới hạn số lượng tối đa = stock
3. **Xóa sản phẩm**: DELETE FROM cart WHERE id = '$cart_id'
4. **Xóa toàn bộ giỏ**: DELETE FROM cart WHERE user_id = '$user_id'
5. **Kiểm tra trước checkout**:
   - Validate tất cả items trong giỏ vs tồn kho
   - Nếu OK → redirect đến `checkout.php`

### C. THANH TOÁN & ĐẶT HÀNG

**File:** `checkout.php`

**Flow:**
1. **Hiển thị tóm tắt đơn hàng**:
   ```sql
   SELECT * FROM cart WHERE user_id = '$user_id'
   ```
2. **Form thông tin giao hàng**:
   - Họ tên, số điện thoại, email
   - Địa chỉ giao hàng (số nhà, đường, thành phố, quốc gia)
   - Phương thức thanh toán (COD, ATM, Momo)
3. **Xử lý đặt hàng** khi submit:
   - Tính tổng tiền từ cart
   - Tạo chuỗi sản phẩm: `"Tên sản phẩm (số lượng), ..."`
   - Kiểm tra trùng lặp đơn hàng
   - **Lưu đơn hàng**:
     ```sql
     INSERT INTO orders(user_id, name, number, email, method, address, total_products, total_price, placed_on) 
     VALUES(...)
     ```
   - **Xóa giỏ hàng**:
     ```sql
     DELETE FROM cart WHERE user_id = '$user_id'
     ```

### D. QUẢN LÝ ĐỖN HÀNG (USER)

**File:** `orders.php`

**Chức năng:**
- Hiển thị lịch sử đơn hàng của user
- Lọc theo `order_type = 'online'` (khác với POS)
- Hiển thị trạng thái: "Đang duyệt", "Thành công"

### E. QUẢN LÝ ĐỖN HÀNG (ADMIN)

**File:** `admin_orders.php`

**Chức năng nâng cao:**
1. **Duyệt đơn hàng**:
   - Cập nhật `payment_status`
   - Khi chuyển từ "Đang duyệt" → "Thành công":
     - Parse `total_products` string để lấy tên & số lượng
     - Cập nhật stock: `stock = stock - quantity`
     - Cập nhật sold: `sold = sold + quantity`

2. **Xóa đơn hàng**:
   - Nếu đơn đã "Thành công" → Rollback stock & sold
   - Xóa record khỏi database

3. **Tìm kiếm & phân trang**
4. **Thống kê đơn hàng**

---

## 🔄 3. LUỒNG DỮ LIỆU HOÀN CHỈNH

```
[Sản phẩm] → [Thêm vào giỏ] → [Giỏ hàng] → [Checkout] → [Đơn hàng] → [Admin duyệt] → [Cập nhật kho]
    ↓              ↓               ↓           ↓           ↓             ↓              ↓
products      cart table      cart.php   checkout.php  orders table  admin_orders   products.stock/sold
```

---

## ⚙️ 4. HỆ THỐNG POS (POINT OF SALE)

**File:** `admin_pos.php`

**Đặc điểm:**
- Bán hàng trực tiếp tại cửa hàng
- Không qua cart table
- Khách hàng mặc định: "Khách lẻ"
- `order_type = 'pos'`
- Xử lý realtime bằng JavaScript

---

## 🚨 5. CÁC VẤN ĐỀ VÀ KHUYẾN NGHỊ

### Vấn đề đã phát hiện:
1. **Lỗi "Undefined index: stock/sold"** trong `admin_products.php` dòng 465-466
2. **File `add_to_cart.php` rỗng** - không được sử dụng
3. **Thiếu ràng buộc khóa ngoại** giữa các bảng
4. **SQL Injection potential** ở một số query

### Khuyến nghị cải thiện:
1. **Thêm transaction** cho việc đặt hàng
2. **Optimize database** với indexes
3. **Thêm logging** cho các thao tác quan trọng
4. **Implement proper error handling**
5. **Thêm validation phía client** (JavaScript)

---

## 📈 6. THỐNG KÊ HIỆN TẠI

- **Tổng users**: 5
- **Tổng đơn hàng**: 24
- **Sản phẩm**: Có stock và sold tracking
- **Trạng thái**: Hệ thống hoạt động ổn định

---

## 🔧 7. FILES QUAN TRỌNG

| File | Chức năng |
|------|-----------|
| `config.php` | Kết nối database |
| `home.php` | Trang chủ + Add to cart |
| `shop.php` | Danh sách sản phẩm |
| `cart.php` | Quản lý giỏ hàng |
| `checkout.php` | Thanh toán |
| `orders.php` | Lịch sử đơn hàng user |
| `admin_orders.php` | Quản lý đơn hàng admin |
| `admin_pos.php` | Hệ thống POS |

**Hệ thống đặt hàng của Watchshop được thiết kế khá hoàn chỉnh với đầy đủ các chức năng cần thiết cho một website bán hàng.**