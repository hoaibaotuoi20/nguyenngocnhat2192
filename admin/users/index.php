<?php
$page_title = "Quản lý người dùng";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Xóa người dùng nếu có yêu cầu
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Không cho phép xóa admin đang đăng nhập
    if ($id == $_SESSION['user_id']) {
        $_SESSION['message'] = "Không thể xóa tài khoản đang đăng nhập!";
        $_SESSION['message_type'] = "danger";
        header('Location: index.php');
        exit();
    }
    
    // Kiểm tra người dùng có tồn tại không
    $check_query = "SELECT * FROM users WHERE id = $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $user = mysqli_fetch_assoc($check_result);
        
        // Không cho phép xóa người dùng admin khác
        if ($user['role'] == 'admin' && $_SESSION['user_id'] != $user['id']) {
            $_SESSION['message'] = "Bạn không có quyền xóa tài khoản admin khác!";
            $_SESSION['message_type'] = "danger";
            header('Location: index.php');
            exit();
        }
        
        // Xóa người dùng
        $delete_query = "DELETE FROM users WHERE id = $id";
        
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['message'] = "Đã xóa người dùng thành công!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Người dùng không tồn tại!";
        $_SESSION['message_type'] = "danger";
    }
    
    header('Location: index.php');
    exit();
}

// Lọc theo vai trò nếu có
$role_filter = "";
$role_value = isset($_GET['role']) ? $_GET['role'] : '';

if (!empty($role_value)) {
    $role_filter = "WHERE role = '$role_value'";
}

// Truy vấn danh sách người dùng
$query = "SELECT * FROM users $role_filter ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Quản lý người dùng</h1>
    <a href="add.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Thêm người dùng
    </a>
</div>

<!-- Bộ lọc -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Lọc người dùng</h6>
    </div>
    <div class="card-body">
        <form action="" method="GET" class="form-inline">
            <div class="form-group mb-2 mr-sm-2">
                <label for="role" class="mr-2">Vai trò:</label>
                <select class="form-control" id="role" name="role">
                    <option value="">Tất cả</option>
                    <option value="admin" <?php echo ($role_value == 'admin') ? 'selected' : ''; ?>>Admin</option>
                    <option value="user" <?php echo ($role_value == 'user') ? 'selected' : ''; ?>>Người dùng</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mb-2">Lọc</button>
            <?php if (!empty($role_value)): ?>
            <a href="index.php" class="btn btn-secondary mb-2 ml-2">Xóa bộ lọc</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách người dùng</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Vai trò</th>
                        <th>Ngày đăng ký</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo !empty($row['phone']) ? $row['phone'] : 'Chưa cập nhật'; ?></td>
                        <td>
                            <?php if ($row['role'] == 'admin'): ?>
                                <span class="badge badge-danger">Admin</span>
                            <?php else: ?>
                                <span class="badge badge-primary">Người dùng</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                        <td class="table-actions">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <?php if ($row['id'] != $_SESSION['user_id']): ?>
                            <a href="index.php?delete=1&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-delete" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?');">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if (mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="7" class="text-center">Không có người dùng nào.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 