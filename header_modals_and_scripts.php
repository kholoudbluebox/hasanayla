    
    <!-- Points Modal -->
    <div class="modal flosun-modal fade" id="pointsModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
        <div class="modal-content">
          <button type="button" class="close close-button" data-bs-dismiss="modal" aria-label="Close">
            <span class="close-icon" aria-hidden="true">×</span>
          </button>
          <div class="modal-body" style="text-align: center; padding: 40px 30px;">
            <div style="margin-bottom: 25px;">
              <i class="fa fa-star" style="font-size: 48px; color: #ffd700; margin-bottom: 15px;"></i>
              <h4 style="margin-bottom: 20px; font-weight: 600; color: #333;">AREPoints</h4>
            </div>
            
            <div id="pointsModalContent">
              <div style="margin-bottom: 20px;">
                <p style="color: #666; margin-bottom: 8px; font-size: 14px;">إجمالي النقاط</p>
                <h3 style="font-size: 32px; font-weight: 700; color: #7da04c; margin: 0;" id="pointsModalTotal">0 AREPoints</h3>
              </div>
              
              <div style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <p style="color: #666; margin-bottom: 8px; font-size: 14px;">النقاط القابلة للسحب</p>
                <h4 style="font-size: 24px; font-weight: 600; color: #333; margin: 0;" id="pointsModalWithdrawable">0 AREPoints</h4>
              </div>
              
              <div style="margin-bottom: 25px; padding: 15px; background: #e8f5e9; border-radius: 8px; border: 2px solid #7da04c;">
                <p style="color: #666; margin-bottom: 8px; font-size: 14px;">القيمة النقدية القابلة للسحب</p>
                <h4 style="font-size: 24px; font-weight: 600; color: #7da04c; margin: 0;" id="pointsModalCash">0 JOD</h4>
              </div>
              
              <div style="margin-bottom: 20px;">
                <p style="color: #999; font-size: 12px; margin: 0;">100 AREPoints = 5 JOD</p>
                <p style="color: #999; font-size: 12px; margin: 5px 0 0 0;">الحد الأدنى للسحب: 100 AREPoints</p>
              </div>
              
              <button type="button" class="btn flosun-button secondary-btn theme-color rounded-0" id="sendRedemptionBtn" style="width: 100%; font-weight: 600; margin-top: 10px;" disabled>
                <i class="fa fa-paper-plane" style="margin-left: 8px;"></i>
                <span>إرسال طلب الاسترداد</span>
              </button>
              
              <div id="pointsModalMessage" style="display: none; margin-top: 15px; padding: 10px; border-radius: 4px; font-size: 13px;"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Logout Confirmation Modal -->
    <div class="modal flosun-modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 400px;">
        <div class="modal-content">
          <button type="button" class="close close-button" data-bs-dismiss="modal" aria-label="Close">
            <span class="close-icon" aria-hidden="true">×</span>
          </button>
          <div class="modal-body" style="text-align: center; padding: 40px 30px;">
            <div style="margin-bottom: 20px;">
              <i class="fa fa-sign-out" style="font-size: 48px; color: #7da04c; margin-bottom: 15px;"></i>
            </div>
            <h4 style="margin-bottom: 15px; font-weight: 600;" data-translate="confirm_logout"><?php echo t('confirm_logout'); ?></h4>
            <p style="margin-bottom: 30px; color: #666;" data-translate="logout_message"><?php echo t('logout_message'); ?></p>
            <div style="display: flex; gap: 10px; justify-content: center;">
              <button type="button" class="btn flosun-button secondary-btn theme-color rounded-0" data-bs-dismiss="modal" style="min-width: 100px;" data-translate="cancel"><?php echo t('cancel'); ?></button>
              <button type="button" class="btn flosun-button secondary-btn rounded-0" id="confirmLogoutBtn" style="min-width: 100px; background-color: #dc3545; border-color: #dc3545; color: #fff;" data-translate="logout"><?php echo t('logout'); ?></button>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Account Deactivated Modal -->
    <div class="modal flosun-modal fade" id="accountDeactivatedModal" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
          <div class="modal-body" style="text-align: center; padding: 50px 30px;">
            <div style="margin-bottom: 25px;">
              <div style="width: 80px; height: 80px; margin: 0 auto; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 20px rgba(238, 90, 111, 0.3);">
                <i class="fa fa-ban" style="font-size: 40px; color: #fff;"></i>
              </div>
            </div>
            <h4 style="margin-bottom: 15px; font-weight: 700; color: #333; font-size: 24px;" id="deactivatedModalTitle"></h4>
            <p style="margin-bottom: 35px; color: #666; font-size: 16px; line-height: 1.6;" id="deactivatedModalMessage"></p>
            <button type="button" class="btn flosun-button secondary-btn rounded-0" id="deactivatedModalOkBtn" style="min-width: 150px; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); border: none; color: #fff; font-weight: 600; box-shadow: 0 4px 15px rgba(238, 90, 111, 0.3); transition: all 0.3s ease;"></button>
          </div>
        </div>
      </div>
    </div>
    
    <script>
      // Get constants from PHP (via config.php)
      const IMG_BASE = "<?php echo IMG; ?>";
      const API_BASE = "<?php echo API_BASE; ?>";
      // console.log(IMG_BASE);
      // console.log(API_BASE);
    (function() {
        'use strict';
        
        // Check if user is active (common function for all pages)
        // This function checks both localStorage and database
        function checkUserActive() {
            try {
                var userDataStr = localStorage.getItem('user_data');
                if (!userDataStr) {
                    return true; // No user data, nothing to check
                }
                
                var userData = JSON.parse(userDataStr);
                if (!userData || !userData.id) {
                    return true; // Invalid user data
                }
                
                // First check localStorage (quick check)
                if (userData.is_active === 0) {
                    handleDeactivatedUser();
                    return false;
                }
                
                // Skip database check for pages that have their own validation or heavy chat load
                var currentPage = window.location.pathname;
                if (currentPage.includes('categories-management.php') || 
                    currentPage.includes('my-account.php') ||
                    currentPage.includes('chat.php')) {
                    return true; // Skip database check for these pages
                }
                
                // Then verify with database (async check)
                // Add flag to prevent concurrent calls
                if (window.checkingUserActive) {
                    return true; // Already checking, skip
                }
                window.checkingUserActive = true;
                
                checkUserActiveFromDatabase(userData.id, function(isActive) {
                    window.checkingUserActive = false; // Reset flag
                    if (!isActive) {
                        // Update localStorage
                        userData.is_active = 0;
                        localStorage.setItem('user_data', JSON.stringify(userData));
                        handleDeactivatedUser();
                    } else if (userData.is_active !== 1) {
                        // Update localStorage if status changed
                        userData.is_active = 1;
                        localStorage.setItem('user_data', JSON.stringify(userData));
                    }
                });
                
                return true; // Return true immediately, async check will handle deactivation
            } catch (e) {
                console.error('Error checking user active status:', e);
                return true; // Don't block on error
            }
        }
        
        // Check user active status from database
        function checkUserActiveFromDatabase(userId, callback) {
            if (!userId) {
                if (callback) callback(true);
                return;
            }
            
            $.ajax({
                url: API_BASE + 'users_check_active_api.php',
                type: 'POST',
                data: {
                    user_id: userId
                },
                dataType: 'json',
                timeout: 10000, // 10 second timeout
                success: function(response) {
                    // Reset flag on success
                    if (window.checkingUserActive !== undefined) {
                        window.checkingUserActive = false;
                    }
                    if (response && response.status === 'success') {
                        var isActive = response.is_active === 1;
                        if (callback) callback(isActive);
                    } else {
                        // If API returns error, assume active to avoid blocking user
                        console.warn('Failed to check user active status:', response);
                        if (callback) callback(true);
                    }
                },
                error: function(xhr, status, error) {
                    if (status === 'timeout') {
                        console.warn('Timeout checking user active status - assuming user is active');
                    } else if (status === 'abort') {
                        // Request cancelled — do not log as error
                    } else {
                        console.warn('Error checking user active status from database:', error);
                    }
                    // Always assume active on error to avoid blocking user
                    if (callback) callback(true);
                }
            });
        }
        
        // Handle deactivated user
        function handleDeactivatedUser() {
            // Clear localStorage
            localStorage.removeItem('user_data');
            
            // Get current language for message
            var currentLang = localStorage.getItem('language') || 'ar';
            var title = 'Account Deactivated';
            var message = 'Your account has been deactivated. Please contact the administrator.';
            var okText = 'OK';
            
            // Get translations
            if (window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
                title = window.TranslationSystem.translate('account_deactivated_title', currentLang);
                message = window.TranslationSystem.translate('account_deactivated', currentLang);
                okText = window.TranslationSystem.translate('ok', currentLang);
                
                // If translation returns the key, use fallback
                if (title === 'account_deactivated_title') {
                    title = currentLang === 'ar' ? 'تم إلغاء تفعيل الحساب' : 'Account Deactivated';
                }
                if (message === 'account_deactivated') {
                    message = currentLang === 'ar' 
                        ? 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.'
                        : 'Your account has been deactivated. Please contact the administrator.';
                }
                if (okText === 'ok') {
                    okText = currentLang === 'ar' ? 'موافق' : 'OK';
                }
            } else {
                title = currentLang === 'ar' ? 'تم إلغاء تفعيل الحساب' : 'Account Deactivated';
                message = currentLang === 'ar' 
                    ? 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.'
                    : 'Your account has been deactivated. Please contact the administrator.';
                okText = currentLang === 'ar' ? 'موافق' : 'OK';
            }
            
            // Update modal content
            var modalTitle = document.getElementById('deactivatedModalTitle');
            var modalMessage = document.getElementById('deactivatedModalMessage');
            var modalOkBtn = document.getElementById('deactivatedModalOkBtn');
            
            if (modalTitle) {
                modalTitle.textContent = title;
                // Set RTL direction for Arabic
                if (currentLang === 'ar') {
                    modalTitle.style.direction = 'rtl';
                    modalTitle.style.textAlign = 'center';
                } else {
                    modalTitle.style.direction = 'ltr';
                    modalTitle.style.textAlign = 'center';
                }
            }
            
            if (modalMessage) {
                modalMessage.textContent = message;
                // Set RTL direction for Arabic
                if (currentLang === 'ar') {
                    modalMessage.style.direction = 'rtl';
                    modalMessage.style.textAlign = 'center';
                } else {
                    modalMessage.style.direction = 'ltr';
                    modalMessage.style.textAlign = 'center';
                }
            }
            
            // Update OK button text
            if (modalOkBtn) {
                modalOkBtn.textContent = okText;
            }
            
            // Show modal
            var modalElement = document.getElementById('accountDeactivatedModal');
            if (modalElement) {
                // Use Bootstrap 5 modal if available
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    var modal = new bootstrap.Modal(modalElement, {
                        backdrop: 'static',
                        keyboard: false
                    });
                    modal.show();
                } else if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                    // Fallback to jQuery Bootstrap modal
                    jQuery(modalElement).modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    jQuery(modalElement).modal('show');
                } else {
                    // Last resort: use alert
                    alert(message);
                    window.location.href = 'login.php';
                    return;
                }
                
                // Handle OK button click
                if (modalOkBtn) {
                    modalOkBtn.onclick = function() {
                        // Hide modal
                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            var modalInstance = bootstrap.Modal.getInstance(modalElement);
                            if (modalInstance) {
                                modalInstance.hide();
                            }
                        } else if (typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                            jQuery(modalElement).modal('hide');
                        }
                        
                        // Redirect to login
                        setTimeout(function() {
                            window.location.href = 'login.php';
                        }, 300);
                    };
                }
                
                // Also handle modal close event (if user clicks outside or ESC)
                modalElement.addEventListener('hidden.bs.modal', function() {
                    window.location.href = 'login.php';
                }, { once: true });
            } else {
                // Fallback to alert if modal not found
                alert(message);
                window.location.href = 'login.php';
            }
        }
        
        // Check if user is logged in
        function checkUserLogin() {
            try {
                // First check if user is active
                if (!checkUserActive()) {
                    return false;
                }
                
                var userDataStr = localStorage.getItem('user_data');
                if (userDataStr) {
                    var userData = JSON.parse(userDataStr);
                    
                    if (userData && userData.name) {
                        // User is logged in - show user menu
                        showUserMenu(userData);
                        return true;
                    }
                }
            } catch (e) {
                console.error('Error checking user login:', e);
            }
            
            // User is not logged in - show login/register menu
            showGuestMenu();
            return false;
        }
        
        // Get user data from localStorage (returns user data object or null)
        // This function is used by other pages like my-account.php
        function getUserData() {
            try {
                var userDataStr = localStorage.getItem('user_data');
                if (userDataStr) {
                    var userData = JSON.parse(userDataStr);
                    if (userData && userData.id) {
                        return userData;
                    }
                }
            } catch (e) {
                console.error('Error getting user data:', e);
            }
            return null;
        }
        
        // Make functions globally accessible
        window.checkUserLogin = checkUserLogin;
        window.getUserData = getUserData;
        
        // Show menu for logged in user
        function showUserMenu(userData) {
            // Hide login/register items
            var loginMenuItem = document.getElementById('loginMenuItem');
            var registerMenuItem = document.getElementById('registerMenuItem');
            if (loginMenuItem) loginMenuItem.style.display = 'none';
            if (registerMenuItem) registerMenuItem.style.display = 'none';
            
            // Show user menu items
            var userNameMenuItem = document.getElementById('userNameMenuItem');
            var editAccountMenuItem = document.getElementById('editAccountMenuItem');
            var promotionalMediaMenuItem = document.getElementById('promotionalMediaMenuItem');
            var myOrdersMenuItem = document.getElementById('myOrdersMenuItem');
            var wishlistMenuItem = document.getElementById('wishlistMenuItem');
            var logoutMenuItem = document.getElementById('logoutMenuItem');
            var userNameDisplay = document.getElementById('userNameDisplay');
            var userMenuLink = document.getElementById('userMenuLink');
            
            // Update user name display with profile image if available
            if (userNameDisplay) {
                var displayText = userData.name || 'User';
                
                // Check if user has a profile image
                if (userData.image && userData.image.trim() !== '') {
                    // Use IMG constant from config.php
                    const IMG_BASE = '<?php echo IMG; ?>';
                    var imageUrl = IMG_BASE + userData.image;
                    
                    // Create image element with fallback
                    var img = document.createElement('img');
                    img.src = imageUrl;
                    img.alt = displayText;
                    img.style.cssText = 'width: 30px; height: 30px; border-radius: 50%; object-fit: cover; vertical-align: middle; margin-right: 10px; display: inline-block;';
                    img.onerror = function() {
                        // If image fails to load, remove it
                        this.style.display = 'none';
                    };
                    
                    // Clear and add image + name
                    userNameDisplay.innerHTML = '';
                    userNameDisplay.appendChild(img);
                    userNameDisplay.appendChild(document.createTextNode(' ' + displayText));
                } else {
                    // No image - just show name
                    userNameDisplay.textContent = displayText;
                }
            }
            
            if (userNameMenuItem) userNameMenuItem.style.display = 'block';
            if (editAccountMenuItem) editAccountMenuItem.style.display = 'block';
            
            // Show points banner menu item only for admin (user_type_id = 1)
            if (pointsBannerMenuItem && userData.user_type_id == 1) {
                pointsBannerMenuItem.style.display = 'block';
            } else if (pointsBannerMenuItem) {
                pointsBannerMenuItem.style.display = 'none';
            }

            // Show welcome image update menu item only for admin (user_type_id = 1)
            var welcomeImageMenuItem = document.getElementById('welcomeImageMenuItem');
            if (welcomeImageMenuItem && userData.user_type_id == 1) {
                welcomeImageMenuItem.style.display = 'block';
            } else if (welcomeImageMenuItem) {
                welcomeImageMenuItem.style.display = 'none';
            }
            
            // Show Orders in top bar (desktop + mobile) for admin and employee (user_type_id = 1 or 2)
            var ordersHeaderMenuItem = document.getElementById('ordersHeaderMenuItem');
            var ordersMobileMenuItem = document.getElementById('ordersMobileMenuItem');
            if (ordersHeaderMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2)) {
                ordersHeaderMenuItem.style.display = 'block';
            } else if (ordersHeaderMenuItem) {
                ordersHeaderMenuItem.style.display = 'none';
            }
            if (ordersMobileMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2)) {
                ordersMobileMenuItem.style.display = 'block';
            } else if (ordersMobileMenuItem) {
                ordersMobileMenuItem.style.display = 'none';
            }
            
            // Show users management menu item only for admin (user_type_id = 1)
            var usersManagementMenuItem = document.getElementById('usersManagementMenuItem');
            if (usersManagementMenuItem && userData.user_type_id == 1) {
                usersManagementMenuItem.style.display = 'block';
            } else if (usersManagementMenuItem) {
                usersManagementMenuItem.style.display = 'none';
            }
            
            // Show points statistics menu item for admin only (user_type_id = 1)
            var pointsStatisticsMenuItem = document.getElementById('pointsStatisticsMenuItem');
            if (pointsStatisticsMenuItem && userData.user_type_id == 1) {
                pointsStatisticsMenuItem.style.display = 'block';
            } else if (pointsStatisticsMenuItem) {
                pointsStatisticsMenuItem.style.display = 'none';
            }
            
            // Show customer complaints: admin (1) views/manages complaints; client (3) can apply for a complaint
            var customerComplaintsMenuItem = document.getElementById('customerComplaintsMenuItem');
            if (customerComplaintsMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 3)) {
                customerComplaintsMenuItem.style.display = 'block';
            } else if (customerComplaintsMenuItem) {
                customerComplaintsMenuItem.style.display = 'none';
            }
            
            // Show categories management menu item only for admin (user_type_id = 1)
            var categoriesManagementMenuItem = document.getElementById('categoriesManagementMenuItem');
            if (categoriesManagementMenuItem && userData.user_type_id == 1) {
                categoriesManagementMenuItem.style.display = 'block';
            } else if (categoriesManagementMenuItem) {
                categoriesManagementMenuItem.style.display = 'none';
            }
            
            // Hide "My Orders" menu item for admin and employee (user_type_id = 1 or 2)
            if (myOrdersMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2)) {
                myOrdersMenuItem.style.display = 'none';
            } else if (myOrdersMenuItem) {
                myOrdersMenuItem.style.display = 'block';
            }
            
            if (wishlistMenuItem) wishlistMenuItem.style.display = 'block';
            if (logoutMenuItem) logoutMenuItem.style.display = 'block';
            
            // Hide "My Orders" in header menu (desktop and mobile) for admin and employee (user_type_id = 1 or 2)
            var myOrdersHeaderMenuItem = document.getElementById('myOrdersHeaderMenuItem');
            var myOrdersMobileMenuItem = document.getElementById('myOrdersMobileMenuItem');
            if (myOrdersHeaderMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2)) {
                myOrdersHeaderMenuItem.style.display = 'none';
            } else if (myOrdersHeaderMenuItem) {
                myOrdersHeaderMenuItem.style.display = 'block';
            }
            if (myOrdersMobileMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2)) {
                myOrdersMobileMenuItem.style.display = 'none';
            } else if (myOrdersMobileMenuItem) {
                myOrdersMobileMenuItem.style.display = 'block';
            }
            
            // Hide points badge for admin and employee (user_type_id = 1 or 2)
            var pointsBadgeContainer = document.getElementById('pointsBadgeContainer');
            if (pointsBadgeContainer && (userData.user_type_id == 1 || userData.user_type_id == 2)) {
                pointsBadgeContainer.style.display = 'none';
            }
            
            // Keep menu link as icon only (revert to original)
            if (userMenuLink) {
                var menuText = userMenuLink.querySelector('.menu-text');
                if (menuText) {
                    menuText.innerHTML = '<i class="fa fa-user"></i>';
                }
            }
            
            // Update translations for dynamically shown menu items
            if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
                setTimeout(function() {
                    window.TranslationSystem.updateTranslations();
                }, 100);
            }
        }
        
        // Show menu for guest (not logged in)
        function showGuestMenu() {
            // Show login/register items
            var loginMenuItem = document.getElementById('loginMenuItem');
            var registerMenuItem = document.getElementById('registerMenuItem');
            if (loginMenuItem) loginMenuItem.style.display = 'block';
            if (registerMenuItem) registerMenuItem.style.display = 'block';
            
            // Hide user menu items
            var userNameMenuItem = document.getElementById('userNameMenuItem');
            var editAccountMenuItem = document.getElementById('editAccountMenuItem');
            var promotionalMediaMenuItem = document.getElementById('promotionalMediaMenuItem');
            var myOrdersMenuItem = document.getElementById('myOrdersMenuItem');
            var wishlistMenuItem = document.getElementById('wishlistMenuItem');
            var logoutMenuItem = document.getElementById('logoutMenuItem');
            var userMenuLink = document.getElementById('userMenuLink');
            
            if (userNameMenuItem) userNameMenuItem.style.display = 'none';
            if (editAccountMenuItem) editAccountMenuItem.style.display = 'none';
            if (pointsBannerMenuItem) pointsBannerMenuItem.style.display = 'none';
            var welcomeImageMenuItemEl = document.getElementById('welcomeImageMenuItem');
            if (welcomeImageMenuItemEl) welcomeImageMenuItemEl.style.display = 'none';
            var usersManagementMenuItem = document.getElementById('usersManagementMenuItem');
            if (usersManagementMenuItem) usersManagementMenuItem.style.display = 'none';
            var pointsStatisticsMenuItem = document.getElementById('pointsStatisticsMenuItem');
            if (pointsStatisticsMenuItem) pointsStatisticsMenuItem.style.display = 'none';
            var customerComplaintsMenuItem = document.getElementById('customerComplaintsMenuItem');
            if (customerComplaintsMenuItem) customerComplaintsMenuItem.style.display = 'none';
            if (myOrdersMenuItem) myOrdersMenuItem.style.display = 'none';
            if (wishlistMenuItem) wishlistMenuItem.style.display = 'none';
            if (logoutMenuItem) logoutMenuItem.style.display = 'none';
            
            // Hide "My Orders" and "Orders" (top bar) in header menu (desktop and mobile)
            var myOrdersHeaderMenuItem = document.getElementById('myOrdersHeaderMenuItem');
            var myOrdersMobileMenuItem = document.getElementById('myOrdersMobileMenuItem');
            var ordersHeaderMenuItem = document.getElementById('ordersHeaderMenuItem');
            var ordersMobileMenuItem = document.getElementById('ordersMobileMenuItem');
            if (myOrdersHeaderMenuItem) myOrdersHeaderMenuItem.style.display = 'none';
            if (myOrdersMobileMenuItem) myOrdersMobileMenuItem.style.display = 'none';
            if (ordersHeaderMenuItem) ordersHeaderMenuItem.style.display = 'none';
            if (ordersMobileMenuItem) ordersMobileMenuItem.style.display = 'none';
            
            // Reset menu link text to icon only
            if (userMenuLink) {
                var menuText = userMenuLink.querySelector('.menu-text');
                if (menuText) {
                    menuText.innerHTML = '<i class="fa fa-user"></i>';
                }
            }
        }
        
        // Handle logout
        function handleLogout() {
            // Clear user data from localStorage
            localStorage.removeItem('user_data');
            localStorage.removeItem('remembered_phone');
            localStorage.removeItem('remember_me');
            
            // Redirect to login page
            window.location.href = 'login.php';
        }
        
        // Show logout confirmation modal
        function showLogoutModal() {
            // Check if Bootstrap modal is available
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var modalElement = document.getElementById('logoutModal');
                var modal = new bootstrap.Modal(modalElement);
                modal.show();
            } else {
                // Fallback: use jQuery if Bootstrap JS not loaded yet
                $('#logoutModal').modal('show');
            }
        }
        
        // Initialize on page load
        // Periodic check for user active status (every 2 minutes)
        // Flag to prevent multiple intervals
        var periodicActiveCheckInterval = null;
        
        function startPeriodicActiveCheck() {
            // Stop existing interval if any
            if (periodicActiveCheckInterval) {
                clearInterval(periodicActiveCheckInterval);
            }
            
            // Only start if not on my-account.php (which has its own checks)
            var currentPage = window.location.pathname;
            if (currentPage.includes('my-account.php')) {
                return; // Don't run periodic check on my-account.php
            }
            
            periodicActiveCheckInterval = setInterval(function() {
                checkUserActive();
            }, 120000); // Check every 2 minutes
        }
        
        // Flag to prevent multiple initializations
        var userMenuInitialized = false;
        
        function initUserMenu() {
            // Prevent multiple initializations
            if (userMenuInitialized) {
                return;
            }
            userMenuInitialized = true;
            
            // Check user active status first
            checkUserActive();
            checkUserLogin();
            
            // Start periodic check (will skip on my-account.php)
            startPeriodicActiveCheck();
            
            // Attach logout handler - show modal instead of direct logout
            var logoutLink = document.getElementById('logoutLink');
            if (logoutLink) {
                logoutLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    showLogoutModal();
                });
            }
            
            
            // Attach confirm logout button handler
            var confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
            if (confirmLogoutBtn) {
                confirmLogoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Close modal first
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        var modalElement = document.getElementById('logoutModal');
                        var modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) {
                            modal.hide();
                        }
                    } else {
                        $('#logoutModal').modal('hide');
                    }
                    // Then logout
                    handleLogout();
                });
            }
        }
        
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initUserMenu);
        } else {
            initUserMenu();
        }
        
        // Listen for user data updates (from edit account page)
        window.addEventListener('userDataUpdated', function() {
            checkUserLogin();
            loadUserPoints(); // Reload points when user data is updated
        });
    })();
    
    // ============================================
    // AREPoints System
    // ============================================
    (function() {
        'use strict';
        // Get constants from PHP (via config.php)
        var currentClientId = null;
        var pointsData = {
            total_points: 0,
            withdrawable_points: 0,
            withdrawable_cash: 0
        };
        
        // Get client ID from localStorage
        function getClientId() {
            try {
                var userDataStr = localStorage.getItem('user_data');
                if (userDataStr) {
                    var userData = JSON.parse(userDataStr);
                    return userData.id || null;
                }
            } catch (e) {
                console.error('Error getting client ID:', e);
            }
            return null;
        }
        
        // Load user points
        function loadUserPoints() {
            currentClientId = getClientId();
            if (!currentClientId) {
                hidePointsBadge();
                return;
            }
            
            // Check user type - hide points for admin and employee (user_type_id = 1 or 2)
            try {
                var userDataStr = localStorage.getItem('user_data');
                if (userDataStr) {
                    var userData = JSON.parse(userDataStr);
                    if (userData.user_type_id == 1 || userData.user_type_id == 2) {
                        hidePointsBadge();
                        return;
                    }
                }
            } catch (e) {
                console.error('Error checking user type:', e);
            }
            
            var formData = new FormData();
            formData.append('client_id', currentClientId);
            
            fetch(API_BASE + 'points_fetch_api.php', {
                method: 'POST',
                body: formData
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (data.status === 'success' && data.data) {
                    pointsData = data.data;
                    updatePointsBadge();
                    showPointsBadge();
                } else {
                    hidePointsBadge();
                }
            })
            .catch(function(error) {
                console.error('Error loading points:', error);
                hidePointsBadge();
            });
        }
        
        // Update points badge
        function updatePointsBadge() {
            var badgeText = document.getElementById('pointsBadgeText');
            if (badgeText) {
                badgeText.textContent = pointsData.total_points;
            }
        }
        
        // Show points badge
        function showPointsBadge() {
            var badgeContainer = document.getElementById('pointsBadgeContainer');
            if (badgeContainer) {
                badgeContainer.style.display = 'block';
            }
        }
        
        // Hide points badge
        function hidePointsBadge() {
            var badgeContainer = document.getElementById('pointsBadgeContainer');
            if (badgeContainer) {
                badgeContainer.style.display = 'none';
            }
        }
        
        // Update points modal
        function updatePointsModal() {
            var modalTotal = document.getElementById('pointsModalTotal');
            var modalWithdrawable = document.getElementById('pointsModalWithdrawable');
            var modalCash = document.getElementById('pointsModalCash');
            var sendBtn = document.getElementById('sendRedemptionBtn');
            
            if (modalTotal) {
                modalTotal.textContent = pointsData.total_points + ' AREPoints';
            }
            if (modalWithdrawable) {
                modalWithdrawable.textContent = pointsData.withdrawable_points + ' AREPoints';
            }
            if (modalCash) {
                modalCash.textContent = pointsData.withdrawable_cash + ' JOD';
            }
            if (sendBtn) {
                sendBtn.disabled = pointsData.withdrawable_points < 100;
            }
        }
        
        // Open points modal
        function openPointsModal() {
            updatePointsModal();
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var modal = new bootstrap.Modal(document.getElementById('pointsModal'));
                modal.show();
            } else {
                jQuery('#pointsModal').modal('show');
            }
        }
        
        // Handle points badge click
        var pointsBadgeLink = document.getElementById('pointsBadgeLink');
        if (pointsBadgeLink) {
            pointsBadgeLink.addEventListener('click', function(e) {
                e.preventDefault();
                openPointsModal();
            });
        }
        
        // Handle redemption request
        var sendRedemptionBtn = document.getElementById('sendRedemptionBtn');
        if (sendRedemptionBtn) {
            sendRedemptionBtn.addEventListener('click', function() {
                if (!currentClientId || pointsData.withdrawable_points < 100) {
                    return;
                }
                
                var formData = new FormData();
                formData.append('client_id', currentClientId);
                formData.append('points', pointsData.withdrawable_points);
                
                sendRedemptionBtn.disabled = true;
                sendRedemptionBtn.innerHTML = '<i class="fa fa-spinner fa-spin" style="margin-left: 8px;"></i> <span>جاري الإرسال...</span>';
                
                fetch(API_BASE + 'points_redeem_api.php', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Authorization': 'Bearer AREvents_Mobile_App_Token_2024_Secure'
                    }
                })
                .then(function(response) {
                    // Check if response is ok
                    if (!response.ok) {
                        return response.text().then(function(text) {
                            try {
                                return JSON.parse(text);
                            } catch (e) {
                                throw new Error('Server error: ' + response.status + ' ' + response.statusText);
                            }
                        });
                    }
                    return response.json();
                })
                .then(function(data) {
                    var messageDiv = document.getElementById('pointsModalMessage');
                    if (data.status === 'success') {
                        if (messageDiv) {
                            messageDiv.className = 'alert alert-success';
                            messageDiv.textContent = 'تم إرسال طلب الاسترداد بنجاح! سيتم التواصل معك قريباً.';
                            messageDiv.style.display = 'block';
                        }
                        
                        // Reload points
                        setTimeout(function() {
                            loadUserPoints();
                            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                                var modal = bootstrap.Modal.getInstance(document.getElementById('pointsModal'));
                                if (modal) {
                                    setTimeout(function() {
                                        modal.hide();
                                    }, 2000);
                                }
                            } else {
                                setTimeout(function() {
                                    jQuery('#pointsModal').modal('hide');
                                }, 2000);
                            }
                        }, 2000);
                    } else {
                        if (messageDiv) {
                            messageDiv.className = 'alert alert-danger';
                            messageDiv.textContent = data.message || 'حدث خطأ. يرجى المحاولة مرة أخرى.';
                            messageDiv.style.display = 'block';
                        }
                        sendRedemptionBtn.disabled = false;
                        sendRedemptionBtn.innerHTML = '<i class="fa fa-paper-plane" style="margin-left: 8px;"></i> <span>إرسال طلب الاسترداد</span>';
                    }
                })
                .catch(function(error) {
                    console.error('Error sending redemption request:', error);
                    var messageDiv = document.getElementById('pointsModalMessage');
                    if (messageDiv) {
                        messageDiv.className = 'alert alert-danger';
                        messageDiv.textContent = 'حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.';
                        messageDiv.style.display = 'block';
                    }
                    sendRedemptionBtn.disabled = false;
                    sendRedemptionBtn.innerHTML = '<i class="fa fa-paper-plane" style="margin-left: 8px;"></i> <span>إرسال طلب الاسترداد</span>';
                });
            });
        }
        
        // Initialize on page load
        function initPointsSystem() {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(loadUserPoints, 500);
                });
            } else {
                setTimeout(loadUserPoints, 500);
            }
        }
        
        initPointsSystem();
        
        // Reload points periodically (every 30 seconds)
        setInterval(function() {
            if (currentClientId) {
                loadUserPoints();
            }
        }, 30000);
    })();
    
    // ============================================
    // Welcome Message Image Fetch and Display
    // ============================================
    (function() {
        'use strict';
        
        // Get constants from PHP (via config.php)
        
        // Fetch welcome message from API
        function fetchWelcomeMessage() {
            var apiUrl = API_BASE + 'welcome_message_fetch_api.php';
            
            fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(function(data) {
                if (data.status === 'success' && data.data && data.data.message) {
                    displayWelcomeMessage(data.data.message);
                } else {
                    // No welcome message found or error
                    console.log('No welcome message available');
                }
            })
            .catch(function(error) {
                console.error('Error fetching welcome message:', error);
                // Silently fail - don't show error to user
            });
        }
        
        // Display welcome message image
        function displayWelcomeMessage(imageFilename) {
            if (!imageFilename || imageFilename.trim() === '') {
                return;
            }
            
            var container = document.getElementById('welcomeMessageContainer');
            var image = document.getElementById('welcomeMessageImage');
            
            if (!container || !image) {
                return;
            }
            
            // Build image URL using IMG constant
            var imageUrl = IMG_BASE + imageFilename;
            
            // Set image source
            image.src = imageUrl;
            image.alt = 'Welcome Message';
            
            // Handle image load success
            image.onload = function() {
                container.style.display = 'flex';
                image.style.display = 'block';
            };
            
            // Handle image load error
            image.onerror = function() {
                // Hide container if image fails to load
                container.style.display = 'none';
                image.style.display = 'none';
            };
        }
        
        // Initialize welcome message on page load
        function initWelcomeMessage() {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', fetchWelcomeMessage);
            } else {
                fetchWelcomeMessage();
            }
        }
        
        // Start initialization
        initWelcomeMessage();
    })();
    
    // ============================================
    // Desktop & Mobile Menu Smooth Scroll Handler
    // ============================================
    (function() {
        'use strict';
        // Get constants from PHP (via config.php)
        // Smooth scroll function
        function smoothScrollToSection(targetId, delay) {
            delay = delay || 0;
            
            setTimeout(function() {
                if (typeof jQuery === 'undefined') {
                    // Fallback if jQuery not available
                    var target = document.getElementById(targetId);
                    if (target) {
                        var header = document.querySelector('.header-sticky, .main-header, .main-header-area');
                        var headerHeight = header ? header.offsetHeight : 100;
                        var scrollPos = target.offsetTop - headerHeight;
                        window.scrollTo({
                            top: scrollPos,
                            behavior: 'smooth'
                        });
                    }
                    return;
                }
                
                var $target = jQuery('#' + targetId);
                if ($target.length) {
                    // Get header height for offset
                    var $header = jQuery('.header-sticky, .main-header, .main-header-area');
                    var headerHeight = $header.length ? $header.outerHeight() : 100;
                    
                    // Calculate scroll position
                    var scrollPos = $target.offset().top - headerHeight;
                    
                    // Smooth scroll
                    jQuery('html, body').animate({
                        scrollTop: scrollPos
                    }, 600);
                }
            }, delay);
        }
        
        // Handle menu link clicks
        function handleMenuClick(e, href) {
            // Skip if it's chat.php or language switcher
            if (href.indexOf('chat.php') !== -1 || href.indexOf('lang=') !== -1 || (href.indexOf('?') === 0 && href.indexOf('#') === -1)) {
                return false;
            }
            
            // Check if link contains a hash
            if (href.indexOf('#') === -1) {
                // No hash, let it navigate normally
                return false;
            }
            
            // Extract hash from href
            var hashIndex = href.indexOf('#');
            var hash = href.substring(hashIndex + 1);
            
            if (!hash) {
                return false;
            }
            
            // Check current page
            var currentPage = window.location.pathname;
            var isIndexPage = currentPage.endsWith('index.php') || currentPage.endsWith('/') || currentPage === '';
            
            e.preventDefault();
            
            // If we're on index.php, scroll directly
            if (isIndexPage) {
                smoothScrollToSection(hash, 0);
                return true;
            }
            
            // We're on another page, redirect to index.php#section
            // The footer.php script will handle scrolling after page load
            window.location.href = 'index.php#' + hash;
            return true;
        }
        
        // Initialize menu scroll handlers
        function initMenuScroll() {
            // Wait for jQuery to be available
            if (typeof jQuery === 'undefined') {
                setTimeout(initMenuScroll, 100);
                return;
            }
            
            var $mobileMenu = jQuery('.mobile-menu');
            var $desktopMenu = jQuery('.main-nav ul.nav');
            var $offCanvasWrapper = jQuery('.off-canvas-wrapper');
            
            // Handle desktop menu clicks (only menu navigation links)
            $desktopMenu.on('click', 'a[href*="#"]', function(e) {
                var $link = jQuery(this);
                var href = $link.attr('href');
                
                // Only handle navigation menu links (skip user menu, language switcher, etc.)
                if ($link.closest('#userMenuContainer').length || 
                    $link.attr('id') === 'langSwitch' || 
                    $link.attr('id') === 'userMenuLink') {
                    return;
                }
                
                if (handleMenuClick(e, href)) {
                    // Scroll handled
                }
            });
            
            // Handle mobile menu clicks
            $mobileMenu.on('click', 'a[href*="#"]', function(e) {
                var $link = jQuery(this);
                var href = $link.attr('href');
                
                // Skip language switcher
                if ($link.attr('id') === 'langSwitchMobile') {
                    return;
                }
                
                // Close mobile menu first
                $offCanvasWrapper.removeClass('open');
                
                if (handleMenuClick(e, href)) {
                    // If we're staying on the same page, add delay for menu close animation
                    var hash = href.split('#')[1];
                    if (hash && !href.includes('index.php')) {
                        smoothScrollToSection(hash, 300);
                    }
                }
            });
        }
        
        // Initialize when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initMenuScroll);
        } else {
            initMenuScroll();
        }
    })();
    </script>
