    </main>
    <footer class="bg-dark text-white py-4 mt-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Jewelry Shop</h5>
                    <p>Địa chỉ:<br>Thành phố Hồ Chí Minh, Việt Nam</p>
                    <p>Hotline: 1900 1234</p>
                    <p>Email: info@jewelryshop.com</p>
                </div>
                <div class="col-md-4">
                    <h5>Thông tin</h5>
                    <ul class="list-unstyled">
                        <li><a href="about.php" class="text-white">Giới thiệu</a></li>
                        <li><a href="shop.php" class="text-white">Sản phẩm</a></li>
                        <li><a href="contact.php" class="text-white">Liên hệ</a></li>
                        <li><a href="#" class="text-white">Chính sách bảo mật</a></li>
                        <li><a href="#" class="text-white">Điều khoản sử dụng</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Kết nối với chúng tôi</h5>
                    <div class="social-icons">
                        <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-youtube"></i></a>
                    </div>
                    <h5 class="mt-3">Phương thức thanh toán</h5>
                    <div class="payment-icons">
                        <i class="fab fa-cc-visa me-2"></i>
                        <i class="fab fa-cc-mastercard me-2"></i>
                        <i class="fab fa-cc-paypal me-2"></i>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; <?php echo date('Y'); ?> Jewelry Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script src="assets/js/main.js"></script>
    
    <script>
        $(document).ready(function() {
            $('.add-to-cart').click(function() {
                var productId = $(this).data('product-id');
                var quantity = 1;
                
                if ($('#quantity').length) {
                    quantity = $('#quantity').val();
                }
                
                $.ajax({
                    url: 'ajax/add_to_cart.php',
                    type: 'POST',
                    data: {
                        product_id: productId,
                        quantity: quantity
                    },
                    dataType: 'script' // Thay đổi từ json sang script
                });
            });
            
            $('.quantity-minus').click(function() {
                var input = $(this).closest('.quantity-control').find('input');
                var value = parseInt(input.val());
                if (value > 1) {
                    input.val(value - 1);
                }
            });
            
            $('.quantity-plus').click(function() {
                var input = $(this).closest('.quantity-control').find('input');
                var value = parseInt(input.val());
                var max = parseInt(input.attr('max'));
                if (value < max) {
                    input.val(value + 1);
                }
            });
        });
    </script>
</body>
</html> 