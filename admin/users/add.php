<?php
$page_title = "Thêm người dùng";
include_once '../../config/db.php';
include_once '../includes/header.php';

$error = '';
$success = '';
$fullname = '';
$email = '';
$is_admin = '';

// Xử lý thêm người dùng
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    
    // Validate form
    if (empty($fullname) || empty($email) || empty($password)) {
        $error = "Vui lòng điền đầy đủ thông tin!";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ!";
    }
    elseif (strlen($password) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự!";
    }
    elseif ($password !== $confirm_password) {
        $error = "Xác nhận mật khẩu không khớp!";
    }
    else {
        // Kiểm tra email đã tồn tại chưa
        $check_email = "SELECT * FROM users WHERE email = '$email'";
        $email_result = mysqli_query($conn, $check_email);
        
        if (mysqli_num_rows($email_result) > 0) {
            $error = "Email đã được sử dụng!";
        } else {
            // Mã hóa mật khẩu
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Thêm người dùng vào database
            $insert_query = "INSERT INTO users (fullname, email, password, is_admin, created_at) 
                           VALUES ('$fullname', '$email', '$hashed_password', $is_admin, NOW())";
                           
            if (mysqli_query($conn, $insert_query)) {
                $_SESSION['message'] = "Thêm người dùng thành công!";
                $_SESSION['message_type'] = "success";
                header('Location: index.php');
                exit();
            } else {
                $error = "Lỗi: " . mysqli_error($conn);
            }
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Thêm người dùng mới</h1>
    <a href="index.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<?php if (!empty($error)): ?>
<div class="alert alert-danger" role="alert">
    <?php echo $error; ?>
</div>
<?php endif; ?>

<?php if (!empty($success)): ?>
<div class="alert alert-success" role="alert">
    <?php echo $success; ?>
</div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thông tin người dùng</h6>
    </div>
    <div class="card-body">
        <form method="post" action="">
            <div class="form-group">
                <label for="fullname">Họ tên <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo $fullname; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mật khẩu <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password" name="password" required minlength="6">
                <small class="form-text text-muted">Mật khẩu phải có ít nhất 6 ký tự</small>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            
            <div class="form-group">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_admin" name="is_admin" <?php echo ($is_admin == '1') ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="is_admin">
                        Tài khoản quản trị viên
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Thêm người dùng
            </button>
        </form>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 