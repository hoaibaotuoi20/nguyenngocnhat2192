<?php
// Utility functions for the jewelry e-commerce website

// Function to clean input data
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

// Function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}

// Function to get product details by ID
function get_product($id) {
    global $conn;
    $query = "SELECT * FROM products WHERE id = " . (int)$id;
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return false;
}

// Function to get category details by ID
function get_category($id) {
    global $conn;
    $query = "SELECT * FROM categories WHERE id = " . (int)$id;
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return false;
}

// Function to calculate cart total
function calculate_cart_total() {
    $total = 0;
    
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        global $conn;
        
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $query = "SELECT price FROM products WHERE id = " . (int)$product_id;
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                $product = mysqli_fetch_assoc($result);
                $total += $product['price'] * $quantity;
            }
        }
    }
    
    return $total;
}

// Function to get order status text
function get_order_status_text($status_code) {
    $statuses = [
        0 => 'Đang xử lý',
        1 => 'Đã xác nhận',
        2 => 'Đang giao hàng',
        3 => 'Đã giao hàng',
        4 => 'Đã hủy'
    ];
    
    return isset($statuses[$status_code]) ? $statuses[$status_code] : 'Không xác định';
}
?> 