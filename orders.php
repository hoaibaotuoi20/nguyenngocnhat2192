<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

// Redirect if not logged in
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Pagination
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$orders_per_page = 10;
$offset = ($page - 1) * $orders_per_page;

// Get orders count
$count_query = "SELECT COUNT(*) as total FROM orders WHERE user_id = $user_id";
$count_result = mysqli_query($conn, $count_query);
$total_orders = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_orders / $orders_per_page);

// Get user orders
$orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC LIMIT $offset, $orders_per_page";
$orders_result = mysqli_query($conn, $orders_query);
$orders = [];

if (mysqli_num_rows($orders_result) > 0) {
    while ($order = mysqli_fetch_assoc($orders_result)) {
        $orders[] = $order;
    }
}

$page_title = "Đơn hàng của tôi";
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Tài khoản của tôi</h5>
                </div>
                <div class="card-body">
                    <div class="nav flex-column nav-pills">
                        <a class="nav-link" href="profile.php">Thông tin tài khoản</a>
                        <a class="nav-link active" href="orders.php">Đơn hàng của tôi</a>
                        <a class="nav-link" href="wishlist.php">Sản phẩm yêu thích</a>
                        <a class="nav-link" href="logout.php">Đăng xuất</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Đơn hàng của tôi</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($orders)): ?>
                        <div class="alert alert-info">
                            <p class="mb-0">Bạn chưa có đơn hàng nào. <a href="shop.php">Tiếp tục mua sắm</a></p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Mã đơn hàng</th>
                                        <th>Ngày đặt</th>
                                        <th>Tổng tiền</th>
                                        <th>Phương thức thanh toán</th>
                                        <th>Trạng thái</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>#<?php echo $order['id']; ?></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                            <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VNĐ</td>
                                            <td>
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
                                            </td>
                                            <td>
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
                                            </td>
                                            <td class="text-end">
                                                <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    Chi tiết
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <?php if ($total_pages > 1): ?>
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center mt-4">
                                    <?php if ($page > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                                                <span aria-hidden="true">&laquo;</span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    
                                    <?php if ($page < $total_pages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                                                <span aria-hidden="true">&raquo;</span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 