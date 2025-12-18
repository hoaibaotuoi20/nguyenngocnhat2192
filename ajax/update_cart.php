<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Biến chứa thông báo
$message = 'Có lỗi xảy ra';
$success = false;
$cart_total = '0 VNĐ';
$cart_count = 0;

// Lấy thông tin từ request (hỗ trợ cả GET và POST)
$product_id = isset($_REQUEST['product_id']) ? (int)$_REQUEST['product_id'] : 0;
$quantity = isset($_REQUEST['quantity']) ? (int)$_REQUEST['quantity'] : 0;

// Kiểm tra thông tin sản phẩm
if ($product_id > 0 && $quantity > 0) {
    // Get product details to check stock
    $query = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        
        // Check if product is in stock
        if ($product['quantity'] >= $quantity) {
            // Initialize cart if not exists
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            // Update cart quantity
            $_SESSION['cart'][$product_id] = $quantity;
            
            // Calculate new cart total
            $total = 0;
            foreach ($_SESSION['cart'] as $pid => $qty) {
                $prod_query = "SELECT price, sale_price FROM products WHERE id = " . (int)$pid;
                $prod_result = mysqli_query($conn, $prod_query);
                
                if (mysqli_num_rows($prod_result) > 0) {
                    $prod = mysqli_fetch_assoc($prod_result);
                    $price = $prod['sale_price'] ? $prod['sale_price'] : $prod['price'];
                    $total += $price * $qty;
                }
            }
            
            // Update message
            $message = 'Giỏ hàng đã được cập nhật';
            $cart_total = number_format($total, 0, ',', '.') . ' VNĐ';
            $cart_count = array_sum($_SESSION['cart']);
            $success = true;
        } else {
            $message = 'Sản phẩm không đủ số lượng trong kho';
        }
    } else {
        $message = 'Sản phẩm không tồn tại';
    }
} else {
    $message = 'Thông tin sản phẩm không hợp lệ';
}

// Thiết lập header để trình duyệt hiểu đây là JavaScript
header('Content-Type: text/javascript');
?>
alert("<?php echo $message; ?>");
<?php if ($success): ?>
// Cập nhật số lượng sản phẩm trong giỏ hàng nếu thành công
if (document.querySelector('.cart-count')) {
    document.querySelector('.cart-count').textContent = "<?php echo $cart_count; ?>";
}
// Cập nhật tổng giá trị giỏ hàng nếu có
if (document.querySelector('.cart-total')) {
    document.querySelector('.cart-total').textContent = "<?php echo $cart_total; ?>";
}
<?php endif; ?> 