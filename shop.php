<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

// Pagination
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$products_per_page = 12;
$offset = ($page - 1) * $products_per_page;

// Set filter options
$category_filter = isset($_GET['category']) && is_numeric($_GET['category']) ? (int)$_GET['category'] : 0;
$min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (int)$_GET['max_price'] : 0;

// Build where clause
$where_clause = "WHERE 1=1";
if ($category_filter > 0) {
    $where_clause .= " AND category_id = $category_filter";
}
if ($min_price > 0) {
    $where_clause .= " AND price >= $min_price";
}
if ($max_price > 0) {
    $where_clause .= " AND price <= $max_price";
}

// Set sort options
$sort_options = [
    'name_asc' => 'Tên A-Z',
    'name_desc' => 'Tên Z-A',
    'price_asc' => 'Giá tăng dần',
    'price_desc' => 'Giá giảm dần',
    'newest' => 'Mới nhất'
];

$sort = isset($_GET['sort']) && array_key_exists($_GET['sort'], $sort_options) ? $_GET['sort'] : 'newest';

// Build order by clause
switch ($sort) {
    case 'name_asc':
        $order_by = 'name ASC';
        break;
    case 'name_desc':
        $order_by = 'name DESC';
        break;
    case 'price_asc':
        $order_by = 'price ASC';
        break;
    case 'price_desc':
        $order_by = 'price DESC';
        break;
    case 'newest':
    default:
        $order_by = 'id DESC';
        break;
}

// Get products count
$count_query = "SELECT COUNT(*) as total FROM products $where_clause";
$count_result = mysqli_query($conn, $count_query);
$total_products = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_products / $products_per_page);

// Get products
$products_query = "SELECT * FROM products $where_clause ORDER BY $order_by LIMIT $offset, $products_per_page";
$products_result = mysqli_query($conn, $products_query);
$products = [];

if (mysqli_num_rows($products_result) > 0) {
    while ($product = mysqli_fetch_assoc($products_result)) {
        $products[] = $product;
    }
}

// Get all categories for filter
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
$categories = [];

if (mysqli_num_rows($categories_result) > 0) {
    while ($category = mysqli_fetch_assoc($categories_result)) {
        $categories[] = $category;
    }
}

$page_title = "Cửa hàng";
include 'includes/header.php';
?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Cửa hàng</li>
        </ol>
    </nav>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Danh mục</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item <?php echo $category_filter == 0 ? 'active bg-light fw-bold' : ''; ?>">
                            <a href="shop.php" class="text-decoration-none">Tất cả sản phẩm</a>
                        </li>
                        <?php foreach ($categories as $category): ?>
                            <li class="list-group-item <?php echo $category['id'] == $category_filter ? 'active bg-light fw-bold' : ''; ?>">
                                <a href="shop.php?category=<?php echo $category['id']; ?>" class="text-decoration-none"><?php echo $category['name']; ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Lọc theo giá</h5>
                </div>
                <div class="card-body">
                    <div class="price-filter">
                        <form method="GET" action="">
                            <?php if ($category_filter > 0): ?>
                                <input type="hidden" name="category" value="<?php echo $category_filter; ?>">
                            <?php endif; ?>
                            <input type="hidden" name="sort" value="<?php echo $sort; ?>">
                            
                            <div class="mb-3">
                                <label for="min_price" class="form-label">Giá thấp nhất</label>
                                <input type="number" class="form-control" id="min_price" name="min_price" value="<?php echo $min_price; ?>" min="0">
                            </div>
                            
                            <div class="mb-3">
                                <label for="max_price" class="form-label">Giá cao nhất</label>
                                <input type="number" class="form-control" id="max_price" name="max_price" value="<?php echo $max_price; ?>" min="0">
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Lọc</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h1>Cửa hàng</h1>
                    <div class="d-flex align-items-center">
                        <label for="sort" class="me-2">Sắp xếp:</label>
                        <form method="GET" action="" class="d-flex">
                            <?php if ($category_filter > 0): ?>
                                <input type="hidden" name="category" value="<?php echo $category_filter; ?>">
                            <?php endif; ?>
                            <?php if ($min_price > 0): ?>
                                <input type="hidden" name="min_price" value="<?php echo $min_price; ?>">
                            <?php endif; ?>
                            <?php if ($max_price > 0): ?>
                                <input type="hidden" name="max_price" value="<?php echo $max_price; ?>">
                            <?php endif; ?>
                            
                            <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                                <?php foreach ($sort_options as $value => $label): ?>
                                    <option value="<?php echo $value; ?>" <?php echo $sort === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </div>
                </div>
                
                <p class="lead">Hiển thị <?php echo count($products); ?> sản phẩm trong tổng số <?php echo $total_products; ?> sản phẩm</p>
            </div>
            
            <?php if (empty($products)): ?>
                <div class="alert alert-info">
                    <p class="mb-0">Không có sản phẩm nào phù hợp với tiêu chí tìm kiếm.</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card product-card">
                                <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $product['name']; ?></h5>
                                    
                                    <?php if ($product['sale_price']): ?>
                                        <p class="card-text price text-danger">
                                            <?php echo number_format($product['sale_price'], 0, ',', '.'); ?> VNĐ
                                            <small class="text-decoration-line-through text-muted"><?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ</small>
                                        </p>
                                    <?php else: ?>
                                        <p class="card-text price"><?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ</p>
                                    <?php endif; ?>
                                    
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary">Xem chi tiết</a>
                                    <button class="btn btn-primary add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                        <i class="fas fa-shopping-cart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo $category_filter > 0 ? '&category=' . $category_filter : ''; ?>&sort=<?php echo $sort; ?><?php echo $min_price > 0 ? '&min_price=' . $min_price : ''; ?><?php echo $max_price > 0 ? '&max_price=' . $max_price : ''; ?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo $category_filter > 0 ? '&category=' . $category_filter : ''; ?>&sort=<?php echo $sort; ?><?php echo $min_price > 0 ? '&min_price=' . $min_price : ''; ?><?php echo $max_price > 0 ? '&max_price=' . $max_price : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo $category_filter > 0 ? '&category=' . $category_filter : ''; ?>&sort=<?php echo $sort; ?><?php echo $min_price > 0 ? '&min_price=' . $min_price : ''; ?><?php echo $max_price > 0 ? '&max_price=' . $max_price : ''; ?>" aria-label="Next">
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

<?php include 'includes/footer.php'; ?> 