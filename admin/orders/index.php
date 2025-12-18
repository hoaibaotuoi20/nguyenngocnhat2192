<?php
$page_title = "Quản lý đơn hàng";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Cập nhật trạng thái đơn hàng nếu có yêu cầu
if (isset($_GET['update_status']) && isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    
    // Kiểm tra id hợp lệ
    if (is_numeric($id) && $id > 0 && in_array($status, [0, 1, 2, 3, 4])) {
        $update_query = "UPDATE orders SET status = $status WHERE id = $id";
        
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['message'] = "Cập nhật trạng thái đơn hàng thành công!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Dữ liệu cập nhật không hợp lệ!";
        $_SESSION['message_type'] = "danger";
    }
    
    header('Location: index.php');
    exit();
}

// Lọc theo trạng thái nếu có
$status_filter = "";
$status_value = isset($_GET['status']) ? $_GET['status'] : -1; // -1 là tất cả

if ($status_value >= 0 && $status_value <= 4) {
    $status_filter = "WHERE o.status = $status_value";
}

// Truy vấn danh sách đơn hàng
$query = "SELECT o.*, u.name as user_name 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          $status_filter
          ORDER BY o.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Quản lý đơn hàng</h1>
</div>

<!-- Bộ lọc -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Lọc đơn hàng</h6>
    </div>
    <div class="card-body">
        <form action="" method="GET" class="form-inline">
            <div class="form-group mb-2 mr-sm-2">
                <label for="status" class="mr-2">Trạng thái:</label>
                <select class="form-control" id="status" name="status">
                    <option value="-1" <?php echo ($status_value == -1) ? 'selected' : ''; ?>>Tất cả trạng thái</option>
                    <option value="0" <?php echo ($status_value == 0) ? 'selected' : ''; ?>>Chờ xử lý</option>
                    <option value="1" <?php echo ($status_value == 1) ? 'selected' : ''; ?>>Đã xác nhận</option>
                    <option value="2" <?php echo ($status_value == 2) ? 'selected' : ''; ?>>Đang giao hàng</option>
                    <option value="3" <?php echo ($status_value == 3) ? 'selected' : ''; ?>>Đã giao hàng</option>
                    <option value="4" <?php echo ($status_value == 4) ? 'selected' : ''; ?>>Đã hủy</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mb-2">Lọc</button>
            <?php if ($status_value != -1): ?>
            <a href="index.php" class="btn btn-secondary mb-2 ml-2">Xóa bộ lọc</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách đơn hàng</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>SĐT</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><?php echo $row['shipping_name']; ?></td>
                        <td><?php echo $row['shipping_phone']; ?></td>
                        <td><?php echo number_format($row['total_amount'], 0, ',', '.'); ?> VNĐ</td>
                        <td>
                            <?php 
                            switch($row['payment_method']) {
                                case 'COD':
                                    echo 'Thanh toán khi nhận hàng';
                                    break;
                                case 'bank_transfer':
                                    echo 'Chuyển khoản ngân hàng';
                                    break;
                                case 'credit_card':
                                    echo 'Thẻ tín dụng/ghi nợ';
                                    break;
                                default:
                                    echo $row['payment_method'];
                            }
                            ?>
                        </td>
                        <td>
                            <?php 
                            $status_text = '';
                            $status_class = '';
                            
                            switch($row['status']) {
                                case 0:
                                    $status_text = 'Chờ xử lý';
                                    $status_class = 'badge-secondary';
                                    break;
                                case 1:
                                    $status_text = 'Đã xác nhận';
                                    $status_class = 'badge-primary';
                                    break;
                                case 2:
                                    $status_text = 'Đang giao hàng';
                                    $status_class = 'badge-info';
                                    break;
                                case 3:
                                    $status_text = 'Đã giao hàng';
                                    $status_class = 'badge-success';
                                    break;
                                case 4:
                                    $status_text = 'Đã hủy';
                                    $status_class = 'badge-danger';
                                    break;
                            }
                            ?>
                            <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                        <td class="table-actions">
                            <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            <div class="dropdown d-inline">
                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Trạng thái
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="index.php?update_status=1&id=<?php echo $row['id']; ?>&status=0">Chờ xử lý</a>
                                    <a class="dropdown-item" href="index.php?update_status=1&id=<?php echo $row['id']; ?>&status=1">Xác nhận đơn hàng</a>
                                    <a class="dropdown-item" href="index.php?update_status=1&id=<?php echo $row['id']; ?>&status=2">Đang giao hàng</a>
                                    <a class="dropdown-item" href="index.php?update_status=1&id=<?php echo $row['id']; ?>&status=3">Đã giao hàng</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="index.php?update_status=1&id=<?php echo $row['id']; ?>&status=4" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">Hủy đơn hàng</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if (mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="8" class="text-center">Không có đơn hàng nào.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 