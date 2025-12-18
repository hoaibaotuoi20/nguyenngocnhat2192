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
    header("Location: index.php");
    exit();
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get order details
$order_query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = mysqli_query($conn, $order_query);

if (mysqli_num_rows($order_result) === 0) {
    header("Location: index.php");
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

$page_title = "Xác nhận đơn hàng";
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo $_SESSION['success_message']; 
                    unset($_SESSION['success_message']);
                    ?>
                </div>
            <?php endif; ?>
            
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-check-circle me-2"></i> Đặt hàng thành công</h4>
                </div>
                <div class="card-body">
                    <p class="lead">Cảm ơn bạn đã đặt hàng tại Jewelry Shop!</p>
                    <p>Đơn hàng của bạn đã được tiếp nhận và đang được xử lý. Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất.</p>
                    <p>Mã đơn hàng: <strong>#<?php echo $order_id; ?></strong></p>
                    <p>Ngày đặt hàng: <strong><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></strong></p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Thông tin đơn hàng</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Phương thức thanh toán:</strong> 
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
                            <p><strong>Trạng thái đơn hàng:</strong> <?php echo get_order_status_text($order['status']); ?></p>
                            <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VNĐ</p>
                            <?php if (!empty($order['notes'])): ?>
                                <p><strong>Ghi chú:</strong> <?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Thông tin giao hàng</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['shipping_name']); ?></p>
                            <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                            <?php if (!empty($order['shipping_email'])): ?>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['shipping_email']); ?></p>
                            <?php endif; ?>
                            <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Sản phẩm đã đặt</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order_items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="me-3" width="50">
                                                <?php echo $item['name']; ?>
                                            </div>
                                        </td>
                                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td class="text-end"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> VNĐ</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="text-center mb-5">
                <a href="index.php" class="btn btn-primary me-2">Tiếp tục mua sắm</a>
                <a href="orders.php" class="btn btn-outline-primary">Xem đơn hàng của tôi</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 