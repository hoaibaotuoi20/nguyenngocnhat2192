<?php
$page_title = "Quản lý liên hệ";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Xóa liên hệ nếu có yêu cầu
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Kiểm tra liên hệ có tồn tại không
    $check_query = "SELECT * FROM contacts WHERE id = $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Xóa liên hệ
        $delete_query = "DELETE FROM contacts WHERE id = $id";
        
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['message'] = "Đã xóa liên hệ thành công!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Liên hệ không tồn tại!";
        $_SESSION['message_type'] = "danger";
    }
    
    header('Location: index.php');
    exit();
}

// Đánh dấu đã đọc
if (isset($_GET['mark_read']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $update_query = "UPDATE contacts SET is_read = 1 WHERE id = $id";
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['message'] = "Đã đánh dấu liên hệ là đã đọc!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Lỗi: " . mysqli_error($conn);
        $_SESSION['message_type'] = "danger";
    }
    
    header('Location: index.php');
    exit();
}

// Lọc theo trạng thái nếu có
$read_filter = "";
$read_status = isset($_GET['read_status']) ? $_GET['read_status'] : '';

if ($read_status === '0' || $read_status === '1') {
    $read_filter = "WHERE is_read = $read_status";
}

// Truy vấn danh sách liên hệ
$query = "SELECT * FROM contacts $read_filter ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Đếm số liên hệ chưa đọc
$unread_query = "SELECT COUNT(*) as count FROM contacts WHERE is_read = 0";
$unread_result = mysqli_query($conn, $unread_query);
$unread_count = mysqli_fetch_assoc($unread_result)['count'];
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Quản lý liên hệ 
        <?php if ($unread_count > 0): ?>
        <span class="badge badge-danger"><?php echo $unread_count; ?> chưa đọc</span>
        <?php endif; ?>
    </h1>
</div>

<!-- Bộ lọc -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Lọc liên hệ</h6>
    </div>
    <div class="card-body">
        <form action="" method="GET" class="form-inline">
            <div class="form-group mb-2 mr-sm-2">
                <label for="read_status" class="mr-2">Trạng thái:</label>
                <select class="form-control" id="read_status" name="read_status">
                    <option value="">Tất cả</option>
                    <option value="0" <?php echo ($read_status === '0') ? 'selected' : ''; ?>>Chưa đọc</option>
                    <option value="1" <?php echo ($read_status === '1') ? 'selected' : ''; ?>>Đã đọc</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mb-2">Lọc</button>
            <?php if ($read_status !== ''): ?>
            <a href="index.php" class="btn btn-secondary mb-2 ml-2">Xóa bộ lọc</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách liên hệ</h6>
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
                        <th>Chủ đề</th>
                        <th>Ngày gửi</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr <?php echo ($row['is_read'] == 0) ? 'class="font-weight-bold table-active"' : ''; ?>>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo !empty($row['phone']) ? $row['phone'] : 'Không có'; ?></td>
                        <td><?php echo !empty($row['subject']) ? $row['subject'] : 'Không có chủ đề'; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                        <td>
                            <?php if ($row['is_read'] == 0): ?>
                                <span class="badge badge-danger">Chưa đọc</span>
                            <?php else: ?>
                                <span class="badge badge-success">Đã đọc</span>
                            <?php endif; ?>
                        </td>
                        <td class="table-actions">
                            <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if ($row['is_read'] == 0): ?>
                            <a href="index.php?mark_read=1&id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm" title="Đánh dấu đã đọc">
                                <i class="fas fa-check"></i>
                            </a>
                            <?php endif; ?>
                            <a href="index.php?delete=1&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-delete" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa liên hệ này?');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if (mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="8" class="text-center">Không có liên hệ nào.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 