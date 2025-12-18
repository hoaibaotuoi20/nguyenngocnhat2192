<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    $remove_query = "DELETE FROM wishlists WHERE user_id = $user_id AND product_id = $product_id";
    mysqli_query($conn, $remove_query);
    
    header("Location: wishlist.php");
    exit();
}

if (isset($_GET['add']) && is_numeric($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    
    $product_query = "SELECT * FROM products WHERE id = $product_id";
    $product_result = mysqli_query($conn, $product_query);
    
    if (mysqli_num_rows($product_result) > 0) {
        $check_query = "SELECT * FROM wishlists WHERE user_id = $user_id AND product_id = $product_id";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) === 0) {
            $add_query = "INSERT INTO wishlists (user_id, product_id) VALUES ($user_id, $product_id)";
            mysqli_query($conn, $add_query);
        }
    }
    
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'wishlist.php';
    header("Location: $redirect");
    exit();
}

$wishlist_query = "SELECT w.*, p.* 
                  FROM wishlists w 
                  JOIN products p ON w.product_id = p.id 
                  WHERE w.user_id = $user_id 
                  ORDER BY w.created_at DESC";
$wishlist_result = mysqli_query($conn, $wishlist_query);
$wishlist_items = [];

if (mysqli_num_rows($wishlist_result) > 0) {
    while ($item = mysqli_fetch_assoc($wishlist_result)) {
        $wishlist_items[] = $item;
    }
}

$page_title = "Sản phẩm yêu thích";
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
                        <a class="nav-link" href="orders.php">Đơn hàng của tôi</a>
                        <a class="nav-link active" href="wishlist.php">Sản phẩm yêu thích</a>
                        <a class="nav-link" href="logout.php">Đăng xuất</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sản phẩm yêu thích</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($wishlist_items)): ?>
                        <div class="alert alert-info">
                            <p class="mb-0">Bạn chưa có sản phẩm yêu thích nào. <a href="shop.php">Tiếp tục mua sắm</a></p>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($wishlist_items as $item): ?>
                                <div class="col-md-4 mb-4">
                                    <div class="card product-card">
                                        <img src="<?php echo $item['image']; ?>" class="card-img-top" alt="<?php echo $item['name']; ?>">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo $item['name']; ?></h5>
                                            
                                            <?php if ($item['sale_price']): ?>
                                                <p class="card-text price text-danger">
                                                    <?php echo number_format($item['sale_price'], 0, ',', '.'); ?> VNĐ
                                                    <small class="text-decoration-line-through text-muted"><?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</small>
                                                </p>
                                            <?php else: ?>
                                                <p class="card-text price"><?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</p>
                                            <?php endif; ?>
                                            
                                            <div class="d-flex justify-content-between">
                                                <a href="product.php?id=<?php echo $item['id']; ?>" class="btn btn-outline-primary">Xem chi tiết</a>
                                                <a href="wishlist.php?remove=<?php echo $item['id']; ?>" class="btn btn-outline-danger" title="Xóa khỏi yêu thích">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                            
                                            <button class="btn btn-primary w-100 mt-2 add-to-cart" data-product-id="<?php echo $item['id']; ?>">
                                                <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 