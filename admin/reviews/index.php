<?php
$page_title = "Quản lý đánh giá";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Xóa đánh giá nếu có yêu cầu
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Kiểm tra đánh giá có tồn tại không
    $check_query = "SELECT * FROM reviews WHERE id = $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Xóa đánh giá
        $delete_query = "DELETE FROM reviews WHERE id = $id";
        
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['message'] = "Đã xóa đánh giá thành công!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Đánh giá không tồn tại!";
        $_SESSION['message_type'] = "danger";
    }
    
    header('Location: index.php');
    exit();
}

// Thay đổi trạng thái hiển thị
if (isset($_GET['toggle_status']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Lấy trạng thái hiện tại
    $status_query = "SELECT status FROM reviews WHERE id = $id";
    $status_result = mysqli_query($conn, $status_query);
    
    if (mysqli_num_rows($status_result) > 0) {
        $status = mysqli_fetch_assoc($status_result)['status'];
        $new_status = ($status == 1) ? 0 : 1;
        
        $update_query = "UPDATE reviews SET status = $new_status WHERE id = $id";
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['message'] = "Đã cập nhật trạng thái đánh giá!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
    }
    
    header('Location: index.php');
    exit();
}

// Lọc theo sản phẩm hoặc trạng thái nếu có
$filter = "";
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
$status = isset($_GET['status']) ? $_GET['status'] : '';

if ($product_id > 0) {
    $filter = "WHERE r.product_id = $product_id";
} elseif ($status !== '') {
    $filter = "WHERE r.status = " . (($status == 'active') ? 1 : 0);
}

// Truy vấn danh sách đánh giá
$query = "SELECT r.*, p.name as product_name, u.name as user_name 
          FROM reviews r 
          LEFT JOIN products p ON r.product_id = p.id 
          LEFT JOIN users u ON r.user_id = u.id 
          $filter
          ORDER BY r.created_at DESC";
$result = mysqli_query($conn, $query);

// Lấy danh sách sản phẩm cho bộ lọc
$products_query = "SELECT id, name FROM products ORDER BY name";
$products_result = mysqli_query($conn, $products_query);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Quản lý đánh giá sản phẩm</h1>
</div>

<!-- Bộ lọc -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Bộ lọc</h6>
    </div>
    <div class="card-body">
        <form action="" method="GET" class="form-inline">
            <div class="form-group mb-2 mr-sm-2">
                <label for="product_id" class="mr-2">Sản phẩm:</label>
                <select class="form-control" id="product_id" name="product_id">
                    <option value="0">Tất cả sản phẩm</option>
                    <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
                    <option value="<?php echo $product['id']; ?>" <?php echo ($product_id == $product['id']) ? 'selected' : ''; ?>>
                        <?php echo $product['name']; ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group mb-2 mr-sm-2">
                <label for="status" class="mr-2">Trạng thái:</label>
                <select class="form-control" id="status" name="status">
                    <option value="">Tất cả</option>
                    <option value="active" <?php echo ($status == 'active') ? 'selected' : ''; ?>>Hiển thị</option>
                    <option value="hidden" <?php echo ($status == 'hidden') ? 'selected' : ''; ?>>Ẩn</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary mb-2">Lọc</button>
            <?php if ($product_id > 0 || $status !== ''): ?>
            <a href="index.php" class="btn btn-secondary mb-2 ml-2">Xóa bộ lọc</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách đánh giá</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sản phẩm</th>
                        <th>Người dùng</th>
                        <th>Đánh giá</th>
                        <th>Bình luận</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <a href="../products/edit.php?id=<?php echo $row['product_id']; ?>">
                                <?php echo $row['product_name']; ?>
                            </a>
                        </td>
                        <td><?php echo $row['user_name']; ?></td>
                        <td>
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $row['rating']) {
                                    echo '<i class="fas fa-star text-warning"></i>';
                                } else {
                                    echo '<i class="far fa-star text-muted"></i>';
                                }
                            }
                            ?>
                            (<?php echo $row['rating']; ?>/5)
                        </td>
                        <td><?php echo !empty($row['comment']) ? substr($row['comment'], 0, 50) . (strlen($row['comment']) > 50 ? '...' : '') : 'Không có bình luận'; ?></td>
                        <td>
                            <?php if ($row['status'] == 1): ?>
                                <span class="badge badge-success">Hiển thị</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Ẩn</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                        <td class="table-actions">
                            <a href="index.php?toggle_status=1&id=<?php echo $row['id']; ?>" class="btn btn-<?php echo ($row['status'] == 1) ? 'secondary' : 'success'; ?> btn-sm" title="<?php echo ($row['status'] == 1) ? 'Ẩn đánh giá' : 'Hiển thị đánh giá'; ?>">
                                <i class="fas fa-<?php echo ($row['status'] == 1) ? 'eye-slash' : 'eye'; ?>"></i>
                            </a>
                            <a href="index.php?delete=1&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-delete" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa đánh giá này?');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if (mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="8" class="text-center">Không có đánh giá nào.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 