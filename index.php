<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';
$page_title = "Trang chủ";
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div id="carouselBanner" class="carousel slide mb-4" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/images/banner1.jpg" class="d-block w-100" alt="Banner 1">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/images/banner2.jpg" class="d-block w-100" alt="Banner 2">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/images/banner3.jpg" class="d-block w-100" alt="Banner 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="text-center mb-4">Sản phẩm nổi bật</h2>
        </div>
    </div>

    <div class="row">
        <?php
        $featured_query = "SELECT * FROM products WHERE featured = 1 LIMIT 8";
        $featured_result = mysqli_query($conn, $featured_query);
        
        if (mysqli_num_rows($featured_result) > 0) {
            while ($product = mysqli_fetch_assoc($featured_result)) {
                ?>
                <div class="col-md-3 mb-4">
                    <div class="card product-card">
                        <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text price"><?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ</p>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary">Xem chi tiết</a>
                            <button class="btn btn-primary add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                            </button>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col-12'><p class='text-center'>Không có sản phẩm nổi bật.</p></div>";
        }
        ?>
    </div>

    <div class="row mb-4 mt-5">
        <div class="col-md-12">
            <h2 class="text-center mb-4">Danh mục sản phẩm</h2>
        </div>
    </div>

    <div class="row">
        <?php
        $categories_query = "SELECT * FROM categories LIMIT 4";
        $categories_result = mysqli_query($conn, $categories_query);
        
        if (mysqli_num_rows($categories_result) > 0) {
            while ($category = mysqli_fetch_assoc($categories_result)) {
                ?>
                <div class="col-md-3 mb-4">
                    <div class="card category-card">
                        <img src="<?php echo $category['image']; ?>" class="card-img-top" alt="<?php echo $category['name']; ?>">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo $category['name']; ?></h5>
                            <a href="category.php?id=<?php echo $category['id']; ?>" class="btn btn-outline-primary">Xem sản phẩm</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col-12'><p class='text-center'>Không có danh mục nào.</p></div>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 