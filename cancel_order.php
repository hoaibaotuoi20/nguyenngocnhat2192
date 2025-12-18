<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

// Redirect if not logged in
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if order ID is provided
if (!isset($_POST['order_id']) || !is_numeric($_POST['order_id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = (int)$_POST['order_id'];

// Check if order exists and belongs to user
$order_query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id AND status = 0";
$order_result = mysqli_query($conn, $order_query);

if (mysqli_num_rows($order_result) === 0) {
    $_SESSION['error_message'] = "Không thể hủy đơn hàng hoặc đơn hàng không tồn tại.";
    header("Location: orders.php");
    exit();
}

// Update order status to cancelled (4)
$update_query = "UPDATE orders SET status = 4 WHERE id = $order_id AND user_id = $user_id";

if (mysqli_query($conn, $update_query)) {
    // Get order items
    $items_query = "SELECT product_id, quantity FROM order_details WHERE order_id = $order_id";
    $items_result = mysqli_query($conn, $items_query);
    
    // Return products to inventory
    while ($item = mysqli_fetch_assoc($items_result)) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];
        
        $update_product_query = "UPDATE products SET quantity = quantity + $quantity WHERE id = $product_id";
        mysqli_query($conn, $update_product_query);
    }
    
    $_SESSION['success_message'] = "Đơn hàng #$order_id đã được hủy thành công.";
} else {
    $_SESSION['error_message'] = "Có lỗi xảy ra khi hủy đơn hàng. Vui lòng thử lại sau.";
}

header("Location: orders.php");
exit();
?> 