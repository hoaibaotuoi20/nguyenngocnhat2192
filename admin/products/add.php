<?php
$page_title = "Thêm sản phẩm";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Lấy danh sách danh mục
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);

// Xử lý form khi được gửi đi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $sale_price = !empty($_POST['sale_price']) ? mysqli_real_escape_string($conn, $_POST['sale_price']) : "NULL";
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Xử lý tải lên hình ảnh chính
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        $filename = $_FILES['image']['name'];
        $file_ext = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($file_ext), $allowed)) {
            // Tạo thư mục nếu chưa tồn tại
            $upload_dir = '../../assets/images/products/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Tạo tên file mới để tránh trùng lặp
            $new_filename = 'product_' . time() . '.' . $file_ext;
            $destination = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image_path = 'assets/images/products/' . $new_filename;
            } else {
                $_SESSION['message'] = "Không thể tải lên hình ảnh!";
                $_SESSION['message_type'] = "danger";
            }
        } else {
            $_SESSION['message'] = "Định dạng hình ảnh không hỗ trợ! Vui lòng sử dụng: " . implode(', ', $allowed);
            $_SESSION['message_type'] = "danger";
        }
    }
    
    // Thêm sản phẩm vào database nếu không có lỗi
    if (!isset($_SESSION['message']) || $_SESSION['message_type'] != "danger") {
        $sale_price_value = $sale_price === "NULL" ? "NULL" : "'$sale_price'";
        
        $query = "INSERT INTO products (category_id, name, description, details, price, sale_price, quantity, image, featured, status) 
                 VALUES ('$category_id', '$name', '$description', '$details', '$price', $sale_price_value, '$quantity', '$image_path', '$featured', '$status')";
        
        if (mysqli_query($conn, $query)) {
            $product_id = mysqli_insert_id($conn);
            
            // Xử lý tải lên nhiều hình ảnh phụ
            if (isset($_FILES['additional_images']) && !empty($_FILES['additional_images']['name'][0])) {
                $file_count = count($_FILES['additional_images']['name']);
                
                for ($i = 0; $i < $file_count; $i++) {
                    if ($_FILES['additional_images']['error'][$i] == 0) {
                        $filename = $_FILES['additional_images']['name'][$i];
                        $file_ext = pathinfo($filename, PATHINFO_EXTENSION);
                        
                        if (in_array(strtolower($file_ext), $allowed)) {
                            $new_filename = 'product_' . $product_id . '_' . ($i + 1) . '_' . time() . '.' . $file_ext;
                            $destination = $upload_dir . $new_filename;
                            
                            if (move_uploaded_file($_FILES['additional_images']['tmp_name'][$i], $destination)) {
                                $add_image_path = 'assets/images/products/' . $new_filename;
                                $is_main = 0; // Không phải hình ảnh chính
                                
                                $image_query = "INSERT INTO product_images (product_id, image, is_main) VALUES ('$product_id', '$add_image_path', '$is_main')";
                                mysqli_query($conn, $image_query);
                            }
                        }
                    }
                }
            }
            
            $_SESSION['message'] = "Thêm sản phẩm thành công!";
            $_SESSION['message_type'] = "success";
            header('Location: index.php');
            exit();
        } else {
            $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Thêm sản phẩm mới</h1>
    <a href="index.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thông tin sản phẩm</h6>
    </div>
    <div class="card-body">
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="name">Tên sản phẩm <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id">Danh mục <span class="text-danger">*</span></label>
                        <select class="form-control" id="category_id" name="category_id" required>
                            <option value="">-- Chọn danh mục --</option>
                            <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                            <option value="<?php echo $category['id']; ?>">
                                <?php echo $category['name']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Mô tả ngắn</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="details">Chi tiết sản phẩm</label>
                        <textarea class="form-control" id="details" name="details" rows="5"></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="price">Giá (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="price" name="price" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="sale_price">Giá khuyến mãi (VNĐ)</label>
                        <input type="number" class="form-control" id="sale_price" name="sale_price" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="quantity">Số lượng <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Trạng thái <span class="text-danger">*</span></label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="available">Còn hàng</option>
                            <option value="out_of_stock">Hết hàng</option>
                            <option value="discontinued">Ngừng kinh doanh</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="featured" name="featured" value="1">
                            <label class="custom-control-label" for="featured">Sản phẩm nổi bật</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Hình ảnh chính</label>
                        <input type="file" class="form-control-file" id="image" name="image">
                        <small class="form-text text-muted">Nên chọn hình ảnh có tỷ lệ 1:1</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="additional_images">Hình ảnh phụ (có thể chọn nhiều)</label>
                        <input type="file" class="form-control-file" id="additional_images" name="additional_images[]" multiple>
                        <small class="form-text text-muted">Chọn tối đa 5 hình ảnh</small>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
        </form>
    </div>
</div>

<script>
// Thêm Rich Text Editor cho phần mô tả chi tiết
$(document).ready(function() {
    if (typeof CKEDITOR !== 'undefined') {
        CKEDITOR.replace('details');
    }
});
</script>

<?php include_once '../includes/footer.php'; ?> 