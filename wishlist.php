<?php 
include 'header.php';
?>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="wishlist"><?php echo t('wishlist'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="wishlist"><?php echo t('wishlist'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Wishlist main wrapper start -->
    <div class="wishlist-main-wrapper mt-no-text">
        <div class="container container-default-2 custom-area">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Loading State -->
                    <div id="wishlistLoading" class="text-center" style="padding: 60px 20px;">
                        <i class="fa fa-spinner fa-spin" style="font-size: 48px; color: #7da04c;"></i>
                        <p style="margin-top: 20px; color: #666;" data-translate="loading_wishlist"><?php echo t('loading_wishlist'); ?></p>
                    </div>
                    
                    <!-- Empty State -->
                    <div id="wishlistEmpty" class="text-center" style="padding: 60px 20px; display: none;">
                        <i class="fa fa-heart-o" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>
                        <h3 style="margin-bottom: 15px;" data-translate="wishlist_empty_title"><?php echo t('wishlist_empty_title'); ?></h3>
                        <p style="color: #666; margin-bottom: 30px;" data-translate="start_adding_wishlist"><?php echo t('start_adding_wishlist'); ?></p>
                        <a href="index.php" class="btn flosun-button secondary-btn theme-color rounded-0" data-translate="continue_shopping"><?php echo t('continue_shopping'); ?></a>
                    </div>
                    
                    <!-- Wishlist Products Grid -->
                    <div id="wishlistProducts" class="row shop_wrapper grid_4" style="display: none;">
                        <!-- Products will be loaded here via JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Wishlist main wrapper end -->
    
<?php include 'footer.php'; ?>

<style>
.wishlist-product-item {
    margin-bottom: 30px;
}

/* Ensure All Wishlist Product Images Are Square - Same as index.php */
.wishlist-product-item .product-image {
    position: relative;
    width: 100%;
    padding-bottom: 100%; /* Creates square aspect ratio */
    overflow: hidden;
    display: block;
}

.wishlist-product-item .product-image a {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: block;
}

.wishlist-product-item .product-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}

/* Favorite Button Styles - Matching index.php */
.wishlist-product-item .favourite-btn {
    opacity: 1 !important;
    background: rgba(255,255,255,0.95) !important;
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: 50%;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    padding: 0;
    top: 15px;
    right: 15px;
    transition: all 0.3s;
}

.wishlist-product-item .favourite-btn.active i {
    color: #dc3545 !important;
}

.wishlist-product-item .favourite-btn:hover {
    transform: scale(1.1);
    background: rgba(255,255,255,1) !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2) !important;
}

.wishlist-product-item .favourite-btn.loading {
    pointer-events: none;
    opacity: 0.6;
}

.wishlist-product-item .favourite-btn i {
    display: inline-block;
    vertical-align: middle;
    font-size: 16px;
    color: #666;
    line-height: 1;
}

/* RTL Support for Favourite Button */
html[dir="rtl"] .wishlist-product-item .favourite-btn {
    right: auto;
    left: 15px;
}
</style>

<script>
(function($) {
    'use strict';
    
    // Get API base path from PHP (via config.php)
    const API_BASE = '<?php echo API_BASE; ?>';
    
    // Check if user is logged in
    function isUserLoggedIn() {
        try {
            var userData = localStorage.getItem('user_data');
            return userData !== null;
        } catch (e) {
            return false;
        }
    }
    
    // Get user ID from localStorage
    function getUserId() {
        try {
            var userDataStr = localStorage.getItem('user_data');
            if (userDataStr) {
                var userData = JSON.parse(userDataStr);
                return userData.id || null;
            }
        } catch (e) {
            return null;
        }
        return null;
    }
    
    // Load wishlist products
    function loadWishlist() {
        if (!isUserLoggedIn()) {
            $('#wishlistLoading').hide();
            $('#wishlistEmpty').html(
                '<i class="fa fa-lock" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>' +
                '<h3 style="margin-bottom: 15px;" data-translate="please_login_wishlist">' + getTranslation('please_login_wishlist') + '</h3>' +
                '<p style="color: #666; margin-bottom: 30px;" data-translate="need_login_wishlist">' + getTranslation('need_login_wishlist') + '</p>' +
                '<a href="login.php" class="btn flosun-button secondary-btn theme-color rounded-0" data-translate="login">' + getTranslation('login') + '</a>'
            ).show();
            return;
        }
        
        var userId = getUserId();
        if (!userId) {
            $('#wishlistLoading').hide();
            $('#wishlistEmpty').html(
                '<i class="fa fa-lock" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>' +
                '<h3 style="margin-bottom: 15px;" data-translate="please_login_wishlist">' + getTranslation('please_login_wishlist') + '</h3>' +
                '<p style="color: #666; margin-bottom: 30px;" data-translate="need_login_wishlist">' + getTranslation('need_login_wishlist') + '</p>' +
                '<a href="login.php" class="btn flosun-button secondary-btn theme-color rounded-0" data-translate="login">' + getTranslation('login') + '</a>'
            ).show();
            return;
        }
        
        // Prepare form data
        var formData = new FormData();
        formData.append('client_id', userId);
        
        // Call API
        $.ajax({
            url: API_BASE + 'favourite_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#wishlistLoading').hide();
                
                if (response.status === 'success' && response.data && response.data.length > 0) {
                    displayWishlistProducts(response.data);
                } else {
                    $('#wishlistEmpty').show();
                }
            },
            error: function(xhr, status, error) {
                $('#wishlistLoading').hide();
                $('#wishlistEmpty').html(
                    '<i class="fa fa-exclamation-triangle" style="font-size: 64px; color: #dc3545; margin-bottom: 20px;"></i>' +
                    '<h3 style="margin-bottom: 15px;" data-translate="error_loading_wishlist">' + getTranslation('error_loading_wishlist') + '</h3>' +
                    '<p style="color: #666; margin-bottom: 30px;" data-translate="try_again_later">' + getTranslation('try_again_later') + '</p>' +
                    '<button onclick="location.reload()" class="btn flosun-button secondary-btn theme-color rounded-0" data-translate="retry">' + getTranslation('retry') + '</button>'
                ).show();
                console.error('Wishlist error:', error);
            }
        });
    }
    
    // Display wishlist products
    // Get IMG constant from PHP (via config.php)
    const IMG_BASE = "<?php echo IMG; ?>";
    var imgBaseUrl = IMG_BASE;
    
    function displayWishlistProducts(products) {
        var $container = $('#wishlistProducts');
        $container.empty();
        
        products.forEach(function(product) {
            // Use the same image path format as category-details.php
            var imageUrl = product.main_image ? imgBaseUrl + product.main_image : 'assets/images/product/small-size/1.jpg';
            var productUrl = 'product-details.php?id=' + product.product_id;
            var price = product.price ? parseFloat(product.price).toFixed(2) : '0.00';
            var productName = (product.product_name || product.name || 'Product Name').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            
            var productHtml = `
                <div class="col-lg-3 col-md-6 col-sm-6 col-custom product-area wishlist-product-item">
                    <div class="product-item">
                        <div class="single-product position-relative mr-0 ml-0">
                            <div class="product-image">
                                <a class="d-block" href="${productUrl}">
                                    <img src="${imageUrl}" alt="${productName}" class="product-image-1 w-100">
                                </a>
                                <button type="button" class="favourite-btn position-absolute active" data-product-id="${product.product_id}" title="Remove from Favourites">
                                    <i class="fa fa-heart"></i>
                                </button>
                            </div>
                            <div class="product-content">
                                <div class="product-title">
                                    <h4 class="title-2">
                                        <a href="${productUrl}">
                                            ${productName}
                                        </a>
                                    </h4>
                                </div>
                                <div class="price-box">
                                    <span class="regular-price">JD${price}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            $container.append(productHtml);
        });
        
        $container.show();
        
        // Attach click handlers for remove buttons
        attachRemoveHandlers();
    }
    
    // Attach remove handlers to favorite buttons
    function attachRemoveHandlers() {
        $('.wishlist-product-item .favourite-btn').off('click').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var $btn = $(this);
            var productId = $btn.data('product-id');
            var userId = getUserId();
            var $productItem = $btn.closest('.wishlist-product-item');
            
            if (!userId) {
                alert('Please login to manage favorites.');
                window.location.href = 'login.php';
                return;
            }
            
            if ($btn.hasClass('loading')) {
                return;
            }
            
            $btn.addClass('loading');
            
            // Prepare form data
            var formData = new FormData();
            formData.append('product_id', productId);
            formData.append('client_id', userId);
            
            // Call API to remove
            $.ajax({
                url: API_BASE + 'favourite_insert_api.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    $btn.removeClass('loading');
                    
                    if (response.status === 'success') {
                        // Remove product from DOM with animation
                        $productItem.fadeOut(300, function() {
                            $(this).remove();
                            
                            // Check if wishlist is now empty
                            if ($('#wishlistProducts .wishlist-product-item').length === 0) {
                                $('#wishlistProducts').hide();
                                $('#wishlistEmpty').show();
                            }
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $btn.removeClass('loading');
                    
                    var errorMsg = 'Failed to remove from wishlist. Please try again.';
                    if (xhr.responseText) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.message) {
                                errorMsg = response.message;
                            }
                        } catch (e) {
                            // Not JSON
                        }
                    }
                    alert(errorMsg);
                    console.error('Remove favorite error:', errorMsg);
                }
            });
        });
    }
    
    // Helper function to get translation
    function getTranslation(key) {
        if (typeof translations !== 'undefined' && translations) {
            var lang = document.documentElement.lang || 'en';
            if (translations[lang] && translations[lang][key]) {
                return translations[lang][key];
            }
            if (translations.en && translations.en[key]) {
                return translations.en[key];
            }
        }
        return key;
    }
    
    // Initialize on page load
    $(document).ready(function() {
        loadWishlist();
    });
    
})(jQuery);
</script>
