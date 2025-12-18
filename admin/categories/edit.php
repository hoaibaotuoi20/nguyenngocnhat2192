<?php
$page_title = "Chỉnh sửa danh mục";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Kiểm tra id danh mục
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['message'] = "ID danh mục không hợp lệ!";
    $_SESSION['message_type'] = "danger";
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// Lấy thông tin danh mục
$query = "SELECT * FROM categories WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['message'] = "Danh mục không tồn tại!";
    $_SESSION['message_type'] = "danger";
    header('Location: index.php');
    exit();
}

$category = mysqli_fetch_assoc($result);
$current_image = $category['image'];

// Xử lý cập nhật danh mục
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image_path = $current_image;
    
    // Kiểm tra xem tên danh mục đã tồn tại chưa (không phải danh mục hiện tại)
    $check_name = "SELECT * FROM categories WHERE name = '$name' AND id != $id";
    $name_result = mysqli_query($conn, $check_name);
    
    if (mysqli_num_rows($name_result) > 0) {
        $_SESSION['message'] = "Tên danh mục đã tồn tại!";
        $_SESSION['message_type'] = "danger";
    } else {
        // Xử lý tải lên hình ảnh mới nếu có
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
                    
                    // Xóa hình ảnh cũ nếu có
                    if (!empty($current_image) && file_exists('../../' . $current_image)) {
                        unlink('../../' . $current_image);
                    }
                } else {
                    $_SESSION['message'] = "Không thể tải lên hình ảnh!";
                    $_SESSION['message_type'] = "danger";
                }
            } else {
                $_SESSION['message'] = "Định dạng hình ảnh không hỗ trợ! Vui lòng sử dụng: " . implode(', ', $allowed);
                $_SESSION['message_type'] = "danger";
            }
        }
        
        // Xóa hình ảnh nếu người dùng chọn xóa
        if (isset($_POST['remove_image']) && $_POST['remove_image'] == 1) {
            if (!empty($current_image) && file_exists('../../' . $current_image)) {
                unlink('../../' . $current_image);
            }
            $image_path = '';
        }
        
        // Cập nhật thông tin danh mục nếu không có lỗi
        if (!isset($_SESSION['message']) || $_SESSION['message_type'] != "danger") {
            $update_query = "UPDATE categories SET name = '$name', description = '$description', image = '$image_path', updated_at = CURRENT_TIMESTAMP WHERE id = $id";
            
            if (mysqli_query($conn, $update_query)) {
                $_SESSION['message'] = "Cập nhật danh mục thành công!";
                $_SESSION['message_type'] = "success";
                
                // Làm mới thông tin danh mục
                $result = mysqli_query($conn, $query);
                $category = mysqli_fetch_assoc($result);
                $current_image = $category['image'];
            } else {
                $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
                $_SESSION['message_type'] = "danger";
            }
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Chỉnh sửa danh mục</h1>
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
                <input type="text" class="form-control" id="name" name="name" value="<?php echo $category['name']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?php echo $category['description']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Hình ảnh hiện tại</label>
                <div class="mb-3">
                    <?php if (!empty($category['image'])): ?>
                        <img src="/<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>" style="max-width: 200px; max-height: 200px;">
                        <div class="custom-control custom-checkbox mt-2">
                            <input type="checkbox" class="custom-control-input" id="remove_image" name="remove_image" value="1">
                            <label class="custom-control-label" for="remove_image">Xóa hình ảnh</label>
                        </div>
                    <?php else: ?>
                        <p>Không có hình ảnh</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="form-group">
                <label for="image">Tải lên hình ảnh mới</label>
                <input type="file" class="form-control-file" id="image" name="image">
                <small class="form-text text-muted">Chọn hình ảnh có định dạng: jpg, jpeg, png, gif</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Cập nhật danh mục</button>
        </form>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 