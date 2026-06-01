<?php include 'header.php'; ?>

    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="category_products"><?php echo t('category_products'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="product"><?php echo t('product'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Shop Main Area Start Here -->
    <div class="shop-main-area">
        <div class="container container-default custom-area">
            <div class="row flex-row-reverse">
                <div class="col-12 col-custom widget-mt">
                    <?php
                    // Get parent id safely (avoid SQL injection by forcing it to integer)
                    $parent_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                    
                    // Get category's parent_id to check if edit should be shown
                    $category_parent_id = null;
                    if ($parent_id > 0) {
                        $cat_sql = "SELECT parent_id FROM categories WHERE id = $parent_id LIMIT 1";
                        $cat_result = mysqli_query($conn, $cat_sql);
                        if ($cat_result && mysqli_num_rows($cat_result) > 0) {
                            $cat_row = mysqli_fetch_assoc($cat_result);
                            $category_parent_id = $cat_row['parent_id'];
                        }
                    }
                    
                    ?>
                    <!-- Shop Wrapper Start -->
                    <div class="row shop_wrapper grid_4">
                        
                        <?php
                        // Fetch all products with category's parent_id
                        $sql = "SELECT p.*, c.parent_id as category_parent_id 
                                FROM products p 
                                LEFT JOIN categories c ON p.category_id = c.id 
                                WHERE p.category_id = $parent_id 
                                ORDER BY p.name ASC";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($category = mysqli_fetch_assoc($result)) {
                                ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-6 col-custom product-area">
                                    <div class="product-item">
                                        <div class="single-product position-relative mr-0 ml-0">
                                            <div class="product-image">
                                                <a class="d-block" href="product-details.php?id=<?php echo $category['id']; ?>">
                                                    <img src="<?php echo  IMG. $category['main_image']; ?>" alt="" class="product-image-1 w-100">
                                                    <!-- <img src="<?php echo  IMG. $category['image2']; ?>" alt="" class="product-image-2 position-absolute w-100"> -->
                                                </a>
                                                <?php 
                                                // Show edit button only if category's parent_id is 2 or 5
                                                $show_edit = ($category['category_parent_id'] == 2 || $category['category_parent_id'] == 5);
                                                if ($show_edit): 
                                                ?>
                                                <button type="button" class="edit-product-btn position-absolute" data-product-id="<?php echo $category['id']; ?>" data-product-name="<?php echo htmlspecialchars($category['name'], ENT_QUOTES); ?>" data-product-options="<?php echo htmlspecialchars($category['options'] ?? '[]', ENT_QUOTES); ?>" data-category-parent-id="<?php echo $category['category_parent_id']; ?>" title="<?php echo t('edit_product'); ?>" style="top: 10px; left: 10px; background: rgba(255,255,255,0.9); border: none; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10; transition: all 0.3s; display: none;">
                                                    <i class="fa fa-edit" style="font-size: 18px; color: #666;"></i>
                                                </button>
                                                <?php endif; ?>
                                                <button type="button" class="favourite-btn position-absolute" data-product-id="<?php echo $category['id']; ?>" title="<?php echo t('add_to_favourites'); ?>" style="top: 10px; right: 10px; background: rgba(255,255,255,0.9); border: none; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10; transition: all 0.3s;">
                                                    <i class="fa fa-heart-o" style="font-size: 18px; color: #666;"></i>
                                                </button>
                                            </div>
                                            <div class="product-content">
                                                <div class="product-title">
                                                    <h4 class="title-2">
                                                        <a href="product-details.php?id=<?php echo $category['id']; ?>">
                                                            <?php echo htmlspecialchars($category['name']); ?>
                                                        </a>
                                                    </h4>
                                                </div>
                                                <!-- <div class="product-rating">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div> -->
                                                <?php if (!empty($category['price'])) { ?>
                                                <div class="price-box">
                                                    <span class="regular-price">JD<?php echo number_format($category['price'], 2); ?></span>
                                                   
                                                </div>
                                                <?php } ?>
                                                <!-- <a href="cart.php?cat=<?php echo $category['id']; ?>" class="btn product-cart">Add to Cart</a> -->
                                            </div>
                                            <div class="product-content-listview">
                                                <div class="product-title">
                                                    <h4 class="title-2">
                                                        <a href="product-details.php?id=<?php echo $category['id']; ?>">
                                                            <?php echo htmlspecialchars($category['name']); ?>
                                                        </a>
                                                    </h4>
                                                </div>
                                               
                                                <?php if (!empty($category['price'])) { ?>
                                                <div class="price-box">
                                                    <span class="regular-price">JD<?php echo number_format($category['price'], 2); ?></span>
                                                   
                                                </div>
                                                <?php } ?>
                                                <?php //if (!empty($category['description'])) { ?>
                                                <!-- <p class="desc-content"><?php echo htmlspecialchars($category['description']); ?></p> -->
                                                <?php //} ?>
                                                <div class="button-listview">
                                                    <!-- <a href="cart.php?cat=<?php echo $category['id']; ?>" class="btn product-cart button-icon flosun-button dark-btn">
                                                        <span>Add to Cart</span>
                                                    </a> -->
                                                    <a class="list-icon" href="compare.php?cat=<?php echo $category['id']; ?>">
                                                        <i class="lnr lnr-sync"></i>
                                                    </a>
                                                    <a class="list-icon" href="wishlist.php?cat=<?php echo $category['id']; ?>">
                                                        <i class="lnr lnr-heart"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo "<p data-translate=\"no_categories\">" . t('no_categories') . "</p>";
                        }
                        ?>

                        
                    </div>
                    <!-- Shop Wrapper End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Main Area End Here -->
     
<style>
/* Make Product Images Square - Same as Best Seller and Weekly Offer */
.shop-main-area .product-image {
    position: relative;
    width: 100%;
    padding-bottom: 100%; /* Creates square aspect ratio */
    overflow: hidden;
    display: block;
}

.shop-main-area .product-image a {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: block;
}

.shop-main-area .product-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}

/* Ensure favorite button is positioned correctly on square images */
.shop-main-area .product-image .favourite-btn {
    position: absolute;
    z-index: 10;
}

/* Edit button styling */
.shop-main-area .product-image .edit-product-btn {
    position: absolute;
    z-index: 10;
}

.edit-product-btn {
    opacity: 0;
    transition: opacity 0.3s, transform 0.3s;
}

.single-product:hover .edit-product-btn,
.product-item:hover .edit-product-btn {
    opacity: 1;
}

.edit-product-btn:hover {
    transform: scale(1.1);
    background: rgba(255,255,255,1) !important;
}

.edit-product-btn.loading {
    pointer-events: none;
    opacity: 0.6;
}

/* Payment Modal Styles */
.payment-modal {
    display: none;
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
    align-items: center;
    justify-content: center;
}

.payment-modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 0;
    border: none;
    animation: modalFadeIn 0.3s ease;
}

@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.payment-modal-btn:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

#saveProductBtn:hover {
    box-shadow: 0 6px 16px rgba(76, 175, 80, 0.4) !important;
}

#saveProductBtn:disabled {
    opacity: 0.6;
    cursor: not-allowed !important;
    transform: none !important;
}
</style>

<!-- Material Icons CSS -->
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/material-design-icons/3.0.1/iconfont/material-icons.min.css'>
     
<!-- Edit Product Modal -->
<div id="editProductModal" class="payment-modal" style="display: none;">
    <div class="payment-modal-content" style="max-width: 700px; width: 90%; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
        <div class="payment-modal-header" style="background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color: #fff; padding: 20px; text-align: center; font-size: 20px; font-weight: 600; position: relative;">
            <span style="position: absolute; left: 20px; cursor: pointer; font-size: 24px;" id="closeEditProductModal">&times;</span>
            <div id="editProductModalTitle" data-translate="edit_product"><?php echo t('edit_product'); ?></div>
        </div>
        <div class="create-order-modal-body" style="padding: 24px; background: #fff;">
            <form id="editProductForm">
                <input type="hidden" id="edit_product_id" name="product_id">
                
                <!-- Name Field -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" for="edit_product_name" data-translate="name"><?php echo t('name'); ?></label>
                    <div style="position: relative;">
                        <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px; z-index: 1; pointer-events: none;">edit</i>
                        <input type="text" id="edit_product_name" name="name" data-translate-placeholder="name" placeholder="<?php echo t('name'); ?>" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;" required autocomplete="off" autocorrect="off">
                    </div>
                </div>
                
                <!-- Quantity Field -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" for="edit_product_quantity" data-translate="quantity"><?php echo t('quantity'); ?></label>
                    <div style="position: relative;">
                        <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px; z-index: 1; pointer-events: none;">inventory_2</i>
                        <input type="number" id="edit_product_quantity" name="quantity" min="0" step="1" data-translate-placeholder="quantity" placeholder="<?php echo t('quantity'); ?>" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;" required autocomplete="off" autocorrect="off">
                    </div>
                </div>
                
                <div id="editProductError" style="color: #f44336; font-size: 13px; margin-top: 16px; padding: 12px; background: #ffebee; border-radius: 8px; border-left: 4px solid #f44336; display: none;"></div>
            </form>
        </div>
        <div class="payment-modal-footer" style="display: flex; gap: 12px; padding: 20px 24px; background: #f5f5f5; border-top: 1px solid #e8e8e8;">
            <button type="button" id="cancelEditProductBtn" class="payment-modal-btn" style="flex: 1; background: #f5f5f5; color: #333; border: 2px solid #e0e0e0; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 500; cursor: pointer;" data-translate="cancel"><?php echo t('cancel'); ?></button>
            <button type="button" id="saveProductBtn" class="payment-modal-btn" style="flex: 1; background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color: #fff; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);" data-translate="save"><?php echo t('save'); ?></button>
        </div>
    </div>
</div>
     
<?php include 'footer.php'; ?>

<style>
.favourite-btn {
    opacity: 0;
    transition: opacity 0.3s, transform 0.3s;
}
.single-product:hover .favourite-btn,
.product-item:hover .favourite-btn {
    opacity: 1;
}
.favourite-btn.active {
    opacity: 1 !important; /* Always visible when active */
}
.favourite-btn:hover {
    transform: scale(1.1);
    background: rgba(255,255,255,1) !important;
}
.favourite-btn.active i.fa-heart-o:before {
    content: "\f004";
}
.favourite-btn.active i {
    color: #dc3545 !important;
}
.favourite-btn.loading {
    pointer-events: none;
    opacity: 0.6;
}
</style>

<script>
(function($) {
    'use strict';
    
    // Get API base path from PHP (via config.php)
    const API_BASE = "<?php echo API_BASE; ?>";
    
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
    
    // Get user data from localStorage
    function getUserData() {
        try {
            var userDataStr = localStorage.getItem('user_data');
            if (userDataStr) {
                return JSON.parse(userDataStr);
            }
        } catch (e) {
            return null;
        }
        return null;
    }
    
    // Check if user can edit product - only admin (user_type_id = 1) can edit
    function canUserEditProduct(categoryParentId) {
        var userData = getUserData();
        if (!userData) {
            return false;
        }
        
        var userTypeId = parseInt(userData.user_type_id) || 0;
        
        // Only admin (user_type_id = 1) can edit products
        return userTypeId === 1;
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
    
    // Initialize favorite buttons - visible for everyone
    function initFavouriteButtons() {
        // Show favorite buttons for everyone (logged in or not)
        $('.favourite-btn').show();
        
        // Only load favorite states if user is logged in
        if (!isUserLoggedIn()) {
            return;
        }
        
        var userId = getUserId();
        if (!userId) {
            return;
        }
        
        // Load favorite states from API for logged-in users
        loadFavoriteStates(userId, function(favoriteProductIds) {
            // Mark buttons as active for favorited products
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
                alert('Please login to add favorites.');
                window.location.href = 'login.php';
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
                        // Update icon based on message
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
                }
            });
        });
    }
    
    // Initialize on page load
    $(document).ready(function() {
        initFavouriteButtons();
        initEditButtonVisibility();
        initEditProductButtons();
    });
    
    // Initialize edit button visibility based on user permissions
    function initEditButtonVisibility() {
        var userData = getUserData();
        if (!userData) {
            // Hide all edit buttons if user not logged in
            $('.edit-product-btn').hide();
            return;
        }
        
        var userTypeId = parseInt(userData.user_type_id) || 0;
        var userJobId = parseInt(userData.job_id) || 0;
        
        // Check each edit button
        $('.edit-product-btn').each(function() {
            var $btn = $(this);
            var categoryParentId = $btn.data('category-parent-id');
            
            if (canUserEditProduct(categoryParentId)) {
                $btn.show();
            } else {
                $btn.hide();
            }
        });
    }
    
    // Initialize edit product buttons
    function initEditProductButtons() {
        $('.edit-product-btn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var $btn = $(this);
            var productId = $btn.data('product-id');
            
            // Clear any previous errors
            $('#editProductError').hide();
            
            // Show loading state
            $('#edit_product_name').val('Loading...');
            $('#edit_product_quantity').val('Loading...');
            $('#editProductModal').css('display', 'flex');
            
            // Fetch product data from API to get accurate options
            var formData = new FormData();
            formData.append('product_id', productId);
            
            $.ajax({
                url: API_BASE + 'product_fetch_api.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data && response.data.length > 0) {
                        var product = response.data[0];
                        // Get quantity from qty column (not from options JSON)
                        var quantity = parseInt(product.qty) || 0;
                        
                        // Populate modal
                        $('#edit_product_id').val(productId);
                        $('#edit_product_name').val(product.name || '');
                        $('#edit_product_quantity').val(quantity);
                    } else {
                        $('#editProductError').text('Failed to load product data.').show();
                    }
                },
                error: function() {
                    $('#editProductError').text('Failed to load product data.').show();
                }
            });
        });
        
        // Handle save button
        $('#saveProductBtn').on('click', function() {
            var $btn = $(this);
            var productId = $('#edit_product_id').val();
            var productName = $('#edit_product_name').val().trim();
            var quantity = parseInt($('#edit_product_quantity').val()) || 0;
            
            if (!productName) {
                alert(getTranslation('name') + ' ' + getTranslation('is_required'));
                return;
            }
            
            if ($btn.hasClass('loading')) {
                return;
            }
            
            $btn.addClass('loading').prop('disabled', true);
            
            // Fetch current product to get existing options
            var formData = new FormData();
            formData.append('product_id', productId);
            
            $.ajax({
                url: API_BASE + 'product_fetch_api.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data && response.data.length > 0) {
                        var product = response.data[0];
                        var currentOptions = [];
                        
                        // Parse current options
                        try {
                            var optionsStr = product.options || '[]';
                            if (typeof optionsStr === 'string') {
                                var raw = optionsStr.trim().replace(/^["']|["']$/g, '');
                                var fixed = raw.replace(/(\w+)\s*:/g, '"$1":');
                                fixed = fixed.replace(/:\s*([^,"\{\}\[\]]+)/g, function(match, val) {
                                    val = val.trim();
                                    if (isNaN(val) && val !== 'true' && val !== 'false' && val !== 'null') {
                                        return ': "' + val + '"';
                                    }
                                    return match;
                                });
                                currentOptions = JSON.parse(fixed);
                                if (!Array.isArray(currentOptions)) {
                                    currentOptions = [];
                                }
                            } else {
                                currentOptions = optionsStr;
                            }
                        } catch (e) {
                            console.error('Error parsing current options:', e);
                            currentOptions = [];
                        }
                        
                        // Update quantity using qty column (not in options JSON)
                        // Quantity is now stored in the qty column of the products table
                        
                        // Prepare update data
                        var updateFormData = new FormData();
                        updateFormData.append('product_id', productId);
                        updateFormData.append('name', productName);
                        updateFormData.append('qty', quantity);
                        
                        // Update product
                        $.ajax({
                            url: API_BASE + 'product_update_api.php',
                            type: 'POST',
                            data: updateFormData,
                            processData: false,
                            contentType: false,
                            dataType: 'json',
                            success: function(updateResponse) {
                                $btn.removeClass('loading').prop('disabled', false);
                                
                                if (updateResponse.status === 'success') {
                                    $('#editProductModal').css('display', 'none');
                                    // Reload page to show updated data
                                    location.reload();
                                } else {
                                    $('#editProductError').text(updateResponse.message || 'Failed to update product.').show();
                                }
                            },
                            error: function(xhr, status, error) {
                                $btn.removeClass('loading').prop('disabled', false);
                                
                                var errorMsg = 'Failed to update product. Please try again.';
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
                                $('#editProductError').text(errorMsg).show();
                            }
                        });
                    } else {
                        $btn.removeClass('loading').prop('disabled', false);
                        $('#editProductError').text('Failed to fetch product data.').show();
                    }
                },
                error: function() {
                    $btn.removeClass('loading').prop('disabled', false);
                    $('#editProductError').text('Failed to fetch product data.').show();
                }
            });
        });
        
        // Handle close button
        $('#closeEditProductModal').on('click', function() {
            $('#editProductModal').css('display', 'none');
        });
        
        // Handle cancel button
        $('#cancelEditProductBtn').on('click', function() {
            $('#editProductModal').css('display', 'none');
        });
        
        // Close modal when clicking outside
        $('#editProductModal').on('click', function(e) {
            if ($(e.target).is('#editProductModal')) {
                $('#editProductModal').css('display', 'none');
            }
        });
    }
    
    // Helper function to get translation (if available)
    function getTranslation(key) {
        // Try to use the global TranslationSystem if available
        if (typeof window !== 'undefined' && window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
            var currentLang = window.TranslationSystem.getCurrentLang ? window.TranslationSystem.getCurrentLang() : 'en';
            return window.TranslationSystem.translate(key, currentLang);
        }
        // Fallback to translations object if available
        if (typeof translations !== 'undefined') {
            var currentLang = (typeof window !== 'undefined' && window.TranslationSystem && window.TranslationSystem.getCurrentLang) ? window.TranslationSystem.getCurrentLang() : 'en';
            if (translations[currentLang] && translations[currentLang][key]) {
                return translations[currentLang][key];
            }
            if (translations.en && translations.en[key]) {
                return translations.en[key];
            }
        }
        return key;
    }
    
})(jQuery);
</script>