<?php include "config.php"; ?>
<!DOCTYPE html>
<html class="no-js" lang="<?php echo getCurrentLang(); ?>" dir="<?php echo isRTL() ? 'rtl' : 'ltr'; ?>">
<script>
(function () {
    var lang = <?php echo json_encode(getCurrentLang()); ?>;
    try { localStorage.setItem('language', lang); } catch (e) {}
})();
</script>
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Ayla Sooq</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <!-- Favicon -->
    <link
      rel="shortcut icon"
      type="image/x-icon"
      href="assets/images/favicon.ico"
    />
    
    <!-- Google Fonts for Arabic Support -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Noto+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- CSS
	============================================ -->
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css" />
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="assets/css/vendor/font.awesome.min.css" />
    <!-- Linear Icons CSS -->
    <link rel="stylesheet" href="assets/css/vendor/linearicons.min.css" />
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="assets/css/plugins/swiper-bundle.min.css" />
    <!-- Animation CSS -->
    <link rel="stylesheet" href="assets/css/plugins/animate.min.css" />
    <!-- Jquery ui CSS -->
    <link rel="stylesheet" href="assets/css/plugins/jquery-ui.min.css" />
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="assets/css/plugins/nice-select.min.css" />
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="assets/css/plugins/magnific-popup.css" />

    <!-- Main Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <!-- RTL Support CSS -->
    <style>
    /* RTL Support for Arabic */
    html[dir="rtl"] body {
        direction: rtl;
        text-align: right;
        font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif;
    }
    
    /* Arabic font support for all elements - but preserve FontAwesome */
    html[dir="rtl"] * {
        font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
    }
    
    /* CRITICAL: Preserve FontAwesome font for icons */
    html[dir="rtl"] .fa,
    html[dir="rtl"] .fa:before,
    html[dir="rtl"] i.fa,
    html[dir="rtl"] i.fa:before {
        font-family: 'FontAwesome' !important;
    }
    
    /* CRITICAL: Preserve Linearicons font for slider arrows */
    html[dir="rtl"] .lnr,
    html[dir="rtl"] .lnr:before,
    html[dir="rtl"] i.lnr,
    html[dir="rtl"] i.lnr:before {
        font-family: 'Linearicons-Free' !important;
    }
    
    /* CRITICAL: Preserve Material Icons font */
    html[dir="rtl"] .material-icons,
    html[dir="rtl"] .material-icons:before,
    html[dir="rtl"] i.material-icons,
    html[dir="rtl"] i.material-icons:before {
        font-family: 'Material Icons' !important;
    }
    
    html[dir="rtl"] .main-nav ul.nav {
        direction: rtl;
    }
    
    html[dir="rtl"] .dropdown-submenu {
        left: auto !important;
        right: 0 !important;
    }
    
    /* RTL Support for User Menu Icons - Minimal interference with FontAwesome */
    html[dir="rtl"] .main-nav > ul > li > a i {
        display: inline-block !important;
        visibility: visible !important;
    }
    
    /* Ensure icons are visible in RTL - specific selectors */
    html[dir="rtl"] #userMenuLink i,
    html[dir="rtl"] #userMenuLink .menu-text i {
        display: inline-block !important;
        visibility: visible !important;
    }
    
    /* Ensure menu link displays correctly */
    html[dir="rtl"] #userMenuLink {
        display: flex !important;
        align-items: center;
        flex-direction: row-reverse; /* Reverse icon order in RTL */
        gap: 5px;
        position: relative;
    }
    
    /* Fix icon spacing in RTL */
    html[dir="rtl"] .main-nav > ul > li > a .menu-text {
        margin-left: 5px;
        margin-right: 0;
    }
    
    html[dir="rtl"] .main-nav > ul > li > a .fa-angle-down {
        margin-right: 5px;
        margin-left: 0;
    }
    
    /* Account Deactivated Modal Styles */
    #accountDeactivatedModal .modal-content {
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        border: none;
    }
    
    #accountDeactivatedModal #deactivatedModalOkBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(238, 90, 111, 0.4);
    }
    
    #accountDeactivatedModal #deactivatedModalOkBtn:active {
        transform: translateY(0);
        box-shadow: 0 2px 10px rgba(238, 90, 111, 0.3);
    }
    
    /* RTL Support for Deactivated Modal */
    html[dir="rtl"] #accountDeactivatedModal .modal-body {
        text-align: center;
    }
    
    /* ============================================
       SIMPLE FIX: User Menu Dropdown RTL (Arabic)
       ============================================ */
    
    /* Override base CSS: .header-right-area.main-nav > ul > li { position: static; } */
    html[dir="rtl"] .header-right-area.main-nav > ul > li#userMenuContainer {
        position: relative !important;
    }
    
    /* Override base CSS: .dropdown-hover { right: 10px; } to right: -200px for RTL (Arabic) */
    html[dir="rtl"] .header-right-area.main-nav > ul > li#userMenuContainer .dropdown-hover,
    html[dir="rtl"] .header-right-area.main-nav > ul > li#userMenuContainer .dropdown-submenu,
    html[dir="rtl"] .header-right-area.main-nav > ul > li#userMenuContainer #userMenuDropdown {
        right: -200px !important;
        left: auto !important;
    }
    
    /* RTL text alignment for dropdown items */
    html[dir="rtl"] .dropdown-submenu > li > a {
        text-align: right !important;
        direction: rtl !important;
    }
    
    /* Ensure FontAwesome icons are visible - minimal rules, don't interfere with FontAwesome CSS */
    html[dir="rtl"] .fa-user,
    html[dir="rtl"] .fa-angle-down,
    html[dir="rtl"] .fa {
        display: inline-block !important;
        visibility: visible !important;
    }
    
    /* RTL Menu item alignment */
    html[dir="rtl"] .main-nav > ul > li > a {
        text-align: right;
        direction: rtl;
    }
    
    html[dir="rtl"] .dropdown-submenu {
        left: auto !important;
        right: 0 !important;
        text-align: right;
        direction: rtl;
    }
    
    html[dir="rtl"] .dropdown-submenu > li > a {
        text-align: right;
        direction: rtl;
        padding: 10px 20px;
        justify-content: flex-start;
    }
    
    /* RTL Icon positioning in dropdown */
    html[dir="rtl"] .dropdown-submenu > li > a > i {
        right: auto;
        left: 2%;
        padding-right: 0;
        padding-left: 15px;
    }
    
    /* Ensure dropdown opens correctly in RTL */
    html[dir="rtl"] .main-nav > ul > li {
        position: relative;
    }
    
    html[dir="rtl"] .main-nav > ul > li:hover .dropdown-hover,
    html[dir="rtl"] .main-nav > ul > li:hover .dropdown-submenu {
        visibility: visible !important;
        opacity: 1 !important;
        display: block !important;
    }
    
    html[dir="rtl"] .text-left {
        text-align: right !important;
    }
    
    html[dir="rtl"] .intro11-content.text-left {
        text-align: right;
    }
    
    html[dir="rtl"] .categories-content {
        text-align: right;
    }
    
    html[dir="rtl"] .section-title {
        text-align: center;
    }
    
    html[dir="rtl"] .breadcrumb-content ul {
        direction: rtl;
    }
    
    html[dir="rtl"] .breadcrumb-content ul li {
        float: right;
    }
    
    html[dir="rtl"] .breadcrumb-content ul li:after {
        content: '\\';
        margin-left: 0;
        margin-right: 10px;
    }
    
    html[dir="rtl"] .breadcrumb-content ul li:last-child:after {
        display: none;
    }
    
    html[dir="rtl"] .shop-select {
        text-align: right;
    }
    
    html[dir="rtl"] .pagination ul {
        direction: rtl;
    }
    
    html[dir="rtl"] .pagination ul li {
        float: right;
    }
    
    html[dir="rtl"] .product-option-item {
        text-align: right;
    }
    
    html[dir="rtl"] .chat-box-tray {
        direction: rtl;
    }
    
    html[dir="rtl"] .voice-recording-indicator {
        text-align: right;
    }
    
    /* Ensure proper alignment for both languages */
    html[dir="ltr"] .intro11-content.text-left {
        text-align: left;
    }
    
    /* ============================================
       Welcome Message Image Styles
       ============================================ */
    
    /* Welcome Message Container - Mobile First */
    .welcome-message-container {
        margin-left: 10px;
        margin-right: 0;
        display: flex;
        align-items: center;
        max-width: 100%;
        flex-shrink: 0;
    }
    
    html[dir="rtl"] .welcome-message-container {
        margin-left: 0;
        margin-right: 10px;
    }
    
    /* Welcome Message Image - Responsive Sizing */
    .welcome-message-image {
        max-width: 100%;
        height: auto;
        object-fit: contain;
        display: block;
        border-radius: 4px;
        opacity: 1;
    }
    
    /* Mobile (≤ 480px) */
    @media (max-width: 480px) {
        .welcome-message-container {
            margin-left: 8px;
            max-width: 80px;
        }
        
        html[dir="rtl"] .welcome-message-container {
            margin-left: 0;
            margin-right: 8px;
        }
        
        .welcome-message-image {
            max-height: 40px;
            width: auto;
        }
        
        .header-logo {
            flex-wrap: nowrap;
            overflow: hidden;
        }
    }
    
    /* Tablet / iPad (481px – 1024px) */
    @media (min-width: 481px) and (max-width: 1024px) {
        .welcome-message-container {
            margin-left: 12px;
            max-width: 120px;
        }
        
        html[dir="rtl"] .welcome-message-container {
            margin-left: 0;
            margin-right: 12px;
        }
        
        .welcome-message-image {
            max-height: 50px;
            width: auto;
        }
    }
    
    /* Desktop (≥ 1025px) */
    @media (min-width: 1025px) {
        .welcome-message-container {
            margin-left: 15px;
            max-width: 150px;
        }
        
        html[dir="rtl"] .welcome-message-container {
            margin-left: 0;
            margin-right: 15px;
        }
        
        .welcome-message-image {
            max-height: 60px;
            width: auto;
        }
    }
    
    /* Ensure header logo container doesn't break on small screens */
    .header-logo {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        min-width: 0;
    }
    
    /* Mobile Menu Logo Styles */
    .mobile-menu-logo {
        text-align: center;
        padding: 20px 0;
        margin-top: 20px;
        border-top: 1px solid #e5e5e5;
    }
    
    .mobile-menu-logo a {
        display: inline-block;
    }
    
    .mobile-menu-logo img {
        max-width: 150px;
        height: auto;
    }
    
    @media (max-width: 480px) {
        .mobile-menu-logo img {
            max-width: 120px;
        }
    }
    
    /* Hide welcome message on very small screens if needed */
    @media (max-width: 360px) {
        .welcome-message-container {
            max-width: 60px;
        }
        
        .welcome-message-image {
            max-height: 35px;
        }
    }
    
    /* Fix Arabic font rendering */
    html[dir="rtl"] * {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        text-rendering: optimizeLegibility;
        font-feature-settings: "kern" 1;
    }
    
    /* Ensure proper Arabic character rendering */
    html[dir="rtl"] h1,
    html[dir="rtl"] h2,
    html[dir="rtl"] h3,
    html[dir="rtl"] h4,
    html[dir="rtl"] h5,
    html[dir="rtl"] h6,
    html[dir="rtl"] p,
    html[dir="rtl"] span,
    html[dir="rtl"] div,
    html[dir="rtl"] a,
    html[dir="rtl"] li,
    html[dir="rtl"] td,
    html[dir="rtl"] th {
        font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', 'Segoe UI Arabic', 'Tahoma', 'Arial', sans-serif !important;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
    
    /* ============================================
       AREPoints Badge Styles
       ============================================ */
    .points-badge-link {
        position: relative;
        overflow: hidden;
    }
    
    .points-badge-link:hover {
        background: #ffffff !important;
        color: #fff !important;
        border-color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(125, 160, 76, 0.3) !important;
    }
    
    .points-badge-link:hover i.fa-star {
        color: #ffd700 !important;
        animation: sparkle 1.5s ease-in-out infinite;
    }
    
    .points-badge-link i.fa-star {
        transition: all 0.3s ease;
        filter: drop-shadow(0 1px 2px rgba(255, 215, 0, 0.3));
    }
    
    @keyframes sparkle {
        0%, 100% {
            transform: scale(1) rotate(0deg);
            opacity: 1;
        }
        50% {
            transform: scale(1.15) rotate(10deg);
            opacity: 0.9;
        }
    }
    
    /* Responsive adjustments */
    @media (max-width: 991px) {
        .points-badge-link {
            padding: 5px 12px !important;
            font-size: 12px !important;
        }
        
        .points-badge-link span:last-child {
            font-size: 10px !important;
        }
    }
    
    @media (max-width: 767px) {
        .points-badge-link {
            padding: 4px 10px !important;
            font-size: 11px !important;
        }
        
        .points-badge-link span:last-child {
            font-size: 9px !important;
        }
        
        .points-badge-link i.fa-star {
            font-size: 12px !important;
        }
    }
    
    /* Spacing between points badge and user menu */
    #pointsBadgeContainer {
        margin-right: 15px !important;
    }
    
    html[dir="rtl"] #pointsBadgeContainer {
        margin-right: 0 !important;
        margin-left: 15px !important;
    }
    
    @media (max-width: 767px) {
        #pointsBadgeContainer {
            margin-right: 10px !important;
        }
        
        html[dir="rtl"] #pointsBadgeContainer {
            margin-left: 10px !important;
        }
    }
    
    /* RTL Support for Points Badge */
    html[dir="rtl"] .points-badge-link {
        direction: rtl;
    }
    
    html[dir="rtl"] .points-badge-link i {
        margin-left: 6px;
        margin-right: 0;
    }
    
    html[dir="rtl"] .points-badge-link span:last-child {
        margin-right: 0;
        margin-left: 0;
    }
    
    /* ============================================
       Mobile Header Layout Fix
       ============================================ */
    @media (max-width: 991px) {
        /* Fix header height on mobile */
        .main-header {
            min-height: 60px !important;
            max-height: 60px !important;
            height: 60px !important;
            padding: 0 !important;
        }
        
        .main-header .container-fluid {
            padding: 0 15px;
            height: 100%;
        }
        
        .main-header .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
            height: 100%;
            margin: 0;
        }
        
        /* Reduce padding on nav items */
        .header-right-area.main-nav > ul > li {
            padding: 0 !important;
        }
        
        .main-nav > ul > li {
            padding: 0 !important;
        }
        
        /* Left column - Logo */
        .main-header .col-lg-2.col-md-6.col-6 {
            flex: 0 0 auto;
            max-width: 50%;
            padding: 0 10px;
            height: 100%;
            display: flex;
            align-items: center;
        }
        
        /* Right column - Points, User Menu, Hamburger */
        .main-header .col-lg-2.col-md-6.col-6:last-child {
            flex: 0 0 auto;
            max-width: 50%;
            padding: 0 10px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            height: 100%;
        }
        
        /* Header right area - ensure proper flex layout */
        .header-right-area.main-nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            width: 100%;
            gap: 8px;
            height: 100%;
        }
        
        .header-right-area.main-nav > ul {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: nowrap;
            gap: 8px;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        
        .header-right-area.main-nav > ul > li {
            flex-shrink: 0;
            margin: 0 !important;
            padding: 0;
        }
        
        /* Points badge - smaller on mobile */
        #pointsBadgeContainer {
            margin-right: 8px !important;
            flex-shrink: 0;
        }
        
        #pointsBadgeLink {
            padding: 4px 8px !important;
            font-size: 10px !important;
            white-space: nowrap;
        }
        
        /* #pointsBadgeLink span:last-child {
            display: none; 
        } */
        
        /* User menu - ensure it doesn't overlap */
        #userMenuContainer {
            flex-shrink: 0;
            margin-right: 8px !important;
        }
        
        /* Hamburger menu button */
        .mobile-menu-btn {
            flex-shrink: 0;
            margin-left: 0 !important;
        }
        
        .mobile-menu-btn a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            padding: 0;
        }
        
        /* Logo - ensure it doesn't take too much space */
        .header-logo {
            max-width: 100%;
            overflow: hidden;
            height: 100%;
            display: flex;
            align-items: center;
        }
        
        .header-logo img {
            max-width: 120px;
            max-height: 50px;
            height: auto;
            object-fit: contain;
        }
        
        /* Hide welcome message on mobile if it causes issues */
        @media (max-width: 767px) {
            .welcome-message-container {
                display: none !important;
            }
            
            .header-logo img {
                max-width: 100px;
                max-height: 45px;
            }
            
            #pointsBadgeLink span:first-child {
                font-size: 11px !important;
            }
            
            .main-header {
                min-height: 55px !important;
                max-height: 55px !important;
                height: 55px !important;
            }
        }
    }
    
    /* Very small screens - further adjustments */
    @media (max-width: 480px) {
        .main-header {
            min-height: 50px !important;
            max-height: 50px !important;
            height: 50px !important;
        }
        
        .main-header .col-lg-2.col-md-6.col-6 {
            padding: 0 5px;
        }
        
        .header-logo img {
            max-width: 80px;
            max-height: 40px;
        }
        
        #pointsBadgeContainer {
            margin-right: 4px !important;
        }
        
        #userMenuContainer {
            margin-right: 4px !important;
        }
        
        .header-right-area.main-nav > ul {
            gap: 4px;
        }
        
        /* Hide AREPoints text completely on very small screens */
        /* #pointsBadgeLink span:last-child {
            display: none !important;
        } */
        
        #pointsBadgeLink {
            padding: 3px 6px !important;
            font-size: 9px !important;
        }
    }
    
    /* RTL adjustments for mobile */
    html[dir="rtl"] .header-right-area.main-nav {
        justify-content: flex-start;
        flex-direction: row-reverse;
    }
    
    html[dir="rtl"] #pointsBadgeContainer {
        margin-right: 0 !important;
        margin-left: 8px !important;
    }
    
    html[dir="rtl"] #userMenuContainer {
        margin-right: 0 !important;
        margin-left: 8px !important;
    }
    
    @media (max-width: 480px) {
        html[dir="rtl"] #pointsBadgeContainer {
            margin-left: 4px !important;
        }
        
        html[dir="rtl"] #userMenuContainer {
            margin-left: 4px !important;
        }
    }
    /* =========================
   RTL Mini Cart
========================= */

html[dir="rtl"] .minicart-wrap{
    direction: rtl;
}

html[dir="rtl"] .cart-item-wrapper{
    right: auto !important;
    left: 0 !important;
    text-align: right;
    direction: rtl;
}

html[dir="rtl"] #miniCartItems{
    text-align: right;
}

/* المنتج داخل السلة */

html[dir="rtl"] .single-cart-item{
    direction: rtl;
}

html[dir="rtl"] .single-cart-item .cart-text{
    text-align: right;
}

/* صورة المنتج */

html[dir="rtl"] .cart-image{
    margin-left: 15px;
    margin-right: 0;
}

/* زر الحذف */

html[dir="rtl"] .cart-item-remove{
    left: 10px;
    right: auto;
}

/* الإجمالي */

html[dir="rtl"] .cart-price-total{
    direction: rtl;
    text-align: right;
}

html[dir="rtl"] .cart-price-total h5:first-child{
    margin-right: 0;
}

html[dir="rtl"] .cart-price-total h5:last-child{
    margin-left: 0;
}

/* الأزرار */

html[dir="rtl"] .cart-links{
    direction: rtl;
    gap: 10px;
}

html[dir="rtl"] .cart-links a{
    text-align: center;
}

/* رقم السلة */

html[dir="rtl"] .cart-item_count{
    right: auto !important;
    left: -8px !important;
}

/* للموبايل */

@media (max-width:767px){

    html[dir="rtl"] .cart-item-wrapper{
        width: 320px;
        max-width: calc(100vw - 20px);
        left: 0 !important;
        right: auto !important;
    }

    html[dir="rtl"] .cart-links{
        flex-direction: column;
    }

    html[dir="rtl"] .cart-links a{
        width: 100%;
        margin-bottom: 8px;
    }
}
    </style>
  </head>
  <body>
    <!-- Header Area Start Here -->
    <header class="main-header-area">
      <!-- Main Header Area Start -->
      <div class="main-header header-transparent header-sticky">
        <div class="container-fluid">
          <div class="row align-items-center">
            <div class="col-lg-2 col-xl-2 col-md-6 col-6 col-custom">
              <div class="header-logo d-flex align-items-center">
                <a href="index.php">
                  <img
                    class="img-full"
                    src="assets/images/logo.png"
                    alt="Header Logo"
                  />
                </a>
                <!-- Welcome Message Image -->
                <div class="welcome-message-container" id="welcomeMessageContainer" style="display: none;">
                  <img
                    id="welcomeMessageImage"
                    class="welcome-message-image"
                    alt="Welcome Message"
                    style="display: none;"
                  />
                </div>
              </div>
            </div>
            <div
              class="col-lg-8 d-none d-lg-flex justify-content-center col-custom"
            >
              <nav class="main-nav d-none d-lg-flex">
                <ul class="nav">
                 
                  <?php
                  // Check if current page is index.php
                  $current_page = basename($_SERVER['PHP_SELF']);
                  $is_index = ($current_page == 'index.php');
                  
                  // Set base URL for navigation links
                  // If on index.php, use hash only. If on other pages, redirect to index.php with hash
                  $nav_base = $is_index ? '' : 'index.php';
                  ?>
                  
                  <li class="home-menu-item" style="display: none;">
                    <a class="active" href="<?php echo $nav_base; ?>#home">
                      <span class="menu-text" data-translate="home"><?php echo t('home'); ?></span>
                    </a>
                  </li>
                  
                  <!-- <li>
                    <a href="<?php echo $nav_base; ?>#products">
                      <span class="menu-text" data-translate="products"><?php echo t('products'); ?></span>
                    </a>
                  </li> -->
                  <li id="bestSellerHeaderMenuItem">
                    <a href="<?php echo $nav_base; ?>#best_seller">
                      <span class="menu-text" data-translate="best_seller"><?php echo t('best_seller'); ?></span>
                    </a>
                  </li>
                  <li id="weeklyOfferHeaderMenuItem">
                    <a href="<?php echo $nav_base; ?>#weekly_offer">
                      <span class="menu-text" data-translate="weekly_offer"><?php echo t('weekly_offer'); ?></span>
                    </a>
                  </li>
<!--
                 <li id="chatHeaderMenuItem">
                    <a href="chat.php">
                      <span class="menu-text" data-translate="chat"><?php echo t('chat'); ?></span>
                    </a>
                  </li>
                  -->
                  <li id="pointsHeaderMenuItem" style="display: none;">
                    <a href="#" id="pointsHeaderLink">
                      <span class="menu-text"><?php echo getCurrentLang() === 'ar' ? 'النقاط' : 'Points'; ?></span>
                    </a>
                  </li>
                  <li id="ordersNotificationsHeaderMenuItem" style="display: none;">
                    <a href="order-notifications.php">
                      <span class="menu-text"><?php echo getCurrentLang() === 'ar' ? 'اشعارات الطلبات' : 'Order Notifications'; ?></span>
                    </a>
                  </li>
                  <li id="ordersHeaderMenuItem" style="display: none;">
                    <a href="my-account.php">
                      <span class="menu-text" data-translate="orders"><?php echo t('orders'); ?></span>
                    </a>
                  </li>
                  <li id="myOrdersHeaderMenuItem" style="display: none;">
                    <a href="my-orders.php">
                      <span class="menu-text" data-translate="my_orders"><?php echo t('my_orders'); ?></span>
                    </a>
                  </li>
                  <li>
                    <?php
                    // Build language switcher URL preserving current query parameters
                    $current_params = $_GET;
                    $current_params['lang'] = getCurrentLang() === 'en' ? 'ar' : 'en';
                    $lang_switch_url = '?' . http_build_query($current_params);
                    ?>
                    <a href="<?php echo $lang_switch_url; ?>" id="langSwitch">
                      <span class="menu-text"><?php echo getCurrentLang() === 'en' ? t('arabic') : t('english'); ?></span>
                    </a>
                  </li>
                </ul>
              </nav>
            </div>
            <div class="col-lg-2 col-md-6 col-6 col-custom">
              <div class="header-right-area main-nav">
                <ul class="nav">
                  <!-- Points Badge (only for logged-in users) -->
                  <li id="pointsBadgeContainer" style="display: none; margin-right: 15px;">
                    <a href="#" id="pointsBadgeLink" class="points-badge-link" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 25px; background: #fff; color: #ffffff; font-weight: 600; font-size: 13px; text-decoration: none; transition: all 0.3s ease; border: 2px solid #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                      <i class="fa fa-star" style="color: #ffd700; font-size: 14px;"></i>
                      <span id="pointsBadgeText" style="line-height: 1;">0</span>
                      <span style="font-size: 11px; opacity: 0.8;">AREPoints</span>
                    </a>
                  </li>
<li class="minicart-wrap">

    <a href="#" class="minicart-btn toolbar-btn">
        <i class="fa fa-shopping-cart"></i>
        <span class="cart-item_count" id="cartCount">0</span>
    </a>

    <div class="cart-item-wrapper dropdown-sidemenu dropdown-hover-2">

        <div id="miniCartItems">

            <div class="text-center p-3">
                <?php echo t('cart empty'); ?>
            </div>

        </div>

        <div class="cart-price-total d-flex justify-content-between">
            <h5><?php echo t('total'); ?> :</h5>
            <h5 id="miniCartTotal">$0.00</h5>
        </div>

        <div class="cart-links d-flex justify-content-between">

            <a class="btn product-cart button-icon flosun-button dark-btn"
               href="cart.php">
                <?php echo t('view cart'); ?>
            </a>

            <a class="btn flosun-button secondary-btn rounded-0"
               href="checkout.php">
                <?php echo t('checkout'); ?>
            </a>

        </div>

    </div>

</li>

                   <li id="userMenuContainer">
                    <a href="#" id="userMenuLink" style="display: flex; align-items: center; gap: 5px;">
                      <span class="menu-text"><i class="fa fa-user"></i></span>
                      <i class="fa fa-angle-down"></i>
                    </a>
                    <ul class="dropdown-submenu dropdown-hover" id="userMenuDropdown">
                      <li id="loginMenuItem"><a href="login.php" data-translate="login"><?php echo t('login'); ?></a></li>
                      <li id="registerMenuItem"><a href="register.php" data-translate="register"><?php echo t('register'); ?></a></li>
                      <!-- Logged in menu items (hidden by default) -->
                      <li id="userNameMenuItem" style="display: none;">
                        <a href="#" style="pointer-events: none; font-weight: bold;">
                          <span id="userNameDisplay"></span>
                        </a>
                      </li>
                      <li id="editAccountMenuItem" style="display: none;"><a href="edit-account.php" data-translate="edit_account"><?php echo t('edit_account'); ?></a></li>
                     <!-- <li id="pointsBannerMenuItem" style="display: none;"><a href="points-banner.php" data-translate="points_banner"><?php echo t('points_banner'); ?></a></li> -->
                      <li id="welcomeImageMenuItem" style="display: none;"><a href="welcome-message.php" data-translate="welcome_message_page"><?php echo t('welcome_message_page') ?: 'Welcome Message'; ?></a></li>
                      <li id="usersManagementMenuItem" style="display: none;"><a href="users.php" data-translate="users_management"><?php echo t('users_management'); ?></a></li>
                     <!-- <li id="driverPointsSettingsMenuItem" style="display: none;"><a href="driver-points-settings.php"><?php $dpsLabel = t('driver_points_settings'); echo ($dpsLabel && $dpsLabel !== 'driver_points_settings') ? $dpsLabel : (getCurrentLang() === 'ar' ? 'اعداد نقاط السائقين' : 'Driver Points Settings'); ?></a></li>
                      <li id="pointsStatisticsMenuItem" style="display: none;"><a href="points-statistics.php" data-translate="points_statistics"><?php echo t('points_statistics') ?: 'Points Statistics'; ?></a></li>
                      <li id="customerComplaintsMenuItem" style="display: none;"><a href="customer-complaints.php" data-translate="customer_complaints"><?php echo t('customer_complaints') ?: 'Customer Complaints'; ?></a></li> -->
                      <li id="categoriesManagementMenuItem" style="display: none;"><a href="categories-management.php" data-translate="categories_management"><?php echo t('categories_management') ?: 'Categories Management'; ?></a></li>
                      <!-- <li id="myOrdersMenuItem" style="display: none;"><a href="my-orders.php" data-translate="my_orders"><?php echo t('my_orders'); ?></a></li> -->
                      <li id="wishlistMenuItem" style="display: none;"><a href="wishlist.php" data-translate="wishlist"><?php echo t('wishlist'); ?></a></li>
                      <li id="logoutMenuItem" style="display: none;"><a href="#" id="logoutLink" data-translate="logout"><?php echo t('logout'); ?></a></li>
                    </ul>
                  </li>
                  <!-- <li class="minicart-wrap">
                    <a href="#" class="minicart-btn toolbar-btn">
                      <i class="fa fa-user"></i>
                      <span class="cart-item_count">3</span>
                    </a> -->
                    <!-- <div
                      class="cart-item-wrapper dropdown-sidemenu dropdown-hover-2"
                    >
                      <div class="single-cart-item">
                        
                        <div class="cart-text">
                          <h5 class="title">
                            <a href="cart.html">Login</a>
                          </h5>
                          <div class="cart-text-btn">
                            <div class="cart-qty">
                              <span>1×</span>
                              <span class="cart-price">$98.00</span>
                            </div>
                            <button type="button">
                              <i class="ion-trash-b"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="single-cart-item">
                        <div class="cart-img">
                          <a href="cart.html"
                            ><img src="assets/images/cart/2.jpg" alt=""
                          /></a>
                        </div>
                        <div class="cart-text">
                          <h5 class="title">
                            <a href="cart.html">Integer eget augue</a>
                          </h5>
                          <div class="cart-text-btn">
                            <div class="cart-qty">
                              <span>1×</span>
                              <span class="cart-price">$98.00</span>
                            </div>
                            <button type="button">
                              <i class="ion-trash-b"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="single-cart-item">
                        <div class="cart-img">
                          <a href="cart.html"
                            ><img src="assets/images/cart/3.jpg" alt=""
                          /></a>
                        </div>
                        <div class="cart-text">
                          <h5 class="title">
                            <a href="cart.html">Eleifend quam</a>
                          </h5>
                          <div class="cart-text-btn">
                            <div class="cart-qty">
                              <span>1×</span>
                              <span class="cart-price">$98.00</span>
                            </div>
                            <button type="button">
                              <i class="ion-trash-b"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div
                        class="cart-price-total d-flex justify-content-between"
                      >
                        <h5>Total :</h5>
                        <h5>$166.00</h5>
                      </div>
                      <div class="cart-links d-flex justify-content-between">
                        <a
                          class="btn product-cart button-icon flosun-button dark-btn"
                          href="cart.html"
                          >View cart</a
                        >
                        <a
                          class="btn flosun-button secondary-btn rounded-0"
                          href="checkout.html"
                          >Checkout</a
                        >
                      </div>
                    </div> -->
                  <!-- </li> -->
                  <!-- <li class="sidemenu-wrap">
                    <a href="#"><i class="fa fa-search"></i> </a>
                    <ul
                      class="dropdown-sidemenu dropdown-hover-2 dropdown-search"
                    >
                      <li>
                        <form action="#">
                          <input
                            name="search"
                            id="search"
                            placeholder="Search"
                            type="text"
                            autocomplete="off"
                            autocorrect="off"
                          />
                          <button type="submit">
                            <i class="fa fa-search"></i>
                          </button>
                        </form>
                      </li>
                    </ul>
                  </li> -->
                  <!-- <li class="account-menu-wrap d-none d-lg-flex">
                    <a href="#" class="off-canvas-menu-btn">
                      <i class="fa fa-bars"></i>
                    </a>
                  </li> -->
                  <li class="mobile-menu-btn d-lg-none">
                    <a class="off-canvas-btn" href="#">
                      <i class="fa fa-bars"></i>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Main Header Area End -->
      <!-- off-canvas menu start -->
      <aside class="off-canvas-wrapper" id="mobileMenu">
        <div class="off-canvas-overlay"></div>
        <div class="off-canvas-inner-content">
          <div class="btn-close-off-canvas">
            <i class="fa fa-times"></i>
          </div>
          <div class="off-canvas-inner">
            <!-- mobile menu start -->
            <div class="mobile-navigation">
              <!-- mobile menu navigation start -->
              <nav>
                <ul class="mobile-menu">
                  <?php
                  // Check if current page is index.php
                  $current_page = basename($_SERVER['PHP_SELF']);
                  $is_index = ($current_page == 'index.php');
                  
                  // Set base URL for navigation links
                  // If on index.php, use hash only. If on other pages, redirect to index.php with hash
                  $nav_base = $is_index ? '' : 'index.php';
                  
                  // Build language switcher URL preserving current query parameters
                  $current_params = $_GET;
                  $current_params['lang'] = getCurrentLang() === 'en' ? 'ar' : 'en';
                  $lang_switch_url = '?' . http_build_query($current_params);
                  ?>
                  
                  <li class="home-menu-item" style="display: none;">
                    <a href="<?php echo $nav_base; ?>#home" class="<?php echo ($current_page == 'index.php' && !isset($_GET['section'])) ? 'active' : ''; ?>">
                      <span class="menu-text" data-translate="home"><?php echo t('home'); ?></span>
                    </a>
                  </li>
                  
                  <!-- <li>
                    <a href="<?php echo $nav_base; ?>#products">
                      <span class="menu-text" data-translate="products"><?php echo t('products'); ?></span>
                    </a>
                  </li> -->
                  
                  <li id="bestSellerMobileMenuItem">
                    <a href="<?php echo $nav_base; ?>#best_seller">
                      <span class="menu-text" data-translate="best_seller"><?php echo t('best_seller'); ?></span>
                    </a>
                  </li>
                  
                  <li id="weeklyOfferMobileMenuItem">
                    <a href="<?php echo $nav_base; ?>#weekly_offer">
                      <span class="menu-text" data-translate="weekly_offer"><?php echo t('weekly_offer'); ?></span>
                    </a>
                  </li>

                  <li id="chatMobileMenuItem">
                    <a href="chat.php">
                      <span class="menu-text" data-translate="chat"><?php echo t('chat'); ?></span>
                    </a>
                  </li>
                  <li id="pointsMobileMenuItem" style="display: none;">
                    <a href="#" id="pointsMobileLink">
                      <span class="menu-text"><?php echo getCurrentLang() === 'ar' ? 'النقاط' : 'Points'; ?></span>
                    </a>
                  </li>
                  <li id="ordersNotificationsMobileMenuItem" style="display: none;">
                    <a href="order-notifications.php">
                      <span class="menu-text"><?php echo getCurrentLang() === 'ar' ? 'اشعارات الطلبات' : 'Order Notifications'; ?></span>
                    </a>
                  </li>
                  
                  <li id="ordersMobileMenuItem" style="display: none;">
                    <a href="my-account.php">
                      <span class="menu-text" data-translate="orders"><?php echo t('orders'); ?></span>
                    </a>
                  </li>
                  
                  <li id="myOrdersMobileMenuItem" style="display: none;">
                    <a href="my-orders.php">
                      <span class="menu-text" data-translate="my_orders"><?php echo t('my_orders'); ?></span>
                    </a>
                  </li>
                  
                  <li>
                    <?php
                    // Build language switcher URL preserving current query parameters
                    $current_params = $_GET;
                    $current_params['lang'] = getCurrentLang() === 'en' ? 'ar' : 'en';
                    $lang_switch_url = '?' . http_build_query($current_params);
                    ?>
                    <a href="<?php echo $lang_switch_url; ?>" id="langSwitchMobile">
                      <span class="menu-text"><?php echo getCurrentLang() === 'en' ? t('arabic') : t('english'); ?></span>
                    </a>
                  </li>
                </ul>
              </nav>
              <!-- mobile menu navigation end -->
            </div>
            <!-- mobile menu end -->
            <div class="offcanvas-widget-area">
              <div class="mobile-menu-logo">
                <a href="index.php">
                  <img
                    class="img-full"
                    src="assets/images/logo.png"
                    alt="Header Logo"
                  />
                </a>
              </div>
            </div>
            </div>
          </div>
        </div>
      </aside>
      <!-- off-canvas menu end -->
      <!-- off-canvas menu start -->
      <aside class="off-canvas-menu-wrapper" id="sideMenu">
        <div class="off-canvas-overlay"></div>
        <div class="off-canvas-inner-content">
          <div class="off-canvas-inner">
            <div class="btn-close-off-canvas">
              <i class="fa fa-times"></i>
            </div>
            <!-- offcanvas widget area start -->
            <div class="offcanvas-widget-area">
              <ul class="menu-top-menu">
                <li><a href="about-us.html">About Us</a></li>
              </ul>
              <p class="desc-content">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                eiusmod tempor incididunt ut labore et dolore magna aliqua.
                <br />
                Ut enim ad minim veniam, quis nostrud exercitation ullamco
                laboris nisi ut aliquip ex ea commodo consequat. <br />
                Duis aute irure dolor in reprehenderit in voluptate velit esse
                cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat
                cupidatat non proident, sunt in culpa qui officia deserunt
                mollit anim id est laborum.
              </p>
              <div class="switcher">
                <div class="language">
                  <span class="switcher-title">Language: </span>
                  <div class="switcher-menu">
                    <ul>
                      <li>
                        <a href="#">English</a>
                        <ul class="switcher-dropdown">
                          <li><a href="#">German</a></li>
                          <li><a href="#">French</a></li>
                        </ul>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="currency">
                  <span class="switcher-title">Currency: </span>
                  <div class="switcher-menu">
                    <ul>
                      <li>
                        <a href="#">$ USD</a>
                        <ul class="switcher-dropdown">
                          <li><a href="#">€ EUR</a></li>
                        </ul>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="top-info-wrap text-left text-black">
                <ul class="address-info">
                  <li>
                    <i class="fa fa-phone"></i>
                    <a href="info@yourdomain.com">(1245) 2456 012</a>
                  </li>
                  <li>
                    <i class="fa fa-envelope"></i>
                    <a href="info@yourdomain.com">info@yourdomain.com</a>
                  </li>
                </ul>
                <div class="widget-social">
                  <a class="facebook-color-bg" title="Facebook-f" href="#"
                    ><i class="fa fa-facebook-f"></i
                  ></a>
                  <a class="twitter-color-bg" title="Twitter" href="#"
                    ><i class="fa fa-twitter"></i
                  ></a>
                  <a class="linkedin-color-bg" title="Linkedin" href="#"
                    ><i class="fa fa-linkedin"></i
                  ></a>
                  <a class="youtube-color-bg" title="Youtube" href="#"
                    ><i class="fa fa-youtube"></i
                  ></a>
                  <a class="vimeo-color-bg" title="Vimeo" href="#"
                    ><i class="fa fa-vimeo"></i
                  ></a>
                </div>
              </div>
            </div>
            <!-- offcanvas widget area end -->
          </div>
        </div>
      </aside>
      <!-- off-canvas menu end -->
    </header>
    <!-- Header Area End Here -->
    <!-- Driver Points Status Banner (Driver only) -->
    <div id="driverHeaderPointsBanner" style="display:none; margin: 0 0 10px;">
      <div class="container">
        <div id="driverHeaderPointsBannerInner" style="border-radius: 8px; padding: 8px 12px; font-size: 13px; line-height: 1.35; font-weight: 600; border: 1px solid transparent;"></div>
      </div>
    </div>
    
    <!-- Points Modal -->
    <div class="modal flosun-modal fade" id="pointsModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
        <div class="modal-content">
          <button type="button" class="close close-button" data-bs-dismiss="modal" aria-label="Close">
            <span class="close-icon" aria-hidden="true">×</span>
          </button>
          <div class="modal-body" style="text-align: center; padding: 40px 30px;">
            <div id="pointsModalClientBlock">
              <div style="margin-bottom: 25px;">
                <i class="fa fa-star" style="font-size: 48px; color: #ffd700; margin-bottom: 15px;"></i>
                <h4 style="margin-bottom: 20px; font-weight: 600; color: #333;">AREPoints</h4>
              </div>
              
              <div id="pointsModalContent">
                <div style="margin-bottom: 20px;">
                  <p style="color: #666; margin-bottom: 8px; font-size: 14px;">إجمالي النقاط</p>
                  <h3 style="font-size: 32px; font-weight: 700; color: #ffffff; margin: 0;" id="pointsModalTotal">0 AREPoints</h3>
                </div>
                
                <div style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                  <p style="color: #666; margin-bottom: 8px; font-size: 14px;">النقاط القابلة للسحب</p>
                  <h4 style="font-size: 24px; font-weight: 600; color: #333; margin: 0;" id="pointsModalWithdrawable">0 AREPoints</h4>
                </div>
                
                <div style="margin-bottom: 25px; padding: 15px; background: #e8f5e9; border-radius: 8px; border: 2px solid #ffffff;">
                  <p style="color: #666; margin-bottom: 8px; font-size: 14px;">القيمة النقدية القابلة للسحب</p>
                  <h4 style="font-size: 24px; font-weight: 600; color: #ffffff; margin: 0;" id="pointsModalCash">0 JOD</h4>
                </div>
                
                <div style="margin-bottom: 20px;">
                  <p style="color: #999; font-size: 12px; margin: 0;">100 AREPoints = 5 JOD</p>
                  <p style="color: #999; font-size: 12px; margin: 5px 0 0 0;">الحد الأدنى للسحب: 100 AREPoints</p>
                </div>
                
                <button type="button" class="btn flosun-button secondary-btn theme-color rounded-0" id="sendRedemptionBtn" style="width: 100%; font-weight: 600; margin-top: 10px;" disabled>
                  <i class="fa fa-paper-plane" style="margin-left: 8px;"></i>
                  <span>إرسال طلب الاسترداد</span>
                </button>
              </div>
            </div>

            <div id="pointsModalDriverBlock" style="display: none;">
              <div style="margin-bottom: 18px;">
                <div style="width: 56px; height: 56px; margin: 0 auto 12px; background: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                  <i class="fa fa-star" style="font-size: 26px; color: #fff;"></i>
                </div>
                <h4 id="driverPointsModalHeading" style="margin: 0 0 6px; font-weight: 600; color: #333;">AREPoints</h4>
                <p id="driverPointsModalSub" style="margin: 0; color: #666; font-size: 13px;"></p>
              </div>
              <div style="margin-bottom: 16px;">
                <p style="color: #666; margin-bottom: 6px; font-size: 14px;">إجمالي رصيد النقاط</p>
                <h3 id="driverPointsModalTotalBalance" style="font-size: 28px; font-weight: 700; margin: 0;">0 AREPoints</h3>
              </div>
              <div id="driverPointsRedeemSection" style="display: none; margin-bottom: 14px;">
                <div style="margin-bottom: 12px; padding: 14px; background: #f8f9fa; border-radius: 8px; border: 1px solid #e0e0e0;">
                  <p style="color: #666; margin-bottom: 6px; font-size: 14px;">النقاط القابلة للسحب</p>
                  <h4 id="driverPointsModalWithdrawable" style="font-size: 22px; font-weight: 600; color: #333; margin: 0;">0 AREPoints</h4>
                </div>
                <div style="margin-bottom: 12px; padding: 14px; background: #e8f5e9; border-radius: 8px; border: 2px solid #ffffff;">
                  <p style="color: #666; margin-bottom: 6px; font-size: 14px;">القيمة النقدية القابلة للسحب</p>
                  <h4 id="driverPointsModalWithdrawCash" style="font-size: 22px; font-weight: 600; color: #ffffff; margin: 0;">0.00 JOD</h4>
                </div>
                <p style="color: #999; font-size: 12px; margin: 0 0 10px;">100 AREPoints = 5 JOD — الحد الأدنى لطلب الاسترداد: 100 AREPoints</p>
                <button type="button" class="btn flosun-button secondary-btn theme-color rounded-0" id="driverSendRedemptionBtn" style="width: 100%; font-weight: 600;" disabled>
                  <i class="fa fa-paper-plane" style="margin-left: 8px;"></i>
                  <span>إرسال طلب الاسترداد</span>
                </button>
              </div>
              <div id="driverPointsPaySection" style="display: none; margin-bottom: 14px;">
                <div style="margin-bottom: 12px; padding: 14px; background: #fff5f5; border-radius: 8px; border: 2px solid #f5c6cb;">
                  <p style="color: #666; margin-bottom: 6px; font-size: 14px;">النقاط المستحقة للدفع</p>
                  <h4 id="driverPointsModalPayablePts" style="font-size: 22px; font-weight: 600; color: #c82333; margin: 0;">0 AREPoints</h4>
                </div>
                <div style="margin-bottom: 12px; padding: 14px; background: #fdecea; border-radius: 8px; border: 1px solid #f5c6cb;">
                  <p style="color: #666; margin-bottom: 6px; font-size: 14px;">القيمة النقدية المستحقة</p>
                  <h4 id="driverPointsModalPayableCash" style="font-size: 22px; font-weight: 600; color: #c82333; margin: 0;">0.00 JOD</h4>
                </div>
                <p style="color: #999; font-size: 12px; margin: 0 0 10px;">يتم سداد الرصيد السالب عبر بطاقة فيزا فقط.</p>
                <button type="button" class="btn flosun-button secondary-btn rounded-0" id="driverVisaPayBtn" style="width: 100%; font-weight: 600; background: #198754; border-color: #198754; color: #fff;">
                  <i class="fa fa-credit-card" style="margin-left: 8px;"></i>
                  <span>دفع مباشر بالفيزا</span>
                </button>
              </div>
              <div style="margin-top: 14px;">
                <a href="chat.php?driver_points_log=1" id="driverPointsActivityLink" style="display: inline-flex; align-items: center; gap: 8px; color: #075e54; font-size: 14px; font-weight: 600; text-decoration: none;">
                  <i class="fa fa-comments"></i>
                  <span>المحادثة — سجل السحب والدفع (للقراءة فقط)</span>
                </a>
              </div>
            </div>

            <div id="pointsModalMessage" style="display: none; margin-top: 15px; padding: 10px; border-radius: 4px; font-size: 13px;"></div>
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
              <i class="fa fa-sign-out" style="font-size: 48px; color: #ffffff; margin-bottom: 15px;"></i>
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
                    // Handle timeout specifically; ignore abort (navigation / duplicate request)
                    if (status === 'timeout') {
                        console.warn('Timeout checking user active status - assuming user is active');
                    } else if (status === 'abort') {
                        // Request cancelled — do not log as error
                    } else {
                        // On other errors, don't block user - just log it
                        console.warn('Error checking user active status from database:', error);
                    }
                    // Always assume active on error to avoid blocking user
                    if (callback) callback(true);
                }
            });
        }
        
        // Check block status for clients (user_type_id 3) - update without logout
        function checkUserBlockStatus() {
            try {
                var userDataStr = localStorage.getItem('user_data');
                if (!userDataStr) return;
                var userData = JSON.parse(userDataStr);
                if (!userData || !userData.id || userData.user_type_id != 3) return; // Only clients
                if (window.checkingUserBlock) return;
                window.checkingUserBlock = true;
                $.ajax({
                    url: API_BASE + 'users_check_block.php',
                    type: 'POST',
                    data: { id: userData.id },
                    dataType: 'json',
                    timeout: 10000,
                    success: function(response) {
                        window.checkingUserBlock = false;
                        if (response && (response.is_blocked === 0 || response.is_blocked === 1)) {
                            var newBlocked = response.is_blocked === 1;
                            if (userData.is_blocked != newBlocked) {
                                userData.is_blocked = newBlocked ? 1 : 0;
                                localStorage.setItem('user_data', JSON.stringify(userData));
                                showUserMenu(userData); // Refresh menu (chat link show/hide)
                            }
                        }
                    },
                    error: function() {
                        window.checkingUserBlock = false;
                    }
                });
            } catch (e) {}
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
            var isDriverUser = parseInt(userData.user_type_id, 10) === 5;
            if (isDriverUser && userNameMenuItem) {
                userNameMenuItem.style.display = 'none';
            }
            
            var pointsBannerMenuItem = document.getElementById('pointsBannerMenuItem');
            var welcomeImageMenuItem = document.getElementById('welcomeImageMenuItem');
            // Show points banner menu item only for admin (user_type_id = 1)
            if (pointsBannerMenuItem && userData.user_type_id == 1) {
                pointsBannerMenuItem.style.display = 'block';
            } else if (pointsBannerMenuItem) {
                pointsBannerMenuItem.style.display = 'none';
            }
            // Show welcome message (الرسالة الترحيبية) only for admin
            if (welcomeImageMenuItem && userData.user_type_id == 1) {
                welcomeImageMenuItem.style.display = 'block';
            } else if (welcomeImageMenuItem) {
                welcomeImageMenuItem.style.display = 'none';
            }
            
            // Show Orders in top bar (desktop + mobile) for admin, employee, and driver (user_type_id = 1,2,5)
            var ordersHeaderMenuItem = document.getElementById('ordersHeaderMenuItem');
            var ordersMobileMenuItem = document.getElementById('ordersMobileMenuItem');
            if (ordersHeaderMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2 || userData.user_type_id == 5)) {
                ordersHeaderMenuItem.style.display = 'block';
            } else if (ordersHeaderMenuItem) {
                ordersHeaderMenuItem.style.display = 'none';
            }
            if (ordersMobileMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2 || userData.user_type_id == 5)) {
                ordersMobileMenuItem.style.display = 'block';
            } else if (ordersMobileMenuItem) {
                ordersMobileMenuItem.style.display = 'none';
            }
            if (isDriverUser) {
                var isArabicMenu = (document.documentElement.getAttribute('dir') || '').toLowerCase() === 'rtl';
                if (ordersHeaderMenuItem) {
                    var ordersHeaderLink = ordersHeaderMenuItem.querySelector('a');
                    var ordersHeaderText = ordersHeaderMenuItem.querySelector('.menu-text');
                    if (ordersHeaderLink) ordersHeaderLink.setAttribute('href', 'accepted-orders.php');
                    if (ordersHeaderText) ordersHeaderText.textContent = (isArabicMenu ? 'الطلبات المقبولة' : 'Accepted Orders');
                }
                if (ordersMobileMenuItem) {
                    var ordersMobileLink = ordersMobileMenuItem.querySelector('a');
                    var ordersMobileText = ordersMobileMenuItem.querySelector('.menu-text');
                    if (ordersMobileLink) ordersMobileLink.setAttribute('href', 'accepted-orders.php');
                    if (ordersMobileText) ordersMobileText.textContent = (isArabicMenu ? 'الطلبات المقبولة' : 'Accepted Orders');
                }
            } else {
                if (ordersHeaderMenuItem) {
                    var ordersHeaderLinkDefault = ordersHeaderMenuItem.querySelector('a');
                    if (ordersHeaderLinkDefault) ordersHeaderLinkDefault.setAttribute('href', 'my-account.php');
                }
                if (ordersMobileMenuItem) {
                    var ordersMobileLinkDefault = ordersMobileMenuItem.querySelector('a');
                    if (ordersMobileLinkDefault) ordersMobileLinkDefault.setAttribute('href', 'my-account.php');
                }
            }

            // Driver-specific top menu items
            var pointsHeaderMenuItem = document.getElementById('pointsHeaderMenuItem');
            var pointsMobileMenuItem = document.getElementById('pointsMobileMenuItem');
            var ordersNotificationsHeaderMenuItem = document.getElementById('ordersNotificationsHeaderMenuItem');
            var ordersNotificationsMobileMenuItem = document.getElementById('ordersNotificationsMobileMenuItem');
            if (isDriverUser) {
                if (pointsHeaderMenuItem) pointsHeaderMenuItem.style.display = 'block';
                if (pointsMobileMenuItem) pointsMobileMenuItem.style.display = 'block';
                if (ordersNotificationsHeaderMenuItem) ordersNotificationsHeaderMenuItem.style.display = 'block';
                if (ordersNotificationsMobileMenuItem) ordersNotificationsMobileMenuItem.style.display = 'block';
                var driverPointsChatHref = 'chat.php?driver_points_log=1';
                var pointsHdrA = document.getElementById('pointsHeaderLink');
                var pointsMobA = document.getElementById('pointsMobileLink');
                if (pointsHdrA) pointsHdrA.setAttribute('href', driverPointsChatHref);
                if (pointsMobA) pointsMobA.setAttribute('href', driverPointsChatHref);
            } else {
                if (pointsHeaderMenuItem) pointsHeaderMenuItem.style.display = 'none';
                if (pointsMobileMenuItem) pointsMobileMenuItem.style.display = 'none';
                if (ordersNotificationsHeaderMenuItem) ordersNotificationsHeaderMenuItem.style.display = 'none';
                if (ordersNotificationsMobileMenuItem) ordersNotificationsMobileMenuItem.style.display = 'none';
                var pointsHdrAReset = document.getElementById('pointsHeaderLink');
                var pointsMobAReset = document.getElementById('pointsMobileLink');
                if (pointsHdrAReset) pointsHdrAReset.setAttribute('href', '#');
                if (pointsMobAReset) pointsMobAReset.setAttribute('href', '#');
            }
            
            // Show users management menu item only for admin (user_type_id = 1)
            var usersManagementMenuItem = document.getElementById('usersManagementMenuItem');
            if (usersManagementMenuItem && userData.user_type_id == 1) {
                usersManagementMenuItem.style.display = 'block';
            } else if (usersManagementMenuItem) {
                usersManagementMenuItem.style.display = 'none';
            }

            // Show driver points settings menu item only for admin (user_type_id = 1)
            var driverPointsSettingsMenuItem = document.getElementById('driverPointsSettingsMenuItem');
            if (driverPointsSettingsMenuItem && userData.user_type_id == 1) {
                driverPointsSettingsMenuItem.style.display = 'block';
            } else if (driverPointsSettingsMenuItem) {
                driverPointsSettingsMenuItem.style.display = 'none';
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
            
            // Hide "My Orders" menu item for admin, employee, and driver (user_type_id = 1,2,5)
            if (myOrdersMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2 || userData.user_type_id == 5)) {
                myOrdersMenuItem.style.display = 'none';
            } else if (myOrdersMenuItem) {
                myOrdersMenuItem.style.display = 'block';
            }
            
            if (wishlistMenuItem) wishlistMenuItem.style.display = 'block';
            if (logoutMenuItem) logoutMenuItem.style.display = 'block';
            
            // Hide "My Orders" in header menu (desktop and mobile) for admin and employee (user_type_id = 1 or 2)
            var myOrdersHeaderMenuItem = document.getElementById('myOrdersHeaderMenuItem');
            var myOrdersMobileMenuItem = document.getElementById('myOrdersMobileMenuItem');
            if (myOrdersHeaderMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2 || userData.user_type_id == 5)) {
                myOrdersHeaderMenuItem.style.display = 'none';
            } else if (myOrdersHeaderMenuItem) {
                myOrdersHeaderMenuItem.style.display = 'block';
            }
            if (myOrdersMobileMenuItem && (userData.user_type_id == 1 || userData.user_type_id == 2 || userData.user_type_id == 5)) {
                myOrdersMobileMenuItem.style.display = 'none';
            } else if (myOrdersMobileMenuItem) {
                myOrdersMobileMenuItem.style.display = 'block';
            }
            
            // Hide Chat menu for blocked clients (user_type_id = 3 and is_blocked = 1) - they cannot access chat at all
            var chatHeaderMenuItem = document.getElementById('chatHeaderMenuItem');
            var chatMobileMenuItem = document.getElementById('chatMobileMenuItem');
            var isBlockedClient = (userData.user_type_id == 3 && userData.is_blocked == 1);
            if (isDriverUser) {
                if (chatHeaderMenuItem) chatHeaderMenuItem.style.display = 'none';
                if (chatMobileMenuItem) chatMobileMenuItem.style.display = 'none';
            } else {
                if (chatHeaderMenuItem) {
                    chatHeaderMenuItem.style.display = isBlockedClient ? 'none' : 'block';
                    var chaReset = chatHeaderMenuItem.querySelector('a');
                    if (chaReset) chaReset.setAttribute('href', 'chat.php');
                }
                if (chatMobileMenuItem) {
                    chatMobileMenuItem.style.display = isBlockedClient ? 'none' : 'block';
                    var chmaReset = chatMobileMenuItem.querySelector('a');
                    if (chmaReset) chmaReset.setAttribute('href', 'chat.php');
                }
            }
            
            // Hide Best Seller and Weekly Offer from admin and users (show only for clients, user_type_id = 3)
            var isAdminOrUser = (userData.user_type_id == 1 || userData.user_type_id == 2 || userData.user_type_id == 5);
            var bestSellerHeader = document.getElementById('bestSellerHeaderMenuItem');
            var bestSellerMobile = document.getElementById('bestSellerMobileMenuItem');
            var weeklyOfferHeader = document.getElementById('weeklyOfferHeaderMenuItem');
            var weeklyOfferMobile = document.getElementById('weeklyOfferMobileMenuItem');
            if (bestSellerHeader) bestSellerHeader.style.display = isAdminOrUser ? 'none' : 'block';
            if (bestSellerMobile) bestSellerMobile.style.display = isAdminOrUser ? 'none' : 'block';
            if (weeklyOfferHeader) weeklyOfferHeader.style.display = isAdminOrUser ? 'none' : 'block';
            if (weeklyOfferMobile) weeklyOfferMobile.style.display = isAdminOrUser ? 'none' : 'block';
            
            // Hide points badge for admin and employee only (drivers use AREPoints like clients)
            var pointsBadgeContainer = document.getElementById('pointsBadgeContainer');
            if (pointsBadgeContainer && (userData.user_type_id == 1 || userData.user_type_id == 2)) {
                pointsBadgeContainer.style.display = 'none';
            }
            // Driver profile dropdown: keep only edit account + logout
            if (isDriverUser) {
                if (wishlistMenuItem) wishlistMenuItem.style.display = 'none';
                if (pointsBannerMenuItem) pointsBannerMenuItem.style.display = 'none';
                if (welcomeImageMenuItem) welcomeImageMenuItem.style.display = 'none';
                if (usersManagementMenuItem) usersManagementMenuItem.style.display = 'none';
                if (driverPointsSettingsMenuItem) driverPointsSettingsMenuItem.style.display = 'none';
                if (pointsStatisticsMenuItem) pointsStatisticsMenuItem.style.display = 'none';
                if (customerComplaintsMenuItem) customerComplaintsMenuItem.style.display = 'none';
                if (categoriesManagementMenuItem) categoriesManagementMenuItem.style.display = 'none';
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
            var pointsBannerMenuItem = document.getElementById('pointsBannerMenuItem');
            if (pointsBannerMenuItem) pointsBannerMenuItem.style.display = 'none';
            var welcomeImageMenuItemEl = document.getElementById('welcomeImageMenuItem');
            if (welcomeImageMenuItemEl) welcomeImageMenuItemEl.style.display = 'none';
            var usersManagementMenuItem = document.getElementById('usersManagementMenuItem');
            if (usersManagementMenuItem) usersManagementMenuItem.style.display = 'none';
            var driverPointsSettingsMenuItem = document.getElementById('driverPointsSettingsMenuItem');
            if (driverPointsSettingsMenuItem) driverPointsSettingsMenuItem.style.display = 'none';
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
            var pointsHeaderMenuItem = document.getElementById('pointsHeaderMenuItem');
            var pointsMobileMenuItem = document.getElementById('pointsMobileMenuItem');
            var ordersNotificationsHeaderMenuItem = document.getElementById('ordersNotificationsHeaderMenuItem');
            var ordersNotificationsMobileMenuItem = document.getElementById('ordersNotificationsMobileMenuItem');
            if (myOrdersHeaderMenuItem) myOrdersHeaderMenuItem.style.display = 'none';
            if (myOrdersMobileMenuItem) myOrdersMobileMenuItem.style.display = 'none';
            if (ordersHeaderMenuItem) ordersHeaderMenuItem.style.display = 'none';
            if (ordersMobileMenuItem) ordersMobileMenuItem.style.display = 'none';
            if (pointsHeaderMenuItem) pointsHeaderMenuItem.style.display = 'none';
            if (pointsMobileMenuItem) pointsMobileMenuItem.style.display = 'none';
            if (ordersNotificationsHeaderMenuItem) ordersNotificationsHeaderMenuItem.style.display = 'none';
            if (ordersNotificationsMobileMenuItem) ordersNotificationsMobileMenuItem.style.display = 'none';
            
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
            checkUserBlockStatus(); // Check block status for clients (no logout needed)
            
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
            is_driver: false,
            total_points: 0,
            withdrawable_points: 0,
            withdrawable_cash: 0,
            driver_redeemable_points: 0,
            driver_redeemable_cash: 0,
            driver_payable_points: 0,
            driver_payable_cash: 0,
            driver_must_pay: false,
            driver_can_redeem: false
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

        function getLoggedUserTypeId() {
            try {
                var userDataStr = localStorage.getItem('user_data');
                if (userDataStr) {
                    var userData = JSON.parse(userDataStr);
                    return parseInt(userData.user_type_id, 10) || 0;
                }
            } catch (e) {}
            return 0;
        }
        
        // Load user points
        function loadUserPoints() {
            currentClientId = getClientId();
            if (!currentClientId) {
                hidePointsBadge();
                return;
            }
            
            // Check user type - hide points for admin and employee (user_type_id = 1 or 2)
            var userTypeId = 0;
            try {
                var userDataStr = localStorage.getItem('user_data');
                if (userDataStr) {
                    var userData = JSON.parse(userDataStr);
                    userTypeId = parseInt(userData.user_type_id, 10) || 0;
                    if (userData.user_type_id == 1 || userData.user_type_id == 2) {
                        hidePointsBadge();
                        return;
                    }
                }
            } catch (e) {
                console.error('Error checking user type:', e);
            }

            if (userTypeId === 5) {
                var fd = new FormData();
                fd.append('user_id', currentClientId);
                fetch(API_BASE + 'driver_points_balance_fetch_api.php', {
                    method: 'POST',
                    body: fd
                })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data.status === 'success' && data.data) {
                        var d = data.data;
                        var total = parseInt(d.total_points, 10) || 0;
                        var redeemRaw = parseInt(d.redeemable_points, 10) || 0;
                        var redeemFloored = Math.floor(Math.max(redeemRaw, 0) / 100) * 100;
                        var pv = parseFloat(d.point_value_jod) || 0.05;
                        var redeemCash = (redeemFloored * pv).toFixed(2);
                        pointsData = {
                            is_driver: true,
                            total_points: total,
                            withdrawable_points: redeemFloored,
                            withdrawable_cash: redeemCash,
                            driver_redeemable_points: redeemFloored,
                            driver_redeemable_cash: redeemCash,
                            driver_payable_points: parseInt(d.payable_points, 10) || 0,
                            driver_payable_cash: d.payable_cash || '0.00',
                            driver_must_pay: !!d.must_pay,
                            driver_can_redeem: !!d.can_redeem,
                            active_setting: d.active_setting || null
                        };
                        updatePointsBadge();
                        showPointsBadge();
                        renderDriverPointsHeaderBanner(pointsData.active_setting);
                    } else {
                        hidePointsBadge();
                        hideDriverPointsHeaderBanner();
                    }
                })
                .catch(function(error) {
                    console.error('Error loading driver points:', error);
                    hidePointsBadge();
                    hideDriverPointsHeaderBanner();
                });
                return;
            }

            pointsData.is_driver = false;
            hideDriverPointsHeaderBanner();
            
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
                    pointsData.is_driver = false;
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

        function hideDriverPointsHeaderBanner() {
            var wrap = document.getElementById('driverHeaderPointsBanner');
            if (wrap) {
                wrap.style.display = 'none';
                wrap.style.position = '';
                wrap.style.left = '';
                wrap.style.right = '';
                wrap.style.top = '';
                wrap.style.zIndex = '';
                wrap.style.margin = '';
            }
        }

        function isChatPage() {
            try {
                var p = (window.location.pathname || '').toLowerCase();
                return p.indexOf('/chat.php') !== -1 || p.endsWith('chat.php');
            } catch (e) {
                return false;
            }
        }

        function placeDriverBannerBelowBreadcrumbs() {
            var wrap = document.getElementById('driverHeaderPointsBanner');
            if (!wrap) return;
            var breadcrumbs = document.querySelector('.breadcrumbs-area');
            if (breadcrumbs && breadcrumbs.parentNode) {
                if (breadcrumbs.nextElementSibling !== wrap) {
                    breadcrumbs.insertAdjacentElement('afterend', wrap);
                }
            } else {
                // Fallback for pages that don't render breadcrumbs.
                var header = document.querySelector('.main-header-area');
                if (header && header.parentNode && header.nextElementSibling !== wrap) {
                    header.insertAdjacentElement('afterend', wrap);
                }
            }

            wrap.style.position = 'relative';
            wrap.style.left = '';
            wrap.style.right = '';
            wrap.style.top = '';
            wrap.style.zIndex = '20';
            wrap.style.margin = '8px 0 12px';
        }

        function renderDriverPointsHeaderBanner(activeSetting) {
            var wrap = document.getElementById('driverHeaderPointsBanner');
            var inner = document.getElementById('driverHeaderPointsBannerInner');
            if (!wrap || !inner || !activeSetting || isChatPage()) {
                hideDriverPointsHeaderBanner();
                return;
            }
            var isArabic = (document.documentElement.getAttribute('dir') === 'rtl');
            var effect = parseInt(activeSetting.points_effect, 10) === 1;
            var pointsValue = parseInt(activeSetting.points_value, 10) || 0;
            var redeemLimit = parseInt(activeSetting.redeem_limit_points, 10) || 0;
            var paymentLimit = parseInt(activeSetting.payment_limit_points, 10) || 0;
            var modeText = isArabic ? (effect ? 'زيادة' : 'نقصان') : (effect ? 'Increase' : 'Decrease');

            var titleText = isArabic ? 'إعدادات النقاط الحالية' : 'Current Points Settings';
            var modeLabel = isArabic ? 'الوضع' : 'Mode';
            var valueLabel = isArabic ? 'القيمة' : 'Value';
            var collectLabel = isArabic ? 'حد التجميع' : 'Max collect';
            var paymentLabel = isArabic ? 'حد الدفع' : 'Max payment';
            var modePillBg = effect ? 'rgba(27,94,32,0.12)' : 'rgba(230,81,0,0.14)';
            var modePillColor = effect ? '#1b5e20' : '#e65100';
            var iconBg = effect ? '#43a047' : '#fb8c00';
            var iconSymbol = effect ? '+' : '-';

            inner.innerHTML =
                '<div style="display:flex; align-items:flex-start; gap:10px; flex-wrap:wrap;">' +
                    '<div style="width:24px; height:24px; border-radius:50%; background:' + iconBg + '; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:14px; flex:0 0 auto;">' + iconSymbol + '</div>' +
                    '<div style="flex:1 1 240px; min-width:0;">' +
                        '<div style="font-size:13px; font-weight:800; margin-bottom:6px;">' + titleText + '</div>' +
                        '<div style="display:flex; flex-wrap:wrap; gap:6px;">' +
                            '<span style="padding:4px 8px; border-radius:999px; background:' + modePillBg + '; color:' + modePillColor + '; font-size:12px; font-weight:800;">' + modeLabel + ': ' + modeText + '</span>' +
                            '<span style="padding:4px 8px; border-radius:999px; background:rgba(255,255,255,0.6); font-size:12px; font-weight:700;">' + valueLabel + ': ' + pointsValue + '</span>' +
                            '<span style="padding:4px 8px; border-radius:999px; background:rgba(255,255,255,0.6); font-size:12px; font-weight:700;">' + collectLabel + ': ' + redeemLimit + '</span>' +
                            '<span style="padding:4px 8px; border-radius:999px; background:rgba(255,255,255,0.6); font-size:12px; font-weight:700;">' + paymentLabel + ': ' + paymentLimit + '</span>' +
                        '</div>' +
                    '</div>' +
                '</div>';
            if (effect) {
                inner.style.background = 'linear-gradient(135deg, #eef9f0 0%, #e3f4e7 100%)';
                inner.style.color = '#1b5e20';
                inner.style.borderColor = '#a5d6a7';
            } else {
                inner.style.background = 'linear-gradient(135deg, #fff6ea 0%, #ffefdc 100%)';
                inner.style.color = '#e65100';
                inner.style.borderColor = '#ffcc80';
            }
            // Updated placement: directly below breadcrumbs area.
            placeDriverBannerBelowBreadcrumbs();
            wrap.style.display = 'block';

            // Better mobile/tablet visual styling.
            var isNarrow = window.innerWidth <= 991;
            inner.style.borderRadius = isNarrow ? '10px' : '12px';
            inner.style.padding = isNarrow ? '9px 10px' : '10px 14px';
            inner.style.fontSize = isNarrow ? '12px' : '13px';
            inner.style.lineHeight = isNarrow ? '1.45' : '1.5';
            inner.style.fontWeight = '600';
            inner.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
        }

        // Force-load driver banner directly from API (independent from points badge flow).
        function loadDriverHeaderPointsBannerDirect() {
            var uid = getClientId();
            if (!uid || getLoggedUserTypeId() !== 5 || isChatPage()) {
                hideDriverPointsHeaderBanner();
                return;
            }
            var fd = new FormData();
            fd.append('user_id', uid);
            fetch(API_BASE + 'driver_points_balance_fetch_api.php', {
                method: 'POST',
                body: fd
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data && data.status === 'success' && data.data && data.data.active_setting) {
                    renderDriverPointsHeaderBanner(data.data.active_setting);
                } else {
                    hideDriverPointsHeaderBanner();
                }
            })
            .catch(function() {
                hideDriverPointsHeaderBanner();
            });
        }
        
        // Update points modal
        function updatePointsModal() {
            var msg = document.getElementById('pointsModalMessage');
            if (msg) {
                msg.style.display = 'none';
                msg.textContent = '';
            }

            var clientBlock = document.getElementById('pointsModalClientBlock');
            var driverBlock = document.getElementById('pointsModalDriverBlock');

            if (pointsData.is_driver) {
                if (clientBlock) clientBlock.style.display = 'none';
                if (driverBlock) driverBlock.style.display = 'block';

                var total = parseInt(pointsData.total_points, 10) || 0;
                var balEl = document.getElementById('driverPointsModalTotalBalance');
                if (balEl) {
                    balEl.textContent = total + ' AREPoints';
                    balEl.style.color = total < 0 ? '#c82333' : (total > 0 ? '#ffffff' : '#333');
                }

                var head = document.getElementById('driverPointsModalHeading');
                var sub = document.getElementById('driverPointsModalSub');
                if (total < 0) {
                    if (head) head.textContent = 'دفع نقاط';
                    if (sub) sub.textContent = 'رصيدك سالب — سداد عبر فيزا فقط.';
                } else if (total > 0) {
                    if (head) head.textContent = 'سحب نقاط';
                    if (sub) sub.textContent = 'يمكنك طلب الاسترداد مثل العملاء عند توفر الحد الأدنى.';
                } else {
                    if (head) head.textContent = 'AREPoints';
                    if (sub) sub.textContent = 'رصيدك صفر.';
                }

                var redeemSec = document.getElementById('driverPointsRedeemSection');
                var paySec = document.getElementById('driverPointsPaySection');
                var wPts = document.getElementById('driverPointsModalWithdrawable');
                var wCash = document.getElementById('driverPointsModalWithdrawCash');
                var pPts = document.getElementById('driverPointsModalPayablePts');
                var pCash = document.getElementById('driverPointsModalPayableCash');
                var drvRedeem = document.getElementById('driverSendRedemptionBtn');
                var drvVisa = document.getElementById('driverVisaPayBtn');

                if (redeemSec) redeemSec.style.display = total > 0 ? 'block' : 'none';
                if (paySec) paySec.style.display = total < 0 ? 'block' : 'none';

                if (wPts) wPts.textContent = (pointsData.driver_redeemable_points || 0) + ' AREPoints';
                if (wCash) wCash.textContent = (pointsData.driver_redeemable_cash || '0.00') + ' JOD';
                if (pPts) pPts.textContent = (pointsData.driver_payable_points || 0) + ' AREPoints';
                if (pCash) pCash.textContent = (pointsData.driver_payable_cash || '0.00') + ' JOD';

                if (drvRedeem) {
                    drvRedeem.disabled = (pointsData.driver_redeemable_points || 0) < 100;
                }
                if (drvVisa) {
                    drvVisa.disabled = !pointsData.driver_must_pay;
                }
                return;
            }

            if (clientBlock) clientBlock.style.display = 'block';
            if (driverBlock) driverBlock.style.display = 'none';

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
            pointsData.is_driver = (getLoggedUserTypeId() === 5);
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
        var pointsHeaderLink = document.getElementById('pointsHeaderLink');
        if (pointsHeaderLink) {
            pointsHeaderLink.addEventListener('click', function(e) {
                if (getLoggedUserTypeId() === 5) {
                    return;
                }
                e.preventDefault();
                openPointsModal();
            });
        }
        var pointsMobileLink = document.getElementById('pointsMobileLink');
        if (pointsMobileLink) {
            pointsMobileLink.addEventListener('click', function(e) {
                if (getLoggedUserTypeId() === 5) {
                    return;
                }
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

        var driverSendRedemptionBtn = document.getElementById('driverSendRedemptionBtn');
        if (driverSendRedemptionBtn) {
            driverSendRedemptionBtn.addEventListener('click', function() {
                var uid = getClientId();
                var pts = parseInt(pointsData.driver_redeemable_points, 10) || 0;
                if (!uid || pts < 100) {
                    return;
                }
                driverSendRedemptionBtn.disabled = true;
                driverSendRedemptionBtn.innerHTML = '<i class="fa fa-spinner fa-spin" style="margin-left: 8px;"></i> <span>جاري الإرسال...</span>';
                var formData = new FormData();
                formData.append('client_id', uid);
                formData.append('points', pts);
                fetch(API_BASE + 'points_redeem_api.php', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Authorization': 'Bearer AREvents_Mobile_App_Token_2024_Secure'
                    }
                })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    var messageDiv = document.getElementById('pointsModalMessage');
                    if (data.status === 'success') {
                        if (messageDiv) {
                            messageDiv.className = 'alert alert-success';
                            messageDiv.textContent = data.message || 'تم إنشاء طلب الاسترداد.';
                            messageDiv.style.display = 'block';
                        }
                        setTimeout(function() {
                            loadUserPoints();
                            updatePointsModal();
                            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                                var modal = bootstrap.Modal.getInstance(document.getElementById('pointsModal'));
                                if (modal) {
                                    setTimeout(function() { modal.hide(); }, 2000);
                                }
                            } else {
                                setTimeout(function() { jQuery('#pointsModal').modal('hide'); }, 2000);
                            }
                        }, 1500);
                    } else {
                        if (messageDiv) {
                            messageDiv.className = 'alert alert-danger';
                            messageDiv.textContent = data.message || 'حدث خطأ.';
                            messageDiv.style.display = 'block';
                        }
                        driverSendRedemptionBtn.disabled = false;
                        driverSendRedemptionBtn.innerHTML = '<i class="fa fa-paper-plane" style="margin-left: 8px;"></i> <span>إرسال طلب الاسترداد</span>';
                    }
                })
                .catch(function() {
                    var messageDiv = document.getElementById('pointsModalMessage');
                    if (messageDiv) {
                        messageDiv.className = 'alert alert-danger';
                        messageDiv.textContent = 'حدث خطأ في الاتصال.';
                        messageDiv.style.display = 'block';
                    }
                    driverSendRedemptionBtn.disabled = false;
                    driverSendRedemptionBtn.innerHTML = '<i class="fa fa-paper-plane" style="margin-left: 8px;"></i> <span>إرسال طلب الاسترداد</span>';
                });
            });
        }

        var driverVisaPayBtn = document.getElementById('driverVisaPayBtn');
        if (driverVisaPayBtn) {
            driverVisaPayBtn.addEventListener('click', function() {
                var uid = getClientId();
                if (!uid || !pointsData.driver_must_pay) {
                    return;
                }
                driverVisaPayBtn.disabled = true;
                var formData = new FormData();
                formData.append('user_id', uid);
                fetch(API_BASE + 'driver_points_payment_visa_api.php', {
                    method: 'POST',
                    body: formData
                })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.success && data.redirect_url) {
                        window.location.href = data.redirect_url;
                        return;
                    }
                    var messageDiv = document.getElementById('pointsModalMessage');
                    if (messageDiv) {
                        messageDiv.className = 'alert alert-danger';
                        messageDiv.textContent = data.message || 'تعذر بدء الدفع.';
                        messageDiv.style.display = 'block';
                    }
                    driverVisaPayBtn.disabled = false;
                })
                .catch(function() {
                    var messageDiv = document.getElementById('pointsModalMessage');
                    if (messageDiv) {
                        messageDiv.className = 'alert alert-danger';
                        messageDiv.textContent = 'حدث خطأ في الاتصال.';
                        messageDiv.style.display = 'block';
                    }
                    driverVisaPayBtn.disabled = false;
                });
            });
        }
        
        // Initialize on page load
        function initPointsSystem() {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(loadUserPoints, 500);
                    setTimeout(loadDriverHeaderPointsBannerDirect, 700);
                });
            } else {
                setTimeout(loadUserPoints, 500);
                setTimeout(loadDriverHeaderPointsBannerDirect, 700);
            }
        }
        
        initPointsSystem();
        
        // Reload points periodically (every 30 seconds)
        setInterval(function() {
            if (currentClientId) {
                loadUserPoints();
                loadDriverHeaderPointsBannerDirect();
            }
        }, 30000);

        window.addEventListener('resize', function() {
            var wrap = document.getElementById('driverHeaderPointsBanner');
            if (wrap && wrap.style.display === 'block') {
                placeDriverBannerBelowBreadcrumbs();
            }
        });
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
    <script>

function loadMiniCart() {

    let cart =
    JSON.parse(localStorage.getItem('cart') || '[]');

    let count = 0;
    let total = 0;
    let html = '';

    if (cart.length === 0) {

        document.getElementById('cartCount').innerHTML = 0;

        document.getElementById('miniCartTotal').innerHTML =
            '$0.00';

        document.getElementById('miniCartItems').innerHTML =
        `
        <div class="text-center p-3">
            Cart Empty
        </div>
        `;

        return;
    }

    cart.forEach((item,index)=>{

        let qty =
        parseInt(item.qty);

        let price =
        parseFloat(item.price);

        count += qty;

        total += (price * qty);

        html += `
        <div class="single-cart-item">

            <div class="cart-img">
                <a href="cart.php">
                    <img src="${item.image}" alt="">
                </a>
            </div>

            <div class="cart-text">

                <h5 class="title">
                    <a href="cart.php">
                        ${item.name}
                    </a>
                </h5>

                <div class="cart-text-btn">

                    <div class="cart-qty">
                        <span>${qty}×</span>
                        <span class="cart-price">
                            $${price.toFixed(2)}
                        </span>
                    </div>

                    <button type="button"
                            onclick="removeMiniCartItem(${index})">
                        <i class="ion-trash-b"></i>
                    </button>

                </div>

            </div>

        </div>
        `;
    });

    document.getElementById('miniCartItems').innerHTML =
    html;

    document.getElementById('cartCount').innerHTML =
    count;

    document.getElementById('miniCartTotal').innerHTML =
    '$' + total.toFixed(2);
}

function removeMiniCartItem(index){

    let cart =
    JSON.parse(localStorage.getItem('cart') || '[]');

    cart.splice(index,1);

    localStorage.setItem(
        'cart',
        JSON.stringify(cart)
    );

    loadMiniCart();

    if(typeof loadCart === 'function'){
        loadCart();
    }
}

window.addEventListener(
    'load',
    loadMiniCart
);

</script>