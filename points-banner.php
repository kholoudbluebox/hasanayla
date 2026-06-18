<?php 
include 'header.php';
?>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="points_banner"><?php echo t('points_banner'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="points_banner"><?php echo t('points_banner'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Points Banner Management Area Start Here -->
    <style>
        .single-input-item {
            margin-bottom: 25px;
            width: 100%;
        }
        .single-input-item:last-child {
            margin-bottom: 0;
        }
        .single-input-item button {
            width: 100% !important;
            box-sizing: border-box;
        }
        .single-input-item input[type="file"] {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
            color: #333;
        }
        .single-input-item input[type="file"]:focus {
            outline: none;
            border-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(125, 160, 76, 0.1);
        }
        .error-message {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #dc3545;
        }
        #bannerMessage {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        #bannerMessage.alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        #bannerMessage.alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        #bannerFormBtn {
            width: 100% !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            border-radius: 10px !important;
            transition: all 0.3s ease;
            display: block !important;
            margin: 0 !important;
            box-sizing: border-box;
            overflow: visible;
            border: none !important;
        }
        #bannerFormBtn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        #bannerFormBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(125, 160, 76, 0.3);
        }
        .media-preview {
            margin-bottom: 15px;
            border-radius: 10px;
            overflow: hidden;
            border: 2px solid #e0e0e0;
        }
        .media-preview img,
        .media-preview video {
            width: 100%;
            height: auto;
            display: block;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
            color: #333;
        }
        .form-group small {
            color: #6c757d;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }
    </style>
    <div class="login-register-area mt-no-text">
        <div class="container custom-area">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-custom">
                    <div class="login-register-wrapper">
                        <div class="section-content text-center mb-5">
                            <h2 class="title-4 mb-2" data-translate="points_banner"><?php echo t('points_banner'); ?></h2>
                            <p class="desc-content" data-translate="points_banner_desc"><?php echo t('points_banner_desc', 'Manage points banner for home page'); ?></p>
                        </div>
                        
                        <div id="bannerMessage" class="alert" style="display: none;"></div>
                        
                        <div id="pointsBannerContent">
                            <!-- Content will be loaded dynamically -->
                            <div style="text-align: center; padding: 40px;">
                                <i class="fa fa-spinner fa-spin" style="font-size: 32px; color: #ffffff;"></i>
                                <p style="margin-top: 15px; color: #666;">Loading...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Points Banner Management Area End Here -->
    
<?php include 'footer.php'; ?>

<script>
(function($) {
    'use strict';
    
    // Determine IMG base URL
    var IMG_BASE = '<?php echo IMG; ?>';
    
    // Helper function to get translation
    function getTranslation(key) {
        if (window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
            return window.TranslationSystem.translate(key);
        } else if (typeof translate === 'function') {
            return translate(key);
        }
        // Fallback: return key if translation system not available
        return key;
    }
    
    // Check if user is admin
    function checkAdminAccess() {
        var userDataStr = localStorage.getItem('user_data');
        if (!userDataStr) {
            window.location.href = 'login.php';
            return false;
        }
        
        var userData = JSON.parse(userDataStr);
        if (userData.user_type_id != 1) {
            window.location.href = 'index.php';
            return false;
        }
        
        return true;
    }
    
    // Show message
    function showMessage(message, type) {
        var $msg = $('#bannerMessage');
        $msg.removeClass('alert-success alert-danger')
            .addClass('alert-' + type)
            .html(message)
            .show();
        $('html, body').animate({ scrollTop: $msg.offset().top - 100 }, 300);
    }
    
    // Load banner data
    function loadPointsBannerManagement() {
        var $content = $('#pointsBannerContent');
        $content.html('<div style="text-align: center; padding: 40px;"><i class="fa fa-spinner fa-spin" style="font-size: 32px; color: #ffffff;"></i><p style="margin-top: 15px; color: #666;" data-translate="loading">' + getTranslation('loading') + '</p></div>');
        
        $.ajax({
            url: API_BASE + 'points_banner_fetch_api.php',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    // Show edit form
                    renderEditForm(response.data);
                } else {
                    // Show add form
                    renderAddForm();
                }
            },
            error: function() {
                // Show add form on error (assume no media exists)
                renderAddForm();
            }
        });
    }
    
    // Render add form
    function renderAddForm() {
        var formHtml = `
            <form id="pointsBannerForm" enctype="multipart/form-data">
                <div class="single-input-item">
                    <div class="form-group">
                        <label data-translate="banner_image">${getTranslation('banner_image')} <span style="color: red;">*</span></label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                        <small data-translate="upload_banner_image">${getTranslation('upload_banner_image')}</small>
                        <span class="error-message" id="imageError" style="display: none;"></span>
                    </div>
                </div>
                
                <div class="single-input-item">
                    <div class="form-group">
                        <label data-translate="banner_video">${getTranslation('banner_video')} <span style="color: red;">*</span></label>
                        <input type="file" class="form-control" id="video" name="video" accept="video/*" required>
                        <small data-translate="upload_banner_video">${getTranslation('upload_banner_video')}</small>
                        <span class="error-message" id="videoError" style="display: none;"></span>
                    </div>
                </div>
                
                <div class="single-input-item">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="is_active" value="1" checked> <span data-translate="active_show_home">${getTranslation('active_show_home')}</span>
                        </label>
                    </div>
                </div>
                
                <div class="single-input-item">
                    <button type="submit" id="bannerFormBtn" class="btn flosun-button secondary-btn theme-color rounded-0">
                        <span id="bannerFormBtnText">
                            <i class="fa fa-save" style="margin-right: 8px;"></i><span data-translate="create">${getTranslation('create')}</span>
                        </span>
                        <span id="bannerFormBtnLoader" style="display: none;">
                            <i class="fa fa-spinner fa-spin"></i> <span data-translate="processing">${getTranslation('processing')}</span>
                        </span>
                    </button>
                </div>
            </form>
        `;
        
        $('#pointsBannerContent').html(formHtml);
        
        // Handle form submission
        $('#pointsBannerForm').on('submit', function(e) {
            e.preventDefault();
            createPointsBanner();
        });
    }
    
    // Render edit form
    function renderEditForm(data) {
        var formHtml = `
            <form id="pointsBannerForm" enctype="multipart/form-data">
                <input type="hidden" name="id" value="${data.id}">
                
                <div class="single-input-item">
                    <div class="form-group">
                        <label data-translate="banner_image">${getTranslation('banner_image')}</label>
                        ${data.image ? `<div class="media-preview"><img src="${IMG_BASE}${data.image}" alt="Current Banner Image" /></div>` : ''}
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small data-translate="leave_empty_keep_image">${getTranslation('leave_empty_keep_image')}</small>
                        <span class="error-message" id="imageError" style="display: none;"></span>
                    </div>
                </div>
                
                <div class="single-input-item">
                    <div class="form-group">
                        <label data-translate="banner_video">${getTranslation('banner_video')}</label>
                        ${data.video ? `<div class="media-preview"><video src="${IMG_BASE}${data.video}" controls style="max-width: 100%; height: auto;"></video></div>` : ''}
                        <input type="file" class="form-control" id="video" name="video" accept="video/*">
                        <small data-translate="leave_empty_keep_video">${getTranslation('leave_empty_keep_video')}</small>
                        <span class="error-message" id="videoError" style="display: none;"></span>
                    </div>
                </div>
                
                <div class="single-input-item">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="is_active" value="1" ${data.is_active == 1 ? 'checked' : ''} id="toggleActive"> <span data-translate="active_show_home">${getTranslation('active_show_home')}</span>
                        </label>
                    </div>
                </div>
                
                <div class="single-input-item">
                    <button type="submit" id="bannerFormBtn" class="btn flosun-button secondary-btn theme-color rounded-0">
                        <span id="bannerFormBtnText">
                            <i class="fa fa-save" style="margin-right: 8px;"></i><span data-translate="update">${getTranslation('update')}</span>
                        </span>
                        <span id="bannerFormBtnLoader" style="display: none;">
                            <i class="fa fa-spinner fa-spin"></i> <span data-translate="processing">${getTranslation('processing')}</span>
                        </span>
                    </button>
                </div>
            </form>
        `;
        
        $('#pointsBannerContent').html(formHtml);
        
        // Handle form submission
        $('#pointsBannerForm').on('submit', function(e) {
            e.preventDefault();
            updatePointsBanner();
        });
        
        // Handle toggle
        $('#toggleActive').on('change', function() {
            togglePointsBannerStatus(data.id, $(this).is(':checked') ? 1 : 0);
        });
    }
    
    // Create points banner
    function createPointsBanner() {
        if (!checkAdminAccess()) return;
        
        var userDataStr = localStorage.getItem('user_data');
        var userData = JSON.parse(userDataStr);
        
        var formData = new FormData($('#pointsBannerForm')[0]);
        formData.append('user_id', userData.id);
        formData.append('is_active', $('#pointsBannerForm input[name="is_active"]').is(':checked') ? 1 : 0);
        
        // Disable button
        $('#bannerFormBtn').prop('disabled', true);
        $('#bannerFormBtnText').hide();
        $('#bannerFormBtnLoader').show();
        $('#bannerMessage').hide();
        
        $.ajax({
            url: API_BASE + 'points_banner_create_api.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#bannerFormBtn').prop('disabled', false);
                $('#bannerFormBtnText').show();
                $('#bannerFormBtnLoader').hide();
                
                if (response.status === 'success') {
                    showMessage(getTranslation('banner_created_success'), 'success');
                    setTimeout(function() {
                        loadPointsBannerManagement();
                    }, 1000);
                } else {
                    showMessage('Error: ' + (response.message || getTranslation('banner_create_failed')), 'danger');
                }
            },
            error: function(xhr) {
                $('#bannerFormBtn').prop('disabled', false);
                $('#bannerFormBtnText').show();
                $('#bannerFormBtnLoader').hide();
                
                var errorMsg = getTranslation('banner_create_failed');
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) errorMsg = response.message;
                } catch(e) {}
                showMessage('Error: ' + errorMsg, 'danger');
            }
        });
    }
    
    // Update points banner
    function updatePointsBanner() {
        if (!checkAdminAccess()) return;
        
        var userDataStr = localStorage.getItem('user_data');
        var userData = JSON.parse(userDataStr);
        
        var formData = new FormData($('#pointsBannerForm')[0]);
        formData.append('user_id', userData.id);
        
        // Disable button
        $('#bannerFormBtn').prop('disabled', true);
        $('#bannerFormBtnText').hide();
        $('#bannerFormBtnLoader').show();
        $('#bannerMessage').hide();
        
        $.ajax({
            url: API_BASE + 'points_banner_update_api.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#bannerFormBtn').prop('disabled', false);
                $('#bannerFormBtnText').show();
                $('#bannerFormBtnLoader').hide();
                
                if (response.status === 'success') {
                    showMessage(getTranslation('banner_updated_success'), 'success');
                    setTimeout(function() {
                        loadPointsBannerManagement();
                    }, 1000);
                } else {
                    showMessage('Error: ' + (response.message || getTranslation('banner_update_failed')), 'danger');
                }
            },
            error: function(xhr) {
                $('#bannerFormBtn').prop('disabled', false);
                $('#bannerFormBtnText').show();
                $('#bannerFormBtnLoader').hide();
                
                var errorMsg = getTranslation('banner_update_failed');
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) errorMsg = response.message;
                } catch(e) {}
                showMessage('Error: ' + errorMsg, 'danger');
            }
        });
    }
    
    // Toggle points banner status
    function togglePointsBannerStatus(id, isActive) {
        if (!checkAdminAccess()) return;
        
        var userDataStr = localStorage.getItem('user_data');
        var userData = JSON.parse(userDataStr);
        
        $.ajax({
            url: API_BASE + 'points_banner_toggle_api.php',
            method: 'POST',
            data: {
                id: id,
                is_active: isActive,
                user_id: userData.id
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showMessage(getTranslation('banner_status_updated'), 'success');
                }
            },
            error: function() {
                // Revert checkbox on error
                $('#toggleActive').prop('checked', !isActive);
                showMessage(getTranslation('banner_status_failed'), 'danger');
            }
        });
    }
    
    // Initialize on page load
    $(document).ready(function() {
        if (checkAdminAccess()) {
            loadPointsBannerManagement();
        }
        
        // Apply translations on page load
        function applyTranslations() {
            if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
                window.TranslationSystem.updateTranslations();
                return true;
            } else if (typeof updateTranslations === 'function') {
                updateTranslations();
                return true;
            }
            return false;
        }
        
        // Try multiple times with increasing delays to ensure translations are applied
        var attempts = [0, 100, 300, 500];
        attempts.forEach(function(delay) {
            setTimeout(function() {
                applyTranslations();
            }, delay);
        });
        
        // Also apply when window is fully loaded
        $(window).on('load', function() {
            setTimeout(function() {
                applyTranslations();
            }, 100);
        });
    });
    
})(jQuery);
</script>

