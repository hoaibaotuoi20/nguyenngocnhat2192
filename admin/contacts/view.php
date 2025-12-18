<?php
$page_title = "Chi tiết liên hệ";
include_once '../../config/db.php';
include_once '../includes/header.php';

// Kiểm tra id liên hệ
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['message'] = "ID liên hệ không hợp lệ!";
    $_SESSION['message_type'] = "danger";
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// Lấy thông tin liên hệ
$query = "SELECT * FROM contacts WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['message'] = "Liên hệ không tồn tại!";
    $_SESSION['message_type'] = "danger";
    header('Location: index.php');
    exit();
}

$contact = mysqli_fetch_assoc($result);

// Đánh dấu là đã đọc nếu chưa đọc
if ($contact['is_read'] == 0) {
    $update_query = "UPDATE contacts SET is_read = 1 WHERE id = $id";
    mysqli_query($conn, $update_query);
    $contact['is_read'] = 1;
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Chi tiết liên hệ #<?php echo $contact['id']; ?></h1>
    <a href="index.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<div class="row">
    <!-- Thông tin liên hệ -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Nội dung tin nhắn</h6>
                <div>
                    <?php if ($contact['is_read'] == 1): ?>
                        <span class="badge badge-success">Đã đọc</span>
                    <?php else: ?>
                        <span class="badge badge-danger">Chưa đọc</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($contact['subject'])): ?>
                <h5 class="font-weight-bold"><?php echo $contact['subject']; ?></h5>
                <hr>
                <?php endif; ?>
                
                <div class="message-content">
                    <?php echo nl2br(htmlspecialchars($contact['message'])); ?>
                </div>
                
                <div class="text-right mt-4">
                    <small class="text-muted">
                        Gửi lúc: <?php echo date('d/m/Y H:i:s', strtotime($contact['created_at'])); ?>
                    </small>
                </div>
            </div>
        </div>
        
        <!-- Các nút thao tác -->
        <div class="text-center mb-4">
            <a href="mailto:<?php echo $contact['email']; ?>" class="btn btn-primary">
                <i class="fas fa-reply mr-2"></i> Trả lời qua Email
            </a>
            
            <?php if (!empty($contact['phone'])): ?>
            <a href="tel:<?php echo $contact['phone']; ?>" class="btn btn-success ml-2">
                <i class="fas fa-phone mr-2"></i> Gọi điện
            </a>
            <?php endif; ?>
            
            <a href="index.php?delete=1&id=<?php echo $contact['id']; ?>" class="btn btn-danger ml-2" onclick="return confirm('Bạn có chắc chắn muốn xóa liên hệ này?');">
                <i class="fas fa-trash mr-2"></i> Xóa
            </a>
        </div>
    </div>
    
    <!-- Thông tin người gửi -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin người gửi</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="avatar-circle mx-auto" style="width: 70px; height: 70px; border-radius: 50%; background-color: #4e73df; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: bold;">
                        <?php echo strtoupper(substr($contact['name'], 0, 1)); ?>
                    </div>
                </div>
                
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Họ tên:</th>
                        <td><?php echo $contact['name']; ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>
                            <a href="mailto:<?php echo $contact['email']; ?>">
                                <?php echo $contact['email']; ?>
                            </a>
                        </td>
                    </tr>
                    <?php if (!empty($contact['phone'])): ?>
                    <tr>
                        <th>Số điện thoại:</th>
                        <td>
                            <a href="tel:<?php echo $contact['phone']; ?>">
                                <?php echo $contact['phone']; ?>
                            </a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 