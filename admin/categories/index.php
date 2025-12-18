<?php
$page_title = "Quản lý danh mục";
include_once '../../config/db.php';
include_once '../includes/header.php';


// Xóa danh mục nếu có yêu cầu
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Kiểm tra danh mục có tồn tại không
    $check_query = "SELECT * FROM categories WHERE id = $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Kiểm tra xem danh mục có sản phẩm không
        $check_products = "SELECT COUNT(*) as count FROM products WHERE category_id = $id";
        $products_result = mysqli_query($conn, $check_products);
        $products_count = mysqli_fetch_assoc($products_result)['count'];
        
        if ($products_count > 0) {
            $_SESSION['message'] = "Không thể xóa danh mục này vì đã có $products_count sản phẩm liên quan!";
            $_SESSION['message_type'] = "danger";
        } else {
            // Xóa danh mục
            $delete_query = "DELETE FROM categories WHERE id = $id";
            
            if (mysqli_query($conn, $delete_query)) {
                $_SESSION['message'] = "Đã xóa danh mục thành công!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
                $_SESSION['message_type'] = "danger";
            }
        }
    } else {
        $_SESSION['message'] = "Danh mục không tồn tại!";
        $_SESSION['message_type'] = "danger";
    }
    
}

// Truy vấn danh sách danh mục
$query = "SELECT c.*, COUNT(p.id) as product_count 
          FROM categories c 
          LEFT JOIN products p ON c.id = p.category_id 
          GROUP BY c.id 
          ORDER BY c.name";
$result = mysqli_query($conn, $query);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Quản lý danh mục</h1>
    <a href="add.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Thêm danh mục
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách danh mục</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên danh mục</th>
                        <th>Mô tả</th>
                        <th>Số sản phẩm</th>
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
                        <td><?php echo $row['description']; ?></td>
                        <td><?php echo $row['product_count']; ?></td>
                        <td class="table-actions">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if ($row['product_count'] == 0): ?>
                            <a href="index.php?delete=1&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-delete" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>