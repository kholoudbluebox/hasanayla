<?php
include 'header.php';
?>
    <!-- Breadcrumb -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="welcome_message_page"><?php echo t('welcome_message_page') ?: 'Welcome Message'; ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="welcome_message_page"><?php echo t('welcome_message_page') ?: 'Welcome Message'; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .single-input-item { margin-bottom: 25px; width: 100%; }
        .single-input-item input[type="file"] {
            width: 100%; padding: 12px 15px; border: 1.5px solid #e0e0e0; border-radius: 10px;
            font-size: 15px; background: #fff; color: #333;
        }
        .single-input-item input[type="file"]:focus {
            outline: none; border-color: #ffffff; box-shadow: 0 0 0 3px rgba(125, 160, 76, 0.1);
        }
        #welcomeMessageMsg { padding: 12px 15px; border-radius: 4px; margin-bottom: 20px; }
        #welcomeMessageMsg.alert-success { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        #welcomeMessageMsg.alert-danger { background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
        #welcomeImageBtn { min-width: 150px; border-radius: 10px; font-weight: 600; }
        .form-group label { font-weight: 600; margin-bottom: 10px; display: block; color: #333; }
        .form-group small { color: #6c757d; font-size: 13px; margin-top: 5px; display: block; }
        .media-preview { margin-bottom: 15px; border-radius: 10px; overflow: hidden; border: 2px solid #e0e0e0; margin: 0 auto; max-width: 200px; }
        .media-preview img { width: 100%; height: auto; display: block; }
        .login-register-wrapper { text-align: center; }
        #welcomeImageForm .form-group { text-align: center; }
    </style>

    <div class="login-register-area mt-no-text">
        <div class="container custom-area">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-8 offset-md-2 col-custom">
                    <div class="login-register-wrapper">
                        <div class="section-content text-center mb-4">
                            <h2 class="title-4 mb-2" data-translate="welcome_message_page"><?php echo t('welcome_message_page') ?: 'Welcome Message'; ?></h2>
                            <p class="desc-content" data-translate="welcome_header_image_desc"><?php echo t('welcome_header_image_desc') ?: 'Change the welcome image shown next to the site logo in the header.'; ?></p>
                        </div>

                        <div id="welcomeMessageMsg" class="alert" style="display: none;"></div>

                        <div id="currentWelcomeImageWrapper" style="margin-bottom: 20px; display: none;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500;" data-translate="current_image"><?php echo t('current_image') ?: 'Current image'; ?></label>
                            <img id="currentWelcomeImagePreview" src="" alt="Welcome" class="media-preview" style="display: none;">
                        </div>

                        <form id="welcomeImageForm" enctype="multipart/form-data">
                            <div class="single-input-item">
                                <div class="form-group">
                                    <label for="welcomeImageInput" data-translate="upload_welcome_image"><?php echo t('upload_welcome_image') ?: 'Upload new welcome image'; ?></label>
                                    <input type="file" class="form-control" id="welcomeImageInput" name="message" accept="image/*" required>
                                    <small class="form-text text-muted" data-translate="upload_welcome_image_hint"><?php echo t('upload_welcome_image_hint') ?: 'Recommended: square image, at least 50x50 pixels.'; ?></small>
                                </div>
                            </div>
                            <div class="single-input-item" style="margin-top: 15px;">
                                <button type="submit" id="welcomeImageBtn" class="btn flosun-button secondary-btn theme-color rounded-0" id="welcomeImageBtn">
                                    <span id="welcomeImageBtnText" data-translate="save"><?php echo t('save') ?: 'Save'; ?></span>
                                    <span id="welcomeImageBtnLoader" class="fa fa-spinner fa-spin" style="display: none; margin-left: 8px;"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>

<script>
(function($) {
    'use strict';

    var IMG_BASE = '<?php echo IMG; ?>';
    var API_BASE = '<?php echo defined("API_BASE") ? API_BASE : "backend/api/"; ?>';

    function getTranslation(key) {
        if (window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
            return window.TranslationSystem.translate(key);
        }
        return key;
    }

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

    function showMessage(message, type) {
        var $msg = $('#welcomeMessageMsg');
        $msg.removeClass('alert-success alert-danger').addClass('alert-' + type).html(message).show();
        $('html, body').animate({ scrollTop: $msg.offset().top - 100 }, 300);
    }

    function loadWelcomeImage() {
        var $wrapper = $('#currentWelcomeImageWrapper');
        var $img = $('#currentWelcomeImagePreview');
        $.ajax({
            url: API_BASE + 'welcome_message_fetch_api.php',
            method: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response && response.status === 'success' && response.data && response.data.message) {
                    $img.attr('src', IMG_BASE + response.data.message).show();
                    $wrapper.show();
                } else {
                    $img.hide();
                    $wrapper.hide();
                }
            },
            error: function() {
                $img.hide();
                $wrapper.hide();
            }
        });
    }

    function updateWelcomeImage() {
        if (!checkAdminAccess()) return;
        var formElement = document.getElementById('welcomeImageForm');
        if (!formElement) return;
        var formData = new FormData(formElement);
        var userDataStr = localStorage.getItem('user_data');
        if (userDataStr) {
            var userData = JSON.parse(userDataStr);
            formData.append('user_id', userData.id || userData.user_id || '');
        }

        $('#welcomeImageBtn').prop('disabled', true);
        $('#welcomeImageBtnText').hide();
        $('#welcomeImageBtnLoader').show();
        $('#welcomeMessageMsg').hide();

        $.ajax({
            url: API_BASE + 'welcome_message_update.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#welcomeImageBtn').prop('disabled', false);
                $('#welcomeImageBtnText').show();
                $('#welcomeImageBtnLoader').hide();
                if (response && response.status === 'success') {
                    showMessage(getTranslation('welcome_image_updated_success') || 'Welcome image updated successfully.', 'success');
                    $('#welcomeImageInput').val('');
                    loadWelcomeImage();
                } else {
                    var msg = (response && response.message) ? response.message : (getTranslation('welcome_image_update_failed') || 'Failed to update welcome image.');
                    showMessage('Error: ' + msg, 'danger');
                }
            },
            error: function(xhr) {
                $('#welcomeImageBtn').prop('disabled', false);
                $('#welcomeImageBtnText').show();
                $('#welcomeImageBtnLoader').hide();
                var errorMsg = getTranslation('welcome_image_update_failed') || 'Failed to update welcome image.';
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) errorMsg = response.message;
                } catch (e) {}
                showMessage('Error: ' + errorMsg, 'danger');
            }
        });
    }

    $(document).ready(function() {
        if (!checkAdminAccess()) return;

        // Ensure button initial state is idle (not loading)
        $('#welcomeImageBtn').prop('disabled', false);
        $('#welcomeImageBtnText').show();
        $('#welcomeImageBtnLoader').hide();

        loadWelcomeImage();
        $('#welcomeImageForm').on('submit', function(e) {
            e.preventDefault();
            updateWelcomeImage();
        });
    });
})(jQuery);
</script>
