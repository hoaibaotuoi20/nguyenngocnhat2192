<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Response array
$response = [
    'status' => 'error',
    'message' => 'Có lỗi xảy ra'
];

// Check if user is logged in
if (!is_logged_in()) {
    $response['message'] = 'Bạn cần đăng nhập để thêm đánh giá';
    echo json_encode($response);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if required fields are set
    if (isset($_POST['product_id']) && isset($_POST['rating']) && isset($_POST['comment'])) {
        $product_id = (int)$_POST['product_id'];
        $user_id = $_SESSION['user_id'];
        $rating = (int)$_POST['rating'];
        $comment = clean_input($_POST['comment']);
        
        // Validate product_id and rating
        if ($product_id > 0 && $rating >= 1 && $rating <= 5) {
            // Check if product exists
            $product_query = "SELECT * FROM products WHERE id = $product_id";
            $product_result = mysqli_query($conn, $product_query);
            
            if (mysqli_num_rows($product_result) > 0) {
                // Check if user already reviewed this product
                $check_query = "SELECT * FROM reviews WHERE product_id = $product_id AND user_id = $user_id";
                $check_result = mysqli_query($conn, $check_query);
                
                if (mysqli_num_rows($check_result) > 0) {
                    // Update existing review
                    $update_query = "UPDATE reviews SET rating = $rating, comment = '$comment', created_at = NOW() 
                                     WHERE product_id = $product_id AND user_id = $user_id";
                    
                    if (mysqli_query($conn, $update_query)) {
                        $response['status'] = 'success';
                        $response['message'] = 'Đánh giá của bạn đã được cập nhật';
                    } else {
                        $response['message'] = 'Có lỗi xảy ra khi cập nhật đánh giá';
                    }
                } else {
                    // Insert new review
                    $insert_query = "INSERT INTO reviews (product_id, user_id, rating, comment) 
                                    VALUES ($product_id, $user_id, $rating, '$comment')";
                    
                    if (mysqli_query($conn, $insert_query)) {
                        $response['status'] = 'success';
                        $response['message'] = 'Cảm ơn bạn đã đánh giá sản phẩm';
                    } else {
                        $response['message'] = 'Có lỗi xảy ra khi thêm đánh giá';
                    }
                }
            } else {
                $response['message'] = 'Sản phẩm không tồn tại';
            }
        } else {
            $response['message'] = 'Thông tin đánh giá không hợp lệ';
        }
    } else {
        $response['message'] = 'Thiếu thông tin đánh giá';
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
exit(); 