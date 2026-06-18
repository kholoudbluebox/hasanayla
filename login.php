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
    <!-- Login Area Start Here -->
    <style>
        .single-input-item input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .single-input-item input:focus {
            outline: none;
            border-color: #ffffff;
        }
        .single-input-item input.is-invalid {
            border-color: #dc3545;
        }
        .error-message {
            display: block;
            margin-top: 5px;
            font-size: 12px;
        }
        #loginMessage {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        #loginMessage.alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        #loginMessage.alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        /* RTL Support for Messages */
        html[dir="rtl"] #loginMessage {
            text-align: right;
            direction: rtl;
        }
        html[dir="ltr"] #loginMessage {
            text-align: left;
            direction: ltr;
        }
        #loginBtn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        /* Forgot Password Link Styling */
        .forget-pwd {
            color: #ffffff !important;
            text-decoration: none !important;
            cursor: pointer !important;
            font-size: 14px;
            transition: color 0.3s ease;
            display: inline-block;
            pointer-events: auto;
            z-index: 10;
            position: relative;
        }
        .forget-pwd:hover {
            color: #6a8a3f !important;
            text-decoration: underline !important;
        }
        .forget-pwd:focus {
            outline: none;
            color: #6a8a3f !important;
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
        html[dir="rtl"] #forgotNewPassword,
        html[dir="rtl"] #forgotConfirmPassword {
            padding-right: 15px !important;
            padding-left: 45px !important;
        }
    </style>
    <div class="login-register-area mt-no-text">
        <div class="container custom-area">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-8 offset-md-2 col-custom">
                    <div class="login-register-wrapper">
                        <div class="section-content text-center mb-5">
                            <h2 class="title-4 mb-2" data-translate="login_title"><?php echo t('login_title'); ?></h2>
                            <p class="desc-content" data-translate="login_desc"><?php echo t('login_desc'); ?></p>
                        </div>
                        <form id="loginForm" method="post">
                            <div id="loginMessage" class="alert" style="display: none;"></div>
                            
                            <div class="single-input-item mb-3">
                                <input type="tel" id="phone" name="phone" placeholder="<?php echo t('phone_number'); ?>" data-translate-placeholder="phone_number" required autocomplete="off" autocorrect="off">
                                <span class="error-message" id="phoneError" style="color: red; font-size: 12px; display: none;"></span>
                            </div>
                            
                            <div class="single-input-item mb-3" style="position: relative;">
                                <input type="password" id="password" name="password" placeholder="<?php echo t('enter_password'); ?>" data-translate-placeholder="enter_password" style="padding-right: 45px;" autocomplete="off" autocorrect="off">
                                <i class="fa fa-eye password-toggle" id="togglePassword" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #999; font-size: 16px; cursor: pointer; z-index: 2; line-height: 1; width: 20px; text-align: center;"></i>
                                <span class="error-message" id="passwordError" style="color: red; font-size: 12px; display: none;"></span>
                            </div>
                            
                            <div class="single-input-item mb-3">
                                <div class="login-reg-form-meta d-flex align-items-center justify-content-end">
                                    <a href="javascript:void(0);" class="forget-pwd mb-3" id="forgotPasswordLink" style="text-decoration: none;" data-translate="forgot_password"><?php echo t('forgot_password'); ?></a>
                                </div>
                            </div>
                            
                            <div class="single-input-item mb-3">
                                <button type="submit" id="loginBtn" class="btn flosun-button secondary-btn theme-color rounded-0">
                                    <span id="loginBtnText" data-translate="login"><?php echo t('login'); ?></span>
                                    <span id="loginBtnLoader" style="display: none;">
                                        <i class="fa fa-spinner fa-spin"></i> <span data-translate="loading"><?php echo t('loading'); ?></span>
                                    </span>
                                </button>
                            </div>
                            
                            <div class="single-input-item text-center">
                                <p class="mb-0"><span data-translate="dont_have_account"><?php echo t('dont_have_account'); ?></span> <a href="register.php<?php echo $return_url ? '?return_url=' . urlencode($return_url) : ''; ?>" data-translate="create_account_link"><?php echo t('create_account_link'); ?></a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Login Area End Here -->
    
    <!-- Forgot Password Modals -->
    <!-- Modal 1: Enter Phone Number -->
    <div class="modal flosun-modal fade" id="forgotPasswordModal1" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
        <div class="modal-content">
          <button type="button" class="close close-button" data-bs-dismiss="modal" aria-label="Close">
            <span class="close-icon" aria-hidden="true">×</span>
          </button>
          <div class="modal-body" style="padding: 40px 30px;">
            <div style="text-align: center; margin-bottom: 25px;">
              <i class="fa fa-key" style="font-size: 48px; color: #ffffff; margin-bottom: 15px;"></i>
              <h4 style="margin-bottom: 10px; font-weight: 600;" data-translate="forgot_password"><?php echo t('forgot_password'); ?></h4>
              <p style="color: #666; font-size: 14px;" data-translate="login_desc"><?php echo t('login_desc'); ?></p>
            </div>
            <form id="forgotPasswordForm1">
              <div id="forgotPasswordMessage1" class="alert" style="display: none; margin-bottom: 20px; padding: 10px 15px; border-radius: 4px; font-size: 13px;"></div>
              
              <div class="single-input-item mb-3">
                <input type="tel" id="forgotPhone" name="phone" placeholder="<?php echo t('phone_number'); ?>" data-translate-placeholder="phone_number" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;" autocomplete="off" autocorrect="off">
                <span class="error-message" id="forgotPhoneError" style="color: red; font-size: 12px; display: none;"></span>
              </div>
              
              <div style="display: flex; gap: 10px; justify-content: center; margin-top: 25px;">
                <button type="button" class="btn flosun-button secondary-btn rounded-0" data-bs-dismiss="modal" style="min-width: 100px;" data-translate="cancel"><?php echo t('cancel'); ?></button>
                <button type="submit" class="btn flosun-button secondary-btn theme-color rounded-0" id="sendOtpBtn" style="min-width: 120px;">
                  <span id="sendOtpBtnText" data-translate="send"><?php echo t('send'); ?></span>
                  <span id="sendOtpBtnLoader" style="display: none;">
                    <i class="fa fa-spinner fa-spin"></i>
                  </span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Modal 2: Enter OTP -->
    <div class="modal flosun-modal fade" id="forgotPasswordModal2" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
        <div class="modal-content">
          <button type="button" class="close close-button" data-bs-dismiss="modal" aria-label="Close">
            <span class="close-icon" aria-hidden="true">×</span>
          </button>
          <div class="modal-body" style="padding: 40px 30px;">
            <div style="text-align: center; margin-bottom: 25px;">
              <i class="fa fa-mobile" style="font-size: 48px; color: #ffffff; margin-bottom: 15px;"></i>
              <h4 style="margin-bottom: 10px; font-weight: 600;" data-translate="verify_otp"><?php echo t('verify_otp', 'Enter Verification Code'); ?></h4>
              <p style="color: #666; font-size: 14px;" data-translate="otp_sent"><?php echo t('otp_sent', 'We sent a 6-digit code to your phone'); ?></p>
              <!-- OTP Display for Testing -->
              <!-- <div id="otpDisplayForTesting" style="display: none; margin-top: 15px; padding: 10px; background: #f0f0f0; border-radius: 5px; border: 2px dashed #ffffff;">
                <p style="margin: 0; font-size: 12px; color: #666; margin-bottom: 5px;">TEST MODE - OTP Code:</p>
                <p style="margin: 0; font-size: 20px; font-weight: bold; color: #ffffff; letter-spacing: 3px;" id="otpCodeDisplay"></p>
              </div> -->
            </div>
            <form id="forgotPasswordForm2">
              <div id="forgotPasswordMessage2" class="alert" style="display: none; margin-bottom: 20px; padding: 10px 15px; border-radius: 4px; font-size: 13px;"></div>
              
              <div class="single-input-item mb-3">
                <input type="text" id="forgotOtp" name="otp" placeholder="<?php echo t('enter_6_digit_code'); ?>" data-translate-placeholder="enter_6_digit_code" maxlength="6" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 4px; font-size: 18px; text-align: center; letter-spacing: 5px;" autocomplete="off" autocorrect="off">
                <span class="error-message" id="forgotOtpError" style="color: red; font-size: 12px; display: none;"></span>
              </div>
              
              <div style="display: flex; gap: 10px; justify-content: center; margin-top: 25px;">
                <button type="button" class="btn flosun-button secondary-btn rounded-0" id="backToPhoneBtn" style="min-width: 100px;" data-translate="prev"><?php echo t('prev'); ?></button>
                <button type="submit" class="btn flosun-button secondary-btn theme-color rounded-0" id="verifyOtpBtn" style="min-width: 120px;">
                  <span id="verifyOtpBtnText" data-translate="verify"><?php echo t('verify', 'Verify'); ?></span>
                  <span id="verifyOtpBtnLoader" style="display: none;">
                    <i class="fa fa-spinner fa-spin"></i>
                  </span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Modal 3: Reset Password -->
    <div class="modal flosun-modal fade" id="forgotPasswordModal3" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
        <div class="modal-content">
          <button type="button" class="close close-button" data-bs-dismiss="modal" aria-label="Close">
            <span class="close-icon" aria-hidden="true">×</span>
          </button>
          <div class="modal-body" style="padding: 40px 30px;">
            <div style="text-align: center; margin-bottom: 25px;">
              <i class="fa fa-lock" style="font-size: 48px; color: #ffffff; margin-bottom: 15px;"></i>
              <h4 style="margin-bottom: 10px; font-weight: 600;" data-translate="create_new_password"><?php echo t('create_new_password', 'Create New Password'); ?></h4>
              <p style="color: #666; font-size: 14px;" data-translate="enter_new_password"><?php echo t('enter_new_password', 'Enter your new password'); ?></p>
            </div>
            <form id="forgotPasswordForm3">
              <div id="forgotPasswordMessage3" class="alert" style="display: none; margin-bottom: 20px; padding: 10px 15px; border-radius: 4px; font-size: 13px;"></div>
              
              <div class="single-input-item mb-3" style="position: relative;">
                <input type="password" id="forgotNewPassword" name="new_password" placeholder="<?php echo t('password'); ?>" data-translate-placeholder="password" required style="width: 100%; padding: 12px 45px 12px 15px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;" autocomplete="off" autocorrect="off">
                <i class="fa fa-eye password-toggle" id="toggleForgotNewPassword" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #999; font-size: 16px; cursor: pointer; z-index: 2; line-height: 1; width: 20px; text-align: center;"></i>
                <span class="error-message" id="forgotNewPasswordError" style="color: red; font-size: 12px; display: none;"></span>
              </div>
              
              <div class="single-input-item mb-3" style="position: relative;">
                <input type="password" id="forgotConfirmPassword" name="confirm_password" placeholder="<?php echo t('confirm_password'); ?>" data-translate-placeholder="confirm_password" required style="width: 100%; padding: 12px 45px 12px 15px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;" autocomplete="off" autocorrect="off">
                <i class="fa fa-eye password-toggle" id="toggleForgotConfirmPassword" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #999; font-size: 16px; cursor: pointer; z-index: 2; line-height: 1; width: 20px; text-align: center;"></i>
                <span class="error-message" id="forgotConfirmPasswordError" style="color: red; font-size: 12px; display: none;"></span>
              </div>
              
              <div style="display: flex; gap: 10px; justify-content: center; margin-top: 25px;">
                <button type="button" class="btn flosun-button secondary-btn rounded-0" data-bs-dismiss="modal" style="min-width: 100px;" data-translate="cancel"><?php echo t('cancel'); ?></button>
                <button type="submit" class="btn flosun-button secondary-btn theme-color rounded-0" id="resetPasswordBtn" style="min-width: 120px;">
                  <span id="resetPasswordBtnText" data-translate="reset_password"><?php echo t('reset_password', 'Reset Password'); ?></span>
                  <span id="resetPasswordBtnLoader" style="display: none;">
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
    
    // Helper function to get current language
    function getCurrentLanguage() {
        // ALWAYS prioritize HTML attributes (set by PHP) over localStorage
        var htmlLang = document.documentElement.getAttribute('lang');
        var htmlDir = document.documentElement.getAttribute('dir');
        var lang = null;
        
        // Priority 1: HTML lang attribute (most reliable - set by PHP)
        if (htmlLang && (htmlLang === 'ar' || htmlLang === 'en')) {
            lang = htmlLang;
        }
        // Priority 2: HTML dir attribute
        else if (htmlDir === 'rtl') {
            lang = 'ar';
        } else if (htmlDir === 'ltr') {
            lang = 'en';
        }
        // Priority 3: localStorage (fallback)
        else {
            lang = localStorage.getItem('language');
            if (lang !== 'ar' && lang !== 'en') {
                lang = null;
            }
        }
        
        // Default to Arabic if nothing found
        if (!lang || (lang !== 'ar' && lang !== 'en')) {
            lang = 'ar';
        }
        
        // Sync localStorage with HTML (HTML is the source of truth)
        if (htmlLang && (htmlLang === 'ar' || htmlLang === 'en')) {
            localStorage.setItem('language', htmlLang);
            return htmlLang;
        }
        
        return lang;
    }
    
    // Helper function to get translation
    function getTranslation(key, lang) {
        // Get current language if not provided
        if (!lang) {
            lang = getCurrentLanguage();
        }
        
        // Ensure lang is valid
        if (lang !== 'ar' && lang !== 'en') {
            lang = 'ar'; // Default to Arabic
        }
        
        // Try TranslationSystem first
        if (window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
            try {
                var translated = window.TranslationSystem.translate(key, lang);
                // If translation returns the key unchanged, it means translation not found
                if (translated && translated !== key) {
                    return translated;
                }
            } catch(e) {
                console.warn('TranslationSystem error:', e);
            }
        }
        
        // Fallback translations with both English and Arabic
        var translations = {
            'en': {
                'valid_phone_required': 'Please enter a valid phone number (8-15 digits)',
                'password_required': 'Password is required',
                'enter_password_continue': 'Please enter your password to continue.',
                'login_failed': 'Login failed. Please try again.',
                'account_not_found': 'Account not found. Please register first.',
                'account_not_found_check': 'Account not found. Please check your phone number or register first.',
                'incorrect_password': 'Incorrect password. Please try again.',
                'login_successful': 'Login successful! Redirecting...',
                'phone_required': 'Phone number is required',
                'failed_send_otp': 'Failed to send OTP. Please try again.',
                'enter_6_digit_code_error': 'Please enter the 6-digit code',
                'invalid_verification_code': 'Invalid verification code. Please try again.',
                'password_min_length': 'Password must be at least 6 characters',
                'passwords_not_match': 'Passwords do not match',
                'user_id_not_found': 'User ID not found. Please start over.',
                'password_reset_success': 'Password reset successfully! You can now login with your new password.',
                'failed_reset_password': 'Failed to reset password. Please try again.',
                'account_deactivated': 'Your account has been deactivated. Please contact the administrator.'
            },
            'ar': {
                'valid_phone_required': 'يرجى إدخال رقم هاتف صحيح (8-15 رقم)',
                'password_required': 'كلمة المرور مطلوبة',
                'enter_password_continue': 'يرجى إدخال كلمة المرور للمتابعة.',
                'login_failed': 'فشل تسجيل الدخول. يرجى المحاولة مرة أخرى.',
                'account_not_found': 'لم يتم العثور على الحساب. يرجى التسجيل أولاً.',
                'account_not_found_check': 'لم يتم العثور على الحساب. يرجى التحقق من رقم الهاتف أو التسجيل أولاً.',
                'incorrect_password': 'كلمة المرور غير صحيحة. يرجى المحاولة مرة أخرى.',
                'login_successful': 'تم تسجيل الدخول بنجاح! جاري إعادة التوجيه...',
                'phone_required': 'رقم الهاتف مطلوب',
                'failed_send_otp': 'فشل إرسال رمز التحقق. يرجى المحاولة مرة أخرى.',
                'enter_6_digit_code_error': 'يرجى إدخال رمز مكون من 6 أرقام',
                'invalid_verification_code': 'رمز التحقق غير صحيح. يرجى المحاولة مرة أخرى.',
                'password_min_length': 'يجب أن تكون كلمة المرور 6 أحرف على الأقل',
                'passwords_not_match': 'كلمات المرور غير متطابقة',
                'user_id_not_found': 'لم يتم العثور على معرف المستخدم. يرجى البدء من جديد.',
                'password_reset_success': 'تم إعادة تعيين كلمة المرور بنجاح! يمكنك الآن تسجيل الدخول بكلمة المرور الجديدة.',
                'failed_reset_password': 'فشل إعادة تعيين كلمة المرور. يرجى المحاولة مرة أخرى.',
                'account_deactivated': 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.'
            }
        };
        
        // Return translation based on language, or English as fallback, or key as last resort
        if (translations[lang] && translations[lang][key]) {
            return translations[lang][key];
        }
        if (translations['en'] && translations['en'][key]) {
            return translations['en'][key];
        }
        return key;
    }
    
    // Clear error messages
    function clearErrors() {
        $('.error-message').hide().text('');
        $('#loginMessage').hide().removeClass('alert-success alert-danger');
    }
    
    // Show error message
    function showError(fieldId, message) {
        $('#' + fieldId + 'Error').text(message).show();
        $('#' + fieldId).addClass('is-invalid');
    }
    
    // Show success/error message
    function showMessage(message, type) {
        var $msg = $('#loginMessage');
        var currentLang = getCurrentLanguage();
        var isRTL = currentLang === 'ar';
        
        // Set message content
        $msg.removeClass('alert-success alert-danger')
            .addClass('alert-' + type)
            .html(message);
        
        // Apply RTL/LTR styling based on language
        if (isRTL) {
            $msg.css({
                'direction': 'rtl',
                'text-align': 'right'
            });
        } else {
            $msg.css({
                'direction': 'ltr',
                'text-align': 'left'
            });
        }
        
        $msg.show();
        $('html, body').animate({ scrollTop: $msg.offset().top - 100 }, 300);
    }
    
    // Validate form
    function validateForm() {
        clearErrors();
        var isValid = true;
        
        var phone = $('#phone').val().trim().replace(/\s+/g, '');
        var password = $('#password').val();
        
        // Validate phone
        var phoneRegex = /^[0-9]{8,15}$/;
        if (!phoneRegex.test(phone)) {
            showError('phone', getTranslation('valid_phone_required'));
            isValid = false;
        }
        
        return isValid;
    }
    
    // Helper function to reset login button
    function resetLoginButton() {
        $('#loginBtn').prop('disabled', false);
        $('#loginBtnText').show();
        $('#loginBtnLoader').hide();
    }
    
    // Handle API response (works for both success and error status codes)
    function handleApiResponse(response) {
        // If response is a string, try to parse it
        if (typeof response === 'string') {
            try {
                response = JSON.parse(response);
            } catch (e) {
                showMessage(getTranslation('error_occurred'), 'danger');
                resetLoginButton();
                return;
            }
        }
        
        if (!response || typeof response !== 'object') {
            showMessage(getTranslation('error_occurred'), 'danger');
            resetLoginButton();
            return;
        }
        
        if (response.status === 'success') {
            // Store user data in localStorage
            if (response.data) {
                var userData = {
                    id: response.data.id,
                    name: response.data.name,
                    phone: response.data.phone,
                    image: response.data.image,
                    job_id: response.data.job_id,
                    user_type_id: response.data.user_type_id,
                    is_active: response.data.is_active,
                    is_blocked: response.data.is_blocked !== undefined ? response.data.is_blocked : 0,
                    login_time: new Date().toISOString()
                };
                
                // Store in localStorage
                localStorage.setItem('user_data', JSON.stringify(userData));
            }
            
            showMessage(getTranslation('login_successful'), 'success');
            setTimeout(function() {
                // Check for return URL parameter
                var urlParams = new URLSearchParams(window.location.search);
                var returnUrl = urlParams.get('return_url');
                
                if (returnUrl) {
                    // Decode and redirect to the return URL
                    window.location.href = decodeURIComponent(returnUrl);
                } else {
                    // Driver default page is order notifications, others go to index
                    if (response.data && parseInt(response.data.user_type_id, 10) === 5) {
                        window.location.href = 'order-notifications.php';
                    } else {
                        window.location.href = 'index.php';
                    }
                }
            }, 1000);
        } else if (response.status === 'need_password') {
            // User exists but needs to set password
            showMessage(getTranslation('enter_password_continue'), 'danger');
            $('#password').focus();
            resetLoginButton();
        } else if (response.status === 'need_password_entry') {
            // Password required
            var passwordMsg = response.message || getTranslation('password_required');
            showError('password', passwordMsg);
            showMessage(passwordMsg, 'danger');
            resetLoginButton();
        } else {
            // Other errors
            var errorMsg = response.message || '';
            var translatedMsg = '';
            
            // Check for deactivated account message (API returns in Arabic: 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.')
            // ALWAYS translate this message based on user's language preference using translations from translations.php
            if (errorMsg.includes('تم إلغاء تفعيل') || errorMsg.includes('إلغاء تفعيل') || errorMsg.includes('deactivated') || errorMsg.includes('administrator') || errorMsg.includes('المسؤول')) {
                // Use getTranslation which accesses translations from includes/translations.php via TranslationSystem
                translatedMsg = getTranslation('account_deactivated');
            } else if (response.status === 'error' && (errorMsg.includes('لم يتم العثور') || errorMsg.includes('not found'))) {
                // Use account_not_found_check for better message
                translatedMsg = getTranslation('account_not_found_check');
                showError('phone', translatedMsg);
            } else if (errorMsg.includes('كلمة المرور') || errorMsg.includes('password') || errorMsg.includes('Incorrect password')) {
                translatedMsg = getTranslation('incorrect_password');
                showError('password', translatedMsg);
            } else if (errorMsg) {
                // If API returned a message, try to translate common patterns or use as-is
                translatedMsg = errorMsg;
            } else {
                // Default error message
                translatedMsg = getTranslation('login_failed');
            }
            
            showMessage(translatedMsg, 'danger');
            resetLoginButton();
        }
    }
    
    
    // Function to try login with a specific phone format
    function tryLoginWithPhone(phoneFormat) {
        var formData = new FormData();
        formData.append('phone', phoneFormat);
        formData.append('password', $('#password').val());
        
        // Try to get FCM token if available (for mobile browsers)
        // Note: FCM token is only available in mobile apps, not web browsers
        // So mobile_token will be empty when logging in from website
        // It will be updated when user logs in from mobile app
        var mobileToken = '';
        formData.append('mobile_token', mobileToken);
        
        return $.ajax({
            url: API_BASE + 'users_login_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json'
        });
    }
    
    // Handle form submission
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        if (!validateForm()) {
            return;
        }
        
        // Disable submit button
        $('#loginBtn').prop('disabled', true);
        $('#loginBtnText').hide();
        // Update loading text with translation before showing
        const loadingText = getTranslation('loading');
        $('#loginBtnLoader').html('<i class="fa fa-spinner fa-spin"></i> ' + loadingText);
        $('#loginBtnLoader').show();
        
        // Prepare phone formats to try
        var phoneInput = $('#phone').val().trim();
        var phoneBase = phoneInput.replace(/\s+/g, ''); // Remove all spaces
        
        // Generate different phone formats that might be in database
        var phoneFormats = [];
        
        // Add base format (no spaces)
        phoneFormats.push(phoneBase);
        
        // If starts with 0, try without it
        if (phoneBase.startsWith('0')) {
            phoneFormats.push(phoneBase.substring(1));
        } else {
            // If doesn't start with 0, try with it
            phoneFormats.push('0' + phoneBase);
        }
        
        // Remove duplicates
        phoneFormats = [...new Set(phoneFormats)];
        
        // Try each format sequentially
        var currentAttempt = 0;
        var maxAttempts = phoneFormats.length;
        
        function tryNextFormat() {
            if (currentAttempt >= maxAttempts) {
                // All formats failed
                var notFoundMsg = getTranslation('account_not_found_check');
                showMessage(notFoundMsg, 'danger');
                $('#loginBtn').prop('disabled', false);
                $('#loginBtnText').show();
                $('#loginBtnLoader').hide();
                return;
            }
            
            var phoneToTry = phoneFormats[currentAttempt];
            currentAttempt++;
            
            tryLoginWithPhone(phoneToTry)
                .done(function(response) {
                    // Success - handle the response
                    handleApiResponse(response);
                })
                .fail(function(xhr) {
                    // Try to parse JSON response
                    var response = null;
                    if (xhr.responseText) {
                        try {
                            response = JSON.parse(xhr.responseText);
                            // If it's a valid API response (not a network error)
                            if (response && response.status) {
                                // If account found but wrong password, stop trying
                                if (response.status === 'error' && xhr.status === 401) {
                                    handleApiResponse(response);
                                    return;
                                }
                                // If account not found, try next format
                                if (response.status === 'error' && xhr.status === 404) {
                                    tryNextFormat();
                                    return;
                                }
                                // Other API responses
                                handleApiResponse(response);
                                return;
                            }
                        } catch (e) {
                            // Not JSON, try next format
                            tryNextFormat();
                            return;
                        }
                    }
                    // Network error, try next format
                    tryNextFormat();
                })
                .always(function() {
                    // Ensure button is reset even if there's an unexpected error
                    // This is a safety net, but handleApiResponse should handle it
                });
        }
        
        // Start trying formats
        tryNextFormat();
    });
    
    // Remove error styling on input and reset button if disabled
    $('input').on('input', function() {
        $(this).removeClass('is-invalid');
        $(this).siblings('.error-message').hide();
        // Reset login button if it's disabled (user is typing new credentials)
        if ($('#loginBtn').prop('disabled')) {
            resetLoginButton();
        }
    });
    
    // ========== FORGOT PASSWORD FUNCTIONALITY ==========
    var forgotPasswordData = {
        phone: '',
        otp: '',
        userId: null,
        receivedOtp: ''
    };
    
    // Show modal 1 when "Forget Password?" is clicked
    $(document).on('click', '#forgotPasswordLink', function(e) {
        e.preventDefault();
        e.stopPropagation();
        showForgotPasswordModal1();
        return false;
    });
    
    // Show modal 1
    function showForgotPasswordModal1() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = new bootstrap.Modal(document.getElementById('forgotPasswordModal1'));
            modal.show();
        } else {
            $('#forgotPasswordModal1').modal('show');
        }
        // Reset form
        $('#forgotPasswordForm1')[0].reset();
        $('#forgotPasswordMessage1').hide().removeClass('alert-success alert-danger');
        $('.error-message').hide();
        forgotPasswordData = { phone: '', otp: '', userId: null, receivedOtp: '' };
    }
    
    // Handle form 1 submission (Send OTP)
    $('#forgotPasswordForm1').on('submit', function(e) {
        e.preventDefault();
        
        var phoneInput = $('#forgotPhone').val().trim().replace(/\s+/g, '');
        
        // Validate phone
        if (!phoneInput) {
            showForgotError('forgotPhoneError', getTranslation('phone_required'));
            return;
        }
        
        // Format phone for database search (remove spaces, keep as entered - could be 0799944970 or 962799944970)
        var phoneForDb = phoneInput;
        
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
        
        // Disable button
        $('#sendOtpBtn').prop('disabled', true);
        $('#sendOtpBtnText').hide();
        $('#sendOtpBtnLoader').show();
        $('#forgotPasswordMessage1').hide();
        
        // Prepare form data
        // Try both formats: first with original format (for database search), then with 962 format
        var formData = new FormData();
        formData.append('phone', phoneForDb); // Use original format for database search
        formData.append('code', phoneForCode); // Use 962 format for API validation
        formData.append('new_user', 'false'); // Reset password flow
        
        // Call OTP API
        $.ajax({
            url: API_BASE + 'otp_sms.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#sendOtpBtn').prop('disabled', false);
                $('#sendOtpBtnText').show();
                $('#sendOtpBtnLoader').hide();
                
                if (response.status === 'success') {
                    // Store data
                    forgotPasswordData.phone = phoneForDb;
                    forgotPasswordData.receivedOtp = response.otp.toString(); // Store OTP for verification
                    forgotPasswordData.userId = response.client_id || null;
                    
                    // Display OTP in console for testing
                    // console.log('OTP Code (for testing):', forgotPasswordData.receivedOtp);
                    
                    // Hide modal 1, show modal 2
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        var modal1 = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal1'));
                        modal1.hide();
                    } else {
                        $('#forgotPasswordModal1').modal('hide');
                    }
                    
                    setTimeout(function() {
                        showForgotPasswordModal2();
                    }, 300);
                } else {
                    showForgotMessage('forgotPasswordMessage1', response.message || getTranslation('failed_send_otp'), 'danger');
                }
            },
            error: function(xhr, status, error) {
                $('#sendOtpBtn').prop('disabled', false);
                $('#sendOtpBtnText').show();
                $('#sendOtpBtnLoader').hide();
                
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
                showForgotMessage('forgotPasswordMessage1', errorMsg, 'danger');
            }
        });
    });
    
    // Show modal 2
    function showForgotPasswordModal2() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = new bootstrap.Modal(document.getElementById('forgotPasswordModal2'));
            modal.show();
        } else {
            $('#forgotPasswordModal2').modal('show');
        }
        // Reset form
        $('#forgotPasswordForm2')[0].reset();
        $('#forgotPasswordMessage2').hide().removeClass('alert-success alert-danger');
        $('#forgotOtpError').hide();
        $('#forgotOtp').focus();
        
        // Display OTP for testing purposes
        if (forgotPasswordData.receivedOtp) {
            $('#otpCodeDisplay').text(forgotPasswordData.receivedOtp);
            $('#otpDisplayForTesting').show();
        } else {
            $('#otpDisplayForTesting').hide();
        }
    }
    
    // Back to modal 1
    $('#backToPhoneBtn').on('click', function() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal2 = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal2'));
            modal2.hide();
        } else {
            $('#forgotPasswordModal2').modal('hide');
        }
        setTimeout(function() {
            showForgotPasswordModal1();
        }, 300);
    });
    
    // Handle form 2 submission (Verify OTP)
    $('#forgotPasswordForm2').on('submit', function(e) {
        e.preventDefault();
        
        var enteredOtp = $('#forgotOtp').val().trim();
        
        // Validate OTP
        if (!enteredOtp || enteredOtp.length !== 6) {
            showForgotError('forgotOtpError', getTranslation('enter_6_digit_code_error'));
            return;
        }
        
        // Verify OTP
        if (enteredOtp === forgotPasswordData.receivedOtp) {
            // OTP is correct, proceed to password reset
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var modal2 = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal2'));
                modal2.hide();
            } else {
                $('#forgotPasswordModal2').modal('hide');
            }
            
            setTimeout(function() {
                showForgotPasswordModal3();
            }, 300);
        } else {
            showForgotError('forgotOtpError', getTranslation('invalid_verification_code'));
        }
    });
    
    // Show modal 3
    function showForgotPasswordModal3() {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = new bootstrap.Modal(document.getElementById('forgotPasswordModal3'));
            modal.show();
        } else {
            $('#forgotPasswordModal3').modal('show');
        }
        // Reset form
        $('#forgotPasswordForm3')[0].reset();
        $('#forgotPasswordMessage3').hide().removeClass('alert-success alert-danger');
        $('.error-message').hide();
    }
    
    // Handle form 3 submission (Reset Password)
    $('#forgotPasswordForm3').on('submit', function(e) {
        e.preventDefault();
        
        var newPassword = $('#forgotNewPassword').val();
        var confirmPassword = $('#forgotConfirmPassword').val();
        
        // Validate passwords
        if (!newPassword || newPassword.length < 6) {
            showForgotError('forgotNewPasswordError', getTranslation('password_min_length'));
            return;
        }
        
        if (newPassword !== confirmPassword) {
            showForgotError('forgotConfirmPasswordError', getTranslation('passwords_not_match'));
            return;
        }
        
        if (!forgotPasswordData.userId) {
            showForgotMessage('forgotPasswordMessage3', getTranslation('user_id_not_found'), 'danger');
            return;
        }
        
        // Disable button
        $('#resetPasswordBtn').prop('disabled', true);
        $('#resetPasswordBtnText').hide();
        $('#resetPasswordBtnLoader').show();
        $('#forgotPasswordMessage3').hide();
        
        // Prepare form data
        var formData = new FormData();
        formData.append('user_id', forgotPasswordData.userId);
        formData.append('password', newPassword);
        
        // Call reset password API
        $.ajax({
            url: API_BASE + 'users_reset_password_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#resetPasswordBtn').prop('disabled', false);
                $('#resetPasswordBtnText').show();
                $('#resetPasswordBtnLoader').hide();
                
                if (response.status === 'success') {
                    showForgotMessage('forgotPasswordMessage3', getTranslation('password_reset_success'), 'success');
                    
                    // Close modal after 2 seconds and redirect to login
                    setTimeout(function() {
                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            var modal3 = bootstrap.Modal.getInstance(document.getElementById('forgotPasswordModal3'));
                            modal3.hide();
                        } else {
                            $('#forgotPasswordModal3').modal('hide');
                        }
                        // Optionally reload page or redirect
                        window.location.reload();
                    }, 2000);
                } else {
                    showForgotMessage('forgotPasswordMessage3', response.message || getTranslation('failed_reset_password'), 'danger');
                }
            },
            error: function(xhr, status, error) {
                $('#resetPasswordBtn').prop('disabled', false);
                $('#resetPasswordBtnText').show();
                $('#resetPasswordBtnLoader').hide();
                
                var errorMsg = getTranslation('failed_reset_password');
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
                showForgotMessage('forgotPasswordMessage3', errorMsg, 'danger');
            }
        });
    });
    
    // Helper functions
    function showForgotError(fieldId, message) {
        $('#' + fieldId).text(message).show();
        $('#' + fieldId.replace('Error', '')).addClass('is-invalid');
    }
    
    function showForgotMessage(containerId, message, type) {
        var $msg = $('#' + containerId);
        $msg.removeClass('alert-success alert-danger')
            .addClass('alert-' + type)
            .html(message)
            .show();
    }
    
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
        // Toggle password visibility for login form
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
        
        // Toggle password visibility for forgot password modals
        $(document).on('click', '#toggleForgotNewPassword', function() {
            var passwordInput = $('#forgotNewPassword');
            var icon = $(this);
            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordInput.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
        
        $(document).on('click', '#toggleForgotConfirmPassword', function() {
            var passwordInput = $('#forgotConfirmPassword');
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