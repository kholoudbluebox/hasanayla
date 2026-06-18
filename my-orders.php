<?php 
include 'header.php';
?>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" data-translate="my_orders"><?php echo t('my_orders'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li data-translate="my_orders"><?php echo t('my_orders'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    
    <!-- My Orders Area Start Here -->
    <div class="my-orders-area section-space-top">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Orders List -->
                    <div id="ordersContainer">
                        <div class="loading-spinner" style="text-align: center; padding: 50px;">
                            <i class="fa fa-spinner fa-spin" style="font-size: 40px; color: #075e54;"></i>
                            <p style="margin-top: 15px; color: #666;" data-translate="loading_orders"><?php echo t('loading_orders'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- My Orders Area End Here -->

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="toast-container"></div>

<?php include 'footer.php'; ?>

<?php
// Server-side translations for table (matches page language from session)
$T = function($k) { return htmlspecialchars(t($k), ENT_QUOTES, 'UTF-8'); };
?>
<script>
window.MY_ORDERS_T = {
    order_number: "<?php echo $T('order_number'); ?>",
    date: "<?php echo $T('date'); ?>",
    status: "<?php echo $T('status'); ?>",
    products: "<?php echo $T('products'); ?>",
    total: "<?php echo $T('total'); ?>",
    payment_methods: "<?php echo $T('payment_methods'); ?>",
    search: "<?php echo $T('search_orders'); ?>",
    copy: "<?php echo $T('copy'); ?>",
    excel: "<?php echo $T('excel'); ?>",
    print: "<?php echo $T('print'); ?>",
    rejection_reason: "<?php echo $T('rejection_reason'); ?>",
    no_products: "<?php echo $T('no_products'); ?>",
    status_in_progress: "<?php echo $T('status_in_progress'); ?>",
    status_ready: "<?php echo $T('status_ready'); ?>",
    status_delivery: "<?php echo $T('status_delivery'); ?>",
    status_delivered: "<?php echo $T('status_delivered'); ?>",
    status_cancelled: "<?php echo $T('status_cancelled'); ?>",
    category_printing: "<?php echo $T('category_printing'); ?>",
    category_balloons: "<?php echo $T('category_balloons'); ?>",
    category_flowers: "<?php echo $T('category_flowers'); ?>",
    category_farms: "<?php echo $T('category_farms'); ?>",
    category_events: "<?php echo $T('category_events'); ?>",
    category_babys: "<?php echo $T('category_babys'); ?>",
    category_items: "<?php echo $T('category_items'); ?>",
    payment_cash_on_delivery: "<?php echo $T('payment_cash_on_delivery'); ?>",
    payment_online: "<?php echo $T('payment_online'); ?>",
    payment_card: "<?php echo $T('payment_card'); ?>"
};
</script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
    .my-orders-area {
        min-height: 60vh;
        padding-bottom: 80px;
    }
    
    .table-container {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin: 0 auto;
        max-width: 100%;
        padding: 20px;
    }
    
    .dataTables_wrapper { width: 100%; }
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter { margin-bottom: 15px; }
    .dataTables_wrapper .dataTables_filter input {
        margin-left: 8px;
        border-radius: 6px;
        border: 1px solid #e0e0e0;
        padding: 6px 10px;
    }
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate { margin-top: 15px; }
    
    table.dataTable { width: 100%; border-collapse: collapse; margin: 0; }
    table.dataTable thead th {
        padding: 15px;
        text-align: center;
        font-weight: 600;
        font-size: 14px;
        background: linear-gradient(135deg, #075e54 0%, #0a7d6e 100%);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.2);
    }
    table.dataTable tbody td {
        padding: 15px;
        font-size: 14px;
        color: #333;
        vertical-align: middle;
        text-align: center;
    }
    table.dataTable tbody tr:hover { background: #f9f9f9; }
    
    table.dataTable tbody tr.order-row-highlight {
        background: #e8f5e9 !important;
        box-shadow: inset 0 0 0 2px #4caf50;
    }
    
    table.dataTable tbody tr.order-row-highlight td {
        background: transparent !important;
    }
    
    .dt-buttons {
        margin-bottom: 20px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    .dt-buttons .btn {
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .dt-buttons .btn-outline-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        color: #fff;
    }
    .dt-buttons .btn-outline-secondary:hover {
        background: linear-gradient(135deg, #5a6268 0%, #495057 100%);
        color: #fff;
    }
    .dt-buttons .btn-outline-success {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
    }
    .dt-buttons .btn-outline-success:hover {
        background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%);
        color: #fff;
    }
    .dt-buttons .btn-outline-primary {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
        color: #fff;
    }
    .dt-buttons .btn-outline-primary:hover {
        background: linear-gradient(135deg, #1976D2 0%, #1565C0 100%);
        color: #fff;
    }
    html[dir="rtl"] .dt-buttons { flex-direction: row-reverse; }
    
    /* Table footer total */
    table.dataTable tfoot {
        background: #f8f9fa;
    }
    table.dataTable tfoot td {
        font-weight: 600;
        font-size: 16px;
        padding: 15px !important;
        color: #000 !important;
        border-top: 2px solid #075e54 !important;
        background-color: #f8f9fa !important;
    }
    table.dataTable tfoot td[id*="_total"] {
        font-weight: 700;
        text-align: center !important;
        color: #075e54 !important;
    }
    html[dir="rtl"] table.dataTable tfoot td[colspan] {
        text-align: left !important;
    }
    
    .order-number-cell {
        font-weight: 600;
        color: #075e54;
    }
    
    .order-number-cell i {
        margin-right: 8px;
        color: #075e54;
    }
    
    .order-status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
    }
    
    .status-in-progress {
        background: #2196F3;
        color: #fff;
    }
    
    .status-ready {
        background: #4CAF50;
        color: #fff;
    }
    
    .status-delivery {
        background: #FF9800;
        color: #fff;
    }
    
    .status-delivered {
        background: #8BC34A;
        color: #fff;
    }
    
    .status-cancelled {
        background: #F44336;
        color: #fff;
    }
    
    .products-cell {
        max-width: 300px;
    }
    
    .product-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .product-item-small {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
    }
    
    .product-item-small img {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 4px;
        background: #fff;
        padding: 2px;
    }
    
    .product-name-small {
        font-weight: 500;
        color: #333;
    }
    
    .product-price-small {
        color: #075e54;
        font-weight: 600;
        margin-left: auto;
    }
    
    .total-cell {
        font-weight: 700;
        color: #075e54;
        font-size: 16px;
    }
    
    .actions-cell {
        white-space: nowrap;
    }
    
    .order-action-btn {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-right: 8px;
        margin-bottom: 5px;
    }
    
    .order-action-btn:last-child {
        margin-right: 0;
    }
    
    .btn-cancel {
        background: #f44336;
        color: #fff;
    }
    
    .btn-cancel:hover {
        background: #da190b;
    }
    
    .btn-track {
        background: #2196F3;
        color: #fff;
    }
    
    .btn-track:hover {
        background: #1976D2;
    }
    
    .reject-reason-cell {
        max-width: 250px;
        color: #f44336;
        font-size: 13px;
    }
    
    .order-date-inline {
        display: none;
        font-size: 12px;
        color: #666;
        font-weight: normal;
        margin-top: 4px;
    }
    
    .no-orders {
        text-align: center;
        padding: 80px 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .no-orders-icon {
        font-size: 80px;
        color: #ddd;
        margin-bottom: 20px;
    }
    
    .no-orders-title {
        font-size: 24px;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
    }
    
    .no-orders-message {
        font-size: 16px;
        color: #666;
        margin-bottom: 30px;
    }
    
    .no-orders-btn {
        display: inline-block;
        padding: 12px 30px;
        background: #075e54;
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .no-orders-btn:hover {
        background: #064e47;
        color: #fff;
        text-decoration: none;
        transform: translateY(-2px);
    }
    
    @media print {
        .breadcrumbs-area,
        .footer-area,
        .header-area,
        .toast-container,
        .dt-buttons,
        .dataTables_length,
        .dataTables_filter,
        .dataTables_paginate,
        .dataTables_info { display: none !important; }
        .table-container { box-shadow: none; }
    }
    
    @media (max-width: 768px) {
        .table-container {
            overflow-x: auto;
        }
        
        table.dataTable {
            min-width: 400px;
        }
        
        table.dataTable thead th,
        table.dataTable tbody td {
            padding: 10px 8px;
            font-size: 12px;
        }
        
        /* على الموبايل: إخفاء عمود التاريخ وإظهاره ضمن خلية الطلب */
        table.dataTable thead th:nth-child(2),
        table.dataTable tbody td:nth-child(2) {
            display: none !important;
        }
        .order-date-inline {
            display: block !important;
        }
        /* إخفاء المجموع أسفل الجدول على الموبايل فقط */
        table.dataTable tfoot {
            display: none !important;
        }
    }
        
        .product-item-small {
            font-size: 11px;
        }
        
        .product-item-small img {
            width: 30px;
            height: 30px;
        }
        
        .order-action-btn {
            padding: 6px 12px;
            font-size: 11px;
            margin-bottom: 5px;
        }
    
    
    /* Modern Toast Notification Styles */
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
    
    .toast.toast-warning {
        border-left-color: #ff9800;
    }
    
    .toast.toast-info {
        border-left-color: #2196F3;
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
    
    .toast-warning .toast-icon {
        color: #ff9800;
    }
    
    .toast-info .toast-icon {
        color: #2196F3;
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
    
    .toast.hiding {
        animation: toastSlideOut 0.3s ease-in forwards;
    }
    
    @keyframes toastSlideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    html[dir="rtl"] .toast.hiding {
        animation: toastSlideOutRTL 0.3s ease-in forwards;
    }
    
    @keyframes toastSlideOutRTL {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(-400px);
            opacity: 0;
        }
    }
</style>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
(function($) {
    'use strict';
    
    const API_BASE = "<?php echo API_BASE; ?>";
    const IMG_BASE = "<?php echo IMG; ?>";
    const ROOT_BASE = "<?php echo defined('Root') ? Root : ''; ?>";
    
    let allOrders = [];
    let ordersDataTable = null;
    
    function getCurrentLang() {
        if (window.TranslationSystem && typeof window.TranslationSystem.getCurrentLang === 'function') {
            return window.TranslationSystem.getCurrentLang();
        }
        return (document.documentElement.getAttribute('lang') || 'ar').toLowerCase().indexOf('ar') >= 0 ? 'ar' : 'en';
    }
    
    function getTranslation(key) {
        if (window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
            var t = window.TranslationSystem.translate(key);
            if (t && t !== key) return t;
        }
        if (window.MY_ORDERS_T && window.MY_ORDERS_T[key]) {
            return window.MY_ORDERS_T[key];
        }
        return null;
    }
    
    // Translate status by id (API may return Arabic/English name)
    function getTranslatedStatus(statusId, statusName) {
        var key = '';
        switch (parseInt(statusId)) {
            case 1: key = 'status_in_progress'; break;
            case 2: key = 'status_ready'; break;
            case 3: key = 'status_delivery'; break;
            case 4: key = 'status_delivered'; break;
            case 5: key = 'status_cancelled'; break;
            default: return statusName || (getTranslation('status_in_progress') || 'In Progress');
        }
        var val = getTranslation(key);
        if (!val && window.MY_ORDERS_T && window.MY_ORDERS_T[key]) val = window.MY_ORDERS_T[key];
        return val || statusName || key;
    }
    
    // Map API category name (AR or EN) to translation key
    var categoryNameToKey = {
        'الطباعة': 'category_printing', 'printing': 'category_printing', 'Printing': 'category_printing',
        'البلالين': 'category_balloons', 'balloons': 'category_balloons', 'Balloons': 'category_balloons',
        'الورد': 'category_flowers', 'flowers': 'category_flowers', 'Flowers': 'category_flowers',
        'المزارع': 'category_farms', 'farms': 'category_farms', 'Farms': 'category_farms',
        'الحفلات': 'category_events', 'events': 'category_events', 'Parties': 'category_events',
        'الأطفال': 'category_babys', 'babys': 'category_babys', 'Kids': 'category_babys',
        'المنتجات': 'category_items', 'items': 'category_items', 'Items': 'category_items'
    };
    function translateCategoryName(name) {
        if (!name) return '';
        var key = categoryNameToKey[name] || categoryNameToKey[name.trim()];
        var val = key ? (getTranslation(key) || (window.MY_ORDERS_T && window.MY_ORDERS_T[key]) || name) : '';
        return val || name;
    }
    
    // Map API payment method name to translation key (match any casing / wording)
    var paymentNameToKey = {
        'الدفع عند الاستلام': 'payment_cash_on_delivery', 'cash on delivery': 'payment_cash_on_delivery', 'cash on Delivery': 'payment_cash_on_delivery',
        'الدفع الإلكتروني': 'payment_online', 'online payment': 'payment_online',
        'الدفع بالبطاقة': 'payment_card', 'card payment': 'payment_card'
    };
    function translatePaymentMethodName(name) {
        if (!name) return '-';
        var n = (name || '').trim();
        var key = paymentNameToKey[n] || paymentNameToKey[n.toLowerCase()];
        if (!key) {
            if (/cash|استلام|delivery/i.test(n) && /on|عند/i.test(n)) key = 'payment_cash_on_delivery';
            else if (/online|إلكتروني|electron/i.test(n)) key = 'payment_online';
            else if (/card|بطاقة/i.test(n)) key = 'payment_card';
        }
        var out = key ? (getTranslation(key) || (window.MY_ORDERS_T && window.MY_ORDERS_T[key]) || name) : name;
        return out || '-';
    }
    
    // Modern Toast Notification Function
    function showToast(message, type, title) {
        type = type || 'success'; // success, error, warning, info
        title = title || (type === 'success' ? 'Success' : 
                         type === 'error' ? 'Error' : 
                         type === 'warning' ? 'Warning' : 'Info');
        
        var icon = type === 'success' ? '<i class="fa fa-check-circle"></i>' :
                   type === 'error' ? '<i class="fa fa-exclamation-circle"></i>' :
                   type === 'warning' ? '<i class="fa fa-exclamation-triangle"></i>' :
                   '<i class="fa fa-info-circle"></i>';
        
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
        
        // Auto close after 5 seconds
        setTimeout(function() {
            closeToast(toastId);
        }, 5000);
    }
    
    // Close toast function
    window.closeToast = function(toastId) {
        var $toast = $('#' + toastId);
        if ($toast.length) {
            $toast.addClass('hiding');
            setTimeout(function() {
                $toast.remove();
            }, 300);
        }
    };
    
    // Check if user is logged in
    function checkUserLogin() {
        try {
            var userDataStr = localStorage.getItem('user_data');
            if (!userDataStr) {
                window.location.href = 'login.php';
                return null;
            }
            
            var userData = JSON.parse(userDataStr);
            if (!userData || !(userData.id || userData.user_id)) {
                window.location.href = 'login.php';
                return null;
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
                return null;
            }
            
            return userData;
        } catch (e) {
            window.location.href = 'login.php';
            return null;
        }
    }
    
    // Get user ID
    function getUserId() {
        var userData = checkUserLogin();
        return userData ? (userData.id || userData.user_id) : null;
    }
    
    // Fetch orders from API
    function fetchOrders() {
        var clientId = getUserId();
        if (!clientId) {
            console.error('User ID not found. User must be logged in.');
            $('#ordersContainer').html(`
                <div class="no-orders">
                    <div class="no-orders-icon"><i class="fa fa-exclamation-triangle"></i></div>
                    <div class="no-orders-title" data-translate="please_login_orders">Please Login</div>
                    <div class="no-orders-message" data-translate="must_login_orders">You must be logged in to view your orders.</div>
                    <a href="login.php" class="no-orders-btn" data-translate="go_to_login">Go to Login</a>
                </div>
            `);
            // Apply translations
            setTimeout(function() {
                if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
                    window.TranslationSystem.updateTranslations();
                } else if (typeof updateTranslations === 'function') {
                    updateTranslations();
                }
            }, 100);
            return;
        }
        
        console.log('Fetching orders for client_id:', clientId);
        
        $('#ordersContainer').html(`
            <div class="loading-spinner" style="text-align: center; padding: 50px;">
                <i class="fa fa-spinner fa-spin" style="font-size: 40px; color: #075e54;"></i>
                <p style="margin-top: 15px; color: #666;" data-translate="loading_orders">Loading orders...</p>
            </div>
        `);
        // Apply translations
        setTimeout(function() {
            if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
                window.TranslationSystem.updateTranslations();
            } else if (typeof updateTranslations === 'function') {
                updateTranslations();
            }
        }, 100);
        
        var formData = new FormData();
        formData.append('client_id', clientId);
        
        $.ajax({
            url: API_BASE + 'orders_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                console.log('Orders API response:', response);
                if (response.status === 'success' && response.data) {
                    allOrders = response.data;
                    console.log('Loaded', allOrders.length, 'orders for user');
                    renderOrders();
                    handleCheckoutSuccessRedirect();
                } else {
                    console.log('No orders found or API returned error');
                    showNoOrders();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching orders:', error);
                console.error('Response:', xhr.responseText);
                $('#ordersContainer').html(`
                    <div class="no-orders">
                        <div class="no-orders-icon"><i class="fa fa-exclamation-triangle"></i></div>
                        <div class="no-orders-title" data-translate="error_loading_orders">Error Loading Orders</div>
                        <div class="no-orders-message" data-translate="unable_load_orders">Unable to load your orders. Please try again later.</div>
                        <button class="no-orders-btn" onclick="location.reload()" data-translate="retry">Retry</button>
                    </div>
                `);
                // Apply translations
                setTimeout(function() {
                    if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
                        window.TranslationSystem.updateTranslations();
                    } else if (typeof updateTranslations === 'function') {
                        updateTranslations();
                    }
                }, 100);
            }
        });
    }
    
    // Build products cell content (HTML for display, text for export)
    function buildProductsCell(order, type) {
        var details = order.details || [];
        if (type === 'display' || type === 'sort') {
            var productsHtml = '<div class="product-list">';
            if (details.length > 0) {
                details.forEach(function(detail) {
                    var productImage = detail.main_image ? (IMG_BASE + detail.main_image) : 'assets/images/logo.png';
                    productsHtml += '<div class="product-item-small">';
                    productsHtml += '<img src="' + productImage + '" alt="" onerror="this.src=\'assets/images/logo.png\'">';
                    productsHtml += '<span class="product-name-small">' + (detail.product_name || 'Product') + '</span>';
                    productsHtml += '<span class="product-price-small">' + parseFloat(detail.price || 0).toFixed(2) + ' JD</span>';
                    productsHtml += '</div>';
                });
            } else {
                productsHtml += '<span style="color: #999;">' + (getTranslation('no_products') || 'No products') + '</span>';
            }
            productsHtml += '</div>';
            return productsHtml;
        }
        var parts = [];
        details.forEach(function(detail) {
            parts.push((detail.product_name || 'Product') + ' - ' + parseFloat(detail.price || 0).toFixed(2) + ' JD');
        });
        return parts.length ? parts.join('; ') : '-';
    }
    
    function handleCheckoutSuccessRedirect() {
        var urlParams = new URLSearchParams(window.location.search);
        var successOrderId = urlParams.get('success');
        if (!successOrderId) {
            return;
        }

        var orderLabel = '#' + successOrderId;
        var successMessage = (getTranslation('order placed successfully') || 'Order placed successfully!') +
            ' ' + (getTranslation('order_id') || 'Order ID') + ': ' + orderLabel;

        showToast(successMessage, 'success', getTranslation('success') || 'Success');

        setTimeout(function() {
            if (!ordersDataTable) {
                return;
            }

            ordersDataTable.rows().every(function() {
                var row = this.data();
                var rowOrderId = String(row.order_id || row.id || '');
                if (rowOrderId === String(successOrderId)) {
                    var node = this.node();
                    if (node) {
                        $(node).addClass('order-row-highlight');
                        node.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
        }, 400);

        if (window.history && window.history.replaceState) {
            window.history.replaceState({}, document.title, 'my-orders.php');
        }
    }

    // Render orders with DataTable (same pattern as my-account.php)
    function renderOrders() {
        if (allOrders.length === 0) {
            showNoOrders();
            return;
        }
        
        var html = '<div class="table-container"><table class="table table-striped table-bordered" id="ordersTable"></table></div>';
        $('#ordersContainer').html(html);
        
        if (ordersDataTable) {
            try { ordersDataTable.destroy(); } catch (e) {}
            ordersDataTable = null;
        }
        
        var lang = getCurrentLang();
        var languageConfig = {
            'en': {
                'emptyTable': 'No data available in table',
                'info': 'Showing _START_ to _END_ of _TOTAL_ entries',
                'infoEmpty': 'Showing 0 to 0 of 0 entries',
                'infoFiltered': '(filtered from _MAX_ total entries)',
                'lengthMenu': 'Show _MENU_ entries',
                'search': 'Search:',
                'zeroRecords': 'No matching records found',
                'paginate': { 'first': 'First', 'last': 'Last', 'next': 'Next', 'previous': 'Previous' },
                'buttons': { 'copy': 'Copy', 'excel': 'Excel', 'print': 'Print', 'copyTitle': 'Copy to clipboard', 'copySuccess': { '1': 'Copied 1 row to clipboard', '_': 'Copied %d rows to clipboard' } }
            },
            'ar': {
                'emptyTable': 'لا توجد بيانات متاحة في الجدول',
                'info': 'عرض _START_ إلى _END_ من _TOTAL_ إدخال',
                'infoEmpty': 'عرض 0 إلى 0 من 0 إدخال',
                'infoFiltered': '(منتقاة من _MAX_ إدخال)',
                'lengthMenu': 'عرض _MENU_ إدخال',
                'search': 'بحث:',
                'zeroRecords': 'لا توجد سجلات مطابقة',
                'paginate': { 'first': 'الأول', 'last': 'الأخير', 'next': 'التالي', 'previous': 'السابق' },
                'buttons': { 'copy': 'نسخ', 'excel': 'إكسل', 'print': 'طباعة', 'copyTitle': 'نسخ إلى الحافظة', 'copySuccess': { '1': 'تم نسخ صف واحد إلى الحافظة', '_': 'تم نسخ %d صف إلى الحافظة' } }
            }
        };
        
        var T = window.MY_ORDERS_T || {};
        ordersDataTable = $('#ordersTable').DataTable({
            processing: true,
            serverSide: false,
            responsive: true,
            language: languageConfig[lang] || languageConfig['en'],
            data: allOrders,
            order: [],
            columns: [
                {
                    data: 'serial',
                    title: T.order_number || getTranslation('order_number') || 'Order #',
                    orderable: true,
                    searchable: true,
                    render: function(data, type, row) {
                        var num = data || row.order_id || 'N/A';
                        var catDisplay = row.category_name ? translateCategoryName(row.category_name) : '';
                        var display = catDisplay ? '#' + num + ' ' + catDisplay : '#' + num;
                        var dateStr = formatDate(row.order_date || row.created_at);
                        if (type === 'display' || type === 'sort') {
                            return '<span class="order-number-cell"><i class="fa fa-shopping-bag"></i>' + display + '</span><span class="order-date-inline">' + dateStr + '</span>';
                        }
                        return display;
                    }
                },
                {
                    data: 'order_date',
                    title: T.date || getTranslation('date') || 'Date',
                    orderable: true,
                    searchable: false,
                    render: function(data, type, row) {
                        return formatDate(data || row.created_at);
                    }
                },
                {
                    data: 'status_name',
                    title: T.status || getTranslation('status') || 'Status',
                    orderable: true,
                    searchable: true,
                    render: function(data, type, row) {
                        var statusClass = getStatusClass(row.status_id);
                        var statusText = getTranslatedStatus(row.status_id, data);
                        var html = '<span class="order-status-badge ' + statusClass + '">' + statusText + '</span>';
                        if (row.reject_reason) {
                            var rejectLabel = getTranslation('rejection_reason') || 'Rejection Reason:';
                            html += '<br><span class="reject-reason-cell" style="color:#f44336;font-size:12px;">' + rejectLabel + ' ' + row.reject_reason + '</span>';
                        }
                        return html;
                    }
                },
                {
                    data: 'details',
                    title: T.products || getTranslation('products') || 'Products',
                    orderable: false,
                    searchable: true,
                    render: function(data, type, row) {
                        return buildProductsCell(row, type);
                    }
                },
                {
                    data: 'total',
                    title: T.total || getTranslation('total') || 'Total',
                    orderable: true,
                    searchable: false,
                    render: function(data, type, row) {
                        var total = parseFloat(data || 0);
                        if (total === 0 && row.details && row.details.length) {
                            row.details.forEach(function(d) { total += parseFloat(d.price || 0); });
                        }
                        return '<span class="total-cell">' + total.toFixed(2) + ' JD</span>';
                    }
                },
                {
                    data: 'payment_method_name',
                    title: T.payment_methods || getTranslation('payment_methods') || 'Payment methods',
                    orderable: true,
                    searchable: true,
                    render: function(data) {
                        return translatePaymentMethodName(data);
                    }
                }
            ],
            columnDefs: [
                { targets: 3, className: 'products-cell' }
            ],
            drawCallback: function() {
                var visibleData = ordersDataTable && ordersDataTable.rows({ search: 'applied' }).data ? ordersDataTable.rows({ search: 'applied' }).data() : allOrders;
                updateOrdersTableTotal(visibleData);
            },
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'copy',
                    text: '<i class="fa fa-copy"></i> ' + (T.copy || getTranslation('copy') || 'Copy'),
                    className: 'btn btn-sm btn-outline-secondary'
                },
                {
                    extend: 'excel',
                    text: '<i class="fa fa-file-excel-o"></i> ' + (T.excel || getTranslation('excel') || 'Excel'),
                    className: 'btn btn-sm btn-outline-success',
                    filename: 'my_orders_' + new Date().toISOString().split('T')[0]
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> ' + (T.print || getTranslation('print') || 'Print'),
                    className: 'btn btn-sm btn-outline-primary',
                    customize: function(win) {
                        var isRtl = lang === 'ar';
                        var $body = $(win.document.body);
                        var $table = $body.find('table');
                        $table.addClass('table table-striped table-bordered');
                        $body.css('font-size', '12px');
                        $(win.document.documentElement).attr('dir', isRtl ? 'rtl' : 'ltr');
                        $body.attr('dir', isRtl ? 'rtl' : 'ltr');
                        if (isRtl) {
                            $body.addClass('orders-print-rtl');
                            $table.css({ 'direction': 'rtl', 'text-align': 'right' });
                        }
                        var base = (typeof ROOT_BASE !== 'undefined' ? ROOT_BASE : '') || '';
                        var logoUrl = base + (base && base.charAt(base.length - 1) === '/' ? '' : '/') + 'assets/images/logo.png';
                        var qrUrl = base + (base && base.charAt(base.length - 1) === '/' ? '' : '/') + 'assets/images/qr.png';
                        var footerTxt = '0777606010 (الحفلات)  |  0777606024 (البلالين)  |  0777050409 (الطباعة)  |  0777050809 (الورد)';
                        var printStyles = '<style type="text/css">' +
                            '.print-watermark{ position:fixed; left:0; top:0; width:100%; height:100%; z-index:0; pointer-events:none; ' +
                            'background:url(' + logoUrl + ') center center no-repeat; background-size:150px 150px; opacity:0.12; -webkit-print-color-adjust:exact; print-color-adjust:exact; }' +
                            '.print-header{ display:flex; width:100%; justify-content:space-between; align-items:center; padding:18px 20px; margin-bottom:20px; border-bottom:2px solid #008080; z-index:1; position:relative; }' +
                            '.print-header .print-col{ flex:1; text-align:center; }' +
                            '.print-header .print-col:first-child{ text-align:left; }' +
                            '.print-header .print-col:last-child{ text-align:right; }' +
                            '.print-header .print-col img{ height:44px; width:auto; display:inline-block; }' +
                            '.print-header .print-title{ font-weight:bold; font-size:22px; color:#008080; }' +
                            '.print-footer{ text-align:center; padding:12px 15px; margin-top:15px; font-size:11px; color:#555; border-top:1px solid #ddd; z-index:1; position:relative; }' +
                            'body.print-with-header{ padding-top:0; background:transparent !important; }' +
                            'body.print-with-header table{ position:relative; z-index:1; background:transparent !important; }' +
                            'body.print-with-header table th, body.print-with-header table td, body.print-with-header table tbody tr{ background:transparent !important; }' +
                            '</style>';
                        var $head = $(win.document.head);
                        if ($head.length === 0) { $head = $('<head></head>').prependTo(win.document.documentElement); }
                        $head.append(printStyles);
                        var headerHtml = '<div class="print-header">' +
                            '<div class="print-col"><img src="' + logoUrl + '" alt="Logo"></div>' +
                            '<div class="print-col"><span class="print-title">AREvents World</span></div>' +
                            '<div class="print-col"><img src="' + qrUrl + '" alt="QR"></div>' +
                            '</div>';
                        var footerHtml = '<div class="print-footer">' + footerTxt + '</div>';
                        var watermarkHtml = '<div class="print-watermark" aria-hidden="true"></div>';
                        $body.addClass('print-with-header').prepend(watermarkHtml).prepend(headerHtml).append(footerHtml);
                    }
                }
            ]
        });
        
        addOrdersTableFooter();
        updateOrdersTableTotal();
        
        setTimeout(function() {
            if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
                window.TranslationSystem.updateTranslations();
            } else if (typeof updateTranslations === 'function') {
                updateTranslations();
            }
        }, 100);
    }
    
    function addOrdersTableFooter() {
        var $table = $('#ordersTable');
        if ($table.length === 0 || $table.find('tfoot').length > 0) return;
        var colCount = $table.find('thead th').length;
        var totalLabel = (window.MY_ORDERS_T && window.MY_ORDERS_T.total) || getTranslation('total') || 'Total';
        var $tfoot = $('<tfoot></tfoot>');
        var $row = $('<tr></tr>');
        $row.append($('<td>').attr('colspan', colCount - 1).css({ 'text-align': 'right', 'font-weight': 'bold' }).text(totalLabel));
        $row.append($('<td>').attr('id', 'ordersTable_total').css({ 'text-align': 'center', 'font-weight': 'bold' }).text('0.00 JD'));
        $tfoot.append($row);
        $table.append($tfoot);
    }
    
    function updateOrdersTableTotal(data) {
        var rows = data !== undefined ? (data || []) : (allOrders || []);
        var total = 0;
        rows.forEach(function(row) {
            var t = parseFloat(row.total || 0);
            if (t === 0 && row.details && row.details.length) {
                row.details.forEach(function(d) { t += parseFloat(d.price || 0); });
            }
            total += t;
        });
        var $cell = $('#ordersTable_total');
        if ($cell.length) $cell.html('<strong>' + total.toFixed(2) + ' JD</strong>');
    }
    
    // Get status class
    function getStatusClass(statusId) {
        switch(parseInt(statusId)) {
            case 1: return 'status-in-progress';
            case 2: return 'status-ready';
            case 3: return 'status-delivery';
            case 4: return 'status-delivered';
            case 5: return 'status-cancelled';
            default: return 'status-in-progress';
        }
    }
    
    // Get status text
    function getStatusText(statusName) {
        if (statusName) {
            return statusName;
        }
        return 'Unknown';
    }
    
    // Format date (always English)
    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        try {
            var date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        } catch (e) {
            return dateString;
        }
    }
    
    // Show no orders message
    function showNoOrders() {
        $('#ordersContainer').html(`
            <div class="no-orders">
                <div class="no-orders-icon"><i class="fa fa-shopping-bag"></i></div>
                <div class="no-orders-title" data-translate="no_orders_available">No Orders Available</div>
                <div class="no-orders-message" data-translate="no_orders_message">You haven't placed any orders yet. Start shopping to see your orders here!</div>
                <a href="index.php" class="no-orders-btn" data-translate="start_shopping">Start Shopping</a>
            </div>
        `);
        // Apply translations
        setTimeout(function() {
            if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
                window.TranslationSystem.updateTranslations();
            } else if (typeof updateTranslations === 'function') {
                updateTranslations();
            }
        }, 100);
    }
    
    
    // Cancel order
    window.cancelOrder = function(orderId) {
        // Show confirmation dialog using modern toast with action buttons
        var confirmMessage = 'Are you sure you want to cancel this order?';
        if (confirm(confirmMessage)) {
            // Implement cancel order API call
            showToast('Cancel order #' + orderId + ' (Feature coming soon)', 'info', 'Coming Soon');
        }
    };
    
    // Track order
    window.trackOrder = function(orderId) {
        // Implement track order functionality
        showToast('Track order #' + orderId + ' (Feature coming soon)', 'info', 'Coming Soon');
    };
    
    // Event listeners
    $(document).ready(function() {
        // Check login
        if (!checkUserLogin()) {
            return;
        }
        
        // Fetch orders on page load
        fetchOrders();
    });
    
})(jQuery);
</script>

