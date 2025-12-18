<?php
$page_title = "Thêm danh mục";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Xử lý form khi được gửi đi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Kiểm tra xem tên danh mục đã tồn tại chưa
    $check_name = "SELECT * FROM categories WHERE name = '$name'";
    $result = mysqli_query($conn, $check_name);
    
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['message'] = "Tên danh mục đã tồn tại!";
        $_SESSION['message_type'] = "danger";
    } else {
        // Xử lý tải lên hình ảnh
        $image_path = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = array('jpg', 'jpeg', 'png', 'gif');
            $filename = $_FILES['image']['name'];
            $file_ext = pathinfo($filename, PATHINFO_EXTENSION);
            
            if (in_array(strtolower($file_ext), $allowed)) {
                // Tạo thư mục nếu chưa tồn tại
                $upload_dir = '../../assets/images/categories/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                // Tạo tên file mới để tránh trùng lặp
                $new_filename = 'category_' . time() . '.' . $file_ext;
                $destination = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                    $image_path = 'assets/images/categories/' . $new_filename;
                } else {
                    $_SESSION['message'] = "Không thể tải lên hình ảnh!";
                    $_SESSION['message_type'] = "danger";
                }
            } else {
                $_SESSION['message'] = "Định dạng hình ảnh không hỗ trợ! Vui lòng sử dụng: " . implode(', ', $allowed);
                $_SESSION['message_type'] = "danger";
            }
        }
        
        // Thêm danh mục vào database nếu không có lỗi
        if (!isset($_SESSION['message'])) {
            $query = "INSERT INTO categories (name, description, image) VALUES ('$name', '$description', '$image_path')";
            
            if (mysqli_query($conn, $query)) {
                $_SESSION['message'] = "Thêm danh mục thành công!";
                $_SESSION['message_type'] = "success";
                header('Location: index.php');
                exit();
            } else {
                $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
                $_SESSION['message_type'] = "danger";
            }
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Thêm danh mục mới</h1>
    <a href="index.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thông tin danh mục</h6>
    </div>
    <div class="card-body">
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Tên danh mục <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label for="image">Hình ảnh</label>
                <input type="file" class="form-control-file" id="image" name="image">
                <small class="form-text text-muted">Chọn hình ảnh có định dạng: jpg, jpeg, png, gif</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Thêm danh mục</button>
        </form>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 