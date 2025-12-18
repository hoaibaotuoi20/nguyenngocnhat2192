<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

// Redirect if not logged in
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

// Check if order ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get order details
$order_query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = mysqli_query($conn, $order_query);

if (mysqli_num_rows($order_result) === 0) {
    header("Location: orders.php");
    exit();
}

$order = mysqli_fetch_assoc($order_result);

// Get order items
$items_query = "SELECT od.*, p.name, p.image 
               FROM order_details od 
               JOIN products p ON od.product_id = p.id 
               WHERE od.order_id = $order_id";
$items_result = mysqli_query($conn, $items_query);
$order_items = [];

while ($item = mysqli_fetch_assoc($items_result)) {
    $order_items[] = $item;
}

$page_title = "Chi tiết đơn hàng #" . $order_id;
include 'includes/header.php';
?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="orders.php">Đơn hàng của tôi</a></li>
            <li class="breadcrumb-item active" aria-current="page">Chi tiết đơn hàng #<?php echo $order_id; ?></li>
        </ol>
    </nav>
    
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Chi tiết đơn hàng #<?php echo $order_id; ?></h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Thông tin đơn hàng</h6>
                            <p><strong>Mã đơn hàng:</strong> #<?php echo $order_id; ?></p>
                            <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
                            <p>
                                <strong>Trạng thái:</strong> 
                                <?php
                                $status_class = '';
                                switch ($order['status']) {
                                    case 0:
                                        $status_class = 'bg-secondary';
                                        break;
                                    case 1:
                                        $status_class = 'bg-primary';
                                        break;
                                    case 2:
                                        $status_class = 'bg-info';
                                        break;
                                    case 3:
                                        $status_class = 'bg-success';
                                        break;
                                    case 4:
                                        $status_class = 'bg-danger';
                                        break;
                                }
                                ?>
                                <span class="badge <?php echo $status_class; ?>"><?php echo get_order_status_text($order['status']); ?></span>
                            </p>
                            <p>
                                <strong>Phương thức thanh toán:</strong> 
                                <?php 
                                switch ($order['payment_method']) {
                                    case 'COD':
                                        echo 'Thanh toán khi nhận hàng (COD)';
                                        break;
                                    case 'bank_transfer':
                                        echo 'Chuyển khoản ngân hàng';
                                        break;
                                    case 'credit_card':
                                        echo 'Thẻ tín dụng / Thẻ ghi nợ';
                                        break;
                                    default:
                                        echo $order['payment_method'];
                                }
                                ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Thông tin giao hàng</h6>
                            <p><strong>Người nhận:</strong> <?php echo htmlspecialchars($order['shipping_name']); ?></p>
                            <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                            <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['shipping_email']); ?></p>
                            <?php if (!empty($order['notes'])): ?>
                                <p><strong>Ghi chú:</strong> <?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <h6>Sản phẩm đã mua</h6>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $subtotal = 0;
                                foreach ($order_items as $item): 
                                    $item_total = $item['price'] * $item['quantity'];
                                    $subtotal += $item_total;
                                ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="me-3" width="50">
                                                <a href="product.php?id=<?php echo $item['product_id']; ?>"><?php echo $item['name']; ?></a>
                                            </div>
                                        </td>
                                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td class="text-end"><?php echo number_format($item_total, 0, ',', '.'); ?> VNĐ</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tạm tính:</strong></td>
                                    <td class="text-end"><?php echo number_format($subtotal, 0, ',', '.'); ?> VNĐ</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Phí vận chuyển:</strong></td>
                                    <td class="text-end"><?php echo number_format($order['total_amount'] - $subtotal, 0, ',', '.'); ?> VNĐ</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                                    <td class="text-end"><strong><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VNĐ</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <?php if ($order['status'] == 0): // Only allow cancellation if order is still processing ?>
                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
                                Hủy đơn hàng
                            </button>
                        </div>
                        
                        <!-- Cancel Order Modal -->
                        <div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="cancelOrderModalLabel">Xác nhận hủy đơn hàng</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Bạn có chắc chắn muốn hủy đơn hàng #<?php echo $order_id; ?>?</p>
                                        <p class="text-danger">Lưu ý: Hành động này không thể hoàn tác.</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                        <form method="POST" action="cancel_order.php">
                                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                                            <button type="submit" class="btn btn-danger">Xác nhận hủy</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="text-center mb-4">
                <a href="orders.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i> Quay lại đơn hàng của tôi
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 