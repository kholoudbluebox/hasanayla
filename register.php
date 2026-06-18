<?php 
include 'header.php';
// Get return_url from query string if present
$return_url = isset($_GET['return_url']) ? $_GET['return_url'] : '';
?>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="login_register"><?php echo t('login_register'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="login_register"><?php echo t('login_register'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Register Area Start Here -->
    <style>
        .single-input-item {
            margin-bottom: 25px;
            width: 100%;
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
            border-color: #ffffff;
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
        #registerMessage {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        #registerMessage.alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        #registerMessage.alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        #registerBtn {
            width: 100% !important;
            padding: 16px 24px !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            border-radius: 10px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 !important;
            background-color: #ffffff !important;
            color: #ffffff !important;
            border: none !important;
            min-height: 52px !important;
            box-shadow: 0 2px 8px rgba(125, 160, 76, 0.2) !important;
            cursor: pointer !important;
            text-transform: none !important;
            letter-spacing: 0.3px !important;
            position: relative !important;
            overflow: hidden !important;
        }
        
        #registerBtn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        #registerBtn:hover:not(:disabled)::before {
            width: 300px;
            height: 300px;
        }
        
        #registerBtn span {
            position: relative;
            z-index: 1;
        }
        
        #registerBtn:disabled {
            opacity: 0.65 !important;
            cursor: not-allowed !important;
            background-color: #ffffff !important;
            box-shadow: none !important;
            transform: none !important;
        }
        
        #registerBtn:hover:not(:disabled) {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 16px rgba(125, 160, 76, 0.35) !important;
            background-color: #6a8a3f !important;
        }
        
        #registerBtn:active:not(:disabled) {
            transform: translateY(0) !important;
            box-shadow: 0 2px 8px rgba(125, 160, 76, 0.25) !important;
        }
        
        #registerBtn:focus {
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(125, 160, 76, 0.3), 0 2px 8px rgba(125, 160, 76, 0.2) !important;
        }
        
        #registerBtn:focus:not(:focus-visible) {
            box-shadow: 0 2px 8px rgba(125, 160, 76, 0.2) !important;
        }
        
        .single-input-item button {
            width: 100% !important;
        }
        
        /* Ensure button text is properly aligned */
        #registerBtn #registerBtnText,
        #registerBtn #registerBtnLoader {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Loading spinner styling */
        #registerBtn #registerBtnLoader i {
            font-size: 16px;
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
        
        /* Password toggle icon styles */
        .password-toggle {
            transition: color 0.3s ease;
        }
        
        .password-toggle:hover {
            color: #ffffff !important;
        }
        
        /* RTL support for password toggle */
        html[dir="rtl"] .password-toggle {
            right: auto !important;
            left: 15px !important;
        }
        
        html[dir="rtl"] #password,
        html[dir="rtl"] #confirmPassword {
            padding-right: 15px !important;
            padding-left: 45px !important;
        }
    </style>
    <div class="login-register-area mt-no-text">
        <div class="container container-default-2 custom-area">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-8 offset-md-2 col-custom">
                    <div class="login-register-wrapper">
                        <div class="section-content text-center mb-5">
                            <h2 class="title-4 mb-2" data-translate="create_account"><?php echo t('create_account'); ?></h2>
                            <p class="desc-content" data-translate="register_desc"><?php echo t('register_desc'); ?></p>
                        </div>
                        <form id="registerForm" method="post">
                            <div id="registerMessage" class="alert" style="display: none;"></div>
                            
                            <div class="single-input-item mb-3">
                                <input type="text" id="name" name="name" placeholder="<?php echo t('full_name'); ?>" data-translate-placeholder="full_name" required autocomplete="off" autocorrect="off">
                                <span class="error-message" id="nameError" style="color: red; font-size: 12px; display: none;"></span>
                            </div>
                            
                            <div class="single-input-item mb-3">
                                <input type="tel" id="phone" name="phone" placeholder="<?php echo t('phone_number'); ?>" data-translate-placeholder="phone_number" required autocomplete="off" autocorrect="off">
                                <span class="error-message" id="phoneError" style="color: red; font-size: 12px; display: none;"></span>
                            </div>
                            
                            <div class="single-input-item mb-3" style="position: relative;">
                                <input type="password" id="password" name="password" placeholder="<?php echo t('password'); ?>" data-translate-placeholder="password" required style="padding-right: 45px;" autocomplete="off" autocorrect="off">
                                <i class="fa fa-eye password-toggle" id="togglePassword" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #999; font-size: 16px; cursor: pointer; z-index: 2; line-height: 1; width: 20px; text-align: center;"></i>
                                <span class="error-message" id="passwordError" style="color: red; font-size: 12px; display: none;"></span>
                            </div>
                            
                            <div class="single-input-item mb-3" style="position: relative;">
                                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="<?php echo t('confirm_password'); ?>" data-translate-placeholder="confirm_password" required style="padding-right: 45px;" autocomplete="off" autocorrect="off">
                                <i class="fa fa-eye password-toggle" id="toggleConfirmPassword" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #999; font-size: 16px; cursor: pointer; z-index: 2; line-height: 1; width: 20px; text-align: center;"></i>
                                <span class="error-message" id="confirmPasswordError" style="color: red; font-size: 12px; display: none;"></span>
                            </div>
                            
                            <div class="single-input-item mb-3">
                                <button type="submit" id="registerBtn" class="btn flosun-button secondary-btn theme-color">
                                    <span id="registerBtnText" data-translate="register"><?php echo t('register'); ?></span>
                                    <span id="registerBtnLoader" style="display: none;">
                                        <i class="fa fa-spinner fa-spin"></i> <span data-translate="loading"><?php echo t('loading'); ?></span>
                                    </span>
                                </button>
                            </div>
                            
                            <div class="single-input-item text-center">
                                <p class="mb-0"><span data-translate="already_have_account"><?php echo t('already_have_account'); ?></span> <a href="login.php<?php echo $return_url ? '?return_url=' . urlencode($return_url) : ''; ?>" data-translate="login_link"><?php echo t('login_link'); ?></a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Register Area End Here -->
    
    <!-- OTP Verification Modal -->
    <div class="modal flosun-modal fade" id="otpVerificationModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
        <div class="modal-content">
          <button type="button" class="close close-button" data-bs-dismiss="modal" aria-label="Close">
            <span class="close-icon" aria-hidden="true">×</span>
          </button>
          <div class="modal-body" style="padding: 40px 30px;">
            <div style="text-align: center; margin-bottom: 25px;">
              <i class="fa fa-mobile" style="font-size: 48px; color: #ffffff; margin-bottom: 15px;"></i>
              <h4 style="margin-bottom: 10px; font-weight: 600;" data-translate="verify_otp"><?php echo t('verify_otp'); ?></h4>
              <p style="color: #666; font-size: 14px;" data-translate="otp_sent"><?php echo t('otp_sent'); ?></p>
            </div>
            <form id="otpVerificationForm">
              <div id="otpVerificationMessage" class="alert" style="display: none; margin-bottom: 20px; padding: 10px 15px; border-radius: 4px; font-size: 13px;"></div>
              
              <div class="single-input-item mb-3">
                <input type="text" id="registerOtp" name="otp" placeholder="<?php echo t('enter_6_digit_code'); ?>" data-translate-placeholder="enter_6_digit_code" maxlength="6" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 4px; font-size: 18px; text-align: center; letter-spacing: 0px;" autocomplete="off" autocorrect="off">
                <span class="error-message" id="registerOtpError" style="color: red; font-size: 12px; display: none;"></span>
              </div>
              
              <div style="display: flex; gap: 10px; justify-content: center; margin-top: 25px;">
                <button type="button" class="btn flosun-button secondary-btn rounded-0" id="backToRegisterBtn" style="min-width: 100px;" data-translate="prev"><?php echo t('prev'); ?></button>
                <button type="submit" class="btn flosun-button secondary-btn theme-color rounded-0" id="verifyRegisterOtpBtn" style="min-width: 120px;">
                  <span id="verifyRegisterOtpBtnText" data-translate="verify"><?php echo t('verify'); ?></span>
                  <span id="verifyRegisterOtpBtnLoader" style="display: none;">
                    <i class="fa fa-spinner fa-spin"></i>
                  </span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
 
<?php include 'footer.php'; ?>

   
<script>
(function($) {
    'use strict';
    
    // Get API base path from PHP (via config.php)
    const API_BASE = "<?php echo API_BASE; ?>";
    
    // Helper function to get translation
    function getTranslation(key) {
        if (window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
            return window.TranslationSystem.translate(key);
        }
        // Fallback to English if translation system not available
        var translations = {
            'name_min_length': 'Name must be at least 2 characters',
            'phone_invalid_format': 'Please enter a valid phone number starting with 0 (e.g., 0791919993)',
            'password_min_length': 'Password must be at least 6 characters',
            'passwords_not_match': 'Passwords do not match',
            'registration_success': 'Registration successful! Redirecting to login...',
            'phone_already_registered': 'This phone number is already registered',
            'registration_failed': 'Registration failed. Please try again.',
            'error_occurred': 'An error occurred. Please try again.',
            'network_error': 'Network error. Please check your connection.'
        };
        return translations[key] || key;
    }
    
    // Clear error messages
    function clearErrors() {
        $('.error-message').hide().text('');
        $('#registerMessage').hide().removeClass('alert-success alert-danger');
    }
    
    // Show error message
    function showError(fieldId, message) {
        $('#' + fieldId + 'Error').text(message).show();
        $('#' + fieldId).addClass('is-invalid');
    }
    
    // Show success/error message
    function showMessage(message, type) {
        var $msg = $('#registerMessage');
        $msg.removeClass('alert-success alert-danger')
            .addClass('alert-' + type)
            .html(message)
            .show();
        $('html, body').animate({ scrollTop: $msg.offset().top - 100 }, 300);
    }
    
    // Validate form
    function validateForm() {
        clearErrors();
        var isValid = true;
        
        var name = $('#name').val().trim();
        var phone = $('#phone').val().trim().replace(/\s+/g, '');
        var password = $('#password').val();
        var confirmPassword = $('#confirmPassword').val();
        
        // Validate name
        if (name.length < 2) {
            showError('name', getTranslation('name_min_length'));
            isValid = false;
        }
        
        // Validate phone - must start with 0 and be 10 digits (Jordanian format: 0791919993)
        var phoneRegex = /^0[0-9]{9}$/;
        if (!phoneRegex.test(phone)) {
            showError('phone', getTranslation('phone_invalid_format'));
            isValid = false;
        }
        
        // Validate password
        if (password.length < 6) {
            showError('password', getTranslation('password_min_length'));
            isValid = false;
        }
        
        // Validate confirm password
        if (password !== confirmPassword) {
            showError('confirmPassword', getTranslation('passwords_not_match'));
            isValid = false;
        }
        
        return isValid;
    }
    
    // Store registration data temporarily
    var registrationData = {
        name: '',
        phone: '',
        password: '',
        phoneForCode: '',
        receivedOtp: ''
    };
    
    // Handle form submission - First send OTP
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();
        
        if (!validateForm()) {
            return;
        }
        
        // Store registration data
        var phoneInput = $('#phone').val().trim().replace(/\s+/g, '');
        registrationData.name = $('#name').val().trim();
        registrationData.phone = phoneInput;
        registrationData.password = $('#password').val();
        
        // Format phone for API code validation (must start with 962)
        var phoneForCode = phoneInput;
        if (!phoneForCode.startsWith('962')) {
            // If starts with 0, remove it and add 962
            if (phoneForCode.startsWith('0')) {
                phoneForCode = '962' + phoneForCode.substring(1);
            } else {
                // If doesn't start with 0 or 962, add 962
                phoneForCode = '962' + phoneForCode;
            }
        }
        registrationData.phoneForCode = phoneForCode;
        
        // Disable submit button
        $('#registerBtn').prop('disabled', true);
        $('#registerBtnText').hide();
        $('#registerBtnLoader').show();
        $('#registerMessage').hide();
        
        // Send OTP first
        var formData = new FormData();
        formData.append('phone', registrationData.phone);
        formData.append('code', registrationData.phoneForCode);
        formData.append('new_user', 'true'); // Signup flow
        
        $.ajax({
            url: API_BASE + 'otp_sms.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#registerBtn').prop('disabled', false);
                $('#registerBtnText').show();
                $('#registerBtnLoader').hide();
                
                if (response.status === 'success') {
                    // Store OTP for verification
                    registrationData.receivedOtp = response.otp.toString();
                    console.log('OTP Code (for testing):', registrationData.receivedOtp);
                    
                    // Hide registration form and show OTP modal
                    showOtpVerificationModal();
                } else {
                    showMessage(response.message || getTranslation('failed_send_otp'), 'danger');
                }
            },
            error: function(xhr, status, error) {
                $('#registerBtn').prop('disabled', false);
                $('#registerBtnText').show();
                $('#registerBtnLoader').hide();
                
                var errorMsg = getTranslation('failed_send_otp');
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
                showMessage(errorMsg, 'danger');
            }
        });
    });
    
    // Show OTP Verification Modal
    function showOtpVerificationModal() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = new bootstrap.Modal(document.getElementById('otpVerificationModal'));
            modal.show();
        } else {
            $('#otpVerificationModal').modal('show');
        }
        // Reset form
        $('#otpVerificationForm')[0].reset();
        $('#otpVerificationMessage').hide().removeClass('alert-success alert-danger');
        $('#registerOtpError').hide();
        $('#registerOtp').focus();
    }
    
    // Back to registration form
    $('#backToRegisterBtn').on('click', function() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = bootstrap.Modal.getInstance(document.getElementById('otpVerificationModal'));
            modal.hide();
        } else {
            $('#otpVerificationModal').modal('hide');
        }
    });
    
    // Handle OTP verification form submission
    $('#otpVerificationForm').on('submit', function(e) {
        e.preventDefault();
        
        var enteredOtp = $('#registerOtp').val().trim();
        
        // Validate OTP
        if (!enteredOtp || enteredOtp.length !== 6) {
            $('#registerOtpError').text(getTranslation('enter_6_digit_code_error')).show();
            return;
        }
        
        // Verify OTP
        if (enteredOtp === registrationData.receivedOtp) {
            // OTP is correct, proceed with registration
            $('#verifyRegisterOtpBtn').prop('disabled', true);
            $('#verifyRegisterOtpBtnText').hide();
            $('#verifyRegisterOtpBtnLoader').show();
            $('#otpVerificationMessage').hide();
            
            // Now create the account
            var formData = new FormData();
            formData.append('name', registrationData.name);
            formData.append('phone', registrationData.phone);
            formData.append('password', registrationData.password);
            formData.append('user_type_id', 3); // Default: client
            
            // Try to get FCM token if available (for mobile browsers)
            // Note: FCM token is only available in mobile apps, not web browsers
            // So mobile_token will be empty when registering from website
            // It will be updated when user logs in from mobile app
            var mobileToken = '';
            formData.append('mobile_token', mobileToken);
            
            $.ajax({
                url: API_BASE + 'users_signup_api.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    $('#verifyRegisterOtpBtn').prop('disabled', false);
                    $('#verifyRegisterOtpBtnText').show();
                    $('#verifyRegisterOtpBtnLoader').hide();
                    
                    if (response.status === 'success') {
                        // Close modal
                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            var modal = bootstrap.Modal.getInstance(document.getElementById('otpVerificationModal'));
                            modal.hide();
                        } else {
                            $('#otpVerificationModal').modal('hide');
                        }
                        
                        // Show success message
                        showMessage(getTranslation('registration_success'), 'success');
                        setTimeout(function() {
                            // Preserve return_url if present
                            var urlParams = new URLSearchParams(window.location.search);
                            var returnUrl = urlParams.get('return_url');
                            var loginUrl = 'login.php';
                            if (returnUrl) {
                                loginUrl += '?return_url=' + encodeURIComponent(returnUrl);
                            }
                            window.location.href = loginUrl;
                        }, 2000);
                    } else if (response.status === 'exists') {
                        var phoneMsg = response.message || getTranslation('phone_already_registered');
                        showOtpMessage(phoneMsg, 'danger');
                    } else {
                        showOtpMessage(response.message || getTranslation('registration_failed'), 'danger');
                    }
                },
                error: function(xhr, status, error) {
                    $('#verifyRegisterOtpBtn').prop('disabled', false);
                    $('#verifyRegisterOtpBtnText').show();
                    $('#verifyRegisterOtpBtnLoader').hide();
                    
                    var errorMsg = getTranslation('error_occurred');
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        try {
                            var jsonResponse = JSON.parse(xhr.responseText);
                            errorMsg = jsonResponse.message || errorMsg;
                        } catch (e) {
                            errorMsg = getTranslation('network_error');
                        }
                    }
                    showOtpMessage(errorMsg, 'danger');
                }
            });
        } else {
            $('#registerOtpError').text(getTranslation('invalid_verification_code')).show();
        }
    });
    
    // Helper function to show message in OTP modal
    function showOtpMessage(message, type) {
        var $msg = $('#otpVerificationMessage');
        $msg.removeClass('alert-success alert-danger')
            .addClass('alert-' + type)
            .html(message)
            .show();
    }
    
    // Remove error styling on input
    $('input').on('input', function() {
        $(this).removeClass('is-invalid');
        $(this).siblings('.error-message').hide();
    });
    
    // Apply translations on page load - multiple attempts to ensure it works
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
    
    // Password toggle functionality
    function initPasswordToggles() {
        // Toggle password visibility for password field
        $(document).on('click', '#togglePassword', function() {
            var passwordInput = $('#password');
            var icon = $(this);
            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordInput.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
        
        // Toggle password visibility for confirm password field
        $(document).on('click', '#toggleConfirmPassword', function() {
            var passwordInput = $('#confirmPassword');
            var icon = $(this);
            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordInput.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    }
    
    // Try immediately
    $(document).ready(function() {
        initPasswordToggles();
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
