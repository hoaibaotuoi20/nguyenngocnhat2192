<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$product_id = (int)$_GET['id'];
$product = get_product($product_id);

if (!$product) {
    header("Location: index.php");
    exit();
}

$category = get_category($product['category_id']);

$images_query = "SELECT * FROM product_images WHERE product_id = $product_id";
$images_result = mysqli_query($conn, $images_query);
$images = [];

if (mysqli_num_rows($images_result) > 0) {
    while ($image = mysqli_fetch_assoc($images_result)) {
        $images[] = $image;
    }
}

$related_query = "SELECT * FROM products WHERE category_id = {$product['category_id']} AND id != $product_id LIMIT 4";
$related_result = mysqli_query($conn, $related_query);
$related_products = [];

if (mysqli_num_rows($related_result) > 0) {
    while ($related = mysqli_fetch_assoc($related_result)) {
        $related_products[] = $related;
    }
}

$reviews_query = "SELECT r.*, u.name as user_name FROM reviews r 
                 JOIN users u ON r.user_id = u.id 
                 WHERE r.product_id = $product_id AND r.status = 1 
                 ORDER BY r.created_at DESC";
$reviews_result = mysqli_query($conn, $reviews_query);
$reviews = [];
$rating_sum = 0;
$review_count = 0;

if (mysqli_num_rows($reviews_result) > 0) {
    while ($review = mysqli_fetch_assoc($reviews_result)) {
        $reviews[] = $review;
        $rating_sum += $review['rating'];
        $review_count++;
    }
}

$average_rating = $review_count > 0 ? round($rating_sum / $review_count, 1) : 0;

$page_title = $product['name'];
include 'includes/header.php';
?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="category.php?id=<?php echo $category['id']; ?>"><?php echo $category['name']; ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $product['name']; ?></li>
        </ol>
    </nav>
    
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="product-images">
                <img src="<?php echo $product['image']; ?>" class="product-image-main mb-3" alt="<?php echo $product['name']; ?>">
                
                <div class="row">
                    <div class="col-3">
                        <img src="<?php echo $product['image']; ?>" class="img-thumbnail product-image-thumb active" alt="Thumbnail 1">
                    </div>
                    
                    <?php foreach ($images as $index => $image): ?>
                        <div class="col-3">
                            <img src="<?php echo $image['image']; ?>" class="img-thumbnail product-image-thumb" alt="Thumbnail <?php echo $index + 2; ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <h1><?php echo $product['name']; ?></h1>
            
            <div class="mb-3">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?php if ($i <= $average_rating): ?>
                        <i class="fas fa-star text-warning"></i>
                    <?php elseif ($i - 0.5 <= $average_rating): ?>
                        <i class="fas fa-star-half-alt text-warning"></i>
                    <?php else: ?>
                        <i class="far fa-star text-warning"></i>
                    <?php endif; ?>
                <?php endfor; ?>
                <span class="ms-2"><?php echo $review_count; ?> đánh giá</span>
            </div>
            
            <div class="mb-3">
                <?php if ($product['sale_price']): ?>
                    <h3 class="text-danger">
                        <?php echo number_format($product['sale_price'], 0, ',', '.'); ?> VNĐ
                        <small class="text-decoration-line-through text-muted"><?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ</small>
                    </h3>
                <?php else: ?>
                    <h3 class="text-gold"><?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ</h3>
                <?php endif; ?>
            </div>
            
            <div class="mb-4">
                <p><?php echo $product['description']; ?></p>
            </div>
            
            <div class="mb-4">
                <h5>Thông tin chi tiết:</h5>
                <p><?php echo nl2br($product['details']); ?></p>
            </div>
            
            <div class="mb-4">
                <h5>Số lượng:</h5>
                <div class="input-group quantity-control" style="width: 130px;">
                    <button class="btn btn-outline-secondary quantity-minus" type="button">-</button>
                    <input type="number" class="form-control text-center" id="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>">
                    <button class="btn btn-outline-secondary quantity-plus" type="button">+</button>
                </div>
                <small class="text-muted">Còn <?php echo $product['quantity']; ?> sản phẩm</small>
            </div>
            
            <div class="d-grid gap-2 d-md-block">
                <button class="btn btn-primary btn-lg add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                    <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                </button>
                <button class="btn btn-outline-danger btn-lg add-to-wishlist" data-product-id="<?php echo $product['id']; ?>">
                    <i class="fas fa-heart"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12">
            <ul class="nav nav-tabs" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="true">Đánh giá (<?php echo $review_count; ?>)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab" aria-controls="shipping" aria-selected="false">Thông tin vận chuyển</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="warranty-tab" data-bs-toggle="tab" data-bs-target="#warranty" type="button" role="tab" aria-controls="warranty" aria-selected="false">Bảo hành</button>
                </li>
            </ul>
            
            <div class="tab-content p-4 border border-top-0 rounded-bottom" id="productTabsContent">
                <div class="tab-pane fade show active" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                    <?php if (is_logged_in()): ?>
                        <div class="mb-4">
                            <h5>Viết đánh giá</h5>
                            <form action="ajax/add_review.php" method="POST" id="reviewForm">
                                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Đánh giá</label>
                                    <div class="rating">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating5" value="5" required>
                                            <label class="form-check-label" for="rating5">5 <i class="fas fa-star text-warning"></i></label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating4" value="4">
                                            <label class="form-check-label" for="rating4">4 <i class="fas fa-star text-warning"></i></label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating3" value="3">
                                            <label class="form-check-label" for="rating3">3 <i class="fas fa-star text-warning"></i></label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating2" value="2">
                                            <label class="form-check-label" for="rating2">2 <i class="fas fa-star text-warning"></i></label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating1" value="1">
                                            <label class="form-check-label" for="rating1">1 <i class="fas fa-star text-warning"></i></label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Nhận xét</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <p>Vui lòng <a href="login.php">đăng nhập</a> để viết đánh giá.</p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="reviews-list">
                        <h5>Tất cả đánh giá</h5>
                        
                        <?php if (empty($reviews)): ?>
                            <div class="alert alert-secondary">
                                <p class="mb-0">Chưa có đánh giá nào. Hãy là người đầu tiên đánh giá sản phẩm này!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="review-item card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <h6 class="card-subtitle mb-2"><?php echo $review['user_name']; ?></h6>
                                            <small class="text-muted"><?php echo date('d/m/Y', strtotime($review['created_at'])); ?></small>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= $review['rating']): ?>
                                                    <i class="fas fa-star text-warning"></i>
                                                <?php else: ?>
                                                    <i class="far fa-star text-warning"></i>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </div>
                                        
                                        <p class="card-text"><?php echo nl2br($review['comment']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="tab-pane fade" id="shipping" role="tabpanel" aria-labelledby="shipping-tab">
                    <h5>Thông tin vận chuyển</h5>
                    <p>Chúng tôi vận chuyển hàng đến tất cả các tỉnh thành trong Việt Nam thông qua các đơn vị vận chuyển uy tín như Giao Hàng Nhanh, Viettel Post, GHTK,...</p>
                    <p>Thời gian vận chuyển:</p>
                    <ul>
                        <li>Nội thành TP.HCM: 1-2 ngày</li>
                        <li>Các tỉnh thành khác: 3-5 ngày</li>
                    </ul>
                    <p>Phí vận chuyển:</p>
                    <ul>
                        <li>Nội thành TP.HCM: 20.000 VNĐ</li>
                        <li>Các tỉnh thành khác: 30.000 - 50.000 VNĐ tùy khu vực</li>
                        <li>Miễn phí vận chuyển cho đơn hàng từ 2.000.000 VNĐ</li>
                    </ul>
                </div>
                
                <div class="tab-pane fade" id="warranty" role="tabpanel" aria-labelledby="warranty-tab">
                    <h5>Chính sách bảo hành</h5>
                    <p>Sản phẩm trang sức của chúng tôi được bảo hành theo các điều kiện sau:</p>
                    <ul>
                        <li>Thời gian bảo hành: 12 tháng kể từ ngày mua</li>
                        <li>Phạm vi bảo hành: Sửa chữa miễn phí các lỗi do nhà sản xuất</li>
                        <li>Làm sạch và đánh bóng miễn phí trong 6 tháng đầu tiên</li>
                    </ul>
                    <p>Điều kiện không được bảo hành:</p>
                    <ul>
                        <li>Sản phẩm bị biến dạng, móp méo do tác động từ bên ngoài</li>
                        <li>Sản phẩm bị hư hỏng do sử dụng không đúng cách</li>
                        <li>Sản phẩm đã hết thời gian bảo hành</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="text-center mb-4">Sản phẩm liên quan</h3>
        </div>
        
        <?php foreach ($related_products as $related): ?>
            <div class="col-md-3 mb-4">
                <div class="card product-card">
                    <img src="<?php echo $related['image']; ?>" class="card-img-top" alt="<?php echo $related['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $related['name']; ?></h5>
                        <p class="card-text price"><?php echo number_format($related['price'], 0, ',', '.'); ?> VNĐ</p>
                        <a href="product.php?id=<?php echo $related['id']; ?>" class="btn btn-outline-primary">Xem chi tiết</a>
                        <button class="btn btn-primary add-to-cart" data-product-id="<?php echo $related['id']; ?>">
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 