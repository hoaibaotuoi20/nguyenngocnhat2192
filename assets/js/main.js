/**
 * Main JavaScript for Jewelry Shop
 */

// Wait for the DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    // Update quantity in cart
    const quantityInputs = document.querySelectorAll('.cart-quantity-input');
    if (quantityInputs) {
        quantityInputs.forEach(input => {
            input.addEventListener('change', function() {
                const productId = this.dataset.productId;
                const quantity = parseInt(this.value);
                
                if (quantity < 1) {
                    this.value = 1;
                    return;
                }
                
                updateCartQuantity(productId, quantity);
            });
        });
    }
    
    // Product image thumbnails
    const productThumbs = document.querySelectorAll('.product-image-thumb');
    if (productThumbs) {
        productThumbs.forEach(thumb => {
            thumb.addEventListener('click', function() {
                const mainImage = document.querySelector('.product-image-main');
                if (mainImage) {
                    mainImage.src = this.src;
                    
                    // Remove active class from all thumbnails
                    productThumbs.forEach(t => t.classList.remove('active'));
                    // Add active class to clicked thumbnail
                    this.classList.add('active');
                }
            });
        });
    }
    
    // Product quantity buttons
    const quantityPlus = document.querySelector('.quantity-plus');
    const quantityMinus = document.querySelector('.quantity-minus');
    const quantityInput = document.querySelector('#quantity');
    
    if (quantityPlus && quantityMinus && quantityInput) {
        quantityPlus.addEventListener('click', function() {
            let currentValue = parseInt(quantityInput.value);
            quantityInput.value = currentValue + 1;
        });
        
        quantityMinus.addEventListener('click', function() {
            let currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        });
    }
});

/**
 * Update cart quantity via AJAX
 */
function updateCartQuantity(productId, quantity) {
    // Sử dụng AJAX để gọi script trực tiếp thay vì xử lý JSON response
    var script = document.createElement('script');
    script.src = 'ajax/update_cart.php?product_id=' + productId + '&quantity=' + quantity + '&t=' + new Date().getTime();
    document.body.appendChild(script);
    document.body.removeChild(script);
}

/**
 * Show notification
 */
function showNotification(message, type = 'success') {
    // You can implement a toast notification here
    // For simplicity, we'll use alert
    alert(message);
} 