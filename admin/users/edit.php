<?php
$page_title = "Chỉnh sửa người dùng";
include_once '../../config/db.php';
include_once '../includes/header.php';

$error = '';
$success = '';

// Kiểm tra ID người dùng
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "ID người dùng không hợp lệ!";
    $_SESSION['message_type'] = "danger";
    header('Location: index.php');
    exit();
}

$user_id = $_GET['id'];

// Lấy thông tin người dùng
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['message'] = "Người dùng không tồn tại!";
    $_SESSION['message_type'] = "danger";
    header('Location: index.php');
    exit();
}

$user = mysqli_fetch_assoc($result);

// Xử lý cập nhật thông tin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    
    // Validate form
    if (empty($fullname) || empty($email)) {
        $error = "Vui lòng điền đầy đủ họ tên và email!";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ!";
    } 
    else {
        // Kiểm tra email đã tồn tại chưa (trừ email hiện tại)
        $check_email = "SELECT * FROM users WHERE email = '$email' AND id != $user_id";
        $email_result = mysqli_query($conn, $check_email);
        
        if (mysqli_num_rows($email_result) > 0) {
            $error = "Email đã được sử dụng!";
        } else {
            // Cập nhật thông tin người dùng
            $update_query = "UPDATE users SET 
                           fullname = '$fullname', 
                           email = '$email'";
            
            // Nếu nhập mật khẩu mới thì cập nhật
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    $error = "Mật khẩu phải có ít nhất 6 ký tự!";
                } else {
                    // Mã hóa mật khẩu
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $update_query .= ", password = '$hashed_password'";
                }
            }
            
            // Thêm cập nhật quyền quản trị
            $update_query .= ", is_admin = $is_admin WHERE id = $user_id";
            
            if (empty($error)) {
                if (mysqli_query($conn, $update_query)) {
                    $success = "Cập nhật thông tin người dùng thành công!";
                    
                    // Cập nhật lại thông tin người dùng
                    $result = mysqli_query($conn, $query);
                    $user = mysqli_fetch_assoc($result);
                } else {
                    $error = "Lỗi: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Chỉnh sửa người dùng</h1>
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

<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin người dùng</h6>
            </div>
            <div class="card-body">
                <form method="post" action="">
                    <div class="form-group">
                        <label for="fullname">Họ tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo $user['fullname']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Mật khẩu mới</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="form-text text-muted">Để trống nếu không muốn thay đổi mật khẩu</small>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_admin" name="is_admin" <?php echo ($user['is_admin'] == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_admin">
                                Tài khoản quản trị viên
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu thay đổi
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin khác</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <?php if (!empty($user['avatar'])): ?>
                    <img src="<?php echo '../../' . $user['avatar']; ?>" alt="Avatar" class="img-thumbnail mb-2" style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                    <img src="../../assets/img/avatar-default.jpg" alt="Avatar" class="img-thumbnail mb-2" style="width: 150px; height: 150px; object-fit: cover;">
                    <?php endif; ?>
                    <h5 class="font-weight-bold"><?php echo $user['fullname']; ?></h5>
                    <p class="text-muted"><?php echo $user['email']; ?></p>
                </div>
                
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        ID
                        <span class="badge badge-primary badge-pill"><?php echo $user['id']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Quyền hạn
                        <?php if ($user['is_admin'] == 1): ?>
                        <span class="badge badge-danger">Quản trị viên</span>
                        <?php else: ?>
                        <span class="badge badge-info">Học viên</span>
                        <?php endif; ?>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Ngày tạo
                        <span><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Đăng nhập gần nhất
                        <span><?php echo ($user['last_login']) ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Chưa đăng nhập'; ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 