<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['remove']) && isset($_SESSION['cart'][$_GET['remove']])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    
    header("Location: cart.php");
    exit();
}

if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        if (is_numeric($quantity) && $quantity > 0) {
            $_SESSION['cart'][$product_id] = (int)$quantity;
        }
    }
    
    header("Location: cart.php");
    exit();
}

$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $query = "SELECT * FROM products WHERE id = " . (int)$product_id;
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);
            $product_price = $product['sale_price'] ? $product['sale_price'] : $product['price'];
            $item_total = $product_price * $quantity;
            
            $cart_items[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product_price,
                'image' => $product['image'],
                'quantity' => $quantity,
                'total' => $item_total
            ];
            
            $total += $item_total;
        }
    }
}

$page_title = "Giỏ hàng";
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Giỏ hàng của bạn</h1>
            
            <?php if (empty($cart_items)): ?>
                <div class="alert alert-info">
                    <p class="mb-0">Giỏ hàng của bạn đang trống. <a href="shop.php">Tiếp tục mua sắm</a></p>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items as $item): ?>
                                    <tr class="cart-item">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="me-3" width="70">
                                                <a href="product.php?id=<?php echo $item['id']; ?>"><?php echo $item['name']; ?></a>
                                            </div>
                                        </td>
                                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</td>
                                        <td>
                                            <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="form-control cart-quantity-input" style="width: 70px;" data-product-id="<?php echo $item['id']; ?>">
                                        </td>
                                        <td class="text-end"><?php echo number_format($item['total'], 0, ',', '.'); ?> VNĐ</td>
                                        <td class="text-end">
                                            <a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                                    <td class="text-end cart-total"><strong><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="shop.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i> Tiếp tục mua sắm
                        </a>
                        <div>
                            <button type="submit" name="update_cart" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-sync-alt me-2"></i> Cập nhật giỏ hàng
                            </button>
                            <a href="checkout.php" class="btn btn-primary">
                                Thanh toán <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 