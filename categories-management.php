<?php 
include 'header.php';
?>

<!-- Leaflet + Places (farms product location picker — same stack as chat order map) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAO3b4WrG-2FolonlpDqo1YNk2a2Xml1VA&libraries=places&language=ar&region=JO"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="categories_management"><?php echo t('categories_management') ?: 'Categories Management'; ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="categories_management"><?php echo t('categories_management') ?: 'Categories Management'; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    
    <!-- Categories Management Area Start Here -->
    <div class="categories-management-area section-space-top">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Back Button (shown when viewing subcategories or products) -->
                    <div id="backToMainCategories" style="display: none; margin-bottom: 20px;">
                        <button class="btn-back" onclick="handleBackNavigation()" style="background: #075e54; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-size: 14px;">
                            <i class="fa fa-arrow-left" style="margin-right: 8px;"></i>
                            <span data-translate="back"><?php echo t('back') ?: 'Back'; ?></span>
                        </button>
                    </div>
                    
                    <!-- Add Category Button (main categories and subcategories) -->
                    <div id="addCategoryBtnContainer" style="display: block; margin-bottom: 20px; text-align: right;">
                        <button class="btn-add-category" onclick="openAddCategoryModal()" style="background: #4caf50; color: #fff; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600;">
                            <i class="fa fa-plus" style="margin-right: 8px;"></i>
                            <span data-translate="add_category"><?php echo t('add_category') ?: 'Add Category'; ?></span>
                        </button>
                    </div>
                    
                    <!-- Add Product Button (only for products view) -->
                    <div id="addProductBtnContainer" style="display: none; margin-bottom: 20px; text-align: right;">
                        <button class="btn-add-product" onclick="openAddProductModal()" style="background: #4caf50; color: #fff; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600;">
                            <i class="fa fa-plus" style="margin-right: 8px;"></i>
                            <span data-translate="add_product"><?php echo t('add_product') ?: 'Add Product'; ?></span>
                        </button>
                    </div>
                    
                    <!-- Category Name Header (shown when viewing products) -->
                    <div id="categoryNameHeader" style="display: none; margin-bottom: 20px;">
                        <h4 style="font-size: 20px; font-weight: 600; color: #333; margin: 0;" id="currentCategoryName"></h4>
                    </div>
                    
                    <!-- Main Categories Grid -->
                    <div id="mainCategoriesContainer" class="categories-grid main-categories">
                        <!-- Categories will be loaded here -->
                    </div>
                    
                    <!-- Subcategories Grid -->
                    <div id="subCategoriesContainer" class="categories-grid sub-categories" style="display: none;">
                        <!-- Subcategories will be loaded here -->
                    </div>
                    
                    <!-- Products Grid -->
                    <div id="productsContainer" class="products-grid" style="display: none;">
                        <!-- Products will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Categories Management Area End Here -->

    <!-- Add/Edit Category Modal -->
    <div id="categoryModal" class="category-modal" style="display: none;">
        <div class="category-modal-overlay" onclick="closeCategoryModal()"></div>
        <div class="category-modal-content">
            <div class="category-modal-header">
                <h3 id="categoryModalTitle" data-translate="add_category"><?php echo t('add_category') ?: 'Add Category'; ?></h3>
                <button class="category-modal-close" onclick="closeCategoryModal()">&times;</button>
            </div>
            <div class="category-modal-body">
                <form id="categoryForm">
                    <input type="hidden" id="categoryId" name="category_id" value="">
                    <input type="hidden" id="parentCategoryId" name="parent_id" value="">
                    
                    <div class="form-group">
                        <label data-translate="category_name"><?php echo t('category_name') ?: 'Category Name'; ?></label>
                        <input type="text" id="categoryName" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" autocomplete="off" autocorrect="off">
                    </div>
                    
                    <div class="form-group">
                        <label data-translate="category_image"><?php echo t('category_image') ?: 'Category Image'; ?></label>
                        <input type="file" id="categoryImage" name="image" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        <div id="categoryImagePreview" style="margin-top: 10px; text-align: center;"></div>
                    </div>
                    
                    <div id="categoryError" style="color: #f44336; margin-top: 10px; display: none;"></div>
                    
                    <div class="category-modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeCategoryModal()" data-translate="cancel"><?php echo t('cancel'); ?></button>
                        <button type="submit" class="btn-submit" data-translate="save"><?php echo t('save') ?: 'Save'; ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteCategoryModal" class="category-modal" style="display: none;">
        <div class="category-modal-overlay" onclick="closeDeleteModal()"></div>
        <div class="category-modal-content" style="max-width: 400px;">
            <div class="category-modal-header">
                <h3 data-translate="delete_category"><?php echo t('delete_category') ?: 'Delete Category'; ?></h3>
                <button class="category-modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="category-modal-body">
                <p data-translate="delete_category_confirm"><?php echo t('delete_category_confirm') ?: 'Are you sure you want to delete this category? This action cannot be undone.'; ?></p>
                <div id="deleteCategoryError" style="color: #f44336; margin-top: 10px; display: none;"></div>
                <div class="category-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeDeleteModal()" data-translate="cancel"><?php echo t('cancel'); ?></button>
                    <button type="button" class="btn-delete" onclick="confirmDeleteCategory()" data-translate="delete"><?php echo t('delete') ?: 'Delete'; ?></button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add/Edit Product Modal -->
    <div id="productModal" class="category-modal" style="display: none;">
        <div class="category-modal-overlay" onclick="closeProductModal()"></div>
        <div class="category-modal-content product-modal-content">
            <div class="category-modal-header product-modal-header">
                <h3 id="productModalTitle" data-translate="add_product"><?php echo t('add_product') ?: 'Add Product'; ?></h3>
                <button class="category-modal-close" onclick="closeProductModal()">&times;</button>
            </div>
            <div class="category-modal-body product-modal-body">
                <form id="productForm">
                    <input type="hidden" id="productId" name="product_id" value="">
                    <input type="hidden" id="productCategoryId" name="category_id" value="">
                    
                    <div class="product-main-image">
                        <div class="product-main-image-box" id="productMainImageBox">
                            <span class="product-main-image-text"><?php echo t('add_main_image') ?: 'Add main image'; ?></span>
                            <div id="productMainImagePreview" class="product-main-image-preview"></div>
                        </div>
                        <input type="file" id="productMainImage" name="main_image" accept="image/*" style="display: none;">
                    </div>
                    
                    <div class="product-gallery-row">
                        <div class="product-gallery-title">
                            <span><?php echo t('add_images') ?: 'Add Images'; ?></span>
                            <label for="productGalleryImages" class="product-gallery-btn">
                                <i class="fa fa-image"></i>
                            </label>
                        </div>
                        <div class="product-gallery-title product-gallery-right">
                            <?php echo t('gallery_images') ?: 'Gallery Images'; ?>
                        </div>
                    </div>
                    
                    <input type="file" id="productGalleryImages" name="additional_images[]" accept="image/*" multiple style="display: none;">
                    <div id="productGalleryPreview" class="product-gallery-preview">
                        <div class="product-gallery-empty"><?php echo t('no_images_yet') ?: 'No images yet'; ?></div>
                    </div>
                    
                    <div class="form-group product-form-group">
                        <label data-translate="product_name"><?php echo t('product_name') ?: 'Product Name'; ?></label>
                        <input type="text" id="productName" name="name" required autocomplete="off" autocorrect="off">
                    </div>
                    
                    <div class="form-group product-form-group">
                        <label data-translate="price_jod"><?php echo t('price_jod') ?: 'Price (JOD)'; ?></label>
                        <input type="number" id="productPrice" name="price" step="0.01" min="0" required autocomplete="off" autocorrect="off">
                    </div>
                    
                    <div class="form-group product-form-group">
                        <label data-translate="description"><?php echo t('description') ?: 'Description'; ?></label>
                        <textarea id="productDescription" name="description" rows="4" autocomplete="off" autocorrect="off"></textarea>
                    </div>

                    <!-- Farms (category id = 3): optional map — add product only (shown via JS) -->
                    <div id="productFarmLocationSection" class="product-farm-location" style="display: none;">
                        <input type="hidden" id="productLatitude" value="">
                        <input type="hidden" id="productLongitude" value="">
                        <div class="form-group product-form-group" style="margin-bottom: 8px;">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;"><?php echo t('address') ?: 'Address'; ?></label>
                            <div style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                                <button type="button" id="productFarmUseLocationBtn" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #e3f2fd; color: #1976d2; border: 1px solid #90caf9; border-radius: 8px; font-size: 13px; cursor: pointer;">
                                    <i class="fa fa-map-marker"></i>
                                    <span data-translate="use_my_location"><?php echo t('use_my_location') ?: 'Use my location'; ?></span>
                                </button>
                                <span style="font-size: 12px; color: #666;" data-translate="or_pick_on_map"><?php echo t('or_pick_on_map') ?: 'or pick on map (optional)'; ?></span>
                            </div>
                        </div>
                        <div class="form-group product-form-group" style="margin-bottom: 0;">
                            <label style="display: block; margin-bottom: 6px; font-size: 13px; color: #666; font-weight: 500;" data-translate="set_location_on_map"><?php echo t('set_location_on_map') ?: 'Set location on map (optional)'; ?></label>
                            <div id="productFarmLocationMap" style="width: 100%; height: 200px; border: 1px solid #e0e0e0; border-radius: 8px; background: #f5f5f5;"></div>
                        </div>
                    </div>

                    <div class="product-variants">
                        <div class="product-variants-title" data-translate="choose_variant_type">
                            <?php echo t('choose_variant_type') ?: 'Choose variant type'; ?>:
                        </div>
                        <div class="product-variants-types">
                            <label class="variant-type-option">
                                <input type="radio" name="variant_type" value="colors">
                                <span data-translate="colors"><?php echo t('colors') ?: 'Colors'; ?></span>
                            </label>
                            <label class="variant-type-option">
                                <input type="radio" name="variant_type" value="quantity">
                                <span data-translate="setup_quantity"><?php echo t('setup_quantity') ?: 'Setup/Quantity'; ?></span>
                            </label>
                            <label class="variant-type-option">
                                <input type="radio" name="variant_type" value="periods">
                                <span data-translate="periods"><?php echo t('periods') ?: 'Periods'; ?></span>
                            </label>
                            <label class="variant-type-option">
                                <input type="radio" name="variant_type" value="sizes">
                                <span data-translate="sizes"><?php echo t('sizes') ?: 'Sizes'; ?></span>
                            </label>
                        </div>

                        <div id="variantRowsContainer" class="variant-rows" style="display: none;"></div>
                        <button type="button" id="addVariantRowBtn" class="variant-add-btn" style="display: none;">
                            <i class="fa fa-plus"></i>
                            <span data-translate="add_option"><?php echo t('add_option') ?: 'Add Option'; ?></span>
                        </button>
                    </div>

                    <div id="productQtyFieldWrap" class="form-group product-form-group" style="display: none;">
                        <label data-translate="quantity"><?php echo t('quantity') ?: 'Quantity'; ?></label>
                        <input type="number" id="productQty" name="qty" min="0" step="1" value="0" autocomplete="off" autocorrect="off">
                    </div>

                    <div class="product-video-field">
                        <label data-translate="product_video_optional"><?php echo t('product_video_optional') ?: 'Product video (optional)'; ?></label>
                        <input type="file" id="productVideo" name="video" accept="video/*">
                    </div>

                    <div class="product-flags">
                        <label class="flag-option">
                            <input type="checkbox" id="productBestSeller" name="is_best_seller" value="1">
                            <span data-translate="best_seller"><?php echo t('best_seller') ?: 'Best Seller'; ?></span>
                        </label>
                        <label class="flag-option">
                            <input type="checkbox" id="productWeeklyOffer" name="is_weekly_offer" value="1">
                            <span data-translate="weekly_offer"><?php echo t('weekly_offer') ?: 'Weekly Offer'; ?></span>
                        </label>
                    </div>
                    
                    <div id="productError" style="color: #f44336; margin-top: 10px; display: none;"></div>
                    
                    <div class="category-modal-footer product-modal-footer">
                        <button type="submit" class="btn-submit product-save-btn" data-translate="save"><?php echo t('save') ?: 'Save'; ?></button>
                        <button type="button" class="btn-cancel product-cancel-btn" onclick="closeProductModal()" data-translate="cancel"><?php echo t('cancel'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Delete Product Confirmation Modal -->
    <div id="deleteProductModal" class="category-modal" style="display: none;">
        <div class="category-modal-overlay" onclick="closeDeleteProductModal()"></div>
        <div class="category-modal-content" style="max-width: 400px;">
            <div class="category-modal-header">
                <h3 data-translate="delete_product"><?php echo t('delete_product') ?: 'Delete Product'; ?></h3>
                <button class="category-modal-close" onclick="closeDeleteProductModal()">&times;</button>
            </div>
            <div class="category-modal-body">
                <p data-translate="delete_product_confirm"><?php echo t('delete_product_confirm') ?: 'Are you sure you want to delete this product? This action cannot be undone.'; ?></p>
                <div id="deleteProductError" style="color: #f44336; margin-top: 10px; display: none;"></div>
                <div class="category-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeDeleteProductModal()" data-translate="cancel"><?php echo t('cancel'); ?></button>
                    <button type="button" class="btn-delete" onclick="confirmDeleteProduct()" data-translate="delete"><?php echo t('delete') ?: 'Delete'; ?></button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notification Modal -->
    <div id="notificationModal" class="category-modal" style="display: none;">
        <div class="category-modal-overlay" onclick="closeNotificationModal()"></div>
        <div class="category-modal-content" style="max-width: 500px;">
            <div class="category-modal-header">
                <h3 data-translate="send_notification"><?php echo t('send_notification') ?: 'Send Notification'; ?></h3>
                <button class="category-modal-close" onclick="closeNotificationModal()">&times;</button>
            </div>
            <div class="category-modal-body">
                <div id="notificationImagePreview" style="text-align: center; margin-bottom: 20px;">
                    <img id="notificationImage" src="" alt="" style="max-width: 200px; max-height: 200px; border-radius: 8px; display: none;">
                </div>
                
                <div class="form-group">
                    <label data-translate="notification_title"><?php echo t('notification_title') ?: 'Title'; ?></label>
                    <input type="text" id="notificationTitle" name="title" placeholder="Enter notification title..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" autocomplete="off" autocorrect="off">
                </div>
                
                <div class="form-group" style="margin-top: 15px;">
                    <label data-translate="notification_body"><?php echo t('notification_body') ?: 'Body/Description'; ?></label>
                    <textarea id="notificationBody" name="description" placeholder="Enter notification message..." rows="4" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; resize: vertical;" autocomplete="off" autocorrect="off"></textarea>
                </div>
                
                <input type="hidden" id="notificationCategoryId" value="">
                <input type="hidden" id="notificationProductId" value="">
                
                <div id="notificationError" style="color: #f44336; margin-top: 10px; display: none;"></div>
                
                <div class="category-modal-footer" style="margin-top: 20px;">
                    <button type="button" class="btn-cancel" onclick="closeNotificationModal()" data-translate="cancel"><?php echo t('cancel'); ?></button>
                    <button type="button" id="sendNotificationBtn" class="btn-save" data-translate="send"><?php echo t('send') ?: 'Send'; ?></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="toast-container"></div>

<?php include 'footer.php'; ?>

<style>
    .categories-management-area {
        min-height: 60vh;
        padding-bottom: 80px;
    }
    
    .categories-grid {
        display: grid;
        gap: 20px;
        margin-top: 20px;
    }
    
    .categories-grid.main-categories {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .categories-grid.sub-categories {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .product-card {
        background: #fff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        position: relative;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .product-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 10px;
    }
    
    .product-action-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .product-action-btn.edit {
        background: #4caf50;
        color: #fff;
    }
    
    .product-action-btn.edit:hover {
        background: #45a049;
    }
    
    .product-action-btn.delete {
        background: #f44336;
        color: #fff;
    }
    
    .product-action-btn.delete:hover {
        background: #da190b;
    }

    .product-action-btn.sort {
        background: #ff9800;
        color: #fff;
    }

    .product-action-btn.sort:hover {
        background: #f57c00;
    }
    
    .product-action-btn.notification {
        background: #2196f3;
        color: #fff;
    }
    
    .product-action-btn.notification:hover {
        background: #1976d2;
    }
    
    .product-action-btn.notification.no-notification {
        background: #9e9e9e;
    }
    
    .product-action-btn.notification.no-notification:hover {
        background: #757575;
    }
    
    .product-modal-content {
        max-width: 640px;
        width: 92%;
        border-radius: 16px;
        overflow: hidden;
    }
    
    .product-modal-header {
        background: #7a9a49;
        color: #fff;
        padding: 16px 20px;
    }
    
    .product-modal-header h3 {
        color: #fff;
        font-size: 20px;
        font-weight: 600;
    }
    
    .product-modal-body {
        padding: 20px;
        background: #fff;
        max-height: 80vh;
        overflow-y: auto;
    }

    .product-variants {
        margin-top: 8px;
        border-top: 1px solid #eee;
        padding-top: 12px;
    }

    .product-variants-title {
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .product-variants-types {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 16px;
        margin-bottom: 12px;
    }

    .variant-type-option {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #444;
    }

    .variant-rows {
        display: grid;
        gap: 10px;
        margin-bottom: 10px;
    }

    .variant-row {
        display: grid;
        grid-template-columns: 36px 1fr 110px 32px;
        gap: 10px;
        align-items: center;
        background: #fafafa;
        border: 1px solid #e6e6e6;
        border-radius: 10px;
        padding: 10px;
    }

    .variant-row.no-color {
        grid-template-columns: 1fr 110px 32px;
    }

    .variant-row input[type="color"] {
        width: 32px;
        height: 32px;
        border: none;
        background: transparent;
        padding: 0;
        cursor: pointer;
    }

    .variant-row input[type="text"],
    .variant-row input[type="number"] {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 13px;
    }

    .variant-remove-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        background: #f44336;
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .variant-add-btn {
        background: #7a9a49;
        color: #fff;
        border: none;
        padding: 8px 14px;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
    }

    .product-video-field {
        margin-top: 12px;
        display: grid;
        gap: 8px;
    }

    .product-video-field label {
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    .product-video-field input[type="file"] {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 8px 10px;
        background: #fafafa;
    }

    .product-flags {
        margin-top: 12px;
        display: grid;
        gap: 10px;
    }

    .flag-option {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        color: #444;
        cursor: pointer;
    }
    
    .flag-option input[type="checkbox"] {
        width: 18px;
        height: 18px;
        min-width: 18px;
        min-height: 18px;
        cursor: pointer;
        margin: 0;
        flex-shrink: 0;
        display: block;
        visibility: visible;
        opacity: 1;
        border: 2px solid #ccc;
        border-radius: 3px;
        background: #fff;
        appearance: checkbox;
        -webkit-appearance: checkbox;
        -moz-appearance: checkbox;
    }
    
    .flag-option input[type="checkbox"]:checked {
        background: #4caf50;
        border-color: #4caf50;
    }
    
    .flag-option span {
        user-select: none;
        font-weight: 500;
    }
    
    .product-main-image {
        margin-bottom: 16px;
    }
    
    .product-main-image-box {
        border: 1px solid #e3e3e3;
        border-radius: 16px;
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9b9b9b;
        background: #fafafa;
        position: relative;
        cursor: pointer;
        overflow: hidden;
    }
    
    .product-main-image-text {
        font-size: 15px;
    }
    
    .product-main-image-preview img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 16px;
    }
    
    .product-gallery-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 8px 0 10px;
        color: #7a4d8c;
        font-weight: 600;
    }
    
    .product-gallery-title {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .product-gallery-btn {
        display: inline-flex;
        width: 32px;
        height: 32px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #f1edf4;
        color: #7a4d8c;
        cursor: pointer;
    }
    
    .product-gallery-preview {
        border: 1px solid #e3e3e3;
        border-radius: 16px;
        padding: 14px;
        min-height: 90px;
        background: #fafafa;
        display: grid;
        gap: 10px;
        grid-template-columns: repeat(auto-fill, minmax(70px, 1fr));
        align-items: center;
    }
    
    .product-gallery-empty {
        color: #9b9b9b;
        text-align: center;
        grid-column: 1 / -1;
    }
    
    .product-gallery-preview img {
        width: 100%;
        height: 70px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e3e3e3;
        background: #fff;
    }
    
    .product-form-group label {
        display: block;
        font-weight: 600;
        margin: 16px 0 6px;
        color: #333;
    }
    
    .product-form-group input,
    .product-form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid #e3e3e3;
        background: #fff;
        font-size: 14px;
    }
    
    .product-modal-footer {
        justify-content: space-between;
        gap: 16px;
        margin-top: 24px;
    }
    
    .product-save-btn {
        flex: 1;
        background: #7a9a49;
        color: #fff;
        border-radius: 999px;
    }
    
    .product-cancel-btn {
        flex: 1;
        background: #fff;
        color: #7a4d8c;
        border: 1px solid #b9b2bf;
        border-radius: 999px;
    }
    
    .category-card {
        background: #f5f5f5;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .category-card.main-category {
        background: #f5f5f5;
    }
    
    .category-card.sub-category {
        background: #fff;
        border: 1px solid #e0e0e0;
    }
    
    .category-icon-container {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #e8f5e9;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        overflow: hidden;
    }
    
    .category-icon-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .category-icon-container .fa {
        font-size: 40px;
        color: #4caf50;
    }
    
    .category-name {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
    }
    
    .category-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 10px;
    }
    
    .category-action-btn {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .category-action-btn.edit {
        background: #4caf50;
        color: #fff;
    }
    
    .category-action-btn.edit:hover {
        background: #45a049;
    }
    
    .category-action-btn.delete {
        background: #f44336;
        color: #fff;
    }
    
    .category-action-btn.delete:hover {
        background: #da190b;
    }
    
    .category-action-btn.notification {
        background: #2196f3;
        color: #fff;
    }
    
    .category-action-btn.notification:hover {
        background: #1976d2;
    }
    
    .category-action-btn.notification.no-notification {
        background: #9e9e9e;
    }
    
    .category-action-btn.notification.no-notification:hover {
        background: #757575;
    }
    
    .category-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 3000;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .category-modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
    }
    
    .category-modal-content {
        background: #fff;
        border-radius: 12px;
        max-width: 500px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
        z-index: 3001;
    }
    
    .category-modal-header {
        padding: 20px;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .category-modal-header h3 {
        margin: 0;
        font-size: 20px;
        color: #333;
    }
    
    .category-modal-close {
        background: none;
        border: none;
        font-size: 28px;
        color: #999;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .category-modal-close:hover {
        color: #333;
    }
    
    .category-modal-body {
        padding: 20px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }
    
    .category-modal-footer {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 20px;
    }
    
    .btn-cancel, .btn-submit, .btn-delete {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }
    
    .btn-cancel {
        background: #ccc;
        color: #333;
    }
    
    .btn-submit {
        background: #4caf50;
        color: #fff;
    }
    
    .btn-delete {
        background: #f44336;
        color: #fff;
    }
    
    .btn-back {
        display: inline-flex;
        align-items: center;
    }
    
    @media (max-width: 992px) {
        .categories-grid.main-categories {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .categories-grid.main-categories {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .categories-grid.sub-categories {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }
        
        .category-icon-container {
            width: 60px;
            height: 60px;
        }
        
        .category-icon-container .fa {
            font-size: 30px;
        }
    }
    
    @media (max-width: 480px) {
        .categories-grid.main-categories {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<script>
(function($) {
    'use strict';
    
    const API_BASE = '<?php echo API_BASE; ?>';
    const IMG_BASE = '<?php echo IMG; ?>';
    
    let currentParentId = null;
    let categoryToDelete = null;
    let currentCategoryId = null;
    let currentCategoryName = null;
    let productToDelete = null;
    
    // Check user access - only admin (user_type_id = 1) can access
    function checkUserAccess() {
        const userDataStr = localStorage.getItem('user_data');
        if (!userDataStr) {
            window.location.href = 'login.php';
            return false;
        }
        
        const userData = JSON.parse(userDataStr);
        
        if (userData.user_type_id != 1) {
            window.location.href = 'index.php';
            return false;
        }
        
        return userData;
    }
    
    // Get translation
    function getTranslation(key, fallback) {
        if (window.TranslationSystem && typeof window.TranslationSystem.getTranslation === 'function') {
            return window.TranslationSystem.getTranslation(key, fallback);
        }
        return fallback || key;
    }
    
    // Show toast notification
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        toast.style.cssText = 'position: fixed; bottom: 20px; right: 20px; background: #333; color: #fff; padding: 15px 20px; border-radius: 8px; z-index: 10000; box-shadow: 0 4px 12px rgba(0,0,0,0.15);';
        
        if (type === 'success') {
            toast.style.background = '#4caf50';
        } else if (type === 'error') {
            toast.style.background = '#f44336';
        } else if (type === 'warning') {
            toast.style.background = '#ff9800';
        }
        
        document.getElementById('toastContainer').appendChild(toast);
        
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Load main categories (parent_id = 0)
    function loadMainCategories() {
        $.ajax({
            url: API_BASE + 'category_fetch_api.php',
            type: 'POST',
            data: { parent_id: 0 },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    renderCategories(response.data, 'mainCategoriesContainer', true);
                } else {
                    showToast(getTranslation('error_loading_categories', 'Error loading categories'), 'error');
                }
            },
            error: function() {
                showToast(getTranslation('error_loading_categories', 'Error loading categories'), 'error');
            }
        });
    }
    
    // Load subcategories for a parent category
    function loadSubCategories(parentId) {
        currentParentId = parentId;
        currentCategoryId = null;
        currentCategoryName = null;
        saveCurrentState(); // Save state
        $.ajax({
            url: API_BASE + 'category_fetch_api.php',
            type: 'POST',
            data: { parent_id: parentId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    renderCategories(response.data, 'subCategoriesContainer', false);
                    showSubCategories();
                } else {
                    showToast(getTranslation('error_loading_categories', 'Error loading categories'), 'error');
                }
            },
            error: function() {
                showToast(getTranslation('error_loading_categories', 'Error loading categories'), 'error');
            }
        });
    }
    
    // Get icon class for main category based on name
    function getCategoryIcon(categoryName) {
        const name = categoryName.toLowerCase();
        // Map category names to appropriate icons
        if (name.includes('بلالين') || name.includes('balloon')) {
            return 'fa fa-birthday-cake'; // Party icon for balloons
        } else if (name.includes('حفلات') || name.includes('party') || name.includes('event')) {
            return 'fa fa-calendar'; // Calendar for parties/events
        } else if (name.includes('مزارع') || name.includes('farm')) {
            return 'fa fa-tree'; // Tree for farms
        } else if (name.includes('طباعة') || name.includes('print')) {
            return 'fa fa-print'; // Print icon
        } else if (name.includes('اطفال') || name.includes('طفل') || name.includes('kid') || name.includes('child')) {
            return 'fa fa-child'; // Child icon
        } else if (name.includes('ورد') || name.includes('flower')) {
            return 'fa fa-leaf'; // Leaf/flower icon
        }
        // Default icon
        return 'fa fa-folder';
    }
    
    // Render categories in grid
    function renderCategories(categories, containerId, isMain) {
        const container = document.getElementById(containerId);
        container.innerHTML = '';
        
        // Add appropriate class to container
        if (isMain) {
            container.className = 'categories-grid main-categories';
        } else {
            container.className = 'categories-grid sub-categories';
        }
        
        if (categories.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: #999; padding: 40px; grid-column: 1 / -1;">' + getTranslation('no_categories', 'No categories found') + '</p>';
            return;
        }
        
        categories.forEach(category => {
            const card = document.createElement('div');
            card.className = `category-card ${isMain ? 'main-category' : 'sub-category'}`;
            
            const iconContainer = document.createElement('div');
            iconContainer.className = 'category-icon-container';
            
            if (isMain) {
                // For main categories, use icon based on category name
                const icon = document.createElement('i');
                icon.className = getCategoryIcon(category.name);
                iconContainer.appendChild(icon);
            } else {
                // For subcategories, use image from database if available, otherwise default icon
                if (category.image && category.image.trim() !== '') {
                    const img = document.createElement('img');
                    // Use IMG_BASE which points to backend/uploads/
                    img.src = IMG_BASE + category.image;
                    img.alt = category.name;
                    img.style.cssText = 'width: 100%; height: 100%; object-fit: cover;';
                    img.onerror = function() {
                        // If image fails to load, show default folder icon
                        this.style.display = 'none';
                        const icon = document.createElement('i');
                        icon.className = 'fa fa-folder';
                        iconContainer.appendChild(icon);
                    };
                    iconContainer.appendChild(img);
                } else {
                    // No image in database, show default folder icon
                    const icon = document.createElement('i');
                    icon.className = 'fa fa-folder';
                    iconContainer.appendChild(icon);
                }
            }
            
            const name = document.createElement('div');
            name.className = 'category-name';
            name.textContent = category.name;
            
            card.appendChild(iconContainer);
            card.appendChild(name);
            
            // Only add action buttons for subcategories (not main categories)
if (true) {
                    const actions = document.createElement('div');
                actions.className = 'category-actions';
                
                const editBtn = document.createElement('button');
                editBtn.className = 'category-action-btn edit';
                editBtn.innerHTML = '<i class="fa fa-pencil"></i>';
                editBtn.onclick = (e) => {
                    e.stopPropagation();
                    openEditCategoryModal(category);
                };
                
                const deleteBtn = document.createElement('button');
                deleteBtn.className = 'category-action-btn delete';
                deleteBtn.innerHTML = '<i class="fa fa-trash"></i>';
                deleteBtn.onclick = (e) => {
                    e.stopPropagation();
                    openDeleteModal(category);
                };
                
                // Add notification bell icon
                const bellBtn = document.createElement('button');
                bellBtn.className = 'category-action-btn notification';
                bellBtn.setAttribute('data-category-id', category.id);
                bellBtn.innerHTML = '<i class="fa fa-bell-slash"></i>'; // Default to bell-slash (no notification)
                bellBtn.onclick = (e) => {
                    e.stopPropagation();
                    openNotificationModal(category.id, null, category.name, category.image, 'category');
                };
                
                // Check if notification exists and update icon
                checkNotificationExists(category.id, null, function(hasNotification) {
                    const icon = bellBtn.querySelector('i');
                    if (hasNotification) {
                        icon.className = 'fa fa-bell';
                        bellBtn.classList.remove('no-notification');
                    } else {
                        icon.className = 'fa fa-bell-slash';
                        bellBtn.classList.add('no-notification');
                    }
                });
                
                actions.appendChild(editBtn);
                actions.appendChild(bellBtn);
                actions.appendChild(deleteBtn);
                card.appendChild(actions);
            }
            
            if (isMain) {
                card.onclick = () => loadSubCategories(category.id);
            } else {
                // Subcategories are clickable to load products
                card.onclick = () => loadProducts(category.id, category.name);
            }
            
            container.appendChild(card);
        });
    }
    
    // Show subcategories view
    function showSubCategories() {
        document.getElementById('mainCategoriesContainer').style.display = 'none';
        document.getElementById('subCategoriesContainer').style.display = 'grid';
        document.getElementById('productsContainer').style.display = 'none';
        document.getElementById('backToMainCategories').style.display = 'block';
        document.getElementById('addCategoryBtnContainer').style.display = 'block'; // Show add button for subcategories
        document.getElementById('addProductBtnContainer').style.display = 'none';
        document.getElementById('categoryNameHeader').style.display = 'none';
    }
    
    // Back navigation function - handles going back based on current view
    window.handleBackNavigation = function() {
        if (currentCategoryId) {
            // We're viewing products, go back to subcategories
            if (currentParentId) {
                loadSubCategories(currentParentId);
            } else {
                // If no parent ID, go to main categories
                showMainCategories();
            }
        } else if (currentParentId) {
            // We're viewing subcategories, go back to main categories
            showMainCategories();
        } else {
            // We're at main categories, do nothing (or could redirect to home)
            showMainCategories();
        }
    };
    
    // Show main categories view - make it available globally
    window.showMainCategories = function() {
        document.getElementById('mainCategoriesContainer').style.display = 'grid';
        document.getElementById('subCategoriesContainer').style.display = 'none';
        document.getElementById('productsContainer').style.display = 'none';
        document.getElementById('backToMainCategories').style.display = 'none';
        document.getElementById('addCategoryBtnContainer').style.display = 'block';
        document.getElementById('addProductBtnContainer').style.display = 'none';
        document.getElementById('categoryNameHeader').style.display = 'none';
        currentParentId = null;
        currentCategoryId = null;
        currentCategoryName = null;
        saveCurrentState(); // Clear saved state
        loadMainCategories();
    };
    
    // Notification Functions
    // Check if notification exists for category or product
    function checkNotificationExists(categoryId, productId, callback) {
        let url = API_BASE + 'notifications_fetch_api.php?';
        if (categoryId) {
            url += 'category_id=' + categoryId;
        } else if (productId) {
            url += 'product_id=' + productId;
        }
        
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data && response.data.length > 0) {
                    callback(true);
                } else {
                    callback(false);
                }
            },
            error: function() {
                callback(false);
            }
        });
    }
    
    // Open notification modal
    function openNotificationModal(categoryId, productId, name, image, type) {
        // Set hidden fields
        document.getElementById('notificationCategoryId').value = categoryId || '';
        document.getElementById('notificationProductId').value = productId || '';
        
        // Clear title and body - user will write their own
        document.getElementById('notificationTitle').value = '';
        document.getElementById('notificationBody').value = '';
        
        // Show image if available
        const imagePreview = document.getElementById('notificationImage');
        const imageContainer = document.getElementById('notificationImagePreview');
        if (image && image.trim() !== '') {
            imagePreview.src = IMG_BASE + image;
            imagePreview.style.display = 'block';
        } else {
            imagePreview.style.display = 'none';
        }
        
        // Hide error message
        document.getElementById('notificationError').style.display = 'none';
        
        // Show modal
        document.getElementById('notificationModal').style.display = 'flex';
    }
    
    // Close notification modal - make globally accessible
    window.closeNotificationModal = function() {
        document.getElementById('notificationModal').style.display = 'none';
        document.getElementById('notificationTitle').value = '';
        document.getElementById('notificationBody').value = '';
        document.getElementById('notificationImage').src = '';
        document.getElementById('notificationImage').style.display = 'none';
        document.getElementById('notificationError').style.display = 'none';
    };
    
    // Confirm and send notification - make globally accessible
    window.confirmSendNotification = function() {
        try {
            console.log('confirmSendNotification called');
            const title = document.getElementById('notificationTitle').value.trim();
            const description = document.getElementById('notificationBody').value.trim();
            const categoryId = document.getElementById('notificationCategoryId').value;
            const productId = document.getElementById('notificationProductId').value;
            const errorDiv = document.getElementById('notificationError');
            
            console.log('Notification data:', {title, description, categoryId, productId});
            
            // Validate
            if (!title) {
                errorDiv.textContent = getTranslation('title_required', 'Title is required');
                errorDiv.style.display = 'block';
                return;
            }
            
            if (!description) {
                errorDiv.textContent = getTranslation('description_required', 'Description is required');
                errorDiv.style.display = 'block';
                return;
            }
            
            errorDiv.style.display = 'none';
            
            // Send notification
            const formData = new FormData();
            formData.append('title', title);
            formData.append('description', description);
            if (categoryId) {
                formData.append('category_id', categoryId);
            }
            if (productId) {
                formData.append('product_id', productId);
            }
            
            console.log('Sending notification to:', API_BASE + 'notifications_insert_api.php');
            
            $.ajax({
            url: API_BASE + 'notifications_insert_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            timeout: 30000, // 30 second timeout
            success: function(response) {
                console.log('AJAX success - Response received:', response);
                // Reset button state
                const $btn = $('#sendNotificationBtn');
                $btn.prop('disabled', false).text($btn.data('original-text') || 'Send');
                window.isSendingNotification = false;
                
                if (response && response.status === 'success') {
                    console.log('Notification sent successfully');
                    showToast(getTranslation('notification_sent', 'Notification sent successfully'), 'success');
                    closeNotificationModal();
                    // Update bell icon to show notification was sent
                    updateNotificationIcon(categoryId ? parseInt(categoryId) : null, productId ? parseInt(productId) : null, true);
                } else {
                    console.error('Notification send error - Invalid response:', response);
                    const errorMsg = (response && response.message) ? response.message : getTranslation('error_sending_notification', 'Error sending notification');
                    errorDiv.textContent = errorMsg;
                    errorDiv.style.display = 'block';
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error - Full details:', {
                    status: status,
                    error: error,
                    statusCode: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    responseJSON: xhr.responseJSON
                });
                
                // Reset button state
                const $btn = $('#sendNotificationBtn');
                $btn.prop('disabled', false).text($btn.data('original-text') || 'Send');
                window.isSendingNotification = false;
                
                let errorMsg = getTranslation('error_sending_notification', 'Error sending notification');
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseText) {
                    try {
                        const parsed = JSON.parse(xhr.responseText);
                        if (parsed.message) errorMsg = parsed.message;
                    } catch(e) {
                        console.error('Failed to parse error response:', e);
                        errorMsg = 'Error: ' + xhr.statusText + ' (' + xhr.status + ')';
                    }
                } else {
                    errorMsg = 'Error: ' + (error || status || 'Unknown error');
                }
                errorDiv.textContent = errorMsg;
                errorDiv.style.display = 'block';
            },
            complete: function(xhr, status) {
                console.log('AJAX complete - Status:', status, 'HTTP Status:', xhr.status);
            }
        });
        } catch (error) {
            console.error('Error in confirmSendNotification:', error);
            const errorDiv = document.getElementById('notificationError');
            if (errorDiv) {
                errorDiv.textContent = getTranslation('error_sending_notification', 'Error sending notification: ' + error.message);
                errorDiv.style.display = 'block';
            }
        }
    };
    
    // Verify function is accessible
    console.log('confirmSendNotification function defined:', typeof window.confirmSendNotification);
    
    // Update notification bell icon
    function updateNotificationIcon(categoryId, productId, hasNotification) {
        let selector = '';
        if (productId) {
            selector = `[data-product-id="${productId}"]`;
        } else if (categoryId) {
            selector = `[data-category-id="${categoryId}"]`;
        }
        
        if (selector) {
            const bellBtn = document.querySelector(selector);
            if (bellBtn) {
                const icon = bellBtn.querySelector('i');
                if (icon) {
                    if (hasNotification) {
                        icon.className = 'fa fa-bell';
                        bellBtn.classList.remove('no-notification');
                    } else {
                        icon.className = 'fa fa-bell-slash';
                        bellBtn.classList.add('no-notification');
                    }
                }
            }
        }
    }
    
    // Product Management Functions
    function loadProducts(categoryId, categoryName) {
        currentCategoryId = categoryId;
        currentCategoryName = categoryName;
        
        // Fetch category info to get parent_id for back navigation
        $.ajax({
            url: API_BASE + 'category_fetch_api.php',
            type: 'POST',
            data: { category_id: categoryId },
            dataType: 'json',
            success: function(catResponse) {
                if (catResponse.status === 'success' && catResponse.data && catResponse.data.length > 0) {
                    // Store the parent_id of the category we're viewing products for
                    currentParentId = catResponse.data[0].parent_id || null;
                }
                
                // Now load the products
                $.ajax({
                    url: API_BASE + 'product_fetch_api.php',
                    type: 'POST',
                    data: { category_id: categoryId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data) {
                            renderProducts(response.data);
                            showProducts();
                            saveCurrentState(); // Save state after loading
                        } else {
                            showToast(getTranslation('error_loading_products', 'Error loading products'), 'error');
                        }
                    },
                    error: function() {
                        showToast(getTranslation('error_loading_products', 'Error loading products'), 'error');
                    }
                });
            },
            error: function() {
                // If category fetch fails, still try to load products
                $.ajax({
                    url: API_BASE + 'product_fetch_api.php',
                    type: 'POST',
                    data: { category_id: categoryId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data) {
                            renderProducts(response.data);
                            showProducts();
                            saveCurrentState();
                        } else {
                            showToast(getTranslation('error_loading_products', 'Error loading products'), 'error');
                        }
                    },
                    error: function() {
                        showToast(getTranslation('error_loading_products', 'Error loading products'), 'error');
                    }
                });
            }
        });
    }

    let currentVariantType = null;

    function setVariantType(type) {
        currentVariantType = type;
        const rowsContainer = document.getElementById('variantRowsContainer');
        const addBtn = document.getElementById('addVariantRowBtn');
        if (!rowsContainer || !addBtn) return;
        rowsContainer.innerHTML = '';
        if (!type) {
            rowsContainer.style.display = 'none';
            addBtn.style.display = 'none';
            return;
        }
        rowsContainer.style.display = 'grid';
        addBtn.style.display = 'inline-flex';
        addVariantRow();
    }

    function addVariantRow(data = {}) {
        const rowsContainer = document.getElementById('variantRowsContainer');
        if (!rowsContainer) return;

        const row = document.createElement('div');
        row.className = 'variant-row' + (currentVariantType === 'colors' ? '' : ' no-color');

        let colorInput = null;
        if (currentVariantType === 'colors') {
            colorInput = document.createElement('input');
            colorInput.type = 'color';
            colorInput.value = data.color || '#000000';
            colorInput.setAttribute('autocomplete', 'off');
            colorInput.setAttribute('autocorrect', 'off');
            row.appendChild(colorInput);
        }

        const nameInput = document.createElement('input');
        nameInput.type = 'text';
        nameInput.placeholder = getTranslation('option_name', 'Name');
        nameInput.value = data.name || '';
        nameInput.setAttribute('autocomplete', 'off');
        nameInput.setAttribute('autocorrect', 'off');

        const priceInput = document.createElement('input');
        priceInput.type = 'number';
        priceInput.step = '0.01';
        priceInput.min = '0';
        priceInput.placeholder = getTranslation('option_price', 'Price');
        priceInput.value = data.price !== undefined && data.price !== null ? data.price : '';
        priceInput.setAttribute('autocomplete', 'off');
        priceInput.setAttribute('autocorrect', 'off');

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'variant-remove-btn';
        removeBtn.innerHTML = '<i class="fa fa-times"></i>';
        removeBtn.onclick = () => {
            row.remove();
            if (rowsContainer.children.length === 0) {
                addVariantRow();
            }
        };

        row.appendChild(nameInput);
        row.appendChild(priceInput);
        row.appendChild(removeBtn);

        rowsContainer.appendChild(row);
    }

    function getVariantOptions() {
        if (!currentVariantType) {
            return [];
        }
        const rowsContainer = document.getElementById('variantRowsContainer');
        if (!rowsContainer) return [];
        const rows = Array.from(rowsContainer.children);
        const options = [];
        rows.forEach(row => {
            const inputs = row.querySelectorAll('input');
            let color = null;
            let name = '';
            let price = '';
            inputs.forEach(input => {
                if (input.type === 'color') {
                    color = input.value;
                } else if (input.type === 'text') {
                    name = input.value.trim();
                } else if (input.type === 'number') {
                    price = input.value;
                }
            });
            if (name === '' && price === '') {
                return;
            }

            // Convert purely numeric names to numbers so they are stored without quotes
            let finalName = name;
            if (name !== '' && !isNaN(name)) {
                const numericName = Number(name);
                if (!Number.isNaN(numericName)) {
                    finalName = numericName;
                }
            }

            options.push({
                name: finalName,
                price: price !== '' ? parseFloat(price) : 0,
                type: currentVariantType,
                color: color
            });
        });
        return options;
    }

    /** Normalize variant type from DB/API (web, mobile, legacy literals) to form values: colors | quantity | periods | sizes */
    function normalizeVariantTypeString(t) {
        if (t === undefined || t === null || t === '') return null;
        let type = String(t).toLowerCase().trim();
        if (type === 'setup/quantity' || type === 'setup_quantity') type = 'quantity';
        if (type === 'color') type = 'colors';
        if (type === 'period') type = 'periods';
        if (type === 'size') type = 'sizes';
        if (type === 'quantities') type = 'quantity';
        return type;
    }

    function mapParsedOptionRow(opt) {
        return {
            name: String(opt.name != null ? opt.name : ''),
            price: opt.price !== undefined && opt.price !== null ? parseFloat(opt.price) : 0,
            type: normalizeVariantTypeString(opt.type),
            color: opt.color != null ? opt.color : null
        };
    }

    function parseProductOptions(rawOptions) {
        if (!rawOptions) return [];
        // API may return a single object instead of an array (mobile / some encoders)
        if (typeof rawOptions === 'object' && !Array.isArray(rawOptions)) {
            rawOptions = [rawOptions];
        }
        if (Array.isArray(rawOptions)) {
            return rawOptions.map(opt => (opt && typeof opt === 'object' ? mapParsedOptionRow(opt) : {
                name: '',
                price: 0,
                type: null,
                color: null
            }));
        }
        if (typeof rawOptions === 'string') {
            const trimmed = rawOptions.trim();
            if (!trimmed || trimmed === 'null' || trimmed === 'undefined' || trimmed === '[]') return [];
            
            // Remove outer quotes if present (from database storage)
            let cleaned = trimmed;
            while ((cleaned.startsWith('"') && cleaned.endsWith('"')) || 
                   (cleaned.startsWith("'") && cleaned.endsWith("'"))) {
                cleaned = cleaned.slice(1, -1);
            }
            cleaned = cleaned.replace(/\\"/g, '"').replace(/\\'/g, "'");
            
            // Try standard JSON parse first (for new proper JSON format)
            try {
                const parsed = JSON.parse(cleaned);
                if (Array.isArray(parsed)) {
                    return parsed.map(opt => (opt && typeof opt === 'object' ? mapParsedOptionRow(opt) : { name: '', price: 0, type: null, color: null }));
                }
                if (parsed && typeof parsed === 'object') {
                    return [mapParsedOptionRow(parsed)];
                }
                return [];
            } catch (e) {
                // Standard parse failed, fix malformed JSON
                try {
                    let cleaned = trimmed;
                    console.log('🔧 Fixing malformed JSON. Input:', cleaned);
                    
                    // Step 1: Remove outer quotes
                    while ((cleaned.startsWith('"') && cleaned.endsWith('"')) || 
                           (cleaned.startsWith("'") && cleaned.endsWith("'"))) {
                        cleaned = cleaned.slice(1, -1);
                    }
                    cleaned = cleaned.replace(/\\"/g, '"').replace(/\\'/g, "'");
                    console.log('Step 1 - After removing quotes:', cleaned);
                    
                    // Step 2: Quote all property keys
                    cleaned = cleaned.replace(/([{,]\s*)([a-zA-Z_][a-zA-Z0-9_]*)\s*:/g, '$1"$2":');
                    console.log('Step 2 - After quoting keys:', cleaned);
                    
                    // Step 3: Process values
                    
                    // 3a: Quote hex colors
                    cleaned = cleaned.replace(/:\s*(#[0-9a-fA-F]+)(\s*)([,}])/g, ': "$1"$2$3');
                    
                    // 3b: Process decimals first - replace with placeholders
                    const decimalPlaceholders = [];
                    let placeholderIndex = 0;
                    cleaned = cleaned.replace(/:\s*(\d+\.\d+)(\s*)([,}])/g, (match, decimal, space, sep) => {
                        const placeholder = `__DECIMAL_${placeholderIndex}__`;
                        decimalPlaceholders.push({placeholder: placeholder, value: decimal + space + sep});
                        placeholderIndex++;
                        return ': ' + placeholder;
                    });
                    console.log('Step 3b - After replacing decimals with placeholders:', cleaned);
                    console.log('Decimal placeholders:', decimalPlaceholders);
                    
                    // 3c: Quote all remaining integers
                    cleaned = cleaned.replace(/:\s*(\d+)(\s*)([,}])/g, ': "$1"$2$3');
                    console.log('Step 3c - After quoting integers:', cleaned);
                    
                    // 3d: Restore decimals (unquoted, as numbers)
                    decimalPlaceholders.forEach((item) => {
                        cleaned = cleaned.replace(item.placeholder, item.value);
                    });
                    console.log('Step 3d - After restoring decimals:', cleaned);
                    
                    // 3e: Quote string identifiers (but not booleans/null)
                    cleaned = cleaned.replace(/:\s*([a-zA-Z_][a-zA-Z0-9_]*)(\s*)([,}])/g, (match, value, space, separator) => {
                        const lower = value.toLowerCase();
                        if (lower === 'true' || lower === 'false' || lower === 'null') {
                            return match;
                        }
                        return ': "' + value + '"' + space + separator;
                    });
                    console.log('Step 3e - After quoting strings:', cleaned);
                    console.log('FINAL cleaned string:', cleaned);
                    
                    // Step 4: Parse
                    try {
                        const parsed = JSON.parse(cleaned);
                        console.log('✅ Parsed successfully:', parsed);
                        if (Array.isArray(parsed)) {
                            const result = parsed.map(opt => (opt && typeof opt === 'object' ? mapParsedOptionRow(opt) : { name: '', price: 0, type: null, color: null }));
                            console.log('✅ Returning result:', result);
                            return result;
                        }
                        if (parsed && typeof parsed === 'object') {
                            return [mapParsedOptionRow(parsed)];
                        }
                        console.log('❌ Result is not an array or object');
                        return [];
                    } catch (parseErr) {
                        console.error('❌ JSON.parse failed:', parseErr.message);
                        console.error('❌ Failed string:', cleaned);
                        console.error('❌ Error at position:', parseErr.message);
                        return [];
                    }
                } catch (e2) {
                    console.error('❌ parseProductOptions error:', e2.message);
                    console.error('❌ Input was:', rawOptions);
                    console.error('❌ Stack:', e2.stack);
                    return [];
                }
            }
        }
        return [];
    }

    function renderVariantOptions(options) {
        if (!options || options.length === 0) {
            setVariantType(null);
            document.querySelectorAll('input[name="variant_type"]').forEach(radio => {
                radio.checked = false;
            });
            return;
        }
        // Get the type from the first option (already normalized in parseProductOptions; normalize again for safety)
        let type = normalizeVariantTypeString(options[0].type);
        if (!type || !['colors', 'quantity', 'periods', 'sizes'].includes(type)) {
            setVariantType(null);
            document.querySelectorAll('input[name="variant_type"]').forEach(radio => {
                radio.checked = false;
            });
            return;
        }
        currentVariantType = type;
        console.log('Setting variant type to:', type);
        // Set the radio button
        const radios = document.querySelectorAll('input[name="variant_type"]');
        console.log('Found radio buttons:', radios.length);
        radios.forEach(radio => {
            const isMatch = radio.value === type;
            radio.checked = isMatch;
            console.log(`Radio ${radio.value}: ${isMatch ? 'checked' : 'unchecked'}`);
        });
        const rowsContainer = document.getElementById('variantRowsContainer');
        const addBtn = document.getElementById('addVariantRowBtn');
        if (!rowsContainer || !addBtn) return;
        rowsContainer.innerHTML = '';
        rowsContainer.style.display = 'grid';
        addBtn.style.display = 'inline-flex';
        // Render each option as a row
        options.forEach(option => {
            const rowData = {
                name: option.name || '',
                price: option.price !== undefined && option.price !== null ? parseFloat(option.price) : 0,
                color: option.color || '#000000'
            };
            addVariantRow(rowData);
        });
    }

    function promptSortOrder(product) {
        const currentValue = product.sort_order !== null && product.sort_order !== undefined ? product.sort_order : '';
        const label = getTranslation('product_order', 'Product Order');
        const input = window.prompt(label, currentValue);
        if (input === null) {
            return;
        }
        const trimmed = String(input).trim();
        if (trimmed === '' || !/^\d+$/.test(trimmed)) {
            showToast(getTranslation('invalid_sort_order', 'Invalid product order'), 'error');
            return;
        }
        updateProductSortOrder(product.id, parseInt(trimmed, 10));
    }

    function updateProductSortOrder(productId, sortOrder) {
        $.ajax({
            url: API_BASE + 'product_update_api.php',
            type: 'POST',
            data: { product_id: productId, sort_order: sortOrder },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast(getTranslation('product_saved', 'Product saved successfully'), 'success');
                    if (currentCategoryId) {
                        loadProducts(currentCategoryId, currentCategoryName);
                    }
                } else {
                    showToast(response.message || getTranslation('error_saving_product', 'Error saving product'), 'error');
                }
            },
            error: function(xhr) {
                const errorMsg = xhr.responseJSON ? xhr.responseJSON.message : getTranslation('error_saving_product', 'Error saving product');
                showToast(errorMsg, 'error');
            }
        });
    }
    
    function renderProducts(products) {
        const container = document.getElementById('productsContainer');
        container.innerHTML = '';
        
        if (products.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: #999; padding: 40px; grid-column: 1 / -1;">' + getTranslation('no_products', 'No products found') + '</p>';
            return;
        }
        
        products.forEach(product => {
            const card = document.createElement('div');
            card.className = 'product-card';
            
            const imageContainer = document.createElement('div');
            imageContainer.style.cssText = 'width: 100%; padding-bottom: 100%; position: relative; overflow: hidden; border-radius: 8px; margin-bottom: 10px; background: #f5f5f5;';
            
            if (product.main_image) {
                const img = document.createElement('img');
                img.src = IMG_BASE + product.main_image;
                img.style.cssText = 'position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;';
                img.onerror = function() {
                    this.remove();
                    imageContainer.innerHTML = '<i class="fa fa-image" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 40px; color: #ccc;"></i>';
                };
                imageContainer.appendChild(img);
            } else {
                imageContainer.innerHTML = '<i class="fa fa-image" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 40px; color: #ccc;"></i>';
            }
            
            const name = document.createElement('div');
            name.className = 'product-name';
            name.textContent = product.name || '';
            name.style.cssText = 'font-size: 14px; font-weight: 600; color: #333; margin-bottom: 8px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;';
            
            const price = document.createElement('div');
            price.className = 'product-price';
            price.textContent = (product.price ? parseFloat(product.price).toFixed(2) : '0.00') + ' ' + getTranslation('currency_jod_short', 'JOD');
            price.style.cssText = 'font-size: 16px; font-weight: 700; color: #4caf50; margin-bottom: 10px;';

            const orderRow = document.createElement('div');
            orderRow.className = 'product-order';
            orderRow.textContent = getTranslation('product_order', 'Product Order') + ': ' +
                (product.sort_order !== null && product.sort_order !== undefined ? product.sort_order : '-');
            orderRow.style.cssText = 'font-size: 12px; color: #666; margin-bottom: 10px;';
            
            const actions = document.createElement('div');
            actions.className = 'product-actions';
            
            const editBtn = document.createElement('button');
            editBtn.className = 'product-action-btn edit';
            editBtn.innerHTML = '<i class="fa fa-pencil"></i>';
            editBtn.onclick = (e) => {
                e.stopPropagation();
                openEditProductModal(product);
            };
            
            const deleteBtn = document.createElement('button');
            deleteBtn.className = 'product-action-btn delete';
            deleteBtn.innerHTML = '<i class="fa fa-trash"></i>';
            deleteBtn.onclick = (e) => {
                e.stopPropagation();
                openDeleteProductModal(product);
            };

            const sortBtn = document.createElement('button');
            sortBtn.className = 'product-action-btn sort';
            sortBtn.innerHTML = '<i class="fa fa-sort-numeric-asc"></i>';
            sortBtn.onclick = (e) => {
                e.stopPropagation();
                promptSortOrder(product);
            };
            
            // Add notification bell icon
            const bellBtn = document.createElement('button');
            bellBtn.className = 'product-action-btn notification';
            bellBtn.setAttribute('data-product-id', product.id);
            bellBtn.innerHTML = '<i class="fa fa-bell-slash"></i>'; // Default to bell-slash (no notification)
            bellBtn.onclick = (e) => {
                e.stopPropagation();
                openNotificationModal(null, product.id, product.name, product.main_image, 'product');
            };
            
            // Check if notification exists and update icon
            checkNotificationExists(null, product.id, function(hasNotification) {
                const icon = bellBtn.querySelector('i');
                if (hasNotification) {
                    icon.className = 'fa fa-bell';
                    bellBtn.classList.remove('no-notification');
                } else {
                    icon.className = 'fa fa-bell-slash';
                    bellBtn.classList.add('no-notification');
                }
            });
            
            actions.appendChild(editBtn);
            actions.appendChild(bellBtn);
            actions.appendChild(deleteBtn);
            actions.appendChild(sortBtn);
            
            card.appendChild(imageContainer);
            card.appendChild(name);
            card.appendChild(price);
            card.appendChild(orderRow);
            card.appendChild(actions);
            
            container.appendChild(card);
        });
    }
    
    function showProducts() {
        document.getElementById('mainCategoriesContainer').style.display = 'none';
        document.getElementById('subCategoriesContainer').style.display = 'none';
        document.getElementById('productsContainer').style.display = 'grid';
        document.getElementById('backToMainCategories').style.display = 'block';
        document.getElementById('addCategoryBtnContainer').style.display = 'none';
        document.getElementById('addProductBtnContainer').style.display = 'block';
        document.getElementById('categoryNameHeader').style.display = 'block';
        document.getElementById('currentCategoryName').textContent = currentCategoryName || '';
    }
    
    function resetGalleryPreview() {
        const gallery = document.getElementById('productGalleryPreview');
        if (!gallery) return;
        gallery.innerHTML = '<div class="product-gallery-empty">' + (getTranslation('no_images_yet', 'No images yet')) + '</div>';
    }
    
    function setMainImagePreview(src) {
        const preview = document.getElementById('productMainImagePreview');
        const textEl = document.querySelector('#productMainImageBox .product-main-image-text');
        if (!preview) return;
        preview.innerHTML = '';
        if (textEl) {
            textEl.style.display = src ? 'none' : 'block';
        }
        if (!src) return;
        const img = document.createElement('img');
        img.src = src;
        preview.appendChild(img);
    }
    
    function setGalleryPreview(urls) {
        const gallery = document.getElementById('productGalleryPreview');
        if (!gallery) return;
        gallery.innerHTML = '';
        if (!urls || urls.length === 0) {
            resetGalleryPreview();
            return;
        }
        urls.forEach(url => {
            const img = document.createElement('img');
            img.src = url;
            gallery.appendChild(img);
        });
    }
    
    var farmProductMaps = {};
    var FARM_PRODUCT_MAP_DEFAULT = [31.9539, 35.9106];
    var FARM_PRODUCT_MAP_ZOOM = 12;
    var FARM_MAP_ID = 'productFarmLocationMap';
    /** Farms category id = 3; also match subcategories whose parent is farms (parent_id 3). */
    function isFarmProductCategoryContext() {
        var cid = parseInt(currentCategoryId, 10);
        var pid = parseInt(currentParentId, 10);
        if (cid === 3) return true;
        if (!isNaN(pid) && pid === 3) return true;
        return false;
    }

    /** Events (2) and Kids/Children (5): show qty field — same parent logic as farm check */
    function isQtyCategoryContext() {
        var cid = parseInt(currentCategoryId, 10);
        var pid = parseInt(currentParentId, 10);
        if (cid === 2 || cid === 5) return true;
        if (!isNaN(pid) && (pid === 2 || pid === 5)) return true;
        return false;
    }

    function updateProductQtyFieldVisibility(product) {
        var wrap = document.getElementById('productQtyFieldWrap');
        var input = document.getElementById('productQty');
        if (!wrap || !input) return;
        var show = false;
        if (product && product.main_category_id !== undefined && product.main_category_id !== null && product.main_category_id !== '') {
            var mid = parseInt(String(product.main_category_id), 10);
            show = !isNaN(mid) && (mid === 2 || mid === 5);
        } else {
            show = isQtyCategoryContext();
        }
        wrap.style.display = show ? '' : 'none';
        input.disabled = !show;
        if (!show) {
            input.value = '0';
        }
    }

    function destroyFarmProductLocationMap() {
        var ref = farmProductMaps[FARM_MAP_ID];
        if (ref && ref.map) {
            try { ref.map.remove(); } catch (e) {}
            delete farmProductMaps[FARM_MAP_ID];
        }
    }

    function updateFarmProductMapMarkerAndInputs(mapId, latInputId, lngInputId, lat, lng) {
        if (lat == null || lng == null || isNaN(lat) || isNaN(lng)) return;
        $('#' + latInputId).val(lat);
        $('#' + lngInputId).val(lng);
        var ref = farmProductMaps[mapId];
        if (!ref || !ref.map) return;
        if (ref.marker) ref.map.removeLayer(ref.marker);
        ref.marker = L.marker([lat, lng]).addTo(ref.map);
        farmProductMaps[mapId].marker = ref.marker;
    }

    function addFarmSearchControlToMap(map, onLocationSelected) {
        try {
            if (!map || map._hasFarmSearchControl || typeof google === 'undefined' || !google.maps || !google.maps.places) return;
            var container = map.getContainer();
            var searchWrapper = document.createElement('div');
            searchWrapper.style.position = 'absolute';
            searchWrapper.style.top = '10px';
            searchWrapper.style.right = '10px';
            searchWrapper.style.zIndex = '1000';
            searchWrapper.style.background = 'rgba(255,255,255,0.95)';
            searchWrapper.style.borderRadius = '20px';
            searchWrapper.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
            searchWrapper.style.padding = '4px 8px';
            searchWrapper.style.minWidth = '180px';
            searchWrapper.style.display = 'flex';
            searchWrapper.style.alignItems = 'center';

            var input = document.createElement('input');
            input.type = 'text';
            input.dir = document.documentElement.getAttribute('dir') === 'rtl' ? 'rtl' : 'ltr';
            input.placeholder = '<?php echo t('address') ?: 'Search'; ?>';
            input.style.border = 'none';
            input.style.outline = 'none';
            input.style.width = '100%';
            input.style.fontSize = '13px';
            input.style.background = 'transparent';

            var iconSpan = document.createElement('span');
            iconSpan.innerHTML = '<i class="fa fa-search" style="font-size:14px;color:#555;"></i>';
            iconSpan.style.marginLeft = '6px';

            var resultsBox = document.createElement('div');
            resultsBox.style.position = 'absolute';
            resultsBox.style.top = '100%';
            resultsBox.style.left = '0';
            resultsBox.style.right = '0';
            resultsBox.style.marginTop = '4px';
            resultsBox.style.background = '#fff';
            resultsBox.style.borderRadius = '8px';
            resultsBox.style.boxShadow = '0 2px 8px rgba(0,0,0,0.2)';
            resultsBox.style.maxHeight = '220px';
            resultsBox.style.overflowY = 'auto';
            resultsBox.style.display = 'none';

            searchWrapper.appendChild(input);
            searchWrapper.appendChild(iconSpan);
            searchWrapper.appendChild(resultsBox);
            container.style.position = 'relative';
            container.appendChild(searchWrapper);

            var service = new google.maps.places.PlacesService(document.createElement('div'));
            var debounceTimer = null;

            function clearResults() {
                resultsBox.innerHTML = '';
                resultsBox.style.display = 'none';
            }

            input.addEventListener('input', function() {
                var q = input.value.trim();
                if (!q) { clearResults(); return; }
                if (debounceTimer) clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    service.textSearch({
                        query: q,
                        region: 'JO',
                        language: 'ar'
                    }, function(results, status) {
                        clearResults();
                        if (status !== google.maps.places.PlacesServiceStatus.OK || !results || !results.length) return;
                        resultsBox.style.display = 'block';
                        results.slice(0, 6).forEach(function(place) {
                            if (!place.geometry || !place.geometry.location) return;
                            var item = document.createElement('div');
                            item.style.padding = '6px 10px';
                            item.style.cursor = 'pointer';
                            item.style.borderBottom = '1px solid #eee';
                            item.innerHTML = '<div style="font-size:13px;font-weight:600;">' + (place.name || '') + '</div>' +
                                '<div style="font-size:11px;color:#777;">' + (place.formatted_address || '') + '</div>';
                            item.addEventListener('click', function() {
                                var plat = place.geometry.location.lat();
                                var plng = place.geometry.location.lng();
                                map.setView([plat, plng], 16);
                                if (typeof onLocationSelected === 'function') onLocationSelected(plat, plng);
                                clearResults();
                            });
                            resultsBox.appendChild(item);
                        });
                    });
                }, 400);
            });

            document.addEventListener('click', function(e) {
                if (!searchWrapper.contains(e.target)) clearResults();
            });

            map._hasFarmSearchControl = true;
        } catch (err) {
            console.error('Farm product map search error:', err);
        }
    }

    function initFarmProductMap(mapId, latInputId, lngInputId, initialLat, initialLng) {
        var el = document.getElementById(mapId);
        if (!el || typeof L === 'undefined') return;
        var hasInitial = initialLat != null && initialLng != null && initialLat !== '' && initialLng !== ''
            && !isNaN(parseFloat(initialLat)) && !isNaN(parseFloat(initialLng));
        var iLat = hasInitial ? parseFloat(initialLat) : null;
        var iLng = hasInitial ? parseFloat(initialLng) : null;

        if (farmProductMaps[mapId]) {
            farmProductMaps[mapId].map.invalidateSize();
            if (hasInitial) {
                farmProductMaps[mapId].map.setView([iLat, iLng], 15);
                updateFarmProductMapMarkerAndInputs(mapId, latInputId, lngInputId, iLat, iLng);
            } else if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(pos) {
                        var lat = pos.coords.latitude;
                        var lng = pos.coords.longitude;
                        farmProductMaps[mapId].map.setView([lat, lng], 13);
                        updateFarmProductMapMarkerAndInputs(mapId, latInputId, lngInputId, lat, lng);
                    },
                    function() {
                        farmProductMaps[mapId].map.setView(FARM_PRODUCT_MAP_DEFAULT, FARM_PRODUCT_MAP_ZOOM);
                    },
                    { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
                );
            }
            return;
        }
        try {
            var center = hasInitial ? [iLat, iLng] : FARM_PRODUCT_MAP_DEFAULT;
            var zoom = hasInitial ? 15 : FARM_PRODUCT_MAP_ZOOM;
            var map = L.map(mapId, { center: center, zoom: zoom, zoomControl: true });
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 19 }).addTo(map);
            farmProductMaps[mapId] = { map: map, marker: null };
            addFarmSearchControlToMap(map, function(lat, lng) {
                updateFarmProductMapMarkerAndInputs(mapId, latInputId, lngInputId, lat, lng);
            });
            setTimeout(function() { if (map) map.invalidateSize(); }, 200);
            if (hasInitial) {
                updateFarmProductMapMarkerAndInputs(mapId, latInputId, lngInputId, iLat, iLng);
            } else if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(pos) {
                        var lat = pos.coords.latitude;
                        var lng = pos.coords.longitude;
                        map.setView([lat, lng], 13);
                        updateFarmProductMapMarkerAndInputs(mapId, latInputId, lngInputId, lat, lng);
                    },
                    function() {
                        map.setView(FARM_PRODUCT_MAP_DEFAULT, FARM_PRODUCT_MAP_ZOOM);
                    },
                    { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
                );
            } else {
                map.setView(FARM_PRODUCT_MAP_DEFAULT, FARM_PRODUCT_MAP_ZOOM);
            }
            map.on('click', function(e) {
                if (e.latlng && e.latlng.lat != null && e.latlng.lng != null) {
                    updateFarmProductMapMarkerAndInputs(mapId, latInputId, lngInputId, e.latlng.lat, e.latlng.lng);
                }
            });
        } catch (err) {
            console.error('Farm product map init error:', err);
        }
    }

    function setFarmProductMapMarkerFromGeo(lat, lng) {
        var ref = farmProductMaps[FARM_MAP_ID];
        if (!ref || !ref.map) return;
        ref.map.setView([lat, lng], 15);
        updateFarmProductMapMarkerAndInputs(FARM_MAP_ID, 'productLatitude', 'productLongitude', lat, lng);
    }

    window.openAddProductModal = function() {
        document.getElementById('productForm').reset();
        document.getElementById('productId').value = '';
        document.getElementById('productCategoryId').value = currentCategoryId || '';
        setMainImagePreview('');
        resetGalleryPreview();
        setVariantType(null);
        document.querySelectorAll('input[name="variant_type"]').forEach(radio => {
            radio.checked = false;
        });
        const bestSellerEl = document.getElementById('productBestSeller');
        const weeklyOfferEl = document.getElementById('productWeeklyOffer');
        if (bestSellerEl) bestSellerEl.checked = false;
        if (weeklyOfferEl) weeklyOfferEl.checked = false;
        const galleryInput = document.getElementById('productGalleryImages');
        if (galleryInput) {
            galleryInput.value = '';
        }
        document.getElementById('productError').style.display = 'none';
        document.getElementById('productModalTitle').textContent = getTranslation('add_product', 'Add Product');
        var productQtyAdd = document.getElementById('productQty');
        if (productQtyAdd) {
            productQtyAdd.value = '0';
        }
        updateProductQtyFieldVisibility(null);

        var farmSec = document.getElementById('productFarmLocationSection');
        if (farmSec) {
            if (isFarmProductCategoryContext()) {
                farmSec.style.display = 'block';
                $('#productLatitude').val('');
                $('#productLongitude').val('');
                destroyFarmProductLocationMap();
                setTimeout(function() {
                    initFarmProductMap(FARM_MAP_ID, 'productLatitude', 'productLongitude', null, null);
                }, 300);
            } else {
                farmSec.style.display = 'none';
                $('#productLatitude').val('');
                $('#productLongitude').val('');
                destroyFarmProductLocationMap();
            }
        }

        document.getElementById('productModal').style.display = 'flex';
    };
    
    function openEditProductModal(product) {
        destroyFarmProductLocationMap();
        document.getElementById('productForm').reset();
        document.getElementById('productId').value = product.id;
        document.getElementById('productCategoryId').value = product.category_id || currentCategoryId;
        document.getElementById('productName').value = product.name || '';
        document.getElementById('productPrice').value = product.price || '';
        document.getElementById('productDescription').value = product.description || '';
        var productQtyEdit = document.getElementById('productQty');
        if (productQtyEdit) {
            productQtyEdit.value = (product.qty !== undefined && product.qty !== null && product.qty !== '') ? product.qty : '0';
        }
        updateProductQtyFieldVisibility(product);
        setMainImagePreview('');
        resetGalleryPreview();
        document.getElementById('productError').style.display = 'none';
        document.getElementById('productModalTitle').textContent = getTranslation('edit_product', 'Edit Product');
        
        // Parse and render variant options
        const parsedOptions = parseProductOptions(product.options);
        console.log('Product options:', product.options);
        console.log('Parsed options:', parsedOptions);
        renderVariantOptions(parsedOptions);
        
        // Set checkboxes - handle both integer and string values
        const bestSellerEl = document.getElementById('productBestSeller');
        const weeklyOfferEl = document.getElementById('productWeeklyOffer');
        if (bestSellerEl) {
            const isBestSeller = product.is_best_seller;
            bestSellerEl.checked = isBestSeller === 1 || isBestSeller === '1' || String(isBestSeller).toLowerCase() === 'true';
        }
        if (weeklyOfferEl) {
            const isWeeklyOffer = product.is_weekly_offer;
            weeklyOfferEl.checked = isWeeklyOffer === 1 || isWeeklyOffer === '1' || String(isWeeklyOffer).toLowerCase() === 'true';
        }
        
        // Note: We can't set file input values for security reasons
        // The video field will be cleared on form reset, and user can upload a new one if needed
        
        if (product.main_image) {
            setMainImagePreview(IMG_BASE + product.main_image);
        }
        if (product.additional_images && Array.isArray(product.additional_images)) {
            const galleryUrls = product.additional_images
                .filter(img => img && String(img).trim() !== '')
                .map(img => IMG_BASE + img);
            setGalleryPreview(galleryUrls);
        }

        var farmSecEdit = document.getElementById('productFarmLocationSection');
        if (farmSecEdit) {
            if (isFarmProductCategoryContext()) {
                farmSecEdit.style.display = 'block';
                var plat = product.latitude;
                var plng = product.longitude;
                if (plat != null && plng != null && String(plat).trim() !== '' && String(plng).trim() !== '') {
                    $('#productLatitude').val(plat);
                    $('#productLongitude').val(plng);
                } else {
                    $('#productLatitude').val('');
                    $('#productLongitude').val('');
                }
                destroyFarmProductLocationMap();
                setTimeout(function() {
                    initFarmProductMap(FARM_MAP_ID, 'productLatitude', 'productLongitude', plat, plng);
                }, 300);
            } else {
                farmSecEdit.style.display = 'none';
                $('#productLatitude').val('');
                $('#productLongitude').val('');
                destroyFarmProductLocationMap();
            }
        }

        document.getElementById('productModal').style.display = 'flex';
    }
    
    window.closeProductModal = function() {
        var farmSecClose = document.getElementById('productFarmLocationSection');
        if (farmSecClose) {
            farmSecClose.style.display = 'none';
            $('#productLatitude').val('');
            $('#productLongitude').val('');
            destroyFarmProductLocationMap();
        }
        document.getElementById('productModal').style.display = 'none';
    };

    $(document).on('click', '#productFarmUseLocationBtn', function() {
        if (!navigator.geolocation) return;
        var $btn = $(this);
        $btn.prop('disabled', true);
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                setFarmProductMapMarkerFromGeo(pos.coords.latitude, pos.coords.longitude);
                $btn.prop('disabled', false);
            },
            function() { $btn.prop('disabled', false); },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
        );
    });
    
    function openDeleteProductModal(product) {
        productToDelete = product;
        document.getElementById('deleteProductError').style.display = 'none';
        document.getElementById('deleteProductModal').style.display = 'flex';
    }
    
    window.closeDeleteProductModal = function() {
        document.getElementById('deleteProductModal').style.display = 'none';
        productToDelete = null;
    };
    
    window.confirmDeleteProduct = function() {
        if (!productToDelete) return;
        
        const errorDiv = document.getElementById('deleteProductError');
        errorDiv.style.display = 'none';
        
        $.ajax({
            url: API_BASE + 'product_delete_api.php',
            type: 'POST',
            data: { product_id: productToDelete.id },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast(getTranslation('product_deleted', 'Product deleted successfully'), 'success');
                    closeDeleteProductModal();
                    if (currentCategoryId) {
                        loadProducts(currentCategoryId, currentCategoryName);
                    }
                } else {
                    errorDiv.textContent = response.message || getTranslation('error_deleting_product', 'Error deleting product');
                    errorDiv.style.display = 'block';
                }
            },
            error: function(xhr) {
                const errorMsg = xhr.responseJSON ? xhr.responseJSON.message : getTranslation('error_deleting_product', 'Error deleting product');
                errorDiv.textContent = errorMsg;
                errorDiv.style.display = 'block';
            }
        });
    };
    
    const productMainImageBox = document.getElementById('productMainImageBox');
    const productMainImageInput = document.getElementById('productMainImage');
    if (productMainImageBox && productMainImageInput) {
        productMainImageBox.addEventListener('click', function() {
            productMainImageInput.click();
        });
        productMainImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    setMainImagePreview(evt.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    const productGalleryInput = document.getElementById('productGalleryImages');
    if (productGalleryInput) {
        productGalleryInput.addEventListener('change', function(e) {
            const files = Array.from(e.target.files || []);
            if (files.length === 0) {
                resetGalleryPreview();
                return;
            }
            const urls = [];
            let remaining = files.length;
            files.forEach(file => {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    urls.push(evt.target.result);
                    remaining -= 1;
                    if (remaining === 0) {
                        setGalleryPreview(urls);
                    }
                };
                reader.readAsDataURL(file);
            });
        });
    }

    const variantTypeRadios = document.querySelectorAll('input[name="variant_type"]');
    if (variantTypeRadios.length) {
        variantTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                setVariantType(this.checked ? this.value : null);
            });
        });
    }

    const addVariantRowBtn = document.getElementById('addVariantRowBtn');
    if (addVariantRowBtn) {
        addVariantRowBtn.addEventListener('click', function() {
            addVariantRow();
        });
    }
    
    const productFormEl = document.getElementById('productForm');
    if (productFormEl) {
        productFormEl.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const errorDiv = document.getElementById('productError');
            errorDiv.style.display = 'none';
            
            const formData = new FormData(this);
            const options = getVariantOptions();
            if (currentVariantType && options.length === 0) {
                errorDiv.textContent = getTranslation('please_add_at_least_one_option', 'Please add at least one option');
                errorDiv.style.display = 'block';
                return;
            }
            if (options.length > 0) {
                formData.set('options', JSON.stringify(options));
            } else {
                formData.delete('options');
            }
            const bestSellerEl = document.getElementById('productBestSeller');
            const weeklyOfferEl = document.getElementById('productWeeklyOffer');
            if (bestSellerEl) {
                formData.set('is_best_seller', bestSellerEl.checked ? '1' : '0');
            }
            if (weeklyOfferEl) {
                formData.set('is_weekly_offer', weeklyOfferEl.checked ? '1' : '0');
            }
            const productId = document.getElementById('productId').value;
            if (isFarmProductCategoryContext()) {
                var plat = $('#productLatitude').val();
                var plng = $('#productLongitude').val();
                if (plat !== '' && plat != null) formData.set('latitude', plat);
                if (plng !== '' && plng != null) formData.set('longitude', plng);
            }
            const url = productId ? API_BASE + 'product_update_api.php' : API_BASE + 'product_insert_api.php';
            
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        showToast(getTranslation('product_saved', 'Product saved successfully'), 'success');
                        closeProductModal();
                        if (currentCategoryId) {
                            loadProducts(currentCategoryId, currentCategoryName);
                        }
                    } else {
                        errorDiv.textContent = response.message || getTranslation('error_saving_product', 'Error saving product');
                        errorDiv.style.display = 'block';
                    }
                },
                error: function(xhr) {
                    const errorMsg = xhr.responseJSON ? xhr.responseJSON.message : getTranslation('error_saving_product', 'Error saving product');
                    errorDiv.textContent = errorMsg;
                    errorDiv.style.display = 'block';
                }
            });
        });
    }
    
    // Open add category modal - make it available globally
    window.openAddCategoryModal = function() {
        document.getElementById('categoryForm').reset();
        document.getElementById('categoryId').value = '';
        document.getElementById('parentCategoryId').value = currentParentId || '';
        document.getElementById('categoryImagePreview').innerHTML = '';
        document.getElementById('categoryError').style.display = 'none';
        document.getElementById('categoryModalTitle').textContent = getTranslation('add_category', 'Add Category');
        document.getElementById('categoryModal').style.display = 'flex';
    };
    
    // Open edit category modal
    function openEditCategoryModal(category) {
        document.getElementById('categoryForm').reset();
        document.getElementById('categoryId').value = category.id;
        document.getElementById('categoryName').value = category.name || '';
        document.getElementById('parentCategoryId').value = (category.parent_id === null || category.parent_id === undefined || category.parent_id === '') ? '' : category.parent_id;
        document.getElementById('categoryImagePreview').innerHTML = '';
        document.getElementById('categoryError').style.display = 'none';
        document.getElementById('categoryModalTitle').textContent = getTranslation('edit_category', 'Edit Category');
        
        if (category.image) {
            const img = document.createElement('img');
            img.src = IMG_BASE + category.image;
            img.style.cssText = 'max-width: 200px; max-height: 200px; border-radius: 8px;';
            document.getElementById('categoryImagePreview').appendChild(img);
        }
        
        document.getElementById('categoryModal').style.display = 'flex';
    };
    
    // Close category modal - make it available globally
    window.closeCategoryModal = function() {
        document.getElementById('categoryModal').style.display = 'none';
    };
    
    // Open delete modal
    function openDeleteModal(category) {
        categoryToDelete = category;
        document.getElementById('deleteCategoryError').style.display = 'none';
        document.getElementById('deleteCategoryModal').style.display = 'flex';
    }
    
    // Close delete modal - make it available globally
    window.closeDeleteModal = function() {
        document.getElementById('deleteCategoryModal').style.display = 'none';
        categoryToDelete = null;
    };
    
    // Confirm delete category - make it available globally
    window.confirmDeleteCategory = function() {
        if (!categoryToDelete) return;
        
        const errorDiv = document.getElementById('deleteCategoryError');
        errorDiv.style.display = 'none';
        
        $.ajax({
            url: API_BASE + 'category_delete_api.php',
            type: 'POST',
            data: { category_id: categoryToDelete.id },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast(getTranslation('category_deleted', 'Category deleted successfully'), 'success');
                    closeDeleteModal();
                    if (currentParentId) {
                        loadSubCategories(currentParentId);
                    } else {
                        loadMainCategories();
                    }
                } else {
                    errorDiv.textContent = response.message || getTranslation('error_deleting_category', 'Error deleting category');
                    errorDiv.style.display = 'block';
                }
            },
            error: function(xhr) {
                const errorMsg = xhr.responseJSON ? xhr.responseJSON.message : getTranslation('error_deleting_category', 'Error deleting category');
                errorDiv.textContent = errorMsg;
                errorDiv.style.display = 'block';
            }
        });
    };
    
    // Handle category image preview
    document.getElementById('categoryImage').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('categoryImagePreview');
                preview.innerHTML = '';
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'max-width: 200px; max-height: 200px; border-radius: 8px;';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Handle category form submission
   document.getElementById('categoryForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const errorDiv = document.getElementById('categoryError');
    errorDiv.style.display = 'none';

    const formData = new FormData();

    const categoryId = document.getElementById('categoryId').value;
    const name = document.getElementById('categoryName').value;
    const parentId = document.getElementById('parentCategoryId').value || '';
    const image = document.getElementById('categoryImage').files[0];

    formData.append('name', name);
    formData.append('parent_id', parentId);

    if (image) {
        formData.append('image', image);
    }

    if (categoryId) {
        formData.append('category_id', categoryId);
    }

    const url = categoryId 
        ? API_BASE + 'category_update_api.php'
        : API_BASE + 'category_insert_api.php';

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                showToast('تم الحفظ بنجاح', 'success');
                closeCategoryModal();

                if (currentParentId) {
                    loadSubCategories(currentParentId);
                } else {
                    loadMainCategories();
                }
            } else {
                errorDiv.textContent = response.message || 'خطأ في الحفظ';
                errorDiv.style.display = 'block';
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            let errorMsg = 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.';
            try {
                const parsed = xhr.responseJSON || JSON.parse(xhr.responseText);
                if (parsed && parsed.message) {
                    errorMsg = parsed.message;
                }
            } catch (e) {}
            errorDiv.textContent = errorMsg;
            errorDiv.style.display = 'block';
        }
    });
});
    // Initialize on page load
    // Save current state to localStorage
    function saveCurrentState() {
        if (currentCategoryId) {
            localStorage.setItem('categoriesManagement_state', JSON.stringify({
                type: 'products',
                categoryId: currentCategoryId,
                categoryName: currentCategoryName,
                parentId: currentParentId // Store parent_id for back navigation
            }));
        } else if (currentParentId) {
            localStorage.setItem('categoriesManagement_state', JSON.stringify({
                type: 'subcategories',
                parentId: currentParentId
            }));
        } else {
            // Clear saved state if viewing main categories
            localStorage.removeItem('categoriesManagement_state');
        }
    }
    
    // Restore saved state from localStorage
    function restoreSavedState() {
        try {
            const savedState = localStorage.getItem('categoriesManagement_state');
            if (savedState) {
                const state = JSON.parse(savedState);
                if (state.type === 'products' && state.categoryId) {
                    // Restore products view
                    currentCategoryId = state.categoryId;
                    currentCategoryName = state.categoryName || '';
                    currentParentId = state.parentId || null; // Restore parent_id for back navigation
                    // loadProducts will handle UI display and save state
                    loadProducts(state.categoryId, state.categoryName || '');
                    return true;
                } else if (state.type === 'subcategories' && state.parentId) {
                    // Restore subcategories view
                    currentParentId = state.parentId;
                    // loadSubCategories will handle UI display and save state
                    loadSubCategories(state.parentId);
                    return true;
                }
            }
        } catch (e) {
            console.error('Error restoring state:', e);
            localStorage.removeItem('categoriesManagement_state');
        }
        return false;
    }
    
    $(document).ready(function() {
        if (!checkUserAccess()) return;
        
        // Try to restore saved state, otherwise load main categories
        if (!restoreSavedState()) {
            showMainCategories();
        }
        
        // Update translations
        if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
            window.TranslationSystem.updateTranslations();
        }
        
        // Add event listener for send notification button
        window.isSendingNotification = false;
        $(document).on('click', '#sendNotificationBtn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Prevent duplicate requests
            if (window.isSendingNotification) {
                console.log('Notification already being sent, ignoring click');
                return;
            }
            
            console.log('Send button clicked via event listener');
            console.log('confirmSendNotification type:', typeof window.confirmSendNotification);
            
            if (typeof window.confirmSendNotification === 'function') {
                try {
                    window.isSendingNotification = true;
                    const $btn = $(this);
                    // Store original text
                    if (!$btn.data('original-text')) {
                        $btn.data('original-text', $btn.text());
                    }
                    $btn.prop('disabled', true).text('Sending...');
                    
                    window.confirmSendNotification();
                    
                    // Re-enable button after 10 seconds as fallback (in case AJAX doesn't complete)
                    setTimeout(function() {
                        if (window.isSendingNotification) {
                            console.warn('Request timeout - re-enabling button');
                            window.isSendingNotification = false;
                            $btn.prop('disabled', false).text($btn.data('original-text') || 'Send');
                        }
                    }, 10000);
                } catch (err) {
                    console.error('Error calling confirmSendNotification:', err);
                    window.isSendingNotification = false;
                    $(this).prop('disabled', false);
                    alert('Error: ' + err.message);
                }
            } else {
                console.error('confirmSendNotification function not found on window object');
                alert('Error: Send notification function not available. Please refresh the page.');
            }
        });
        
        // Also verify button exists
        console.log('Send notification button exists:', $('#sendNotificationBtn').length > 0);
    });
    
})(jQuery);
</script>
