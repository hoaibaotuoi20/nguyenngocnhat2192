<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Biến chứa thông báo
$message = 'Có lỗi xảy ra';
$success = false;

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if product_id and quantity are set
    if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
        $product_id = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        
        // Validate product_id and quantity
        if ($product_id > 0 && $quantity > 0) {
            // Get product details
            $query = "SELECT * FROM products WHERE id = $product_id AND status = 'available'";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                $product = mysqli_fetch_assoc($result);
                
                // Check if product is in stock
                if ($product['quantity'] >= $quantity) {
                    // Initialize cart if not exists
                    if (!isset($_SESSION['cart'])) {
                        $_SESSION['cart'] = [];
                    }
                    
                    // Add product to cart or update quantity
                    if (isset($_SESSION['cart'][$product_id])) {
                        $_SESSION['cart'][$product_id] += $quantity;
                    } else {
                        $_SESSION['cart'][$product_id] = $quantity;
                    }
                    
                    // Update message
                    $message = 'Sản phẩm đã được thêm vào giỏ hàng';
                    $success = true;
                } else {
                    $message = 'Sản phẩm không đủ số lượng trong kho';
                }
            } else {
                $message = 'Sản phẩm không tồn tại hoặc không có sẵn';
            }
        } else {
            $message = 'Thông tin sản phẩm không hợp lệ';
        }
    } else {
        $message = 'Thiếu thông tin sản phẩm';
    }
}

// Thiết lập header để trình duyệt hiểu đây là JavaScript
header('Content-Type: text/javascript');
?>
alert("<?php echo $message; ?>");
<?php if ($success): ?>
// Cập nhật số lượng sản phẩm trong giỏ hàng nếu thành công
document.querySelector('.cart-count').textContent = "<?php echo array_sum($_SESSION['cart']); ?>";
<?php endif; ?> 