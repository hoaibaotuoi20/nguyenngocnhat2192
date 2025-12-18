<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

// Redirect to login if not logged in
if (!is_logged_in()) {
    $_SESSION['redirect_url'] = 'checkout.php';
    header("Location: login.php");
    exit();
}

// Redirect to cart if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Get user information
$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Get cart items
$cart_items = [];
$total = 0;

foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $query = "SELECT * FROM products WHERE id = " . (int)$product_id;
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        $product_price = $product['sale_price'] ? $product['sale_price'] : $product['price'];
        $item_total = $product_price * $quantity;
        
        $cart_items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product_price,
            'image' => $product['image'],
            'quantity' => $quantity,
            'total' => $item_total
        ];
        
        $total += $item_total;
    }
}

// Process checkout form
$errors = [];
$shipping_fee = 30000; // Default shipping fee
$order_total = $total + $shipping_fee;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_name = clean_input($_POST['shipping_name']);
    $shipping_phone = clean_input($_POST['shipping_phone']);
    $shipping_address = clean_input($_POST['shipping_address']);
    $shipping_email = clean_input($_POST['shipping_email']);
    $payment_method = clean_input($_POST['payment_method']);
    $notes = clean_input($_POST['notes']);
    
    // Validate inputs
    if (empty($shipping_name)) {
        $errors[] = "Vui lòng nhập họ tên người nhận";
    }
    
    if (empty($shipping_phone)) {
        $errors[] = "Vui lòng nhập số điện thoại";
    }
    
    if (empty($shipping_address)) {
        $errors[] = "Vui lòng nhập địa chỉ giao hàng";
    }
    
    // If no validation errors, proceed with order
    if (empty($errors)) {
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Insert order
            $insert_order_query = "INSERT INTO orders (user_id, total_amount, payment_method, shipping_name, shipping_phone, shipping_address, shipping_email, notes) 
                                   VALUES ($user_id, $order_total, '$payment_method', '$shipping_name', '$shipping_phone', '$shipping_address', '$shipping_email', '$notes')";
            
            mysqli_query($conn, $insert_order_query);
            $order_id = mysqli_insert_id($conn);
            
            // Insert order details
            foreach ($cart_items as $item) {
                $product_id = $item['id'];
                $price = $item['price'];
                $quantity = $item['quantity'];
                
                $insert_detail_query = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                                        VALUES ($order_id, $product_id, $quantity, $price)";
                mysqli_query($conn, $insert_detail_query);
                
                // Update product quantity
                $update_product_query = "UPDATE products SET quantity = quantity - $quantity WHERE id = $product_id";
                mysqli_query($conn, $update_product_query);
            }
            
            // Commit transaction
            mysqli_commit($conn);
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            // Set success message
            $_SESSION['success_message'] = "Đặt hàng thành công! Mã đơn hàng của bạn là #$order_id";
            
            // Redirect to order confirmation page
            header("Location: order_confirmation.php?id=$order_id");
            exit();
        } catch (Exception $e) {
            // Rollback transaction on error
            mysqli_rollback($conn);
            $errors[] = "Có lỗi xảy ra: " . $e->getMessage();
        }
    }
}

$page_title = "Thanh toán";
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Thanh toán</h1>
        </div>
    </div>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Thông tin giao hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="shipping_name" class="form-label">Họ tên người nhận <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="shipping_name" name="shipping_name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shipping_phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="shipping_phone" name="shipping_phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="shipping_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="shipping_email" name="shipping_email" value="<?php echo htmlspecialchars($user['email']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Ghi chú</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Phương thức thanh toán</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="COD" value="COD" checked>
                            <label class="form-check-label" for="COD">
                                <strong>Thanh toán khi nhận hàng (COD)</strong>
                                <p class="text-muted mb-0">Bạn sẽ thanh toán bằng tiền mặt khi nhận hàng</p>
                            </label>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer">
                            <label class="form-check-label" for="bank_transfer">
                                <strong>Chuyển khoản ngân hàng</strong>
                                <p class="text-muted mb-0">Chuyển khoản đến số tài khoản sau:</p>
                                <p class="text-muted mb-0">Ngân hàng: Vietcombank</p>
                                <p class="text-muted mb-0">Số tài khoản: 1234567890</p>
                                <p class="text-muted mb-0">Chủ tài khoản: JEWELRY SHOP</p>
                                <p class="text-muted mb-0">Nội dung: [Họ tên] thanh toán đơn hàng</p>
                            </label>
                        </div>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="credit_card">
                            <label class="form-check-label" for="credit_card">
                                <strong>Thẻ tín dụng / Thẻ ghi nợ</strong>
                                <p class="text-muted mb-0">Thanh toán an toàn với thẻ của bạn</p>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Đơn hàng của bạn</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group mb-3">
                            <?php foreach ($cart_items as $item): ?>
                                <li class="list-group-item d-flex justify-content-between lh-sm">
                                    <div>
                                        <h6 class="my-0"><?php echo $item['name']; ?></h6>
                                        <small class="text-muted"><?php echo $item['quantity']; ?> x <?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</small>
                                    </div>
                                    <span class="text-muted"><?php echo number_format($item['total'], 0, ',', '.'); ?> VNĐ</span>
                                </li>
                            <?php endforeach; ?>
                            
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Tạm tính</span>
                                <strong><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</strong>
                            </li>
                            
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Phí vận chuyển</span>
                                <strong><?php echo number_format($shipping_fee, 0, ',', '.'); ?> VNĐ</strong>
                            </li>
                            
                            <li class="list-group-item d-flex justify-content-between bg-light">
                                <span class="text-success">Giảm giá</span>
                                <strong class="text-success">0 VNĐ</strong>
                            </li>
                            
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Tổng cộng</span>
                                <strong><?php echo number_format($order_total, 0, ',', '.'); ?> VNĐ</strong>
                            </li>
                        </ul>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Đặt hàng</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?> 