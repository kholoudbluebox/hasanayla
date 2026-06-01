<?php 
include 'header.php';
?>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="customer_complaints"><?php echo t('customer_complaints') ?: 'Customer Complaints'; ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="customer_complaints"><?php echo t('customer_complaints') ?: 'Customer Complaints'; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    
    <!-- Customer Complaints Area Start Here -->
    <div class="customer-complaints-area section-space-top">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Header with Add Button (for clients only) -->
                    <div class="complaints-header" id="complaintsHeader" style="display: none;">
                        <h2 data-translate="customer_complaints_section"><?php echo t('customer_complaints_section') ?: 'Customer Complaints Section'; ?></h2>
                        <button id="addComplaintBtn" class="add-complaint-btn" style="display: none;">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    
                    <!-- Category Filter Bar -->
                    <div class="category-filter-bar" id="categoryFilterBar" style="display: none;">
                        <div class="category-filter-scroll">
                            <!-- Categories will be dynamically added here -->
                        </div>
                    </div>
                    
                    <!-- Complaints List -->
                    <div id="complaintsContainer">
                        <div class="loading-spinner" style="text-align: center; padding: 50px;">
                            <i class="fa fa-spinner fa-spin" style="font-size: 40px; color: #075e54;"></i>
                            <p style="margin-top: 15px; color: #666;" data-translate="loading"><?php echo t('loading'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Customer Complaints Area End Here -->

    <!-- Add/Edit Complaint Modal -->
    <div id="complaintModal" class="complaint-modal" style="display: none;">
        <div class="complaint-modal-content">
            <div class="complaint-modal-header">
                <div class="complaint-icon-circle">
                    <i class="fa fa-commenting-o"></i>
                </div>
                <h3 data-translate="add_complaint"><?php echo t('add_complaint') ?: 'Add Complaint'; ?></h3>
            </div>
            <div class="complaint-modal-body">
                <form id="complaintForm">
                    <input type="hidden" id="complaintId" value="">
                    
                    <div class="form-group">
                        <label data-translate="select_section"><?php echo t('select_section') ?: 'Select Section'; ?></label>
                        <select id="complaintJobId" class="form-control" required>
                            <option value="" data-translate="select_section"><?php echo t('select_section') ?: 'Select Section'; ?></option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label data-translate="write_complaint"><?php echo t('write_complaint') ?: 'Write your complaint here...'; ?></label>
                        <textarea id="complaintText" class="form-control" rows="6" placeholder="<?php echo t('write_complaint_placeholder') ?: 'Write your complaint here...'; ?>" required autocomplete="off" autocorrect="off"></textarea>
                    </div>
                    
                    <div id="complaintError" class="error-message" style="display: none;"></div>
                </form>
            </div>
            <div class="complaint-modal-footer">
                <button type="button" id="cancelComplaintBtn" class="btn-cancel" data-translate="cancel"><?php echo t('cancel'); ?></button>
                <button type="button" id="submitComplaintBtn" class="btn-send" data-translate="send"><?php echo t('send') ?: 'Send'; ?></button>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="toast-container"></div>

<?php include 'footer.php'; ?>

<style>
    .customer-complaints-area {
        min-height: 60vh;
        padding-bottom: 80px;
    }
    
    .complaints-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        padding: 20px 30px;
        border-radius: 12px 12px 0 0;
        margin-bottom: 0;
    }
    
    .complaints-header h2 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
    }
    
    .add-complaint-btn {
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: #fff;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .add-complaint-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }
    
    .category-filter-bar {
        background: #f8f9fa;
        padding: 15px 20px;
        border-radius: 0;
        overflow-x: auto;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
    }
    
    .category-filter-scroll {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .category-filter-btn {
        padding: 10px 20px;
        border: 2px solid #4caf50;
        background: #fff;
        color: #4caf50;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .category-filter-btn.active {
        background: #4caf50;
        color: #fff;
    }
    
    .category-filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(76, 175, 80, 0.2);
    }
    
    .category-filter-btn i {
        font-size: 12px;
    }
    
    #complaintsContainer {
        background: #fff;
        border-radius: 0 0 12px 12px;
        padding: 20px;
        min-height: 400px;
    }
    
    .complaint-card {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .complaint-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    .complaint-card-header {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        padding: 15px 20px;
        font-weight: 600;
        font-size: 16px;
    }
    
    .complaint-card-body {
        padding: 20px;
    }
    
    .complaint-info-row {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        gap: 10px;
    }
    
    .complaint-info-row:last-child {
        margin-bottom: 0;
    }
    
    .complaint-info-icon {
        color: #4caf50;
        font-size: 18px;
        width: 24px;
        text-align: center;
    }
    
    .complaint-info-text {
        flex: 1;
        color: #333;
        font-size: 14px;
    }
    
    .complaint-date-time {
        color: #666;
        font-size: 13px;
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .complaint-message {
        background: #f8f9fa;
        border-left: 4px solid #4caf50;
        padding: 15px;
        margin-top: 15px;
        border-radius: 6px;
        color: #333;
        font-size: 14px;
        line-height: 1.6;
    }
    
    .complaint-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #e0e0e0;
    }
    
    .btn-edit-complaint {
        background: #ff9800;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-edit-complaint:hover {
        background: #f57c00;
        transform: translateY(-1px);
    }
    
    .no-complaints {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    
    .no-complaints i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }
    
    .no-complaints p {
        font-size: 16px;
    }
    
    /* Modal Styles */
    .complaint-modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
    }
    
    .complaint-modal-content {
        background-color: #fff;
        margin: 5% auto;
        padding: 0;
        border: none;
        border-radius: 16px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: modalFadeIn 0.3s ease;
    }
    
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .complaint-modal-header {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        padding: 30px;
        text-align: center;
        border-radius: 16px 16px 0 0;
    }
    
    .complaint-icon-circle {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 36px;
    }
    
    .complaint-modal-header h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
    }
    
    .complaint-modal-body {
        padding: 30px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #333;
        font-size: 14px;
    }
    
    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #4caf50;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    }
    
    .form-control textarea {
        resize: vertical;
        min-height: 120px;
    }
    
    .error-message {
        color: #f44336;
        font-size: 13px;
        margin-top: 10px;
        padding: 10px;
        background: #ffebee;
        border-radius: 6px;
        border-left: 4px solid #f44336;
    }
    
    .complaint-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 20px 30px;
        background: #f5f5f5;
        border-top: 1px solid #e8e8e8;
        border-radius: 0 0 16px 16px;
    }
    
    .btn-cancel {
        background: transparent;
        color: #f44336;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-cancel:hover {
        background: #ffebee;
    }
    
    .btn-send {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        border: none;
        padding: 12px 32px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
    }
    
    .btn-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(76, 175, 80, 0.4);
    }
    
    .btn-send:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    /* RTL Support */
    html[dir="rtl"] .complaints-header {
        flex-direction: row-reverse;
    }
    
    html[dir="rtl"] .complaint-info-row {
        flex-direction: row-reverse;
    }
    
    html[dir="rtl"] .complaint-date-time {
        margin-left: 0;
        margin-right: auto;
    }
    
    html[dir="rtl"] .complaint-modal-footer {
        flex-direction: row-reverse;
    }
    
    /* Loading Spinner */
    .loading-spinner {
        text-align: center;
        padding: 50px;
    }
    
    .loading-spinner i {
        font-size: 40px;
        color: #4caf50;
    }
    
    /* Toast Notification Styles */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10001;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 400px;
    }
    
    html[dir="rtl"] .toast-container {
        right: auto;
        left: 20px;
    }
    
    .toast {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 300px;
        animation: toastSlideIn 0.3s ease-out;
        border-left: 4px solid #4caf50;
    }
    
    .toast.toast-success {
        border-left-color: #4caf50;
    }
    
    .toast.toast-error {
        border-left-color: #f44336;
    }
    
    @keyframes toastSlideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    html[dir="rtl"] .toast {
        animation: toastSlideInRTL 0.3s ease-out;
    }
    
    @keyframes toastSlideInRTL {
        from {
            transform: translateX(-400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .toast-icon {
        font-size: 24px;
        flex-shrink: 0;
    }
    
    .toast-success .toast-icon {
        color: #4caf50;
    }
    
    .toast-error .toast-icon {
        color: #f44336;
    }
    
    .toast-content {
        flex: 1;
    }
    
    .toast-title {
        font-weight: 600;
        font-size: 14px;
        color: #333;
        margin-bottom: 4px;
    }
    
    .toast-message {
        font-size: 13px;
        color: #666;
        line-height: 1.4;
    }
    
    .toast-close {
        background: none;
        border: none;
        color: #999;
        font-size: 20px;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    
    .toast-close:hover {
        background: #f5f5f5;
        color: #333;
    }
</style>

<script>
(function($) {
    'use strict';
    
    // Get API base path from PHP
    const API_BASE = "<?php echo API_BASE; ?>";
    
    // Store data
    var categories = [];
    var complaints = [];
    var selectedCategoryId = null; // null = "All"
    var userData = null;
    var isClient = false;
    var isAdmin = false;
    
    // Check user access
    function checkUserAccess() {
        var userDataStr = localStorage.getItem('user_data');
        if (!userDataStr) {
            window.location.href = 'login.php';
            return false;
        }
        
        var data = JSON.parse(userDataStr);
        
        // Check if user is active
        if (data.is_active === 0) {
            localStorage.removeItem('user_data');
            var currentLang = localStorage.getItem('language') || 'ar';
            var message = currentLang === 'ar' 
                ? 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.'
                : 'Your account has been deactivated. Please contact the administrator.';
            alert(message);
            window.location.href = 'login.php';
            return false;
        }
        
        // Check user type: 1 = admin, 2 = employee, 3 = client
        if (data.user_type_id == 3) {
            isClient = true;
        } else if (data.user_type_id == 1 || data.user_type_id == 2) {
            isAdmin = true;
        } else {
            window.location.href = 'index.php';
            return false;
        }
        
        userData = data;
        return data;
    }
    
    // Get current language
    function getCurrentLang() {
        if (window.TranslationSystem && typeof window.TranslationSystem.getCurrentLang === 'function') {
            return window.TranslationSystem.getCurrentLang();
        }
        return localStorage.getItem('language') || 'ar';
    }
    
    // Get translation
    function getTranslation(key, fallback) {
        if (window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
            var translated = window.TranslationSystem.translate(key);
            // If translation is found and different from key, return it
            if (translated && translated !== key) {
                return translated;
            }
        }
        
        // Fallback: if key has underscores and no translation found, format it nicely
        if (key && key.indexOf('_') !== -1) {
            return key.split('_').map(function(word) {
                return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
            }).join(' ');
        }
        
        return fallback || key;
    }
    
    // Show toast notification
    function showToast(message, type, title) {
        type = type || 'success';
        if (!title) {
            title = type === 'success' ? getTranslation('success', 'Success') : getTranslation('error', 'Error');
        }
        
        var icon = type === 'success' ? '<i class="fa fa-check-circle"></i>' : '<i class="fa fa-exclamation-circle"></i>';
        
        var toastId = 'toast_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        var toastHtml = `
            <div id="${toastId}" class="toast toast-${type}">
                <div class="toast-icon">${icon}</div>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    <div class="toast-message">${message}</div>
                </div>
                <button class="toast-close" onclick="closeToast('${toastId}')">&times;</button>
            </div>
        `;
        
        var $container = $('#toastContainer');
        if ($container.length === 0) {
            $container = $('<div id="toastContainer" class="toast-container"></div>').appendTo('body');
        }
        
        $container.append(toastHtml);
        
        setTimeout(function() {
            closeToast(toastId);
        }, 5000);
    }
    
    // Close toast
    window.closeToast = function(toastId) {
        var $toast = $('#' + toastId);
        if ($toast.length) {
            $toast.fadeOut(300, function() {
                $(this).remove();
            });
        }
    };
    
    // Fetch categories
    function fetchCategories() {
        var formData = new FormData();
        formData.append('parent_id', 0);
        
        $.ajax({
            url: API_BASE + 'category_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    categories = response.data;
                    renderCategoryFilters();
                }
            },
            error: function() {
                console.error('Error fetching categories');
            }
        });
    }
    
    // Render category filters
    function renderCategoryFilters() {
        var $filterBar = $('.category-filter-scroll');
        $filterBar.empty();
        
        // Add "All" button
        var allLabel = getCurrentLang() === 'ar' ? 'الكل' : 'All';
        var $allBtn = $('<button>')
            .addClass('category-filter-btn active')
            .attr('data-category-id', 'all')
            .html('<i class="fa fa-check"></i> ' + allLabel)
            .on('click', function() {
                selectedCategoryId = null;
                $('.category-filter-btn').removeClass('active');
                $(this).addClass('active');
                fetchComplaints();
            });
        $filterBar.append($allBtn);
        
        // Add category buttons
        categories.forEach(function(category) {
            var categoryName = getCurrentLang() === 'ar' && category.name_ar ? category.name_ar : (category.name || category.name_en || 'Category');
            var $btn = $('<button>')
                .addClass('category-filter-btn')
                .attr('data-category-id', category.id)
                .text(categoryName)
                .on('click', function() {
                    selectedCategoryId = category.id;
                    $('.category-filter-btn').removeClass('active');
                    $(this).addClass('active');
                    fetchComplaints();
                });
            $filterBar.append($btn);
        });
        
        // Show category filter bar only for admin/employee, not for client (user_type_id = 3)
        if (!isClient) {
            $('#categoryFilterBar').show();
        }
    }
    
    // Fetch complaints
    function fetchComplaints() {
        var formData = new FormData();
        
        if (isClient) {
            formData.append('client_id', userData.id);
        }
        
        if (selectedCategoryId !== null) {
            formData.append('job_id', selectedCategoryId);
        }
        
        $.ajax({
            url: API_BASE + 'customer_complaints_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    complaints = response.data || [];
                    renderComplaints();
                } else {
                    console.error('API returned error:', response.message || 'Unknown error');
                    complaints = [];
                    renderComplaints();
                    if (response.message) {
                        showToast(response.message, 'error');
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching complaints:', error);
                console.error('Status:', status);
                console.error('Response:', xhr.responseText);
                complaints = [];
                renderComplaints();
                
                var errorMsg = getCurrentLang() === 'ar' ? 'حدث خطأ في جلب الشكاوي' : 'Error fetching complaints';
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMsg = response.message;
                    } else if (response.error_details) {
                        errorMsg = response.error_details;
                    }
                } catch(e) {
                    if (xhr.status === 500) {
                        errorMsg = getCurrentLang() === 'ar' ? 'خطأ في الخادم. يرجى المحاولة لاحقاً.' : 'Server error. Please try again later.';
                    } else if (xhr.status === 404) {
                        errorMsg = getCurrentLang() === 'ar' ? 'API غير موجود' : 'API not found';
                    }
                }
                showToast(errorMsg, 'error');
            }
        });
    }
    
    // Render complaints
    function renderComplaints() {
        var $container = $('#complaintsContainer');
        $container.empty();
        
        if (complaints.length === 0) {
            var noComplaintsText = getCurrentLang() === 'ar' ? 'لا توجد شكاوي' : 'No complaints found';
            $container.html(`
                <div class="no-complaints">
                    <i class="fa fa-commenting-o"></i>
                    <p>${noComplaintsText}</p>
                </div>
            `);
            return;
        }
        
        complaints.forEach(function(complaint) {
            // Get category name from API response or fallback to categories array
            var categoryName = 'Unknown';
            if (complaint.category_name) {
                categoryName = complaint.category_name;
            } else if (complaint.job_id) {
                var category = categories.find(function(cat) {
                    return cat.id == complaint.job_id;
                });
                if (category) {
                    categoryName = category.name || 'Category';
                }
            }
            
            // Format date
            var date = new Date(complaint.created_at);
            var dateStr = date.toLocaleDateString(getCurrentLang() === 'ar' ? 'ar-SA' : 'en-US', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            });
            var timeStr = date.toLocaleTimeString(getCurrentLang() === 'ar' ? 'ar-SA' : 'en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
            
            var complaintHtml = `
                <div class="complaint-card" data-complaint-id="${complaint.id}">
                    <div class="complaint-card-header">
                        ${categoryName} ${getCurrentLang() === 'ar' ? 'Section' : 'Section'}
                    </div>
                    <div class="complaint-card-body">
                        <div class="complaint-info-row">
                            <i class="fa fa-user complaint-info-icon"></i>
                            <span class="complaint-info-text">${complaint.client_name || 'Unknown'}</span>
                            <span class="complaint-date-time">
                                <i class="fa fa-clock-o"></i>
                                ${dateStr} - ${timeStr}
                            </span>
                        </div>
                        <div class="complaint-info-row">
                            <i class="fa fa-phone complaint-info-icon"></i>
                            <span class="complaint-info-text">${complaint.client_phone || '-'}</span>
                        </div>
                        <div class="complaint-message">
                            <i class="fa fa-comment-o" style="margin-left: 8px;"></i>
                            ${complaint.complaint_text || ''}
                        </div>
                        ${isClient ? `
                            <div class="complaint-actions">
                                
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
            
            $container.append(complaintHtml);
        });
    }
    
    // Edit complaint (client only)
    window.editComplaint = function(complaintId) {
        var complaint = complaints.find(function(c) {
            return parseInt(c.id) == parseInt(complaintId);
        });
        
        if (!complaint) {
            console.error('Complaint not found:', complaintId);
            showToast(getCurrentLang() === 'ar' ? 'الشكوى غير موجودة' : 'Complaint not found', 'error');
            return;
        }
        
        // Reset form
        $('#complaintError').hide();
        
        // Set complaint ID
        $('#complaintId').val(complaint.id);
        
        // Populate job dropdown first
        var $jobSelect = $('#complaintJobId');
        $jobSelect.empty();
        $jobSelect.append('<option value="">' + getTranslation('select_section', 'Select Section') + '</option>');
        
        categories.forEach(function(category) {
            var categoryName = category.name || 'Category';
            var $option = $('<option>').val(category.id).text(categoryName);
            if (parseInt(category.id) == parseInt(complaint.job_id)) {
                $option.prop('selected', true);
            }
            $jobSelect.append($option);
        });
        
        // Set complaint text
        $('#complaintText').val(complaint.complaint_text || '');
        
        // Update modal title
        var modalTitle = getCurrentLang() === 'ar' ? 'تعديل الشكوى' : 'Edit Complaint';
        $('#complaintModal .complaint-modal-header h3').text(modalTitle);
        
        // Show modal
        $('#complaintModal').show();
    };
    
    // Open add complaint modal
    function openAddComplaintModal() {
        $('#complaintId').val('');
        $('#complaintJobId').val('');
        $('#complaintText').val('');
        $('#complaintError').hide();
        
        var modalTitle = getCurrentLang() === 'ar' ? 'إضافة شكوى' : 'Add Complaint';
        $('#complaintModal .complaint-modal-header h3').text(modalTitle);
        
        // Populate job dropdown
        var $jobSelect = $('#complaintJobId');
        $jobSelect.empty();
        $jobSelect.append('<option value="">' + getTranslation('select_section', 'Select Section') + '</option>');
        
        categories.forEach(function(category) {
            var categoryName = category.name || 'Category';
            $jobSelect.append('<option value="' + category.id + '">' + categoryName + '</option>');
        });
        
        $('#complaintModal').show();
    }
    
    // Submit complaint
    function submitComplaint() {
        var complaintId = $('#complaintId').val();
        var jobId = $('#complaintJobId').val();
        var complaintText = $('#complaintText').val().trim();
        
        // Validation
        if (!complaintText) {
            $('#complaintError').text(getCurrentLang() === 'ar' ? 'يرجى كتابة نص الشكوى' : 'Please enter complaint text').show();
            return;
        }
        
        // For new complaints, job_id is required
        if (!complaintId && !jobId) {
            $('#complaintError').text(getCurrentLang() === 'ar' ? 'يرجى اختيار القسم' : 'Please select a section').show();
            return;
        }
        
        $('#complaintError').hide();
        var btnText = complaintId 
            ? (getCurrentLang() === 'ar' ? 'جاري التحديث...' : 'Updating...')
            : (getCurrentLang() === 'ar' ? 'جاري الإرسال...' : 'Sending...');
        $('#submitComplaintBtn').prop('disabled', true).text(btnText);
        
        var formData = new FormData();
        var url = API_BASE;
        
        if (complaintId) {
            // Update existing complaint
            url += 'customer_complaints_update_api.php';
            formData.append('id', complaintId);
            formData.append('complaint_text', complaintText);
        } else {
            // Insert new complaint
            url += 'customer_complaints_insert_api.php';
            formData.append('job_id', jobId);
            formData.append('client_id', userData.id);
            formData.append('complaint_text', complaintText);
        }
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#submitComplaintBtn').prop('disabled', false);
                
                if (response.status === 'success') {
                    $('#complaintModal').hide();
                    var successMsg = complaintId 
                        ? (getCurrentLang() === 'ar' ? 'تم تحديث الشكوى بنجاح' : 'Complaint updated successfully')
                        : (getCurrentLang() === 'ar' ? 'تم إرسال الشكوى بنجاح' : 'Complaint sent successfully');
                    showToast(successMsg, 'success');
                    
                    // Refresh complaints list
                    fetchComplaints();
                } else {
                    var errorMsg = response.message || (getCurrentLang() === 'ar' ? 'حدث خطأ' : 'An error occurred');
                    $('#complaintError').text(errorMsg).show();
                    $('#submitComplaintBtn').text(getTranslation('send', 'Send'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Error sending/updating complaint:', error);
                console.error('Status:', status);
                console.error('Response:', xhr.responseText);
                
                $('#submitComplaintBtn').prop('disabled', false);
                
                var complaintId = $('#complaintId').val();
                var errorMsg = complaintId 
                    ? (getCurrentLang() === 'ar' ? 'حدث خطأ في التحديث' : 'Error updating complaint')
                    : (getCurrentLang() === 'ar' ? 'حدث خطأ في الإرسال' : 'Error sending complaint');
                
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMsg = response.message;
                    } else if (response.error_details) {
                        errorMsg = response.error_details;
                    }
                } catch(e) {
                    if (xhr.status === 500) {
                        errorMsg = getCurrentLang() === 'ar' ? 'خطأ في الخادم. يرجى المحاولة لاحقاً.' : 'Server error. Please try again later.';
                    } else if (xhr.status === 404) {
                        errorMsg = getCurrentLang() === 'ar' ? 'API غير موجود' : 'API not found';
                    }
                }
                
                $('#complaintError').text(errorMsg).show();
                $('#submitComplaintBtn').text(getTranslation('send', 'Send'));
            }
        });
    }
    
    // Update translations for elements with data-translate
    function updatePageTranslations() {
        // Update all elements with data-translate attribute
        $('[data-translate]').each(function() {
            var $el = $(this);
            var key = $el.attr('data-translate');
            var translated = getTranslation(key);
            
            // Replace underscores with spaces if translation returns the key itself
            if (translated === key && key.indexOf('_') !== -1) {
                translated = key.split('_').map(function(word) {
                    return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                }).join(' ');
            }
            
            // Skip if element is inside a script tag or is a script tag itself
            if ($el.closest('script').length > 0 || $el.is('script')) {
                return;
            }
            
            if ($el.is('input') || $el.is('textarea')) {
                if ($el.attr('placeholder') !== undefined) {
                    $el.attr('placeholder', translated);
                } else {
                    $el.val(translated);
                }
            } else if ($el.is('option')) {
                $el.text(translated);
            } else {
                // For other elements, update text content but preserve HTML structure
                if ($el.children().length === 0) {
                    $el.text(translated);
                } else {
                    // If element has children, only update if it's a direct text node
                    var textNodes = $el.contents().filter(function() {
                        return this.nodeType === 3; // Text node
                    });
                    if (textNodes.length > 0) {
                        textNodes.first().replaceWith(translated);
                    } else {
                        // If no text nodes, prepend or append the translation
                        $el.prepend(translated);
                    }
                }
            }
        });
    }
    
    // Initialize
    $(document).ready(function() {
        if (!checkUserAccess()) {
            return;
        }
        
        // Update translations on page load
        updatePageTranslations();
        
        // Set up translation system override to update page translations on language change
        if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
            var originalUpdateTranslations = window.TranslationSystem.updateTranslations.bind(window.TranslationSystem);
            window.TranslationSystem.updateTranslations = function(lang) {
                originalUpdateTranslations(lang);
                updatePageTranslations();
            };
        }
        
        // Show/hide add button based on user type
        if (isClient) {
            $('#addComplaintBtn').show();
            $('#complaintsHeader').show();
        } else if (isAdmin) {
            $('#complaintsHeader h2').show();
            $('#complaintsHeader').show();
        }
        
        // Fetch categories and complaints
        fetchCategories();
        fetchComplaints();
        
        // Event handlers
        $('#addComplaintBtn').on('click', openAddComplaintModal);
        $('#cancelComplaintBtn').on('click', function() {
            $('#complaintModal').hide();
        });
        $('#submitComplaintBtn').on('click', submitComplaint);
        
        // Close modal on background click
        $('#complaintModal').on('click', function(e) {
            if (e.target === this) {
                $(this).hide();
            }
        });
    });
    
})(jQuery);
</script>
