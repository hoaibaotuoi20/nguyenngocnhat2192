<?php
session_start();
include 'includes/config.php';
include 'includes/functions.php';
$page_title = "Giới thiệu";
include 'includes/header.php';
?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Giới thiệu</li>
        </ol>
    </nav>
    
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4">Về Jewelry Shop</h1>
            
            <div class="mb-5">
                <h4>Câu chuyện của chúng tôi</h4>
                <p>Jewelry Shop được thành lập vào năm 2010 với niềm đam mê tạo ra những sản phẩm trang sức tinh tế, độc đáo mang đến vẻ đẹp và sự tự tin cho khách hàng. Từ một cửa hàng nhỏ tại Quận 1, Thành phố Hồ Chí Minh, đến nay chúng tôi đã mở rộng với 5 chi nhánh trên toàn quốc.</p>
                <p>Chúng tôi tự hào là thương hiệu trang sức Việt Nam, kết hợp giữa kỹ thuật chế tác truyền thống và xu hướng thiết kế hiện đại, mang đến những sản phẩm trang sức chất lượng cao với giá cả hợp lý.</p>
            </div>
            
            <div class="mb-5">
                <h4>Sứ mệnh của chúng tôi</h4>
                <p>Sứ mệnh của Jewelry Shop là tôn vinh vẻ đẹp và phong cách cá nhân của mỗi khách hàng thông qua những thiết kế trang sức độc đáo và chất lượng. Chúng tôi cam kết:</p>
                <ul>
                    <li>Cung cấp các sản phẩm trang sức chất lượng cao với giá trị thực</li>
                    <li>Liên tục cập nhật xu hướng thời trang mới nhất</li>
                    <li>Đảm bảo nguồn gốc và chất lượng vật liệu</li>
                    <li>Mang đến trải nghiệm mua sắm tuyệt vời nhất cho khách hàng</li>
                </ul>
            </div>
            
            <div class="mb-5">
                <h4>Quy trình sản xuất</h4>
                <p>Mỗi sản phẩm trang sức tại Jewelry Shop đều trải qua quy trình sản xuất nghiêm ngặt:</p>
                <ol>
                    <li><strong>Thiết kế:</strong> Các thiết kế được phác thảo và hoàn thiện bởi đội ngũ thiết kế giàu kinh nghiệm.</li>
                    <li><strong>Chọn lựa vật liệu:</strong> Chúng tôi chỉ sử dụng vàng, bạc, đá quý và các vật liệu chất lượng cao từ các nguồn cung cấp uy tín.</li>
                    <li><strong>Chế tác:</strong> Các nghệ nhân lành nghề sẽ chế tác từng sản phẩm với sự tỉ mỉ và chính xác.</li>
                    <li><strong>Kiểm tra chất lượng:</strong> Tất cả sản phẩm đều trải qua nhiều bước kiểm tra chất lượng trước khi đến tay khách hàng.</li>
                </ol>
            </div>
            
            <div class="mb-5">
                <h4>Cam kết của chúng tôi</h4>
                <p>Tại Jewelry Shop, chúng tôi cam kết:</p>
                <ul>
                    <li><strong>Chất lượng sản phẩm:</strong> Tất cả sản phẩm đều có giấy chứng nhận chất lượng và nguồn gốc.</li>
                    <li><strong>Dịch vụ khách hàng:</strong> Đội ngũ tư vấn viên chuyên nghiệp, thân thiện và nhiệt tình.</li>
                    <li><strong>Bảo hành sản phẩm:</strong> Chế độ bảo hành lên đến 12 tháng cho tất cả sản phẩm.</li>
                    <li><strong>Đổi trả linh hoạt:</strong> Chính sách đổi trả rõ ràng, minh bạch và thuận tiện cho khách hàng.</li>
                </ul>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <img src="assets/images/about/store.jpg" class="card-img-top" alt="Cửa hàng Jewelry Shop">
                <div class="card-body">
                    <h5 class="card-title">Hệ thống cửa hàng</h5>
                    <p class="card-text">Jewelry Shop hiện có 5 chi nhánh trên toàn quốc, phục vụ hàng ngàn khách hàng mỗi năm.</p>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Chứng nhận & Giải thưởng</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-award text-gold me-2"></i> Top 10 thương hiệu trang sức uy tín 2022</li>
                        <li class="mb-2"><i class="fas fa-certificate text-gold me-2"></i> Chứng nhận chất lượng ISO 9001:2015</li>
                        <li class="mb-2"><i class="fas fa-trophy text-gold me-2"></i> Giải thưởng Thiết kế Sáng tạo 2021</li>
                        <li><i class="fas fa-medal text-gold me-2"></i> Thương hiệu được yêu thích nhất 2020</li>
                    </ul>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Đội ngũ chuyên gia</h5>
                    <p class="card-text">Chúng tôi tự hào có đội ngũ gồm:</p>
                    <ul>
                        <li>15+ Nhà thiết kế sáng tạo</li>
                        <li>30+ Nghệ nhân chế tác lành nghề</li>
                        <li>20+ Chuyên viên tư vấn</li>
                        <li>5+ Chuyên gia đá quý được chứng nhận</li>
                    </ul>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Liên hệ với chúng tôi</h5>
                    <p class="card-text">Bạn có câu hỏi hoặc muốn tìm hiểu thêm về Jewelry Shop?</p>
                    <a href="contact.php" class="btn btn-primary">Liên hệ ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 