<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

$success_message = '';
$errors = [];
$name = $email = $phone = $subject = $message = '';

// Process contact form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $subject = clean_input($_POST['subject']);
    $message = clean_input($_POST['message']);
    
    // Validate inputs
    if (empty($name)) {
        $errors[] = "Họ tên không được để trống";
    }
    
    if (empty($email)) {
        $errors[] = "Email không được để trống";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ";
    }
    
    if (empty($message)) {
        $errors[] = "Nội dung tin nhắn không được để trống";
    }
    
    // If no validation errors, save contact message
    if (empty($errors)) {
        $query = "INSERT INTO contacts (name, email, phone, subject, message) 
                 VALUES ('$name', '$email', '$phone', '$subject', '$message')";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Cảm ơn bạn đã liên hệ với chúng tôi! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.";
            $name = $email = $phone = $subject = $message = '';
        } else {
            $errors[] = "Đã xảy ra lỗi. Vui lòng thử lại sau.";
        }
    }
}

$page_title = "Liên hệ";
include 'includes/header.php';
?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Liên hệ</li>
        </ol>
    </nav>
    
    <div class="row">
        <div class="col-md-6">
            <h1 class="mb-4">Liên hệ với chúng tôi</h1>
            
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div class="card mb-4">
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">Họ tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Số điện thoại</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Tiêu đề</label>
                            <input type="text" class="form-control" id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Nội dung <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($message); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Gửi tin nhắn</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Thông tin liên hệ</h5>
                    <hr>
                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> <strong>Địa chỉ:</strong> 123 Nguyễn Huệ, Quận 1, TP.HCM</p>
                    <p><i class="fas fa-phone me-2 text-primary"></i> <strong>Điện thoại:</strong> (028) 1234 5678</p>
                    <p><i class="fas fa-envelope me-2 text-primary"></i> <strong>Email:</strong> info@jewelryshop.com</p>
                    <p><i class="fas fa-clock me-2 text-primary"></i> <strong>Giờ làm việc:</strong> Thứ Hai - Chủ Nhật, 9:00 - 21:00</p>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Theo dõi chúng tôi</h5>
                    <hr>
                    <div class="social-links">
                        <a href="#" class="btn btn-outline-primary me-2"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="#" class="btn btn-outline-danger me-2"><i class="fab fa-instagram"></i> Instagram</a>
                        <a href="#" class="btn btn-outline-info me-2"><i class="fab fa-twitter"></i> Twitter</a>
                        <a href="#" class="btn btn-outline-danger"><i class="fab fa-youtube"></i> YouTube</a>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Bản đồ</h5>
                    <hr>
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.395245421604!2d106.70233025049834!3d10.780357192283242!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f4670702e8b%3A0xa5777fb3a5bb9972!2zMTIzIE5ndXnhu4VuIEh14buHLCBC4bq_biBOZ2jDqSwgUXXhuq1uIDEsIFRow6BuaCBwaOG7kSBI4buTIENow60gTWluaCwgVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1653037092731!5m2!1svi!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5 mb-4">
        <div class="col-12">
            <h3 class="text-center mb-4">Các chi nhánh của chúng tôi</h3>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Chi nhánh Quận 1</h5>
                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> 123 Nguyễn Huệ, Quận 1, TP.HCM</p>
                    <p><i class="fas fa-phone me-2 text-primary"></i> (028) 1234 5678</p>
                    <p><i class="fas fa-clock me-2 text-primary"></i> Thứ Hai - Chủ Nhật, 9:00 - 21:00</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Chi nhánh Quận 3</h5>
                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> 456 Lê Văn Sỹ, Quận 3, TP.HCM</p>
                    <p><i class="fas fa-phone me-2 text-primary"></i> (028) 2345 6789</p>
                    <p><i class="fas fa-clock me-2 text-primary"></i> Thứ Hai - Chủ Nhật, 9:00 - 21:00</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Chi nhánh Hà Nội</h5>
                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> 789 Đường Láng, Đống Đa, Hà Nội</p>
                    <p><i class="fas fa-phone me-2 text-primary"></i> (024) 3456 7890</p>
                    <p><i class="fas fa-clock me-2 text-primary"></i> Thứ Hai - Chủ Nhật, 9:00 - 21:00</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 