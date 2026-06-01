<?php 
include 'header.php';
?>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="edit_account_title"><?php echo t('edit_account_title'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="edit_account_title"><?php echo t('edit_account_title'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Edit Account Area Start Here -->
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
        .single-input-item input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
            color: #333;
        }
        .single-input-item input::placeholder {
            color: #999;
        }
        .single-input-item input:focus {
            outline: none;
            border-color: #7da04c;
            box-shadow: 0 0 0 3px rgba(125, 160, 76, 0.1);
        }
        .single-input-item input.is-invalid {
            border-color: #dc3545;
        }
        .error-message {
            display: block;
            margin-top: 5px;
            font-size: 12px;
        }
        #editMessage {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        #editMessage.alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        #editMessage.alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        #updateBtn {
            width: 100% !important;
            /* padding: 15px 20px !important; */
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
        #updateBtn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        #updateBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(125, 160, 76, 0.3);
        }
        /* Profile Image Styles - Professional Mobile App Design */
        .profile-image-section {
            text-align: center;
            margin-bottom: 50px;
            padding: 0;
        }
        .profile-image-container {
            position: relative;
            display: inline-block;
            margin-bottom: 0;
            padding: 0;
            width: 200px;
            height: 200px;
            margin: 0 auto;
        }
        .profile-image-wrapper {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: #e9ecef;
            position: relative;
            overflow: hidden;
            border: none;
        }
        .profile-image-preview {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            background: #e9ecef;
            position: absolute;
            top: 0;
            left: 0;
        }
        .profile-image-placeholder {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7da04c;
            font-size: 100px;
            position: absolute;
            top: 0;
            left: 0;
        }
        .profile-image-edit-btn {
            position: absolute;
            bottom: -6px;
            right: -6px;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #7da04c;
            border: 4px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 12px rgba(0,0,0,0.25);
            z-index: 100;
        }
        .profile-image-edit-btn:hover {
            background: #6a8a3f;
            transform: scale(1.05);
        }
        .profile-image-edit-btn:active {
            transform: scale(0.95);
        }
        .profile-image-edit-btn i {
            color: #fff;
            font-size: 20px;
        }
        #profileImage {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            overflow: hidden;
            visibility: hidden;
            display: none;
        }
        .profile-image-info {
            font-size: 12px;
            color: #6c757d;
            margin-top: 15px;
            display: none;
        }
        .image-error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 10px;
            display: block;
        }
        /* Fix button clipping and ensure proper spacing */
        .login-register-wrapper {
            overflow: visible !important;
            padding-bottom: 30px !important;
        }
        #editAccountForm {
            padding-bottom: 15px;
            margin-bottom: 0;
        }
        .single-input-item:last-of-type {
            margin-bottom: 0 !important;
        }
        
        /* Center form container */
        .login-register-area .row {
            display: flex;
            justify-content: center;
        }
        
        .login-register-area .col-lg-6.offset-lg-3 {
            margin-left: auto;
            margin-right: auto;
        }
        
        /* RTL alignment for Arabic */
        html[dir="rtl"] .login-register-area .col-lg-6.offset-lg-3 {
            margin-left: auto;
            margin-right: auto;
        }
        
        html[dir="rtl"] .login-register-wrapper {
            text-align: right;
        }
        
        html[dir="rtl"] .single-input-item input {
            text-align: right;
            direction: rtl;
        }
        
        html[dir="rtl"] .single-input-item input::placeholder {
            text-align: right;
        }
        
        html[dir="rtl"] .profile-image-section {
            /* text-align: right; */
        }
        
        html[dir="rtl"] .login-reg-form-meta {
            flex-direction: row-reverse;
        }
        
        /* LTR alignment for English */
        html[dir="ltr"] .login-register-wrapper {
            text-align: left;
        }
        
        html[dir="ltr"] .single-input-item input {
            text-align: left;
            direction: ltr;
        }
        
        html[dir="ltr"] .single-input-item input::placeholder {
            text-align: left;
        }
    </style>
    <div class="login-register-area mt-no-text">
        <div class="container custom-area">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-8 offset-md-2 col-custom">
                    <div class="login-register-wrapper">
                        <div class="section-content text-center mb-5">
                            <h2 class="title-4 mb-2" data-translate="edit_account_title"><?php echo t('edit_account_title'); ?></h2>
                            <p class="desc-content" data-translate="edit_account_desc"><?php echo t('edit_account_desc'); ?></p>
                        </div>
                        <form id="editAccountForm" method="post" enctype="multipart/form-data">
                            <div id="editMessage" class="alert" style="display: none;"></div>
                            
                            <!-- Profile Image Section -->
                            <div class="profile-image-section">
                                <div class="profile-image-container">
                                    <div class="profile-image-wrapper">
                                        <img id="profileImageDisplay" class="profile-image-preview" src="" alt="Profile Picture" style="display: none;">
                                        <div id="profileImagePlaceholder" class="profile-image-placeholder">
                                            <i class="fa fa-user"></i>
                                        </div>
                                    </div>
                                    <div class="profile-image-edit-btn" id="profileImageEditBtn" title="Change Profile Picture">
                                        <i class="fa fa-pencil"></i>
                                    </div>
                                    <input type="file" id="profileImage" name="image" accept="image/jpeg,image/jpg,image/png,image/gif">
                                </div>
                                <span class="error-message image-error" id="imageError" style="display: none;"></span>
                            </div>
                            
                            <div class="single-input-item mb-3">
                                <input type="text" id="name" name="name" placeholder="<?php echo t('full_name'); ?>" data-translate-placeholder="full_name" required autocomplete="off" autocorrect="off">
                                <span class="error-message" id="nameError" style="color: red; font-size: 12px; display: none;"></span>
                            </div>
                            
                            <div class="single-input-item mb-3">
                                <input type="tel" id="phone" name="phone" placeholder="<?php echo t('phone_number'); ?>" data-translate-placeholder="phone_number" required autocomplete="off" autocorrect="off">
                                <span class="error-message" id="phoneError" style="color: red; font-size: 12px; display: none;"></span>
                            </div>
                            
                            <div class="single-input-item mb-3">
                                <button type="submit" id="updateBtn" class="btn flosun-button secondary-btn theme-color">
                                    <span id="updateBtnText" data-translate="update_account"><?php echo t('update_account'); ?></span>
                                    <span id="updateBtnLoader" style="display: none;">
                                        <i class="fa fa-spinner fa-spin"></i> <span data-translate="updating"><?php echo t('updating'); ?></span>...
                                    </span>
                                </button>
                            </div>
                            
                            <div class="single-input-item text-center">
                                <p class="mb-0"><a href="index.php" data-translate="back_to_home"><?php echo t('back_to_home'); ?></a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Account Area End Here -->
    
<?php include 'footer.php'; ?>

<script>
(function($) {
    'use strict';
    
    // Get API base path from PHP (via config.php)
    const API_BASE = "<?php echo API_BASE; ?>";
    
    // Check if user is logged in
    function checkUserLogin() {
        try {
            var userDataStr = localStorage.getItem('user_data');
            if (!userDataStr) {
                // User not logged in, redirect to login
                window.location.href = 'login.php';
                return false;
            }
            
            var userData = JSON.parse(userDataStr);
            if (!userData || !userData.id) {
                window.location.href = 'login.php';
                return false;
            }
            
            // Check if user is active
            if (userData.is_active === 0) {
                localStorage.removeItem('user_data');
                var currentLang = localStorage.getItem('language') || 'ar';
                var message = currentLang === 'ar' 
                    ? 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.'
                    : 'Your account has been deactivated. Please contact the administrator.';
                alert(message);
                window.location.href = 'login.php';
                return false;
            }
            
            // Load user data into form
            if (userData.name) {
                $('#name').val(userData.name);
            }
            if (userData.phone) {
                $('#phone').val(userData.phone);
            }
            
            // Load profile image from uploads folder
            if (userData.image) {
                // Use IMG constant from config.php
                const IMG_BASE = '<?php echo IMG; ?>';
                var imageUrl = IMG_BASE + userData.image;
                $('#profileImageDisplay').attr('src', imageUrl).show();
                $('#profileImagePlaceholder').hide();
            } else {
                $('#profileImageDisplay').hide();
                $('#profileImagePlaceholder').show();
            }
            
            return userData;
        } catch (e) {
            window.location.href = 'login.php';
            return false;
        }
    }
    
    // Clear error messages
    function clearErrors() {
        $('.error-message').hide().text('');
        $('#editMessage').hide().removeClass('alert-success alert-danger');
    }
    
    // Show error message
    function showError(fieldId, message) {
        $('#' + fieldId + 'Error').text(message).show();
        $('#' + fieldId).addClass('is-invalid');
    }
    
    // Show success/error message
    function showMessage(message, type) {
        var $msg = $('#editMessage');
        $msg.removeClass('alert-success alert-danger')
            .addClass('alert-' + type)
            .html(message)
            .show();
        $('html, body').animate({ scrollTop: $msg.offset().top - 100 }, 300);
    }
    
    // Validate image file
    function validateImage(file) {
        var maxSize = 2 * 1024 * 1024; // 2MB
        var allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        
        if (!file) {
            return { valid: true };
        }
        
        if (!allowedTypes.includes(file.type)) {
            return { valid: false, message: 'Please select a valid image file (JPG, PNG, or GIF)' };
        }
        
        if (file.size > maxSize) {
            return { valid: false, message: 'Image size must be less than 2MB' };
        }
        
        return { valid: true };
    }
    
    // Trigger file input when edit button is clicked
    $('#profileImageEditBtn').on('click', function(e) {
        e.preventDefault();
        $('#profileImage').click();
    });
    
    // Preview image before upload
    $('#profileImage').on('change', function(e) {
        var file = e.target.files[0];
        var validation = validateImage(file);
        
        $('#imageError').hide();
        
        if (!file) {
            return;
        }
        
        if (!validation.valid) {
            $('#imageError').text(validation.message).show();
            $(this).val('');
            return;
        }
        
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#profileImageDisplay').attr('src', e.target.result).show();
            $('#profileImagePlaceholder').hide();
        };
        reader.readAsDataURL(file);
    });
    
    // Validate form
    function validateForm() {
        clearErrors();
        var isValid = true;
        
        var name = $('#name').val().trim();
        var phone = $('#phone').val().trim().replace(/\s+/g, '');
        var imageFile = $('#profileImage')[0].files[0];
        
        // Validate name
        if (name.length < 2) {
            showError('name', 'Name must be at least 2 characters long');
            isValid = false;
        }
        
        // Validate phone
        var phoneRegex = /^[0-9]{8,15}$/;
        if (!phoneRegex.test(phone)) {
            showError('phone', 'Please enter a valid phone number (8-15 digits)');
            isValid = false;
        }
        
        // Validate image if selected
        if (imageFile) {
            var imageValidation = validateImage(imageFile);
            if (!imageValidation.valid) {
                $('#imageError').text(imageValidation.message).show();
                isValid = false;
            }
        }
        
        return isValid;
    }
    
    // Handle API response
    function handleApiResponse(response) {
        if (typeof response === 'string') {
            try {
                response = JSON.parse(response);
            } catch (e) {
                showMessage('Invalid response from server. Please try again.', 'danger');
                return;
            }
        }
        
        if (!response || typeof response !== 'object') {
            showMessage('Invalid response from server. Please try again.', 'danger');
            return;
        }
        
        if (response.status === 'success') {
            // Update localStorage with new data
            try {
                var userDataStr = localStorage.getItem('user_data');
                if (userDataStr) {
                    var userData = JSON.parse(userDataStr);
                    
                    // Update user data
                    if (response.data) {
                        if (response.data.name) userData.name = response.data.name;
                        if (response.data.phone) userData.phone = response.data.phone;
                        if (response.data.image) userData.image = response.data.image;
                    }
                    
                    // Save updated data
                    localStorage.setItem('user_data', JSON.stringify(userData));
                    
                    // Update header menu if it exists
                    if (typeof checkUserLogin === 'function') {
                        // Trigger header update by dispatching custom event
                        window.dispatchEvent(new Event('userDataUpdated'));
                    }
                }
            } catch (e) {
                console.error('Error updating localStorage:', e);
            }
            
            showMessage(getTranslation('account_updated'), 'success');
            
            // Update profile image display if image was updated
            if (response.data && response.data.image) {
                // Use IMG constant from config.php
                const IMG_BASE = '<?php echo IMG; ?>';
                var imageUrl = IMG_BASE + response.data.image;
                $('#profileImageDisplay').attr('src', imageUrl).show();
                $('#profileImagePlaceholder').hide();
            }
            
            // Reload page after 1.5 seconds to reflect changes
            setTimeout(function() {
                window.location.reload();
            }, 1500);
        } else {
            var errorMsg = response.message || getTranslation('update_failed');
            showMessage(errorMsg, 'danger');
        }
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
    
    // Load user data on page load
    var currentUser = null;
    $(document).ready(function() {
        currentUser = checkUserLogin();
        if (!currentUser) {
            return; // Will redirect to login
        }
    });
    
    // Handle form submission
    $('#editAccountForm').on('submit', function(e) {
        e.preventDefault();
        
        if (!currentUser || !currentUser.id) {
            showMessage(getTranslation('please_login'), 'danger');
            setTimeout(function() {
                window.location.href = 'login.php';
            }, 1500);
            return;
        }
        
        if (!validateForm()) {
            return;
        }
        
        // Disable submit button
        $('#updateBtn').prop('disabled', true);
        $('#updateBtnText').hide();
        $('#updateBtnLoader').show();
        
        // Prepare form data
        var formData = new FormData();
        formData.append('user_id', currentUser.id);
        formData.append('name', $('#name').val().trim());
        formData.append('phone', $('#phone').val().trim().replace(/\s+/g, '')); // Remove spaces
        
        // Add image file if selected
        var imageFile = $('#profileImage')[0].files[0];
        if (imageFile) {
            formData.append('image', imageFile);
        }
        
        // Submit via AJAX
        $.ajax({
            url: API_BASE + 'users_update_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                handleApiResponse(response);
            },
            error: function(xhr, status, error) {
                // Try to parse JSON response
                var response = null;
                if (xhr.responseText) {
                    try {
                        response = JSON.parse(xhr.responseText);
                        if (response && response.status) {
                            handleApiResponse(response);
                            return;
                        }
                    } catch (e) {
                        // Not JSON
                    }
                }
                
                var errorMsg = 'Network error. Please check your connection.';
                if (xhr.status === 0) {
                    errorMsg = 'Network error. Please check your internet connection.';
                } else if (xhr.status === 404) {
                    errorMsg = 'API endpoint not found. Please contact support.';
                } else if (xhr.status === 500) {
                    errorMsg = 'Server error. Please try again later.';
                }
                showMessage(errorMsg, 'danger');
            },
            complete: function() {
                // Re-enable submit button
                $('#updateBtn').prop('disabled', false);
                $('#updateBtnText').show();
                $('#updateBtnLoader').hide();
            }
        });
    });
    
    // Remove error styling on input
    $('input').on('input', function() {
        $(this).removeClass('is-invalid');
        $(this).siblings('.error-message').hide();
    });
    
})(jQuery);
</script>

