<?php
session_start();


// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    $_SESSION['message'] = 'Bạn không có quyền truy cập trang quản trị.';
    $_SESSION['message_type'] = 'danger';
    header('Location: ../login.php');
    exit();
}

// Lấy thông tin admin đang đăng nhập
$admin_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = $admin_id AND role = 'admin'";
$result = mysqli_query($conn, $query);
$admin = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Quản trị Jewelry Shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin-style.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            overflow-x: hidden;
        }
        
        #wrapper {
            width: 100%;
            overflow-x: hidden;
        }
        
        #page-content-wrapper {
            width: 100%;
            min-width: 0;
            flex: 1;
        }
        
        .container-fluid {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
        }
        
        .card {
            border-radius: 0.5rem;
            overflow: hidden;
            width: 100%;
        }
        
        #sidebar-wrapper {
            background: linear-gradient(180deg, #3a3f51 0%, #1f2937 100%);
            min-width: 250px;
            max-width: 250px;
        }
        
        .sidebar-heading {
            padding: 1.2rem 1rem !important;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .list-group-item {
            padding: 0.8rem 1.5rem;
            transition: all 0.3s;
            border: none !important;
        }
        
        .list-group-item:hover {
            background-color: rgba(255,255,255,0.1) !important;
            padding-left: 1.8rem;
        }
        
        .list-group-item.active {
            background-color: #4361ee !important;
            box-shadow: 0 0 10px rgba(67, 97, 238, 0.5);
        }
        
        .navbar {
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        
        .btn-primary {
            background: #4361ee;
            border-color: #4361ee;
        }
        
        .btn-primary:hover {
            background: #3a56d4;
            border-color: #3a56d4;
        }
        
        h2.text-gray-800 {
            font-weight: 600;
            color: #2d3748 !important;
        }
        
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .table th {
            font-weight: 500;
            color: #4a5568;
            background-color: #f9fafb;
        }
        
        #menu-toggle {
            background-color: transparent;
            border: none;
            color: #4361ee;
            box-shadow: none;
        }
        
        #menu-toggle:hover, #menu-toggle:focus {
            color: #3a56d4;
            box-shadow: none;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 0.5rem;
        }
        
        /* Fix for mobile responsiveness */
        @media (max-width: 768px) {
            #sidebar-wrapper {
                margin-left: -250px;
            }
            
            #sidebar-wrapper.active {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="border-right" id="sidebar-wrapper">
            <div class="sidebar-heading text-center text-white">
                <i class="fas fa-gem fa-2x mb-2"></i>
                <h5 class="font-weight-bold mb-0">JEWELRY SHOP</h5>
                <p class="small mb-0 text-light opacity-75">Quản trị hệ thống</p>
            </div>
            <div class="list-group list-group-flush">
                <a href="bantrangsuc/admin/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt mr-2"></i> Tổng quan
                </a>
                <a href="bantrangsuc/admin/categories/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo strpos($_SERVER['PHP_SELF'], '/categories/') ? 'active' : ''; ?>">
                    <i class="fas fa-list-alt mr-2"></i> Quản lý danh mục
                </a>
                <a href="bantrangsuc/admin/products/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo strpos($_SERVER['PHP_SELF'], '/products/') ? 'active' : ''; ?>">
                    <i class="fas fa-gem mr-2"></i> Quản lý sản phẩm
                </a>
                <a href="bantrangsuc/admin/orders/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo strpos($_SERVER['PHP_SELF'], '/orders/') ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart mr-2"></i> Quản lý đơn hàng
                </a>
                <a href="bantrangsuc/admin/users/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo strpos($_SERVER['PHP_SELF'], '/users/') ? 'active' : ''; ?>">
                    <i class="fas fa-users mr-2"></i> Quản lý người dùng
                </a>
                <a href="bantrangsuc/admin/reviews/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo strpos($_SERVER['PHP_SELF'], '/reviews/') ? 'active' : ''; ?>">
                    <i class="fas fa-star mr-2"></i> Quản lý đánh giá
                </a>
                <a href="bantrangsuc/admin/contacts/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo strpos($_SERVER['PHP_SELF'], '/contacts/') ? 'active' : ''; ?>">
                    <i class="fas fa-envelope mr-2"></i> Liên hệ từ khách hàng
                </a>
                <a href="../index.php" class="list-group-item list-group-item-action bg-transparent text-white">
                    <i class="fas fa-home mr-2"></i> Về trang chủ
                </a>
                <a href="../logout.php" class="list-group-item list-group-item-action bg-transparent text-white">
                    <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                </a>
            </div>
        </div>
        
        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                <button class="btn" id="menu-toggle"><i class="fas fa-bars"></i></button>
                
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto mt-2 mt-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="avatar-circle bg-primary text-white mr-2" style="width: 32px; height: 32px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 14px;">
                                    <?php echo substr($admin['name'], 0, 1); ?>
                                </span>
                                <span><?php echo $admin['name']; ?></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="../../profile.php"><i class="fas fa-id-card mr-2 text-primary"></i>Hồ sơ cá nhân</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="../../logout.php"><i class="fas fa-sign-out-alt mr-2 text-danger"></i>Đăng xuất</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <div class="container-fluid p-4">
                <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'info'; ?> alert-dismissible fade show shadow-sm" role="alert">
                    <?php echo $_SESSION['message']; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <?php 
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
                endif; ?>
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <h2 class="mb-3 text-gray-800"><?php echo isset($page_title) ? $page_title : 'Quản trị hệ thống'; ?></h2>
                        <hr>
                    </div>
                </div> 