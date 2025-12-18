<?php
$page_title = "Tổng quan";
include '../config/db.php';
include 'includes/header.php';

// Thống kê tổng số người dùng
$users_query = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$users_result = mysqli_query($conn, $users_query);
$users_count = mysqli_fetch_assoc($users_result)['total'];

// Thống kê tổng số sản phẩm
$products_query = "SELECT COUNT(*) as total FROM products";
$products_result = mysqli_query($conn, $products_query);
$products_count = mysqli_fetch_assoc($products_result)['total'];

// Thống kê tổng số đơn hàng
$orders_query = "SELECT COUNT(*) as total FROM orders";
$orders_result = mysqli_query($conn, $orders_query);
$orders_count = mysqli_fetch_assoc($orders_result)['total'];

// Thống kê tổng số danh mục
$categories_query = "SELECT COUNT(*) as total FROM categories";
$categories_result = mysqli_query($conn, $categories_query);
$categories_count = mysqli_fetch_assoc($categories_result)['total'];

// Sản phẩm mới nhất
$recent_products_query = "SELECT p.*, c.name as category_name 
                      FROM products p 
                      LEFT JOIN categories c ON p.category_id = c.id
                      ORDER BY p.created_at DESC LIMIT 5";
$recent_products_result = mysqli_query($conn, $recent_products_query);

// Người dùng mới nhất
$recent_users_query = "SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC LIMIT 5";
$recent_users_result = mysqli_query($conn, $recent_users_query);

// Đơn hàng mới nhất
$recent_orders_query = "SELECT o.*, u.name as user_name 
                        FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id
                        ORDER BY o.created_at DESC LIMIT 5";
$recent_orders_result = mysqli_query($conn, $recent_orders_query);
?>

<!-- Dashboard Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-dashboard primary h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Người dùng</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $users_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users icon text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-dashboard success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Sản phẩm</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $products_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-gem icon text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-dashboard info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Đơn hàng</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $orders_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart icon text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-dashboard warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Danh mục</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $categories_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-list-alt icon text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Sản phẩm mới nhất -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Sản phẩm mới nhất</h6>
                <a href="products/index.php" class="btn btn-sm btn-primary">Xem tất cả</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th>Giá (VNĐ)</th>
                                <th>Ngày tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = mysqli_fetch_assoc($recent_products_result)): ?>
                            <tr>
                                <td><a href="products/edit.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a></td>
                                <td><?php echo $product['category_name']; ?></td>
                                <td><?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($product['created_at'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                            
                            <?php if (mysqli_num_rows($recent_products_result) == 0): ?>
                            <tr>
                                <td colspan="4" class="text-center">Chưa có sản phẩm nào.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Người dùng mới nhất -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Người dùng mới nhất</h6>
                <a href="users/index.php" class="btn btn-sm btn-primary">Xem tất cả</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>Ngày đăng ký</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = mysqli_fetch_assoc($recent_users_result)): ?>
                            <tr>
                                <td><a href="users/edit.php?id=<?php echo $user['id']; ?>"><?php echo $user['name']; ?></a></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                            
                            <?php if (mysqli_num_rows($recent_users_result) == 0): ?>
                            <tr>
                                <td colspan="3" class="text-center">Chưa có người dùng nào.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Đơn hàng mới nhất -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Đơn hàng mới nhất</h6>
                <a href="orders/index.php" class="btn btn-sm btn-primary">Xem tất cả</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách hàng</th>
                                <th>Tổng tiền</th>
                                <th>Thanh toán</th>
                                <th>Trạng thái</th>
                                <th>Ngày đặt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = mysqli_fetch_assoc($recent_orders_result)): 
                                // Định dạng trạng thái
                                $status = '';
                                switch($order['status']) {
                                    case 0: $status = '<span class="badge badge-secondary">Chờ xử lý</span>'; break;
                                    case 1: $status = '<span class="badge badge-primary">Xác nhận</span>'; break;
                                    case 2: $status = '<span class="badge badge-info">Đang giao</span>'; break;
                                    case 3: $status = '<span class="badge badge-success">Đã giao</span>'; break;
                                    case 4: $status = '<span class="badge badge-danger">Đã hủy</span>'; break;
                                }
                            ?>
                            <tr>
                                <td><a href="orders/detail.php?id=<?php echo $order['id']; ?>">#<?php echo $order['id']; ?></a></td>
                                <td><?php echo $order['shipping_name']; ?></td>
                                <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VNĐ</td>
                                <td><?php echo $order['payment_method']; ?></td>
                                <td><?php echo $status; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                            
                            <?php if (mysqli_num_rows($recent_orders_result) == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center">Chưa có đơn hàng nào.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

