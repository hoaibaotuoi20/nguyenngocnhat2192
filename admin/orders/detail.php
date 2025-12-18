<?php
$page_title = "Chi tiết đơn hàng";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Kiểm tra id đơn hàng
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['message'] = "ID đơn hàng không hợp lệ!";
    $_SESSION['message_type'] = "danger";
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// Lấy thông tin đơn hàng
$query = "SELECT o.*, u.name as user_name, u.email as user_email, u.phone as user_phone 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          WHERE o.id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['message'] = "Đơn hàng không tồn tại!";
    $_SESSION['message_type'] = "danger";
    header('Location: index.php');
    exit();
}

$order = mysqli_fetch_assoc($result);

// Lấy chi tiết đơn hàng
$details_query = "SELECT od.*, p.name as product_name, p.image as product_image
                 FROM order_details od
                 LEFT JOIN products p ON od.product_id = p.id
                 WHERE od.order_id = $id";
$details_result = mysqli_query($conn, $details_query);

// Cập nhật trạng thái đơn hàng nếu có yêu cầu
if (isset($_POST['update_status'])) {
    $status = $_POST['status'];
    
    if (in_array($status, [0, 1, 2, 3, 4])) {
        $update_query = "UPDATE orders SET status = $status WHERE id = $id";
        
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['message'] = "Cập nhật trạng thái đơn hàng thành công!";
            $_SESSION['message_type'] = "success";
            
            // Làm mới thông tin đơn hàng
            $result = mysqli_query($conn, $query);
            $order = mysqli_fetch_assoc($result);
        } else {
            $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Trạng thái không hợp lệ!";
        $_SESSION['message_type'] = "danger";
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Chi tiết đơn hàng #<?php echo $order['id']; ?></h1>
    <a href="index.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<div class="row">
    <!-- Thông tin đơn hàng -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin đơn hàng</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Mã đơn hàng:</th>
                        <td>#<?php echo $order['id']; ?></td>
                    </tr>
                    <tr>
                        <th>Ngày đặt hàng:</th>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <tr>
                        <th>Tổng tiền:</th>
                        <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VNĐ</td>
                    </tr>
                    <tr>
                        <th>Phương thức thanh toán:</th>
                        <td>
                            <?php 
                            switch($order['payment_method']) {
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
                                    echo $order['payment_method'];
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Trạng thái:</th>
                        <td>
                            <?php 
                            $status_text = '';
                            $status_class = '';
                            
                            switch($order['status']) {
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
                    </tr>
                    <tr>
                        <th>Ghi chú:</th>
                        <td><?php echo !empty($order['notes']) ? $order['notes'] : 'Không có ghi chú'; ?></td>
                    </tr>
                </table>
                
                <!-- Form cập nhật trạng thái -->
                <form action="" method="POST" class="mt-3">
                    <div class="form-group">
                        <label for="status">Cập nhật trạng thái:</label>
                        <select class="form-control" id="status" name="status">
                            <option value="0" <?php echo ($order['status'] == 0) ? 'selected' : ''; ?>>Chờ xử lý</option>
                            <option value="1" <?php echo ($order['status'] == 1) ? 'selected' : ''; ?>>Đã xác nhận</option>
                            <option value="2" <?php echo ($order['status'] == 2) ? 'selected' : ''; ?>>Đang giao hàng</option>
                            <option value="3" <?php echo ($order['status'] == 3) ? 'selected' : ''; ?>>Đã giao hàng</option>
                            <option value="4" <?php echo ($order['status'] == 4) ? 'selected' : ''; ?>>Đã hủy</option>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary">Cập nhật trạng thái</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Thông tin khách hàng -->
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin khách hàng</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Họ tên:</th>
                        <td><?php echo $order['shipping_name']; ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?php echo $order['shipping_email']; ?></td>
                    </tr>
                    <tr>
                        <th>Số điện thoại:</th>
                        <td><?php echo $order['shipping_phone']; ?></td>
                    </tr>
                    <tr>
                        <th>Địa chỉ giao hàng:</th>
                        <td><?php echo $order['shipping_address']; ?></td>
                    </tr>
                    <?php if (!empty($order['user_id'])): ?>
                    <tr>
                        <th>Tài khoản:</th>
                        <td>
                            <a href="../users/edit.php?id=<?php echo $order['user_id']; ?>">
                                <?php echo $order['user_name']; ?> (ID: <?php echo $order['user_id']; ?>)
                            </a>
                        </td>
                    </tr>
                    <?php else: ?>
                    <tr>
                        <th>Tài khoản:</th>
                        <td>Khách không đăng nhập</td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chi tiết sản phẩm -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Chi tiết sản phẩm</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Hình ảnh</th>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    while ($detail = mysqli_fetch_assoc($details_result)): 
                        $item_total = $detail['price'] * $detail['quantity'];
                        $total += $item_total;
                    ?>
                    <tr>
                        <td width="80">
                            <?php if (!empty($detail['product_image'])): ?>
                                <img src="/<?php echo $detail['product_image']; ?>" alt="<?php echo $detail['product_name']; ?>" style="width: 60px;">
                            <?php else: ?>
                                <img src="/assets/images/no-image.jpg" alt="No Image" style="width: 60px;">
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="../products/edit.php?id=<?php echo $detail['product_id']; ?>">
                                <?php echo $detail['product_name']; ?>
                            </a>
                        </td>
                        <td><?php echo number_format($detail['price'], 0, ',', '.'); ?> VNĐ</td>
                        <td><?php echo $detail['quantity']; ?></td>
                        <td><?php echo number_format($item_total, 0, ',', '.'); ?> VNĐ</td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if (mysqli_num_rows($details_result) == 0): ?>
                    <tr>
                        <td colspan="5" class="text-center">Không có sản phẩm nào.</td>
                    </tr>
                    <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-right font-weight-bold">Tổng cộng:</td>
                        <td class="font-weight-bold"><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- In đơn hàng -->
<div class="text-center mb-4">
    <button class="btn btn-success" onclick="window.print()">
        <i class="fas fa-print mr-2"></i> In đơn hàng
    </button>
</div>

<?php include_once '../includes/footer.php'; ?> 