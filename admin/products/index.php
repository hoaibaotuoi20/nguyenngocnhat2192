<?php
$page_title = "Quản lý sản phẩm";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Xóa sản phẩm nếu có yêu cầu
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Kiểm tra sản phẩm có tồn tại không
    $check_query = "SELECT * FROM products WHERE id = $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $product = mysqli_fetch_assoc($check_result);
        
        // Xóa hình ảnh chính của sản phẩm nếu có
        if (!empty($product['image']) && file_exists('../../' . $product['image'])) {
            unlink('../../' . $product['image']);
        }
        
        // Lấy và xóa tất cả hình ảnh phụ
        $images_query = "SELECT * FROM product_images WHERE product_id = $id";
        $images_result = mysqli_query($conn, $images_query);
        while ($image = mysqli_fetch_assoc($images_result)) {
            if (!empty($image['image']) && file_exists('../../' . $image['image'])) {
                unlink('../../' . $image['image']);
            }
        }
        
        // Xóa các hình ảnh phụ trong database
        mysqli_query($conn, "DELETE FROM product_images WHERE product_id = $id");
        
        // Xóa các đánh giá liên quan
        mysqli_query($conn, "DELETE FROM reviews WHERE product_id = $id");
        
        // Xóa sản phẩm khỏi wishlist
        mysqli_query($conn, "DELETE FROM wishlists WHERE product_id = $id");
        
        // Xóa sản phẩm
        $delete_query = "DELETE FROM products WHERE id = $id";
        
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['message'] = "Đã xóa sản phẩm thành công!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Sản phẩm không tồn tại!";
        $_SESSION['message_type'] = "danger";
    }
    
    header('Location: index.php');
    exit();
}

// Lọc theo danh mục nếu có
$category_filter = "";
$category_id = isset($_GET['category']) ? $_GET['category'] : 0;

if ($category_id > 0) {
    $category_filter = "WHERE p.category_id = $category_id";
}

// Truy vấn danh sách sản phẩm
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          $category_filter
          ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $query);

// Lấy danh sách danh mục cho bộ lọc
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Quản lý sản phẩm</h1>
    <a href="add.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Thêm sản phẩm
    </a>
</div>

<!-- Bộ lọc -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Bộ lọc</h6>
    </div>
    <div class="card-body">
        <form action="" method="GET" class="form-inline">
            <div class="form-group mb-2 mr-sm-2">
                <label for="category" class="mr-2">Danh mục:</label>
                <select class="form-control" id="category" name="category">
                    <option value="0">Tất cả danh mục</option>
                    <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo ($category_id == $category['id']) ? 'selected' : ''; ?>>
                        <?php echo $category['name']; ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mb-2">Lọc</button>
            <?php if ($category_id > 0): ?>
            <a href="index.php" class="btn btn-secondary mb-2 ml-2">Xóa bộ lọc</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách sản phẩm</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá (VNĐ)</th>
                        <th>Giá khuyến mãi</th>
                        <th>Số lượng</th>
                        <th>Nổi bật</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <?php if (!empty($row['image'])): ?>
                                <img src="/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" width="50">
                            <?php else: ?>
                                <img src="/assets/images/no-image.jpg" alt="No Image" width="50">
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['category_name']; ?></td>
                        <td><?php echo number_format($row['price'], 0, ',', '.'); ?></td>
                        <td>
                            <?php if (!empty($row['sale_price'])): ?>
                                <?php echo number_format($row['sale_price'], 0, ',', '.'); ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td>
                            <?php if ($row['featured'] == 1): ?>
                                <span class="badge badge-success">Có</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Không</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                            switch($row['status']) {
                                case 'available':
                                    echo '<span class="badge badge-success">Còn hàng</span>';
                                    break;
                                case 'out_of_stock':
                                    echo '<span class="badge badge-warning">Hết hàng</span>';
                                    break;
                                case 'discontinued':
                                    echo '<span class="badge badge-danger">Ngừng kinh doanh</span>';
                                    break;
                            }
                            ?>
                        </td>
                        <td class="table-actions">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="index.php?delete=1&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-delete" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 