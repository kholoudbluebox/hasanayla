<?php include 'header.php'; ?>

    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="product_details"><?php echo t('product_details'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="product_details"><?php echo t('product_details'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Single Product Main Area Start -->
    <div class="single-product-main-area">
        <div class="container container-default custom-area">
            <?php
            

            // Get product id from URL (e.g. product-details.php?id=5)
            $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if ($product_id <= 0) {
                die(t('product_not_found'));
            }

            // Fetch product details with category information
            $product_sql = "SELECT p.*, c.name as category_name, c.parent_id as main_category_id, 
                           (SELECT name FROM categories WHERE id = c.parent_id) as main_category_name
                           FROM products p
                           LEFT JOIN categories c ON p.category_id = c.id
                           WHERE p.id = $product_id";
            $product_result = $conn->query($product_sql);
            if ($product_result->num_rows === 0) {
                die(t('product_not_found'));
            }
            $product = $product_result->fetch_assoc();

            // Fetch product extra images
            $images_sql = "SELECT image FROM product_images WHERE product_id = $product_id";
            $images_result = $conn->query($images_sql);
            $product_images = [];
            while ($row = $images_result->fetch_assoc()) {
                $product_images[] = $row['image'];
            }
            
            // Fetch user_id based on main_category_id (job_id) for the auto-reply message
            $user_id = null;
            if (!empty($product['main_category_id'])) {
                $user_sql = "SELECT id FROM users WHERE job_id = " . intval($product['main_category_id']) . " AND user_type_id = 2 LIMIT 1";
                $user_result = $conn->query($user_sql);
                if ($user_result && $user_result->num_rows > 0) {
                    $user_row = $user_result->fetch_assoc();
                    $user_id = $user_row['id'];
                }
            }
            ?>

            <div class="row">
                <!-- Product Images -->
                <div class="col-lg-5 offset-lg-0 col-md-8 offset-md-2 col-custom">
                    <div class="product-details-img">
                        <div class="single-product-img swiper-container gallery-top popup-gallery">
                            <div class="swiper-wrapper">
                                <!-- Main Image -->
                                <div class="swiper-slide">
                                    <a class="w-100" href="<?php echo  IMG. $product['main_image']; ?>">
                                        <img class="w-100" src="<?php echo  IMG. $product['main_image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='assets/images/product/large-size/1.jpg'; this.onerror=null;">
                                    </a>
                                </div>
                                <!-- Extra Images -->
                                <?php foreach ($product_images as $img): ?>
                                    <div class="swiper-slide">
                                        <a class="w-100" href="<?php echo  IMG. $img; ?>">
                                            <img class="w-100" src="<?php echo  IMG. $img; ?>" alt="Product">
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="single-product-thumb swiper-container gallery-thumbs">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img src="<?php echo  IMG. $product['main_image']; ?>" alt="Product">
                                </div>
                                <?php foreach ($product_images as $img): ?>
                                    <div class="swiper-slide">
                                        <img src="<?php echo  IMG. $img; ?>" alt="Product">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <!-- Add Arrows -->
                            <div class="swiper-button-next swiper-button-white"><i class="lnr lnr-arrow-right"></i></div>
                            <div class="swiper-button-prev swiper-button-white"><i class="lnr lnr-arrow-left"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-7 col-custom">
                    <div class="product-summery position-relative">
                        <div class="product-head mb-3">
                            <h2 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h2>
                        </div>
                        <div class="price-box mb-2">
                            <span class="regular-price" id="productPriceDisplay">JD<?php echo number_format($product['price'], 2); ?></span>
                        </div>
                        <p class="desc-content mb-5">
                            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                        </p>
                        <?php
                        $options = [];

                        if (!empty($product['options'])) {
                            // Step 1: remove surrounding quotes if present
                            $raw = trim($product['options'], "\"'");

                            // Step 2: fix keys (name: -> "name":)
                            $fixed = preg_replace('/(\w+)\s*:/u', '"$1":', $raw);

                            // Step 3: wrap unquoted string values (like طول 100, size)
                            // This wraps anything that is not a number, boolean, null, or already quoted
                            $fixed = preg_replace_callback(
                                '/:\s*([^,"\{\}\[\]]+)/u',
                                function ($matches) {
                                    $val = trim($matches[1]);
                                    if (is_numeric($val)) {
                                        return ': ' . $val; // leave numbers as-is
                                    }
                                    return ': "' . $val . '"';
                                },
                                $fixed
                            );

                            // Step 4: decode
                            $options = json_decode($fixed, true);
                        }
                        ?>
                        <div class="product-meta">
                            <?php if (!empty($options) && is_array($options)): ?>
                                <div class="product-size mb-4">
                                    <div class="options-label mb-3">
                                        <span data-translate="options_label" style="font-weight: bold; font-size: 16px;"><?php echo t('options_label'); ?>:</span>
                                    </div>
                                    <div class="options-container">
                                        <?php foreach ($options as $opt): ?>
                                            <?php 
                                            $optionType = strtolower(trim($opt['type'] ?? ''));
                                            $isColor = ($optionType === 'color' || $optionType === 'colour');
                                            $colorValue = $opt['color'] ?? $opt['value'] ?? $opt['name'] ?? '#000000';
                                            
                                            // Normalize hex color value (handle hex codes with or without # prefix, 6 or 8 digits)
                                            if ($isColor) {
                                                // Remove any existing # prefix
                                                $colorValue = ltrim($colorValue, '#');
                                                
                                                // Check if it's a hex code (6 or 8 digits)
                                                if (preg_match('/^([0-9A-Fa-f]{6}|[0-9A-Fa-f]{8})$/', $colorValue)) {
                                                    // If 8 digits (with alpha channel), extract RGB part (last 6 digits)
                                                    // Or use first 6 digits if alpha is at the end (ARGB format)
                                                    if (strlen($colorValue) === 8) {
                                                        // Check if it starts with 'ff' (alpha channel in ARGB format)
                                                        if (substr($colorValue, 0, 2) === 'ff' || substr($colorValue, 0, 2) === 'FF') {
                                                            // ARGB format: extract RGB part (skip first 2 alpha digits)
                                                            $colorValue = substr($colorValue, 2, 6);
                                                        } else {
                                                            // RGBA format: extract RGB part (first 6 digits)
                                                            $colorValue = substr($colorValue, 0, 6);
                                                        }
                                                    }
                                                    // Add # prefix
                                                    $colorValue = '#' . $colorValue;
                                                } else {
                                                    // Not a valid hex code, use default or try name
                                                    $colorValue = $opt['name'] ?? '#000000';
                                                    // If name is also a hex code, process it
                                                    $nameValue = ltrim($colorValue, '#');
                                                    if (preg_match('/^([0-9A-Fa-f]{6}|[0-9A-Fa-f]{8})$/', $nameValue)) {
                                                        if (strlen($nameValue) === 8) {
                                                            if (substr($nameValue, 0, 2) === 'ff' || substr($nameValue, 0, 2) === 'FF') {
                                                                $nameValue = substr($nameValue, 2, 6);
                                                            } else {
                                                                $nameValue = substr($nameValue, 0, 6);
                                                            }
                                                        }
                                                        $colorValue = '#' . $nameValue;
                                                    } else {
                                                        $colorValue = '#000000'; // Default fallback
                                                    }
                                                }
                                            }
                                            ?>
                                            <?php if ($isColor): ?>
                                                <div class="product-option-item product-option-color" 
                                                     data-option-name="<?php echo htmlspecialchars($opt['name']); ?>"
                                                     data-option-price="<?php echo $opt['price']; ?>"
                                                     data-option-type="<?php echo htmlspecialchars($opt['type']); ?>"
                                                     data-color-value="<?php echo htmlspecialchars($colorValue); ?>"
                                                     style="background-color: <?php echo htmlspecialchars($colorValue); ?>; width: 50px; height: 50px; border-radius: 50%; border: 3px solid #e0e0e0; cursor: pointer; transition: all 0.3s; display: inline-block; margin: 5px; position: relative;"
                                                     title="<?php echo htmlspecialchars($opt['name']); ?> - JD<?php echo number_format($opt['price'], 2); ?>">
                                                </div>
                                            <?php else: ?>
                                                <?php
                                                $rawVariantType = strtolower(trim((string)($opt['type'] ?? '')));
                                                $variantTypeLabels = [
                                                    'period' => t('period'),
                                                    'periods' => t('periods'),
                                                    'color' => t('colors'),
                                                    'colour' => t('colors'),
                                                    'colors' => t('colors'),
                                                    'quantity' => t('setup_quantity'),
                                                    'setup/quantity' => t('setup_quantity'),
                                                    'setup_quantity' => t('setup_quantity'),
                                                    'sizes' => t('sizes'),
                                                    'size' => t('sizes'),
                                                ];
                                                $variantTypeDisplay = isset($variantTypeLabels[$rawVariantType])
                                                    ? $variantTypeLabels[$rawVariantType]
                                                    : (string)($opt['type'] ?? '');
                                                ?>
                                                <div class="product-option-item" 
                                                     data-option-name="<?php echo htmlspecialchars($opt['name']); ?>"
                                                     data-option-price="<?php echo $opt['price']; ?>"
                                                     data-option-type="<?php echo htmlspecialchars($opt['type']); ?>"
                                                     style="padding: 8px 12px; margin: 5px 0; border: 2px solid #e0e0e0; border-radius: 5px; cursor: pointer; transition: all 0.3s; display: block; min-width: 200px;">
                                                    <strong><?php echo htmlspecialchars($opt['name']); ?></strong>
                                                    <span class="ms-2 text-muted">
                                                        JD<?php echo number_format($opt['price'], 2); ?>
                                                    </span>
                                                    <small class="text-secondary">
                                                        (<?php echo htmlspecialchars($variantTypeDisplay); ?>)
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="text-muted" data-translate="no_options"><?php echo t('no_options'); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="add-to_cart">
                            <input type="hidden" id="product_id" value="<?php echo $product_id; ?>">
                            <input type="hidden" id="category_id" value="<?php echo $product['main_category_id']; ?>">
                            <input type="hidden" id="user_id" value="<?php echo $user_id ? $user_id : ''; ?>">
                            <input type="hidden" id="product_data" value="<?php echo htmlspecialchars(json_encode([
                                'id' => $product['id'],
                                'name' => $product['name'],
                                'category_id' => $product['category_id'],
                                'description' => $product['description'],
                                'price' => $product['price'],
                                'main_image' => $product['main_image'],
                                'video' => $product['video'] ?? '',
                                'options' => $product['options'] ?? '[]',
                                'is_best_seller' => $product['is_best_seller'] ?? '0',
                                'is_weekly_offer' => $product['is_weekly_offer'] ?? '0',
                                'category_name' => $product['category_name'] ?? '',
                                'main_category_id' => $product['main_category_id'] ?? '',
                                'main_category_name' => $product['main_category_name'] ?? '',
                                'is_favorite' => false,
                                'additional_images' => $product_images,
                                'selected_option' => '',
                                'selected_price' => $product['price']
                            ])); ?>">

                            <button type="button" id="orderNowBtn" class="btn product-cart button-icon flosun-button dark-btn" data-translate="order_now"><?php echo t('order_now'); ?></button>
                            <button type="button" class="btn flosun-button secondary-btn secondary-border rounded-0 favourite-btn" data-product-id="<?php echo $product_id; ?>" data-translate-title="add_to_favourites" title="<?php echo t('add_to_favourites'); ?>" data-translate="add_to_wishlist"><?php echo t('add_to_wishlist'); ?></button>
                            <div id="orderMessage" style="margin-top: 10px; display: none;"></div>
                        </div>


                    </div>
                </div>
            </div>           


           
        </div>
    </div>
    <!-- Single Product Main Area End -->
     
<style>
/* Fix Main Image Container - Fixed Dimensions and Remove Spacing */
.product-details-img .single-product-img {
    width: 100% !important;
    height: 500px !important; /* Fixed height */
    margin: 0 !important;
    padding: 0 !important;
    margin-bottom: 0 !important;
    overflow: hidden;
}

.product-details-img .single-product-img .swiper-wrapper {
    height: 100%;
}

.product-details-img .single-product-img .swiper-slide {
    height: 100%;
    width: 100%;
}

.product-details-img .single-product-img a {
    display: block;
    width: 100%;
    height: 100%;
}

.product-details-img .single-product-img a img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Spacing Between Main Image and Thumbnails - Match Original Template */
.product-details-img .single-product-thumb {
    margin-top: 40px !important;
    margin-bottom: 40px !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
}

/* Make All Thumbnail Images Same Size */
.product-details-img .single-product-thumb .swiper-slide {
    width: 80px !important;
    height: 80px !important;
    flex-shrink: 0;
}

.product-details-img .single-product-thumb .swiper-slide img {
    width: 80px !important;
    height: 80px !important;
    object-fit: cover;
    display: block;
}

/* Responsive Thumbnail Sizing */
@media (max-width: 1024px) {
    .product-details-img .single-product-thumb .swiper-slide {
        width: 70px !important;
        height: 70px !important;
    }
    
    .product-details-img .single-product-thumb .swiper-slide img {
        width: 70px !important;
        height: 70px !important;
    }
}

@media (max-width: 767px) {
    .product-details-img .single-product-thumb {
        margin-top: 30px !important;
    }
    
    .product-details-img .single-product-thumb .swiper-slide {
        width: 60px !important;
        height: 60px !important;
    }
    
    .product-details-img .single-product-thumb .swiper-slide img {
        width: 60px !important;
        height: 60px !important;
    }
}

/* Responsive */
@media (max-width: 1024px) {
    .product-details-img .single-product-img {
        height: 400px !important;
    }
}

@media (max-width: 767px) {
    .product-details-img .single-product-img {
        height: 300px !important;
    }
    
    /* Add spacing between Order Now button and footer on mobile */
    .single-product-main-area {
        padding-bottom: 100px !important;
    }
    
    .add-to_cart {
        margin-bottom: 40px !important;
        padding-bottom: 20px !important;
    }
    
    #orderNowBtn,
    .favourite-btn {
        margin-bottom: 10px !important;
    }
}
</style>

<?php include 'footer.php'; ?>

<style>
.favourite-btn {
    opacity: 1;
    transition: opacity 0.3s, transform 0.3s;
}
.favourite-btn:hover {
    transform: scale(1.05);
}
.favourite-btn.active {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: #fff !important;
}
.favourite-btn.active:hover {
    background-color: #c82333 !important;
    border-color: #bd2130 !important;
}
.favourite-btn.loading {
    pointer-events: none;
    opacity: 0.6;
}
/* Product Option Selection Styles */
.product-option-item {
    padding: 8px 12px;
    margin: 5px 0;
    border: 2px solid #e0e0e0;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s;
    display: block;
    min-width: 200px;
    background: #fff;
}
.product-option-item:hover {
    border-color: #7da04c;
    background: #f8f9fa;
}
.product-option-item.selected {
    border-color: #7da04c;
    background: #e8f5e9;
    box-shadow: 0 2px 8px rgba(125, 160, 76, 0.2);
}
.product-option-item.selected strong {
    color: #7da04c;
}

/* Color Option Styles - Circular Color Swatches */
.product-option-color {
    width: 50px !important;
    height: 50px !important;
    border-radius: 50% !important;
    border: 3px solid #e0e0e0 !important;
    padding: 0 !important;
    margin: 5px !important;
    display: inline-block !important;
    min-width: 50px !important;
    position: relative;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.product-option-color:hover {
    border-color: #7da04c !important;
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(125, 160, 76, 0.3);
}

.product-option-color.selected {
    border-color: #7da04c !important;
    border-width: 4px !important;
    box-shadow: 0 0 0 2px rgba(125, 160, 76, 0.2), 0 4px 8px rgba(125, 160, 76, 0.3) !important;
    transform: scale(1.15);
}

/* Options Label and Container */
.options-label {
    display: block;
    margin-bottom: 15px;
}

.options-container {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 10px;
}


</style>

<script>
// Wait for jQuery to be loaded
(function() {
    'use strict';
    
    // Get API base path from PHP (via config.php)
    const API_BASE = "<?php echo API_BASE; ?>";
    
    // Product Option Selection Handler
    function initProductOptions() {
        if (typeof jQuery === 'undefined') {
            setTimeout(initProductOptions, 100);
            return;
        }
        
        var $ = jQuery;
        
        $(document).ready(function() {
            // Handle option item clicks (both regular and color options)
            $(document).on('click', '.product-option-item', function() {
                var $option = $(this);
                var optionName = $option.data('option-name');
                var optionPrice = parseFloat($option.data('option-price'));
                
                // Remove selected class from all options
                $('.product-option-item').removeClass('selected');
                
                // Add selected class to clicked option
                $option.addClass('selected');
                
                // Update displayed price
                $('#productPriceDisplay').text('JD' + optionPrice.toFixed(2));
                
                // Update product_data hidden field
                updateProductData(optionName, optionPrice);
            });
        });
    }
    
    // Function to update product_data with selected option
    function updateProductData(selectedOptionName, selectedPrice) {
        if (typeof jQuery === 'undefined') {
            return;
        }
        
        var $ = jQuery;
        var productDataStr = $('#product_data').val();
        
        if (!productDataStr) {
            return;
        }
        
        try {
            var productData = JSON.parse(productDataStr);
            productData.selected_option = selectedOptionName || '';
            productData.selected_price = selectedPrice ? selectedPrice.toFixed(2) : productData.price;
            
            // Update hidden field
            $('#product_data').val(JSON.stringify(productData));
            console.log('Product data updated:', {
                selected_option: productData.selected_option,
                selected_price: productData.selected_price
            });
        } catch (e) {
            console.error('Error updating product data:', e);
        }
    }
    
    // Initialize product options
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initProductOptions);
    } else {
        initProductOptions();
    }
    
    function initOrderNow() {
        // Check if jQuery is available
        if (typeof jQuery === 'undefined') {
            console.log('jQuery not loaded yet, retrying...');
            setTimeout(initOrderNow, 100);
            return;
        }
        
        var $ = jQuery;
        console.log('jQuery loaded, initializing order button...');
        
        // Wait for document ready
        $(document).ready(function() {
            console.log('Document ready, setting up order button handler...');
            
            // Check if button exists
            var $orderBtn = $('#orderNowBtn');
            if ($orderBtn.length === 0) {
                console.error('Order Now button not found!');
                return;
            }
            console.log('Order Now button found, attaching click handler...');
            
            // Get user ID from localStorage
            function getUserId() {
                try {
                    var userDataStr = localStorage.getItem('user_data');
                    if (userDataStr) {
                        var userData = JSON.parse(userDataStr);
                        return userData.id || null;
                    }
                } catch (e) {
                    console.error('Error getting user ID:', e);
                    return null;
                }
                return null;
            }
            
            // Show message to user
            function showMessage(message, type) {
                var $messageDiv = $('#orderMessage');
                $messageDiv.removeClass('alert-success alert-danger alert-warning');
                $messageDiv.addClass('alert alert-' + (type || 'info'));
                $messageDiv.text(message).fadeIn();
                
                if (type === 'success') {
                    setTimeout(function() {
                        $messageDiv.fadeOut();
                    }, 3000);
                }
            }
            
            // Handle Order Now button click
            $orderBtn.on('click', function(e) {
                e.preventDefault();
                console.log('Order Now button clicked!');
                
                // Check if user is logged in
                var clientId = getUserId();
                console.log('Order Now - Client ID from getUserId():', clientId);
                
                // Double-check from localStorage directly
                try {
                    var userDataStr = localStorage.getItem('user_data');
                    if (userDataStr) {
                        var userData = JSON.parse(userDataStr);
                        console.log('Order Now - User data from localStorage:', {
                            id: userData.id,
                            name: userData.name,
                            email: userData.email
                        });
                        // Ensure clientId matches localStorage
                        if (userData.id && parseInt(userData.id) !== parseInt(clientId)) {
                            console.warn('Client ID mismatch! Using localStorage ID instead.');
                            clientId = parseInt(userData.id);
                        }
                    }
                } catch (e) {
                    console.error('Error reading user_data from localStorage:', e);
                }
                
                console.log('Order Now - Final Client ID:', clientId);
                if (!clientId) {
                    showMessage(<?php echo json_encode(t('please_login_to_place_order')); ?>, 'warning');
                    // Get current page URL with query parameters
                    var currentUrl = window.location.href;
                    var returnUrl = encodeURIComponent(currentUrl);
                    setTimeout(function() {
                        window.location.href = 'login.php?return_url=' + returnUrl;
                    }, 2000);
                    return;
                }
                
                // Get product data
                var productId = $('#product_id').val();
                var categoryId = $('#category_id').val();
                var productDataStr = $('#product_data').val();
                
                console.log('Product ID:', productId, 'Category ID:', categoryId);
                
                if (!productId || !categoryId || !productDataStr) {
                    console.error('Missing product data:', {productId: productId, categoryId: categoryId, hasData: !!productDataStr});
                    showMessage('Product information is missing. Please refresh the page.', 'danger');
                    return;
                }
                
                // Parse product data (read fresh from hidden field to get latest selected option)
                var productData;
                try {
                    // Re-read product_data to ensure we have the latest selected option
                    productDataStr = $('#product_data').val();
                    productData = JSON.parse(productDataStr);
                    console.log('Product data parsed successfully');
                    console.log('Selected option:', productData.selected_option);
                    console.log('Selected price:', productData.selected_price);
                } catch (e) {
                    console.error('Error parsing product data:', e);
                    showMessage('Error parsing product data. Please refresh the page.', 'danger');
                    return;
                }
                
                // Disable button and show loading
                var $btn = $(this);
                var originalText = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + <?php echo json_encode(t('processing')); ?>);
                
                // Get user_id from hidden field (fetched based on main_category_id/job_id)
                var userId = $('#user_id').val();
                
                // Prepare form data
                var formData = new FormData();
                formData.append('client_id', clientId);
                formData.append('category_id', categoryId);
                formData.append('message_type', 'product');
                formData.append('message', JSON.stringify(productData));
                // Ensure sender_id is always the logged-in user ID
                formData.append('sender_id', clientId);
                formData.append('created_by', clientId);
                if (userId) {
                    formData.append('user_id', userId);
                }
                
                console.log('Sending order request to API...', {
                    clientId: clientId,
                    sender_id: clientId,
                    created_by: clientId,
                    category_id: categoryId,
                    user_id: userId
                });
                
                // Make API call
                $.ajax({
                    url: API_BASE + 'conversation_reply_mobile_api.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        console.log('API response:', response);
                        $btn.prop('disabled', false).html(originalText);
                        
                        if (response.status === 'success') {
                            showMessage(<?php echo json_encode(t('order_placed_successfully_opening_chat')); ?>, 'success');
                            // Redirect to chat page with category_id parameter
                            setTimeout(function() {
                                window.location.href = 'chat.php?category_id=' + categoryId;
                            }, 1500);
                        } else {
                            showMessage(response.message || 'Failed to place order. Please try again.', 'danger');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('API error:', {status: status, error: error, response: xhr.responseText});
                        $btn.prop('disabled', false).html(originalText);
                        
                        var errorMessage = 'Failed to place order. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        showMessage(errorMessage, 'danger');
                    }
                });
            });
            
            console.log('Order Now button handler attached successfully!');
        }); // Close $(document).ready
    }
    
    // Start initialization
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initOrderNow);
    } else {
        initOrderNow();
    }
})();
</script>

<script>
(function($) {
    'use strict';
    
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
    
    // Load favorite states from API
    function loadFavoriteStates(userId, callback) {
        var formData = new FormData();
        formData.append('client_id', userId);
        
        $.ajax({
            url: API_BASE + 'favourite_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    var favoriteProductIds = [];
                    response.data.forEach(function(favorite) {
                        if (favorite.product_id) {
                            favoriteProductIds.push(parseInt(favorite.product_id));
                        }
                    });
                    if (callback) callback(favoriteProductIds);
                } else {
                    if (callback) callback([]);
                }
            },
            error: function() {
                if (callback) callback([]);
            }
        });
    }
    
    // Show message to user (shared function for both Order Now and Favorite buttons)
    function showLoginMessage(message, type) {
        var $messageDiv = $('#orderMessage');
        if ($messageDiv.length === 0) {
            // Create message div if it doesn't exist
            $messageDiv = $('<div id="orderMessage" style="margin-top: 10px; display: none;"></div>');
            $('.add-to_cart').append($messageDiv);
        }
        $messageDiv.removeClass('alert-success alert-danger alert-warning');
        $messageDiv.addClass('alert alert-' + (type || 'info'));
        $messageDiv.text(message).fadeIn();
        
        if (type === 'success') {
            setTimeout(function() {
                $messageDiv.fadeOut();
            }, 3000);
        }
    }
    
    // Initialize favorite buttons
    function initFavouriteButtons() {
        if (!isUserLoggedIn()) {
            // Show message and redirect if user not logged in
            $('.favourite-btn').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                showLoginMessage(<?php echo json_encode(t('please_login_to_place_order')); ?>, 'warning');
                // Get current page URL with query parameters
                var currentUrl = window.location.href;
                var returnUrl = encodeURIComponent(currentUrl);
                setTimeout(function() {
                    window.location.href = 'login.php?return_url=' + returnUrl;
                }, 2000);
            });
            return;
        }
        
        var userId = getUserId();
        if (!userId) {
            $('.favourite-btn').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                showLoginMessage(<?php echo json_encode(t('please_login_to_place_order')); ?>, 'warning');
                // Get current page URL with query parameters
                var currentUrl = window.location.href;
                var returnUrl = encodeURIComponent(currentUrl);
                setTimeout(function() {
                    window.location.href = 'login.php?return_url=' + returnUrl;
                }, 2000);
            });
            return;
        }
        
        // Load favorite states from API
        loadFavoriteStates(userId, function(favoriteProductIds) {
            // Mark button as active if product is favorited
            $('.favourite-btn').each(function() {
                var $btn = $(this);
                var productId = parseInt($btn.data('product-id'));
                if (favoriteProductIds.indexOf(productId) !== -1) {
                    $btn.addClass('active');
                }
            });
        });
        
        // Handle favorite button clicks
        $('.favourite-btn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var $btn = $(this);
            var productId = $btn.data('product-id');
            var userId = getUserId();
            
            if (!userId) {
                showLoginMessage(<?php echo json_encode(t('please_login_to_place_order')); ?>, 'warning');
                // Get current page URL with query parameters
                var currentUrl = window.location.href;
                var returnUrl = encodeURIComponent(currentUrl);
                setTimeout(function() {
                    window.location.href = 'login.php?return_url=' + returnUrl;
                }, 2000);
                return;
            }
            
            if ($btn.hasClass('loading')) {
                return; // Already processing
            }
            
            // Toggle visual state immediately
            $btn.toggleClass('active');
            $btn.addClass('loading');
            
            // Prepare form data
            var formData = new FormData();
            formData.append('product_id', productId);
            formData.append('client_id', userId);
            
            // Call API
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
                        // Update button state based on message
                        if (response.message.includes('removed')) {
                            $btn.removeClass('active');
                        } else {
                            $btn.addClass('active');
                        }
                    }
                },
                error: function(xhr, status, error) {
                    $btn.removeClass('loading');
                    // Revert toggle on error
                    $btn.toggleClass('active');
                    
                    // Try to parse error response
                    var errorMsg = 'Failed to update favorite. Please try again.';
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
                    console.error('Favorite error:', errorMsg);
                    showLoginMessage(errorMsg, 'danger');
                }
            });
        });
    }
    
    // Initialize on page load
    $(document).ready(function() {
        initFavouriteButtons();
    });
    
})(jQuery);
</script>
