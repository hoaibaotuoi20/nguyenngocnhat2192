<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

// Check if category ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$category_id = (int)$_GET['id'];
$category = get_category($category_id);

// If category doesn't exist, redirect to home page
if (!$category) {
    header("Location: index.php");
    exit();
}

// Pagination
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$products_per_page = 12;
$offset = ($page - 1) * $products_per_page;

// Get products count
$count_query = "SELECT COUNT(*) as total FROM products WHERE category_id = $category_id";
$count_result = mysqli_query($conn, $count_query);
$total_products = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_products / $products_per_page);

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

// Get products by category
$products_query = "SELECT * FROM products WHERE category_id = $category_id ORDER BY $order_by LIMIT $offset, $products_per_page";
$products_result = mysqli_query($conn, $products_query);
$products = [];

if (mysqli_num_rows($products_result) > 0) {
    while ($product = mysqli_fetch_assoc($products_result)) {
        $products[] = $product;
    }
}

// Make sure $category is an array before accessing its elements
if (!is_array($category)) {
    header("Location: index.php");
    exit();
}
$category_name = $category['name'] ?? 'Danh mục';

$page_title = $category_name;
include 'includes/header.php';
?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($category_name); ?></li>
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
                        <?php
                        $categories_query = "SELECT * FROM categories ORDER BY name";
                        $categories_result = mysqli_query($conn, $categories_query);
                        
                        while ($cat = mysqli_fetch_assoc($categories_result)) {
                            $active = $cat['id'] == $category_id ? 'active bg-light fw-bold' : '';
                            echo '<li class="list-group-item ' . $active . '"><a href="category.php?id=' . $cat['id'] . '" class="text-decoration-none">' . htmlspecialchars($cat['name']) . '</a></li>';
                        }
                        ?>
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
                            <input type="hidden" name="id" value="<?php echo $category_id; ?>">
                            <input type="hidden" name="sort" value="<?php echo $sort; ?>">
                            
                            <div class="mb-3">
                                <label for="min_price" class="form-label">Giá thấp nhất</label>
                                <input type="number" class="form-control" id="min_price" name="min_price" value="<?php echo isset($_GET['min_price']) ? (int)$_GET['min_price'] : ''; ?>" min="0">
                            </div>
                            
                            <div class="mb-3">
                                <label for="max_price" class="form-label">Giá cao nhất</label>
                                <input type="number" class="form-control" id="max_price" name="max_price" value="<?php echo isset($_GET['max_price']) ? (int)$_GET['max_price'] : ''; ?>" min="0">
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
                    <h1><?php echo htmlspecialchars($category_name); ?></h1>
                    <div class="d-flex align-items-center">
                        <label for="sort" class="me-2">Sắp xếp:</label>
                        <form method="GET" action="" class="d-flex">
                            <input type="hidden" name="id" value="<?php echo $category_id; ?>">
                            <?php if (isset($_GET['min_price'])): ?>
                                <input type="hidden" name="min_price" value="<?php echo (int)$_GET['min_price']; ?>">
                            <?php endif; ?>
                            <?php if (isset($_GET['max_price'])): ?>
                                <input type="hidden" name="max_price" value="<?php echo (int)$_GET['max_price']; ?>">
                            <?php endif; ?>
                            
                            <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                                <?php foreach ($sort_options as $value => $label): ?>
                                    <option value="<?php echo $value; ?>" <?php echo $sort === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </div>
                </div>
                
                <?php if (isset($category['description']) && !empty($category['description'])): ?>
                    <p class="lead"><?php echo htmlspecialchars($category['description']); ?></p>
                <?php endif; ?>
            </div>
            
            <?php if (empty($products)): ?>
                <div class="alert alert-info">
                    <p class="mb-0">Không có sản phẩm nào trong danh mục này.</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card product-card">
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    
                                    <?php if (isset($product['sale_price']) && $product['sale_price']): ?>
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
                                    <a class="page-link" href="?id=<?php echo $category_id; ?>&page=<?php echo $page - 1; ?>&sort=<?php echo $sort; ?><?php echo isset($_GET['min_price']) ? '&min_price=' . (int)$_GET['min_price'] : ''; ?><?php echo isset($_GET['max_price']) ? '&max_price=' . (int)$_GET['max_price'] : ''; ?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?id=<?php echo $category_id; ?>&page=<?php echo $i; ?>&sort=<?php echo $sort; ?><?php echo isset($_GET['min_price']) ? '&min_price=' . (int)$_GET['min_price'] : ''; ?><?php echo isset($_GET['max_price']) ? '&max_price=' . (int)$_GET['max_price'] : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?id=<?php echo $category_id; ?>&page=<?php echo $page + 1; ?>&sort=<?php echo $sort; ?><?php echo isset($_GET['min_price']) ? '&min_price=' . (int)$_GET['min_price'] : ''; ?><?php echo isset($_GET['max_price']) ? '&max_price=' . (int)$_GET['max_price'] : ''; ?>" aria-label="Next">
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