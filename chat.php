<?php
include "header.php";
$driverPayReturn = isset($_GET['driver_points_payment']) ? (string) $_GET['driver_points_payment'] : '';
$are_driver_points_log = (isset($_GET['driver_points_log']) && (string) $_GET['driver_points_log'] === '1')
    || in_array($driverPayReturn, ['success', 'failed', 'error'], true);
?>
<script>window.ARE_DRIVER_POINTS_LOG = <?php echo !empty($are_driver_points_log) ? 'true' : 'false'; ?>;</script>
  <!-- Extra CSS/JS needed only for chat -->
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css'>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/material-design-icons/3.0.1/iconfont/material-icons.min.css'>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <link rel="stylesheet" href="./style.css">
  <style>
    /* WhatsApp-like styling overrides */
    * {
      box-sizing: border-box;
    }

    :root {
      --chat-site-header-offset: 110px;
    }

    html,
    body {
      margin: 0;
      padding: 0;
      overflow-x: hidden;
      width: 100%;
      height: 100%;
    }

    body {
      background-color: #e5ddd5 !important;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow-x: hidden;
      overflow-y: auto;
      margin: 0;
      padding: 0;
      width: 100%;
      height: auto;
      min-height: 100vh;
    }

    /* Chat layout wrapper below site header (fills viewport under .main-header-area) */
    .chat-page-wrapper {
      min-height: calc(100vh - var(--chat-site-header-offset));
      min-height: calc(100dvh - var(--chat-site-header-offset));
      display: flex;
      flex-direction: column;
      align-items: stretch;
    }

    .chat-page-wrapper > .container {
      margin: 0;
      padding: 0;
      flex: 1 1 auto;
      min-height: 0;
      border-radius: 0;
      max-width: 100%;
      width: 100%;
      overflow-x: hidden;
    }

    .row.no-gutters {
      margin: 0;
      width: 100%;
    }

    .col-md-4 {
      overflow-x: hidden;
      padding: 0;
    }

    .col-md-8 {
      overflow-x: hidden;
      padding: 0;
    }

    /* Mobile Sidebar Toggle Button */
    .mobile-sidebar-toggle {
      display: none;
      position: fixed;
      top: 10px;
      left: 15px;
      z-index: 1003;
      background: rgba(255, 255, 255, 0.95);
      color: #075e54;
      border: 2px solid rgba(7, 94, 84, 0.2);
      border-radius: 50%;
      width: 44px;
      height: 44px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
      pointer-events: auto;
      -webkit-tap-highlight-color: transparent;
    }

    .mobile-sidebar-toggle:hover {
      background: rgba(255, 255, 255, 1);
      transform: scale(1.05);
    }

    .mobile-sidebar-toggle:active {
      background: rgba(255, 255, 255, 1);
      transform: scale(0.95);
    }

    .mobile-sidebar-toggle i {
      font-size: 24px;
      pointer-events: none;
    }

    html[dir="rtl"] .mobile-sidebar-toggle {
      left: auto;
      right: 15px;
    }

    /* Mobile Sidebar Backdrop */
    .sidebar-backdrop {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 999;
    }

    .sidebar-backdrop.show {
      display: block;
    }

    .settings-tray {
      background: #075e54 !important;
      border-radius: 0;
      padding: 12px 15px;
      height: 60px;
      min-height: 60px;
      max-height: 60px;
      display: flex;
      align-items: center;
      position: relative;
      z-index: 10;
      flex-direction: row;
      flex-shrink: 0;
      /* justify-content: space-between; */
      overflow: hidden;
    }
    
    html[dir="rtl"] .settings-tray {
      flex-direction: row;
    }
    
    html[dir="rtl"] .settings-tray .profile-image {
      order: 2;
      margin-left: auto;
      margin-right: 0;
    }
    
    html[dir="rtl"] .settings-tray .settings-tray--right {
      order: 1;
    }

    .settings-tray--right {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
      justify-content: flex-end;
    }

    .settings-tray--right i {
      color: #fff !important;
      font-size: 22px;
      cursor: pointer;
      /* padding: 6px; */
      border-radius: 50%;
      transition: background-color 0.2s;
    }

    .settings-tray--right i:hover {
      color: rgba(255, 255, 255, 0.9) !important;
      background-color: rgba(255, 255, 255, 0.1);
    }

    /* Chat toolbar: unified spacing + shape (convert / block / create / manual / client order) */
    #convertUserTypeBtn,
    #blockClientBtn,
    #createOrderBtn,
    #createManualOrderBtn,
    #createClientOrderBtn {
      margin: 0;
      padding: 8px 14px;
      min-height: 38px;
      height: auto;
      border-radius: 10px;
      font-weight: 600;
      font-size: 13px;
      letter-spacing: 0.02em;
      gap: 8px;
      border: 1px solid rgba(255, 255, 255, 0.14);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
      flex-shrink: 0;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
    }
    
    /* Create Order Button Styles - Professional Design */
    #createOrderBtn {
      display: none;
      align-items: center;
      justify-content: center;
      background: #43a047;
      color: #ffffff;
      cursor: pointer;
      white-space: nowrap;
      line-height: 1;
    }
    
    #createOrderBtn:hover {
      background: #3d8c40;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
      transform: translateY(-1px);
    }
    
    #createOrderBtn:active {
      background: #2e7d32;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
      transform: translateY(0);
    }
    
    #createOrderBtn:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.35);
    }
    
    #createOrderBtn i {
      font-size: 18px;
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    #createOrderBtn span {
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    /* Mobile responsive */
    @media (max-width: 768px) {
      #convertUserTypeBtn,
      #blockClientBtn,
      #createOrderBtn,
      #createManualOrderBtn,
      #createClientOrderBtn {
        padding: 7px 12px;
        font-size: 12px;
        gap: 6px;
        min-height: 36px;
      }
      
      #convertUserTypeBtn i,
      #blockClientBtn i,
      #createOrderBtn i,
      #createManualOrderBtn i,
      #createClientOrderBtn i {
        font-size: 17px;
      }
    }
    
    @media (max-width: 480px) {
      #convertUserTypeBtn span,
      #blockClientBtn span,
      #createOrderBtn span,
      #createManualOrderBtn span,
      #createClientOrderBtn span {
        display: none;
      }
      
      #convertUserTypeBtn,
      #blockClientBtn,
      #createOrderBtn,
      #createManualOrderBtn,
      #createClientOrderBtn {
        padding: 8px;
        width: 38px;
        min-width: 38px;
        min-height: 38px;
        border-radius: 10px;
      }
    }

    /* Chat filter unread badges (Current / Fav) */
    .chat-filter-badge {
      display: none;
      margin-inline-start: 6px;
      padding: 0 6px;
      min-width: 18px;
      height: 18px;
      border-radius: 9px;
      background: #d32f2f;
      color: #fff;
      font-size: 11px;
      line-height: 18px;
      text-align: center;
      font-weight: 600;
    }
    
    /* Convert User Type Button Styles - Professional Design */
    #convertUserTypeBtn {
      display: none;
      align-items: center;
      justify-content: center;
      background: #fb8c00;
      color: #ffffff;
      cursor: pointer;
      white-space: nowrap;
      line-height: 1;
    }
    
    #convertUserTypeBtn[style*="display: inline-flex"],
    #convertUserTypeBtn[style*="display:inline-flex"] {
      display: inline-flex !important;
    }
    
    #convertUserTypeBtn:hover {
      background: #f57c00;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
      transform: translateY(-1px);
    }
    
    #convertUserTypeBtn:active {
      background: #ef6c00;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
      transform: translateY(0);
    }
    
    #convertUserTypeBtn:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(255, 152, 0, 0.35);
    }
    
    #convertUserTypeBtn i {
      font-size: 18px;
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    #convertUserTypeBtn span {
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    /* Manual Order Button Styles - Professional Design */
    #createManualOrderBtn {
      display: none;
      align-items: center;
      justify-content: center;
      background: #1e88e5;
      color: #ffffff;
      cursor: pointer;
      white-space: nowrap;
      line-height: 1;
    }
    
    #createManualOrderBtn:hover {
      background: #1976d2;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
      transform: translateY(-1px);
    }
    
    #createManualOrderBtn:active {
      background: #1565c0;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
      transform: translateY(0);
    }
    
    #createManualOrderBtn:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.35);
    }
    
    #createManualOrderBtn i {
      font-size: 18px;
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    #createManualOrderBtn span {
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    /* Block Client Button - Red, consistent with other header buttons */
    #blockClientBtn {
      display: none;
      align-items: center;
      justify-content: center;
      background: #e53935;
      color: #ffffff;
      cursor: pointer;
      white-space: nowrap;
      line-height: 1;
    }
    
    #blockClientBtn[style*="display: inline-flex"],
    #blockClientBtn[style*="display:inline-flex"] {
      display: inline-flex !important;
    }
    
    #blockClientBtn:hover {
      background: #c62828;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
      transform: translateY(-1px);
    }
    
    #blockClientBtn:active {
      background: #b71c1c;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
      transform: translateY(0);
    }
    
    #blockClientBtn:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(229, 57, 53, 0.35);
    }
    
    #blockClientBtn i {
      font-size: 18px;
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    #blockClientBtn span {
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    /* Client Order Button Styles - Similar to Manual Order */
    #createClientOrderBtn {
      display: none;
      align-items: center;
      justify-content: center;
      background: #ffa726;
      color: #ffffff;
      cursor: pointer;
      white-space: nowrap;
      line-height: 1;
    }
    
    #createClientOrderBtn:hover {
      background: #fb8c00;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
      transform: translateY(-1px);
    }
    
    #createClientOrderBtn:active {
      background: #f57c00;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
      transform: translateY(0);
    }
    
    #createClientOrderBtn:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(255, 167, 38, 0.4);
    }
    
    #createClientOrderBtn i {
      font-size: 18px;
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    #createClientOrderBtn span {
      line-height: 1;
      vertical-align: middle;
      opacity: 0.95;
    }
    
    #switchCategoryBtn {
      color: #ff0000 !important;
      background-color: white;
      padding: 10px;
      border-radius: 50%;
      margin-right: 10px;
      margin-left: 10px;
    }
    
    #switchCategoryBtn:hover {
      transform: scale(1.1);
      opacity: 0.8;
      background-color: rgba(123, 31, 162, 0.1);
      border-radius: 50%;
    }
    
    #switchCategoryBtn:active {
      transform: scale(0.95);
    }

    .search-box {
      display: none !important;
    }

    .friend-drawer {
      position: relative;
      padding: 12px 15px;
      border-bottom: 1px solid #f0f0f0;
      min-height: 70px;
      display: flex;
      align-items: center;
      gap: 22px;
      flex-direction: row;
    }
    
    html[dir="rtl"] .friend-drawer {
      flex-direction: row;
    }
    
    html[dir="rtl"] .friend-drawer .text {
      order: 1;
    }
    
    html[dir="rtl"] .friend-drawer .time {
      order: 2;
    }

    .friend-drawer--grey {
      border-bottom: none !important;
    }

    .friend-drawer .profile-image {
      flex-shrink: 0;
      width: 50px;
      height: 50px;
      object-fit: cover;
    }

    .friend-drawer .text {
      flex: 1;
      min-width: 0;
      overflow: hidden;
      text-align: left;
      direction: ltr;
    }

    html[dir="rtl"] .friend-drawer .text {
      text-align: right;
      direction: rtl;
      padding-right: 0;
      padding-left: 60px;
    }

    .friend-drawer .text h6 {
      margin: 0 0 4px 0;
      font-size: 15px;
      font-weight: 500;
      line-height: 1.4;
      /* white-space: nowrap; */
      overflow: hidden;
      /* text-overflow: ellipsis; */
      text-align: left;
      direction: ltr;
    }

    html[dir="rtl"] .friend-drawer .text h6 {
      text-align: right;
      direction: rtl;
    }

    .friend-drawer .text p {
      margin: 0;
      font-size: 13px;
      color: #667781;
      line-height: 1.4;
      /* white-space: nowrap; */
      overflow: hidden;
      /* text-overflow: ellipsis; */
      text-align: left;
      direction: ltr;
    }

    html[dir="rtl"] .friend-drawer .text p {
      text-align: right;
      direction: rtl;
    }

    .friend-drawer .text .conversation-category-label {
      margin: 0 0 4px 0;
      font-size: 12px;
      font-weight: 600;
      color: #008080;
      line-height: 1.3;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    html[dir="rtl"] .friend-drawer .text .conversation-category-label {
      text-align: right;
      direction: rtl;
    }
    html[dir="ltr"] .friend-drawer .text .conversation-category-label {
      text-align: left;
      direction: ltr;
    }

    .friend-drawer .time {
      position: absolute;
      top: 50px;
      right: 15px;
      font-size: 11px;
      color: #999;
      white-space: nowrap;
      flex-shrink: 0;
    }

    html[dir="rtl"] .friend-drawer .time {
      right: auto;
      left: 15px;
    }

    /* Notification badge for unread messages */
    .conversation-badge {
      position: absolute;
      top: 45px;
      right: 8px;
      background-color: #25d366;
      color: #fff;
      border-radius: 10px;
      min-width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: bold;
      padding: 0 6px;
      z-index: 10;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    html[dir="rtl"] .conversation-badge {
      right: auto;
      left: 8px;
    }

    .friend-drawer {
      position: relative;
    }

    .conversation-badge.hidden {
      display: none;
    }

    .friend-drawer.active {
      background: #e9edef !important;
    }

    .friend-drawer--grey {
      background: #075e54 !important;
      border-radius: 0;
    }

    .friend-drawer--grey .text h6,
    .friend-drawer--grey .text p {
      color: #fff !important;
    }

    .chat-panel {
      background: #f4f0eb;
      position: relative;
      overflow: hidden;
      padding: 0;
      max-width: 100%;
      flex: 1 1 0;
      min-height: 0;
      display: flex !important;
      flex-direction: column;
      height: 0;
      /* Required for flexbox to work with overflow */
    }

    #messagesContainer {
      position: relative;
      flex: 1 1 0;
      overflow-y: auto;
      overflow-x: hidden;
      display: block;
      padding: 20px 15px;
      height: 0;
      /* Required for flexbox to work with overflow */
      min-height: 0;
      /* Critical for flexbox scrolling */
      -webkit-overflow-scrolling: touch;
      /* Smooth scrolling on iOS */
      z-index: 1;

      background-size: 100% 400px;
      background-repeat: repeat-y;
      background-attachment: scroll;
    }

    /* Background logo pattern that replicates on scroll */
    #messagesContainer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      width: 100%;
      /* Height set by updateMessagesBackgroundHeight() to match content — avoid min-height: 200vh which inflated scroll area */
      min-height: 0;
      height: 100%;
      background-image: url('assets/images/logo.png');
      background-size: 70% auto;
      background-position: center top;
      background-repeat: repeat-y;
      background-attachment: scroll;
      opacity: 0.05;
      filter: grayscale(100%) brightness(15) contrast(0.05);
      z-index: 0;
      pointer-events: none;
    }

    @media (max-width: 1024px) {
      #messagesContainer::before {
        background-size: 60% auto;
        opacity: 0.08;
        background-repeat: repeat-y;
        background-position: center center;
      }
    }

    #messagesContainer::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      width: 100%;
      height: 100%;
      min-height: 100%;
      z-index: 0;
      pointer-events: none;
      mix-blend-mode: screen;
    }

    /* Ensure messages are above background */
    #messagesContainer>* {
      position: relative;
      z-index: 1;
    }

    @media (max-width: 1024px) {
      .chat-panel {
        padding: 15px 10px;
      }

    }

    /* Removed duplicate .chat-panel::before - using #messagesContainer::before instead */

    /* Removed duplicate .chat-panel::after - using #messagesContainer::after instead */

    .settings-tray {
      background: #075e54 !important;
      border-radius: 0;
      position: relative;
      z-index: 10;
    }

    .friend-drawer--grey {
      display: flex;
      align-items: center;
      padding: 10px 15px;
      border-bottom: none !important;
      height: 60px;
      min-height: 60px;
      max-height: 60px;
      position: relative;
      flex-direction: row;
      flex: 1;
      min-width: 0;
      overflow: hidden;
    }
    
    /* RTL: natural DOM order img then text; direction:rtl places avatar on the right */
    html[dir="rtl"] .friend-drawer--grey {
      flex-direction: row;
      direction: rtl;
      padding-right: 15px;
      padding-left: 15px;
    }

    .friend-drawer--grey .profile-image {
      margin-right: 15px;
      margin-left: 0;
      flex-shrink: 0;
      position: relative;
      z-index: 1;
      width: 45px;
      height: 45px;
      object-fit: cover;
      border-radius: 50%;
    }
    
    html[dir="rtl"] .friend-drawer--grey .profile-image {
      margin-right: 0;
      margin-left: 10px;
    }

    .friend-drawer--grey .text {
      flex: 1;
      margin-left: 0;
      min-width: 0;
      overflow: hidden;
      text-align: left;
      direction: ltr;
      padding-right: 15px;
      padding-left: 0;
      max-width: none;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    html[dir="rtl"] .friend-drawer--grey .text {
      text-align: right;
      direction: rtl;
      padding-right: 0;
      padding-left: 15px;
    }

    .friend-drawer--grey .text h6 {
      margin: 0 0 2px 0;
      line-height: 1.3;
      text-align: left;
      direction: ltr;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      max-width: 100%;
      font-size: 15px;
      font-weight: 500;
    }

    html[dir="rtl"] .friend-drawer--grey .text h6 {
      text-align: right;
      direction: rtl;
    }

    .friend-drawer--grey .text p {
      margin: 0;
      line-height: 1.2;
      font-size: 11px;
      text-align: left;
      direction: ltr;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      max-width: 100%;
      opacity: 0.9;
    }

    html[dir="rtl"] .friend-drawer--grey .text p {
      text-align: right;
      direction: rtl;
    }

    .friend-drawer--grey .settings-tray--right {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      display: flex;
      align-items: center;
      z-index: 11;
      flex-shrink: 0;
      width: auto;
      gap: 8px;
    }

    html[dir="rtl"] .friend-drawer--grey .settings-tray--right {
      right: auto;
      left: 15px;
    }

    /*
     * Chat main column header: #clientHeaderInfo is ONLY the avatar + name row.
     * Action buttons live in a sibling <div>, NOT inside .friend-drawer--grey — do NOT reserve 200px
     * padding here (it crushed the name into ellipsis in LTR/RTL).
     */
    .chat-header-tray {
      align-items: center !important;
      justify-content: space-between !important;
      gap: 10px !important;
      min-width: 0 !important;
    }
    .chat-header-tray > div:last-child {
      flex-shrink: 0 !important;
    }
    .chat-header-tray .friend-drawer--grey {
      flex: 1 1 auto !important;
      min-width: 0 !important;
      max-width: none !important;
      overflow: hidden !important;
      padding-left: 12px !important;
      padding-right: 12px !important;
    }
    html[dir="ltr"] .chat-header-tray .friend-drawer--grey {
      flex-direction: row !important;
      direction: ltr !important;
    }
    html[dir="rtl"] .chat-header-tray .friend-drawer--grey {
      flex-direction: row !important;
      direction: rtl !important;
    }
    html[dir="rtl"] .chat-header-tray .friend-drawer--grey .profile-image {
      order: 0 !important;
      margin-left: 10px !important;
      margin-right: 0 !important;
    }
    html[dir="rtl"] .chat-header-tray .friend-drawer--grey .text {
      order: 0 !important;
      min-width: 0 !important;
    }
    html[dir="rtl"] .chat-header-tray .friend-drawer--grey .text,
    html[dir="rtl"] .chat-header-tray .friend-drawer--grey .text h6,
    html[dir="rtl"] .chat-header-tray .friend-drawer--grey .text p {
      direction: rtl !important;
      text-align: right !important;
    }
    html[dir="rtl"] .chat-header-tray .friend-drawer--grey .text p {
      padding-right: 0 !important;
      padding-left: 0 !important;
    }

    /* Ensure X button is always at max right and visible */
    #exitChatBtn {
      display: flex !important;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      font-size: 24px;
      color: #fff !important;
      cursor: pointer;
      transition: all 0.2s;
      flex-shrink: 0;
    }

    #exitChatBtn:hover {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .friend-drawer--grey .settings-tray--right i {
      margin-top: 0;
      font-size: 24px;
      vertical-align: middle;
    }

    .chat-bubble,
    .order-message-card,
    .product-message-card {
      position: relative;
      z-index: 1;
      margin-bottom: 8px;
    }

    .chat-message-action-icon {
      position: absolute;
      top: 8px;
      left: 8px;
      width: 22px;
      height: 22px;
      border: none;
      border-radius: 6px;
      background: rgba(32, 37, 43, 0.45);
      color: #fff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 3;
      padding: 0;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
    }

    .chat-message-action-icon .material-icons {
      font-size: 16px;
      line-height: 1;
    }

    html[dir="rtl"] .chat-message-action-icon {
      left: auto;
      right: 8px;
    }

    .order-message-card .chat-message-action-icon {
      top: 10px;
    }

    .profile-image {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: contain;
      background: #fff;
      padding: 5px;
    }

    #selectedCategoryImage {
      object-fit: cover;
      background: transparent;
    }

    /* Override global header behavior only on chat page */
    .header-sticky.header-transparent {
      position: relative !important;
    }

    /* Hide logo when showing default "Select a conversation" text - hide by default when it's logo.png */
    .friend-drawer--grey #selectedCategoryImage[src*="logo.png"] {
      display: none !important;
    }

    /* Show logo when it's a category image (not the default logo) */
    .friend-drawer--grey #selectedCategoryImage[src*="category"],
    .friend-drawer--grey #selectedCategoryImage[src*=".gif"] {
      display: block ;
    }

    .chat-bubble {
      max-width: 100%;
      word-wrap: break-word;
      overflow-wrap: break-word;
    }

    /* Sidebar flex container for proper layout */
    #sidebar {
      display: flex;
      flex-direction: column;
      height: calc(100vh - var(--chat-site-header-offset));
      height: calc(100dvh - var(--chat-site-header-offset));
      overflow: hidden;
    }

    .chat-main-col {
      display: flex;
      flex-direction: column;
      height: calc(100vh - var(--chat-site-header-offset));
      height: calc(100dvh - var(--chat-site-header-offset));
      overflow: hidden;
    }

    #conversationsList {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      position: relative;
      background: linear-gradient(180deg, #eef2f0 0%, #e8ecea 50%, #e4e9e7 100%);
      direction: ltr;
      min-height: 0;
      padding: 10px 0 16px;
      /* Smooth scrolling */
      -webkit-overflow-scrolling: touch;
      scrollbar-width: thin;
      scrollbar-color: rgba(0, 0, 0, 0.2) transparent;
    }

    /* Custom scrollbar for webkit browsers */
    #conversationsList::-webkit-scrollbar {
      width: 6px;
    }

    #conversationsList::-webkit-scrollbar-track {
      background: transparent;
    }

    #conversationsList::-webkit-scrollbar-thumb {
      background-color: rgba(0, 0, 0, 0.2);
      border-radius: 3px;
    }

    #conversationsList::-webkit-scrollbar-thumb:hover {
      background-color: rgba(0, 0, 0, 0.3);
    }
    
    html[dir="rtl"] #conversationsList {
      direction: rtl;
    }
    
    /* Sidebar border RTL support */
    #sidebar.border-right {
      border-right: 1px solid #e0e0e0;
      border-left: none;
    }
    
    html[dir="rtl"] #sidebar.border-right {
      border-right: none;
      border-left: 1px solid #e0e0e0;
    }

    /*
     * Sticky decorative layer: stays pinned to the list viewport while rows scroll (negative margin collapse trick).
     * Modern mesh + soft brand mark — no heavy grayscale filter.
     */
    #conversationsList::before {
      content: '';
      display: block;
      position: sticky;
      top: 0;
      left: 0;
      width: 100%;
      height: min(100vh, 720px);
      max-height: 720px;
      margin-bottom: calc(-1 * min(100vh, 720px));
      flex-shrink: 0;
      z-index: 0;
      pointer-events: none;
      /* First image = topmost; logo sits under soft color blooms so it stays visible in the center */
      background-image:
      radial-gradient(ellipse 125% 85% at 50% 32%, rgba(7, 94, 84, 0.13) 0%, transparent 56%),
      radial-gradient(ellipse 90% 70% at 92% 18%, rgba(20, 184, 166, 0.1) 0%, transparent 50%),
      radial-gradient(ellipse 75% 60% at 6% 78%, rgba(148, 163, 184, 0.09) 0%, transparent 52%),
      url('assets/images/logo.png'),
        radial-gradient(ellipse 95% 80% at 50% 42%, rgba(238, 242, 240, 0.85) 0%, rgba(238, 242, 240, 0) 68%);
      background-size:
        100% 100%,
        100% 100%,
        100% 100%,
        clamp(160px, 38vw, 280px) auto,
        100% 100%;
      background-position:
        center,
        center,
        center,
        center 36%,
        center;
      background-repeat: no-repeat;
      opacity: 5%;
    }

    @media (max-width: 1024px) {
      #conversationsList::before {
        height: min(85vh, 560px);
        max-height: 560px;
        margin-bottom: calc(-1 * min(85vh, 560px));
        background-size:
          100% 100%,
          100% 100%,
          100% 100%,
          clamp(140px, 50vw, 220px) auto,
          100% 100%;
      }
    }

    /* Light top veil only — avoid washing out the sticky mesh (::before) */
    #conversationsList::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      width: 100%;
      min-height: 100%;
      background: linear-gradient(
        180deg,
        rgba(255, 255, 255, 0.28) 0%,
        rgba(255, 255, 255, 0) 28%,
        rgba(238, 242, 240, 0) 100%
      );
      z-index: 0;
      pointer-events: none;
      mix-blend-mode: normal;
    }

    #conversationsList>* {
      position: relative;
      z-index: 1;
    }

    /* Modern card-style rows (list only; header uses .friend-drawer--grey) */
    #conversationsList .friend-drawer.friend-drawer--onhover {
      margin: 0 12px 10px;
      padding: 14px 16px;
      border: none;
      border-radius: 16px;
      background: #ffffff73;
      box-shadow:
        0 1px 2px rgba(15, 23, 42, 0.05),
        0 4px 14px rgba(15, 23, 42, 0.06);
      min-height: 0;
      align-items: flex-start;
      transition: box-shadow 0.22s ease, transform 0.2s ease;
    }

    #conversationsList .friend-drawer.friend-drawer--onhover:hover {
      box-shadow:
        0 6px 24px rgba(7, 94, 84, 0.12),
        0 2px 8px rgba(15, 23, 42, 0.06);
      transform: translateY(-2px);
      background: #ffffff73;
    }

    /* Keep typography colors unchanged on row hover (override global/Bootstrap link/hover rules) */
    #conversationsList .friend-drawer.friend-drawer--onhover:hover .text h6 {
      color: #0f172a !important;
    }
    #conversationsList .friend-drawer.friend-drawer--onhover:hover .text p.text-muted {
      color: #64748b !important;
    }
    /* Driver points synthetic row uses plain <p> without .text-muted */
    #conversationsList .friend-drawer.friend-drawer--onhover:hover .text p {
      color: #64748b !important;
    }
    #conversationsList .friend-drawer.friend-drawer--onhover:hover .conversation-category-label {
      color: #0f766e !important;
    }
    #conversationsList .friend-drawer.friend-drawer--onhover:hover .time {
      color: #94a3b8 !important;
    }
    #conversationsList .friend-drawer.friend-drawer--onhover:hover .chat-list-points-chip {
      color: #fff !important;
    }

    #conversationsList .friend-drawer.friend-drawer--onhover.active {
      background: linear-gradient(145deg, #f0fdf9 0%, #ecfdf5 55%, #e6fffa 100%) !important;
      box-shadow:
        0 0 0 2px rgba(7, 94, 84, 0.45),
        0 6px 20px rgba(7, 94, 84, 0.14);
    }

    #conversationsList .friend-drawer--onhover .profile-image {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      object-fit: cover;
      box-shadow:
        0 0 0 3px #fff,
        0 2px 12px rgba(7, 94, 84, 0.18);
    }

    #conversationsList .friend-drawer--onhover .text h6 {
      font-size: 15px;
      font-weight: 600;
      color: #0f172a;
      letter-spacing: -0.01em;
    }

    #conversationsList .friend-drawer--onhover .text p.text-muted {
      color: #64748b !important;
      font-size: 13px;
      line-height: 1.45;
    }
    #conversationsList .friend-drawer--onhover .text p {
      color: #64748b;
      font-size: 13px;
      line-height: 1.45;
    }

    #conversationsList .friend-drawer--onhover .conversation-category-label {
      color: #0f766e;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.02em;
    }

    #conversationsList .friend-drawer--onhover .time {
      top: 16px;
      font-size: 11px;
      font-weight: 600;
      color: #94a3b8;
    }

    html[dir="ltr"] #conversationsList .friend-drawer--onhover .time {
      right: 16px;
      left: auto;
    }

    html[dir="rtl"] #conversationsList .friend-drawer--onhover .time {
      left: 16px;
      right: auto;
    }

    html[dir="rtl"] #conversationsList .friend-drawer--onhover .text {
      padding-left: 4.5rem;
    }

    html[dir="ltr"] #conversationsList .friend-drawer--onhover .text {
      padding-right: 4.5rem;
    }

    #conversationsList .conversation-badge {
      top: 44px;
      min-width: 22px;
      height: 22px;
      border-radius: 999px;
      font-weight: 700;
      box-shadow: 0 2px 10px rgba(37, 211, 102, 0.4);
    }

    html[dir="ltr"] #conversationsList .conversation-badge {
      left: 62px;
      right: auto;
    }

    html[dir="rtl"] #conversationsList .conversation-badge {
      right: 62px;
      left: auto;
    }

    #conversationsList .chat-list-points-chip {
      display: inline-flex;
      align-items: center;
      margin-top: 8px;
      padding: 5px 12px;
      background: linear-gradient(135deg, #ff9a3c 0%, #f57c00 100%);
      color: #fff;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.02em;
      box-shadow: 0 2px 10px rgba(245, 124, 0, 0.3);
    }

    #conversationsList .no-conversations {
      margin: 24px 16px;
      padding: 20px 18px;
      text-align: center;
      font-size: 14px;
      color: #64748b;
      background: rgba(255, 255, 255, 0.75);
      border-radius: 16px;
      border: 1px dashed rgba(7, 94, 84, 0.2);
    }

    /* Search container styling */
    #conversationSearchContainer {
      flex-shrink: 0;
      z-index: 10;
    }

    #conversationSearchInput {
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    #conversationSearchInput:focus {
      border-color: #4caf50;
      box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.1);
    }

    html[dir="rtl"] #conversationSearchInput {
      padding: 10px 15px 10px 40px;
    }

    html[dir="rtl"] #conversationSearchContainer .material-icons {
      right: auto;
      left: 12px;
    }

    html[dir="rtl"] #clearSearchBtn {
      right: auto;
      left: 12px;
    }

    .chat-bubble {
      background: #fff !important;
      color: #111 !important;
      border-radius: 7.5px;
      box-shadow: 0 1px 0.5px rgba(0, 0, 0, 0.13);
      margin: 5px 0;
      /* Top padding: room for .chat-message-action-icon (top 8px + ~22px) above message text */
      padding: 38px 12px 8px 12px;
      max-width: 85%;
      width: fit-content;
      min-width: 0;
      box-sizing: border-box;
      word-wrap: break-word;
      overflow-wrap: break-word;
      display: inline-block;
    }

    .chat-bubble--left {
      background: #fff !important;
      border-bottom-left-radius: 4px;
      margin-right: auto;
      margin-left: 0;
      float: left;
    }

    .chat-bubble--right {
      background: #dcf8c6 !important;
      color: #111 !important;
      border-bottom-right-radius: 4px;
      margin-left: auto;
      margin-right: 0;
      float: right;
    }

    /* Ensure proper alignment for message containers */
    .row.no-gutters>.col-md-3.offset-md-9 {
      display: flex;
      justify-content: flex-end;
      margin-left: auto;
    }

    .row.no-gutters>.col-md-3:not(.offset-md-9) {
      display: flex;
      justify-content: flex-start;
      margin-right: auto;
    }

    html[dir="rtl"] .row.no-gutters>.col-md-3.offset-md-9 {
      justify-content: flex-start;
      margin-left: auto;
      margin-right: 0;
      max-width: 35%;
    }

    html[dir="rtl"] .row.no-gutters>.col-md-3:not(.offset-md-9) {
      justify-content: flex-end;
      margin-right: auto;
      margin-left: 0;
      max-width: 35%;
    }

    /* Chat thread: keep LTR column/offset math (same as English); Arabic text uses dir on bubbles/cards */
    html[dir="rtl"] #messagesContainer {
      direction: ltr;
    }
    html[dir="rtl"] #messagesContainer .row.no-gutters > .col-md-3.offset-md-9 {
      justify-content: flex-end;
      margin-left: auto;
      margin-right: 0;
      max-width: 35%;
    }
    html[dir="rtl"] #messagesContainer .row.no-gutters > .col-md-3:not(.offset-md-9) {
      justify-content: flex-start;
      margin-right: auto;
      margin-left: 0;
      max-width: 35%;
    }
    html[dir="rtl"] #messagesContainer .chat-bubble,
    html[dir="rtl"] #messagesContainer .product-message-card,
    html[dir="rtl"] #messagesContainer .order-message-card,
    html[dir="rtl"] #messagesContainer .chat-reply-quote {
      direction: rtl;
      unicode-bidi: isolate;
    }
    html[dir="rtl"] #messagesContainer .chat-reply-quote-map,
    html[dir="rtl"] #messagesContainer .chat-reply-quote-location-wrap,
    html[dir="rtl"] #messagesContainer .location-bubble .leaflet-container,
    html[dir="rtl"] #messagesContainer .location-bubble [id^="map-"] {
      direction: ltr;
    }

    .offset-md-9 .chat-bubble {
      background: #dcf8c6 !important;
      color: #111 !important;
    }

    .chat-bubble:after {
      display: none;
    }

    .chat-box-tray {
      background: #f0f0f0 !important;
      border-top: 1px solid #e0e0e0;
      margin-top: 0;
      display: flex;
      align-items: center;
      padding: 8px 10px;
      padding-bottom: max(8px, env(safe-area-inset-bottom, 0px) + 8px);
      position: relative;
      flex: 0 0 auto;
      /* Keep input bar fixed */
      flex-shrink: 0;
      z-index: 100;
      /* Ensure chat input stays above browser bottom bar */
      margin-bottom: 0;
    }

    .chat-box-tray input,
    .chat-box-tray textarea {
      background: #fff;
      border-radius: 21px;
      padding: 9px 15px;
      flex: 1;
      margin: 0 8px;
      border: none;
      outline: none;
      font-family: inherit;
      font-size: inherit;
    }
    .chat-box-tray textarea {
      resize: none;
      min-height: 24px;
      max-height: 120px;
      line-height: 1.4;
      overflow-y: auto;
    }

    /* Reply-to-message */
    #chatReplyPreviewBar {
      flex-shrink: 0;
      padding: 6px 10px 4px;
      background: #ececec;
      border-top: 1px solid #ddd;
    }
    #chatReplyPreviewBar .chat-reply-preview-bar-inner {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      max-width: 100%;
    }
    #chatReplyPreviewBar .chat-reply-preview-bar-name {
      display: block;
      font-weight: 600;
      font-size: 12px;
      color: #128c7e;
      margin-bottom: 2px;
    }
    #chatReplyPreviewBar .chat-reply-preview-bar-body {
      display: block;
      font-size: 12px;
      color: #555;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    #chatReplyPreviewCancel {
      flex-shrink: 0;
      border: none;
      background: transparent;
      font-size: 20px;
      line-height: 1;
      cursor: pointer;
      padding: 2px 6px;
      color: #666;
    }
    .chat-reply-quote {
      border-left: 3px solid #128c7e;
      padding: 4px 8px 6px;
      margin-bottom: 8px;
      background: rgba(0, 0, 0, 0.04);
      border-radius: 4px;
      font-size: 12px;
      cursor: pointer;
      max-width: 100%;
    }
    [dir="rtl"] .chat-reply-quote {
      border-left: none;
      border-right: 3px solid #128c7e;
    }
    .chat-reply-quote__name {
      display: block;
      font-weight: 600;
      color: #128c7e;
      margin-bottom: 2px;
    }
    .chat-reply-quote__body {
      display: block;
      color: #555;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .chat-reply-quote-media {
      max-width: 100%;
      margin-top: 4px;
      border-radius: 6px;
      overflow: hidden;
      pointer-events: none;
    }
    .chat-reply-quote-media img {
      display: block;
      max-width: 100%;
      max-height: 120px;
      width: 100%;
      object-fit: cover;
    }
    .chat-reply-quote-inner.chat-reply-quote-product {
      display: flex;
      gap: 8px;
      align-items: flex-start;
      margin-top: 4px;
      pointer-events: none;
    }
    .chat-reply-quote-product-img {
      flex-shrink: 0;
      width: 56px;
      height: 56px;
      border-radius: 6px;
      overflow: hidden;
      background: #eee;
    }
    .chat-reply-quote-product-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .chat-reply-quote-product-txt {
      flex: 1;
      min-width: 0;
    }
    .chat-reply-quote-product-name {
      font-weight: 600;
      font-size: 13px;
      color: #333;
    }
    .chat-reply-quote-product-opt {
      font-size: 11px;
      color: #666;
    }
    .chat-reply-quote-product-price {
      font-size: 12px;
      color: #075e54;
      font-weight: 600;
    }
    .chat-reply-quote-location-wrap {
      margin-top: 4px;
      border-radius: 6px;
      overflow: hidden;
      pointer-events: none;
    }
    .chat-reply-quote-map {
      height: 88px;
      width: 100%;
      min-height: 88px;
      background: #e0e0e0;
      border-radius: 8px;
      overflow: hidden;
    }
    .chat-reply-quote-map .leaflet-container {
      height: 100%;
      border-radius: 8px;
    }
    .chat-reply-quote-inner.chat-reply-quote-order {
      display: flex;
      gap: 8px;
      align-items: flex-start;
      margin-top: 4px;
      pointer-events: none;
    }
    .chat-reply-quote-order-cat {
      width: 36px;
      height: 36px;
      object-fit: contain;
      border-radius: 4px;
      flex-shrink: 0;
    }
    .chat-reply-quote-order-body {
      flex: 1;
      min-width: 0;
      font-size: 12px;
      text-align: left;
    }
    [dir="rtl"] .chat-reply-quote-order-body {
      text-align: right;
    }
    .chat-reply-quote-order-line {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 4px;
    }
    .chat-reply-quote-order-pimg {
      width: 32px;
      height: 32px;
      object-fit: cover;
      border-radius: 4px;
      flex-shrink: 0;
    }
    .chat-reply-quote-order-name {
      flex: 1;
      min-width: 0;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      color: #333;
    }
    .chat-reply-quote-order-price {
      flex-shrink: 0;
      color: #666;
      font-size: 11px;
    }
    .chat-reply-quote-order-total {
      font-weight: 600;
      color: #075e54;
      margin-top: 4px;
    }
    .chat-reply-quote-voice {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-top: 4px;
      color: #666;
      font-size: 12px;
      pointer-events: none;
    }
    .chat-reply-quote-voice .material-icons {
      font-size: 18px;
    }
    .chat-reply-quote-file {
      display: flex;
      align-items: center;
      gap: 6px;
      margin-top: 4px;
      font-size: 12px;
      pointer-events: none;
      color: #555;
    }
    .chat-reply-quote-file-name {
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .chat-reply-quote-video video {
      pointer-events: none;
    }
    #chatReplyActionMenu {
      display: none;
      position: fixed;
      z-index: 100001;
      background: #233138;
      border-radius: 8px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
      overflow: hidden;
      min-width: 168px;
      padding: 4px 0;
    }
    #chatReplyActionMenu .chat-reply-action-menu-item {
      display: flex;
      flex-direction: row;
      align-items: center;
      gap: 12px;
      width: 100%;
      padding: 10px 16px;
      border: none;
      background: transparent;
      color: #e9edef;
      cursor: pointer;
      font-size: 14px;
      text-align: inherit;
      font-family: inherit;
    }
    #chatReplyActionMenu .chat-reply-action-menu-item:hover {
      background: rgba(255, 255, 255, 0.06);
    }
    #chatReplyActionMenu .chat-reply-action-menu-item .material-icons {
      font-size: 20px;
      color: #8696a0;
      flex-shrink: 0;
    }
    #chatReplyActionMenu .chat-reply-action-menu-item span {
      flex: 1;
      min-width: 0;
    }
    [dir="rtl"] #chatReplyActionMenu .chat-reply-action-menu-item {
      flex-direction: row-reverse;
    }

    .order-message-card .chat-reply-quote,
    .product-message-card .chat-reply-quote {
      width: 100%;
      box-sizing: border-box;
      margin-bottom: 10px;
    }

    /* Loading Spinner */
    .loading-spinner {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      border-top-color: #fff;
      animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    #sendBtn {
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: opacity 0.2s;
    }

    #sendBtn.loading {
      pointer-events: none;
      opacity: 0.6;
      cursor: not-allowed;
    }

    #sendBtn.loading i {
      display: none !important;
    }

    #sendBtn.loading .loading-spinner {
      display: inline-block !important;
    }

    #sendBtn .loading-spinner {
      display: none;
    }

    /* Attachment loading indicator */
    .attachment-loading {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: rgba(0, 0, 0, 0.8);
      color: #fff;
      padding: 20px 30px;
      border-radius: 10px;
      z-index: 10000;
      display: none;
      align-items: center;
      gap: 15px;
      font-size: 16px;
    }

    .attachment-loading.show {
      display: flex;
    }

    .attachment-loading .loading-spinner {
      width: 24px;
      height: 24px;
      border-width: 3px;
    }

    /* Attachment Bottom Sheet Styles */
    .attachment-bottom-sheet {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: #fff;
      border-radius: 20px 20px 0 0;
      box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
      transform: translateY(100%);
      transition: transform 0.3s ease-out;
      z-index: 1000;
      max-height: 50vh;
      padding: 10px 20px 30px 20px;
      display: none;
    }

    .attachment-bottom-sheet.show {
      transform: translateY(0);
      display: block;
    }

    .attachment-sheet-handle {
      width: 40px;
      height: 4px;
      background: #ccc;
      border-radius: 2px;
      margin: 8px auto 20px;
    }

    .attachment-options {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      padding: 10px 0;
    }

    .attachment-option {
      display: flex;
      flex-direction: column;
      align-items: center;
      cursor: pointer;
      transition: transform 0.2s;
    }

    .attachment-option:active {
      transform: scale(0.95);
    }

    .attachment-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .attachment-icon i {
      color: #fff;
      font-size: 28px;
    }

    .attachment-label {
      font-size: 14px;
      color: #333;
      text-align: center;
      direction: rtl;
    }

    .attachment-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.3);
      z-index: 999;
      display: none;
    }

    .attachment-overlay.show {
      display: block;
    }

    /* Voice Recording Styles */
    .voice-recording-indicator {
      position: fixed;
      bottom: 80px;
      left: 50%;
      transform: translateX(-50%);
      background: #dcf8c6;
      color: #000;
      padding: 15px 25px;
      border-radius: 18px;
      z-index: 1001;
      display: flex;
      align-items: center;
      gap: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      min-width: auto;
      max-width: 90%;
      justify-content: center;
      flex-wrap: nowrap;
    }

    html[dir="rtl"] .voice-recording-indicator {
      left: auto;
      right: 50%;
      transform: translateX(50%);
    }

    .recording-content {
      display: flex;
      align-items: center;
      gap: 12px;
      width: 100%;
      justify-content: center;
      flex-wrap: nowrap;
      white-space: nowrap;
      overflow: hidden;
    }

    .recording-animation {
      width: 16px;
      height: 16px;
      background: #f44336;
      border-radius: 50%;
      animation: pulse 1s infinite;
      flex-shrink: 0;
    }

    @keyframes pulse {

      0%,
      100% {
        opacity: 1;
        transform: scale(1);
      }

      50% {
        opacity: 0.5;
        transform: scale(1.2);
      }
    }

    #recordingTime {
      font-size: 16px;
      font-weight: 500;
      min-width: 50px;
      text-align: center;
      color: #000;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      white-space: nowrap;
      flex-shrink: 0;
    }

    .send-recording-btn {
      background: #4caf50;
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 15px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
      white-space: nowrap;
      flex-shrink: 0;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      margin-right: 8px;
    }

    .send-recording-btn:hover {
      background: #45a049;
    }

    .stop-recording-btn {
      background: #f44336;
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 15px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
      white-space: nowrap;
      flex-shrink: 0;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }

    .stop-recording-btn:hover {
      background: #d32f2f;
    }

    #micBtn.recording {
      color: #f44336 !important;
      animation: pulse 1s infinite;
    }

    #micBtn::before {
      content: 'اضغط مع الاستمرار للتسجيل';
      position: absolute;
      bottom: -25px;
      left: 50%;
      transform: translateX(-50%);
      font-size: 10px;
      color: #667781;
      white-space: nowrap;
      opacity: 0;
      transition: opacity 0.3s;
      pointer-events: none;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    #micBtn:hover::before {
      opacity: 1;
    }

    .cancel-hint {
      display: flex;
      align-items: center;
      gap: 5px;
      color: #fff;
      background: rgba(244, 67, 54, 0.9);
      padding: 8px 15px;
      border-radius: 20px;
      font-size: 14px;
      margin-top: 10px;
      animation: slideUp 0.3s ease;
      width: 100%;
      justify-content: center;
    }

    .cancel-hint i {
      font-size: 18px;
    }

    @keyframes slideUp {
      from {
        transform: translateY(10px);
        opacity: 0;
      }

      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .voice-recording-indicator.cancel-mode {
      background: rgba(244, 67, 54, 0.15);
    }

    .voice-recording-indicator.cancel-mode .recording-animation {
      background: #f44336;
    }

    .voice-recording-indicator.cancel-mode #recordingTime {
      color: #f44336;
    }

    /* Voice Recording Preview */
    .voice-recording-preview {
      position: fixed;
      bottom: 90px;
      left: 50%;
      transform: translateX(-50%);
      background: #dcf8c6;
      color: #000;
      padding: 16px 28px;
      border-radius: 18px;
      z-index: 1001;
      display: flex;
      align-items: center;
      gap: 18px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      min-width: 300px;
      justify-content: center;
    }

    html[dir="rtl"] .voice-recording-preview {
      left: auto;
      right: 50%;
      transform: translateX(50%);
    }

    .preview-content {
      display: flex;
      align-items: center;
      gap: 15px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .preview-content audio {
      flex: 1;
      min-width: 200px;
    }

    .preview-buttons {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .delete-recording-btn {
      background: #f44336;
      color: #fff;
      border: none;
      padding: 8px 20px;
      border-radius: 15px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 5px;
      transition: background-color 0.2s;
    }

    .delete-recording-btn:hover {
      background: #d32f2f;
    }

    .send-recording-btn {
      background: #075e54;
      color: #fff;
      border: none;
      padding: 8px 20px;
      border-radius: 15px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 5px;
      transition: background-color 0.2s;
    }

    .send-recording-btn:hover {
      background: #064e47;
    }

    .preview-content audio {
      background-color: #fff;
      border-radius: 8px;
    }

    .delete-recording-btn i,
    .send-recording-btn i {
      font-size: 18px;
    }

    #micBtn {
      position: relative;
    }

    /* WhatsApp-like Custom Voice Message Player */
    .voice-message-player {
      padding: 0;
      width: 90%;
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      /* gap: 8px;
        min-height: 36px; */
    }

    /* Hide native audio controls */
    .voice-message-player audio {
      display: none;
    }

    /* Play/Pause Button - WhatsApp style */
    .voice-player-btn {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      border: 1.5px solid rgba(0, 0, 0, 0.4);
      background: transparent;
      color: rgba(0, 0, 0, 0.7);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: all 0.2s;
      padding: 0;
      margin: 0;
    }

    .voice-player-btn:hover {
      border-color: rgba(0, 0, 0, 0.5);
      background: rgba(0, 0, 0, 0.05);
    }

    .voice-player-btn i {
      font-size: 16px;
      line-height: 1;
      margin-left: 1px;
      /* Slight offset for play icon */
    }

    .voice-player-btn.playing i {
      margin-left: 0;
      /* Center pause icon */
    }

    /* Waveform/Progress Container */
    .voice-player-waveform {
      flex: 1;
      height: 32px;
      display: flex;
      align-items: center;
      gap: 2px;
      padding: 0 8px;
      position: relative;
      cursor: pointer;
    }

    /* Waveform Bars */
    .voice-waveform-bar {
      width: 3px;
      background: rgba(0, 0, 0, 0.3);
      border-radius: 2px;
      flex: 1;
      min-height: 4px;
      max-height: 20px;
      transition: background-color 0.2s, height 0.2s;
      height: 8px;
      align-self: center;
    }

    .voice-waveform-bar.active {
      background: rgba(0, 0, 0, 0.6);
      height: 16px;
    }

    /* Randomize waveform bar heights for visual interest */
    .voice-player-waveform .voice-waveform-bar:nth-child(2) {
      height: 6px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(3) {
      height: 12px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(4) {
      height: 8px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(5) {
      height: 16px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(6) {
      height: 10px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(7) {
      height: 14px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(8) {
      height: 7px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(9) {
      height: 18px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(10) {
      height: 9px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(11) {
      height: 13px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(12) {
      height: 11px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(13) {
      height: 15px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(14) {
      height: 8px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(15) {
      height: 12px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(16) {
      height: 10px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(17) {
      height: 16px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(18) {
      height: 9px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(19) {
      height: 14px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(20) {
      height: 11px;
    }

    .voice-player-waveform .voice-waveform-bar:nth-child(21) {
      height: 13px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(2) {
      height: 12px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(3) {
      height: 20px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(4) {
      height: 14px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(5) {
      height: 22px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(6) {
      height: 16px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(7) {
      height: 20px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(8) {
      height: 13px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(9) {
      height: 24px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(10) {
      height: 15px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(11) {
      height: 19px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(12) {
      height: 17px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(13) {
      height: 21px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(14) {
      height: 14px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(15) {
      height: 18px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(16) {
      height: 16px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(17) {
      height: 22px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(18) {
      height: 15px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(19) {
      height: 20px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(20) {
      height: 17px;
    }

    .voice-player-waveform .voice-waveform-bar.active:nth-child(21) {
      height: 19px;
    }

    /* Progress Bar Overlay */
    .voice-player-progress {
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.1);
      width: 0%;
      pointer-events: none;
      border-radius: 2px;
    }

    /* Time Display - Hide from inline, will show in message time */
    .voice-player-time {
      display: none;
      /* Hide inline time, use message timestamp instead */
    }

    /* Right bubble (sent) styling */
    .chat-bubble--right .voice-message-player {
      color: rgba(0, 0, 0, 0.7);
    }

    .chat-bubble--right .voice-player-btn {
      border-color: rgba(0, 0, 0, 0.4);
      color: rgba(0, 0, 0, 0.7);
    }

    .chat-bubble--right .voice-waveform-bar {
      background: rgba(0, 0, 0, 0.3);
    }

    .chat-bubble--right .voice-waveform-bar.active {
      background: rgba(0, 0, 0, 0.6);
    }

    /* Left bubble (received) styling */
    .chat-bubble--left .voice-message-player {
      color: rgba(0, 0, 0, 0.7);
    }

    .chat-bubble--left .voice-player-btn {
      border-color: rgba(0, 0, 0, 0.4);
      color: rgba(0, 0, 0, 0.7);
    }

    .chat-bubble--left .voice-waveform-bar {
      background: rgba(0, 0, 0, 0.3);
    }

    .chat-bubble--left .voice-waveform-bar.active {
      background: rgba(0, 0, 0, 0.6);
    }

    /* Style voice message in chat bubbles */
    .chat-bubble .voice-message-player {
      margin: 0;
      width: 100%;
      max-width: 100%;
      display: flex !important;
      /* Keep flex layout */
      align-items: center;
      box-sizing: border-box;
      padding: 0;
    }

    .chat-bubble--right .voice-message-player {
      width: 100%;
      max-width: 100%;
      padding: 0;
      display: flex !important;
    }

    .chat-bubble--left .voice-message-player {
      width: 100%;
      max-width: 100%;
      padding: 0;
      display: flex !important;
    }

    .chat-bubble--right .voice-message-player audio {
      background-color: transparent;
      width: 100% !important;
      max-width: 100% !important;
      height: 40px;
      box-sizing: border-box;
      display: block;
    }

    .chat-bubble--left .voice-message-player audio {
      background-color: transparent;
      width: 100% !important;
      max-width: 100% !important;
      height: 40px;
      box-sizing: border-box;
      display: block;
    }

    /* Ensure voice player is clickable and visible */
    .voice-message-player audio:focus {
      outline: 2px solid #075e54;
      outline-offset: 2px;
    }

    /* Responsive voice message width - let it fill the chat bubble */
    @media (max-width: 768px) {

      .chat-bubble .voice-message-player,
      .chat-bubble--right .voice-message-player,
      .chat-bubble--left .voice-message-player {
        width: 100%;
        max-width: 100%;
      }

      .chat-bubble--right .voice-message-player audio,
      .chat-bubble--left .voice-message-player audio {
        width: 100% !important;
        max-width: 100% !important;
      }
    }

    @media (max-width: 480px) {

      .chat-bubble .voice-message-player,
      .chat-bubble--right .voice-message-player,
      .chat-bubble--left .voice-message-player {
        width: 100%;
        max-width: 100%;
      }

      .chat-bubble--right .voice-message-player audio,
      .chat-bubble--left .voice-message-player audio {
        width: 100% !important;
        max-width: 100% !important;
      }
    }

    /* Video Message Player Styles */
    .video-message-player {
      padding: 5px 0;
    }

    .video-message-player video {
      outline: none;
    }

    /* File Message Styles */
    .file-message {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px;
      background: rgba(255, 255, 255, 0.5);
      border-radius: 5px;
    }

    .file-icon {
      font-size: 24px;
    }

    .file-info {
      flex: 1;
    }

    .file-info a {
      word-break: break-all;
    }

    /* Location Message Styles */
    .location-message {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px;
      background: rgba(255, 255, 255, 0.5);
      border-radius: 5px;
    }

    .location-icon {
      font-size: 24px;
    }

    .location-info {
      flex: 1;
    }

    .location-info a {
      font-weight: 500;
    }

    /* Location Bubble Styles */
    .location-bubble {
      padding: 0 !important;
      overflow: hidden;
      border-radius: 8px;
    }

    .location-link {
      transition: opacity 0.2s;
      display: block;
      text-decoration: none;
      color: inherit;
    }

    .location-link:hover {
      opacity: 0.9;
    }

    .location-link:active {
      opacity: 0.8;
    }

    .location-message-content {
      display: block;
      width: 100%;
    }

    .location-map-preview {
      position: relative;
      width: 100%;
      min-height: 200px;
      height: 200px;
      background: #e0e0e0;
      border-radius: 8px 8px 0 0;
      overflow: hidden;
      margin: 0;
      padding: 0;
    }

    .location-map-preview .leaflet-container {
      width: 100%;
      height: 100%;
      border-radius: 8px 8px 0 0;
      z-index: 1;
    }

    .location-map-preview img {
      display: block;
      width: 100%;
      height: 100%;
      min-height: 200px;
      object-fit: cover;
      margin: 0;
      padding: 0;
      border: none;
    }

    .location-info-content {
      padding: 12px;
      border-radius: 0 0 8px 8px;
    }

    .chat-bubble--right .location-info-content {
      background: #dcf8c6;
    }

    .chat-bubble--left .location-info-content {
      background: #fff;
    }

    /* Location Picker Modal Styles */
    .location-picker-modal {
      display: none;
      position: fixed;
      z-index: 10000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(4px);
      animation: fadeIn 0.3s ease;
    }

    .location-picker-modal.show {
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .location-picker-content {
      background-color: #fff;
      border-radius: 12px;
      width: 90%;
      max-width: 600px;
      max-height: 90vh;
      display: flex;
      flex-direction: column;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
      animation: slideUp 0.3s ease;
    }

    .location-picker-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px;
      border-bottom: 1px solid #e0e0e0;
    }

    .location-picker-header h3 {
      margin: 0;
      font-size: 20px;
      font-weight: 600;
      color: #075e54;
    }

    .location-picker-close {
      background: none;
      border: none;
      font-size: 28px;
      color: #666;
      cursor: pointer;
      padding: 0;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: all 0.2s;
    }

    .location-picker-close:hover {
      background-color: #f0f0f0;
      color: #000;
    }

    .location-picker-body {
      padding: 20px;
      flex: 1;
      overflow-y: auto;
    }

    .location-picker-info {
      margin-top: 15px;
      padding: 12px;
      background-color: #f5f5f5;
      border-radius: 8px;
    }

    .location-address {
      font-size: 16px;
      font-weight: 500;
      color: #333;
      margin-bottom: 5px;
      word-break: break-word;
    }

    .location-coordinates {
      font-size: 12px;
      color: #666;
      font-family: monospace;
    }

    .location-picker-footer {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      padding: 20px;
      border-top: 1px solid #e0e0e0;
    }

    .location-picker-btn {
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
    }

    .location-picker-btn-cancel {
      background-color: #f0f0f0;
      color: #333;
    }

    .location-picker-btn-cancel:hover {
      background-color: #e0e0e0;
    }

    .location-picker-btn-send {
      background-color: #075e54;
      color: #fff;
    }

    .location-picker-btn-send:hover:not(:disabled) {
      background-color: #064e47;
    }

    .location-picker-btn-send:disabled {
      background-color: #ccc;
      cursor: not-allowed;
      opacity: 0.6;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    @keyframes slideUp {
      from {
        transform: translateY(50px);
        opacity: 0;
      }

      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    /* Mobile responsive */
    @media (max-width: 1024px) {
      .location-picker-content {
        width: 100%;
        max-width: 100%;
        height: 100%;
        max-height: 100%;
        border-radius: 0;
      }

      #locationMap {
        height: calc(100vh - 300px) !important;
        min-height: 300px;
      }
    }

    /* Order Message Card Styles */
    .order-message-card {
      background: #fff;
      border-radius: 8px;
      overflow: visible;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
      margin-bottom: 10px;
      max-width: 100%;
      width: 100%;
      word-wrap: break-word;
      overflow-wrap: break-word;
      direction: rtl;
      text-align: right;
      /* Extra top padding so .chat-message-action-icon sits above the "الطلب" title row */
      padding: 12px 12px 12px 12px;
      padding-top: 40px;
      box-sizing: border-box;
    }

    .order-card-right {
      margin-left: auto;
      background: #dcf8c6;
    }

    .order-card-left {
      margin-right: auto;
      background: #fff;
    }

    .order-card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }

    .order-card-title {
      font-weight: 600;
      font-size: 16px;
      color: #000;
    }

    .order-status-badge {
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: 500;
    }

    .order-status-badge.approved {
      background: #4caf50;
      color: #fff;
    }

    .order-status-badge.rejected {
      background: #f44336;
      color: #fff;
    }

    .order-product-preview {
      display: flex;
      flex-direction: column;
      margin-bottom: 10px;
      padding: 8px;
      background: rgba(255, 255, 255, 0.5);
      border-radius: 5px;
    }

    .order-card-total {
      font-weight: 600;
      font-size: 15px;
      color: #075e54;
      margin-bottom: 10px;
    }

    .order-action-buttons {
      display: flex;
      gap: 10px;
      margin-bottom: 10px;
    }

    .btn-accept-order,
    .btn-reject-order {
      flex: 1;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
    }

    .btn-accept-order {
      background: #4caf50;
      color: #fff;
    }

    .btn-accept-order:hover {
      background: #45a049;
    }

    .btn-reject-order {
      background: #f44336;
      color: #fff;
    }

    .btn-reject-order:hover {
      background: #da190b;
    }

    .order-card-time {
      font-size: 11px;
      color: #999;
      margin-top: 8px;
      text-align: right;
      direction: rtl;
    }

    /* Image Preview Modal (Lightbox) */
    .image-preview-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 3000;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .image-preview-modal.show {
      display: flex;
      opacity: 1;
    }

    .image-preview-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.9);
      cursor: pointer;
    }

    .image-preview-container {
      position: relative;
      max-width: 90vw;
      max-height: 90vh;
      z-index: 3001;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .image-preview-close {
      position: absolute;
      top: -40px;
      right: 0;
      background: rgba(255, 255, 255, 0.9);
      border: none;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 3002;
      transition: background 0.2s;
      color: #333;
      padding: 0;
    }

    .image-preview-close:hover {
      background: rgba(255, 255, 255, 1);
    }

    .image-preview-close i {
      font-size: 24px;
    }

    .image-preview-img {
      max-width: 100%;
      max-height: 90vh;
      object-fit: contain;
      border-radius: 8px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    }

    .chat-image-thumbnail {
      transition: opacity 0.2s;
    }

    .chat-image-thumbnail:hover {
      opacity: 0.9;
    }

    /* Payment Method Modal */
    .payment-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 2000;
      align-items: center;
      justify-content: center;
    }

    .payment-modal.show {
      display: flex;
    }

    .payment-modal-content {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      max-width: 400px;
      width: 90%;
      max-height: 80vh;
      overflow-y: auto;
      direction: rtl;
    }

    .payment-modal-header {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 15px;
      text-align: center;
    }

    .payment-method-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-bottom: 15px;
    }

    .payment-method-item {
      padding: 12px 16px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    
    .payment-method-item .payment-icon {
      font-size: 24px;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    
    .payment-method-item .payment-text {
      flex: 1;
      font-size: 15px;
      font-weight: 500;
    }

    .payment-method-item:hover {
      border-color: #075e54;
      background: #f5f5f5;
    }

    .payment-method-item.selected {
      border-color: #075e54;
      background: #e8f5e9;
    }

    .payment-modal-buttons {
      display: flex;
      gap: 10px;
    }

    .btn-payment-confirm,
    .btn-payment-cancel {
      flex: 1;
      padding: 10px;
      border: none;
      border-radius: 5px;
      font-weight: 600;
      cursor: pointer;
    }

    .btn-payment-confirm {
      background: #075e54;
      color: #fff;
    }

    .btn-payment-cancel {
      background: #ccc;
      color: #333;
    }

    /* Exit Chat Modal Styles */
    .exit-chat-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 3000;
      align-items: center;
      justify-content: center;
    }

    .exit-chat-modal.show {
      display: flex;
    }

    .exit-chat-modal-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(4px);
    }

    .exit-chat-modal-content {
      position: relative;
      background: #fff;
      border-radius: 20px;
      padding: 32px;
      max-width: 400px;
      width: 90%;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      animation: modalSlideIn 0.3s ease-out;
      text-align: center;
    }

    @keyframes modalSlideIn {
      from {
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .exit-chat-modal-icon {
      width: 64px;
      height: 64px;
      margin: 0 auto 20px;
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
    }

    .exit-chat-modal-icon i {
      font-size: 32px;
      color: #fff;
    }

    .exit-chat-modal-title {
      font-size: 24px;
      font-weight: 600;
      color: #333;
      margin: 0 0 12px 0;
    }

    .exit-chat-modal-message {
      font-size: 16px;
      color: #666;
      margin: 0 0 28px 0;
      line-height: 1.5;
    }

    .exit-chat-modal-buttons {
      display: flex;
      gap: 12px;
      justify-content: center;
    }

    .exit-chat-btn {
      flex: 1;
      padding: 14px 24px;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      min-width: 120px;
    }

    .exit-chat-btn-cancel {
      background: #f5f5f5;
      color: #333;
    }

    .exit-chat-btn-cancel:hover {
      background: #e0e0e0;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .exit-chat-btn-confirm {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
      color: #fff;
      box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);
    }

    .exit-chat-btn-confirm:hover {
      background: linear-gradient(135deg, #ee5a6f 0%, #ff6b6b 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    }

    html[dir="rtl"] .exit-chat-modal-content {
      direction: rtl;
    }

    /* Select Conversation Warning Modal (like exit modal but warning style) */
    .select-conversation-warning-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 3000;
      align-items: center;
      justify-content: center;
    }
    .select-conversation-warning-modal.show {
      display: flex;
    }
    .select-conversation-warning-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(4px);
    }
    .select-conversation-warning-content {
      position: relative;
      background: #fff;
      border-radius: 20px;
      padding: 32px;
      max-width: 400px;
      width: 90%;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      animation: modalSlideIn 0.3s ease-out;
      text-align: center;
    }
    .select-conversation-warning-close {
      position: absolute;
      top: 12px;
      right: 12px;
      width: 36px;
      height: 36px;
      border: none;
      background: rgba(0, 0, 0, 0.06);
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
    }
    .select-conversation-warning-close:hover {
      background: rgba(0, 0, 0, 0.12);
    }
    .select-conversation-warning-close i {
      font-size: 22px;
      color: #555;
    }
    .select-conversation-warning-icon {
      width: 64px;
      height: 64px;
      margin: 0 auto 20px;
      background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 20px rgba(255, 152, 0, 0.35);
    }
    .select-conversation-warning-icon i {
      font-size: 32px;
      color: #fff;
    }
    .select-conversation-warning-title {
      font-size: 22px;
      font-weight: 600;
      color: #333;
      margin: 0 0 12px 0;
    }
    .select-conversation-warning-message {
      font-size: 16px;
      color: #666;
      margin: 0 0 28px 0;
      line-height: 1.5;
    }
    .select-conversation-warning-buttons {
      display: flex;
      gap: 12px;
      justify-content: center;
    }
    .select-conversation-warning-btn {
      flex: 1;
      padding: 14px 32px;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
      color: #fff;
      box-shadow: 0 4px 12px rgba(255, 152, 0, 0.35);
    }
    .select-conversation-warning-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(255, 152, 0, 0.45);
    }
    html[dir="rtl"] .select-conversation-warning-content {
      direction: rtl;
    }
    html[dir="rtl"] .select-conversation-warning-close {
      right: auto;
      left: 12px;
    }

    /* Product Message Card Styles - Mobile App Look */
    .product-message-card {
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
      margin-bottom: 10px;
      max-width: 100%;
      word-wrap: break-word;
      direction: rtl;
      text-align: right;
      box-sizing: border-box;
      padding-top: 38px;
    }

    .product-card-right {
      margin-left: auto;
      background: #dcf8c6;
    }

    .product-card-left {
      margin-right: auto;
      background: #fff;
    }

    .product-card-image {
      width: 100%;
      height: 200px;
      overflow: hidden;
      background: #f5f5f5;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .product-card-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .product-card-content {
      padding: 12px;
    }

    .product-card-name {
      font-weight: 600;
      font-size: 16px;
      color: #000;
      margin-bottom: 4px;
      line-height: 1.4;
    }

    .product-card-size {
      font-size: 14px;
      color: #666;
      margin-bottom: 4px;
      line-height: 1.4;
    }

    .product-card-description {
      font-size: 13px;
      color: #888;
      margin-bottom: 8px;
      line-height: 1.4;
      max-height: 60px;
      overflow: hidden;
      /* text-overflow: ellipsis; */
      display: -webkit-box;
      -webkit-line-clamp: 3;
      line-clamp: 3;
      -webkit-box-orient: vertical;
    }

    .product-card-price {
      font-weight: 600;
      font-size: 15px;
      color: #075e54;
      margin-bottom: 4px;
    }

    .product-card-time {
      font-size: 11px;
      color: #999;
      margin-top: 8px;
      text-align: right;
      direction: rtl;
    }

    .no-conversations {
      text-align: center;
      padding: 40px 20px;
      color: #667781;
    }

    .login-prompt a {
      color: #075e54;
      text-decoration: none;
      font-weight: 500;
    }

    .message-time {
      font-size: 11px;
      color: #667781;
      text-align: right;
      margin-top: 4px;
      padding-right: 2px;
    }

    /* Mobile Sidebar Backdrop */
    .sidebar-backdrop {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 999;
    }

    .sidebar-backdrop.show {
      display: block;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
      .mobile-sidebar-toggle {
        display: flex;
      }

      /* Position toggle button inside the header */
      .settings-tray {
        position: relative !important;
        /* padding-left: 0 !important; */
        /* Make room for toggle button - button is positioned fixed, so no padding needed */
        height: 60px !important;
        min-height: 60px !important;
        max-height: 60px !important;
        display: flex !important;
        /* justify-content: space-between !important; */
        align-items: center !important;
        overflow: visible !important;
      }

      /* Ensure header height is consistent on mobile */
      .friend-drawer--grey {
        height: 60px !important;
        min-height: 60px !important;
        max-height: 60px !important;
      }

      /* Ensure close button is visible on mobile/iPad and at max right */
      .friend-drawer--grey .settings-tray--right {
        position: absolute !important;
        right: 10px !important;
        left: auto !important;
        display: flex !important;
        visibility: visible !important;
        opacity: 1 !important;
        align-items: center !important;
        gap: 4px !important;
        flex-wrap: nowrap !important;
        z-index: 10 !important;
      }

      html[dir="rtl"] .friend-drawer--grey .settings-tray--right {
        right: auto !important;
        left: 10px !important;
        display: flex !important;
        visibility: visible !important;
        opacity: 1 !important;
        z-index: 10 !important;
      }
      
      /* Ensure exit button is always visible in settings-tray--right */
      .settings-tray--right #exitChatBtn {
        display: inline-flex !important;
        visibility: visible !important;
        opacity: 1 !important;
      }
      
      html[dir="rtl"] .settings-tray--right #exitChatBtn {
        display: inline-flex !important;
        visibility: visible !important;
        opacity: 1 !important;
      }
      
      /* Ensure left side doesn't overlap with right side on mobile */
      html[dir="ltr"] .friend-drawer--grey {
        margin-left: 50px !important;
      }
      .friend-drawer--grey {
        padding-right: 40px !important; /* Increased to accommodate buttons */
        padding-left: 10px !important; /* Reduced since no profile image */
        max-width: none !important; /* Removed max-width restriction */
        overflow: hidden !important; /* Hidden to allow ellipsis to work */
        flex: 1 !important;
        min-width: 0 !important;
        width: auto !important;
        gap: 0 !important; /* Remove gap since no profile image */
      }
      
      /* Ensure text container is visible and can display content */
      .friend-drawer--grey .text {
        overflow: hidden !important;
        flex: 1 !important;
        min-width: 0 !important;
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        max-width: 100% !important;
      }
      
      /* Ensure name is visible with ellipsis for long names */
      .friend-drawer--grey .text h6 {
        overflow: hidden !important;
        white-space: nowrap !important;
        text-overflow: ellipsis !important;
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: 100% !important;
        max-width: 100% !important;
        flex: 1 !important;
        min-width: 0 !important;
      }
      
      /* Hide profile image on mobile */
      .friend-drawer--grey .profile-image {
        display: none !important;
      }
      
      html[dir="rtl"] .friend-drawer--grey {
        padding-right: 10px !important; /* Reduced since no profile image */
        padding-left: 140px !important; /* Increased to accommodate buttons */
        max-width: none !important;
        gap: 0 !important; /* Remove gap since no profile image */
      }

      /* Chat header: buttons are beside this row, not overlaid — drop huge side padding */
      .chat-header-tray .friend-drawer--grey {
        padding-left: 10px !important;
        padding-right: 10px !important;
        max-width: none !important;
      }
      html[dir="ltr"] .chat-header-tray .friend-drawer--grey {
        margin-left: 50px !important;
      }
      html[dir="rtl"] .chat-header-tray .friend-drawer--grey {
        padding-left: 10px !important;
        padding-right: 10px !important;
      }
      
      /* Ensure name is visible in RTL (profile image hidden) */
      html[dir="rtl"] .friend-drawer--grey .text,
      html[dir="rtl"] .friend-drawer--grey .text h6 {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        overflow: hidden !important;
        white-space: nowrap !important;
        text-overflow: ellipsis !important;
      }
      
      /* Hide profile image in RTL on mobile */
      html[dir="rtl"] .friend-drawer--grey .profile-image {
        display: none !important;
      }
      
      /* Ensure exit button is visible on mobile */
      #exitChatBtn {
        display: inline-flex !important;
        visibility: visible !important;
        opacity: 1 !important;
      }
      
      html[dir="rtl"] #exitChatBtn {
        display: inline-flex !important;
        visibility: visible !important;
        opacity: 1 !important;
      }
      
      /* Hide button text on mobile, show only icons */
      @media (max-width: 767px) {
        .chat-main-col {
          height: calc(100vh - var(--chat-site-header-offset)) !important;
          height: calc(100dvh - var(--chat-site-header-offset)) !important;
        }
        .chat-main-col .settings-tray .settings-tray--right {
          gap: 8px !important;
        }
        .settings-tray--right button span {
          display: none !important;
        }
        
        .settings-tray--right button {
          min-width: 38px !important;
          width: 38px !important;
          height: 38px !important;
          padding: 8px !important;
          margin: 0 !important;
        }
        
        .settings-tray--right button i {
          margin: 0 !important;
        }
        
        #exitChatBtn {
          margin-left: 4px !important;
          display: inline-flex !important;
          visibility: visible !important;
          opacity: 1 !important;
          width: 36px !important;
          height: 36px !important;
          align-items: center !important;
          justify-content: center !important;
        }
        
        html[dir="rtl"] #exitChatBtn {
          margin-right: 4px !important;
          margin-left: 0 !important;
          display: inline-flex !important;
          visibility: visible !important;
          opacity: 1 !important;
        }
        
        /* Hide profile image in active chat header on mobile */
        #selectedCategoryImage {
          display: none !important;
        }
      }

      /* Hide logo next to "Select a conversation" on mobile - same as desktop */
      .friend-drawer--grey #selectedCategoryImage[src*="logo.png"] {
        display: none !important;
      }

      /* Show category images on mobile */
      .friend-drawer--grey #selectedCategoryImage[src*="category"],
      .friend-drawer--grey #selectedCategoryImage[src*=".gif"] {
        display: block;
      }

      /* Adjust toggle button position to align with header center */
      /* Header is 60px min-height, so center is at 30px */
      .mobile-sidebar-toggle {
        top: 10px;
        left: 10px;
        z-index: 1003 !important;
        pointer-events: auto !important;
        position: fixed !important;
      }
      
      /* Hide profile image on mobile - no longer needed */
      .friend-drawer--grey .profile-image {
        display: none !important;
      }

      html[dir="rtl"] .mobile-sidebar-toggle {
        left: auto;
        right: 10px;
        top: 10px;
        z-index: 1003 !important;
        pointer-events: auto !important;
      }

      /* Ensure header content doesn't overlap with button */
      .friend-drawer--grey {
        /* margin-left: 0 !important; */
        padding-left: 10px !important; /* Add padding since no profile image */
        position: relative;
        z-index: 1;
        display: flex !important;
        visibility: visible !important;
        gap: 0 !important; /* Remove gap since no profile image */
      }
      
      html[dir="rtl"] .friend-drawer--grey {
        padding-right: 10px !important; /* Add padding for RTL since no profile image */
        padding-left: 0 !important;
      }
      
      /* Ensure name is visible on mobile with ellipsis (profile image hidden) */
      .friend-drawer--grey .text,
      .friend-drawer--grey .text h6 {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        overflow: hidden !important;
        white-space: nowrap !important;
        text-overflow: ellipsis !important;
      }
      
      /* Hide profile image on mobile */
      .friend-drawer--grey .profile-image {
        display: none !important;
      }
      
      html[dir="rtl"] .friend-drawer--grey .text,
      html[dir="rtl"] .friend-drawer--grey .text h6 {
        padding-right: 19px;
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        overflow: hidden !important;
        white-space: nowrap !important;
        text-overflow: ellipsis !important;
      }
      
      /* Hide profile image in RTL on mobile */
      html[dir="rtl"] .friend-drawer--grey .profile-image {
        display: none !important;
      }
      
      /* Sidebar column - only apply fixed positioning to the sidebar, not message containers */
      #sidebar.col-md-4 {
        position: fixed;
        left: -100%;
        top: 0;
        height: 100vh;
        z-index: 1009;
        background: #fff;
        transition: left 0.3s ease;
        width: 100% !important;
        /* max-width: 300px; */
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        overflow: hidden;
      }

      #sidebar.col-md-4.show {
        left: 0;
      }

      .sidebar-backdrop.show {
        display: block;
      }

      .col-md-8 {
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        margin-left: 0 !important;
        /* height: 100vh !important; */
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
      }

      .chat-page-wrapper > .container {
        height: calc(100vh - var(--chat-site-header-offset));
        height: calc(100dvh - var(--chat-site-header-offset));
        overflow: hidden;
      }

      .friend-drawer--grey .profile-image {
        margin-left: 60px !important;
        margin-right: 10px !important;
        display: none !important;
      }
      
      html[dir="rtl"] .friend-drawer--grey .profile-image {
        margin-left: 10px !important;
        margin-right: 60px !important;
        display: none !important;
      }

      .chat-panel {
        flex: 1 1 0 !important;
        min-height: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
      }

      #messagesContainer {
        flex: 1 1 0 !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        padding: 15px 10px !important;
        min-height: 0 !important;
        height: 0 !important;
        -webkit-overflow-scrolling: touch !important;
        display: block !important;
        visibility: visible !important;
      }

      .chat-box-tray {
        display: flex !important;
        visibility: visible !important;
        flex-shrink: 0 !important;
        position: relative !important;
        z-index: 100 !important;
        /* Add extra padding for mobile browser bottom bars */
        padding-bottom: max(20px, env(safe-area-inset-bottom, 0px) + 20px) !important;
        margin-bottom: 0 !important;
      }

      /* Safe area insets for iOS and Android */
      @supports (padding: max(0px)) {
        #messagesContainer {
          padding-bottom: max(20px, env(safe-area-inset-bottom, 0px) + 20px) !important;
        }

        .chat-box-tray {
          padding-bottom: max(20px, env(safe-area-inset-bottom, 0px) + 20px) !important;
        }
      }
      
      /* Additional padding for mobile browsers without safe-area support */
      @media (max-width: 768px) {
        .chat-box-tray {
          padding-bottom: 20px !important;
        }
        
        /* For browsers with bottom navigation bars */
        @media (max-height: 800px) {
          .chat-box-tray {
            padding-bottom: 30px !important;
          }
        }
      }

      /* CRITICAL: Force all row containers to be visible and properly sized */
      #messagesContainer .row.no-gutters {
        margin: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        display: block !important;
        overflow: visible !important;
        clear: both !important;
      }

      /* CRITICAL: Force all column containers to full width on mobile */
      #messagesContainer .row.no-gutters>.col-12,
      #messagesContainer .row.no-gutters>.col-md-4,
      #messagesContainer .row.no-gutters>[class*="col-"] {
        padding: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        margin-bottom: 10px !important;
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        float: none !important;
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        overflow: visible !important;
      }

      /* CRITICAL: Reset all Bootstrap offset classes on mobile */
      #messagesContainer .row.no-gutters .offset-md-8,
      #messagesContainer .row.no-gutters .offset-md-9,
      #messagesContainer .row.no-gutters [class*="offset-"] {
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        float: none !important;
        display: block !important;
      }

      /* CRITICAL: Force product and order cards to be visible */
      #messagesContainer .product-message-card,
      #messagesContainer .order-message-card {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        min-height: 50px !important;
        height: auto !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        margin-top: 0 !important;
        margin-bottom: 10px !important;
        padding: 12px !important;
        padding-top: 40px !important;
        box-sizing: border-box !important;
        position: relative !important;
        z-index: 2 !important;
        float: none !important;
        clear: both !important;
        overflow: visible !important;
      }

      #messagesContainer .product-message-card {
        padding-top: 38px !important;
      }

      /* CRITICAL: Ensure parent row containers have proper height and display */
      #messagesContainer .row.no-gutters {
        min-height: auto !important;
        height: auto !important;
      }

      /* CRITICAL: Ensure column containers have proper height */
      #messagesContainer .row.no-gutters>.col-12,
      #messagesContainer .row.no-gutters>.col-md-4 {
        min-height: auto !important;
        height: auto !important;
      }

      /* CRITICAL: Force product and order card variants to full width */
      #messagesContainer .product-card-left,
      #messagesContainer .product-card-right,
      #messagesContainer .order-card-left,
      #messagesContainer .order-card-right {
        width: 100% !important;
        max-width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        float: none !important;
      }

      /* Fix client messages (col-md-3 with offset) on mobile - keep these for chat bubbles */
      #messagesContainer .row.no-gutters .col-md-3 {
        padding: 0 !important;
        margin-bottom: 10px !important;
        width: auto !important;
        max-width: 85% !important;
        float: none !important;
      }

      #messagesContainer .row.no-gutters .col-md-3.offset-md-9 {
        margin-left: auto !important;
        margin-right: 0 !important;
        width: auto !important;
        max-width: 85% !important;
      }

      #messagesContainer .row.no-gutters .col-md-3:not(.offset-md-9) {
        margin-left: 0 !important;
        margin-right: auto !important;
        width: auto !important;
        max-width: 85% !important;
      }

      .order-action-buttons {
        flex-direction: column;
        gap: 8px;
        margin-top: 10px;
      }

      .btn-accept-order,
      .btn-reject-order {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        min-height: 44px;
        /* Better touch target */
      }

      .order-product-preview {
        flex-wrap: wrap;
      }

      .order-product-preview img {
        width: 40px !important;
        height: 40px !important;
      }

      .chat-bubble {
        max-width: 85%;
        font-size: 14px;
      }

      /* Ensure client messages (right side) are visible on mobile */
      .row.no-gutters .col-md-3.offset-md-9,
      .row.no-gutters .offset-md-9 {
        margin-left: auto !important;
        margin-right: 0 !important;
        width: auto !important;
        max-width: 85% !important;
        float: right !important;
        flex: 0 0 auto !important;
      }

      /* Ensure both left and right messages are visible */
      .chat-bubble--left,
      .chat-bubble--right {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: auto !important;
        max-width: 85% !important;
        margin-bottom: 5px !important;
      }

      .chat-bubble--right {
        margin-left: auto !important;
        margin-right: 0 !important;
        float: right !important;
      }

      .chat-bubble--left {
        margin-left: 0 !important;
        margin-right: auto !important;
        float: left !important;
      }


      .payment-modal-content {
        max-width: 95% !important;
        margin: 10px;
      }

      .attachment-bottom-sheet {
        max-height: 70vh;
      }
    }

    /* iPad and Tablet specific fixes (769px to 1024px) - Now using mobile layout */
    @media (min-width: 769px) and (max-width: 1024px) {

      /* Apply same mobile layout to iPad */
      .mobile-sidebar-toggle {
        display: flex;
      }

      /* Sidebar column - same as mobile */
      #sidebar.col-md-4 {
        position: fixed;
        left: -100%;
        top: 0;
        height: 100vh;
        z-index: 1000;
        background: #fff;
        transition: left 0.3s ease;
        width: 80% !important;
        max-width: 300px;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        overflow: hidden;
      }

      #sidebar.col-md-4.show {
        left: 0;
      }

      .sidebar-backdrop.show {
        display: block;
      }

      .col-md-8 {
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        margin-left: 0 !important;
        /* height: 100vh !important; */
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
      }

      .chat-page-wrapper > .container {
        height: calc(100vh - var(--chat-site-header-offset));
        height: calc(100dvh - var(--chat-site-header-offset));
        overflow: hidden;
      }

      /* Ensure header height is consistent on iPad */
      .settings-tray {
        height: 60px !important;
        min-height: 60px !important;
        max-height: 60px !important;
      }

      .friend-drawer--grey {
        height: 60px !important;
        min-height: 60px !important;
        max-height: 60px !important;
      }

      /* Ensure close button is visible on iPad and at max right */
      .friend-drawer--grey .settings-tray--right {
        position: absolute !important;
        right: 15px !important;
        left: auto !important;
        display: flex !important;
        visibility: visible !important;
        opacity: 1 !important;
        align-items: center !important;
        gap: 8px !important;
        flex-wrap: nowrap !important;
      }

      html[dir="rtl"] .friend-drawer--grey .settings-tray--right {
        right: auto !important;
        left: 15px !important;
      }
      
      /* iPad: chat header name row — no 200px reserve (buttons are flex siblings) */
      .chat-header-tray .friend-drawer--grey {
        padding-left: 12px !important;
        padding-right: 12px !important;
        max-width: none !important;
      }
      html[dir="rtl"] .chat-header-tray .friend-drawer--grey {
        padding-left: 12px !important;
        padding-right: 12px !important;
      }

      .chat-panel {
        flex: 1 1 0 !important;
        min-height: 0 !important;
        padding: 0 !important;
      }

      /* Fix offset-md-8 on iPad - reset offset to 0 */
      .row.no-gutters .col-md-4.offset-md-8 {
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        float: none !important;
        display: block !important;
      }

      /* Ensure product and order cards are visible on iPad */
      .row.no-gutters .col-md-4,
      .row.no-gutters .col-12 {
        padding: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        margin-bottom: 10px;
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        float: none !important;
        display: block !important;
      }

      /* Ensure cards inside containers are visible on iPad */
      .row.no-gutters .col-md-4 .product-message-card,
      .row.no-gutters .col-md-4 .order-message-card,
      .row.no-gutters .col-md-4.offset-md-8 .product-message-card,
      .row.no-gutters .col-md-4.offset-md-8 .order-message-card,
      .row.no-gutters .col-12 .product-message-card,
      .row.no-gutters .col-12 .order-message-card {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: 100% !important;
        max-width: 100% !important;
        position: relative !important;
        z-index: 2 !important;
      }

      #messagesContainer .product-message-card,
      #messagesContainer .order-message-card {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: 100% !important;
        max-width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        float: none !important;
        clear: both !important;
        position: relative !important;
        z-index: 2 !important;
      }

      #messagesContainer .product-card-right,
      #messagesContainer .product-card-left,
      #messagesContainer .order-card-left,
      #messagesContainer .order-card-right {
        width: 100% !important;
        max-width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
      }

      /* Ensure row containers don't clip content on iPad */
      .row.no-gutters {
        overflow: visible !important;
      }

      .row.no-gutters .col-12,
      .row.no-gutters .col-md-4,
      .row.no-gutters .col-md-4.offset-md-8 {
        overflow: visible !important;
      }
    }

    @media (max-width: 480px) {
      .chat-panel {
        padding: 8px;
      }

      .order-message-card {
        padding: 8px 8px 8px 8px;
        padding-top: 36px;
      }

      .order-card-title {
        font-size: 14px;
      }

      .order-card-total {
        font-size: 14px;
      }

      .chat-bubble {
        max-width: 90%;
        font-size: 13px;
        padding: 36px 12px 8px 12px;
      }

      /* Ensure offset-md-8 is reset on small mobile */
      .row.no-gutters .col-md-4.offset-md-8 {
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
        float: none !important;
        display: block !important;
      }

      /* Ensure all cards are visible on small mobile */
      .row.no-gutters .col-md-4.offset-md-8 .product-message-card,
      .row.no-gutters .col-md-4.offset-md-8 .order-message-card,
      .row.no-gutters .col-md-4 .product-message-card,
      .row.no-gutters .col-md-4 .order-message-card {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: 100% !important;
        max-width: 100% !important;
        position: relative !important;
        z-index: 2 !important;
      }
    }

    /* Ensure buttons are clickable */
    .btn-accept-order,
    .btn-reject-order {
      position: relative;
      z-index: 10;
      pointer-events: auto;
      -webkit-tap-highlight-color: rgba(0, 0, 0, 0.1);
    }

    .btn-accept-order:active,
    .btn-reject-order:active {
      transform: scale(0.98);
    }

    /* Desktop View - Restore Bootstrap Grid Behavior */
    @media (min-width: 769px) {

      /* Product and order cards should respect Bootstrap grid on desktop */
      #messagesContainer .row.no-gutters>.col-md-4 {
        width: auto;
        max-width: 33.333333%;
        flex: 0 0 33.333333%;
      }

      #messagesContainer .row.no-gutters>.col-md-4.offset-md-8 {
        margin-left: 66.666667%;
        width: auto;
        max-width: 33.333333%;
        flex: 0 0 33.333333%;
      }

      /* Product and order cards should fit within their columns on desktop */
      #messagesContainer .product-message-card,
      #messagesContainer .order-message-card {
        width: 100%;
        max-width: 100%;
        margin-left: 0;
        margin-right: 0;
      }

      /* Ensure cards are visible on desktop */
      #messagesContainer .product-message-card,
      #messagesContainer .order-message-card {
        display: block;
        visibility: visible;
        opacity: 1;
      }
    }
  </style>
</head>

<body>
  <!-- Blocked client: full-page message, no chat access -->
  <div id="chatBlockedOverlay" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: #e5ddd5; z-index: 99999; align-items: center; justify-content: center; flex-direction: column; padding: 24px; text-align: center;">
    <div style="background: #fff; padding: 40px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); max-width: 400px;">
      <i class="material-icons" style="font-size: 64px; color: #d32f2f; margin-bottom: 16px;">block</i>
      <h2 style="margin: 0 0 12px 0; font-size: 22px; color: #333;"><?php echo t('chat_access_blocked') ?: 'You are blocked from using chat.'; ?></h2>
      <p style="margin: 0 0 24px 0; color: #666; font-size: 15px;"><?php echo t('only_admin_can_unblock') ?: 'Only admin can unblock.'; ?></p>
      <a href="index.php" style="display: inline-block; padding: 12px 24px; background: #008080; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 500;"><?php echo t('return_home') ?: 'Return to home'; ?></a>
    </div>
  </div>
  <script>
    (function() {
      try {
        var ud = localStorage.getItem('user_data');
        if (ud) {
          var d = JSON.parse(ud);
          if (d && d.user_type_id == 3) {
            window.chatUserIsClient = true;
            window.chatUserId = d.id;
            if (d.is_blocked == 1) {
              window.chatUserIsBlocked = true;
            }
          }
        }
      } catch (e) {}
    })();
  </script>
  <!-- Mobile Sidebar Toggle Button -->
  <div class="chat-page-wrapper">
  <button class="mobile-sidebar-toggle" id="mobileSidebarToggle" type="button" aria-label="Toggle Sidebar">
    <i class="material-icons">menu</i>
  </button>

  <!-- Mobile Sidebar Backdrop -->
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
  
  <script>
    (function () {
      function updateChatSiteHeaderOffset() {
        var header = document.querySelector('.main-header-area');
        if (header && header.offsetHeight > 0) {
          document.documentElement.style.setProperty('--chat-site-header-offset', header.offsetHeight + 'px');
        }
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', updateChatSiteHeaderOffset);
      } else {
        updateChatSiteHeaderOffset();
      }
      window.addEventListener('resize', updateChatSiteHeaderOffset);
      window.addEventListener('orientationchange', function () {
        setTimeout(updateChatSiteHeaderOffset, 150);
      });
    })();
  </script>
  <script>
    // Vanilla JS fallback for mobile sidebar toggle
    document.addEventListener('DOMContentLoaded', function() {
      // Blocked client: show overlay and hide entire chat UI (no access at all)
      if (window.chatUserIsBlocked) {
        var overlay = document.getElementById('chatBlockedOverlay');
        var toggle = document.getElementById('mobileSidebarToggle');
        var back = document.getElementById('sidebarBackdrop');
        var container = document.querySelector('.container');
        if (overlay) {
          overlay.style.display = 'flex';
        }
        if (toggle) toggle.style.display = 'none';
        if (back) back.style.display = 'none';
        if (container) container.style.display = 'none';
        return;
      }
      
      var toggleBtn = document.getElementById('mobileSidebarToggle');
      var sidebar = document.getElementById('sidebar');
      var backdrop = document.getElementById('sidebarBackdrop');
      
      // Flag to track if a conversation is currently selected (prevents auto-reopening)
      window.conversationSelected = false;
      
      if (toggleBtn && sidebar && backdrop) {
        // Check if there's a conversation_id in URL - if so, don't auto-open sidebar
        function hasConversationInUrl() {
          const urlParams = new URLSearchParams(window.location.search);
          return urlParams.get('conversation_id') !== null || urlParams.get('driver_points_log') === '1';
        }
        
        // Check if conversation is selected (either in URL or programmatically)
        function isConversationSelected() {
          return hasConversationInUrl() || window.conversationSelected;
        }
        
        // Open sidebar by default on mobile/tablet (like WhatsApp)
        // BUT: Only if no conversation is selected
        function checkAndOpenSidebar() {
          if (window.innerWidth <= 1024 && !isConversationSelected()) {
            sidebar.classList.add('show');
            backdrop.classList.add('show');
          }
        }
        
        // Check on load - only open if no conversation selected
        if (!isConversationSelected()) {
          checkAndOpenSidebar();
        }
        
        // Also check on resize (in case user resizes window)
        // But don't auto-open if conversation is selected
        window.addEventListener('resize', function() {
          if (window.innerWidth <= 1024 && !sidebar.classList.contains('show') && !isConversationSelected()) {
            checkAndOpenSidebar();
          } else if (window.innerWidth > 1024 && sidebar.classList.contains('show')) {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
          }
        });
        
        toggleBtn.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          sidebar.classList.toggle('show');
          backdrop.classList.toggle('show');
        });
        
        backdrop.addEventListener('click', function() {
          sidebar.classList.remove('show');
          backdrop.classList.remove('show');
        });
      }
    });
  </script>

  <div class="container">
    <div class="row no-gutters">
      <div class="col-md-4 border-right" id="sidebar" style="border-right: 1px solid #e0e0e0;">
        <div class="settings-tray">
          <a href="index.php" style="text-decoration: none; display: inline-block;">
            <img class="profile-image" src="assets/images/logo.png" alt="Profile img" style="cursor: pointer;">
          </a>
          <span class="settings-tray--right">
          </span>
          <i class="material-icons" id="switchCategoryBtn" title="Switch Category" style="cursor: pointer; font-size: 24px; color: #ff0000; display: none; transition: transform 0.2s;" data-translate-title="switch_category">swap_horiz</i>

        </div>
        <div id="conversationSearchContainer" style="padding: 10px; border-bottom: 1px solid #e0e0e0; background: #fff;">
          <div style="position: relative;">
            <input type="text" id="conversationSearchInput" data-translate-placeholder="search_conversations" placeholder="<?php echo t('search_conversations'); ?>" style="width: 100%; padding: 10px 40px 10px 15px; border: 1px solid #e0e0e0; border-radius: 20px; font-size: 14px; outline: none; transition: border-color 0.3s;" autocomplete="off" autocorrect="off" />
            <i class="material-icons" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px; pointer-events: none;">search</i>
            <i class="material-icons" id="clearSearchBtn" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px; cursor: pointer; display: none;" title="Clear search">close</i>
          </div>
          <div id="chatListFilterContainer" style="margin-top: 8px; display: flex; gap: 6px; flex-wrap: wrap;">
            <button type="button" class="chat-filter-btn active" data-filter="current" style="padding: 6px 12px; border-radius: 16px; border: 1px solid #008080; background: #008080; color: #fff; font-size: 12px; cursor: pointer;">
              <?php echo t('current') ?: 'Current'; ?>
              <span id="chatFilterCurrentBadge" class="chat-filter-badge"></span>
            </button>
            <button type="button" class="chat-filter-btn" data-filter="fav" style="padding: 6px 12px; border-radius: 16px; border: 1px solid #ddd; background: #fff; font-size: 12px; cursor: pointer;">
              <?php echo t('fav') ?: 'Fav'; ?>
              <span id="chatFilterFavBadge" class="chat-filter-badge"></span>
            </button>
            <button type="button" class="chat-filter-btn" data-filter="blocked" style="padding: 6px 12px; border-radius: 16px; border: 1px solid #ddd; background: #fff; font-size: 12px; cursor: pointer;">
              <?php echo t('blocked') ?: 'Blocked'; ?>
            </button>
          </div>
        </div>
        <div id="conversationsList">
          <!-- Conversations will be loaded here -->
        </div>
        <div id="loginPrompt" class="login-prompt" style="display: none;">
          <p>Please <a href="login.php">login</a> to view your conversations.</p>
        </div>
      </div>
      <div class="col-md-8 chat-main-col">
        <div class="settings-tray chat-header-tray" style="flex-shrink: 0; display: flex; justify-content: space-between; min-width: 0;">
          <div class="friend-drawer no-gutters friend-drawer--grey" style="display: flex; align-items: center; gap: 10px; cursor: pointer; flex: 1; min-width: 0;" id="clientHeaderInfo">
            <img class="profile-image" id="selectedCategoryImage" src="assets/images/logo.png" alt="">
            <div class="text">
              <h6 id="selectedCategoryName" data-translate="select_a_conversation"><?php echo t('select_a_conversation'); ?></h6>
              <p class="text-muted" id="selectedCategorySubtitle"></p>
            </div>
          </div>
          <div>
            <span class="settings-tray--right">
              <button type="button" id="convertUserTypeBtn" data-translate="convert_user_type" title="<?php echo t('convert_user_type') ?: 'Convert User Type'; ?>">
                <i class="material-icons">swap_horiz</i>
                <span><?php echo t('convert_user_type') ?: 'Convert User Type'; ?></span>
              </button>
              <button type="button" id="blockClientBtn" data-translate="block_client" title="<?php echo t('block_client') ?: 'Block client'; ?>" style="display: none;">
                <i class="material-icons">block</i>
                <span><?php echo t('block_client') ?: 'Block client'; ?></span>
              </button>
              <button type="button" id="createOrderBtn" data-translate="create_order" title="<?php echo t('create_order'); ?>">
                <i class="material-icons">add_circle</i>
                <span><?php echo t('create_order'); ?></span>
              </button>
              <button type="button" id="createManualOrderBtn" data-translate="manual_order" title="<?php echo t('manual_order'); ?>">
                <i class="material-icons">edit</i>
                <span><?php echo t('manual_order'); ?></span>
              </button>
              <button type="button" id="createClientOrderBtn" data-translate="add_order" title="<?php echo t('add_order') ?: 'Add Order'; ?>" style="display: none;">
                <i class="material-icons">shopping_cart</i>
                <span><?php echo t('add_order') ?: 'Add Order'; ?></span>
              </button>
              <i class="material-icons" id="exitChatBtn" title="Exit Chat" style="cursor: pointer;">close</i>
            </span>
          </div>
        </div>
        <div class="chat-panel" id="chatPanel" style="flex: 1; overflow: hidden; min-height: 0; display: flex; flex-direction: column;">
          <div class="no-conversations" id="noConversationSelected">
            <p data-translate="select_conversation"><?php echo t('select_conversation'); ?></p>
          </div>
          <div id="messagesContainer" style="display: none; flex: 1; overflow-y: auto; overflow-x: hidden; min-height: 0;">
            <!-- Messages will be loaded here -->
          </div>
        </div>
        <div id="chatReplyPreviewBar" style="display: none; flex-shrink: 0;" dir="auto">
          <div class="chat-reply-preview-bar-inner">
            <div class="chat-reply-preview-bar-text" style="flex:1;min-width:0;">
              <span class="chat-reply-preview-bar-name" id="chatReplyPreviewName"></span>
              <span class="chat-reply-preview-bar-body" id="chatReplyPreviewText"></span>
            </div>
            <button type="button" id="chatReplyPreviewCancel" title="<?php echo htmlspecialchars(t('cancel') ?: 'Cancel', ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(t('cancel') ?: 'Cancel', ENT_QUOTES, 'UTF-8'); ?>">&times;</button>
          </div>
        </div>
        <div id="chatReplyActionMenu" style="display: none;" role="menu" aria-hidden="true">
          <button type="button" id="chatReplyActionMenuReply" class="chat-reply-action-menu-item">
            <i class="material-icons" aria-hidden="true">reply</i>
            <span id="chatReplyActionMenuReplyLabel" data-translate="reply"><?php echo htmlspecialchars(t('reply') ?: 'Reply', ENT_QUOTES, 'UTF-8'); ?></span>
          </button>
        </div>
        <div class="chat-box-tray" id="chatBoxTray" style="display: none; flex-shrink: 0;">
          <i class="material-icons" id="attachBtn" style="cursor: pointer;">add</i>
          <textarea id="messageInput" rows="1" placeholder="<?php echo t('type_message'); ?>" data-translate-placeholder="type_message" disabled autocomplete="off" autocorrect="off" style="vertical-align: middle;"></textarea>
          <i class="material-icons" id="micBtn" style="cursor: pointer;" data-translate-title="hold_to_record" title="<?php echo t('hold_to_record'); ?>">mic</i>
          <span id="sendBtn" style="cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">
            <i class="material-icons">send</i>
            <span class="loading-spinner" style="display: none;"></span>
          </span>
        </div>
        <!-- Attachment Loading Indicator -->
        <div id="attachmentLoading" class="attachment-loading">
          <span class="loading-spinner"></span>
          <span id="attachmentLoadingText">Sending...</span>
        </div>
        <!-- Voice Recording Indicator -->
        <div id="voiceRecordingIndicator" class="voice-recording-indicator" style="display: none;">
          <div class="recording-content">
            <div class="recording-animation"></div>
            <span id="recordingTime">00:00</span>
            <button id="sendRecordingBtn" class="send-recording-btn" type="button" style="display: none;">
              <i class="material-icons">send</i>
              <span data-translate="send"><?php echo t('send'); ?></span>
            </button>
            <button id="stopRecordingBtn" class="stop-recording-btn" type="button" style="display: none;">
              <i class="material-icons">stop</i>
              <span data-translate="stop"><?php echo t('stop'); ?></span>
            </button>
            <div id="cancelRecordingHint" class="cancel-hint" style="display: none;">
              <i class="material-icons">close</i>
              <span data-translate="cancel"><?php echo t('cancel'); ?></span>
            </div>
          </div>
        </div>
        <!-- Voice Recording Preview -->
        <div id="voiceRecordingPreview" class="voice-recording-preview" style="display: none;">
          <div class="preview-content">
            <audio id="previewAudio" controls style="max-width: 200px; height: 40px;"></audio>
            <div class="preview-buttons">
              <button id="deleteRecordingBtn" class="delete-recording-btn" type="button">
                <i class="material-icons">delete</i>
                <span data-translate="delete"><?php echo t('delete'); ?></span>
              </button>
              <button id="sendRecordingPreviewBtn" class="send-recording-btn" type="button">
                <i class="material-icons">send</i>
                <span data-translate="send"><?php echo t('send'); ?></span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
  </div>

  <!-- Attachment Overlay -->
  <div class="attachment-overlay" id="attachmentOverlay"></div>

  <!-- Attachment Bottom Sheet -->
  <div id="attachmentSheet" class="attachment-bottom-sheet">
    <div class="attachment-sheet-handle"></div>
    <div class="attachment-options">
      <div class="attachment-option" data-type="file">
        <div class="attachment-icon" style="background: #ff9800;">
          <i class="material-icons">insert_drive_file</i>
        </div>
        <span class="attachment-label">ملف</span>
      </div>
      <div class="attachment-option" data-type="video">
        <div class="attachment-icon" style="background: #f44336;">
          <i class="material-icons">videocam</i>
        </div>
        <span class="attachment-label">فيديو</span>
      </div>
      <div class="attachment-option" data-type="image">
        <div class="attachment-icon" style="background: #2196f3;">
          <i class="material-icons">image</i>
        </div>
        <span class="attachment-label">صورة</span>
      </div>
      <div class="attachment-option" data-type="camera">
        <div class="attachment-icon" style="background: #009688;">
          <i class="material-icons">camera_alt</i>
        </div>
        <span class="attachment-label">كاميرا</span>
      </div>
      <div class="attachment-option" data-type="location">
        <div class="attachment-icon" style="background: #9c27b0;">
          <i class="material-icons">location_on</i>
        </div>
        <span class="attachment-label">موقع</span>
      </div>
    </div>
  </div>

  <!-- Hidden file input -->
  <input type="file" id="fileInput" style="display: none;" accept=".pdf,application/pdf">
  <input type="file" id="imageInput" style="display: none;" accept="image/*">
  <input type="file" id="videoInput" style="display: none;" accept="video/*">
  <input type="file" id="cameraInput" style="display: none;" accept="image/*" capture="environment">

  <!-- Image Preview Modal (Lightbox) -->
  <div id="imagePreviewModal" class="image-preview-modal">
    <div class="image-preview-overlay"></div>
    <div class="image-preview-container">
      <button class="image-preview-close" id="closeImagePreview" aria-label="Close image preview">
        <i class="material-icons">close</i>
      </button>
      <img id="previewImage" src="" alt="Image preview" class="image-preview-img">
    </div>
  </div>

  <!-- Location Picker Modal -->
  <div id="locationPickerModal" class="location-picker-modal">
    <div class="location-picker-content">
      <div class="location-picker-header">
        <h3>Select Location</h3>
        <button class="location-picker-close" id="closeLocationPicker">&times;</button>
      </div>
      <div class="location-picker-body">
        <div id="locationMap" style="width: 100%; height: 400px; border-radius: 8px; overflow: hidden;"></div>
        <div class="location-picker-info">
          <div class="location-address" id="locationAddress">Move the map to select a location</div>
          <div class="location-coordinates" id="locationCoordinates">Lat: 0.000000, Lng: 0.000000</div>
        </div>
      </div>
      <div class="location-picker-footer">
        <button class="location-picker-btn location-picker-btn-cancel" id="cancelLocationPicker">Cancel</button>
        <button class="location-picker-btn location-picker-btn-send" id="sendLocationPicker" disabled style="cursor: not-allowed;">Send Location</button>
      </div>
    </div>
  </div>

  <!-- Exit Chat Confirmation Modal -->
  <div id="exitChatModal" class="exit-chat-modal">
    <div class="exit-chat-modal-overlay"></div>
    <div class="exit-chat-modal-content">
      <div class="exit-chat-modal-icon">
        <i class="material-icons">exit_to_app</i>
      </div>
      <h3 class="exit-chat-modal-title" id="exitChatModalTitle">Exit Chat?</h3>
      <p class="exit-chat-modal-message" id="exitChatModalMessage">Are you sure you want to exit the chat?</p>
      <div class="exit-chat-modal-buttons">
        <button class="exit-chat-btn exit-chat-btn-cancel" id="cancelExitChat">
          <span data-translate="cancel"><?php echo t('cancel'); ?></span>
        </button>
        <button class="exit-chat-btn exit-chat-btn-confirm" id="confirmExitChat">
          <span data-translate="exit">Exit</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Select Conversation Warning Modal (like exit modal but warning style) -->
  <div id="selectConversationWarningModal" class="select-conversation-warning-modal">
    <div class="select-conversation-warning-overlay"></div>
    <div class="select-conversation-warning-content">
      <button class="select-conversation-warning-close" id="closeSelectConversationWarning" aria-label="Close">
        <i class="material-icons">close</i>
      </button>
      <div class="select-conversation-warning-icon">
        <i class="material-icons">warning</i>
      </div>
      <h3 class="select-conversation-warning-title" id="selectConversationWarningTitle"></h3>
      <p class="select-conversation-warning-message" id="selectConversationWarningMessage"></p>
      <div class="select-conversation-warning-buttons">
        <button class="select-conversation-warning-btn" id="okSelectConversationWarning">
          <span data-translate="ok"><?php echo t('ok'); ?></span>
        </button>
      </div>
    </div>
  </div>

  <!-- Rejection Reason Modal -->
  <div id="rejectionModal" class="payment-modal">
    <div class="payment-modal-content" style="max-width: 550px; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
      <div class="payment-modal-header" style="background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%); color: #fff; padding: 24px; text-align: center; font-size: 20px; font-weight: 600; border-bottom: none;">
        <div data-translate="rejection_reason_title"><?php echo t('rejection_reason_title'); ?></div>
      </div>
      <div class="rejection-modal-body" style="padding: 28px; background: #fafafa;">
        <div style="margin-bottom: 20px;">
          <p style="margin: 0 0 16px 0; color: #555; font-size: 15px; line-height: 1.5;" data-translate="rejection_reason_required">
            <?php echo t('rejection_reason_required'); ?>
          </p>
          <div style="position: relative;">
            <textarea
              id="rejectionReasonInput"
              data-translate-placeholder="rejection_reason_placeholder"
              placeholder="<?php echo t('rejection_reason_placeholder'); ?>"
              maxlength="255"
              rows="5"
              style="width: 100%; padding: 16px; border: 2px solid #e0e0e0; border-radius: 12px; font-size: 15px; font-family: inherit; resize: vertical; min-height: 120px; transition: all 0.3s ease; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);" autocomplete="off" autocorrect="off"></textarea>
            <div style="position: absolute; bottom: 12px; right: 16px; pointer-events: none;">
              <span id="rejectionCharCount" style="font-size: 12px; color: #999; background: rgba(255,255,255,0.9); padding: 4px 8px; border-radius: 12px;">0 / 255</span>
            </div>
          </div>
        </div>
        <div id="rejectionError" style="color: #f44336; font-size: 13px; margin-top: 12px; padding: 12px; background: #ffebee; border-radius: 8px; border-left: 4px solid #f44336; display: none;"></div>
      </div>
      <div class="payment-modal-footer" style="display: flex; gap: 12px; padding: 20px 28px; background: #fff; border-top: 1px solid #e8e8e8;">
        <button id="cancelRejectionBtn" class="payment-modal-btn" style="flex: 1; background: #f5f5f5; color: #333; border: 2px solid #e0e0e0; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 500; transition: all 0.2s ease; cursor: pointer;" data-translate="cancel"><?php echo t('cancel'); ?></button>
        <button id="confirmRejectionBtn" class="payment-modal-btn" style="flex: 1; background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%); color: #fff; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; transition: all 0.2s ease; cursor: pointer; box-shadow: 0 4px 12px rgba(244, 67, 54, 0.3);" data-translate="reject_order"><?php echo t('reject_order'); ?></button>
      </div>
    </div>
  </div>
  
  <style>
    #rejectionReasonInput:focus {
      outline: none;
      border-color: #f44336 !important;
      box-shadow: 0 0 0 3px rgba(244, 67, 54, 0.1) !important;
    }
    #cancelRejectionBtn:hover {
      background: #eeeeee !important;
      transform: translateY(-1px);
    }
    #confirmRejectionBtn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(244, 67, 54, 0.4) !important;
    }
    #confirmRejectionBtn:active {
      transform: translateY(0);
    }
    #confirmRejectionBtn:disabled {
      opacity: 0.6;
      cursor: not-allowed !important;
      transform: none !important;
    }

    /* Modern Toast Notification Styles */
    .toast-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 99999 !important;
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
      z-index: 99999 !important;
      position: relative;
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

    .toast.hiding {
      animation: toastSlideOut 0.3s ease-out forwards;
    }

    html[dir="rtl"] .toast.hiding {
      animation: toastSlideOutRTL 0.3s ease-out forwards;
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
      margin-bottom: 4px;
      color: #333;
    }

    .toast-message {
      font-size: 13px;
      color: #666;
      line-height: 1.4;
    }

    .toast-close {
      background: none;
      border: none;
      font-size: 24px;
      color: #999;
      cursor: pointer;
      padding: 0;
      width: 24px;
      height: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: color 0.2s;
    }

    .toast-close:hover {
      color: #333;
    }
  </style>

  <!-- Category Selection Modal for Admin -->
  <div id="categorySelectionModal" class="payment-modal" style="display: none; z-index: 10000;">
    <div class="payment-modal-content" style="max-width: 500px; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); position: relative; z-index: 10001;">
      <div class="payment-modal-header" style="background: linear-gradient(135deg, #7b1fa2 0%, #6a1b9a 100%); color: #fff; padding: 24px; text-align: center; font-size: 20px; font-weight: 600; border-bottom: none;">
        <div data-translate="select_category"><?php echo t('select_category'); ?></div>
      </div>
      <div class="category-selection-body" style="padding: 24px; background: #fafafa; max-height: 60vh; overflow-y: auto;">
        <p style="margin: 0 0 20px 0; color: #555; font-size: 15px; line-height: 1.5; text-align: center;" data-translate="select_category_message">
          <?php echo t('select_category_message'); ?>
        </p>
        <div id="categorySelectionList" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
          <!-- Categories will be loaded here -->
        </div>
      </div>
    </div>
  </div>

  <style>
    .category-selection-item {
      background: #fff;
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      padding: 20px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
    }
    .category-selection-item:hover {
      border-color: #7b1fa2;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(123, 31, 162, 0.2);
    }
    .category-selection-item.selected {
      border-color: #7b1fa2;
      background: linear-gradient(135deg, #e1bee7 0%, #ce93d8 100%);
      box-shadow: 0 4px 12px rgba(123, 31, 162, 0.3);
    }
    .category-selection-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #7b1fa2 0%, #6a1b9a 100%);
      box-shadow: 0 2px 8px rgba(123, 31, 162, 0.3);
    }
    .category-selection-icon img {
      width: 40px;
      height: 40px;
      object-fit: cover;
      border-radius: 50%;
    }
    .category-selection-name {
      font-size: 14px;
      font-weight: 600;
      color: #333;
    }
    .category-selection-item.selected .category-selection-name {
      color: #7b1fa2;
    }
    html[dir="rtl"] .category-selection-item {
      direction: rtl;
    }
    html[dir="rtl"] .category-selection-name {
      text-align: center;
    }
    .category-selection-item-all .category-selection-icon {
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .message-sender-name {
      word-break: break-word;
    }
    html[dir="rtl"] .message-sender-name {
      text-align: right;
    }
  </style>

  <!-- Client Details Modal -->
  <div id="clientDetailsModal" class="payment-modal" style="display: none;">
    <div class="payment-modal-content" style="max-width: 420px; border-radius: 18px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);">
      <div class="payment-modal-header" style="background: linear-gradient(135deg, #00897b 0%, #00695c 100%); color: #fff; padding: 22px; text-align: center; font-size: 20px; font-weight: 600; position: relative;">
        <span id="closeClientDetailsModal" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 26px;">&times;</span>
        <div data-translate="customer_details"><?php echo t('customer_details') ?: 'Customer Details'; ?></div>
      </div>
      <div style="padding: 24px 24px 20px; background: #ffffff;">
        <div style="display: flex; flex-direction: column; align-items: center; text-align: center; gap: 16px;">
          <div style="width: 110px; height: 110px; border-radius: 50%; overflow: hidden; box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2); background: #f5f5f5;">
            <img id="clientDetailsImage" src="assets/images/logo.png" alt="Customer" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
          <div>
            <h4 id="clientDetailsName" style="margin: 0 0 4px; font-size: 18px; font-weight: 600; color: #333;"></h4>
          </div>
          <div style="width: 100%; margin-top: 4px;">
            <label style="display: block; margin-bottom: 6px; font-size: 13px; color: #777; font-weight: 500;" data-translate="phone_number"><?php echo t('phone_number') ?: 'Phone Number'; ?></label>
            <div style="display: flex; align-items: center; gap: 8px;">
              <div style="flex: 1; padding: 10px 12px; border-radius: 8px; border: 1px solid #e0e0e0; background: #fafafa; display: flex; align-items: center; gap: 8px;">
                <i class="material-icons" style="font-size: 18px; color: #757575;">phone</i>
                <span id="clientDetailsPhone" style="font-size: 14px; color: #333; direction: ltr;"></span>
              </div>
              <button type="button" id="copyClientPhoneBtn" class="payment-modal-btn" style="flex-shrink: 0; padding: 9px 12px; border-radius: 8px; border: none; background: #00897b; color: #fff; display: inline-flex; align-items: center; justify-content: center; gap: 4px; font-size: 13px; cursor: pointer;">
                <i class="material-icons" style="font-size: 18px;">content_copy</i>
                <span data-translate="copy"><?php echo t('copy') ?: 'Copy'; ?></span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Create Order Modal -->
  <div id="createOrderModal" class="payment-modal create-order-modal-wrap co-modal-root co-shared-order-modal" style="display: none;">
    <div class="payment-modal-content create-order-modal-box co-modal-shell">
      <div class="payment-modal-header create-order-modal-header co-modal-header">
        <button type="button" class="co-modal-close" id="closeCreateOrderModal" aria-label="Close">&times;</button>
        <div class="co-modal-title" data-translate="create_order">Create Order</div>
      </div>
      <div class="create-order-modal-body co-modal-body">
        <!-- Customer Information Section -->
        <div class="co-panel">
          <h3 class="co-section-title" data-translate="customer_information">Customer Information</h3>
          <div class="co-fields-stack">
            <div class="co-field">
              <label class="co-field__label order-form-label" data-translate="customer">Customer</label>
              <div class="co-field__wrap co-field__wrap--leading-icon">
                <i class="material-icons co-field__icon" aria-hidden="true">person</i>
                <input type="text" id="orderCustomerName" class="co-field__control" autocomplete="off" autocorrect="off">
              </div>
            </div>
            <div class="co-field">
              <label class="co-field__label order-form-label" data-translate="phone_number">Phone Number</label>
              <div class="co-field__wrap co-field__wrap--leading-icon">
                <i class="material-icons co-field__icon" aria-hidden="true">phone</i>
                <input type="text" id="orderPhoneNumber" class="co-field__control" autocomplete="off" autocorrect="off">
              </div>
            </div>
            <div id="createOrderAddressSection">
              <label id="orderAddressFieldLabel" class="co-field__label order-form-label" data-translate="address">Address</label>
              <div class="co-field__wrap co-field__wrap--leading-icon">
                <i class="material-icons co-field__icon" aria-hidden="true">location_on</i>
                <input type="text" id="orderTitle" class="co-field__control" data-translate-placeholder="address" placeholder="Address" autocomplete="off" autocorrect="off">
              </div>
              <input type="hidden" id="orderLatitude" value="">
              <input type="hidden" id="orderLongitude" value="">
              <div class="co-map-actions">
                <button type="button" id="orderUseLocationBtn" class="order-location-btn co-location-btn"><i class="fa fa-map-marker"></i> <span data-translate="use_my_location"><?php echo t('use_my_location') ?: 'Use my location'; ?></span></button>
                <span class="co-map-hint" data-translate="or_pick_on_map"><?php echo t('or_pick_on_map') ?: 'or pick on map (optional)'; ?></span>
              </div>
              <div class="order-map-section co-map-block">
                <label class="co-field__label co-field__label--small order-form-label" data-translate="set_location_on_map"><?php echo t('set_location_on_map') ?: 'Set location on map (optional)'; ?></label>
                <div id="orderLocationMap" class="co-order-map"></div>
              </div>
            </div>
            <div class="co-field co-field--date">
              <label class="co-field__label order-form-label" data-translate="order_date"><?php echo t('order_date'); ?></label>
              <div class="co-field__wrap co-field__wrap--date-input">
                <input type="text" id="orderDate" class="co-field__control co-field__control--date-inner" readonly required>
                <span class="co-field__date-suffix" aria-hidden="true"><svg class="co-field__date-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" focusable="false"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/></svg></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Requested Products Section -->
        <div class="co-panel co-panel--products">
          <h3 class="co-section-title" data-translate="requested_products">Requested Products</h3>
          <div id="orderProductsContainer">
            <!-- Product items will be added here -->
          </div>
          <button type="button" id="addProductBtn" class="co-add-product-btn">
            <i class="material-icons" aria-hidden="true">add</i>
            <span data-translate="add_product">Add Product</span>
          </button>
        </div>

        <div id="createOrderError" class="co-modal-error" style="display: none;"></div>
      </div>
      <div class="payment-modal-footer create-order-modal-footer co-modal-footer">
        <button type="button" id="cancelCreateOrderBtn" class="payment-modal-btn co-btn co-btn--secondary" data-translate="cancel"><?php echo t('cancel'); ?></button>
        <button type="button" id="submitCreateOrderBtn" class="payment-modal-btn co-btn co-btn--primary" data-translate="create_order"><?php echo t('create_order'); ?></button>
      </div>
    </div>
  </div>

  <!-- Manual Order Modal — shared modern layout, blue theme -->
  <div id="createManualOrderModal" class="payment-modal co-modal-root co-shared-order-modal" style="display: none;">
    <div class="payment-modal-content co-modal-shell">
      <div class="payment-modal-header co-modal-header">
        <button type="button" class="co-modal-close" id="closeManualOrderModal" aria-label="Close">&times;</button>
        <div class="co-modal-title" data-translate="manual_order">Manual Order</div>
      </div>
      <div class="create-order-modal-body co-modal-body">
        <div class="co-panel">
          <h3 class="co-section-title" data-translate="customer_information">Customer Information</h3>
          <div class="co-fields-stack">
            <div class="co-field">
              <label class="co-field__label order-form-label" data-translate="customer">Customer</label>
              <div class="co-field__wrap co-field__wrap--leading-icon">
                <i class="material-icons co-field__icon" aria-hidden="true">person</i>
                <input type="text" id="manualOrderCustomerName" class="co-field__control" autocomplete="off" autocorrect="off">
              </div>
            </div>
            <div class="co-field">
              <label class="co-field__label order-form-label" data-translate="phone_number">Phone Number</label>
              <div class="co-field__wrap co-field__wrap--leading-icon">
                <i class="material-icons co-field__icon" aria-hidden="true">phone</i>
                <input type="text" id="manualOrderPhoneNumber" class="co-field__control" autocomplete="off" autocorrect="off">
              </div>
            </div>
            <div id="manualOrderAddressSection">
              <label class="co-field__label order-form-label" data-translate="address">Address</label>
              <div class="co-field__wrap co-field__wrap--leading-icon">
                <i class="material-icons co-field__icon" aria-hidden="true">location_on</i>
                <input type="text" id="manualOrderAddress" class="co-field__control" data-translate-placeholder="address" placeholder="Address" autocomplete="off" autocorrect="off">
              </div>
              <input type="hidden" id="manualOrderLatitude" value="">
              <input type="hidden" id="manualOrderLongitude" value="">
              <div class="co-map-actions">
                <button type="button" id="manualOrderUseLocationBtn" class="order-location-btn co-location-btn"><i class="fa fa-map-marker"></i> <span data-translate="use_my_location"><?php echo t('use_my_location') ?: 'Use my location'; ?></span></button>
                <span class="co-map-hint" data-translate="or_pick_on_map"><?php echo t('or_pick_on_map') ?: 'or pick on map (optional)'; ?></span>
              </div>
              <div class="order-map-section co-map-block">
                <label class="co-field__label co-field__label--small order-form-label" data-translate="set_location_on_map"><?php echo t('set_location_on_map') ?: 'Set location on map (optional)'; ?></label>
                <div id="manualOrderLocationMap" class="co-order-map"></div>
              </div>
            </div>
            <div id="manualOrderFarmSection" class="manual-order-farm-fields" style="display: none;">
              <div class="product-field">
                <label class="co-field__label order-form-label" data-translate="reservation_date"><?php echo t('reservation_date') ?: 'Reservation date'; ?></label>
                <input type="text" id="manualFarmReservationDate" class="co-field__control" readonly placeholder="" autocomplete="off">
              </div>
              <div class="product-field">
                <label class="co-field__label order-form-label" data-translate="period"><?php echo t('period') ?: 'Period'; ?></label>
                <select id="manualFarmPeriodSelect" class="co-field__control">
                  <option value=""><?php echo t('select_period') ?: 'Select period'; ?></option>
                </select>
              </div>
            </div>
            <div class="co-field co-field--date">
              <label class="co-field__label order-form-label" data-translate="order_date"><?php echo t('order_date'); ?></label>
              <div class="co-field__wrap co-field__wrap--date-input">
                <input type="text" id="manualOrderDate" class="co-field__control co-field__control--date-inner" readonly required>
                <span class="co-field__date-suffix" aria-hidden="true"><svg class="co-field__date-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" focusable="false"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/></svg></span>
              </div>
            </div>
          </div>
        </div>

        <div class="co-panel co-panel--products">
          <h3 class="co-section-title" data-translate="requested_products">Requested Products</h3>
          <div id="manualOrderProductsContainer"></div>
          <button type="button" id="addManualProductBtn" class="co-add-product-btn">
            <i class="material-icons" aria-hidden="true">add</i>
            <span data-translate="add_product">Add Product</span>
          </button>
        </div>

        <div id="createManualOrderError" class="co-modal-error" style="display: none;"></div>
      </div>
      <div class="payment-modal-footer co-modal-footer">
        <button type="button" id="cancelManualOrderBtn" class="payment-modal-btn co-btn co-btn--secondary" data-translate="cancel"><?php echo t('cancel'); ?></button>
        <button type="button" id="submitManualOrderBtn" class="payment-modal-btn co-btn co-btn--primary" data-translate="create_order"><?php echo t('create_order'); ?></button>
      </div>
    </div>
  </div>

  <!-- Client Order Modal (for clients only) — same chrome as Create Order, orange theme -->
  <div id="createClientOrderModal" class="payment-modal co-modal-root co-shared-order-modal" style="display: none;">
    <div class="payment-modal-content co-modal-shell">
      <div class="payment-modal-header co-modal-header">
        <button type="button" class="co-modal-close" id="closeClientOrderModal" aria-label="Close">&times;</button>
        <div class="co-modal-title" data-translate="add_order">Add Order</div>
      </div>
      <div class="create-order-modal-body co-modal-body">
        <div class="co-panel">
          <h3 class="co-section-title" data-translate="customer_information">Customer Information</h3>
          <div class="co-fields-stack">
            <div class="co-field">
              <label class="co-field__label order-form-label" data-translate="customer">Customer</label>
              <div class="co-field__wrap co-field__wrap--leading-icon">
                <i class="material-icons co-field__icon" aria-hidden="true">person</i>
                <input type="text" id="clientOrderCustomerName" class="co-field__control" autocomplete="off" autocorrect="off">
              </div>
            </div>
            <div class="co-field">
              <label class="co-field__label order-form-label" data-translate="phone_number">Phone Number</label>
              <div class="co-field__wrap co-field__wrap--leading-icon">
                <i class="material-icons co-field__icon" aria-hidden="true">phone</i>
                <input type="text" id="clientOrderPhoneNumber" class="co-field__control" autocomplete="off" autocorrect="off">
              </div>
            </div>
            <div id="clientOrderAddressSection">
              <label class="co-field__label order-form-label" data-translate="address">Address</label>
              <div class="co-field__wrap co-field__wrap--leading-icon">
                <i class="material-icons co-field__icon" aria-hidden="true">location_on</i>
                <input type="text" id="clientOrderAddress" class="co-field__control" data-translate-placeholder="address" placeholder="Address" autocomplete="off" autocorrect="off">
              </div>
              <input type="hidden" id="clientOrderLatitude" value="">
              <input type="hidden" id="clientOrderLongitude" value="">
              <div class="co-map-actions">
                <button type="button" id="clientOrderUseLocationBtn" class="order-location-btn co-location-btn"><i class="fa fa-map-marker"></i> <span data-translate="use_my_location"><?php echo t('use_my_location') ?: 'Use my location'; ?></span></button>
                <span class="co-map-hint" data-translate="or_pick_on_map"><?php echo t('or_pick_on_map') ?: 'or pick on map (optional)'; ?></span>
              </div>
              <div class="order-map-section co-map-block">
                <label class="co-field__label co-field__label--small order-form-label" data-translate="set_location_on_map"><?php echo t('set_location_on_map') ?: 'Set location on map (optional)'; ?></label>
                <div id="clientOrderLocationMap" class="co-order-map"></div>
              </div>
            </div>
            <div class="co-field co-field--date">
              <label class="co-field__label order-form-label" data-translate="order_date"><?php echo t('order_date'); ?></label>
              <div class="co-field__wrap co-field__wrap--date-input">
                <input type="text" id="clientOrderDate" class="co-field__control co-field__control--date-inner" readonly required>
                <span class="co-field__date-suffix" aria-hidden="true"><svg class="co-field__date-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" focusable="false"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/></svg></span>
              </div>
            </div>
          </div>
        </div>

        <div class="co-panel co-panel--products">
          <h3 class="co-section-title" data-translate="products">Products</h3>
          <div id="clientOrderProductsContainer"></div>
          <button type="button" id="addClientProductBtn" class="co-add-product-btn">
            <i class="material-icons" aria-hidden="true">add</i>
            <span data-translate="add_product">Add Product</span>
          </button>
        </div>

        <div id="createClientOrderError" class="co-modal-error" style="display: none;"></div>
      </div>
      <div class="payment-modal-footer co-modal-footer">
        <button type="button" id="cancelClientOrderBtn" class="payment-modal-btn co-btn co-btn--secondary" data-translate="cancel"><?php echo t('cancel'); ?></button>
        <button type="button" id="submitClientOrderBtn" class="payment-modal-btn co-btn co-btn--primary" data-translate="send"><?php echo t('send'); ?></button>
      </div>
    </div>
  </div>

  <!-- Convert User Type Modal — shared modern layout, orange theme -->
  <div id="convertUserTypeModal" class="payment-modal co-modal-root co-shared-order-modal" style="display: none;">
    <div class="payment-modal-content co-modal-shell">
      <div class="payment-modal-header co-modal-header">
        <button type="button" class="co-modal-close" id="closeConvertUserTypeModal" aria-label="Close">&times;</button>
        <div class="co-modal-title" id="convertUserTypeModalTitle" data-translate="convert_user_type"><?php echo t('convert_user_type') ?: 'Convert User Type'; ?></div>
      </div>
      <div class="create-order-modal-body co-modal-body">
        <input type="hidden" id="convertChatUserId" value="">
        <input type="hidden" id="convertChatCurrentTypeId" value="">

        <div class="co-panel">
          <p class="co-convert-user-info" id="convertChatUserInfo"></p>
          <div class="co-field">
            <label class="co-field__label" data-translate="new_user_type"><?php echo t('new_user_type') ?: 'New User Type'; ?></label>
            <select id="convertChatNewTypeId" class="co-field__control">
              <option value=""><?php echo t('select_user_type') ?: 'Select User Type'; ?></option>
            </select>
          </div>
        </div>

        <div id="convertChatCategoryContainer" class="co-panel" style="display: none;">
          <div class="co-field">
            <label class="co-field__label" data-translate="select_category"><?php echo t('select_category') ?: 'Select Category'; ?></label>
            <select id="convertChatJobId" class="co-field__control">
              <option value=""><?php echo t('select_category') ?: 'Select Category'; ?></option>
            </select>
          </div>
        </div>

        <div id="convertChatUserTypeError" class="co-modal-error" style="display: none;"></div>
      </div>
      <div class="payment-modal-footer co-modal-footer">
        <button type="button" id="cancelConvertChatUserTypeBtn" class="payment-modal-btn co-btn co-btn--secondary" data-translate="cancel"><?php echo t('cancel'); ?></button>
        <button type="button" id="submitConvertChatUserTypeBtn" class="payment-modal-btn co-btn co-btn--primary" data-translate="convert"><?php echo t('convert') ?: 'Convert'; ?></button>
      </div>
    </div>
  </div>

  <!-- Block Client Modal -->
  <div id="blockClientModal" class="payment-modal" style="display: none;">
    <div class="payment-modal-content" style="max-width: 500px; border-radius: 16px;">
      <div class="payment-modal-header" style="background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%); color: #fff; padding: 20px; text-align: center; font-size: 20px; font-weight: 600; position: relative;">
        <span style="position: absolute; left: 20px; cursor: pointer; font-size: 24px;" id="closeBlockClientModal">&times;</span>
        <div id="blockClientModalTitle" data-translate="block_client" style="<?php echo isRTL() ? 'text-align: right;' : ''; ?>"><?php echo t('block_client') ?: 'Block client'; ?></div>
      </div>
      <div class="create-order-modal-body" style="padding: 24px; background: #fff;">
        <input type="hidden" id="blockClientUserId" value="">
        <p id="blockClientNameLabel" style="font-size: 14px; color: #666; margin-bottom: 12px;"></p>
        <label style="display: block; margin-bottom: 8px; font-size: 14px; color: #666; font-weight: 500;" data-translate="block_reason_optional"><?php echo t('block_reason_optional') ?: 'Reason (optional)'; ?></label>
        <textarea id="blockClientReasonInput" rows="3" maxlength="500" placeholder="<?php echo t('block_reason_placeholder') ?: 'Enter reason...'; ?>" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; resize: vertical;"></textarea>
        <div id="blockClientError" style="color: #f44336; font-size: 13px; margin-top: 12px; padding: 12px; background: #ffebee; border-radius: 8px; display: none;"></div>
      </div>
      <div class="payment-modal-footer" style="display: flex; gap: 12px; padding: 20px 24px; background: #f5f5f5; border-top: 1px solid #e8e8e8;">
        <button id="cancelBlockClientBtn" class="payment-modal-btn" style="flex: 1; background: #f5f5f5; color: #333; border: 2px solid #e0e0e0; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 500; cursor: pointer;" data-translate="cancel"><?php echo t('cancel'); ?></button>
        <button id="confirmBlockClientBtn" class="payment-modal-btn" style="flex: 1; background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%); color: #fff; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer;" data-translate="block_client"><?php echo t('block_client') ?: 'Block'; ?></button>
      </div>
    </div>
  </div>

  <style>
    .product-item {
      background: #f9f9f9;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      padding: 16px;
      margin-bottom: 16px;
      position: relative;
    }
    .product-item-header {
      display: flex; 
      justify-content: space-between; 
      align-items: center; 
      margin-bottom: 12px;
    }
    .product-item-title {
      font-weight: 600; 
      font-size: 14px; 
      color: #333;
    }
    .product-item-delete {
      cursor: pointer; 
      color: #f44336; 
      font-size: 20px;
      padding: 4px;
    }
    .product-item-delete:hover {
      opacity: 0.7;
    }
    .product-field {
      margin-bottom: 12px;
    }
    .product-field label {
      display: block; 
      margin-bottom: 6px; 
      font-size: 13px; 
      color: #666; 
      font-weight: 500;
    }
    
    /* RTL support for product field labels */
    html[dir="rtl"] .product-field label {
      text-align: right;
      direction: rtl;
    }
    
    html[dir="ltr"] .product-field label {
      text-align: left;
      direction: ltr;
    }
    .product-field select,
    .product-field input,
    .product-field textarea {
      width: 100%; 
      padding: 10px; 
      border: 1px solid #e0e0e0; 
      border-radius: 8px; 
      font-size: 14px;
    }
    /* Select2 styling for product dropdowns */
    .product-select + .select2-container {
      width: 100% !important;
    }
    .product-select + .select2-container .select2-selection {
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      min-height: 42px;
    }
    .product-select + .select2-container .select2-selection:focus {
      border-color: #4caf50;
      box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.1);
    }
    .product-select + .select2-container .select2-selection__rendered {
      padding-left: 10px;
      line-height: 40px;
    }
    .product-select + .select2-container .select2-selection__arrow {
      height: 40px;
    }
    .product-field textarea {
      resize: vertical;
      min-height: 80px;
    }
    /* RTL support for order form labels */
    html[dir="rtl"] .order-form-label {
      text-align: right;
      direction: rtl;
    }
    
    html[dir="ltr"] .order-form-label {
      text-align: left;
      direction: ltr;
    }
    
    /* RTL support for section headings */
    html[dir="rtl"] .create-order-modal-body h3 {
      text-align: right;
      direction: rtl;
    }
    
    html[dir="ltr"] .create-order-modal-body h3 {
      text-align: left;
      direction: ltr;
    }
    
    /* Order receipt date: text inputs use shared modal styles (tabular nums, LTR inside field) */
    /* Custom Date Picker Modal Styles */
    .date-picker-modal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 10000;
      display: none;
      align-items: center;
      justify-content: center;
    }
    .date-picker-modal.show {
      display: flex;
    }
    .date-picker-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
    }
    .date-picker-dialog {
      position: relative;
      background: #fff;
      border-radius: 16px;
      width: 90%;
      max-width: 400px;
      padding: 24px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      z-index: 10001;
    }
    .date-picker-header {
      margin-bottom: 16px;
    }
    .date-picker-header h3 {
      margin: 0;
      font-size: 18px;
      font-weight: 600;
      color: #333;
    }
    .date-picker-selected {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px;
      background: #f5f5f5;
      border-radius: 8px;
      margin-bottom: 20px;
    }
    .date-picker-selected span {
      font-size: 16px;
      font-weight: 500;
      color: #333;
    }
    .date-picker-month-nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
    }
    .date-picker-month-year {
      font-size: 16px;
      font-weight: 500;
      color: #333;
      cursor: pointer;
    }
    .date-picker-nav-arrows {
      display: flex;
      gap: 8px;
    }
    /* Keep prev/next chevron order logical (◀ prev | next ▶) when page is RTL */
    html[dir="rtl"] .date-picker-nav-arrows {
      direction: ltr;
      unicode-bidi: isolate;
    }
    .date-picker-nav-btn {
      cursor: pointer;
      color: #7b1fa2;
      font-size: 24px;
      user-select: none;
    }
    .date-picker-nav-btn:hover {
      opacity: 0.7;
    }
    .date-picker-calendar {
      margin-bottom: 20px;
    }
    .date-picker-weekdays {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 4px;
      margin-bottom: 8px;
    }
    .date-picker-weekdays span {
      text-align: center;
      font-size: 12px;
      font-weight: 500;
      color: #999;
      padding: 8px 0;
    }
    .date-picker-days {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 4px;
    }
    .date-picker-day {
      aspect-ratio: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      cursor: pointer;
      font-size: 14px;
      color: #333;
      transition: all 0.2s;
    }
    .date-picker-day:hover {
      background: #f0f0f0;
    }
    .date-picker-day.other-month {
      color: #ccc;
    }
    .date-picker-day.selected {
      background: #7b1fa2;
      color: #fff;
      font-weight: 600;
    }
    .date-picker-day.today {
      border: 2px solid #7b1fa2;
    }
    .date-picker-day.today.selected {
      border: 2px solid #fff;
    }
    .date-picker-day.farm-past {
      opacity: 0.35;
      cursor: not-allowed;
      pointer-events: none;
    }
    .date-picker-day.farm-busy {
      color: #fff;
      font-weight: 600;
    }
    .date-picker-day.farm-busy.farm-selected-ring {
      box-shadow: inset 0 0 0 2px #fff, 0 0 0 2px #7b1fa2;
    }
    .farm-order-fields {
      margin-top: 8px;
      padding-top: 12px;
      border-top: 1px dashed #e0e0e0;
    }
    .date-picker-footer {
      display: flex;
      justify-content: flex-end;
      gap: 12px;
    }
    .date-picker-btn {
      padding: 10px 24px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
      background: transparent;
      color: #7b1fa2;
    }
    .date-picker-btn:hover {
      background: #f5f5f5;
    }
    .attachment-section {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-top: 12px;
    }
    .attachment-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 16px;
      background: #e1bee7;
      color: #7b1fa2;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 500;
      transition: background 0.2s;
    }
    .attachment-btn:hover {
      background: #ce93d8;
    }
    .attachment-status {
      color: #999;
      font-size: 13px;
    }
    /* RTL Support for Attachment Section */
    html[dir="rtl"] .attachment-section {
      flex-direction: row-reverse;
      direction: rtl;
    }
    html[dir="rtl"] .attachment-btn {
      flex-direction: row-reverse;
      direction: rtl;
    }
    html[dir="rtl"] .attachment-status {
      text-align: right;
      direction: rtl;
    }
    #createOrderModal.farm-order-mode #orderAddressFieldLabel {
      color: #5d6d5e;
    }

    /* Create Order + Client order modals — shared layout; theme via CSS variables */
    .co-shared-order-modal {
      --co-accent: #43a047;
      --co-accent-mid: #388e3c;
      --co-accent-dark: #2e7d32;
      --co-accent-ring: rgba(76, 175, 80, 0.2);
      --co-accent-btn-shadow: rgba(76, 175, 80, 0.35);
      --co-accent-add-shadow: rgba(56, 142, 60, 0.25);
    }
    #createClientOrderModal.co-shared-order-modal {
      --co-accent: #ff9800;
      --co-accent-mid: #fb8c00;
      --co-accent-dark: #f57c00;
      --co-accent-ring: rgba(255, 152, 0, 0.22);
      --co-accent-btn-shadow: rgba(255, 152, 0, 0.38);
      --co-accent-add-shadow: rgba(245, 124, 0, 0.3);
    }
    #createManualOrderModal.co-shared-order-modal {
      --co-accent: #2196f3;
      --co-accent-mid: #1e88e5;
      --co-accent-dark: #1976d2;
      --co-accent-ring: rgba(33, 150, 243, 0.22);
      --co-accent-btn-shadow: rgba(33, 150, 243, 0.38);
      --co-accent-add-shadow: rgba(25, 118, 210, 0.3);
    }
    #convertUserTypeModal.co-shared-order-modal {
      --co-accent: #ff9800;
      --co-accent-mid: #fb8c00;
      --co-accent-dark: #f57c00;
      --co-accent-ring: rgba(255, 152, 0, 0.22);
      --co-accent-btn-shadow: rgba(255, 152, 0, 0.38);
      --co-accent-add-shadow: rgba(245, 124, 0, 0.3);
    }
    .co-shared-order-modal .co-convert-user-info {
      margin: 0 0 14px 0;
      font-size: 0.875rem;
      line-height: 1.55;
      color: #4b5563;
    }
    .co-shared-order-modal .co-convert-user-info strong {
      color: #111827;
      font-weight: 600;
    }
    .co-shared-order-modal .co-field select.co-field__control {
      cursor: pointer;
      appearance: auto;
      padding-inline: 12px;
    }

    .co-shared-order-modal.payment-modal.co-modal-root {
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      background: rgba(15, 23, 42, 0.48);
    }
    .co-shared-order-modal .co-modal-shell {
      padding: 0;
      max-width: 520px;
      width: 92%;
      margin: auto;
      max-height: 88vh;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      border-radius: 20px;
      box-shadow:
        0 25px 50px -12px rgba(0, 0, 0, 0.2),
        0 0 0 1px rgba(0, 0, 0, 0.05);
      border: 1px solid rgba(0, 0, 0, 0.07);
      background: #fff;
      direction: inherit;
    }
    @media (min-width: 560px) {
      .co-shared-order-modal .co-modal-shell {
        width: 100%;
      }
    }
    .co-shared-order-modal .co-modal-header {
      background: linear-gradient(135deg, var(--co-accent) 0%, var(--co-accent-dark) 100%);
      color: #fff;
      padding: 18px 48px;
      text-align: center;
      font-size: 1.05rem;
      font-weight: 700;
      position: relative;
      letter-spacing: 0.02em;
      flex-shrink: 0;
    }
    .co-shared-order-modal .co-modal-title {
      margin: 0;
    }
    .co-shared-order-modal .co-modal-close {
      position: absolute;
      left: 12px;
      right: auto;
      top: 50%;
      transform: translateY(-50%);
      width: 40px;
      height: 40px;
      border: none;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.18);
      color: #fff;
      font-size: 1.5rem;
      line-height: 1;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s, transform 0.15s;
    }
    html[dir="rtl"] .co-shared-order-modal .co-modal-close {
      left: auto;
      right: 12px;
    }
    .co-shared-order-modal .co-modal-close:hover {
      background: rgba(255, 255, 255, 0.28);
    }
    .co-shared-order-modal .co-modal-close:active {
      transform: translateY(-50%) scale(0.96);
    }
    .co-shared-order-modal .co-modal-body {
      padding: 18px 18px 20px;
      background: #eef2f0;
      direction: inherit;
      flex: 1;
      min-height: 0;
      overflow-y: auto;
      overflow-x: hidden;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    .co-shared-order-modal .co-modal-body::-webkit-scrollbar {
      width: 0;
      height: 0;
      display: none;
    }
    /* Match document dir so logical positioning (inline-start/end) matches Arabic layout */
    html[dir="rtl"] .co-shared-order-modal .co-modal-body {
      direction: rtl;
    }
    html[dir="ltr"] .co-shared-order-modal .co-modal-body {
      direction: ltr;
    }
    .co-shared-order-modal .co-panel {
      background: #fff;
      border-radius: 14px;
      padding: 17px 17px 18px;
      margin-bottom: 14px;
      border: 1px solid rgba(0, 0, 0, 0.06);
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }
    .co-shared-order-modal .co-section-title {
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #4b5563;
      margin: 0 0 14px 0;
      padding-inline-start: 12px;
      border-inline-start: 3px solid var(--co-accent);
      line-height: 1.35;
    }
    html[dir="rtl"] .co-shared-order-modal .co-section-title {
      text-align: right;
    }
    html[dir="ltr"] .co-shared-order-modal .co-section-title {
      text-align: left;
    }
    .co-shared-order-modal .co-fields-stack {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    .co-shared-order-modal .manual-order-farm-fields {
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-bottom: 4px;
    }
    .co-shared-order-modal .co-field__label {
      display: block;
      margin-bottom: 7px;
      font-size: 0.8125rem;
      font-weight: 600;
      color: #6b7280;
    }
    .co-shared-order-modal .co-field__label--small {
      font-size: 0.75rem;
      margin-top: 2px;
    }
    .co-shared-order-modal .co-field__wrap {
      position: relative;
    }
    .co-shared-order-modal .co-field__icon {
      position: absolute;
      inset-inline-start: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: 20px;
      pointer-events: none;
      z-index: 1;
    }
    .co-shared-order-modal .co-field__wrap--leading-icon .co-field__control {
      padding-inline-start: 46px;
      padding-inline-end: 14px;
    }
    /* RTL: put leading icons on the physical right (same side as calendar suffix in date field) */
    html[dir="rtl"] .co-shared-order-modal .co-field__wrap--leading-icon .co-field__icon {
      inset-inline-start: auto;
      left: auto;
      right: 14px;
    }
    html[dir="rtl"] .co-shared-order-modal .co-field__wrap--leading-icon .co-field__control {
      padding-left: 14px;
      padding-right: 46px;
    }
    /* Date: flex row so RTL never overlaps text and calendar strip */
    .co-shared-order-modal .co-field__wrap--date-input {
      display: flex;
      align-items: stretch;
      flex-direction: row;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      background: #f9fafb;
      overflow: hidden;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    html[dir="rtl"] .co-shared-order-modal .co-field__wrap--date-input {
      flex-direction: row-reverse;
    }
    .co-shared-order-modal .co-field__wrap--date-input:focus-within {
      border-color: var(--co-accent);
      box-shadow: 0 0 0 3px var(--co-accent-ring);
      background: #fff;
    }
    .co-shared-order-modal .co-field__wrap--date-input .co-field__control--date-inner {
      /* Override .co-field__control { width:100% } so the calendar strip keeps 44px inside the flex row */
      flex: 1 1 0%;
      min-width: 0;
      width: auto;
      max-width: 100%;
      border: none !important;
      background: transparent !important;
      box-shadow: none !important;
      border-radius: 0 !important;
      padding: 12px 14px;
      /* Keep ISO date digit order readable; align field text to UI direction */
      direction: ltr;
      unicode-bidi: isolate;
      text-align: start;
      font-family: inherit;
      font-variant-numeric: tabular-nums;
      font-size: 14px;
      cursor: pointer;
    }
    html[dir="rtl"] .co-shared-order-modal .co-field__wrap--date-input .co-field__control--date-inner {
      text-align: end;
    }
    .co-shared-order-modal .co-field__wrap--date-input .co-field__control--date-inner:focus {
      outline: none;
      box-shadow: none !important;
    }
    .co-shared-order-modal .co-field__date-suffix {
      flex: 0 0 44px;
      min-width: 44px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #9ca3af;
      border-inline-start: 1px solid #e5e7eb;
      background: rgba(255, 255, 255, 0.55);
      pointer-events: none;
    }
    .co-shared-order-modal .co-field__date-suffix .co-field__date-icon {
      display: block;
      width: 20px;
      height: 20px;
      flex-shrink: 0;
    }
    .co-shared-order-modal .co-field__control {
      width: 100%;
      padding-block: 12px;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      font-size: 14px;
      background: #f9fafb;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    .co-shared-order-modal .co-field__control:hover {
      border-color: #d1d5db;
    }
    .co-shared-order-modal .co-field__control:focus {
      outline: none;
      border-color: var(--co-accent);
      background: #fff;
      box-shadow: 0 0 0 3px var(--co-accent-ring);
    }
    .co-shared-order-modal .co-map-actions {
      margin-top: 10px;
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
    }
    .co-shared-order-modal .co-location-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 15px;
      background: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #bfdbfe;
      border-radius: 10px;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.2s, border-color 0.2s;
    }
    .co-shared-order-modal .co-location-btn:hover {
      background: #dbeafe;
    }
    .co-shared-order-modal .co-map-hint {
      font-size: 12px;
      color: #6b7280;
    }
    .co-shared-order-modal .co-map-block {
      margin-top: 12px;
    }
    .co-shared-order-modal .co-order-map {
      width: 100%;
      height: 160px;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      background: #f3f4f6;
      overflow: hidden;
    }
    .co-shared-order-modal .co-modal-footer {
      flex-shrink: 0;
      display: flex;
      gap: 12px;
      padding: 16px 18px 18px;
      background: #f8faf9;
      border-top: 1px solid rgba(0, 0, 0, 0.07);
      box-shadow: 0 -8px 24px rgba(0, 0, 0, 0.04);
    }
    .co-shared-order-modal .co-modal-footer .co-btn {
      flex: 1;
      padding: 13px 16px;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.12s, box-shadow 0.2s, border-color 0.2s, background 0.2s;
    }
    .co-shared-order-modal .co-btn--secondary {
      background: #fff;
      color: #374151;
      border: 1px solid #d1d5db;
    }
    .co-shared-order-modal .co-btn--secondary:hover {
      border-color: #9ca3af;
      background: #f9fafb;
    }
    .co-shared-order-modal .co-btn--primary {
      color: #fff;
      border: none;
      background: linear-gradient(135deg, var(--co-accent) 0%, var(--co-accent-dark) 100%);
      box-shadow: 0 4px 16px var(--co-accent-btn-shadow);
    }
    .co-shared-order-modal .co-btn--primary:hover {
      box-shadow: 0 6px 22px var(--co-accent-btn-shadow);
      transform: translateY(-1px);
    }
    .co-shared-order-modal .co-btn--primary:active,
    .co-shared-order-modal .co-btn--secondary:active {
      transform: translateY(0);
    }
    .co-shared-order-modal .co-add-product-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      margin-top: 14px;
      padding: 12px 20px;
      background: linear-gradient(135deg, var(--co-accent) 0%, var(--co-accent-mid) 100%);
      color: #fff;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
      box-shadow: 0 4px 14px var(--co-accent-add-shadow);
      transition: transform 0.15s, box-shadow 0.2s;
    }
    .co-shared-order-modal .co-add-product-btn:hover {
      box-shadow: 0 6px 20px var(--co-accent-add-shadow);
      transform: translateY(-1px);
    }
    .co-shared-order-modal .co-add-product-btn:active {
      transform: translateY(0);
    }
    .co-shared-order-modal .co-add-product-btn .material-icons {
      font-size: 22px;
    }
    .co-shared-order-modal .co-modal-error {
      margin-top: 14px;
      padding: 12px 14px;
      font-size: 13px;
      line-height: 1.45;
      color: #b91c1c;
      background: rgba(254, 226, 226, 0.65);
      border-radius: 10px;
      border-inline-start: 4px solid #ef4444;
    }

    .co-shared-order-modal .product-item {
      background: #f9fafb;
      border: 1px solid rgba(0, 0, 0, 0.08);
      border-radius: 14px;
      padding: 16px 16px 14px;
      margin-bottom: 14px;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    .co-shared-order-modal .co-panel--products .product-item:last-child {
      margin-bottom: 0;
    }
    .co-shared-order-modal .product-item-header {
      margin-bottom: 14px;
    }
    .co-shared-order-modal .product-item-title {
      font-size: 0.9375rem;
      font-weight: 700;
      color: #1f2937;
    }
    .co-shared-order-modal .product-item-delete {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      background: rgba(239, 68, 68, 0.1);
      color: #dc2626;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s;
    }
    .co-shared-order-modal .product-item-delete:hover {
      background: rgba(239, 68, 68, 0.18);
      transform: scale(1.05);
    }
    .co-shared-order-modal .product-field label {
      font-size: 0.8125rem;
      font-weight: 600;
      color: #6b7280;
      margin-bottom: 8px;
    }
    .co-shared-order-modal .product-field select,
    .co-shared-order-modal .product-field input,
    .co-shared-order-modal .product-field textarea {
      border-radius: 12px;
      border: 1px solid #e5e7eb;
      padding: 11px 12px;
      background: #f9fafb;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    .co-shared-order-modal .product-field select:focus,
    .co-shared-order-modal .product-field input:focus,
    .co-shared-order-modal .product-field textarea:focus {
      outline: none;
      border-color: var(--co-accent);
      background: #fff;
      box-shadow: 0 0 0 3px var(--co-accent-ring);
    }
    .co-shared-order-modal .product-select + .select2-container .select2-selection,
    .co-shared-order-modal .client-product-select + .select2-container .select2-selection {
      border-radius: 12px;
      border: 1px solid #e5e7eb;
      min-height: 44px;
      background: #f9fafb;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    .co-shared-order-modal .product-select + .select2-container.select2-container--focus .select2-selection,
    .co-shared-order-modal .product-select + .select2-container--open .select2-selection,
    .co-shared-order-modal .client-product-select + .select2-container.select2-container--focus .select2-selection,
    .co-shared-order-modal .client-product-select + .select2-container--open .select2-selection {
      border-color: var(--co-accent);
      background: #fff;
      box-shadow: 0 0 0 3px var(--co-accent-ring);
    }
    .co-shared-order-modal .product-select + .select2-container .select2-selection__rendered,
    .co-shared-order-modal .client-product-select + .select2-container .select2-selection__rendered {
      line-height: 42px;
      padding-inline-start: 12px;
      padding-inline-end: 28px;
    }
    .co-shared-order-modal .product-select + .select2-container .select2-selection__arrow,
    .co-shared-order-modal .client-product-select + .select2-container .select2-selection__arrow {
      height: 42px;
    }
    .co-shared-order-modal .select2-container--default .select2-dropdown {
      border-radius: 12px;
      border: 1px solid #e5e7eb;
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
    }
    .co-shared-order-modal .attachment-btn {
      border-radius: 10px;
      font-weight: 600;
    }

    .date-picker-day.past-date-disabled,
    .date-picker-day.farm-day-blocked {
      opacity: 0.4;
      cursor: not-allowed !important;
      pointer-events: none;
    }
    #farmReservationDate,
    #clientFarmReservationDate {
      font-family: monospace;
      cursor: pointer;
      background: #fff;
    }
    .farm-calendar-legend {
      font-size: 12px;
      line-height: 1.45;
      color: #555;
      margin: 8px 12px 0;
      padding: 8px 10px;
      background: #f9f9f9;
      border-radius: 8px;
      border: 1px solid #eee;
    }
    html[dir="rtl"] .farm-calendar-legend {
      text-align: right;
    }
  </style>

  <!-- Custom Date Picker Modal -->
  <div id="datePickerModal" class="date-picker-modal">
    <div class="date-picker-overlay"></div>
    <div class="date-picker-dialog">
      <div class="date-picker-header">
        <h3 id="datePickerTitle">Select date</h3>
      </div>
      <div class="date-picker-selected">
        <span id="datePickerSelectedDate"></span>
        <i class="material-icons" style="font-size: 18px; color: #999;">edit</i>
      </div>
      <div class="date-picker-month-nav">
        <span id="datePickerMonthYear" class="date-picker-month-year"></span>
        <div class="date-picker-nav-arrows">
          <i class="material-icons date-picker-nav-btn" id="datePickerPrevMonth">chevron_left</i>
          <i class="material-icons date-picker-nav-btn" id="datePickerNextMonth">chevron_right</i>
        </div>
      </div>
      <div class="date-picker-calendar">
        <div class="date-picker-weekdays">
          <span>S</span>
          <span>M</span>
          <span>T</span>
          <span>W</span>
          <span>T</span>
          <span>F</span>
          <span>S</span>
        </div>
        <div id="datePickerDays" class="date-picker-days"></div>
      </div>
      <p id="farmCalendarLegend" class="farm-calendar-legend" style="display: none;" aria-live="polite"></p>
      <div class="date-picker-footer">
        <button type="button" id="datePickerCancel" class="date-picker-btn">Cancel</button>
        <button type="button" id="datePickerOK" class="date-picker-btn">OK</button>
      </div>
    </div>
  </div>

  <!-- Payment Method Modal -->
  <div id="paymentModal" class="payment-modal">
    <div class="payment-modal-content" style="max-width: 500px;">
      <div class="payment-modal-header" data-translate="choose_payment_method"><?php echo t('choose_payment_method'); ?></div>
      <div id="paymentMethodList" class="payment-method-list">
        <!-- Payment methods will be loaded here -->
      </div>

      <span id="paymentErrors" style="color:red; display:none; margin-top:10px;"></span>
      <input type="hidden" id="order_total_amount" value="">
      <input type="hidden" id="order_data_json" value="">

      <div class="payment-modal-buttons">
        <button class="btn-payment-confirm" id="confirmPaymentBtn" data-translate="confirm"><?php echo t('confirm'); ?></button>
        <button class="btn-payment-cancel" id="cancelPaymentBtn" data-translate="cancel"><?php echo t('cancel'); ?></button>
      </div>
    </div>
  </div>
  </div>
  </div>
  </div>
  </div>

  <!-- Toast Container -->
  <div id="toastContainer" class="toast-container"></div>

  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js'></script>
  <!-- Required for #pointsModal and other Bootstrap modals from header (chat page does not include footer.php) -->
  <script src="assets/js/vendor/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://secure-jordan.paytabs.com/payment/js/paylib.js"></script>
  <script>
    (function($) {
      'use strict';

      // Check if user is active
      function checkUserActiveStatus() {
        try {
          var userDataStr = localStorage.getItem('user_data');
          if (userDataStr) {
            var userData = JSON.parse(userDataStr);
            
            // Check if user is active
            if (userData && userData.is_active === 0) {
              // User is deactivated - clear localStorage and redirect to login
              localStorage.removeItem('user_data');
              
              // Get current language for message
              var currentLang = localStorage.getItem('language') || 'ar';
              var message = currentLang === 'ar' 
                ? 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.'
                : 'Your account has been deactivated. Please contact the administrator.';
              
              alert(message);
              window.location.href = 'login.php';
              return false;
            }
          }
          return true;
        } catch (e) {
          return true; // Don't block on error
        }
      }

      // Immediate login check - redirect before page loads if not logged in
      function checkLoginImmediate() {
        try {
          // First check if user is active
          if (!checkUserActiveStatus()) {
            return false;
          }
          
          var userDataStr = localStorage.getItem('user_data');
          if (!userDataStr) {
            // User not logged in - redirect immediately
            const currentUrl = window.location.href;
            const returnUrl = encodeURIComponent(currentUrl);
            window.location.href = 'login.php?return_url=' + returnUrl;
            return false;
          }
          var userData = JSON.parse(userDataStr);
          if (!userData || !userData.id) {
            // Invalid user data - redirect
            const currentUrl = window.location.href;
            const returnUrl = encodeURIComponent(currentUrl);
            window.location.href = 'login.php?return_url=' + returnUrl;
            return false;
          }
          return true;
        } catch (e) {
          // Error reading user data - redirect
          const currentUrl = window.location.href;
          const returnUrl = encodeURIComponent(currentUrl);
          window.location.href = 'login.php?return_url=' + returnUrl;
          return false;
        }
      }

      // Check login immediately on page load
      if (!checkLoginImmediate()) {
        // Redirect is happening, stop execution
        return;
      }

      // Get constants from PHP (via config.php)
      const IMG_BASE = "<?php echo IMG; ?>";
      const API_BASE = "<?php echo API_BASE; ?>";
      const ROOT_BASE = "<?php echo Root; ?>";
      const CHAT_GOOGLE_MAPS_SRC = 'https://maps.googleapis.com/maps/api/js?key=AIzaSyAO3b4WrG-2FolonlpDqo1YNk2a2Xml1VA&libraries=places&language=ar&region=JO&loading=async';

      function normalizeConversationsResponse(data) {
        if (!data || typeof data !== 'object') return [];
        if (Array.isArray(data)) return data;
        if (data.conversations && Array.isArray(data.conversations)) return data.conversations;
        if (data.data && Array.isArray(data.data)) return data.data;
        return [];
      }
      function mergeV3FullThreadIntoList(listConvs, threadResponse) {
        var threads = normalizeConversationsResponse(threadResponse);
        if (!threads.length) return listConvs;
        var full = threads[0];
        var id = String(full.conversation_id);
        var i, idx = -1;
        for (i = 0; i < listConvs.length; i++) {
          if (String(listConvs[i].conversation_id) === id) { idx = i; break; }
        }
        if (idx >= 0) {
          var out = listConvs.slice();
          var prev = out[idx];
          out[idx] = Object.assign({}, prev, full, { replies: full.replies || [] });
          return out;
        }
        return [full].concat(listConvs);
      }
      function loadGoogleMapsForChat(done) {
        if (typeof google !== 'undefined' && google.maps && google.maps.places) {
          if (done) done();
          return;
        }
        if (window._chatGoogleMapsLoading) {
          window._chatGoogleMapsCallbacks = window._chatGoogleMapsCallbacks || [];
          if (done) window._chatGoogleMapsCallbacks.push(done);
          return;
        }
        window._chatGoogleMapsLoading = true;
        window._chatGoogleMapsCallbacks = done ? [done] : [];
        var s = document.createElement('script');
        s.src = CHAT_GOOGLE_MAPS_SRC;
        s.async = true;
        s.defer = true;
        s.onload = function() {
          window._chatGoogleMapsLoading = false;
          (window._chatGoogleMapsCallbacks || []).forEach(function(cb) { try { cb(); } catch (e) {} });
          window._chatGoogleMapsCallbacks = [];
        };
        s.onerror = function() {
          window._chatGoogleMapsLoading = false;
          (window._chatGoogleMapsCallbacks || []).forEach(function(cb) { try { cb(); } catch (e) {} });
          window._chatGoogleMapsCallbacks = [];
        };
        document.head.appendChild(s);
      }

      let currentClientId = null;
      let currentConversationId = null;
      let currentClientName = '';
      let currentClientPhone = '';
      let currentClientImage = '';
      let conversations = [];
      let allConversations = []; // Store all conversations for search filtering
      window.chatListFilter = 'current'; // 'current' | 'fav' | 'blocked' (admin/user only)
      let unreadCurrentTotal = 0; // Total unread for "current" filter (non-favorite, non-blocked)
      let unreadFavTotal = 0;     // Total unread for "fav" filter
      let adminSelectedJobId = null; // Store selected category/job_id for admin users
      let previousConversationStateOtherCategories = {}; // For admin: track other categories' messages to notify when new order in different category
      let otherCategoriesStateInitialized = false; // Don't notify on first load of "all" fetch
      let previousOrderStatusNotificationLastId = null;
      let previousOrderStatusNotificationInitialized = false;
      // Order status change polling (orders table) - so admin chat refreshes when client accepts/rejects
      let previousOrderStatusByOrderId = {};
      let previousOrderStatusPollInitialized = false;
      let renderedMessageIds = new Set(); // Track which messages have been rendered
      let lastRenderedMessageId = null; // Track last rendered message ID for incremental updates
      let categoryImages = {
        1: 'assets/images/category/balloon.gif',
        2: 'assets/images/category/event.gif',
        3: 'assets/images/category/farms.gif',
        4: 'assets/images/category/printer.gif',
        5: 'assets/images/category/baby.gif',
        6: 'assets/images/category/flower.gif'
      };

      // Category name translations (Arabic to English)
      const categoryTranslations = {
        'البلالين': 'Balloons',
        'الحفلات': 'Events',
        'المزارع': 'Farms',
        'الطباعة': 'Printing',
        'الاطفال': 'Children',
        'الأطفال': 'Children',
        'الورد': 'Flowers'
      };

      // Reverse translations (English to Arabic)
      const categoryTranslationsReverse = {
        'Balloons': 'البلالين',
        'Events': 'الحفلات',
        'Farms': 'المزارع',
        'Printing': 'الطباعة',
        'Children': 'الأطفال',
        'Flowers': 'الورد'
      };

      // Function to translate category name based on current language
      function translateCategoryName(arabicName) {
        const currentLang = window.TranslationSystem ? window.TranslationSystem.getCurrentLang() : 'en';

        if (currentLang === 'ar') {
          // If already in Arabic, return as is
          if (categoryTranslations[arabicName]) {
            return arabicName;
          }
          // If it's English, translate to Arabic
          return categoryTranslationsReverse[arabicName] || arabicName;
        } else {
          // English mode: translate Arabic to English
          return categoryTranslations[arabicName] || arabicName;
        }
      }

      // Cache current language to avoid repeated checks
      let cachedCurrentLang = null;

      // Function to get current language instantly
      function getCurrentLangInstant() {
        // Use cached value if available
        if (cachedCurrentLang !== null) {
          return cachedCurrentLang;
        }

        // Try TranslationSystem first
        if (window.TranslationSystem && typeof window.TranslationSystem.getCurrentLang === 'function') {
          try {
            cachedCurrentLang = window.TranslationSystem.getCurrentLang();
            return cachedCurrentLang;
          } catch (e) {
            // Fall through to fallback
          }
        }

        // Fallback: check HTML dir attribute (instant, no async)
        const htmlDir = document.documentElement.getAttribute('dir');
        cachedCurrentLang = htmlDir === 'rtl' ? 'ar' : 'en';
        return cachedCurrentLang;
      }

      // Helper function to get translation
      function getTranslatedText(key, fallback) {
        const currentLang = getCurrentLangInstant();

        // Fallback: use hardcoded translations based on current language (before TranslationSystem so chat keys match UI language)
        const fallbackTranslations = {
          'en': {
            'price': 'Price',
            'total': 'Total',
            'accept': 'Accept',
            'reject': 'Reject',
            'Reject': 'Reject',
            'approve': 'Approve',
            'Approve': 'Approve',
            'approved': 'Approved',
            'rejected': 'Rejected',
            'new_request': 'New Request',
            'rejection_reason': 'Rejection Reason:',
            'order_accepted_payment': 'Order accepted. Please complete the payment process.',
            'order_accepted_success': 'Order accepted successfully! Order #:',
            'order_accepted_update_failed': 'Order accepted but failed to update conversation status',
            'order_accept_failed': 'Failed to accept order:',
            'order_accept_error': 'An error occurred while accepting the order',
            'unknown_error': 'Unknown error',
            'order_number': 'Order #',
            'loading': 'Loading...',
            'no_payment_methods_available': 'No payment methods available',
            'error_loading_payment_methods': 'Error loading payment methods. Please try again.',
            'payment_success': 'Payment successful! Thank you.',
            'payment_failed': 'Payment failed. Please try again.',
            'payment_error': 'An error occurred in the payment process. Please try again.',
            'payment_processing_error': 'An error occurred while processing payment:',
            'payment_start_failed': 'Failed to start payment process',
            'payment_start_error': 'An error occurred while starting payment process',
            'order_updated_payment_error': 'Order status updated but an error occurred while updating payment method',
            'please_select_payment_method': 'Please select a payment method',
            'order_id_not_found': 'Error: Order ID not found. Please make sure the order was created successfully.',
            'order_data_incomplete': 'Error: Order data is incomplete',
            'order_data_not_found': 'Order data not found',
            'order_status_update_failed': 'Failed to update order status:',
            'order_status_update_error': 'Failed to update order status. Please try again.',
            'please_login': 'Please login first',
            'rejecting': 'Rejecting...',
            'creating': 'Creating...',
            'processing': 'Processing...',
            'approving': 'Approving...',
            'error_approving_order': 'Error approving order',
            'order_rejected_success': 'Order rejected successfully',
            'order_approved': 'Order approved successfully',
            'success': 'Success',
            'error': 'Error',
            'warning': 'Warning',
            'info': 'Info',
            'convert_user_type': 'Convert User Type',
            'convert_user_type_for': 'Convert user type for',
            'current_type': 'Current Type',
            'select_user_type': 'Select User Type',
            'user_not_found': 'User not found',
            'error_fetching_user_data': 'Error fetching user data',
            'user_type_updated_successfully': 'User type updated successfully',
            'error_converting_user_type': 'Error converting user type. Please try again.',
            'converting': 'Converting...',
            'convert': 'Convert',
            'select_category': 'Select Category',
            'please_select_category_employee': 'Please select a category for the employee',
            'create_order': 'Create Order',
            'manual_order': 'Manual Order',
            'send': 'Send',
            'sending': 'Sending...',
            'points': 'Points',
            'points_balance': 'Points Balance',
            'select_a_conversation': 'Select a conversation',
            'no_conversations_found': 'No conversations found. Please start a conversation.',
            'choose_payment_method': 'Choose payment method',
            'pay_now': 'Pay Now',
            'please_select_conversation_first': 'Please select a conversation first',
            'warning': 'Warning',
            'new_message': 'New message',
            'voice_message': 'Voice message',
            'image': 'Image',
            'location': 'Location',
            'video': 'Video',
            'file': 'File',
            'product': 'Product',
            'points_request': 'Points request',
            'use_my_location': 'Use my location',
            'or_pick_on_map': 'or pick on map (optional)',
            'set_location_on_map': 'Set location on map (optional)',
            'click_map_to_set_location': 'Click on the map to set delivery location.',
            'view_on_map': 'View on map',
            'reply': 'Reply',
            'quantity': 'Quantity',
            'currency_jod_suffix': ' JD',
            'add_order': 'Add Order',
            'add_farm_booking': 'Add farm reservation',
            'order_date': 'Order receipt date',
            'move_to_current': 'Move to current',
            'remove_from_favorites': 'Remove from favorites',
            'add_to_favourites': 'Add to favourites',
            'favorite_update_failed': 'Could not update favorite.',
          },
          'ar': {
            'price': 'السعر',
            'total': 'المجموع',
            'accept': 'قبول',
            'reject': 'رفض',
            'Reject': 'رفض',
            'approve': 'موافقة',
            'Approve': 'موافقة',
            'approved': 'تم القبول',
            'rejected': 'تم الرفض',
            'pending_approval': 'قيد الموافقة',
            'new_request': 'طلب جديد',
            'rejection_reason': 'سبب الرفض:',
            'order_accepted_payment': 'تم قبول الطلب. يرجى إتمام عملية الدفع.',
            'order_accepted_success': 'تم قبول الطلب بنجاح! رقم الطلب: #',
            'order_accepted_update_failed': 'تم قبول الطلب ولكن فشل تحديث حالة المحادثة',
            'order_accept_failed': 'فشل قبول الطلب:',
            'order_accept_error': 'حدث خطأ في قبول الطلب',
            'unknown_error': 'خطأ غير معروف',
            'order_number': 'الطلب #',
            'loading': 'جاري التحميل...',
            'no_payment_methods_available': 'لا توجد طرق دفع متاحة',
            'error_loading_payment_methods': 'حدث خطأ في تحميل طرق الدفع. يرجى المحاولة مرة أخرى.',
            'payment_success': 'تم الدفع بنجاح! شكراً لك.',
            'payment_failed': 'فشلت عملية الدفع. يرجى المحاولة مرة أخرى.',
            'payment_error': 'حدث خطأ في معالجة الدفع. يرجى المحاولة مرة أخرى.',
            'payment_processing_error': 'حدث خطأ في معالجة الدفع:',
            'payment_start_failed': 'فشل بدء عملية الدفع',
            'payment_start_error': 'حدث خطأ في بدء عملية الدفع',
            'order_updated_payment_error': 'تم تحديث حالة الطلب ولكن حدث خطأ في تحديث طريقة الدفع',
            'please_select_payment_method': 'يرجى اختيار طريقة دفع',
            'order_id_not_found': 'خطأ: رقم الطلب غير موجود. يرجى التأكد من أن الطلب تم إنشاؤه بنجاح.',
            'order_data_incomplete': 'خطأ: بيانات الطلب غير مكتملة',
            'order_data_not_found': 'لم يتم العثور على بيانات الطلب',
            'order_status_update_failed': 'فشل تحديث حالة الطلب:',
            'order_status_update_error': 'فشل تحديث حالة الطلب. يرجى المحاولة مرة أخرى.',
            'please_login': 'يرجى تسجيل الدخول أولاً',
            'rejecting': 'جاري الرفض...',
            'creating': 'جاري الإنشاء...',
            'processing': 'جاري المعالجة...',
            'approving': 'جاري الموافقة...',
            'error_approving_order': 'خطأ في الموافقة على الطلب',
            'order_rejected_success': 'تم رفض الطلب',
            'order_approved': 'تمت الموافقة على الطلب بنجاح',
            'success': 'نجاح',
            'error': 'خطأ',
            'warning': 'تحذير',
            'info': 'معلومات',
            'convert_user_type': 'تحويل نوع المستخدم',
            'convert_user_type_for': 'تحويل نوع المستخدم لـ',
            'current_type': 'النوع الحالي',
            'select_user_type': 'اختر نوع المستخدم',
            'user_not_found': 'لم يتم العثور على المستخدم',
            'error_fetching_user_data': 'خطأ في جلب بيانات المستخدم',
            'user_type_updated_successfully': 'تم تحديث نوع المستخدم بنجاح',
            'error_converting_user_type': 'خطأ في تحويل نوع المستخدم. يرجى المحاولة مرة أخرى.',
            'select_category': 'اختر الفئة',
            'please_select_category_employee': 'يرجى اختيار الفئة للمستخدم',
            'converting': 'جاري التحويل...',
            'convert': 'تحويل',
            'create_order': 'إنشاء طلب',
            'manual_order': 'طلب يدوي',
            'send': 'إرسال',
            'sending': 'جاري الإرسال...',
            'points': 'النقاط',
            'points_balance': 'رصيد النقاط',
            'select_a_conversation': 'اختر محادثة',
            'no_conversations_found': 'لا توجد محادثات. يرجى بدء محادثة.',
            'choose_payment_method': 'اختر طريقة الدفع',
            'pay_now': 'ادفع الان',
            'please_select_conversation_first': 'يرجى اختيار محادثة أولاً',
            'warning': 'تحذير',
            'new_message': 'رسالة جديدة',
            'voice_message': 'رسالة صوتية',
            'image': 'صورة',
            'location': 'موقع',
            'video': 'فيديو',
            'file': 'ملف',
            'product': 'منتج',
            'points_request': 'طلب استبدال نقاط',
            'use_my_location': 'استخدم موقعي',
            'or_pick_on_map': 'أو اختر على الخريطة (اختياري)',
            'set_location_on_map': 'تحديد الموقع على الخريطة (اختياري)',
            'click_map_to_set_location': 'انقر على الخريطة لتحديد موقع التوصيل.',
            'view_on_map': 'عرض على الخريطة',
            'reply': 'رد',
            'quantity': 'الكمية',
            'currency_jod_suffix': ' د.أ',
            'add_order': 'إضافة طلب',
            'add_farm_booking': 'إضافة حجز في المزارع',
            'order_date': 'تاريخ استلام الطلب',
            'move_to_current': 'نقل إلى الحالية',
            'remove_from_favorites': 'إزالة من المفضلة',
            'add_to_favourites': 'إضافة إلى المفضلة',
            'favorite_update_failed': 'تعذّر تحديث المفضلة.',
          }
        };
        
        // Use fallback translation if available for current language
        if (fallbackTranslations[currentLang] && fallbackTranslations[currentLang][key]) {
          return fallbackTranslations[currentLang][key];
        }

        if (window.TranslationSystem && window.TranslationSystem.translate) {
          try {
            const translated = window.TranslationSystem.translate(key, currentLang);
            if (translated && translated !== key) {
              return translated;
            }
          } catch (e) {
            console.warn('Translation error for key:', key, e);
          }
        }

        return fallback || key;
      }

      function getCurrencySuffix() {
        return getTranslatedText('currency_jod_suffix', ' JD');
      }

      /** order-product-preview: quantity after price when main_category_id is 2 or 5 (read-only). */
      function getOrderProductQtyPreviewHtml(product) {
        if (!product || typeof product !== 'object') return '';
        var mid = product.main_category_id != null ? parseInt(String(product.main_category_id), 10) : NaN;
        if (isNaN(mid) && typeof allProductsList !== 'undefined' && allProductsList && allProductsList.length) {
          var pid = product.product_id != null ? product.product_id : product.id;
          if (pid != null && pid !== '') {
            var pm = allProductsList.find(function(p) { return String(p.id) === String(pid); });
            if (pm && pm.main_category_id != null) mid = parseInt(String(pm.main_category_id), 10);
          }
        }
        if (mid !== 2 && mid !== 5) return '';
        var qv = product.quantity != null && product.quantity !== '' ? product.quantity : (product.qty != null && product.qty !== '' ? product.qty : '');
        if (qv === '' || qv === null) return '';
        return '<div style="font-size: 12px; color: #666; margin-top: 2px;">' + getTranslatedText('quantity', 'Quantity') + ': ' + String(qv) + '</div>';
      }

      /** Product line title in order cards: JSON fields + optional lookup in allProductsList by product_id */
      function resolveOrderLineProductName(product) {
        if (!product || typeof product !== 'object') {
          return getTranslatedText('product', 'Product');
        }
        var n = (product.product_name_custom || product.product_name || product.name || product.productName || '').trim();
        if (n) return n;
        var pid = product.product_id != null && product.product_id !== '' ? String(product.product_id) : '';
        if (pid && typeof allProductsList !== 'undefined' && allProductsList && allProductsList.length) {
          var pm = allProductsList.find(function(p) { return String(p.id) === pid; });
          if (pm && pm.name) return String(pm.name);
        }
        return getTranslatedText('product', 'Product');
      }

      // Modern Toast Notification Function
      function showToast(message, type, title) {
        type = type || 'success'; // success, error, warning, info
        
        // Use getTranslatedText to translate the message if it's a key
        if (message && typeof message === 'string') {
          // Try to translate if it looks like a translation key or use as-is
          message = getTranslatedText(message, message);
        }
        
        if (!title) {
          // Get translated titles based on type
          if (type === 'success') {
            title = getTranslatedText('success', 'Success');
          } else if (type === 'error') {
            title = getTranslatedText('error', 'Error');
          } else if (type === 'warning') {
            title = getTranslatedText('warning', 'Warning');
          } else {
            title = getTranslatedText('info', 'Info');
          }
        } else {
          // Translate title if provided
          title = getTranslatedText(title, title);
        }
        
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
        
        // Ensure container is visible
        $container.css({
          'display': 'flex',
          'z-index': '99999'
        });
        
        $container.append(toastHtml);
        
        // Force show the toast
        $('#' + toastId).css({
          'display': 'flex',
          'opacity': '1',
          'visibility': 'visible'
        });
        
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

      // Show "select conversation first" warning modal (like exit modal but warning style)
      function showSelectConversationWarning(message) {
        const title = getTranslatedText('warning', 'Warning');
        const msg = message || getTranslatedText('please_select_conversation_first', 'Please select a conversation first');
        $('#selectConversationWarningTitle').text(title);
        $('#selectConversationWarningMessage').text(msg);
        $('#selectConversationWarningModal').addClass('show');
      }
      function closeSelectConversationWarningModal() {
        $('#selectConversationWarningModal').removeClass('show');
      }

      // Function to get category name in current language (optimized for speed)
      function getCategoryName(categoryName) {
        if (!categoryName) return categoryName;

        const trimmed = String(categoryName).trim();
        const currentLang = getCurrentLangInstant();

        if (currentLang === 'ar') {
          // If it's already Arabic (exists in categoryTranslations as key), return it
          if (categoryTranslations[trimmed]) {
            return trimmed;
          }
          // If it's English (exists in reverse translations), translate to Arabic
          if (categoryTranslationsReverse[trimmed]) {
            return categoryTranslationsReverse[trimmed];
          }
          // Try case-insensitive match
          const trimmedLower = trimmed.toLowerCase();
          for (const [english, arabic] of Object.entries(categoryTranslationsReverse)) {
            if (english.toLowerCase() === trimmedLower) {
              return arabic;
            }
          }
          // If it looks like Arabic (contains Arabic characters), return as is
          if (/[\u0600-\u06FF]/.test(trimmed)) {
            return trimmed;
          }
          // Fallback: return as is
          return trimmed;
        } else {
          // English mode: if it's Arabic, translate to English, otherwise return as is
          if (categoryTranslations[trimmed]) {
            return categoryTranslations[trimmed];
          }
          // If it contains Arabic characters but not in our translations, return as is
          if (/[\u0600-\u06FF]/.test(trimmed)) {
            return trimmed;
          }
          // Already English or unknown, return as is
          return trimmed;
        }
      }

      /** Conversation category label for admin/employee list (under client name). */
      function getStaffConversationCategoryLabel(conv) {
        if (!conv) return '';
        const raw = conv.category_name != null ? String(conv.category_name).trim() : '';
        if (raw) {
          return getCategoryName(conv.category_name);
        }
        const jid = parseInt(conv.job_id, 10);
        if (!jid || isNaN(jid)) return '';
        const lang = getCurrentLangInstant();
        const enMap = { 1: 'Balloons', 2: 'Events', 3: 'Farms', 4: 'Printing', 5: 'Children', 6: 'Flowers' };
        const arMap = { 1: 'البلالين', 2: 'الحفلات', 3: 'المزارع', 4: 'الطباعة', 5: 'الأطفال', 6: 'الورد' };
        return lang === 'ar' ? (arMap[jid] || '') : (enMap[jid] || '');
      }

      /** Points for list UI: v3 API uses client_points; v2 / some clients use client_points_balance — do not rename API fields. */
      function getConversationClientPoints(conv) {
        if (!conv) return null;
        if (conv.client_points !== undefined && conv.client_points !== null && conv.client_points !== '') {
          const n = parseInt(conv.client_points, 10);
          return isNaN(n) ? null : n;
        }
        if (conv.client_points_balance !== undefined && conv.client_points_balance !== null && conv.client_points_balance !== '') {
          const n = parseInt(conv.client_points_balance, 10);
          return isNaN(n) ? null : n;
        }
        return null;
      }

      // Get user ID from localStorage
      function getUserId() {
        try {
          var userDataStr = localStorage.getItem('user_data');
          if (userDataStr) {
            var userData = JSON.parse(userDataStr);
            return userData.id || null;
          }
        } catch (e) {
          return null;
        }
        return null;
      }

      // Get user_type_id from localStorage
      function getUserTypeId() {
        try {
          var userDataStr = localStorage.getItem('user_data');
          if (userDataStr) {
            var userData = JSON.parse(userDataStr);
            return userData.user_type_id || null;
          }
        } catch (e) {
          return null;
        }
        return null;
      }

      function isDriverWebsiteUser() {
        return (parseInt(getUserTypeId(), 10) || 0) === 5;
      }

      // Client button: "Add order" vs "Add farm reservation" (category job_id = 3)
      function updateClientOrderButtonLabel() {
        const userTypeId = parseInt(getUserTypeId()) || 0;
        if (userTypeId !== 3) return;
        const conv = currentConversationId
          ? conversations.find(c => String(c.conversation_id) === String(currentConversationId))
          : null;
        const isFarm = conv && parseInt(String(conv.job_id || 0), 10) === 3;
        const label = isFarm
          ? getTranslatedText('add_farm_booking', 'Add farm reservation')
          : getTranslatedText('add_order', 'Add Order');
        $('#createClientOrderBtn span').text(label);
        $('#createClientOrderBtn').attr('title', label);
      }

      // Show/hide create order button based on user_type_id
      function updateCreateOrderButtonVisibility() {
        const userTypeId = parseInt(getUserTypeId()) || 0;
        const conv = currentConversationId
          ? conversations.find(c => String(c.conversation_id) === String(currentConversationId))
          : null;
        const isFarmConversation = conv && parseInt(String(conv.job_id || 0), 10) === 3;

        if (userTypeId === 1 || userTypeId === 2) {
          // Admin/Employee: show create order; hide manual order in farm chats only
          $('#createOrderBtn').css('display', 'inline-flex');
          if (isFarmConversation) {
            $('#createManualOrderBtn').hide();
          } else {
            $('#createManualOrderBtn').css('display', 'inline-flex');
          }
          $('#createClientOrderBtn').hide();
        } else if (userTypeId === 3) {
          // Client: show client order button only
          $('#createOrderBtn').hide();
          $('#createManualOrderBtn').hide();
          $('#createClientOrderBtn').css('display', 'inline-flex');
          updateClientOrderButtonLabel();
        } else {
          $('#createOrderBtn').hide();
          $('#createManualOrderBtn').hide();
          $('#createClientOrderBtn').hide();
        }
      }
      
      // Show/hide switch category button based on user_type_id and category selection
      function updateSwitchCategoryButtonVisibility() {
        const userTypeId = parseInt(getUserTypeId()) || 0;
        // Show button only for admin (user_type_id = 1) and when category is selected
        if (userTypeId === 1 && adminSelectedJobId !== null) {
          $('#switchCategoryBtn').show();
        } else {
          $('#switchCategoryBtn').hide();
        }
      }
      
      // Function to switch category (clear current and show modal again)
      function switchCategory() {
        // Clear current category selection
        adminSelectedJobId = null;
        sessionStorage.removeItem('adminSelectedJobId');
        
        // Hide the button
        $('#switchCategoryBtn').hide();
        
        // Re-fetch categories and show modal
        fetchCategoriesAndShowModal();
      }

      // Check if user is logged in
      function checkLogin() {
        // First check if user is active
        if (!checkUserActiveStatus()) {
          return false;
        }
        
        currentClientId = getUserId();
        if (!currentClientId) {
          // Redirect to login page with return URL
          const currentUrl = window.location.href;
          const returnUrl = encodeURIComponent(currentUrl);
          window.location.href = 'login.php?return_url=' + returnUrl;
          return false;
        }
        $('#loginPrompt').hide();
        $('#conversationsList').show();
        return true;
      }

      // Store conversation state snapshot for comparison
      let conversationStateSnapshot = {};

      // Function to create a snapshot of conversation state
      // Only tracks unread messages from others (not from current user)
      function createConversationSnapshot(convs) {
        const snapshot = {};
        const clientId = parseInt(currentClientId) || 0;
        
        if (convs && Array.isArray(convs)) {
          convs.forEach(function(conv) {
            // Filter replies to only count unread messages from others (not from current user)
            const unreadReplies = conv.replies ? conv.replies.filter(function(reply) {
              const replySenderId = parseInt(reply.sender_id) || 0;
              const isRead = reply.is_read == 0 || reply.is_read === '0' || reply.is_read === 0;
              // Count messages that are unread AND from others (not from current user)
              return isRead && replySenderId !== clientId;
            }) : [];
            
            const unreadCount = unreadReplies.length;
            const lastUnreadReply = unreadReplies.length > 0 ? 
              unreadReplies[unreadReplies.length - 1] : null;
            
            // Also get all replies from others (for total count comparison)
            const otherReplies = conv.replies ? conv.replies.filter(function(reply) {
              const replySenderId = parseInt(reply.sender_id) || 0;
              return replySenderId !== clientId;
            }) : [];
            
            // Get last reply details for change detection
            const lastReply = otherReplies.length > 0 ? otherReplies[otherReplies.length - 1] : null;
            
            snapshot[conv.conversation_id] = {
              unreadCount: unreadCount,
              replyCount: otherReplies.length,
              lastUnreadReplyId: lastUnreadReply ? lastUnreadReply.id : null,
              lastUnreadReplyTime: lastUnreadReply ? lastUnreadReply.created_at : null,
              lastReplyId: lastReply ? lastReply.id : null,
              lastOtherReplySenderId: lastReply ? (parseInt(lastReply.sender_id) || 0) : null,
              lastReplyMessageType: lastReply ? (lastReply.message_type || null) : null,
              lastReplyOrderStatus: lastReply ? (lastReply.order_status !== undefined && lastReply.order_status !== null ? parseInt(lastReply.order_status) : null) : null,
              lastReplyMessage: lastReply ? (lastReply.message || null) : null
            };
          });
        }
        return snapshot;
      }

      // Function to check if there are new unread messages from others (not from current user)
      // Checks based on is_read = 0 status
      function hasNewMessages(newSnapshot) {
        // If no previous snapshot, assume there are new messages (initial load)
        if (!conversationStateSnapshot || Object.keys(conversationStateSnapshot).length === 0) {
          return true;
        }

        const clientId = parseInt(currentClientId) || 0;

        // Check for new conversations
        for (let convId in newSnapshot) {
          if (!conversationStateSnapshot[convId]) {
            // Check if the new conversation has unread messages from others
            const newState = newSnapshot[convId];
            if (newState.unreadCount > 0) {
              return true; // New conversation with unread messages from others
            }
          }
        }

        // Check for new unread messages in existing conversations
        for (let convId in newSnapshot) {
          const oldState = conversationStateSnapshot[convId];
          const newState = newSnapshot[convId];
          
          if (!oldState) continue;
          
          // Check if unread count increased (messages with is_read = 0 from others)
          if (newState.unreadCount > oldState.unreadCount) {
            return true; // New unread messages from others
          }
          
          // Check if last unread reply ID changed (new unread message appeared)
          if (newState.lastUnreadReplyId && 
              newState.lastUnreadReplyId !== oldState.lastUnreadReplyId) {
            return true; // New unread message from others
          }
          
          // Check if message_type changed (e.g., client_order -> order after approval)
          if (newState.lastReplyMessageType !== oldState.lastReplyMessageType) {
            return true; // Message type changed (order approved)
          }
          
          // Check if order_status changed (e.g., pending -> approved)
          if (newState.lastReplyOrderStatus !== oldState.lastReplyOrderStatus) {
            return true; // Order status changed
          }
          
          // Check if message content changed (for order approval - same ID but different content)
          if (newState.lastReplyId && 
              newState.lastReplyId === oldState.lastReplyId && 
              newState.lastReplyMessage !== oldState.lastReplyMessage) {
            return true; // Same message ID but content changed (order approved)
          }
        }

        return false; // No new unread messages from others
      }

      // Browser Notification System
      let notificationPermission = 'default'; // 'default', 'granted', or 'denied'
      
      // Request notification permission
      function requestNotificationPermission() {
        if (isDriverWebsiteUser()) {
          return;
        }
        if (!('Notification' in window)) {
          // Browser doesn't support notifications
          return;
        }
        
        if (Notification.permission === 'granted') {
          notificationPermission = 'granted';
          return;
        }
        
        if (Notification.permission !== 'denied') {
          Notification.requestPermission().then(function(permission) {
            notificationPermission = permission;
          });
        } else {
          notificationPermission = 'denied';
        }
      }
      
      // Show browser notification
      function showBrowserNotification(title, message, conversationId) {
        if (isDriverWebsiteUser()) {
          return;
        }
        if (!('Notification' in window)) {
          return;
        }
        
        if (Notification.permission === 'granted') {
          const notification = new Notification(title, {
            body: message,
            icon: 'assets/images/logo.png', // Use your app logo
            badge: 'assets/images/logo.png',
            tag: 'chat-' + conversationId, // Prevent duplicate notifications for same conversation
            requireInteraction: false,
            silent: false // Allow system sound
          });
          
          // Focus window when notification is clicked
          notification.onclick = function() {
            window.focus();
            // Navigate to chat page with conversation_id if not already there
            const currentUrl = window.location.href;
            if (!currentUrl.includes('chat.php')) {
              window.location.href = 'chat.php?conversation_id=' + conversationId;
            } else {
              // If already on chat page, just focus the window
              window.focus();
            }
            notification.close();
          };
          
          // Auto close after 5 seconds
          setTimeout(function() {
            notification.close();
          }, 5000);
        }
      }
      
      // Create and initialize notification audio element
      let notificationAudio = null;
      let audioReady = false;
      let audioUnlocked = false; // Track if audio has been unlocked by user interaction
      
      function initNotificationAudio() {
        if (!notificationAudio) {
          // Notification sound file path
          const soundPath = 'assets/sounds/notification.mp3'; // Notification sound file
          
          notificationAudio = new Audio(soundPath);
          notificationAudio.volume = 1; // Set volume to 50% (adjust as needed)
          
          // Handle successful load
          notificationAudio.addEventListener('canplaythrough', function() {
            audioReady = true;
            // If audio is ready and user has interacted, unlock it
            if (audioUnlocked) {
              unlockAudio();
            }
          }, { once: true });
          
          // Handle errors
          notificationAudio.addEventListener('error', function(e) {
            
            // Try alternative paths
            const altPaths = [
              'notification.mp3', // Try root first
              'assets/sounds/notification.mp3',
              'assets/audio/notification.mp3',
              'assets/sounds/notification.wav',
              'assets/audio/notification.wav',
              'notification.wav'
            ];
            
            let altIndex = 0;
            const tryAltPath = function() {
              if (altIndex < altPaths.length) {
                notificationAudio.src = altPaths[altIndex];
                altIndex++;
                notificationAudio.load();
              } else {
              }
            };
            
            notificationAudio.addEventListener('error', tryAltPath, { once: true });
            notificationAudio.addEventListener('canplaythrough', function() {
              audioReady = true;
              if (audioUnlocked) {
                unlockAudio();
              }
            }, { once: true });
            
            tryAltPath();
          });
          
          // Preload the audio
          notificationAudio.preload = 'auto';
          notificationAudio.load();
          
          // Check if audio was already unlocked on another page (from footer)
          if (sessionStorage.getItem('audioUnlocked') === 'true') {
            audioUnlocked = true;
            if (audioReady) {
              unlockAudio();
            }
          }
          
          // Unlock audio on first user interaction (required by browsers)
          $(document).on('click touchstart keydown', function unlockOnInteraction() {
            if (!audioUnlocked) {
              audioUnlocked = true;
              sessionStorage.setItem('audioUnlocked', 'true');
              if (audioReady) {
                unlockAudio();
              }
              // Remove listener after first unlock
              $(document).off('click touchstart keydown', unlockOnInteraction);
            }
          });
        }
        return notificationAudio;
      }
      
      // Function to unlock audio by playing and immediately pausing
      function unlockAudio() {
        if (!notificationAudio || !audioReady) {
          return;
        }
        
        try {
          // Play and immediately pause to unlock audio for future automatic plays
          const unlockPromise = notificationAudio.play();
          if (unlockPromise !== undefined) {
            unlockPromise.then(function() {
              notificationAudio.pause();
              notificationAudio.currentTime = 0;
            }).catch(function(e) {
            });
          }
        } catch (e) {
        }
      }

      // Function to play notification sound (with 1 sec delay)
      function playNotificationSound() {
        if (isDriverWebsiteUser()) {
          return;
        }
        try {
          const audio = initNotificationAudio();
          
          if (!audio) {
            return;
          }

          var playWithDelay = function() {
            setTimeout(function() {
              playAudioNow(audio);
            }, 1000);
          };

          // Check if audio is ready
          if (!audioReady && audio.readyState < 2) {
            audio.addEventListener('canplaythrough', function() {
              audioReady = true;
              playWithDelay();
            }, { once: true });
            return;
          }

          playWithDelay();
          
        } catch (e) {
        }
      }
      
      function playAudioNow(audio) {
        try {
          // console.log('Playing audio now...');
          // console.log('Audio readyState:', audio.readyState);
          // console.log('Audio src:', audio.src);
          // console.log('Audio error:', audio.error);
          
          // Check if audio is loaded
          if (audio.readyState === 0) {
            // console.log('Audio not loaded yet, loading...');
            audio.load();
            audio.addEventListener('canplaythrough', function() {
              audioReady = true;
              attemptPlay(audio);
            }, { once: true });
            return;
          }
          
          attemptPlay(audio);
          
        } catch (e) {
          console.error('Error in playAudioNow:', e);
        }
      }
      
      function attemptPlay(audio) {
        try {
          // Check if audio is unlocked
          if (!audioUnlocked) {
            // console.log('Audio not unlocked yet. Waiting for user interaction...');
            // Try to unlock on next interaction
            $(document).one('click touchstart keydown', function() {
              audioUnlocked = true;
              unlockAudio();
              // Try playing again after a short delay
              setTimeout(function() {
                attemptPlay(audio);
              }, 100);
            });
            return;
          }
          
          // Reset audio to beginning
          audio.currentTime = 0;
          
          // Play the audio
          const playPromise = audio.play();
          
          if (playPromise !== undefined) {
            playPromise.then(function() {
              // console.log('Notification sound played successfully');
            }).catch(function(error) {
              // console.error('Could not play notification sound:', error);
              // console.log('Audio readyState:', audio.readyState);
              // console.log('Audio src:', audio.src);
              // console.log('Audio error:', audio.error);
              // console.log('Audio unlocked:', audioUnlocked);
              
              // If autoplay is blocked, try to unlock again
              if (error.name === 'NotAllowedError' || error.name === 'NotSupportedError') {
                // console.log('Autoplay still blocked. Attempting to unlock...');
                audioUnlocked = false; // Reset unlock status
                $(document).one('click touchstart keydown', function() {
                  audioUnlocked = true;
                  unlockAudio();
                  // Try playing again after unlock
                  setTimeout(function() {
                    audio.currentTime = 0;
                    audio.play().then(function() {
                      // console.log('Notification sound played after unlock');
                    }).catch(function(e) {
                      console.error('Still cannot play after unlock:', e);
                    });
                  }, 100);
                });
              }
            });
          }
        } catch (e) {
          console.error('Error in attemptPlay:', e);
        }
      }

      // Update chat filter badges (Current / Fav) based on global totals
      function updateChatFilterBadges() {
        try {
          const $currentBadge = $('#chatFilterCurrentBadge');
          const $favBadge = $('#chatFilterFavBadge');

          if ($currentBadge.length) {
            if (unreadCurrentTotal && unreadCurrentTotal > 0) {
              const text = unreadCurrentTotal > 99 ? '99+' : String(unreadCurrentTotal);
              $currentBadge.text(text).show();
            } else {
              $currentBadge.text('').hide();
            }
          }

          if ($favBadge.length) {
            if (unreadFavTotal && unreadFavTotal > 0) {
              const text = unreadFavTotal > 99 ? '99+' : String(unreadFavTotal);
              $favBadge.text(text).show();
            } else {
              $favBadge.text('').hide();
            }
          }
        } catch (e) {
          // Fail silently; badges are non-critical
        }
      }

      // Fetch unread counts for current / favorite conversations for this user
      function fetchUnreadCountsForJobs() {
        const userTypeId = parseInt(getUserTypeId()) || 0;
        const userId = getUserId();

        // If we don't have user info, skip
        if (!userTypeId || !userId) {
          return;
        }

        const postData = {};

        // Clients: use client_id
        if (userTypeId === 3) {
          postData.client_id = userId;
        } else if (userTypeId === 2) {
          // Employees: try to infer job_id from loaded conversations
          let jobId = null;
          if (Array.isArray(conversations) && conversations.length > 0) {
            const firstConv = conversations[0];
            if (firstConv && firstConv.job_id != null) {
              jobId = parseInt(firstConv.job_id) || null;
            }
          }
          if (jobId) {
            postData.job_id = jobId;
          }
        }
        // Admin (user_type_id = 1): no extra parameters, API will count across all categories

        $.ajax({
          url: API_BASE + 'conversation_unread_count.php',
          type: 'POST',
          data: postData,
          dataType: 'json'
        }).done(function(res) {
          if (!res || !Array.isArray(res.jobs)) {
            return;
          }

          let totalCurrent = 0;
          let totalFav = 0;

          res.jobs.forEach(function(job) {
            const unreadReplies = (job && job.unread_replies != null) ? (parseInt(job.unread_replies, 10) || 0) : 0;
            const unreadFavReplies = (job && job.unread_fav_replies != null) ? (parseInt(job.unread_fav_replies, 10) || 0) : 0;
            totalCurrent += unreadReplies;
            totalFav += unreadFavReplies;
          });

          unreadCurrentTotal = totalCurrent;
          unreadFavTotal = totalFav;
          updateChatFilterBadges();
        }).fail(function() {
          // Non-blocking; ignore errors
        });
      }

      // Load conversations
      function loadConversations(isAutoRefresh) {
        isAutoRefresh = isAutoRefresh || false;
        return new Promise(function(resolve, reject) {
          // Driver read-only points log: never load chat threads (would overwrite the log UI)
          if (window.ARE_DRIVER_POINTS_LOG && (parseInt(getUserTypeId(), 10) || 0) === 5) {
            resolve([]);
            return;
          }
          if (window.ARE_DRIVER_POINTS_LOG_ACTIVE) {
            resolve([]);
            return;
          }
          if (!currentClientId) {
            if (!checkLogin()) {
              reject('Not logged in');
              return;
            }
          }

          // Get user_type_id for API request
          let userTypeId = parseInt(getUserTypeId()) || 0;
          
          // Check if admin user needs to select category first
          if (userTypeId === 1 && adminSelectedJobId === null) {
            // Check sessionStorage for saved selection
            const savedJobId = sessionStorage.getItem('adminSelectedJobId');
            if (!savedJobId) {
              // Show category selection modal instead of loading conversations
              if (typeof fetchCategoriesAndShowModal === 'function') {
                fetchCategoriesAndShowModal();
              }
              reject(getTranslatedText('admin_must_select_category_first', 'Admin must select category first'));
              return;
            } else {
              // Use saved category ('all' or number)
              adminSelectedJobId = (savedJobId === 'all') ? 'all' : parseInt(savedJobId);
            }
          }

          // console.log('Loading conversations for client_id:', currentClientId, isAutoRefresh ? '(auto-refresh)' : '');
          
          // List-first API (v3): sidebar = last message per thread; optional second request merges full thread for open chat
          const apiUrl = API_BASE + 'conversation_fetch_list_api_v3.php';
          let apiData = {};

          if (userTypeId === 3) {
            apiData = {
              client_id: currentClientId,
              user_type_id: userTypeId
            };
          } else {
            apiData = {
              user_id: currentClientId,
              user_type_id: userTypeId
            };
            if (userTypeId === 1 && adminSelectedJobId !== null && adminSelectedJobId !== 'all') {
              apiData.user_type_id = 2;
              apiData.job_id = adminSelectedJobId;
            }
            var listFilter = (typeof window.chatListFilter !== 'undefined') ? window.chatListFilter : 'current';
            if (listFilter === 'fav') {
              apiData.is_favorite = 1;
            } else if (listFilter === 'blocked') {
              apiData.is_blocked = 1;
            } else {
              // Current: only non-favorite threads (favorites live under Fav tab)
              apiData.is_favorite = 0;
            }
          }

          let openThreadId = '';
          if (currentConversationId) {
            openThreadId = String(currentConversationId);
          } else {
            try {
              var _usp = new URLSearchParams(window.location.search);
              var _cid = _usp.get('conversation_id');
              if (_cid) openThreadId = String(_cid);
            } catch (e) {}
          }

          const listAjaxOpts = { url: apiUrl, type: 'POST', data: apiData, dataType: 'json' };

          function handleLoadConversationsSuccess(data) {
              // console.log('Conversations loaded:', data);
              // console.log('Number of conversations:', data ? data.length : 0);

              // Handle different response formats from different APIs
              let newConversations = [];
              if (data && typeof data === 'object') {
                if (Array.isArray(data)) {
                  // Direct array response (client API)
                  newConversations = data;
                } else if (data.conversations && Array.isArray(data.conversations)) {
                  // v2 API returns { conversations: [...] }
                  newConversations = data.conversations;
                } else if (data.data && Array.isArray(data.data)) {
                  // Object with data property
                  newConversations = data.data;
                } else if (data.status === 'error') {
                  if (data.is_blocked == 1) {
                    window.chatUserIsBlocked = true;
                    try {
                      var u = JSON.parse(localStorage.getItem('user_data') || '{}');
                      u.is_blocked = 1;
                      localStorage.setItem('user_data', JSON.stringify(u));
                    } catch (e) {}
                    $('#chatBlockedOverlay').css('display', 'flex');
                    $('#mobileSidebarToggle').hide();
                    $('#sidebarBackdrop').hide();
                    $('.container').hide();
                  } else {
                    $('#conversationsList').html('<div class="no-conversations">Error: ' + (data.message || 'Unknown error') + '</div>');
                  }
                  reject(data.message);
                  return;
                } else {
                  newConversations = [];
                }
              } else {
                newConversations = [];
              }

              // Create snapshot of new data
              const newSnapshot = createConversationSnapshot(newConversations);
              
              // Check if there are new messages (only for auto-refresh)
              const hasNew = hasNewMessages(newSnapshot);
              
              // Also check if currently open conversation has message changes (e.g., client_order approved -> show Choose payment method)
              let hasOpenConversationChanges = false;
              if (isAutoRefresh && currentConversationId) {
                const openConv = newConversations.find(c => c.conversation_id == currentConversationId);
                const oldOpenConv = conversations.find(c => c.conversation_id == currentConversationId);
                if (openConv && oldOpenConv && openConv.replies && oldOpenConv.replies) {
                  openConv.replies.forEach(function(newReply) {
                    const oldReply = oldOpenConv.replies.find(r => String(r.id) === String(newReply.id));
                    if (oldReply) {
                      if (String(oldReply.message_type || '') !== String(newReply.message_type || '') ||
                          String(oldReply.order_status || '') !== String(newReply.order_status || '') ||
                          (oldReply.message || '') !== (newReply.message || '') ||
                          (oldReply.reject_reason || '') !== (newReply.reject_reason || '')) {
                        hasOpenConversationChanges = true;
                      }
                      // Detect client_order approved: message JSON gained order_id
                      if (!hasOpenConversationChanges && (oldReply.message_type === 'client_order' || (oldReply.message && String(oldReply.message).trim().startsWith('{')))) {
                        try {
                          const oldMsg = typeof oldReply.message === 'string' ? JSON.parse(oldReply.message) : (oldReply.message || {});
                          const newMsg = typeof newReply.message === 'string' ? JSON.parse(newReply.message) : (newReply.message || {});
                          const oldHasOrderId = !!(oldMsg && (oldMsg.order_id || oldMsg.order_id === 0));
                          const newHasOrderId = !!(newMsg && (newMsg.order_id || newMsg.order_id === 0));
                          if (!oldHasOrderId && newHasOrderId) hasOpenConversationChanges = true;
                        } catch (e) {}
                      }
                    }
                  });
                }
              }
              
              if (isAutoRefresh && !hasNew && !hasOpenConversationChanges) {
                // console.log('No new messages from others, skipping UI update');
                // Still update the snapshot to track current state
                conversationStateSnapshot = newSnapshot;
                // Update top-level unread counters even if UI list didn't re-render
                fetchUnreadCountsForJobs();
                resolve(newConversations);
                return;
              }

              // Note: Notification sound is handled in checkForNewMessages() function
              // to ensure proper logic for when user is outside active conversation

              // Store current conversation ID before updating (if one is open)
              const currentlyOpenConversationId = currentConversationId;
              
              // Get user_type_id to check if we should filter welcome messages
              const userTypeId = parseInt(getUserTypeId()) || 0;
              
              // Filter out conversations that only contain the welcome message (skip for clients - user_type_id = 3)
              if (userTypeId !== 3) {
                const welcomeMessage = 'مرحبا بك، كيف يمكنني مساعدتك؟';
                const welcomeMessageAlt = 'مرحبا بك كيف يمكنني مساعدتك ؟'; // Alternative without comma
                newConversations = newConversations.filter(function(conv) {
                  // If conversation has no replies, keep it
                  if (!conv.replies || conv.replies.length === 0) {
                    return true;
                  }
                  
                  // Check if all replies are only the welcome message
                  const hasOnlyWelcomeMessage = conv.replies.every(function(reply) {
                    if (reply.message_type && reply.message_type !== 'text') {
                      return false; // Has non-text messages, keep conversation
                    }
                    const message = (reply.message || '').trim();
                    return message === welcomeMessage || message === welcomeMessageAlt;
                  });
                  
                  // Exclude if only welcome message
                  return !hasOnlyWelcomeMessage;
                });
              }
              
              // Update conversations
              conversations = newConversations;
              // Store all conversations for search filtering
              allConversations = newConversations;
              
              // Re-apply search filter if there's an active search (only for non-user_type_id=3)
              if (userTypeId !== 3) {
                const searchTerm = $('#conversationSearchInput').val();
                if (searchTerm && searchTerm.trim() !== '') {
                  filterConversations(searchTerm);
                }
              }
              
              // Update snapshot
              conversationStateSnapshot = newSnapshot;

              // Log category names from API
              if (conversations && conversations.length > 0) {
                // console.log('Category names from API:', conversations.map(c => ({
                //   category_name: c.category_name,
                //   job_id: c.job_id
                // })));
              }

              // Pre-translate category names immediately (before rendering)
              if (conversations && conversations.length > 0) {
                // Ensure language is detected immediately
                const currentLang = getCurrentLangInstant();
                // console.log('Pre-translating categories with language:', currentLang);

                // Pre-translate all category names
                conversations.forEach(function(conv) {
                  if (conv.category_name) {
                    conv._translatedName = getCategoryName(conv.category_name);
                  }
                });
              }

              // Update conversation list (badges for ALL conversations)
              // This updates badges for all conversations, not just the active one
              renderConversations();

              // Check if conversation_id is in URL
              const urlParams = new URLSearchParams(window.location.search);
              const conversationId = urlParams.get('conversation_id');
              const categoryId = urlParams.get('category_id');
              
              // Preserve current selection if it exists (for auto-refresh)
              const preserveSelection = currentlyOpenConversationId && !conversationId && !categoryId;
              
              if (conversationId) {
                // Mark that a conversation is selected (prevents sidebar from auto-reopening)
                window.conversationSelected = true;
                // Find and select conversation by conversation_id
                const conv = conversations.find(c => c.conversation_id == conversationId);
                if (conv) {
                  selectConversation(conv.conversation_id);
                }
              } else if (categoryId) {
                // Mark that a conversation is selected (prevents sidebar from auto-reopening)
                window.conversationSelected = true;
                // Fallback: Check if category_id is in URL (for backward compatibility)
                const conv = conversations.find(c => c.job_id == categoryId);
                if (conv) {
                  selectConversation(conv.conversation_id);
                }
              } else if (preserveSelection) {
                // Preserve the currently selected conversation (for auto-refresh)
                // Update the open conversation with new messages from API
                const conv = conversations.find(c => c.conversation_id == currentlyOpenConversationId);
                if (conv) {
                  // Only update messages if conversation is already open (avoid double update)
                  // Just update the messages without re-selecting to prevent double render
                  if (currentConversationId == currentlyOpenConversationId) {
                    // Conversation is already open, just update messages (preserve scroll)
                    renderMessages(conv.replies || [], conv);
                  } else {
                    // Conversation not open, select it
                    selectConversation(currentlyOpenConversationId, false);
                  }
                } else if (conversations && conversations.length > 0) {
                  // If current selection no longer exists, don't auto-select - show "Select a conversation" message
                  // User must manually select a conversation
                  $('#selectedCategoryName').text(getTranslatedText('select_a_conversation', 'Select a conversation'));
                  $('#selectedCategorySubtitle').text('');
                  $('#selectedCategoryImage').attr('src', 'assets/images/logo.png');
                  $('#messagesContainer').hide();
                  $('#chatBoxTray').hide();
                  $('#noConversationSelected').show();
                  currentConversationId = null;
                }
              } else if (conversations && conversations.length > 0 && !isAutoRefresh) {
                // Don't auto-select the first conversation - user must manually select a conversation
                // Reset to default state - show "Select a conversation" message
                $('#selectedCategoryName').text(getTranslatedText('select_a_conversation', 'Select a conversation'));
                $('#selectedCategorySubtitle').text('');
                $('#selectedCategoryImage').attr('src', 'assets/images/logo.png');
                $('#messagesContainer').hide();
                $('#chatBoxTray').hide();
                $('#noConversationSelected').show();
                currentConversationId = null;
              }

              // After list and selection logic, refresh unread counters for filters
              fetchUnreadCountsForJobs();

              resolve(conversations);
            }

          function convListAjaxError(xhr, status, error) {
              let errorMsg = 'Error loading conversations';
              try {
                const response = JSON.parse(xhr.responseText || '{}');
                if (response.is_blocked == 1) {
                  window.chatUserIsBlocked = true;
                  try {
                    var u = JSON.parse(localStorage.getItem('user_data') || '{}');
                    u.is_blocked = 1;
                    localStorage.setItem('user_data', JSON.stringify(u));
                  } catch (e) {}
                  $('#chatBlockedOverlay').css('display', 'flex');
                  $('#mobileSidebarToggle').hide();
                  $('#sidebarBackdrop').hide();
                  $('.container').hide();
                  reject('blocked');
                  return;
                }
                if (response.message) errorMsg = response.message;
              } catch (e) {
                errorMsg = xhr.responseText || error;
              }
              $('#conversationsList').html('<div class="no-conversations">' + errorMsg + '</div>');
              reject(error);
          }

          if (openThreadId) {
            $.when($.ajax(listAjaxOpts), $.ajax($.extend({}, listAjaxOpts, { data: Object.assign({}, apiData, { conversation_id: openThreadId }) })))
              .done(function (a, b) {
                var merged = mergeV3FullThreadIntoList(normalizeConversationsResponse(a[0]), b[0]);
                handleLoadConversationsSuccess({ conversations: merged });
              })
              .fail(convListAjaxError);
          } else {
            $.ajax($.extend({}, listAjaxOpts, { success: handleLoadConversationsSuccess, error: convListAjaxError }));
          }
        });
      }

      // Format date and time for display
      function formatLastMessageTime(createdAt) {
        if (!createdAt) return '';

        const date = new Date(createdAt);
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        const messageDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());

        const hours = date.getHours();
        const minutes = date.getMinutes();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        const hours12 = hours % 12 || 12;
        const timeStr = `${hours12}:${minutes.toString().padStart(2, '0')} ${ampm}`;

        // Always show date with time in format: YYYY-MM-DD HH:MM AM/PM
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day} ${timeStr}`;
      }

      // Update individual conversation item (for smooth incremental updates)
      function updateConversationItem($item, conv) {
        if (!$item || !conv || $item.length === 0) return;
        
        const categoryId = conv.job_id;
        const currentUserTypeId = parseInt(getUserTypeId()) || 0;
        const currentLangForList = getCurrentLangInstant();
        const clientId = parseInt(currentClientId) || 0;
        
        // Get last message preview
        const lastReply = conv.replies && conv.replies.length > 0 ? conv.replies[conv.replies.length - 1] : null;
        let lastMessagePreview = getTranslation('no_messages', currentLangForList);
        
        if (lastReply) {
          // First check if it's a client_order by content (in case message_type is not set correctly in DB)
          let isClientOrder = false;
          if (lastReply.message && lastReply.message.trim().startsWith('{')) {
            try {
              const testParse = JSON.parse(lastReply.message);
              // If it has products, total, order_date but no order_id, it's likely a client_order
              if (testParse.products && Array.isArray(testParse.products) && testParse.total && testParse.order_date && !testParse.order_id && testParse.client_id) {
                isClientOrder = true;
              }
            } catch (e) {
              // Not valid JSON, ignore
            }
          }
          
          if (lastReply.message_type === 'order') {
            lastMessagePreview = getTranslation('order', currentLangForList) || 'Order';
          } else if (lastReply.message_type === 'client_order' || isClientOrder) {
            lastMessagePreview = getTranslation('new_request', currentLangForList) || 'New Request';
          } else if (lastReply.message_type === 'product') {
            lastMessagePreview = getTranslation('product', currentLangForList) || 'Product';
          } else if (lastReply.message_type === 'image') {
            lastMessagePreview = getTranslation('image', currentLangForList) || 'Image';
          } else if (lastReply.message_type === 'voice') {
            lastMessagePreview = getTranslation('voice_message', currentLangForList) || 'Voice message';
          } else {
            // Regular text message
            lastMessagePreview = lastReply.message || getTranslation('no_messages', currentLangForList);
            if (lastMessagePreview.length > 30) {
              lastMessagePreview = lastMessagePreview.substring(0, 30) + '...';
            }
          }
        }
        
        // Update last message time
        let lastMessageTime = '';
        if (lastReply && lastReply.created_at) {
          try {
            const date = new Date(lastReply.created_at);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);
            const diffHours = Math.floor(diffMs / 3600000);
            const diffDays = Math.floor(diffMs / 86400000);
            
            if (diffMins < 1) {
              lastMessageTime = 'Just now';
            } else if (diffMins < 60) {
              lastMessageTime = diffMins + 'm ago';
            } else if (diffHours < 24) {
              lastMessageTime = diffHours + 'h ago';
            } else if (diffDays < 7) {
              lastMessageTime = diffDays + 'd ago';
            } else {
              const month = date.getMonth() + 1;
              const day = date.getDate();
              lastMessageTime = `${month}/${day}`;
            }
          } catch (e) {
            lastMessageTime = '';
          }
        }
        
        // Calculate unread count
        let unreadCount = 0;
        if (conv.replies && Array.isArray(conv.replies)) {
          unreadCount = conv.replies.filter(function(reply) {
            const replySenderId = parseInt(reply.sender_id) || 0;
            const senderUserTypeId = parseInt(reply.sender_user_type_id) || 0;
            const isUnread = (reply.is_read == 0 || reply.is_read === '0' || reply.is_read === 0);
            const isNotFromCurrentUser = replySenderId !== clientId;
            
            if (!isUnread || !isNotFromCurrentUser) return false;
            
            if (currentUserTypeId === 3) {
              return senderUserTypeId === 1 || senderUserTypeId === 2;
            } else if (currentUserTypeId === 1 || currentUserTypeId === 2) {
              return senderUserTypeId === 3;
            }
            return false;
          }).length;
        }
        
        // Update DOM elements smoothly
        const $text = $item.find('.text');
        const $badge = $item.find('.conversation-badge');
        const $time = $item.find('.time');
        
        if ($text.length) {
          if (currentUserTypeId === 1 || currentUserTypeId === 2) {
            const catLbl = typeof getStaffConversationCategoryLabel === 'function' ? getStaffConversationCategoryLabel(conv) : '';
            let $catLine = $text.find('.conversation-category-label');
            if (catLbl) {
              if (!$catLine.length) {
                $text.find('h6').first().after($('<p class="conversation-category-label"></p>'));
                $catLine = $text.find('.conversation-category-label');
              }
              $catLine.text(catLbl).show();
            } else {
              $catLine.remove();
            }
          } else {
            $text.find('.conversation-category-label').remove();
          }
          $text.find('p.text-muted').text(lastMessagePreview);
        }
        if ($time.length) {
          $time.text(lastMessageTime);
        }
        
        // Update badge
        if (unreadCount > 0) {
          if ($badge.length) {
            $badge.text(unreadCount > 99 ? '99+' : unreadCount).show();
          } else {
            $item.append(`<span class="conversation-badge">${unreadCount > 99 ? '99+' : unreadCount}</span>`);
          }
        } else {
          $badge.remove();
        }
      }

      // Render conversations list
      function renderConversations() {
        // console.log('Rendering conversations, count:', conversations.length);
        
        // Get user_type_id to check if we should filter welcome messages
        const userTypeId = parseInt(getUserTypeId()) || 0;
        
        // Filter out conversations that only contain the welcome message (skip for clients - user_type_id = 3)
        let filteredConversations = conversations;
        if (userTypeId !== 3) {
          const welcomeMessage = 'مرحبا بك، كيف يمكنني مساعدتك؟';
          const welcomeMessageAlt = 'مرحبا بك كيف يمكنني مساعدتك ؟'; // Alternative without comma
          filteredConversations = conversations.filter(function(conv) {
            // If conversation has no replies, keep it
            if (!conv.replies || conv.replies.length === 0) {
              return true;
            }
            
            // Check if all replies are only the welcome message
            const hasOnlyWelcomeMessage = conv.replies.every(function(reply) {
              if (reply.message_type && reply.message_type !== 'text') {
                return false; // Has non-text messages, keep conversation
              }
              const message = (reply.message || '').trim();
              return message === welcomeMessage || message === welcomeMessageAlt;
            });
            
            // Exclude if only welcome message
            return !hasOnlyWelcomeMessage;
          });
        }

        // For admin/user in "current" list: hide favorite and blocked conversations from the current list only
        const listFilterForRender = (typeof window.chatListFilter !== 'undefined') ? window.chatListFilter : 'current';
        if ((userTypeId === 1 || userTypeId === 2) && listFilterForRender === 'current' && Array.isArray(filteredConversations)) {
          filteredConversations = filteredConversations.filter(function(conv) {
            const isFav = (conv.is_favorite == 1 || conv.is_favorite === true);
            const isBlocked = (conv.client_is_blocked == 1 || conv.client_is_blocked === true);
            return !isFav && !isBlocked;
          });
        }
        if ((userTypeId === 1 || userTypeId === 2) && listFilterForRender === 'fav' && Array.isArray(filteredConversations)) {
          filteredConversations = filteredConversations.filter(function(conv) {
            return (conv.is_favorite == 1 || conv.is_favorite === true);
          });
        }

        let totalUnreadForFilter = 0;
        let html = '';
        if (!filteredConversations || filteredConversations.length === 0) {
          var noConvText = (typeof getTranslatedText === 'function' ? getTranslatedText('no_conversations_found', 'No conversations found. Please start a conversation.') : 'No conversations found. Please start a conversation.');
          html = '<div class="no-conversations">' + noConvText + '</div>';
        } else {
          // Get translation function and language once for all conversations
          const currentLangForList = getCurrentLangInstant();
          
          // Message type translations (fallback if TranslationSystem doesn't have them)
          const messageTypeTranslations = {
            'en': {
              'voice_message': 'Voice message',
              'image': 'Image',
              'video': 'Video',
              'file': 'File',
              'location': 'Location',
              'product': 'Product',
              'order': 'Order',
              'new_request': 'New Request',
              'message': 'Message',
              'no_messages': 'No messages'
            },
            'ar': {
              'voice_message': 'رسالة صوتية',
              'image': 'صورة',
              'video': 'فيديو',
              'file': 'ملف',
              'location': 'موقع',
              'product': 'منتج',
              'order': 'طلب',
              'new_request': 'طلب جديد',
              'message': 'رسالة',
              'no_messages': 'لا توجد رسائل'
            }
          };
          
          // Enhanced translation function with fallback
          const getTranslation = function(key, lang) {
            // Try TranslationSystem first
            if (window.TranslationSystem && window.TranslationSystem.translate) {
              const translated = window.TranslationSystem.translate(key, lang);
              // If TranslationSystem returned the key unchanged and we have a fallback, use it
              if (translated === key && messageTypeTranslations[lang] && messageTypeTranslations[lang][key]) {
                return messageTypeTranslations[lang][key];
              }
              return translated;
            }
            // Fallback to our translations
            if (messageTypeTranslations[lang] && messageTypeTranslations[lang][key]) {
              return messageTypeTranslations[lang][key];
            }
            // Final fallback: return key
            return key;
          };

          // Get user_type_id once for all conversations
          const currentUserTypeId = parseInt(getUserTypeId()) || 0;

          filteredConversations.forEach(function(conv) {
            const categoryId = conv.job_id;
            
            // For user_type_id = 3, always use category images
            let image;
            if (currentUserTypeId === 3) {
              image = categoryImages[categoryId] || 'assets/images/logo.png';
            } else {
              // Use client image if available, otherwise fallback to category image
              image = conv.client_image || '';
              if (image && !image.startsWith('http') && !image.startsWith('data:') && !image.startsWith('assets/')) {
                image = IMG_BASE + image;
              }
              if (!image) {
                image = categoryImages[categoryId] || 'assets/images/logo.png';
              }
            }

            // Calculate unread message count based on sender type
            // For clients (user_type_id = 3): only count unread messages from admins/users (type 1 or 2)
            // For admins/users (user_type_id = 1 or 2): only count unread messages from clients (type 3)
            let unreadCount = 0;
            
            // Use API's unread_count if available (from v2 API)
            if (conv.unread_count !== undefined && conv.unread_count !== null) {
              unreadCount = parseInt(conv.unread_count) || 0;
            } else if (conv.replies && Array.isArray(conv.replies)) {
              // Calculate from replies if unread_count not provided (client API)
              unreadCount = conv.replies.filter(function(reply) {
                // Ensure proper type comparison (convert to numbers for comparison)
                const replySenderId = parseInt(reply.sender_id) || 0;
                const clientId = parseInt(currentClientId) || 0;
                const senderUserTypeId = parseInt(reply.sender_user_type_id) || 0;
                
                // Must be unread and not from current user
                const isUnread = (reply.is_read == 0 || reply.is_read === '0' || reply.is_read === 0);
                const isNotFromCurrentUser = replySenderId !== clientId;
                
                if (!isUnread || !isNotFromCurrentUser) {
                  return false;
                }
                
                // Filter by sender type based on current user type
                // For clients (type 3): only count messages from admins/users (type 1 or 2)
                if (currentUserTypeId === 3) {
                  return senderUserTypeId === 1 || senderUserTypeId === 2;
                }
                // For admins/users (type 1 or 2): only count messages from clients (type 3)
                else if (currentUserTypeId === 1 || currentUserTypeId === 2) {
                  return senderUserTypeId === 3;
                }
                
                return false;
              }).length;
            }

            if (unreadCount > 0) {
              totalUnreadForFilter += unreadCount;
            }

            // Get last message and its type
            const lastReply = conv.replies && conv.replies.length > 0 ?
              conv.replies[conv.replies.length - 1] :
              null;

            let lastMessagePreview = getTranslation('no_messages', currentLangForList);

            if (lastReply) {
              // First check if it's a client_order by content (in case message_type is not set correctly in DB)
              let isClientOrder = false;
              const messageText = lastReply.message || '';
              if (messageText && messageText.trim().startsWith('{')) {
                try {
                  const testParse = JSON.parse(messageText);
                  // If it has products, total, order_date but no order_id, it's likely a client_order
                  if (testParse.products && Array.isArray(testParse.products) && testParse.total && testParse.order_date && !testParse.order_id && testParse.client_id) {
                    isClientOrder = true;
                  }
                } catch (e) {
                  // Not valid JSON, ignore
                }
              }
              
              const messageType = lastReply.message_type || 'text';

              // Determine preview text based on message type
              switch (messageType) {
                case 'image':
                  lastMessagePreview = getTranslation('image', currentLangForList);
                  break;
                case 'video':
                  lastMessagePreview = getTranslation('video', currentLangForList);
                  break;
                case 'voice':
                  lastMessagePreview = getTranslation('voice_message', currentLangForList);
                  break;
                case 'file':
                case 'pdf':
                  lastMessagePreview = getTranslation('file', currentLangForList);
                  break;
                case 'location':
                  lastMessagePreview = getTranslation('location', currentLangForList);
                  break;
                case 'product':
                  lastMessagePreview = getTranslation('product', currentLangForList);
                  break;
                case 'order':
                  lastMessagePreview = getTranslation('order', currentLangForList);
                  break;
                case 'client_order':
                  lastMessagePreview = getTranslation('new_request', currentLangForList) || 'New Request';
                  break;
                case 'text':
                default:
                  // Check if it's a client_order first
                  if (isClientOrder) {
                    lastMessagePreview = getTranslation('new_request', currentLangForList) || 'New Request';
                  } else if (messageText) {
                    // Try to parse if it's JSON (for product/order messages that might be stored as text)
                    try {
                      const parsed = JSON.parse(messageText);
                      if (parsed.order_id || parsed.id) {
                        // It's a product or order stored as text
                        lastMessagePreview = parsed.order_id ? getTranslation('order', currentLangForList) : getTranslation('product', currentLangForList);
                      } else {
                        // Regular text message
                        lastMessagePreview = messageText.length > 30 ?
                          messageText.substring(0, 30) + '...' :
                          messageText;
                      }
                    } catch (e) {
                      // Not JSON, show as regular text
                      lastMessagePreview = messageText.length > 30 ?
                        messageText.substring(0, 30) + '...' :
                        messageText;
                    }
                  } else {
                    lastMessagePreview = getTranslation('message', currentLangForList);
                  }
                  break;
              }
            }

            const lastMessageTime = lastReply && lastReply.created_at ?
              formatLastMessageTime(lastReply.created_at) :
              '';

            // Get user_type_id for conditional display
            const userTypeId = parseInt(getUserTypeId()) || 0;

            // Conditional display name: use client_name when user_type_id === 2 OR admin with selected category, otherwise use category_name
            let displayName;
            const isAdminWithCategory = (userTypeId === 1 && adminSelectedJobId !== null && adminSelectedJobId !== undefined);
            if (userTypeId === 2 || isAdminWithCategory) {
              displayName = conv.client_name || '';
            } else {
              // Get category name with translation (instant) - use pre-translated if available
              displayName = conv._translatedName || getCategoryName(conv.category_name);
            }

            const currentLangForCategory = getCurrentLangInstant();
            const isRTLForCategory = currentLangForCategory === 'ar';

            // Badge HTML - show only if there are unread messages
            const badgeHtml = unreadCount > 0 ? 
              `<span class="conversation-badge" data-unread-count="${unreadCount}">${unreadCount > 99 ? '99+' : unreadCount}</span>` : 
              '';

            // Get client points balance (only show for admin/user, not for clients)
            let pointsHtml = '';
            const pointsBalanceNum = getConversationClientPoints(conv);
            if ((userTypeId === 1 || userTypeId === 2) && pointsBalanceNum !== null) {
              const pointsBalance = pointsBalanceNum;
              const pointsLabel = getTranslatedText('points', 'Points');
              // If translation returns the key itself (with underscore), use fallback
              const finalPointsLabel = (pointsLabel === 'points' || pointsLabel.indexOf('_') !== -1) 
                ? (getCurrentLangInstant() === 'ar' ? 'النقاط' : 'Points')
                : pointsLabel;
              pointsHtml = `<span class="chat-list-points-chip">${finalPointsLabel}: ${pointsBalance}</span>`;
            }

            // Favorite star and blocked badge (admin/user only)
            let favStarHtml = '';
            let blockedBadgeHtml = '';
            let unblockBtnHtml = '';
            const clientId = conv.client_id ? parseInt(conv.client_id) : 0;
            const isBlocked = (conv.client_is_blocked == 1 || conv.client_is_blocked === true);
            const blockReason = (conv.block_reason || '').trim();
            const listFilter = (typeof window.chatListFilter !== 'undefined') ? window.chatListFilter : 'current';
            if (userTypeId === 1 || userTypeId === 2) {
              // Favorites tab: always show filled star (these rows are favorites); click removes fav and switches to Current.
              let isFavForStar = (conv.is_favorite == 1 || conv.is_favorite === true);
              if (listFilter === 'fav') {
                isFavForStar = true;
              }
              const starIcon = isFavForStar ? 'star' : 'star_border';
              let starTitle;
              if (listFilter === 'fav') {
                starTitle = (window.getTranslatedText ? getTranslatedText('move_to_current', 'Move to current') : 'Move to current');
              } else if (isFavForStar) {
                starTitle = (window.getTranslatedText ? getTranslatedText('remove_from_favorites', 'Remove from favorites') : 'Remove from favorites');
              } else {
                starTitle = (window.getTranslatedText ? getTranslatedText('add_to_favourites', 'Add to favorites') : 'Add to favorites');
              }
              favStarHtml = `<span class="chat-fav-star" data-conversation-id="${conv.conversation_id}" data-favorite="${isFavForStar ? 1 : 0}" title="${starTitle}" style="cursor: pointer; margin-left: 4px; color: ${isFavForStar ? '#ff9800' : '#999'};"><i class="material-icons" style="font-size: 18px;">${starIcon}</i></span>`;
              if (isBlocked) {
                const blockedLabel = (window.getTranslatedText ? getTranslatedText('blocked_label', 'Blocked') : 'Blocked');
                blockedBadgeHtml = `<span class="chat-blocked-badge" style="display: inline-block; padding: 2px 6px; background: #d32f2f; color: #fff; border-radius: 10px; font-size: 10px; margin-top: 2px;">${blockedLabel}${blockReason ? ' (' + blockReason + ')' : ''}</span>`;
                if (userTypeId === 1 && listFilter === 'blocked') {
                  const unblockLabel = (window.getTranslatedText ? getTranslatedText('unblock', 'Unblock') : 'Unblock');
                  unblockBtnHtml = `<button type="button" class="chat-unblock-btn btn btn-sm" data-client-id="${clientId}" style="margin-top: 4px; padding: 2px 8px; font-size: 11px; background: #4caf50; color: #fff; border: none; border-radius: 8px; cursor: pointer;">${unblockLabel}</button>`;
                }
              }
            }

            let staffCategoryLineHtml = '';
            if (currentUserTypeId === 1 || currentUserTypeId === 2) {
              const catLbl = getStaffConversationCategoryLabel(conv);
              if (catLbl) {
                staffCategoryLineHtml = '<p class="conversation-category-label">' + catLbl + '</p>';
              }
            }

            html += `
                        <div class="friend-drawer friend-drawer--onhover" data-conversation-id="${conv.conversation_id}" data-category-id="${categoryId}" data-client-id="${clientId}">
                            <img class="profile-image" src="${image}" alt="${displayName}">
                            ${badgeHtml}
                            <div class="text">
                                <h6>${displayName} ${favStarHtml}</h6>
                                ${staffCategoryLineHtml}
                                <p class="text-muted">${lastMessagePreview}</p>
                                ${pointsHtml}
                                ${blockedBadgeHtml}
                                ${unblockBtnHtml}
                            </div>
                            <span class="time text-muted small">${lastMessageTime}</span>
                        </div>
                    `;
          });
        }

        // Update global unread totals for the active filter, then refresh badges
        const activeFilter = (typeof window.chatListFilter !== 'undefined') ? window.chatListFilter : 'current';
        if (activeFilter === 'fav') {
          unreadFavTotal = totalUnreadForFilter;
        } else if (activeFilter === 'current') {
          unreadCurrentTotal = totalUnreadForFilter;
        }
        updateChatFilterBadges();
        $('#conversationsList').html(html);

        // Attach click handlers
        $('.friend-drawer--onhover').on('click', function(e) {
          if ($(e.target).closest('.chat-fav-star, .chat-unblock-btn').length) return;
          const conversationId = $(this).attr('data-conversation-id');
          const url = new URL(window.location.href);
          url.searchParams.set('conversation_id', conversationId);
          // إبقاء الفلتر الحالي (الحالية / المفضلة / المحظورين) في الرابط ليبقى عند فتح المحادثة
          var listFilter = (typeof window.chatListFilter !== 'undefined') ? window.chatListFilter : 'current';
          url.searchParams.set('list_filter', listFilter);
          window.location.href = url.toString();
        });

        // Favorite star: toggle is_favorite via API
        $('#conversationsList').off('click', '.chat-fav-star').on('click', '.chat-fav-star', function(e) {
          e.preventDefault();
          e.stopPropagation();
          const $star = $(this);
          const conversationId = $star.attr('data-conversation-id');
          const currentFav = parseInt($star.attr('data-favorite'), 10) || 0;
          const newFav = (currentFav === 1) ? 0 : 1;
          if (!conversationId) return;
          $.ajax({
            url: API_BASE + 'conversation_favorite_api.php',
            type: 'POST',
            data: { conversation_id: conversationId, favorite: newFav },
            dataType: 'json'
          })
            .done(function(res) {
              if (res && res.status === 'success') {
                const cid = String(conversationId);
                function patchFavorite(arr) {
                  if (!Array.isArray(arr)) return;
                  for (let i = 0; i < arr.length; i++) {
                    if (String(arr[i].conversation_id) === cid) {
                      arr[i].is_favorite = newFav;
                      break;
                    }
                  }
                }
                patchFavorite(conversations);
                patchFavorite(allConversations);
                const wasFavTab = (typeof window.chatListFilter !== 'undefined' && window.chatListFilter === 'fav');
                if (wasFavTab && newFav === 0) {
                  window.chatListFilter = 'current';
                  try {
                    var u = new URL(window.location.href);
                    u.searchParams.set('list_filter', 'current');
                    window.history.replaceState({}, '', u.toString());
                  } catch (err) {}
                  $('.chat-filter-btn').removeClass('active').css({ background: '#fff', color: '#333', borderColor: '#ddd' });
                  $('.chat-filter-btn[data-filter="current"]').addClass('active').css({ background: '#008080', color: '#fff', borderColor: '#008080' });
                  if (typeof loadConversations === 'function') {
                    loadConversations();
                  } else {
                    renderConversations();
                  }
                } else {
                  renderConversations();
                }
              }
            })
            .fail(function() {
              if (window.showToast) {
                showToast((typeof getTranslatedText === 'function' ? getTranslatedText('favorite_update_failed', 'Could not update favorite.') : 'Could not update favorite.'), 'error');
              }
            });
        });

        // Unblock button: only admin (user_type_id 1)
        $('#conversationsList').off('click', '.chat-unblock-btn').on('click', '.chat-unblock-btn', function(e) {
          e.preventDefault();
          e.stopPropagation();
          const clientId = $(this).data('client-id');
          if (!clientId) return;
          const byId = getUserId();
          if (!byId) return;
          const $btn = $(this).prop('disabled', true);
          $.post(API_BASE + 'users_blocked_api.php', { user_id: clientId, block: 0, by: byId })
            .done(function(res) {
              if (res && res.status === 'success') {
                loadConversations();
              } else {
                // عرض الرسالة باللغة الحالية: فقط المسؤول يمكنه فك حظر العميل
                const msg = (window.getTranslatedText ? getTranslatedText('only_admin_can_unblock', 'Only admin can unblock.') : (res && res.message) || 'Only admin can unblock.');
                if (window.showToast) showToast(msg, 'error');
                $btn.prop('disabled', false);
              }
            })
            .fail(function() {
              $btn.prop('disabled', false);
            });
        });
        
        // Scroll to active conversation if one is selected
        if (currentConversationId) {
          // Add active class to current conversation
          $(`.friend-drawer--onhover[data-conversation-id="${currentConversationId}"]`).addClass('active');
          // Scroll to it after a short delay to ensure DOM is ready
          setTimeout(function() {
            scrollToActiveConversation();
          }, 100);
        }
      }

      // Scroll to active conversation in the chat list
      function scrollToActiveConversation() {
        const $activeConversation = $('.friend-drawer--onhover.active');
        const $conversationsList = $('#conversationsList');
        
        if ($activeConversation.length && $conversationsList.length) {
          // Get the active conversation element
          const activeElement = $activeConversation[0];
          const listElement = $conversationsList[0];
          
          if (activeElement && listElement) {
            // Calculate scroll position to center the active conversation
            const listRect = listElement.getBoundingClientRect();
            const activeRect = activeElement.getBoundingClientRect();
            
            // Calculate relative position within the scrollable container
            const relativeTop = activeRect.top - listRect.top + listElement.scrollTop;
            const listHeight = listElement.clientHeight;
            const activeHeight = activeElement.offsetHeight;
            
            // Center the active conversation in the viewport
            const scrollPosition = relativeTop - (listHeight / 2) + (activeHeight / 2);
            
            // Smooth scroll to the active conversation
            $conversationsList.animate({
              scrollTop: Math.max(0, scrollPosition)
            }, 300);
          }
        }
      }

      // Filter conversations based on search term
      function filterConversations(searchTerm) {
        const userTypeId = parseInt(getUserTypeId()) || 0;
        
        // Don't filter for user_type_id = 3
        if (userTypeId === 3) {
          conversations = allConversations;
          renderConversations();
          return;
        }
        
        if (!searchTerm || searchTerm.trim() === '') {
          // If search is empty, show all conversations
          conversations = allConversations;
          renderConversations();
          return;
        }

        const term = searchTerm.toLowerCase().trim();

        // Filter conversations based on client name or phone number
        conversations = allConversations.filter(function(conv) {
          // Search in client name
          const clientName = (conv.client_name || '').toLowerCase();
          const matchesName = clientName.includes(term);

          // Search in phone number
          const clientPhone = (conv.client_phone || '').toString().replace(/\s+/g, '');
          const matchesPhone = clientPhone.includes(term.replace(/\s+/g, ''));

          // For user_type_id === 2, also search in category name
          let matchesCategory = false;
          if (userTypeId === 2) {
            const categoryName = (conv.category_name || '').toLowerCase();
            matchesCategory = categoryName.includes(term);
          }

          return matchesName || matchesPhone || matchesCategory;
        });

        renderConversations();
      }

      // Setup search functionality
      function setupSearch() {
        const userTypeId = parseInt(getUserTypeId()) || 0;
        
        // Hide search for user_type_id = 3
        if (userTypeId === 3) {
          $('#conversationSearchContainer').hide();
          return;
        }
        
        // Show search for other user types
        $('#conversationSearchContainer').show();
        
        const $searchInput = $('#conversationSearchInput');
        const $clearBtn = $('#clearSearchBtn');

        // Search on input
        $searchInput.on('input', function() {
          const searchTerm = $(this).val();
          filterConversations(searchTerm);
          
          // Show/hide clear button
          if (searchTerm && searchTerm.trim() !== '') {
            $clearBtn.show();
          } else {
            $clearBtn.hide();
          }
        });

        // Clear search
        $clearBtn.on('click', function() {
          $searchInput.val('');
          $clearBtn.hide();
          filterConversations('');
        });

        // Handle Enter key to prevent form submission
        $searchInput.on('keydown', function(e) {
          if (e.key === 'Enter') {
            e.preventDefault();
          }
        });

        // Chat list filter buttons (Current, Fav, Blocked)
        $('#chatListFilterContainer').off('click', '.chat-filter-btn').on('click', '.chat-filter-btn', function() {
          var filter = $(this).data('filter');
          window.chatListFilter = filter;
          $('.chat-filter-btn').removeClass('active').css({ background: '#fff', color: '#333', borderColor: '#ddd' });
          $(this).addClass('active').css({ background: '#008080', color: '#fff', borderColor: '#008080' });
          loadConversations();
        });
      }

      // Initialize search on document ready
      $(document).ready(function() {
        function initChatPage() {
        setupSearch();

        // Header: open client details when clicking image or name
        $('#clientHeaderInfo, #selectedCategoryImage, #selectedCategoryName').on('click', function(e) {
          e.preventDefault();
          if (!currentConversationId) {
            return;
          }
          const imageSrc = currentClientImage || $('#selectedCategoryImage').attr('src') || 'assets/images/logo.png';
          const nameText = (currentClientName || $('#selectedCategoryName').text() || '').trim();
          const phoneText = (currentClientPhone || '').toString().trim();

          $('#clientDetailsImage').attr('src', imageSrc);
          $('#clientDetailsName').text(nameText);
          $('#clientDetailsPhone').text(phoneText);

          $('#clientDetailsModal').css('display', 'flex').addClass('show');
        });

        $('#closeClientDetailsModal').on('click', function() {
          $('#clientDetailsModal').removeClass('show').hide();
        });

        $('#clientDetailsModal').on('click', function(e) {
          if (e.target === this) {
            $('#clientDetailsModal').removeClass('show').hide();
          }
        });

        $('#copyClientPhoneBtn').on('click', function() {
          const phone = ($('#clientDetailsPhone').text() || '').trim();
          if (!phone) {
            return;
          }
          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(phone).catch(function() {});
          } else {
            const tempInput = document.createElement('input');
            tempInput.value = phone;
            document.body.appendChild(tempInput);
            tempInput.select();
            try {
              document.execCommand('copy');
            } catch (e) {}
            document.body.removeChild(tempInput);
          }
        });
        // Hide chat bar for blocked clients (no one can talk to them)
        var ut = parseInt(getUserTypeId()) || 0;
        if (ut === 3) {
          try {
            var userDataStr = localStorage.getItem('user_data');
            if (userDataStr) {
              var ud = JSON.parse(userDataStr);
              if (ud && ud.is_blocked == 1) $('#chatBoxTray').hide();
            }
          } catch (e) {}
        }
        // Initialize notification audio on page load
        initNotificationAudio();
        
        // Check if user is admin and show category selection
        checkAdminAndShowCategorySelection();
        
        // Update switch category button visibility
        updateSwitchCategoryButtonVisibility();
        updateCreateOrderButtonVisibility();

        // Switch category button handler
        $('#switchCategoryBtn').on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          switchCategory();
        });
        
        // Convert user type button handler
        $('#convertUserTypeBtn').on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          const clientId = $(this).data('client-id');
          const clientName = $(this).data('client-name') || '';
          if (clientId) {
            openConvertUserTypeModalChat(clientId, clientName);
          }
        });

        // Block client button and modal
        $('#blockClientBtn').on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          const clientId = $(this).data('client-id');
          const clientName = $(this).data('client-name') || '';
          if (!clientId) return;
          $('#blockClientUserId').val(clientId);
          $('#blockClientNameLabel').text((getTranslatedText('block_client', 'Block client') || 'Block client') + ': ' + clientName);
          $('#blockClientReasonInput').val('');
          $('#blockClientError').hide().text('');
          $('#blockClientModal').addClass('show').css('display', 'flex');
        });
        $('#closeBlockClientModal, #cancelBlockClientBtn').on('click', function() {
          $('#blockClientModal').removeClass('show').hide();
        });
        $('#confirmBlockClientBtn').on('click', function() {
          const userId = $('#blockClientUserId').val();
          const reason = ($('#blockClientReasonInput').val() || '').trim();
          const byId = getUserId();
          if (!userId || !byId) {
            $('#blockClientError').text(getTranslatedText('error_fetching_user_data', 'Error') || 'Error').show();
            return;
          }
          const $btn = $(this).prop('disabled', true);
          $.post(API_BASE + 'users_blocked_api.php', { user_id: userId, block: 1, reason: reason, by: byId })
            .done(function(res) {
              if (res && res.status === 'success') {
                $('#blockClientModal').removeClass('show').hide();
                if (typeof showToast === 'function') {
                  showToast(getTranslatedText('blocked', 'Blocked') || 'Client blocked.', 'success');
                }
                loadConversations();
              } else {
                $('#blockClientError').text((res && res.message) || 'Error').show();
              }
            })
            .fail(function() {
              $('#blockClientError').text(getTranslatedText('connection_error', 'Connection error') || 'Connection error').show();
            })
            .always(function() {
              $btn.prop('disabled', false);
            });
        });
        } // end initChatPage

        if (window.chatUserIsBlocked) return;
        if (window.chatUserIsClient && window.chatUserId) {
          $.post(API_BASE + 'users_check_block.php', { id: String(window.chatUserId) })
            .done(function(data) {
              if (data && data.is_blocked == 1) {
                window.chatUserIsBlocked = true;
                try {
                  var u = JSON.parse(localStorage.getItem('user_data') || '{}');
                  u.is_blocked = 1;
                  localStorage.setItem('user_data', JSON.stringify(u));
                } catch (e) {}
                $('#chatBlockedOverlay').css('display', 'flex');
                $('#mobileSidebarToggle').hide();
                $('#sidebarBackdrop').hide();
                $('.container').hide();
                return;
              }
              try {
                var u = JSON.parse(localStorage.getItem('user_data') || '{}');
                u.is_blocked = 0;
                localStorage.setItem('user_data', JSON.stringify(u));
              } catch (e) {}
              initChatPage();
            })
            .fail(function() { initChatPage(); });
          return;
        }
        initChatPage();
      });
      
      // Convert user type functions for chat
      let chatUserTypesList = [];
      let chatConvertCategoriesList = [];
      
      // Fetch user types for chat
      function fetchUserTypesChat() {
        if (chatUserTypesList && chatUserTypesList.length > 0) {
          return $.Deferred().resolve().promise();
        }
        return $.ajax({
          url: API_BASE + 'user_types_fetch_api.php',
          type: 'POST',
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success' && response.data) {
              chatUserTypesList = response.data;
            }
          },
          error: function() {
            console.error('Error fetching user types');
          }
        });
      }
      
      // Fetch categories for job_id selection
      function fetchCategoriesForConvert() {
        if (chatConvertCategoriesList && chatConvertCategoriesList.length > 0) {
          const $select = $('#convertChatJobId');
          const currentLang = getCurrentLangInstant();
          const placeholderText = getTranslatedText('select_category', currentLang === 'ar' ? 'اختر الفئة' : 'Select Category');
          $select.find('option:not(:first)').remove();
          const firstOption = $select.find('option:first');
          if (firstOption.length && firstOption.val() === '') {
            firstOption.text(placeholderText);
          }
          chatConvertCategoriesList.forEach(function(category) {
            const categoryId = parseInt(category.id) || 0;
            const categoryNameFromDB = category.name || '';
            const categoryNameInEnglish = { 1: 'Balloons', 2: 'Events', 3: 'Farms', 4: 'Printing', 5: 'Children', 6: 'Flowers' };
            const categoryNameInArabic = { 1: 'البلالين', 2: 'الحفلات', 3: 'المزارع', 4: 'الطباعة', 5: 'الأطفال', 6: 'الورد' };
            const displayCategoryName = currentLang === 'en'
              ? (categoryNameInEnglish[categoryId] || categoryNameFromDB)
              : (categoryNameInArabic[categoryId] || categoryNameFromDB);
            $select.append('<option value="' + categoryId + '">' + displayCategoryName + '</option>');
          });
          return;
        }
        $.ajax({
          url: API_BASE + 'category_fetch_api.php',
          type: 'POST',
          data: {
            parent_id: 0
          },
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success' && response.data && response.data.length > 0) {
              chatConvertCategoriesList = response.data;
              const $select = $('#convertChatJobId');
              // Keep the first option (placeholder) and add new options
              const currentLang = getCurrentLangInstant();
              const placeholderText = getTranslatedText('select_category', currentLang === 'ar' ? 'اختر الفئة' : 'Select Category');
              $select.find('option:not(:first)').remove();
              
              // Update placeholder text
              const firstOption = $select.find('option:first');
              if (firstOption.length && firstOption.val() === '') {
                firstOption.text(placeholderText);
              }
              
              // Category names mapping
              const categoryNameInEnglish = {
                1: 'Balloons',
                2: 'Events',
                3: 'Farms',
                4: 'Printing',
                5: 'Children',
                6: 'Flowers'
              };
              
              const categoryNameInArabic = {
                1: 'البلالين',
                2: 'الحفلات',
                3: 'المزارع',
                4: 'الطباعة',
                5: 'الأطفال',
                6: 'الورد'
              };
              
              // Use currentLang already declared above
              response.data.forEach(function(category) {
                const categoryId = parseInt(category.id) || 0;
                const categoryNameFromDB = category.name || '';
                
                // Get translated category name based on current language
                let displayCategoryName;
                if (currentLang === 'en') {
                  displayCategoryName = categoryNameInEnglish[categoryId] || categoryNameFromDB;
                } else {
                  displayCategoryName = categoryNameInArabic[categoryId] || categoryNameFromDB;
                }
                
                $select.append('<option value="' + categoryId + '">' + displayCategoryName + '</option>');
              });
            }
          },
          error: function() {
            console.error('Error fetching categories');
          }
        });
      }
      
      // Update convert user type modal translations
      function updateConvertUserTypeModalTranslations() {
        const currentLang = getCurrentLangInstant();
        const t = {
          'en': {
            'convert_user_type': 'Convert User Type',
            'convert_user_type_for': 'Convert user type for',
            'current_type': 'Current Type',
            'new_user_type': 'New User Type',
            'select_user_type': 'Select User Type',
            'select_category': 'Select Category',
            'convert': 'Convert',
            'cancel': 'Cancel',
            'converting': 'Converting...'
          },
          'ar': {
            'convert_user_type': 'تحويل نوع المستخدم',
            'convert_user_type_for': 'تحويل نوع المستخدم لـ',
            'current_type': 'النوع الحالي',
            'new_user_type': 'نوع المستخدم الجديد',
            'select_user_type': 'اختر نوع المستخدم',
            'select_category': 'اختر الفئة',
            'convert': 'تحويل',
            'cancel': 'إلغاء',
            'converting': 'جاري التحويل...'
          }
        };
        const translations = t[currentLang] || t['en'];
        
        // Update modal title
        $('#convertUserTypeModalTitle').text(translations.convert_user_type);
        
        // Update label
        $('#convertUserTypeModal label[data-translate="new_user_type"]').text(translations.new_user_type);
        
        // Update category label
        $('#convertUserTypeModal label[data-translate="select_category"]').text(translations.select_category);
        
        // Update select placeholder for user type
        const $select = $('#convertChatNewTypeId');
        const firstOption = $select.find('option:first');
        if (firstOption.length && firstOption.val() === '') {
          firstOption.text(translations.select_user_type);
        }
        
        // Update select placeholder for category
        const $categorySelect = $('#convertChatJobId');
        const categoryFirstOption = $categorySelect.find('option:first');
        if (categoryFirstOption.length && categoryFirstOption.val() === '') {
          categoryFirstOption.text(translations.select_category);
        }
        
        // Update buttons
        $('#submitConvertChatUserTypeBtn').text(translations.convert);
        $('#cancelConvertChatUserTypeBtn').text(translations.cancel);
      }
      
      // Open convert user type modal in chat
      function openConvertUserTypeModalChat(clientId, clientName) {
        // Update modal translations first
        updateConvertUserTypeModalTranslations();
        const currentLang = getCurrentLangInstant();
        $('#convertChatUserId').val(clientId);
        $('#convertChatCurrentTypeId').val('');
        $('#convertChatNewTypeId').val('');
        $('#convertChatNewTypeId').find('option:not(:first)').remove();
        $('#convertChatJobId').val('');
        $('#convertChatJobId').find('option:not(:first)').remove();
        $('#convertChatCategoryContainer').hide();
        $('#convertChatUserTypeError').hide();
        $('#convertChatUserInfo').html(currentLang === 'ar' ? 'جاري التحميل...' : 'Loading...');
        $('#submitConvertChatUserTypeBtn').prop('disabled', true);
        $('#convertUserTypeModal').show();
        
        // Fetch current user data first
        const formData = new FormData();
        formData.append('user_id', clientId);
        
        $.ajax({
          url: API_BASE + 'user_fetch_api.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function(response) {
            // user_fetch_api.php returns array directly, not wrapped in status/data
            let users = Array.isArray(response) ? response : [];
            if (users.length > 0) {
              const user = users[0];
              const currentTypeId = user.user_type_id || 3;
              const currentTypeName = user.user_type_name || '';
              
              $('#convertChatUserId').val(clientId);
              $('#convertChatCurrentTypeId').val(currentTypeId);
              $('#convertChatUserTypeError').hide();
              
              // Update info text with proper translations
              const currentLang = getCurrentLangInstant();
              const t = {
                'en': {
                  'convert_user_type_for': 'Convert user type for',
                  'current_type': 'Current Type'
                },
                'ar': {
                  'convert_user_type_for': 'تحويل نوع المستخدم لـ',
                  'current_type': 'النوع الحالي'
                }
              };
              const translations = t[currentLang] || t['en'];
              
              const infoText = translations.convert_user_type_for + ': <strong>' + (clientName || user.name || '') + '</strong><br>';
              const currentTypeText = translations.current_type;
              $('#convertChatUserInfo').html(infoText + currentTypeText + ': <strong>' + (currentTypeName || '-') + '</strong>');
              
              // Load user types and populate dropdown
              fetchUserTypesChat().then(function() {
                const $select = $('#convertChatNewTypeId');
                // Keep the first option (placeholder) and add new options
                const placeholderText = getTranslatedText('select_user_type', 'Select User Type');
                $select.find('option:not(:first)').remove();
                
                chatUserTypesList.forEach(function(type) {
                  // Exclude admin (id = 1) and current type
                  if (type.id != 1 && type.id != currentTypeId) {
                    $select.append('<option value="' + type.id + '">' + type.type_name + '</option>');
                  }
                });
                
                // Load categories for job_id selection
                fetchCategoriesForConvert();
                $('#submitConvertChatUserTypeBtn').prop('disabled', false);
              });
              
              // Add change event listener to show/hide category field
              $('#convertChatNewTypeId').off('change').on('change', function() {
                const newTypeId = $(this).val();
                if (newTypeId == 2) {
                  // Show category field when converting to employee (type 2)
                  $('#convertChatCategoryContainer').show();
                } else {
                  // Hide category field for other types
                  $('#convertChatCategoryContainer').hide();
                  $('#convertChatJobId').val('');
                }
              });
              
            } else {
              $('#convertUserTypeModal').hide();
              showToast(getTranslatedText('user_not_found', 'User not found'), 'error');
            }
          },
          error: function(xhr, status, error) {
            console.error('Error fetching user data:', error, xhr.responseText);
            $('#convertUserTypeModal').hide();
            showToast(getTranslatedText('error_fetching_user_data', 'Error fetching user data'), 'error');
          }
        });
      }
      
      // Submit convert user type in chat
      function submitConvertUserTypeChat() {
        const userId = $('#convertChatUserId').val();
        const newTypeId = $('#convertChatNewTypeId').val();
        const jobId = $('#convertChatJobId').val();
        const currentLang = getCurrentLangInstant();
        
        if (!userId || !newTypeId) {
          $('#convertChatUserTypeError').text(currentLang === 'ar' ? 'يرجى اختيار نوع المستخدم' : 'Please select a user type').show();
          return;
        }
        
        // If converting to employee (type 2), job_id is required
        if (newTypeId == 2 && !jobId) {
          const errorMsg = getTranslatedText('please_select_category_employee', currentLang === 'ar' ? 'يرجى اختيار الفئة للمستخدم' : 'Please select a category for the employee');
          $('#convertChatUserTypeError').text(errorMsg).show();
          return;
        }
        
        // Get current user data
        let currentUserData = null;
        try {
          const userDataStr = localStorage.getItem('user_data');
          if (userDataStr) {
            currentUserData = JSON.parse(userDataStr);
          }
        } catch(e) {
          console.error('Error parsing user data:', e);
        }
        
        if (!currentUserData || !currentUserData.id) {
          showToast(currentLang === 'ar' ? 'يرجى تسجيل الدخول' : 'Please login', 'error');
          return;
        }
        
        const formData = new FormData();
        formData.append('current_user_id', currentUserData.id);
        formData.append('user_id', userId);
        formData.append('user_type_id', newTypeId);
        
        // Add job_id if converting to employee (type 2)
        if (newTypeId == 2 && jobId) {
          formData.append('job_id', jobId);
        }
        
        $('#submitConvertChatUserTypeBtn').prop('disabled', true).text(getTranslatedText('converting', 'Converting...'));
        
        $.ajax({
          url: API_BASE + 'user_type_update_api.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success') {
              $('#convertUserTypeModal').hide();
              showToast(getTranslatedText('user_type_updated_successfully', 'User type updated successfully'), 'success');
              // Reload conversations to reflect changes
              loadConversations();
            } else {
              $('#convertChatUserTypeError').text(response.message || getTranslatedText('error_occurred', 'Error occurred')).show();
              $('#submitConvertChatUserTypeBtn').prop('disabled', false).text(getTranslatedText('convert', 'Convert'));
            }
          },
          error: function(xhr, status, error) {
            console.error('Error converting user type:', error);
            let errorMsg = getTranslatedText('error_converting_user_type', 'Error converting user type. Please try again.');
            try {
              const response = JSON.parse(xhr.responseText);
              if (response.message) {
                errorMsg = response.message;
              }
            } catch(e) {
              // Use default error message
            }
            $('#convertChatUserTypeError').text(errorMsg).show();
            $('#submitConvertChatUserTypeBtn').prop('disabled', false).text(getTranslatedText('convert', 'Convert'));
          }
        });
      }
      
      // Event handlers for convert user type modal in chat
      $('#closeConvertUserTypeModal, #cancelConvertChatUserTypeBtn').on('click', function() {
        $('#convertUserTypeModal').hide();
        // Reset form
        $('#convertChatNewTypeId').val('');
        $('#convertChatJobId').val('');
        $('#convertChatCategoryContainer').hide();
        $('#convertChatUserTypeError').hide();
      });
      
      $('#submitConvertChatUserTypeBtn').on('click', function() {
        submitConvertUserTypeChat();
      });
      
      // Initialize: fetch user types on page load
      fetchUserTypesChat();
      
      // Function to check if user is admin and show category selection modal
      function checkAdminAndShowCategorySelection() {
        try {
          const userTypeId = parseInt(getUserTypeId()) || 0;
          
          // If user is admin (user_type_id = 1) and no category is selected yet
          if (userTypeId === 1 && adminSelectedJobId === null) {
            // Check if category was previously selected (from sessionStorage)
            const savedJobId = sessionStorage.getItem('adminSelectedJobId');
            if (savedJobId) {
              adminSelectedJobId = (savedJobId === 'all') ? 'all' : parseInt(savedJobId);
              // Show switch category button
              updateSwitchCategoryButtonVisibility();
              // Load conversations (no job_id when 'all')
              loadConversations();
            } else {
              // Show category selection modal
              fetchCategoriesAndShowModal();
            }
          } else if (userTypeId !== 1) {
            // For non-admin users, load conversations normally
            loadConversations();
          }
        } catch (e) {
          // Fallback: try to load conversations
          loadConversations();
        }
      }
      
      // Function to fetch categories and show selection modal
      function fetchCategoriesAndShowModal() {
        $.ajax({
          url: API_BASE + 'category_fetch_api.php',
          type: 'POST',
          data: {
            parent_id: 0
          },
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success' && response.data && response.data.length > 0) {
              renderCategorySelection(response.data);
              // Show modal immediately after rendering (use setTimeout to ensure DOM is ready)
              setTimeout(function() {
                showCategorySelectionModal();
              }, 0);
            } else {
              alert('No categories available. Please contact administrator.');
            }
          },
          error: function(xhr, status, error) {
            alert('Error loading categories. Please try again.');
          }
        });
      }
      
      // Function to render category selection list
      function renderCategorySelection(categories) {
        const categoryList = $('#categorySelectionList');
        categoryList.empty();
        
        // Get current language
        const currentLang = getCurrentLangInstant();
        const userTypeId = parseInt(getUserTypeId()) || 0;
        
        // Add "All" option first - admin only (same as my-account.php)
        if (userTypeId === 1) {
          const allLabel = currentLang === 'ar' ? 'الكل' : 'All';
          const allIcon = (typeof categoryImages !== 'undefined' && categoryImages['all']) ? categoryImages['all'] : 'assets/images/logo.png';
          const allHtml = `
            <div class="category-selection-item category-selection-item-all" data-category-id="all" data-category-name="${allLabel}">
              <div class="category-selection-icon">
                <img src="${allIcon}" alt="${allLabel}" onerror="this.src='assets/images/logo.png'">
              </div>
              <div class="category-selection-name">${allLabel}</div>
            </div>
          `;
          categoryList.append(allHtml);
        }
        
        // Category names in English (by ID)
        const categoryNameInEnglish = {
          1: 'Balloons',
          2: 'Events',
          3: 'Farms',
          4: 'Printing',
          5: 'Children',
          6: 'Flowers'
        };
        
        // Category names in Arabic (by ID)
        const categoryNameInArabic = {
          1: 'البلالين',
          2: 'الحفلات',
          3: 'المزارع',
          4: 'الطباعة',
          5: 'الأطفال',
          6: 'الورد'
        };
        
        categories.forEach(function(category) {
          const categoryId = parseInt(category.id) || 0;
          const categoryNameFromDB = category.name || '';
          const categoryImage = categoryImages[categoryId] || 'assets/images/logo.png';
          
          // Get translated category name based on current language
          let displayCategoryName;
          if (currentLang === 'en') {
            // Use English name from mapping
            displayCategoryName = categoryNameInEnglish[categoryId] || categoryNameFromDB;
          } else {
            // Use Arabic name from mapping
            displayCategoryName = categoryNameInArabic[categoryId] || categoryNameFromDB;
          }
          
          const categoryHtml = `
            <div class="category-selection-item" data-category-id="${categoryId}" data-category-name="${displayCategoryName}">
              <div class="category-selection-icon">
                <img src="${categoryImage}" alt="${displayCategoryName}">
              </div>
              <div class="category-selection-name">${displayCategoryName}</div>
            </div>
          `;
          
          categoryList.append(categoryHtml);
        });
        
        // Add click handler for category items
        $('.category-selection-item').on('click', function() {
          const categoryIdRaw = $(this).data('category-id');
          const categoryName = $(this).data('category-name') || '';
          const categoryId = (categoryIdRaw === 'all' || categoryIdRaw === '') ? 'all' : (parseInt(categoryIdRaw) || 0);
          
          // Remove previous selection
          $('.category-selection-item').removeClass('selected');
          // Add selection to clicked item
          $(this).addClass('selected');
          
          // Store selected category ('all' or number)
          adminSelectedJobId = categoryId;
          sessionStorage.setItem('adminSelectedJobId', String(categoryId));
          
          // Hide modal
          hideCategorySelectionModal();
          
          // Refresh the page to reload with new category
          window.location.reload();
        });
      }
      
      // Function to show category selection modal
      function showCategorySelectionModal() {
        const $modal = $('#categorySelectionModal');
        if ($modal.length > 0) {
          // Update translations before showing modal
          if (typeof updateCategoryModalTranslations === 'function') {
            updateCategoryModalTranslations();
          }
          // Show modal immediately using direct DOM manipulation for faster display
          const modalElement = $modal[0];
          modalElement.style.display = 'flex';
          modalElement.style.zIndex = '10000';
          $modal.addClass('show');
        }
      }
      
      // Function to hide category selection modal
      function hideCategorySelectionModal() {
        $('#categorySelectionModal').removeClass('show');
        $('#categorySelectionModal').css('display', 'none');
      }

      // Track if we're currently marking a conversation as read to prevent duplicate calls
      let markingAsRead = {};

      // Mark conversation messages as read
      function markConversationAsRead(conversationId) {
        // console.log('markConversationAsRead called with:', {
        //   conversationId: conversationId,
        //   currentClientId: currentClientId,
        //   API_BASE: typeof API_BASE !== 'undefined' ? API_BASE : 'NOT DEFINED',
        //   markingAsRead: typeof markingAsRead !== 'undefined' ? markingAsRead : 'NOT DEFINED'
        // });
        
        if (!conversationId || !currentClientId) {
          console.error('Cannot mark as read - missing conversationId or currentClientId', {
            conversationId: conversationId,
            currentClientId: currentClientId
          });
          return;
        }

        // Ensure markingAsRead is initialized
        if (typeof markingAsRead === 'undefined') {
          markingAsRead = {};
        }

        // Prevent duplicate calls
        if (markingAsRead[conversationId]) {
          // console.log('Already marking conversation as read:', conversationId);
          return;
        }

        markingAsRead[conversationId] = true;
        // console.log('Marking conversation as read:', conversationId, 'for user:', currentClientId);
        // console.log('API URL:', API_BASE + 'conversation_replies_read_api.php');

        $.ajax({
          url: API_BASE + 'conversation_replies_read_api.php',
          type: 'POST',
          data: {
            conversation_id: conversationId,
            user_id: currentClientId
          },
          dataType: 'json',
          success: function(response) {
            // console.log('Mark as read API response:', response);
            if (response.status === 'success') {
              // console.log('Messages marked as read for conversation:', conversationId);
              // Badge already removed optimistically, just reload to sync with server
              // Reload conversations to update badge counts (with delay to ensure DB is updated)
              const savedConversationId = conversationId; // Save for closure
              setTimeout(function() {
                // Clear the marking flag
                delete markingAsRead[savedConversationId];
                
                loadConversations(true).then(function() {
                  // Re-select the conversation after reload to maintain selection
                  // Skip markAsRead since we just marked it
                  if (currentConversationId == savedConversationId) {
                    selectConversation(savedConversationId, true); // Pass true to skip markAsRead
                  }
                }).catch(function(error) {
                  delete markingAsRead[savedConversationId];
                });
              }, 500);
            } else {
              // If API failed, restore by reloading conversations
              delete markingAsRead[conversationId];
              loadConversations(true);
            }
          },
          error: function(xhr, status, error) {
            // Clear the flag on error
            delete markingAsRead[conversationId];
          }
        });
      }

      // Select conversation and load messages
      let isUpdatingConversation = false; // Flag to prevent double updates
      function selectConversation(conversationId, skipMarkAsRead) {
        skipMarkAsRead = skipMarkAsRead || false;
        
        // Prevent double updates
        if (isUpdatingConversation) {
          // console.log('Conversation update already in progress, skipping');
          return;
        }
        
        isUpdatingConversation = true;
        
        if (typeof window._lastChatReplyConvId !== 'undefined' && String(window._lastChatReplyConvId) !== String(conversationId)) {
          clearPendingReply();
        }
        window._lastChatReplyConvId = conversationId;
        currentConversationId = conversationId;
        const conv = conversations.find(c => c.conversation_id == conversationId);

        if (!conv) {
          isUpdatingConversation = false;
          return;
        }

        // Mark that a conversation is selected (prevents sidebar from auto-reopening)
        window.conversationSelected = true;
        
        // Close sidebar on mobile/tablet when conversation is selected
        if ($(window).width() <= 1024) {
          $('#sidebar').removeClass('show');
          $('#sidebarBackdrop').removeClass('show');
        }
        
        // Update UI
        $('.friend-drawer--onhover').removeClass('active');
        const $activeConversation = $(`.friend-drawer--onhover[data-conversation-id="${conversationId}"]`);
        $activeConversation.addClass('active');
        
        // Scroll to active conversation in chat list (with small delay to ensure DOM is updated)
        setTimeout(function() {
          scrollToActiveConversation();
        }, 100);

        const categoryId = conv.job_id;
        const currentUserTypeId = parseInt(getUserTypeId()) || 0;
        
        // For user_type_id = 3, always use category images
        let image;
        if (currentUserTypeId === 3) {
          image = categoryImages[categoryId] || 'assets/images/logo.png';
        } else {
          // Use client image if available, otherwise fallback to category image
          image = conv.client_image || '';
          if (image && !image.startsWith('http') && !image.startsWith('data:') && !image.startsWith('assets/')) {
            image = IMG_BASE + image;
          }
          if (!image) {
            image = categoryImages[categoryId] || 'assets/images/logo.png';
          }
        }
        $('#selectedCategoryImage').attr('src', image);
        currentClientImage = image;
        // Show the image (will be hidden on mobile via CSS)
        if (window.innerWidth > 767) {
          $('#selectedCategoryImage').show();
        } else {
          $('#selectedCategoryImage').hide();
        }

        // Get user_type_id for conditional display
        const userTypeId = currentUserTypeId;

        // Conditional display name: use client_name when user_type_id === 2 OR admin with selected category, otherwise use category_name
        let displayName;
        const isAdminWithCategory = (userTypeId === 1 && adminSelectedJobId !== null && adminSelectedJobId !== undefined);
        if (userTypeId === 2 || isAdminWithCategory) {
          displayName = conv.client_name || '';
        } else {
          displayName = getCategoryName(conv.category_name);
        }

        const currentLangForHeader = getCurrentLangInstant();
        const isRTLForHeader = currentLangForHeader === 'ar';

        if (!displayName || !String(displayName).trim()) {
          displayName = isRTLForHeader ? 'عميل' : 'Client';
        }

        currentClientName = displayName;
        currentClientPhone = conv.client_phone || '';

        $('#selectedCategoryName').text(displayName);
        $('#selectedCategoryName').css({
          'text-align': isRTLForHeader ? 'right' : 'left',
          'direction': isRTLForHeader ? 'rtl' : 'ltr'
        });
        $('#selectedCategorySubtitle').css({
          'text-align': isRTLForHeader ? 'right' : 'left',
          'direction': isRTLForHeader ? 'rtl' : 'ltr'
        });

        // Show/hide convert user type button (only for admin and when client_id exists)
        if (userTypeId === 1 && conv.client_id) {
          $('#convertUserTypeBtn').data('client-id', conv.client_id).data('client-name', conv.client_name || '').css('display', 'inline-flex');
        } else {
          $('#convertUserTypeBtn').hide();
        }

        // Show/hide block client button (admin or user, when client exists and is not already blocked)
        const clientIsBlocked = (conv.client_is_blocked == 1 || conv.client_is_blocked === true);
        if ((userTypeId === 1 || userTypeId === 2) && conv.client_id && !clientIsBlocked) {
          $('#blockClientBtn').data('client-id', conv.client_id).data('client-name', conv.client_name || '').css('display', 'inline-flex');
        } else {
          $('#blockClientBtn').hide();
        }

        // Get active conversation text with fallback translation
        let activeConvText = 'Active conversation';
        if (window.TranslationSystem && window.TranslationSystem.translate) {
          activeConvText = window.TranslationSystem.translate('active_conversation', currentLangForHeader);
          // If TranslationSystem returned the key unchanged, use fallback
          if (activeConvText === 'active_conversation') {
            activeConvText = currentLangForHeader === 'ar' ? 'محادثة نشطة' : 'Active conversation';
          }
        } else {
          // Fallback translation if TranslationSystem not available
          activeConvText = currentLangForHeader === 'ar' ? 'محادثة نشطة' : 'Active conversation';
        }
        $('#selectedCategorySubtitle').text(activeConvText);

        // Load and display messages (clear rendered IDs on conversation switch)
        renderedMessageIds.clear();
        lastRenderedMessageId = null;
        renderMessages(conv.replies || [], conv);

        // Remove badge immediately from UI (optimistic update)
        const badge = $(`.friend-drawer--onhover[data-conversation-id="${conversationId}"] .conversation-badge`);
        if (badge.length) {
          badge.fadeOut(200, function() {
            $(this).remove();
          });
        }

        // Mark messages as read when conversation is opened (only if not skipped)
        // console.log('selectConversation - skipMarkAsRead:', skipMarkAsRead, 'markingAsRead[conversationId]:', markingAsRead[conversationId], 'currentClientId:', currentClientId);
        if (!skipMarkAsRead && !markingAsRead[conversationId]) {
          // console.log('Calling markConversationAsRead for conversation:', conversationId);
          markConversationAsRead(conversationId);
        } else {
          // console.log('Skipping markConversationAsRead - skipMarkAsRead:', skipMarkAsRead, 'or already marking:', markingAsRead[conversationId]);
        }

        // Enable message input and show input bar
        $('#messageInput').prop('disabled', false);
        $('#noConversationSelected').hide();
        // Show messages container with proper display for flexbox
        $('#messagesContainer').show().css({
          'display': 'block',
          'visibility': 'visible',
          'flex': '1 1 0',
          'overflow-y': 'auto',
          'overflow-x': 'hidden',
          'min-height': '0',
          'height': '0'
        });
        
        // Reset update flag
        isUpdatingConversation = false;
        // Show or hide chat tray: hidden if current user is blocked (client) or selected client is blocked (admin/user)
        let showTray = true;
        if (userTypeId === 3) {
          try {
            var ud = JSON.parse(localStorage.getItem('user_data') || '{}');
            if (ud && ud.is_blocked == 1) showTray = false;
          } catch (err) {}
        } else {
          if (conv.client_is_blocked == 1 || conv.client_is_blocked === true) showTray = false;
        }
        if (showTray) {
          $('#chatBoxTray').show().css({
            'display': 'flex',
            'visibility': 'visible',
            'flex-shrink': '0'
          });
        } else {
          $('#chatBoxTray').hide();
          clearPendingReply();
        }

        // Auto-scroll to bottom after a short delay
        setTimeout(function() {
          autoScrollToBottom();
        }, 200);
        
        // Update create order button visibility
        updateCreateOrderButtonVisibility();
      }

      // Check if user is scrolled to bottom (within 100px threshold)
      function isScrolledToBottom() {
        const messagesContainer = document.getElementById('messagesContainer');
        if (!messagesContainer) return true;
        const threshold = 100;
        const scrollTop = messagesContainer.scrollTop;
        const scrollHeight = messagesContainer.scrollHeight;
        const clientHeight = messagesContainer.clientHeight;
        return (scrollHeight - scrollTop - clientHeight) <= threshold;
      }

      // Auto-scroll messages container to bottom
      function autoScrollToBottom() {
        const messagesContainer = document.getElementById('messagesContainer');
        if (!messagesContainer || messagesContainer.style.display === 'none') return;

        // Update background height first
        updateMessagesBackgroundHeight();
        
        // Wait for layout to be complete, then find and scroll to last message
        requestAnimationFrame(function() {
          // Find the last message element
          // Messages are structured as .row.no-gutters containing various message types
          const allMessageRows = messagesContainer.querySelectorAll('.row.no-gutters');
          
          if (allMessageRows.length > 0) {
            // Get the last message row
            const lastMessage = allMessageRows[allMessageRows.length - 1];
            
            // Scroll the last message into view at the bottom of the container
            lastMessage.scrollIntoView({ behavior: 'auto', block: 'end' });
          } else {
            // Fallback: if no message rows found, scroll to bottom using scrollTop
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
          }
        });
      }

      // Function to update messages container background height
      function updateMessagesBackgroundHeight() {
        const messagesContainer = document.getElementById('messagesContainer');
        if (!messagesContainer) return;

        let styleEl = document.getElementById('messages-bg-style');
        if (!styleEl) {
          styleEl = document.createElement('style');
          styleEl.id = 'messages-bg-style';
          document.head.appendChild(styleEl);
        }
        // Collapse ::before so scrollHeight reflects message content only (avoids feedback loop / phantom scroll)
        styleEl.textContent = '#messagesContainer::before { height: 0 !important; min-height: 0 !important; }';
        void messagesContainer.offsetHeight;
        const bgHeight = messagesContainer.scrollHeight;

        styleEl.textContent =
          '#messagesContainer::before { height: ' +
          bgHeight +
          'px !important; min-height: ' +
          bgHeight +
          'px !important; }';
      }

      // Initialize WhatsApp-like custom voice message players
      function initializeVoicePlayers() {
        $('.voice-message-player').each(function() {
          const $player = $(this);
          const voiceId = $player.data('voice-id');
          if (!voiceId) return;

          const $audio = $('#audio_' + voiceId);
          const $btn = $player.find('.voice-player-btn[data-voice-id="' + voiceId + '"]');
          const $progress = $player.find('.voice-player-progress[data-voice-id="' + voiceId + '"]');
          const $waveform = $player.find('.voice-player-waveform[data-voice-id="' + voiceId + '"]');

          if (!$audio.length || !$btn.length) return;

          const audio = $audio[0];

          // Format time helper
          function formatTime(seconds) {
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
          }

          // Update progress
          function updateProgress() {
            if (audio.duration) {
              const current = audio.currentTime || 0;
              const total = audio.duration;
              const percent = (current / total) * 100;
              $progress.css('width', percent + '%');

              // Animate waveform bars
              const bars = $waveform.find('.voice-waveform-bar');
              const activeCount = Math.floor((current / total) * bars.length);
              bars.each(function(index) {
                if (index < activeCount) {
                  $(this).addClass('active');
                } else {
                  $(this).removeClass('active');
                }
              });
            }
          }

          // Play/Pause button click
          $btn.on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            if (audio.paused) {
              // Pause all other audio players
              $('.voice-message-player audio').each(function() {
                if (this !== audio && !this.paused) {
                  this.pause();
                  const otherId = $(this).attr('id').replace('audio_', '');
                  const $otherBtn = $('.voice-player-btn[data-voice-id="' + otherId + '"]');
                  $otherBtn.removeClass('playing');
                  $otherBtn.find('i').text('play_arrow');
                }
              });

              audio.play();
              $btn.addClass('playing');
              $btn.find('i').text('pause');
            } else {
              audio.pause();
              $btn.removeClass('playing');
              $btn.find('i').text('play_arrow');
            }
          });

          // Waveform click to seek
          $waveform.on('click', function(e) {
            if (audio.duration) {
              const rect = this.getBoundingClientRect();
              const clickX = e.clientX - rect.left;
              const percent = clickX / rect.width;
              audio.currentTime = percent * audio.duration;
            }
          });

          // Audio event listeners
          audio.addEventListener('loadedmetadata', function() {
            updateProgress();
          });

          audio.addEventListener('timeupdate', function() {
            updateProgress();
          });

          audio.addEventListener('ended', function() {
            $btn.removeClass('playing');
            $btn.find('i').text('play_arrow');
            audio.currentTime = 0;
            updateProgress();
          });

          audio.addEventListener('play', function() {
            $btn.addClass('playing');
            $btn.find('i').text('pause');
          });

          audio.addEventListener('pause', function() {
            $btn.removeClass('playing');
            $btn.find('i').text('play_arrow');
          });

          // Initial update
          setTimeout(function() {
            updateProgress();
          }, 100);
        });
      }

      // Render messages
      function renderMessages(replies, conversation) {
        conversation = conversation || {};
        const _convCatForReceipt = parseInt(String(conversation.job_id || conversation.category_id || '0'), 10);
        const _isFarmConvForReceipt = (_convCatForReceipt === 3);
        function orderReceiptDateLine(orderDateVal) {
          if (_isFarmConvForReceipt) return '';
          const raw = (orderDateVal != null && String(orderDateVal).trim() !== '') ? String(orderDateVal).trim() : '';
          if (!raw) return '';
          const display = raw.length >= 10 ? raw.substring(0, 10) : raw;
          const safe = display.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
          const isAr = getCurrentLangInstant() === 'ar';
          const lbl = getTranslatedText('order_date', isAr ? 'تاريخ استلام الطلب' : 'Order receipt date');
          const wrapDir = isAr ? 'rtl' : 'ltr';
          return '<div class="order-card-receipt-date" dir="' + wrapDir + '" style="font-size: 12px; color: #555; margin: 8px 0 0; line-height: 1.4; display: flex; flex-wrap: wrap; align-items: baseline; gap: 6px;">' +
            '<span>' + lbl.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;') + ':</span>' +
            '<span dir="ltr" style="unicode-bidi: isolate; font-variant-numeric: tabular-nums;">' + safe + '</span></div>';
        }
        function buildReplyQuoteHtml(r, conversation) {
          conversation = conversation || {};
          if (!r || !r.reply_to_message_id) return '';
          var rid = String(r.reply_to_message_id).replace(/\D/g, '');
          if (!rid) return '';
          var name = String(r.reply_to_sender_name || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
          var pType = (r.reply_to_parent_message_type || '').trim().toLowerCase();
          var pBody = (r.reply_to_parent_message != null && r.reply_to_parent_message !== '') ? String(r.reply_to_parent_message) : '';
          var pAtt = r.reply_to_parent_attachment_path || '';
          var pLat = r.reply_to_parent_latitude;
          var pLng = r.reply_to_parent_longitude;
          var fallbackText = (r.reply_to_message_text != null && r.reply_to_message_text !== '') ? String(r.reply_to_message_text) : '';
          var msgId = String(r.id != null ? r.id : '').replace(/\D/g, '') || '0';

          function esc(s) {
            if (s == null) return '';
            return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
          }
          function attUrl(path) {
            if (!path) return '';
            var a = String(path).trim();
            if (a.indexOf('http') === 0 || a.indexOf('data:') === 0) return a;
            if (a.indexOf('external:') === 0) return a.replace(/^external:/, '');
            return IMG_BASE + a;
          }
          function isImageExt(path) {
            var ext = (String(path).split('.').pop() || '').toLowerCase();
            return ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'].indexOf(ext) !== -1;
          }

          var catId = conversation.job_id || conversation.category_id;
          var catImg = catId ? (categoryImages[catId] || 'assets/images/logo.png') : 'assets/images/logo.png';

          var content = '';

          if (pType === 'product' && pBody) {
            try {
              var pd = JSON.parse(pBody);
              var pImgRaw = pd.main_image || pd.image || '';
              var pImg = pImgRaw ? attUrl(pImgRaw) : '';
              var pNm = esc(pd.name || 'Product');
              var pSz = pd.selected_option ? esc(pd.selected_option) : '';
              var pPr = pd.selected_price || pd.price || '0.00';
              content = '<div class="chat-reply-quote-inner chat-reply-quote-product">' +
                (pImg ? '<div class="chat-reply-quote-product-img"><img src="' + pImg + '" alt="" onerror="this.parentNode.style.display=\'none\'"></div>' : '') +
                '<div class="chat-reply-quote-product-txt">' +
                '<div class="chat-reply-quote-product-name">' + pNm + '</div>' +
                (pSz ? '<div class="chat-reply-quote-product-opt">' + pSz + '</div>' : '') +
                '<div class="chat-reply-quote-product-price">' + esc(String(pPr)) + getCurrencySuffix() + '</div></div></div>';
            } catch (e) {
              content = '<span class="chat-reply-quote__body">' + esc(fallbackText || pBody) + '</span>';
            }
          } else if (pType === 'image') {
            if (pAtt) {
              content = '<div class="chat-reply-quote-media"><img src="' + attUrl(pAtt) + '" alt=""></div>';
            } else {
              content = '<span class="chat-reply-quote__body">' + esc(fallbackText || 'Image') + '</span>';
            }
          } else if (pType === 'text' && pAtt && isImageExt(pAtt)) {
            content = '<div class="chat-reply-quote-media"><img src="' + attUrl(pAtt) + '" alt=""></div>';
          } else if (pType === 'text' && pAtt && !isImageExt(pAtt)) {
            var fn = pAtt.split('/').pop() || 'File';
            content = '<div class="chat-reply-quote-file"><i class="material-icons chat-reply-quote-file-ico">attach_file</i><span class="chat-reply-quote-file-name">' + esc(fn) + '</span></div>';
          } else if (pType === 'text' && !pAtt) {
            var ttxt = fallbackText || pBody || '';
            if (ttxt.length > 160) ttxt = ttxt.slice(0, 157) + '\u2026';
            content = '<span class="chat-reply-quote__body">' + esc(ttxt) + '</span>';
          } else if (pType === 'location') {
            var llat = parseFloat(pLat);
            var llng = parseFloat(pLng);
            if (isNaN(llat) || isNaN(llng)) {
              var coord = /(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/.exec(pBody || '');
              if (coord) {
                llat = parseFloat(coord[1]);
                llng = parseFloat(coord[2]);
              }
            }
            if (!isNaN(llat) && !isNaN(llng)) {
              var mapId = 'reply-quote-map-' + msgId + '-' + rid;
              content = '<div class="chat-reply-quote-location-wrap"><div class="chat-reply-quote-map" id="' + mapId + '" data-lat="' + llat + '" data-lng="' + llng + '"></div></div>';
            } else {
              content = '<span class="chat-reply-quote__body">' + esc(fallbackText || pBody || 'Location') + '</span>';
            }
          } else if (pType === 'order' || pType === 'client_order') {
            try {
              var od = JSON.parse(pBody || '{}');
              var prods = od.products || [];
              var lines = '';
              for (var pi = 0; pi < Math.min(prods.length, 4); pi++) {
                var pr = prods[pi];
                var pn = esc(pr.product_name || pr.product_name_custom || pr.name || 'Item');
                var pp = pr.price || '0';
                var piUrl = '';
                if (pr.main_image) piUrl = attUrl(pr.main_image);
                else if (pr.image) piUrl = attUrl(pr.image);
                lines += '<div class="chat-reply-quote-order-line">' +
                  (piUrl ? '<img class="chat-reply-quote-order-pimg" src="' + piUrl + '" alt="" onerror="this.style.display=\'none\'">' : '') +
                  '<span class="chat-reply-quote-order-name">' + pn + '</span>' +
                  '<span class="chat-reply-quote-order-price">' + esc(String(pp)) + getCurrencySuffix() + '</span></div>';
              }
              var tot = od.total ? ('<div class="chat-reply-quote-order-total">' + esc(String(od.total)) + getCurrencySuffix() + '</div>') : '';
              content = '<div class="chat-reply-quote-inner chat-reply-quote-order">' +
                '<img class="chat-reply-quote-order-cat" src="' + catImg + '" alt="" onerror="this.src=\'assets/images/logo.png\'">' +
                '<div class="chat-reply-quote-order-body">' + lines + tot + '</div></div>';
            } catch (e2) {
              content = '<span class="chat-reply-quote__body">' + esc(fallbackText || '') + '</span>';
            }
          } else if (pType === 'voice') {
            content = '<div class="chat-reply-quote-voice"><i class="material-icons">mic</i><span>Voice message</span></div>';
          } else if (pType === 'video' && pAtt) {
            var vu = attUrl(pAtt);
            content = '<div class="chat-reply-quote-media chat-reply-quote-video"><video preload="metadata" muted playsinline style="max-height:100px;width:100%;border-radius:4px;"><source src="' + vu + '" type="video/mp4"></video></div>';
          } else if ((pType === 'pdf' || pType === 'file') && pAtt) {
            var fn2 = pAtt.split('/').pop() || 'File';
            content = '<div class="chat-reply-quote-file"><i class="material-icons chat-reply-quote-file-ico">description</i><span class="chat-reply-quote-file-name">' + esc(fn2) + '</span></div>';
          } else {
            var txt = fallbackText || pBody || '';
            if (txt.trim().charAt(0) === '{' && !pType) {
              try {
                var jo = JSON.parse(txt);
                if (jo && jo.name) txt = String(jo.name);
                else if (jo && jo.products && jo.products.length) {
                  var p0 = jo.products[0];
                  txt = p0.product_name || p0.product_name_custom || p0.name || txt;
                }
              } catch (x) {}
            }
            if (txt.length > 160) txt = txt.slice(0, 157) + '\u2026';
            content = '<span class="chat-reply-quote__body">' + esc(txt) + '</span>';
          }

          return '<div class="chat-reply-quote" data-scroll-to-msg="' + rid + '" role="button" tabindex="0" dir="auto"><span class="chat-reply-quote__name">' + name + '</span>' + content + '</div>';
        }

        function initReplyQuoteMaps() {
          $('#messagesContainer .chat-reply-quote-map').each(function() {
            var id = this.id;
            var lat = parseFloat(this.getAttribute('data-lat'));
            var lng = parseFloat(this.getAttribute('data-lng'));
            if (!id || isNaN(lat) || isNaN(lng) || typeof L === 'undefined') return;
            var el = this;
            setTimeout(function() {
              var mapElement = document.getElementById(id);
              if (!mapElement || mapElement._leaflet_id) return;
              var map = L.map(id, {
                zoomControl: false,
                dragging: false,
                touchZoom: false,
                doubleClickZoom: false,
                scrollWheelZoom: false,
                boxZoom: false,
                keyboard: false,
                attributionControl: false
              }).setView([lat, lng], 15);
              L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '',
                maxZoom: 19
              }).addTo(map);
              var redIcon = L.divIcon({
                className: 'custom-marker',
                html: '<div style="background-color: #ff0000; width: 16px; height: 16px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                iconSize: [16, 16],
                iconAnchor: [8, 8]
              });
              L.marker([lat, lng], { icon: redIcon }).addTo(map);
              map.invalidateSize();
            }, 80);
          });
        }
        // console.log('Rendering messages, count:', replies ? replies.length : 0);
        // console.log('Replies data:', replies);
        let html = '';
        if (!replies || replies.length === 0) {
          html = '<div class="no-messages" style="text-align: center; padding: 20px; color: #999;">No messages yet</div>';
        } else {
          replies.forEach(function(reply, index) {
            // console.log(`Processing reply ${index + 1}/${replies.length}:`, {
            //   id: reply.id,
            //   type: reply.message_type,
            //   message_preview: reply.message ? reply.message.substring(0, 50) : '',
            //   order_status: reply.order_status,
            //   sender_id: reply.sender_id,
            //   currentClientId: currentClientId,
            //   full_reply: reply
            // });
            // Convert both to numbers for proper comparison
            // Handle both string and number types from database
            let senderId = null;
            if (reply.sender_id !== null && reply.sender_id !== undefined && reply.sender_id !== '') {
              senderId = parseInt(String(reply.sender_id));
              if (isNaN(senderId)) senderId = null;
            }
            
            let clientId = null;
            if (currentClientId !== null && currentClientId !== undefined && currentClientId !== '') {
              clientId = parseInt(String(currentClientId));
              if (isNaN(clientId)) clientId = null;
            }
            
            // Get current user's user_type_id
            const currentUserTypeId = parseInt(getUserTypeId()) || 0;
            // Get sender's user_type_id from reply
            const senderUserTypeId = reply.sender_user_type_id ? parseInt(reply.sender_user_type_id) : null;
            
            // Determine if message should be on right side (from current user) or left side (from other user)
            // Logic:
            // - If sender_user_type_id = 3 (client), message is from client → show on LEFT
            // - If sender_user_type_id = 1 or 2 (admin/employee), message is from admin/employee → show on RIGHT (green)
            // - If current user is client (user_type_id = 3), their messages should be on RIGHT
            let isFromCurrentUser = false;
            
            if (currentUserTypeId === 3) {
              // Current user is a client
              // Their messages should be on the right (green)
              isFromCurrentUser = (senderId !== null && clientId !== null && senderId === clientId);
            } else {
              // Current user is admin or employee (user_type_id = 1 or 2)
              // Messages from clients (sender_user_type_id = 3) go on LEFT
              // Messages from admin/employee (sender_user_type_id = 1 or 2) go on RIGHT (green)
              if (senderUserTypeId === 3) {
                // Message from client → show on LEFT
                isFromCurrentUser = false;
              } else if (senderUserTypeId === 1 || senderUserTypeId === 2) {
                // Message from admin/employee → show on RIGHT (green)
                isFromCurrentUser = true;
              } else {
                // Fallback: when sender_user_type_id is not available
                // If senderId matches the client in the conversation, it's from the client (LEFT)
                // Otherwise, it's likely from admin/employee (RIGHT)
                if (senderId !== null && clientId !== null && senderId === clientId) {
                  // Message from client in conversation → show on LEFT
                  isFromCurrentUser = false;
                } else {
                  // Message likely from admin/employee → show on RIGHT
                  isFromCurrentUser = true;
                }
              }
            }
            
            const messageClass = isFromCurrentUser ? 'chat-bubble--right' : 'chat-bubble--left';
            
            // Sender name for admin and user (employee) - show above message
            let senderDisplayName = '';
            if (currentUserTypeId === 1 || currentUserTypeId === 2) {
              senderDisplayName = reply.senderName || reply.sender_name || '';
              if (!senderDisplayName) {
                senderDisplayName = isFromCurrentUser ? (conversation.user_name || conversation.category_name || '') : (conversation.client_name || '');
              }
              if (!senderDisplayName) {
                senderDisplayName = (typeof getTranslatedText === 'function') ? (isFromCurrentUser ? getTranslatedText('staff', 'Staff') : getTranslatedText('client', 'Client')) : (isFromCurrentUser ? 'Staff' : 'Client');
              }
            }
            
            // Debug logging (uncomment to debug)
            // console.log('Message render:', {
            //   replyId: reply.id,
            //   senderId: senderId,
            //   currentClientId: clientId,
            //   currentUserTypeId: currentUserTypeId,
            //   senderUserTypeId: senderUserTypeId,
            //   isFromCurrentUser: isFromCurrentUser,
            //   messageClass: messageClass
            // });
            
            // Debug logging (uncomment to debug)
            // console.log('Message render:', {
            //   replyId: reply.id,
            //   senderId: senderId,
            //   currentClientId: clientId,
            //   senderIdType: typeof senderId,
            //   clientIdType: typeof clientId,
            //   isClient: isClient,
            //   messageClass: messageClass,
            //   replySenderIdRaw: reply.sender_id,
            //   currentClientIdRaw: currentClientId
            // });
            const messageText = reply.message || '';
            
            // Get sender image - prefer senderImage from reply, fallback to conversation images
            let senderImage = reply.senderImage || '';
            if (!senderImage) {
              // Fallback: use conversation images based on sender
              if (isFromCurrentUser) {
                senderImage = conversation.client_image || '';
              } else {
                senderImage = conversation.user_image || '';
              }
            }
            // Use IMG_BASE if image path doesn't start with http
            if (senderImage && !senderImage.startsWith('http') && !senderImage.startsWith('data:') && !senderImage.startsWith('assets/')) {
              senderImage = IMG_BASE + senderImage;
            }
            // Fallback to default image if no image available
            const profileImage = senderImage || 'assets/images/logo.png';

            // console.log(`Reply ${index + 1} - senderId: ${senderId}, clientId: ${clientId}, isClient: ${isClient}, will show on: ${isClient ? 'RIGHT' : 'LEFT'}`);

            // Format date and time - Format: 2025-10-18 13:49:38
            let timeStr = '';
            if (reply.created_at) {
              const date = new Date(reply.created_at);
              const year = date.getFullYear();
              const month = String(date.getMonth() + 1).padStart(2, '0');
              const day = String(date.getDate()).padStart(2, '0');
              const hours = String(date.getHours()).padStart(2, '0');
              const minutes = String(date.getMinutes()).padStart(2, '0');
              const seconds = String(date.getSeconds()).padStart(2, '0');
              timeStr = `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
            }

            const replyQuoteHtml = buildReplyQuoteHtml(reply, conversation);

            // Handle client_order messages FIRST (sent by clients, pending approval)
            // This must be checked before other message types to ensure correct alignment
            if (reply.message_type === 'client_order') {
              try {
                const orderData = JSON.parse(messageText);
                const orderTotal = orderData.total || '0.00';
                const orderDate = orderData.order_date || '';
                const products = orderData.products || [];
                const orderStatus = parseInt(reply.order_status) || 0;
                const orderId = orderData.order_id ? String(orderData.order_id) : '';
                const rejectionReason = (reply.reject_reason != null && String(reply.reject_reason).trim() !== '') ? String(reply.reject_reason).trim() : '';
                
                const farmLocTooltip = getCurrentLangInstant() === 'ar' ? 'موقع المزرعة' : 'Farm location';
                const farmCategoryIdForLoc = parseInt(String(conversation.job_id || conversation.category_id || '0'), 10);
                const isFarmOrderCardEarly = farmCategoryIdForLoc === 3;
                let farmReservationPeriodHtml = '';
                if (isFarmOrderCardEarly) {
                  const farmPdRaw = (orderData.period_date != null && String(orderData.period_date).trim() !== '')
                    ? orderData.period_date
                    : (reply.period_date != null && String(reply.period_date).trim() !== '' ? reply.period_date : '');
                  const farmPidRaw = (orderData.period != null && orderData.period !== '')
                    ? orderData.period
                    : (reply.period != null && reply.period !== '' ? reply.period : '');
                  const farmPd = farmPdRaw != null ? String(farmPdRaw).trim() : '';
                  const farmPid = farmPidRaw != null && farmPidRaw !== '' ? parseInt(String(farmPidRaw), 10) : NaN;
                  if (farmPd && !isNaN(farmPid) && farmPid > 0) {
                    const isArFarmPd = getCurrentLangInstant() === 'ar';
                    let farmPeriodLabel = '';
                    if (farmPid === 1) farmPeriodLabel = isArFarmPd ? 'صباح' : 'Morning';
                    else if (farmPid === 2) farmPeriodLabel = isArFarmPd ? 'مساء' : 'Evening';
                    else if (farmPid === 3) farmPeriodLabel = isArFarmPd ? 'يوم كامل' : 'Full day';
                    else farmPeriodLabel = String(farmPid);
                    const farmResDateLbl = isArFarmPd ? 'تاريخ الحجز' : getTranslatedText('reservation_date', 'Reservation date');
                    const farmPeriodLbl = isArFarmPd ? 'الفترة' : 'Period';
                    farmReservationPeriodHtml = '<div class="order-card-farm-reservation" style="font-size: 12px; color: #555; margin: 0 0 10px 0; line-height: 1.4;">' + farmResDateLbl + ': ' + farmPd + ' · ' + farmPeriodLbl + ': ' + farmPeriodLabel + '</div>';
                  }
                }
                
                let productsHtml = '';
                if (products.length > 0) {
                  const categoryId = conversation.job_id || conversation.category_id || null;
                  const categoryImage = categoryId ? (categoryImages[categoryId] || 'assets/images/logo.png') : 'assets/images/logo.png';
                  
                  let productsListHtml = '';
                  products.forEach((product, index) => {
                    const productName = resolveOrderLineProductName(product);
                    const productPrice = product.price || '0.00';
                    const productNote = product.note || '';
                    
                    // Handle attachments: prefer product.attachments (from order_detail_attachments when table exists), else single product.attachment (old orders)
                    let attachmentsHtml = '';
                    const attList = (product.attachments && Array.isArray(product.attachments) && product.attachments.length > 0)
                      ? product.attachments
                      : (product.attachment ? [product.attachment] : []);
                    if (attList.length > 0) {
                      const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
                      attachmentsHtml = '<div style="display: flex; gap: 6px; margin-top: 6px; flex-wrap: wrap; align-items: center;">';
                      attList.forEach(att => {
                        const attPath = typeof att === 'string' ? att : (att.path || att.url || att.name || '');
                        if (!attPath) return;
                        const attUrl = attPath.startsWith('http') ? attPath : (IMG_BASE + attPath);
                        const fileName = attPath.split('/').pop() || (typeof att === 'object' && att.name ? att.name : 'file');
                        const ext = (fileName.split('.').pop() || '').toLowerCase();
                        const isImage = imageExts.indexOf(ext) !== -1;
                        if (isImage) {
                          attachmentsHtml += `<img src="${attUrl}" class="chat-image-thumbnail" data-image-url="${attUrl}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #e0e0e0; cursor: pointer;" onerror="this.style.display='none'">`;
                        } else {
                          const fileIcon = ext === 'pdf' ? 'assets/images/pdf.svg' : (['xls', 'xlsx', 'csv'].indexOf(ext) !== -1 ? 'assets/images/excel.svg' : (['doc', 'docx'].indexOf(ext) !== -1 ? 'assets/images/word.svg' : 'assets/images/pdf.svg'));
                          attachmentsHtml += `<a href="${attUrl}" target="_blank" rel="noopener" title="${fileName}" style="display: inline-flex; align-items: center; gap: 4px;"><img src="${fileIcon}" alt="${fileName}" style="width: 40px; height: 40px; object-fit: contain; border-radius: 4px; border: 1px solid #e0e0e0;" onerror="this.src='assets/images/logo.png'"></a>`;
                        }
                      });
                      attachmentsHtml += '</div>';
                    }
                    
                    let farmPinRowHtml = '';
                    if (isFarmOrderCardEarly && orderStatus == 1) {
                      const pfLat = product.latitude != null && product.latitude !== '' ? parseFloat(product.latitude) : (product.product_latitude != null && product.product_latitude !== '' ? parseFloat(product.product_latitude) : NaN);
                      const pfLng = product.longitude != null && product.longitude !== '' ? parseFloat(product.longitude) : (product.product_longitude != null && product.product_longitude !== '' ? parseFloat(product.product_longitude) : NaN);
                      if (!isNaN(pfLat) && !isNaN(pfLng)) {
                        const pFarmUrl = `https://www.google.com/maps?q=${pfLat},${pfLng}`;
                        farmPinRowHtml = `<div style="margin-top: 10px;"><a href="${pFarmUrl}" target="_blank" rel="noopener noreferrer" class="order-product-farm-location" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); color: #1b5e20; border: 1px solid #81c784; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; box-shadow: 0 2px 4px rgba(46, 125, 50, 0.12);" title="${farmLocTooltip}" aria-label="${farmLocTooltip}"><i class="material-icons" style="font-size: 22px;">place</i><span>${farmLocTooltip}</span></a></div>`;
                      }
                    }
                    
                    productsListHtml += `
                      <div class="order-product-item" style="display: flex; flex-direction: column; gap: 8px; padding: 12px 0; ${index < products.length - 1 ? 'border-bottom: 1px solid #eee;' : ''}">
                        <div style="display: flex; align-items: flex-start; gap: 10px;">
                          <div style="flex: 1;">
                            <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px;">${productName}</div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                              <div style="font-size: 12px; color: #666;">${getTranslatedText('price', 'Price')}: ${productPrice}${getCurrencySuffix()}</div>
                              <img src="${categoryImage}" alt="Category" style="width: 20px; height: 20px; object-fit: contain; border-radius: 3px; flex-shrink: 0; vertical-align: middle;" onerror="this.src='assets/images/logo.png'">
                            </div>
                            ${getOrderProductQtyPreviewHtml(product)}
                            ${farmReservationPeriodHtml}
                            ${productNote ? `<div style="font-size: 11px; color: #999; margin-top: 2px;">${productNote}</div>` : ''}
                            ${attachmentsHtml}
                            ${farmPinRowHtml}
                          </div>
                        </div>
                      </div>
                    `;
                  });
                  
                  productsHtml = `
                    <div class="order-product-preview" style="margin-bottom: 10px;">
                      ${productsListHtml}
                    </div>
                  `;
                }
                
                // For client_order messages, determine alignment based on current user perspective
                // Client orders are always sent by clients, so:
                // - If current user is client (user_type_id = 3): show on RIGHT (they sent it)
                // - If current user is admin/employee (user_type_id = 1 or 2): show on LEFT (they received it)
                const currentUserTypeId = parseInt(getUserTypeId()) || 0;
                const isOrderFromCurrentUser = (currentUserTypeId === 3); // True if client viewing, false if admin/employee viewing
                const orderCardClass = isOrderFromCurrentUser ? 'order-card-right' : 'order-card-left';
                const orderColClass = isOrderFromCurrentUser ? 'col-12 col-md-4 offset-md-8' : 'col-12 col-md-4';
                
                let statusBadge = orderStatus == 2
                  ? '<span class="order-status-badge rejected">✗ ' + getTranslatedText('rejected', 'Rejected') + '</span>'
                  : (orderStatus == 1
                    ? '<span class="order-status-badge approved">✓ ' + getTranslatedText('approved', 'Approved') + '</span>'
                    : '<span class="order-status-badge" style="background: #ff9800; color: #fff;">' + getTranslatedText('pending_approval', 'Pending Approval') + '</span>');
                let rejectionReasonHtml = '';
                if (orderStatus == 2 && rejectionReason) {
                  rejectionReasonHtml = `
                    <div style="background: #ffebee; border-left: 4px solid #f44336; padding: 10px; margin: 10px 0; border-radius: 4px;">
                      <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 18px;">⚠</span>
                        <div>
                          <div style="font-weight: 600; color: #f44336; font-size: 13px;">${getTranslatedText('rejection_reason', 'Rejection Reason:')}</div>
                          <div style="color: #f44336; font-size: 13px; margin-top: 4px;">${rejectionReason}</div>
                        </div>
                      </div>
                    </div>
                  `;
                }
                let actionButtons = '';
                if (orderStatus == 0 && (currentUserTypeId === 1 || currentUserTypeId === 2)) {
                  actionButtons = `
                    <div class="order-action-buttons" style="display: flex; gap: 8px; margin-top: 12px;">
                      <button class="btn-accept-order" data-reply-id="${reply.id}" data-order-id="${orderId || ''}">${getTranslatedText('approve', 'Approve')}</button>
                      <button class="btn-reject-order" data-reply-id="${reply.id}" data-order-id="${orderId || ''}">${getTranslatedText('reject', 'Reject')}</button>
                    </div>
                  `;
                } else {
                  // Client viewing their client_order: show Pay Now when pending/approved and not yet paid
                  const paymentMethodId = reply.payment_method_id != null && reply.payment_method_id !== '' ? parseInt(reply.payment_method_id, 10) : 0;
                  const isOrderPaid = paymentMethodId !== 0;
                  if ((orderStatus === 0 || orderStatus === 1) && currentUserTypeId === 3 && orderId && !isOrderPaid) {
                    actionButtons = `
                    <div class="order-action-buttons" style="display: flex; gap: 8px; margin-top: 12px;">
                      <button class="btn-accept-order" data-reply-id="${reply.id}" data-order-id="${orderId}">${getTranslatedText('pay_now', 'Pay Now')}</button>
                    </div>
                  `;
                  }
                }
                
                // After client pays (order_status = 1), show order number to both client and user/admin
                const clientOrderNumber = (orderStatus == 1 && (orderData.serial || orderId)) ? (orderData.serial || orderId) : '';
                const orderTitle = clientOrderNumber
                  ? `${getTranslatedText('order_number', 'Order #')}${clientOrderNumber}`
                  : getTranslatedText('new_request', 'New Request');
                
                const orderLat = orderData.latitude != null && orderData.latitude !== '' ? parseFloat(orderData.latitude) : NaN;
                const orderLng = orderData.longitude != null && orderData.longitude !== '' ? parseFloat(orderData.longitude) : NaN;
                const hasOrderLocation = !isNaN(orderLat) && !isNaN(orderLng);
                const mapUrl = hasOrderLocation ? `https://www.google.com/maps?q=${orderLat},${orderLng}` : '';
                const viewOnMapText = getTranslatedText('view_on_map', 'View on map');
                const locationIconHtml = hasOrderLocation ? `<span class="order-card-location-icon" style="display: inline-flex; align-items: center; margin-left: 6px;" title="${viewOnMapText}"><i class="material-icons" style="font-size: 18px; color: #1976d2;">location_on</i></span>` : '';
                const locationButtonHtml = hasOrderLocation ? `<div style="margin-top: 8px;"><a href="${mapUrl}" target="_blank" rel="noopener noreferrer" class="btn-order-view-map" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #e3f2fd; color: #1976d2; border: 1px solid #90caf9; border-radius: 8px; font-size: 12px; text-decoration: none;"><i class="material-icons" style="font-size: 16px;">location_on</i>${viewOnMapText}</a></div>` : '';
                
                const orderHtml = `
                  <div class="row no-gutters chat-message-row" id="chat-msg-${reply.id}" data-reply-id="${reply.id}">
                    <div class="${orderColClass}">
                      <div class="order-message-card ${orderCardClass}" data-reply-id="${reply.id}">
                        ${replyQuoteHtml}
                        <div class="order-card-header">
                          <div class="order-card-title">${orderTitle}${locationIconHtml}</div>
                          ${statusBadge}
                        </div>
                        ${productsHtml}
                        ${orderReceiptDateLine(orderDate)}
                        <div class="order-card-total">${getTranslatedText('total', 'Total')}: ${orderTotal}${getCurrencySuffix()}</div>
                        ${locationButtonHtml}
                        ${rejectionReasonHtml}
                        ${actionButtons}
                        <div class="order-card-time">${(currentUserTypeId === 1 || currentUserTypeId === 2) && senderDisplayName ? timeStr + ' · ' + senderDisplayName : timeStr}</div>
                      </div>
                    </div>
                  </div>
                `;
                
                html += orderHtml;
                return; // Skip to next message
              } catch (e) {
                console.error('Error parsing client_order:', e);
                // Fallback to regular message handling
              }
            }
            
            // Handle product messages (JSON) - Display as card like mobile app
            if (reply.message_type === 'product') {
              try {
                const productData = JSON.parse(messageText);
                const productImage = productData.main_image ? IMG_BASE + productData.main_image : '';
                const productName = productData.name || 'Product';
                const productDescription = productData.description || '';
                const productSize = productData.selected_option || '';
                const productPrice = productData.selected_price || productData.price || '0.00';

                html += `
		  <div class="row no-gutters chat-message-row" id="chat-msg-${reply.id}" data-reply-id="${reply.id}">
                                <div class="col-12 col-md-${isFromCurrentUser ? '4 offset-md-8' : '4'}">
                                    <div class="product-message-card ${isFromCurrentUser ? 'product-card-right' : 'product-card-left'}" data-reply-id="${reply.id}">
                                        ${replyQuoteHtml}
                                        ${productImage ? `<div class="product-card-image">
                                            <img src="${productImage}" alt="${productName}" onerror="this.src='assets/images/logo.png'">
                                        </div>` : ''}
                                        <div class="product-card-content">
                                            <div class="product-card-name">${productName}</div>
                                            ${productSize ? `<div class="product-card-size">${productSize}</div>` : ''}
                                            ${productDescription ? `<div class="product-card-description">${productDescription}</div>` : ''}
                                            <div class="product-card-price">${getTranslatedText('price', 'Price')}: ${productPrice}${getCurrencySuffix()}</div>
                                            <div class="product-card-time">${(currentUserTypeId === 1 || currentUserTypeId === 2) && senderDisplayName ? timeStr + ' · ' + senderDisplayName : timeStr}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
              } catch (e) {
                // Fallback to regular message if JSON parsing fails
                html += `
                        <div class="row no-gutters chat-message-row" id="chat-msg-${reply.id}" data-reply-id="${reply.id}" style="margin-bottom: 10px; clear: both;">
                            <div class="col-12 col-md-${isFromCurrentUser ? '3 offset-md-9' : '3'}" style="display: flex; ${isFromCurrentUser ? 'justify-content: flex-end;' : 'justify-content: flex-start;'} align-items: flex-end;">
                                <div class="chat-bubble ${messageClass}" style="max-width: 85%;">
                                    ${replyQuoteHtml}
                                    ${messageText.replace(/\n/g, '<br>')}
                                    <div class="message-time" style="font-size: 11px; color: #999; margin-top: 4px;">${(currentUserTypeId === 1 || currentUserTypeId === 2) && senderDisplayName ? timeStr + ' · ' + senderDisplayName : timeStr}</div>
                                </div>
                            </div>
                        </div>
                        `;
                    }
                } else {
                    // Check if this is a client_order message (JSON with products, total, order_date but no order_id)
                    if (messageText && messageText.trim().startsWith('{')) {
                      try {
                        const testParse = JSON.parse(messageText);
                        // If it has products, total, order_date but no order_id, it's likely a client_order
                        // Skip if message_type is already 'client_order' (handled earlier) or 'order'
                        if (reply.message_type !== 'client_order' && reply.message_type !== 'order' && testParse.products && Array.isArray(testParse.products) && testParse.total && testParse.order_date && !testParse.order_id) {
                          // This is a client_order, handle it
                          const orderData = testParse;
                          const orderTotal = orderData.total || '0.00';
                          const orderDate = orderData.order_date || '';
                          const products = orderData.products || [];
                          const orderStatus = parseInt(reply.order_status) || 0;
                          const rejectionReason = (reply.reject_reason != null && String(reply.reject_reason).trim() !== '') ? String(reply.reject_reason).trim() : '';
                          
                          const farmLocTooltipCo = getCurrentLangInstant() === 'ar' ? 'موقع المزرعة' : 'Farm location';
                          const farmCategoryIdForLocCo = parseInt(String(conversation.job_id || conversation.category_id || '0'), 10);
                          const isFarmOrderCardEarlyCo = farmCategoryIdForLocCo === 3;
                          let farmReservationPeriodHtmlCo = '';
                          if (isFarmOrderCardEarlyCo) {
                            const farmPdRawCo = (orderData.period_date != null && String(orderData.period_date).trim() !== '')
                              ? orderData.period_date
                              : (reply.period_date != null && String(reply.period_date).trim() !== '' ? reply.period_date : '');
                            const farmPidRawCo = (orderData.period != null && orderData.period !== '')
                              ? orderData.period
                              : (reply.period != null && reply.period !== '' ? reply.period : '');
                            const farmPdCo = farmPdRawCo != null ? String(farmPdRawCo).trim() : '';
                            const farmPidCo = farmPidRawCo != null && farmPidRawCo !== '' ? parseInt(String(farmPidRawCo), 10) : NaN;
                            if (farmPdCo && !isNaN(farmPidCo) && farmPidCo > 0) {
                              const isArFarmPdCo = getCurrentLangInstant() === 'ar';
                              let farmPeriodLabelCo = '';
                              if (farmPidCo === 1) farmPeriodLabelCo = isArFarmPdCo ? 'صباح' : 'Morning';
                              else if (farmPidCo === 2) farmPeriodLabelCo = isArFarmPdCo ? 'مساء' : 'Evening';
                              else if (farmPidCo === 3) farmPeriodLabelCo = isArFarmPdCo ? 'يوم كامل' : 'Full day';
                              else farmPeriodLabelCo = String(farmPidCo);
                              const farmResDateLblCo = isArFarmPdCo ? 'تاريخ الحجز' : getTranslatedText('reservation_date', 'Reservation date');
                              const farmPeriodLblCo = isArFarmPdCo ? 'الفترة' : 'Period';
                              farmReservationPeriodHtmlCo = '<div class="order-card-farm-reservation" style="font-size: 12px; color: #555; margin: 0 0 10px 0; line-height: 1.4;">' + farmResDateLblCo + ': ' + farmPdCo + ' · ' + farmPeriodLblCo + ': ' + farmPeriodLabelCo + '</div>';
                            }
                          }
                          
                          let productsHtml = '';
                          if (products.length > 0) {
                            const categoryId = conversation.job_id || conversation.category_id || null;
                            const categoryImage = categoryId ? (categoryImages[categoryId] || 'assets/images/logo.png') : 'assets/images/logo.png';
                            
                            let productsListHtml = '';
                            products.forEach((product, index) => {
                              const productName = resolveOrderLineProductName(product);
                              const productPrice = product.price || '0.00';
                              const productNote = product.note || '';
                              
                              // Handle attachments: prefer product.attachments (from order_detail_attachments when table exists), else single product.attachment (old orders)
                              let attachmentsHtml = '';
                              const attList = (product.attachments && Array.isArray(product.attachments) && product.attachments.length > 0)
                                ? product.attachments
                                : (product.attachment ? [product.attachment] : []);
                              if (attList.length > 0) {
                                const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
                                attachmentsHtml = '<div style="display: flex; gap: 6px; margin-top: 6px; flex-wrap: wrap; align-items: center;">';
                                attList.forEach(att => {
                                  const attPath = typeof att === 'string' ? att : (att.path || att.url || att.name || '');
                                  if (!attPath) return;
                                  const attUrl = attPath.startsWith('http') ? attPath : (IMG_BASE + attPath);
                                  const fileName = attPath.split('/').pop() || (typeof att === 'object' && att.name ? att.name : 'file');
                                  const ext = (fileName.split('.').pop() || '').toLowerCase();
                                  const isImage = imageExts.indexOf(ext) !== -1;
                                  if (isImage) {
                                    attachmentsHtml += `<img src="${attUrl}" class="chat-image-thumbnail" data-image-url="${attUrl}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #e0e0e0; cursor: pointer;" onerror="this.style.display='none'">`;
                                  } else {
                                    const fileIcon = ext === 'pdf' ? 'assets/images/pdf.svg' : (['xls', 'xlsx', 'csv'].indexOf(ext) !== -1 ? 'assets/images/excel.svg' : (['doc', 'docx'].indexOf(ext) !== -1 ? 'assets/images/word.svg' : 'assets/images/pdf.svg'));
                                    attachmentsHtml += `<a href="${attUrl}" target="_blank" rel="noopener" title="${fileName}" style="display: inline-flex; align-items: center; gap: 4px;"><img src="${fileIcon}" alt="${fileName}" style="width: 40px; height: 40px; object-fit: contain; border-radius: 4px; border: 1px solid #e0e0e0;" onerror="this.src='assets/images/logo.png'"></a>`;
                                  }
                                });
                                attachmentsHtml += '</div>';
                              }
                              
                              let farmPinRowHtmlCo = '';
                              if (isFarmOrderCardEarlyCo && orderStatus == 1) {
                                const pfLatCo = product.latitude != null && product.latitude !== '' ? parseFloat(product.latitude) : (product.product_latitude != null && product.product_latitude !== '' ? parseFloat(product.product_latitude) : NaN);
                                const pfLngCo = product.longitude != null && product.longitude !== '' ? parseFloat(product.longitude) : (product.product_longitude != null && product.product_longitude !== '' ? parseFloat(product.product_longitude) : NaN);
                                if (!isNaN(pfLatCo) && !isNaN(pfLngCo)) {
                                  const pFarmUrlCo = `https://www.google.com/maps?q=${pfLatCo},${pfLngCo}`;
                                  farmPinRowHtmlCo = `<div style="margin-top: 10px;"><a href="${pFarmUrlCo}" target="_blank" rel="noopener noreferrer" class="order-product-farm-location" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); color: #1b5e20; border: 1px solid #81c784; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; box-shadow: 0 2px 4px rgba(46, 125, 50, 0.12);" title="${farmLocTooltipCo}" aria-label="${farmLocTooltipCo}"><i class="material-icons" style="font-size: 22px;">place</i><span>${farmLocTooltipCo}</span></a></div>`;
                                }
                              }
                              
                              productsListHtml += `
                                <div class="order-product-item" style="display: flex; flex-direction: column; gap: 8px; padding: 12px 0; ${index < products.length - 1 ? 'border-bottom: 1px solid #eee;' : ''}">
                                  <div style="display: flex; align-items: flex-start; gap: 10px;">
                                    <div style="flex: 1;">
                                      <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px;">${productName}</div>
                                      <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="font-size: 12px; color: #666;">${getTranslatedText('price', 'Price')}: ${productPrice}${getCurrencySuffix()}</div>
                                        <img src="${categoryImage}" alt="Category" style="width: 20px; height: 20px; object-fit: contain; border-radius: 3px; flex-shrink: 0; vertical-align: middle;" onerror="this.src='assets/images/logo.png'">
                                      </div>
                                      ${getOrderProductQtyPreviewHtml(product)}
                                      ${farmReservationPeriodHtmlCo}
                                      ${productNote ? `<div style="font-size: 11px; color: #999; margin-top: 2px;">${productNote}</div>` : ''}
                                      ${attachmentsHtml}
                                      ${farmPinRowHtmlCo}
                                    </div>
                                  </div>
                                </div>
                              `;
                            });
                            
                            productsHtml = `
                              <div class="order-product-preview" style="margin-bottom: 10px;">
                                ${productsListHtml}
                              </div>
                            `;
                          }
                          
                          // For client_order messages (detected by content), determine alignment based on current user perspective
                          // Client orders are always sent by clients, so:
                          // - If current user is client (user_type_id = 3): show on RIGHT (they sent it)
                          // - If current user is admin/employee (user_type_id = 1 or 2): show on LEFT (they received it)
                          const currentUserTypeId = parseInt(getUserTypeId()) || 0;
                          const isOrderFromCurrentUser = (currentUserTypeId === 3); // True if client viewing, false if admin/employee viewing
                          const orderCardClass = isOrderFromCurrentUser ? 'order-card-right' : 'order-card-left';
                          const orderColClass = isOrderFromCurrentUser ? 'col-12 col-md-4 offset-md-8' : 'col-12 col-md-4';
                          
                          let statusBadge = orderStatus == 2
                            ? '<span class="order-status-badge rejected">✗ ' + getTranslatedText('rejected', 'Rejected') + '</span>'
                            : '<span class="order-status-badge" style="background: #ff9800; color: #fff;">' + getTranslatedText('pending_approval', 'Pending Approval') + '</span>';
                          let rejectionReasonHtml = '';
                          if (orderStatus == 2 && rejectionReason) {
                            rejectionReasonHtml = `
                              <div style="background: #ffebee; border-left: 4px solid #f44336; padding: 10px; margin: 10px 0; border-radius: 4px;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                  <span style="font-size: 18px;">⚠</span>
                                  <div>
                                    <div style="font-weight: 600; color: #f44336; font-size: 13px;">${getTranslatedText('rejection_reason', 'Rejection Reason:')}</div>
                                    <div style="color: #f44336; font-size: 13px; margin-top: 4px;">${rejectionReason}</div>
                                  </div>
                                </div>
                              </div>
                            `;
                          }
                          let actionButtons = '';
                          if (orderStatus == 0 && (currentUserTypeId === 1 || currentUserTypeId === 2)) {
                            actionButtons = `
                              <div class="order-action-buttons" style="display: flex; gap: 8px; margin-top: 12px;">
                                <button class="btn-accept-order" data-reply-id="${reply.id}" data-order-id="${(testParse.order_id != null && String(testParse.order_id) !== '') ? String(testParse.order_id) : ''}">${getTranslatedText('approve', 'Approve')}</button>
                                <button class="btn-reject-order" data-reply-id="${reply.id}" data-order-id="${(testParse.order_id != null && String(testParse.order_id) !== '') ? String(testParse.order_id) : ''}">${getTranslatedText('reject', 'Reject')}</button>
                              </div>
                            `;
                          }
                          
                          const orderTitle = getTranslatedText('new_request', 'New Request');
                          
                          const ordLat = (testParse.latitude != null && testParse.latitude !== '') ? parseFloat(testParse.latitude) : NaN;
                          const ordLng = (testParse.longitude != null && testParse.longitude !== '') ? parseFloat(testParse.longitude) : NaN;
                          const hasLoc = !isNaN(ordLat) && !isNaN(ordLng);
                          const mapUrl2 = hasLoc ? `https://www.google.com/maps?q=${ordLat},${ordLng}` : '';
                          const viewOnMapText2 = getTranslatedText('view_on_map', 'View on map');
                          const locIconHtml = hasLoc ? `<span class="order-card-location-icon" style="display: inline-flex; align-items: center; margin-left: 6px;" title="${viewOnMapText2}"><i class="material-icons" style="font-size: 18px; color: #1976d2;">location_on</i></span>` : '';
                          const locBtnHtml = hasLoc ? `<div style="margin-top: 8px;"><a href="${mapUrl2}" target="_blank" rel="noopener noreferrer" class="btn-order-view-map" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #e3f2fd; color: #1976d2; border: 1px solid #90caf9; border-radius: 8px; font-size: 12px; text-decoration: none;"><i class="material-icons" style="font-size: 16px;">location_on</i>${viewOnMapText2}</a></div>` : '';
                          
                          const orderHtml = `
                            <div class="row no-gutters chat-message-row" id="chat-msg-${reply.id}" data-reply-id="${reply.id}">
                              <div class="${orderColClass}">
                                <div class="order-message-card ${orderCardClass}" data-reply-id="${reply.id}">
                                  ${replyQuoteHtml}
                                  <div class="order-card-header">
                                    <div class="order-card-title">${orderTitle}${locIconHtml}</div>
                                    ${statusBadge}
                                  </div>
                                  ${productsHtml}
                                  ${orderReceiptDateLine(orderDate)}
                                  <div class="order-card-total">${getTranslatedText('total', 'Total')}: ${orderTotal}${getCurrencySuffix()}</div>
                                  ${locBtnHtml}
                                  ${rejectionReasonHtml}
                                  ${actionButtons}
                                  <div class="order-card-time">${(currentUserTypeId === 1 || currentUserTypeId === 2) && senderDisplayName ? timeStr + ' · ' + senderDisplayName : timeStr}</div>
                                </div>
                              </div>
                            </div>
                          `;
                          
                          html += orderHtml;
                          return; // Skip to next message (return from forEach callback)
                        }
                      } catch (e) {
                        // Not valid JSON or not a client_order, continue to regular message handling
                      }
                    }
                    
                    // Handle regular text and image messages
                    let displayMessage = messageText;
                    let hasAttachment = false;
                    let attachmentHtml = '';
                    
                    // Handle image messages - show image only if message_type is 'image' and no text
                    if (reply.message_type === 'image' && reply.attachment_path) {
                        // Use IMG_BASE for consistent path handling
                        const imageUrl = IMG_BASE + reply.attachment_path;
                        if (!messageText || messageText.trim() === '') {
                            // No text, show image only
                            displayMessage = `<img src="${imageUrl}" class="chat-image-thumbnail" style="max-width: 100%; border-radius: 5px; cursor: pointer;" alt="Image" data-image-url="${imageUrl}">`;
                        } else {
                            // Has text, show text with image below
                            hasAttachment = true;
                            attachmentHtml = `<img src="${imageUrl}" class="chat-image-thumbnail" style="max-width: 100%; border-radius: 5px; cursor: pointer; margin-top: 10px;" alt="Image" data-image-url="${imageUrl}">`;
                        }
                    }
                    
                    // Handle text messages with image attachment (message_type = 'text' but has attachment_path)
                    if (reply.message_type === 'text' && reply.attachment_path) {
                        let imageUrl = null;
                        
                        // Check if it's an external URL (stored as 'external:URL')
                        if (reply.attachment_path.startsWith('external:')) {
                            imageUrl = reply.attachment_path.replace('external:', '');
                        } else {
                            // Check if attachment is an image (by file extension)
                            const attachmentExt = reply.attachment_path.split('.').pop().toLowerCase();
                            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                            if (imageExtensions.includes(attachmentExt)) {
                                imageUrl = IMG_BASE + reply.attachment_path;
                            }
                        }
                        
                        if (imageUrl) {
                            hasAttachment = true;
                            attachmentHtml = `<img src="${imageUrl}" class="chat-image-thumbnail" style="max-width: 100%; border-radius: 5px; cursor: pointer; margin-top: 10px;" alt="QR Code" data-image-url="${imageUrl}" onerror="this.style.display='none'">`;
                        }
                    }
                    
                    // Handle voice messages - WhatsApp-like custom player
                    if (reply.message_type === 'voice' && reply.attachment_path) {
                        // Use IMG_BASE for consistent path handling
                        const audioUrl = IMG_BASE + reply.attachment_path;
                        // Check file extension to set proper type
                        const fileExt = reply.attachment_path.split('.').pop().toLowerCase();
                        const audioType = fileExt === 'm4a' ? 'audio/mp4' : (fileExt === 'webm' ? 'audio/webm' : 'audio/mpeg');
                        const uniqueId = 'voice_' + reply.id + '_' + Date.now();
                        displayMessage = `
                            <div class="voice-message-player" data-voice-id="${uniqueId}">
                                <audio preload="metadata" crossorigin="anonymous" id="audio_${uniqueId}">
                                    <source src="${audioUrl}" type="${audioType}">
                                    <source src="${audioUrl}" type="audio/mpeg">
                                    <source src="${audioUrl}" type="audio/mp4">
                                </audio>
                                <button class="voice-player-btn" data-voice-id="${uniqueId}">
                                    <i class="material-icons" style="font-size: 18px;">play_arrow</i>
                                </button>
                                <div class="voice-player-waveform" data-voice-id="${uniqueId}">
                                    <div class="voice-player-progress" data-voice-id="${uniqueId}"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                    <div class="voice-waveform-bar"></div>
                                </div>
                            </div>
                        `;
              }

              // Handle video messages
              if (reply.message_type === 'video' && reply.attachment_path) {
                // Use IMG_BASE for consistent path handling
                const videoUrl = IMG_BASE + reply.attachment_path;
                displayMessage = `
                            <div class="video-message-player">
                                <video controls style="max-width: 100%; border-radius: 5px; max-height: 300px;">
                                    <source src="${videoUrl}" type="video/mp4">
                                    Your browser does not support the video element.
                                </video>
                            </div>
                        `;
              }

              // Handle PDF and file messages
              if ((reply.message_type === 'pdf' || reply.message_type === 'file') && reply.attachment_path) {
                const fileUrl = IMG_BASE + reply.attachment_path;
                const fileName = reply.attachment_path.split('/').pop() || reply.attachment_path;
                const fileIcon = reply.message_type === 'pdf' ? '📄' : '📎';
                displayMessage = `
                            <div class="file-message">
                                <div class="file-icon">${fileIcon}</div>
                                <div class="file-info">
                                    <a href="${fileUrl}" download="${fileName}" target="_blank" style="color: #075e54; text-decoration: none;">
                                        ${fileName}
                                    </a>
                                </div>
                            </div>
                        `;
              }

              // Handle order messages (sent by users/admins)
              if (reply.message_type === 'order' || (messageText && messageText.trim().startsWith('{') && messageText.includes('order_id'))) {
                // console.log('Found order message:', reply.id, 'message_type:', reply.message_type, 'message preview:', messageText ? messageText.substring(0, 100) : '');
                try {
                  // If message_type is not explicitly 'order', try to detect it
                  if (reply.message_type !== 'order' && messageText && messageText.trim().startsWith('{')) {
                    const testParse = JSON.parse(messageText);
                    if (testParse.order_id) {
                      // console.log('Detected order message by content');
                      reply.message_type = 'order';
                    }
                  }

                  const orderData = JSON.parse(messageText);
                  // console.log('Parsed order data:', orderData);
                  // Only show order ID/serial if order is approved (status = 1)
                  const orderStatus = reply.order_status !== undefined && reply.order_status !== null ?
                    parseInt(reply.order_status) || 0 :
                    0;
                  
                  // Hide order number completely before approval
                  // Only show serial number after approval (status = 1)
                  let orderNumber = '';
                  if (orderStatus == 1) {
                    // After approval, use serial if available, otherwise use order_id
                    orderNumber = orderData.serial || orderData.order_id || '';
                  }
                  
                  const orderId = orderData.order_id || ''; // Keep orderId for internal use, but don't display it
                  const orderTotal = orderData.total || '0.00';
                  const orderDate = orderData.order_date || '';
                  const products = orderData.products || [];
                  const qrImage = orderData.qr_image || '';
                  const qrToken = orderData.qr_token || '';

                  // Get rejection reason if order is rejected (stored in orderData JSON)
                  const rejectionReason = (orderStatus == 2 && orderData.reject_reason) ?
                    orderData.reject_reason :
                    (orderData.rejection_reason || '');

                  // console.log('Order details:', {
                  //   orderId,
                  //   orderTotal,
                  //   orderStatus,
                  //   productsCount: products.length,
                  //   rejectionReason,
                  //   reply: reply
                  // });

                  const farmLocTooltip = getCurrentLangInstant() === 'ar' ? 'موقع المزرعة' : 'Farm location';
                  const farmCategoryIdForLoc = parseInt(String(conversation.job_id || conversation.category_id || '0'), 10);
                  const isFarmOrderCardEarly = farmCategoryIdForLoc === 3;
                  const paymentMethodId = reply.payment_method_id != null && reply.payment_method_id !== '' ? parseInt(reply.payment_method_id, 10) : 0;
                  const isOrderPaid = paymentMethodId !== 0;

                  let farmReservationPeriodHtml = '';
                  if (isFarmOrderCardEarly) {
                    const farmPdRaw = (orderData.period_date != null && String(orderData.period_date).trim() !== '')
                      ? orderData.period_date
                      : (reply.period_date != null && String(reply.period_date).trim() !== '' ? reply.period_date : '');
                    const farmPidRaw = (orderData.period != null && orderData.period !== '')
                      ? orderData.period
                      : (reply.period != null && reply.period !== '' ? reply.period : '');
                    const farmPd = farmPdRaw != null ? String(farmPdRaw).trim() : '';
                    const farmPid = farmPidRaw != null && farmPidRaw !== '' ? parseInt(String(farmPidRaw), 10) : NaN;
                    if (farmPd && !isNaN(farmPid) && farmPid > 0) {
                      const isArFarmPd = getCurrentLangInstant() === 'ar';
                      let farmPeriodLabel = '';
                      if (farmPid === 1) farmPeriodLabel = isArFarmPd ? 'صباح' : 'Morning';
                      else if (farmPid === 2) farmPeriodLabel = isArFarmPd ? 'مساء' : 'Evening';
                      else if (farmPid === 3) farmPeriodLabel = isArFarmPd ? 'يوم كامل' : 'Full day';
                      else farmPeriodLabel = String(farmPid);
                      const farmResDateLbl = isArFarmPd ? 'تاريخ الحجز' : getTranslatedText('reservation_date', 'Reservation date');
                      const farmPeriodLbl = isArFarmPd ? 'الفترة' : 'Period';
                      farmReservationPeriodHtml = '<div class="order-card-farm-reservation" style="font-size: 12px; color: #555; margin: 0 0 10px 0; line-height: 1.4;">' + farmResDateLbl + ': ' + farmPd + ' · ' + farmPeriodLbl + ': ' + farmPeriodLabel + '</div>';
                    }
                  }

                  let productsHtml = '';
                  if (products.length > 0) {
                    // Get category image based on job_id from conversation
                    const categoryId = conversation.job_id || conversation.category_id || null;
                    const categoryImage = categoryId ? (categoryImages[categoryId] || 'assets/images/logo.png') : 'assets/images/logo.png';
                    
                    // Display all products, not just the first one
                    let productsListHtml = '';
                    products.forEach((product, index) => {
                      const productName = resolveOrderLineProductName(product);
                      // Try different property names for product image
                      const productImage = product.main_image ? IMG_BASE + product.main_image : 
                                         (product.image ? IMG_BASE + product.image : '');
                      const productPrice = product.price || '0.00';
                      const productNote = product.note || '';
                      
                      // Handle attachments - same as client_order: support both attachments (array) and attachment (singular)
                      // Manual orders from API may return attachment only; normalize to array for display
                      let attachmentsHtml = '';
                      const attachmentList = (product.attachments && Array.isArray(product.attachments) && product.attachments.length > 0)
                        ? product.attachments
                        : (product.attachment ? [product.attachment] : []);
                      if (attachmentList.length > 0) {
                        const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
                        attachmentsHtml = '<div style="display: flex; gap: 6px; margin-top: 6px; flex-wrap: wrap; align-items: center;">';
                        attachmentList.forEach(att => {
                          const attPath = typeof att === 'string' ? att : (att.path || att.url || att.name || '');
                          if (!attPath) return;
                          const attUrl = attPath.startsWith('http') ? attPath : (IMG_BASE + attPath);
                          const fileName = attPath.split('/').pop() || (typeof att === 'object' && att.name ? att.name : 'file');
                          const ext = (fileName.split('.').pop() || '').toLowerCase();
                          const isImage = imageExts.indexOf(ext) !== -1;
                          if (isImage) {
                            attachmentsHtml += `<img src="${attUrl}" class="chat-image-thumbnail" data-image-url="${attUrl}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #e0e0e0; cursor: pointer;" onerror="this.style.display='none'">`;
                          } else {
                            const fileIcon = ext === 'pdf' ? 'assets/images/pdf.svg' : (['xls', 'xlsx', 'csv'].indexOf(ext) !== -1 ? 'assets/images/excel.svg' : (['doc', 'docx'].indexOf(ext) !== -1 ? 'assets/images/word.svg' : 'assets/images/pdf.svg'));
                            attachmentsHtml += `<a href="${attUrl}" target="_blank" rel="noopener" title="${fileName}" style="display: inline-flex; align-items: center; gap: 4px;"><img src="${fileIcon}" alt="${fileName}" style="width: 40px; height: 40px; object-fit: contain; border-radius: 4px; border: 1px solid #e0e0e0;" onerror="this.src='assets/images/logo.png'"></a>`;
                          }
                        });
                        attachmentsHtml += '</div>';
                      }

                      let farmPinRowHtml = '';
                      // Farm category: show location link once order is approved (any sender: admin, employee, or client).
                      if (isFarmOrderCardEarly && orderStatus == 1) {
                        const pfLat = product.latitude != null && product.latitude !== '' ? parseFloat(product.latitude) : (product.product_latitude != null && product.product_latitude !== '' ? parseFloat(product.product_latitude) : NaN);
                        const pfLng = product.longitude != null && product.longitude !== '' ? parseFloat(product.longitude) : (product.product_longitude != null && product.product_longitude !== '' ? parseFloat(product.product_longitude) : NaN);
                        if (!isNaN(pfLat) && !isNaN(pfLng)) {
                          const pFarmUrl = `https://www.google.com/maps?q=${pfLat},${pfLng}`;
                          farmPinRowHtml = `<div style="margin-top: 10px;"><a href="${pFarmUrl}" target="_blank" rel="noopener noreferrer" class="order-product-farm-location" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); color: #1b5e20; border: 1px solid #81c784; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; box-shadow: 0 2px 4px rgba(46, 125, 50, 0.12);" title="${farmLocTooltip}" aria-label="${farmLocTooltip}"><i class="material-icons" style="font-size: 22px;">place</i><span>${farmLocTooltip}</span></a></div>`;
                        }
                      }
                      
                      productsListHtml += `
                        <div class="order-product-item" style="display: flex; flex-direction: column; gap: 8px; padding: 12px 0; ${index < products.length - 1 ? 'border-bottom: 1px solid #eee;' : ''}">
                          <div style="display: flex; align-items: center; gap: 10px;">
                            ${productImage ? `<img src="${productImage}" alt="${productName}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; flex-shrink: 0;">` : ''}
                            <div style="flex: 1;">
                              <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px;">${productName}</div>
                              <div style="font-size: 12px; color: #666;">${getTranslatedText('price', 'Price')}: ${productPrice}${getCurrencySuffix()}</div>
                              ${getOrderProductQtyPreviewHtml(product)}
                              ${farmReservationPeriodHtml}
                              ${productNote ? `<div style="font-size: 11px; color: #999; margin-top: 2px;">${productNote}</div>` : ''}
                              ${attachmentsHtml}
                              ${farmPinRowHtml}
                            </div>
                            <img src="${categoryImage}" alt="Category" style="width: 30px; height: 30px; object-fit: contain; border-radius: 5px; flex-shrink: 0;" onerror="this.src='assets/images/logo.png'">
                          </div>
                        </div>
                      `;
                    });
                    
                    productsHtml = `
                                    <div class="order-product-preview" style="margin-bottom: 10px;">
                                        ${productsListHtml}
                                    </div>
                                `;
                  } else {
                    // Fallback if no products
                    productsHtml = `
                                    <div class="order-product-preview">
                                        <div style="font-weight: 600;">${getTranslatedText('product', 'Product')}</div>
                                    </div>
                                `;
                  }

                  let statusBadge = '';
                  if (orderStatus == 1) {
                    statusBadge = '<span class="order-status-badge approved">✓ ' + getTranslatedText('approved', 'Approved') + '</span>';
                  } else if (orderStatus == 2) {
                    statusBadge = '<span class="order-status-badge rejected">✗ ' + getTranslatedText('rejected', 'Rejected') + '</span>';
                  }

                  // Show rejection reason in red if order is rejected
                  let rejectionReasonHtml = '';
                  if (orderStatus == 2 && rejectionReason) {
                    rejectionReasonHtml = `
                                    <div style="background: #ffebee; border-left: 4px solid #f44336; padding: 10px; margin: 10px 0; border-radius: 4px;">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span style="font-size: 18px;">⚠</span>
                                            <div>
                                                <div style="font-weight: 600; color: #f44336; font-size: 13px;">${getTranslatedText('rejection_reason', 'Rejection Reason:')}</div>
                                                <div style="color: #f44336; font-size: 13px; margin-top: 4px;">${rejectionReason}</div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                  }

                  let actionButtons = '';
                  // Orders can be sent by users/admins/employees (manual orders) or clients
                  // Buttons should show to clients (user_type_id = 3) for pending orders
                  // Show buttons if:
                  // 1. Order is pending (status = 0)
                  // 2. Order has order_id
                  // 3. Current user is logged in as a client (user_type_id = 3)
                  // 4. Order is for this client (either sent by client OR sent by admin/employee for this client)
                  const isPending = orderStatus == 0;
                  const hasOrderId = orderId && orderId !== '';
                  const userTypeId = parseInt(getUserTypeId()) || 0;
                  const isClient = userTypeId === 3;
                  
                  // Check if order was sent by current client
                  const orderSenderId = reply.sender_id ? parseInt(reply.sender_id) : null;
                  const isOrderFromCurrentClient = (orderSenderId !== null && clientId !== null && orderSenderId === clientId);
                  
                  // Check if order sender is admin/employee (user_type_id = 1 or 2)
                  const orderSenderUserTypeId = reply.sender_user_type_id ? parseInt(reply.sender_user_type_id) : null;
                  const isOrderFromAdminEmployee = (orderSenderUserTypeId === 1 || orderSenderUserTypeId === 2);

                  // Show buttons to clients: order_status 0 = pending, 1 = approved (show Pay Now only if not paid), 2 = rejected (no button)
                  // - Hide Pay Now when order is paid: orders.payment_method_id !== 0
                  const showPayButton = (orderStatus === 0 || orderStatus === 1) && hasOrderId && isClient && isOrderFromCurrentClient && !isOrderPaid;
                  if (showPayButton) {
                    actionButtons = `
                                    <div class="order-action-buttons">
                                        <button class="btn-accept-order" data-reply-id="${reply.id}" data-order-id="${orderId || ''}">${getTranslatedText('pay_now', 'Pay Now')}</button>
                                    </div>
                                `;
                  } else if (isPending && hasOrderId && isClient && isOrderFromAdminEmployee) {
                    // Manual order: show Accept and Reject
                    actionButtons = `
                                    <div class="order-action-buttons">
                                        <button class="btn-accept-order" data-reply-id="${reply.id}" data-order-id="${orderId || ''}">${getTranslatedText('accept', 'Accept')}</button>
                                        <button class="btn-reject-order" data-reply-id="${reply.id}" data-order-id="${orderId || ''}">${getTranslatedText('reject', 'Reject')}</button>
                                    </div>
                                `;
                  }

                  // Determine order title - show serial number only if approved
                  const orderTitle = orderStatus == 1 && orderNumber ?
                    `${getTranslatedText('order_number', 'Order #')}${orderNumber}` :
                    getTranslatedText('new_request', 'New Request');

                  // Determine which side to show order on based on sender's user type
                  // For admin/user (user_type_id = 1 or 2):
                  //   - Orders from clients (sender_user_type_id = 3) → LEFT side
                  //   - Orders from admin/employee (sender_user_type_id = 1 or 2) → RIGHT side
                  // For client (user_type_id = 3):
                  //   - Their own orders → RIGHT side
                  //   - Orders from admin/employee → LEFT side
                  let isOrderFromCurrentUser = false;
                  const currentUserTypeId = parseInt(getUserTypeId()) || 0;
                  
                  if (currentUserTypeId === 1 || currentUserTypeId === 2) {
                    // Current user is admin/employee
                    // Orders from clients (user_type_id = 3) go on LEFT
                    // Orders from admin/employee (user_type_id = 1 or 2) go on RIGHT
                    if (orderSenderUserTypeId === 3) {
                      // Order from client → show on LEFT
                      isOrderFromCurrentUser = false;
                    } else if (orderSenderUserTypeId === 1 || orderSenderUserTypeId === 2) {
                      // Order from admin/employee → show on RIGHT
                      isOrderFromCurrentUser = true;
                    } else {
                      // Fallback: use senderId comparison if user_type_id not available
                      isOrderFromCurrentUser = (orderSenderId !== null && clientId !== null && orderSenderId !== clientId);
                    }
                  } else {
                    // Current user is client (user_type_id = 3)
                    // Their own orders → RIGHT side
                    isOrderFromCurrentUser = (orderSenderId !== null && clientId !== null && orderSenderId === clientId);
                  }
                  
                  const orderCardClass = isOrderFromCurrentUser ? 'order-card-right' : 'order-card-left';
                  const orderColClass = isOrderFromCurrentUser ? 'col-12 col-md-4 offset-md-8' : 'col-12 col-md-4';
                  
                  // Badge when order_status = 0 and has order_id
                  // Client order (sent by client): admin already approved, client chooses payment → show "Approved"
                  // Manual order (sent by admin/employee): waiting for client to Accept/Reject → show "Pending Approval"
                  // Admin viewing any pending order → show "Pending Approval"
                  let pendingBadge = '';
                  if (orderStatus == 0 && orderId && orderId !== '') {
                    if (isClient && isOrderFromCurrentClient) {
                      pendingBadge = '<span class="order-status-badge approved">✓ ' + getTranslatedText('approved', 'Approved') + '</span>';
                    } else {
                      pendingBadge = '<span class="order-status-badge" style="background: #ff9800; color: #fff;">' + getTranslatedText('pending_approval', 'Pending Approval') + '</span>';
                    }
                  }
                  
                  // QR Code removed from chat display (kept in data for other uses)
                  
                  // Order / delivery location: only from order JSON (merged from orders table) — unchanged behavior
                  const ordLat3 = orderData.latitude != null && orderData.latitude !== '' ? parseFloat(orderData.latitude) : NaN;
                  const ordLng3 = orderData.longitude != null && orderData.longitude !== '' ? parseFloat(orderData.longitude) : NaN;
                  const hasOrderLoc3 = !isNaN(ordLat3) && !isNaN(ordLng3);
                  const mapUrl3 = hasOrderLoc3 ? `https://www.google.com/maps?q=${ordLat3},${ordLng3}` : '';
                  const viewOnMapText3 = getTranslatedText('view_on_map', 'View on map');
                  const locationIconHtml3 = hasOrderLoc3 ? `<span class="order-card-location-icon" style="display: inline-flex; align-items: center; margin-left: 6px;" title="${viewOnMapText3}"><i class="material-icons" style="font-size: 18px; color: #1976d2;">location_on</i></span>` : '';
                  const locationButtonHtml3 = hasOrderLoc3 ? `<div style="margin-top: 8px;"><a href="${mapUrl3}" target="_blank" rel="noopener noreferrer" class="btn-order-view-map" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #e3f2fd; color: #1976d2; border: 1px solid #90caf9; border-radius: 8px; font-size: 12px; text-decoration: none;"><i class="material-icons" style="font-size: 16px;">location_on</i>${viewOnMapText3}</a></div>` : '';

                  const orderHtml = `
		  <div class="row no-gutters chat-message-row" id="chat-msg-${reply.id}" data-reply-id="${reply.id}">
                                    <div class="${orderColClass}">
                                        <div class="order-message-card ${orderCardClass}" data-reply-id="${reply.id}">
                                            ${replyQuoteHtml}
                                            <div class="order-card-header">
                                                <div class="order-card-title">${orderTitle}${locationIconHtml3}</div>
                                                ${statusBadge || pendingBadge}
			  </div>
                                            ${productsHtml}
                                            ${orderReceiptDateLine(orderDate)}
                                            <div class="order-card-total">${getTranslatedText('total', 'Total')}: ${orderTotal}${getCurrencySuffix()}</div>
                                            ${locationButtonHtml3}
                                            ${rejectionReasonHtml}
                                            ${actionButtons}
                                            <div class="order-card-time">${(currentUserTypeId === 1 || currentUserTypeId === 2) && senderDisplayName ? timeStr + ' · ' + senderDisplayName : timeStr}</div>
			</div>
		  </div>
                                </div>
                            `;
                  // console.log('Generated order HTML:', orderHtml);
                  html += orderHtml;
                  return; // Skip to next message, don't render as regular message
                } catch (e) {
                  // Fallback to regular message if JSON parsing fails
                  html += `
                        <div class="row no-gutters chat-message-row" id="chat-msg-${reply.id}" data-reply-id="${reply.id}" style="margin-bottom: 10px; clear: both;">
                            <div class="col-12 col-md-${isFromCurrentUser ? '3 offset-md-9' : '3'}" style="display: flex; ${isFromCurrentUser ? 'justify-content: flex-end;' : 'justify-content: flex-start;'}">
                                <div class="chat-bubble ${messageClass}" style="max-width: 85%;">
                                    ${replyQuoteHtml}
                                    ${messageText.replace(/\n/g, '<br>')}
                                    <div class="message-time" style="font-size: 11px; color: #999; margin-top: 4px;">${(currentUserTypeId === 1 || currentUserTypeId === 2) && senderDisplayName ? timeStr + ' · ' + senderDisplayName : timeStr}</div>
                                </div>
                            </div>
                        </div>
                        `;
                  return; // Skip to next message
                }
              }

              // Handle location messages
              // Check if message_type is 'location'
              if (reply.message_type === 'location') {
                // Try to get coordinates from latitude/longitude fields first
                let lat = null;
                let lng = null;
                
                if (reply.latitude != null && reply.longitude != null) {
                  lat = parseFloat(reply.latitude);
                  lng = parseFloat(reply.longitude);
                } else if (reply.message) {
                  // Extract coordinates from message text (e.g., "31.881533, 35.857659")
                  const coordinatesPattern = /(\d+\.\d+),\s*(\d+\.\d+)/;
                  const match = reply.message.trim().match(coordinatesPattern);
                  if (match) {
                    lat = parseFloat(match[1]);
                    lng = parseFloat(match[2]);
                  }
                }
                
                if (lat != null && lng != null && !isNaN(lat) && !isNaN(lng)) {
                  // Google Maps URL for opening in new tab
                  const mapUrl = `https://www.google.com/maps?q=${lat},${lng}`;
                  const mapId = `location-map-${reply.id || Date.now()}-${Math.random().toString(36).substr(2, 9)}`;

                  // Try to get address from message if available, otherwise use coordinates
                  let locationText = reply.message && reply.message.trim() ? reply.message : `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                  
                  // For user_type_id 1 or 2, don't show coordinates even if they're in the message
                  const coordinatesPattern = /^\d+\.\d+,\s*\d+\.\d+$/;
                  if ((currentUserTypeId === 1 || currentUserTypeId === 2) && coordinatesPattern.test(locationText.trim())) {
                    locationText = ''; // Hide coordinates for admin/employee
                  }

                  html += `
                                <div class="row no-gutters chat-message-row" id="chat-msg-${reply.id}" data-reply-id="${reply.id}" style="margin-bottom: 10px; clear: both;">
                                    <div class="col-12 col-md-${isFromCurrentUser ? '3 offset-md-9' : '3'}" style="display: flex; ${isFromCurrentUser ? 'justify-content: flex-end;' : 'justify-content: flex-start;'} align-items: flex-end;">
                                        <div class="chat-bubble ${messageClass} location-bubble" style="max-width: 85%; min-width: 280px;">
                                            ${replyQuoteHtml}
                                            <div class="location-message-content" style="width: 100%; position: relative;">
                                                <div class="location-map-preview" id="${mapId}" style="width: 100%; min-height: 200px; height: 200px; background: #e0e0e0; border-radius: 8px 8px 0 0; overflow: hidden; position: relative; margin: 0; padding: 0;">
                                                </div>
                                                <div style="position: absolute; top: 8px; right: 8px; background: rgba(255,255,255,0.95); padding: 6px 10px; border-radius: 4px; font-size: 12px; color: #075e54; font-weight: 500; box-shadow: 0 2px 4px rgba(0,0,0,0.2); display: flex; align-items: center; gap: 4px; z-index: 1000; pointer-events: auto;">
                                                    <a href="${mapUrl}" target="_blank" rel="noopener noreferrer" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 4px;">
                                                        <i class="material-icons" style="font-size: 16px; vertical-align: middle;">open_in_new</i> Open in Maps
                                                    </a>
                                                </div>
                                                <div class="location-info-content" style="padding: 12px; background: ${isFromCurrentUser ? '#dcf8c6' : '#fff'}; border-radius: 0 0 8px 8px; border-top: none;">
                                                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                                                        <i class="material-icons" style="font-size: 20px; color: #9c27b0;">location_on</i>
                                                        <span style="font-weight: 500; font-size: 14px; color: #075e54;">Location</span>
                                                    </div>
                                                    ${locationText && locationText !== `${lat.toFixed(6)}, ${lng.toFixed(6)}` && locationText.trim() !== '' ? `<div style="font-size: 13px; color: #333; margin-bottom: 4px; word-break: break-word;">${locationText}</div>` : ''}
                                                    ${currentUserTypeId !== 1 && currentUserTypeId !== 2 ? `<div style="font-size: 11px; color: #999; font-family: monospace;">
                                                        ${lat.toFixed(6)}, ${lng.toFixed(6)}
                                                    </div>` : ''}
                                                </div>
                                            </div>
                                            <div class="message-time" style="font-size: 11px; color: #999; margin-top: 4px; text-align: right; padding: 0 12px 8px 12px;">${(currentUserTypeId === 1 || currentUserTypeId === 2) && senderDisplayName ? timeStr + ' · ' + senderDisplayName : timeStr}</div>
                                        </div>
                                    </div>
                                </div>
                            `;

                  // Initialize map after HTML is added
                  setTimeout(function() {
                    const mapElement = document.getElementById(mapId);
                    if (mapElement && typeof L !== 'undefined') {
                      const map = L.map(mapId, {
                        zoomControl: true,
                        dragging: true,
                        touchZoom: true,
                        doubleClickZoom: true,
                        scrollWheelZoom: false,
                        boxZoom: false,
                        keyboard: false
                      }).setView([lat, lng], 15);

                      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors',
                        maxZoom: 19
                      }).addTo(map);

                      const redIcon = L.divIcon({
                        className: 'custom-marker',
                        html: '<div style="background-color: #ff0000; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                        iconSize: [20, 20],
                        iconAnchor: [10, 10]
                      });

                      L.marker([lat, lng], {
                        icon: redIcon
                      }).addTo(map);
                    }
                  }, 100);
                  // console.log(`Reply ${index + 1} (location) - HTML added`);
                  return; // Skip to next message, don't render as regular message
                }
              }

              // Handle regular text and other message types (sender name next to time for admin/user)
              const alignmentClass = isFromCurrentUser ? 'col-md-3 offset-md-9' : 'col-md-3';
              const timeAndSender = (currentUserTypeId === 1 || currentUserTypeId === 2) && senderDisplayName ? (timeStr + ' · ' + senderDisplayName) : timeStr;
              html += `
                        <div class="row no-gutters chat-message-row" id="chat-msg-${reply.id}" data-reply-id="${reply.id}" style="margin-bottom: 10px; clear: both;">
                            <div class="col-12 ${alignmentClass}" style="display: flex; ${isFromCurrentUser ? 'justify-content: flex-end;' : 'justify-content: flex-start;'} align-items: flex-end;">
                                <div class="chat-bubble ${messageClass}" style="max-width: 85%;">
                                    ${replyQuoteHtml}
                                    ${displayMessage.replace(/\n/g, '<br>')}
                                    ${hasAttachment ? attachmentHtml : ''}
                                    <div class="message-time" style="font-size: 11px; color: #999; margin-top: 4px;">${timeAndSender}</div>
                                </div>
                            </div>
                        </div>
                    `;
              // console.log(`Reply ${index + 1} (regular) - HTML added, length now: ${html.length}`);
            }
          });
        }

        // console.log('Final HTML length:', html.length);
        // console.log('Total replies processed:', replies ? replies.length : 0);
        // console.log('HTML contains order cards:', html.includes('order-message-card'));
        // console.log('HTML contains product cards:', html.includes('product-message-card'));
        // console.log('HTML contains chat bubbles:', html.includes('chat-bubble'));

        // Smooth update: preserve scroll position if user is not at bottom
        const wasAtBottom = isScrolledToBottom();
        const oldScrollTop = $('#messagesContainer').scrollTop();
        const oldScrollHeight = $('#messagesContainer')[0].scrollHeight;
        
        // Replace HTML
        $('#messagesContainer').html(html);
        appendMessageActionIcons();

        setTimeout(function() {
          initReplyQuoteMaps();
        }, 100);
        
        // Track rendered message IDs
        if (replies && replies.length > 0) {
          replies.forEach(function(reply) {
            const replyId = reply.id ? String(reply.id) : null;
            if (replyId) {
              renderedMessageIds.add(replyId);
              lastRenderedMessageId = replyId;
            }
          });
        }
        
        // Restore scroll position if user was not at bottom
        setTimeout(function() {
          if (!wasAtBottom && oldScrollTop > 0) {
            const newScrollHeight = $('#messagesContainer')[0].scrollHeight;
            const scrollDiff = newScrollHeight - oldScrollHeight;
            $('#messagesContainer').scrollTop(oldScrollTop + scrollDiff);
          }
        }, 10);

        // Update background height after messages are rendered
        setTimeout(function() {
          updateMessagesBackgroundHeight();
        }, 100);

        // Initialize WhatsApp-like custom voice message players
        initializeVoicePlayers();

        // Add image load listeners to scroll after images finish loading
        const images = $('#messagesContainer img');
        let imagesLoaded = 0;
        const totalImages = images.length;
        
        if (totalImages > 0) {
          images.on('load', function() {
            imagesLoaded++;
            // Scroll to last message only when all images are loaded
            if (imagesLoaded === totalImages) {
              setTimeout(function() {
                autoScrollToBottom();
              }, 100);
            }
          });
          
          // Also handle images that may have already loaded
          images.each(function() {
            if (this.complete) {
              imagesLoaded++;
            }
          });
          
          // If all images are already loaded, scroll immediately
          if (imagesLoaded === totalImages) {
            setTimeout(function() {
              autoScrollToBottom();
            }, 100);
          }
        }

        // CRITICAL: Force visibility immediately after HTML is set (for mobile only)
        function forceCardVisibility() {
          const isMobile = $(window).width() <= 768;
          const allCards = $('#messagesContainer .order-message-card, #messagesContainer .product-message-card');

          console.log('Forcing visibility for cards. Mobile:', isMobile, 'Cards found:', allCards.length);

          // Only apply aggressive fixes on mobile
          if (isMobile) {
            allCards.each(function() {
              const cardEl = this;
              const $card = $(this);

              // Force card visibility on mobile
              cardEl.style.setProperty('display', 'block', 'important');
              cardEl.style.setProperty('visibility', 'visible', 'important');
              cardEl.style.setProperty('opacity', '1', 'important');
              cardEl.style.setProperty('width', '100%', 'important');
              cardEl.style.setProperty('max-width', '100%', 'important');
              cardEl.style.setProperty('min-height', '50px', 'important');
              cardEl.style.setProperty('height', 'auto', 'important');
              cardEl.style.setProperty('margin-left', '0', 'important');
              cardEl.style.setProperty('margin-right', '0', 'important');
              cardEl.style.setProperty('position', 'relative', 'important');
              cardEl.style.setProperty('z-index', '2', 'important');

              // Fix all parent containers on mobile
              let parent = cardEl.parentElement;
              while (parent && parent !== document.body) {
                const $parent = $(parent);
                if ($parent.hasClass('col-12') || $parent.hasClass('col-md-4') ||
                  $parent.hasClass('row') || $parent.hasClass('no-gutters') ||
                  parent.classList.contains('col-12') || parent.classList.contains('col-md-4')) {
                  parent.style.setProperty('display', 'block', 'important');
                  parent.style.setProperty('width', '100%', 'important');
                  parent.style.setProperty('max-width', '100%', 'important');
                  parent.style.setProperty('margin-left', '0', 'important');
                  parent.style.setProperty('margin-right', '0', 'important');
                  parent.style.setProperty('padding', '0', 'important');
                  parent.style.setProperty('min-height', 'auto', 'important');
                  parent.style.setProperty('height', 'auto', 'important');
                  parent.style.setProperty('overflow', 'visible', 'important');
                }
                parent = parent.parentElement;
              }
            });

            // Also fix row containers on mobile
            $('#messagesContainer .row.no-gutters').each(function() {
              const rowEl = this;
              const hasCard = $(this).find('.order-message-card, .product-message-card').length > 0;
              if (hasCard) {
                rowEl.style.setProperty('display', 'block', 'important');
                rowEl.style.setProperty('width', '100%', 'important');
                rowEl.style.setProperty('max-width', '100%', 'important');
                rowEl.style.setProperty('margin', '0', 'important');
                rowEl.style.setProperty('padding', '0', 'important');
                rowEl.style.setProperty('min-height', 'auto', 'important');
                rowEl.style.setProperty('height', 'auto', 'important');
                rowEl.style.setProperty('overflow', 'visible', 'important');
              }
            });
          } else {
            // On desktop, just ensure basic visibility without forcing widths
            allCards.each(function() {
              const cardEl = this;
              cardEl.style.setProperty('display', 'block', 'important');
              cardEl.style.setProperty('visibility', 'visible', 'important');
              cardEl.style.setProperty('opacity', '1', 'important');
            });
          }
        }

        // Force visibility immediately and after a short delay (only applies fixes on mobile)
        forceCardVisibility();
        setTimeout(forceCardVisibility, 50);
        setTimeout(forceCardVisibility, 200);

        // Ensure all messages are visible
        setTimeout(function() {
          const allMessages = $('#messagesContainer .chat-bubble, #messagesContainer .order-message-card, #messagesContainer .product-message-card');
          // console.log('Total messages rendered in DOM:', allMessages.length);
          // console.log('Expected messages:', replies ? replies.length : 0);

          if (allMessages.length !== (replies ? replies.length : 0)) {
            console.warn('MISMATCH: Not all messages were rendered!');
          }
        }, 100);

        // Auto-scroll to bottom after messages are rendered
        setTimeout(function() {
          autoScrollToBottom();
        }, 100);
      }

      // Send message
      let isSendingMessage = false; // Flag to prevent duplicate sends
      var pendingReplyToMessageId = null;
      function findReplyByIdInCurrentConversation(replyId) {
        if (!replyId || !currentConversationId || !conversations || !conversations.length) return null;
        var conv = conversations.find(function(c) { return String(c.conversation_id) === String(currentConversationId); });
        if (!conv || !conv.replies) return null;
        return conv.replies.find(function(r) { return String(r.id) === String(replyId); }) || null;
      }
      function getReplyPreviewLabel(reply) {
        if (!reply) return '';
        var mt = reply.message_type || 'text';
        if (mt === 'voice') return (typeof getTranslatedText === 'function') ? getTranslatedText('voice_message', 'Voice message') : 'Voice message';
        if (mt === 'image') return (typeof getTranslatedText === 'function') ? getTranslatedText('image', 'Image') : 'Image';
        if (mt === 'video') return (typeof getTranslatedText === 'function') ? getTranslatedText('video', 'Video') : 'Video';
        if (mt === 'pdf' || mt === 'file') return (typeof getTranslatedText === 'function') ? getTranslatedText('file', 'File') : 'File';
        if (mt === 'location') return (typeof getTranslatedText === 'function') ? getTranslatedText('location', 'Location') : 'Location';
        if (mt === 'product') {
          try {
            var po = JSON.parse(reply.message || '{}');
            if (po && po.name) {
              var pl = String(po.name);
              if (po.selected_option) pl += ' · ' + po.selected_option;
              var pr = po.selected_price != null ? po.selected_price : po.price;
              if (pr !== undefined && pr !== '') pl += ' · ' + pr + getCurrencySuffix();
              return pl.length > 100 ? pl.slice(0, 97) + '\u2026' : pl;
            }
          } catch (e) {}
          return (typeof getTranslatedText === 'function') ? getTranslatedText('product', 'Product') : 'Product';
        }
        if (mt === 'order' || mt === 'client_order') {
          try {
            var oo = JSON.parse(reply.message || '{}');
            var names = [];
            if (oo.products && oo.products.length) {
              oo.products.forEach(function(p) {
                var n = p.product_name || p.product_name_custom || p.name;
                if (n) names.push(String(n));
              });
            }
            var line = names.length ? names.slice(0, 2).join(', ') + (names.length > 2 ? '\u2026' : '') : '';
            if (!line && oo.total) line = getTranslatedText('total', 'Total') + ': ' + oo.total + getCurrencySuffix();
            if (!line) line = 'Order';
            return line.length > 100 ? line.slice(0, 97) + '\u2026' : line;
          } catch (e2) {}
          return 'Order';
        }
        var txt = reply.message || '';
        if (txt.length > 100) return txt.slice(0, 97) + '\u2026';
        return txt;
      }
      function clearPendingReply() {
        pendingReplyToMessageId = null;
        $('#chatReplyPreviewBar').hide();
        $('#chatReplyPreviewName').text('');
        $('#chatReplyPreviewText').text('');
      }
      function setPendingReplyFromReply(reply) {
        if (!reply || !reply.id) return;
        pendingReplyToMessageId = String(reply.id);
        var name = reply.senderName || reply.sender_name || '';
        $('#chatReplyPreviewName').text(name);
        $('#chatReplyPreviewText').text(getReplyPreviewLabel(reply));
        $('#chatReplyPreviewBar').css('display', 'block');
      }
      function appendReplyToFormData(formData) {
        if (pendingReplyToMessageId) {
          formData.append('reply_to_message_id', pendingReplyToMessageId);
        }
      }
      function hideReplyActionMenu() {
        $('#chatReplyActionMenu').hide().attr('aria-hidden', 'true');
        $('#chatReplyActionMenu').data('targetReplyId', null);
      }
      function showReplyActionMenuAt(clientX, clientY, replyId) {
        var $m = $('#chatReplyActionMenu');
        var label = (typeof getTranslatedText === 'function') ? getTranslatedText('reply', 'Reply') : 'Reply';
        $('#chatReplyActionMenuReplyLabel').text(label);
        $m.data('targetReplyId', replyId);
        var mw = 180;
        var mh = 56;
        var x = Math.max(8, Math.min(clientX, window.innerWidth - mw - 8));
        var y = Math.max(8, Math.min(clientY, window.innerHeight - mh - 8));
        $m.css({ left: x, top: y });
        $m.attr('aria-hidden', 'false');
        $m.attr('dir', document.documentElement.getAttribute('dir') || 'ltr');
        $m.show();
      }
      function appendMessageActionIcons() {
        $('#messagesContainer .chat-bubble, #messagesContainer .order-message-card, #messagesContainer .product-message-card').each(function() {
          var $msg = $(this);
          if ($msg.find('.chat-message-action-icon').length) return;
          $msg.append('<button type="button" class="chat-message-action-icon" aria-label="' + ((typeof getTranslatedText === 'function') ? getTranslatedText('reply', 'Reply') : 'Reply') + '"><i class="material-icons">expand_more</i></button>');
        });
      }
      $(document).on('click', function(e) {
        if ($(e.target).closest('#chatReplyActionMenu').length) return;
        hideReplyActionMenu();
      });
      $(document).on('click', '.chat-message-action-icon', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $msg = $(this).closest('.chat-bubble, .order-message-card, .product-message-card');
        var rid = $msg.data('reply-id') || $msg.closest('.chat-message-row').data('reply-id');
        if (!rid) return;
        var rect = this.getBoundingClientRect();
        showReplyActionMenuAt(rect.left, rect.bottom + 6, rid);
      });
      $(document).on('click', '#chatReplyPreviewCancel', function(e) {
        e.preventDefault();
        clearPendingReply();
      });
      $(document).on('click', '#chatReplyActionMenuReply', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var rid = $('#chatReplyActionMenu').data('targetReplyId');
        hideReplyActionMenu();
        if (!rid) return;
        var rep = findReplyByIdInCurrentConversation(rid);
        if (rep) setPendingReplyFromReply(rep);
      });
      $(document).on('click', '#messagesContainer .chat-bubble, #messagesContainer .order-message-card, #messagesContainer .product-message-card', function(e) {
        var $t = $(e.target);
        if ($t.closest('.chat-reply-quote').length) return;
        if ($t.closest('a, button, input, textarea, [role="button"], .btn-accept-order, .btn-reject-order, .btn-order-view-map, .order-product-farm-location, .chat-image-thumbnail').length) return;
        if ($t.closest('.leaflet-container, .location-map-preview, .leaflet-popup').length) return;
        if ($t.closest('.voice-message-player').length) return;
        if ($t.closest('.video-message-player').length) return;
        if ($t.closest('.file-message').length) return;
        var rid = $(this).data('reply-id') || $(this).closest('.chat-message-row').data('reply-id');
        if (!rid) return;
        e.preventDefault();
        e.stopPropagation();
        showReplyActionMenuAt(e.clientX, e.clientY, rid);
      });
      $(document).on('click', '.chat-reply-quote', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var sid = $(this).data('scroll-to-msg');
        if (!sid) return;
        var el = document.getElementById('chat-msg-' + sid);
        if (el && typeof el.scrollIntoView === 'function') {
          el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      });
      var chatReplySwipeStartX = null;
      var chatReplySwipeStartY = null;
      var chatReplySwipeRow = null;
      $(document).on('touchstart', '#messagesContainer .chat-message-row', function(e) {
        if (e.touches.length !== 1) return;
        var $t = $(e.target);
        if (!$t.closest('.chat-bubble, .order-message-card, .product-message-card').length) {
          chatReplySwipeStartX = null;
          chatReplySwipeRow = null;
          return;
        }
        chatReplySwipeRow = $(this);
        chatReplySwipeStartX = e.touches[0].clientX;
        chatReplySwipeStartY = e.touches[0].clientY;
      });
      $(document).on('touchend touchcancel', function(e) {
        if (chatReplySwipeStartX == null || !chatReplySwipeRow || !chatReplySwipeRow.length) return;
        var te = e.changedTouches && e.changedTouches[0];
        if (!te) {
          chatReplySwipeStartX = null;
          chatReplySwipeRow = null;
          return;
        }
        var dx = te.clientX - chatReplySwipeStartX;
        var dy = Math.abs(te.clientY - (chatReplySwipeStartY || te.clientY));
        var row = chatReplySwipeRow;
        chatReplySwipeStartX = null;
        chatReplySwipeStartY = null;
        chatReplySwipeRow = null;
        if (Math.abs(dx) < 50 || dy > 45) return;
        var rid = row.data('reply-id');
        if (!rid) return;
        var rep = findReplyByIdInCurrentConversation(rid);
        if (rep) setPendingReplyFromReply(rep);
      });
      $(document).on('contextmenu', '#messagesContainer .chat-bubble, #messagesContainer .order-message-card, #messagesContainer .product-message-card', function(e) {
        var $t = $(e.target);
        if ($t.closest('a, button, input, textarea, [role="button"], .btn-accept-order, .btn-reject-order, .btn-order-view-map, .order-product-farm-location, .chat-image-thumbnail').length) return;
        if ($t.closest('.leaflet-container, .location-map-preview, .leaflet-popup').length) return;
        if ($t.closest('.voice-message-player').length) return;
        var rid = $(this).data('reply-id') || $(this).closest('.chat-message-row').data('reply-id');
        if (!rid) return;
        e.preventDefault();
        showReplyActionMenuAt(e.clientX, e.clientY, rid);
      });
      function sendMessage() {
        // Prevent duplicate sends
        if (isSendingMessage) {
          // console.log('Message already being sent, ignoring duplicate call');
          return;
        }

        if (!currentClientId || !currentConversationId) {
          showSelectConversationWarning();
          return;
        }

        const message = $('#messageInput').val().trim();
        if (!message) return;

        // Find conversation to get category_id
        const conv = conversations.find(c => c.conversation_id == currentConversationId);
        if (!conv) return;

        // Set flag to prevent duplicate sends
        isSendingMessage = true;

        // Disable input and show loading
        $('#messageInput').prop('disabled', true);
        $('#sendBtn').addClass('loading');
        $('#sendBtn i').hide();
        $('#sendBtn .loading-spinner').show();

        // Get user_type_id to determine correct IDs to send
        const userTypeId = parseInt(getUserTypeId()) || 0;
        
        // For user_type 1 (admin) or 2 (employee), use conversation's client_id, not logged-in user's ID
        // The conversation's client_id is the actual client in the conversation
        // This ensures messages are added to the existing conversation, not creating a new one
        const clientIdForMessage = ((userTypeId === 1 || userTypeId === 2) && conv.client_id) ? conv.client_id : currentClientId;
        
        const formData = new FormData();
        formData.append('client_id', clientIdForMessage);
        formData.append('category_id', conv.job_id);
        formData.append('message_type', 'text');
        formData.append('message', message);
        // Always use logged-in user as sender - this is the key to showing messages on the right side
        formData.append('sender_id', currentClientId);
        formData.append('created_by', currentClientId);
        // Send user_type_id to help API determine if sender is client or admin/employee
        formData.append('user_type_id', userTypeId);
        
        // For admin/employee, also send user_id (for backward compatibility)
        if (userTypeId === 1 || userTypeId === 2) {
          formData.append('user_id', currentClientId);
        }
        appendReplyToFormData(formData);
        
        // Debug logging
        console.log('Sending message - Debug:', {
          currentClientId: currentClientId,
          userTypeId: userTypeId,
          clientIdForMessage: clientIdForMessage,
          sender_id_sent: currentClientId
        });

        $.ajax({
          url: API_BASE + 'conversation_reply_mobile_api.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success') {
              $('#messageInput').val('');
              clearPendingReply();
              // Reload conversations and then select to show new message
              loadConversations().then(function() {
                if (currentConversationId) {
                  selectConversation(currentConversationId);
                }
              }).catch(function(error) {
                console.error('Error reloading conversations:', error);
                // Still try to select conversation
                if (currentConversationId) {
                  selectConversation(currentConversationId);
                }
              });
            } else {
              alert('Failed to send message: ' + (response.message || 'Unknown error'));
            }
          },
          error: function(xhr, status, error) {
            console.error('Error sending message:', error);
            alert('Failed to send message. Please try again.');
          },
          complete: function() {
            $('#messageInput').prop('disabled', false);
            $('#sendBtn').removeClass('loading');
            $('#sendBtn i').show();
            $('#sendBtn .loading-spinner').hide();
            // Reset flag after request completes
            isSendingMessage = false;
          }
        });
      }

      // Voice Recording Variables
      let mediaRecorder = null;
      let audioChunks = [];
      let recordingTimer = null;
      let recordingStartTime = null;
      let isRecording = false;
      let recordingStream = null;
      let shouldSendRecording = true;
      let shouldSendDirectly = false; // Flag to send directly without preview
      let initialTouchY = null;
      let currentTouchY = null;
      let currentAudioBlob = null;

      // Start voice recording
      function startVoiceRecording() {
        if (!currentClientId || !currentConversationId) {
          showSelectConversationWarning();
          return;
        }

        if (isRecording) return;

        // Hide any existing preview when starting a new recording
        hideRecordingPreview();

        navigator.mediaDevices.getUserMedia({
            audio: true
          })
          .then(function(stream) {
            recordingStream = stream;
            // Try to use m4a format, fallback to webm if not supported
            let mimeType = 'audio/mp4'; // Try m4a first
            if (!MediaRecorder.isTypeSupported('audio/mp4')) {
              mimeType = 'audio/webm'; // Fallback to webm
            }
            mediaRecorder = new MediaRecorder(stream, {
              mimeType: mimeType
            });
            audioChunks = [];
            shouldSendRecording = true;
            shouldSendDirectly = false; // Reset flag when starting new recording

            mediaRecorder.ondataavailable = function(event) {
              audioChunks.push(event.data);
            };

            mediaRecorder.onstop = function() {
              // Stop all tracks
              if (recordingStream) {
                recordingStream.getTracks().forEach(track => track.stop());
                recordingStream = null;
              }

              if (shouldSendRecording && audioChunks.length > 0) {
                // Create audio blob - use m4a if available, otherwise webm
                const blobType = mediaRecorder.mimeType.includes('mp4') ? 'audio/mp4' : 'audio/webm';
                const fileExtension = blobType === 'audio/mp4' ? 'm4a' : 'webm';
                const audioBlob = new Blob(audioChunks, {
                  type: blobType
                });
                // console.log('onstop: Created blob, size:', audioBlob.size, 'type:', blobType);
                currentAudioBlob = audioBlob;
                currentAudioBlob.extension = fileExtension; // Store extension for later use

                // Reset audioChunks for next recording
                audioChunks = [];

                // Check if should send directly or show preview
                if (shouldSendDirectly) {
                  // Send directly
                  sendVoiceMessage(audioBlob);
                  shouldSendDirectly = false; // Reset flag
                } else {
                  // Show preview when stopped
                  showRecordingPreview(audioBlob);
                }
              } else {
                // Canceled - discard recording
                // console.log('Recording canceled');
                currentAudioBlob = null;
                audioChunks = [];
                shouldSendDirectly = false; // Reset flag
              }
            };

            mediaRecorder.start();
            isRecording = true;
            recordingStartTime = Date.now();

            // Update UI
            $('#micBtn').addClass('recording');
            $('#voiceRecordingIndicator').show().removeClass('cancel-mode');
            $('#cancelRecordingHint').hide();
            $('#stopRecordingBtn').show();
            $('#sendRecordingBtn').show();
            updateRecordingTime();

            // Start timer
            recordingTimer = setInterval(updateRecordingTime, 1000);
          })
          .catch(function(error) {
            console.error('Error accessing microphone:', error);
            alert('تعذر الوصول إلى الميكروفون. يرجى التحقق من الصلاحيات.');
          });
      }

      // Stop voice recording
      function stopVoiceRecording(send = true) {
        if (!isRecording || !mediaRecorder) return;

        shouldSendRecording = send;

        // Stop the recording - this will trigger onstop event
        if (mediaRecorder.state === 'recording') {
          mediaRecorder.stop();
        }

        // Update UI immediately
        isRecording = false;
        $('#micBtn').removeClass('recording');
        $('#voiceRecordingIndicator').hide().removeClass('cancel-mode');
        $('#cancelRecordingHint').hide();
        $('#stopRecordingBtn').hide();
        $('#sendRecordingBtn').hide();

        if (recordingTimer) {
          clearInterval(recordingTimer);
          recordingTimer = null;
        }

        recordingStartTime = null;
        initialTouchY = null;
        currentTouchY = null;
      }

      // Cancel voice recording
      function cancelVoiceRecording() {
        stopVoiceRecording(false);
        hideRecordingPreview();
        currentAudioBlob = null; // Clear blob after hiding preview
      }

      // Show recording preview with send/delete options
      function showRecordingPreview(audioBlob) {
        // console.log('showRecordingPreview called with blob:', audioBlob, 'size:', audioBlob ? audioBlob.size : 'N/A');

        if (!audioBlob) {
          // console.error('showRecordingPreview: No blob provided!');
          return;
        }

        // Store the blob in multiple places to ensure it persists
        currentAudioBlob = audioBlob;
        $('#voiceRecordingPreview').data('audioBlob', audioBlob); // Also store in jQuery data
        // console.log('showRecordingPreview: Stored currentAudioBlob, size:', currentAudioBlob ? currentAudioBlob.size : 'null');
        // console.log('showRecordingPreview: currentAudioBlob type:', typeof currentAudioBlob);
        // console.log('showRecordingPreview: Stored in data attribute, size:', $('#voiceRecordingPreview').data('audioBlob') ? $('#voiceRecordingPreview').data('audioBlob').size : 'null');

        // Clean up any previous preview UI (but keep the blob)
        const audio = document.getElementById('previewAudio');
        if (audio && audio.src) {
          URL.revokeObjectURL(audio.src);
          audio.src = '';
        }

        // Create new blob URL for the audio player
        const audioUrl = URL.createObjectURL(audioBlob);
        $('#previewAudio').attr('src', audioUrl);
        $('#voiceRecordingPreview').show();
        $('#voiceRecordingIndicator').hide();
        $('#chatBoxTray').hide(); // Hide normal input when preview is shown

        // Verify it's still set after UI updates
        // console.log('showRecordingPreview: After UI update, currentAudioBlob:', currentAudioBlob ? 'exists, size: ' + currentAudioBlob.size : 'null');
        // console.log('showRecordingPreview: After UI update, data attribute:', $('#voiceRecordingPreview').data('audioBlob') ? 'exists, size: ' + $('#voiceRecordingPreview').data('audioBlob').size : 'null');
      }

      // Hide recording preview
      function hideRecordingPreview() {
        $('#voiceRecordingPreview').hide();
        const audio = document.getElementById('previewAudio');
        if (audio && audio.src) {
          URL.revokeObjectURL(audio.src);
          audio.src = '';
        }
        // Clear data attribute when hiding
        $('#voiceRecordingPreview').removeData('audioBlob');
        // Only clear the blob if we're actually hiding (not just cleaning up UI)
        // Don't clear currentAudioBlob here - let it be cleared explicitly when needed
        // Show normal input when preview is hidden with proper flex display
        $('#chatBoxTray').show().css({
          'display': 'flex',
          'visibility': 'visible',
          'flex-shrink': '0'
        });
      }

      // Update recording time display
      function updateRecordingTime() {
        if (!recordingStartTime) return;

        const elapsed = Math.floor((Date.now() - recordingStartTime) / 1000);
        const minutes = Math.floor(elapsed / 60);
        const seconds = elapsed % 60;
        const timeStr = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        $('#recordingTime').text(timeStr);
      }

      // Send voice message
      function sendVoiceMessage(audioBlob) {
        // console.log('sendVoiceMessage called with blob:', audioBlob);
        // console.log('sendVoiceMessage: blob size:', audioBlob ? audioBlob.size : 'N/A');

        // Use the blob parameter, or fall back to currentAudioBlob
        const blobToSend = audioBlob || currentAudioBlob;

        if (!blobToSend) {
          console.error('No audio blob provided');
          hideRecordingPreview();
          return;
        }

        if (!currentClientId || !currentConversationId) {
          console.error('Missing client_id or conversation_id');
          hideRecordingPreview();
          return;
        }

        const conv = conversations.find(c => c.conversation_id == currentConversationId);
        if (!conv) {
          console.error('Conversation not found');
          hideRecordingPreview();
          return;
        }

        // Convert blob to file - use m4a if available, otherwise webm
        const fileExtension = blobToSend.extension || (blobToSend.type && blobToSend.type.includes('mp4') ? 'm4a' : 'webm');
        const mimeType = fileExtension === 'm4a' ? 'audio/mp4' : 'audio/webm';
        const audioFile = new File([blobToSend], `voice_message.${fileExtension}`, {
          type: mimeType
        });
        // console.log('Created audio file:', audioFile, 'Size:', audioFile.size);

        if (!audioFile || audioFile.size === 0) {
          console.error('Invalid audio file created');
          alert('خطأ في إنشاء الملف الصوتي. يرجى المحاولة مرة أخرى.');
          return;
        }

        // Get user_type_id to determine correct IDs to send
        const userTypeId = parseInt(getUserTypeId()) || 0;
        
        // For user_type 1 (admin) or 2 (employee), use conversation's client_id, not logged-in user's ID
        // The conversation's client_id is the actual client in the conversation
        // This ensures messages are added to the existing conversation, not creating a new one
        const clientIdForMessage = ((userTypeId === 1 || userTypeId === 2) && conv.client_id) ? conv.client_id : currentClientId;
        
        const formData = new FormData();
        formData.append('client_id', clientIdForMessage);
        formData.append('category_id', conv.job_id);
        formData.append('message', '');
        formData.append('message_type', 'voice');
        formData.append('attachment', audioFile);
        formData.append('sender_id', currentClientId); // Always use logged-in user as sender
        formData.append('created_by', currentClientId); // Always use logged-in user as creator
        formData.append('user_type_id', userTypeId); // Send user_type_id to help API determine sender type
        
        // For admin/employee, also send user_id (for backward compatibility)
        if (userTypeId === 1 || userTypeId === 2) {
          formData.append('user_id', currentClientId);
        }
        appendReplyToFormData(formData);

        // Hide preview after we've created the file
        hideRecordingPreview();
        currentAudioBlob = null; // Clear blob after we've used it

        // console.log('Sending voice message...', {
        //   client_id: currentClientId,
        //   category_id: conv.job_id,
        //   file_size: audioFile.size
        // });

        $.ajax({
          url: API_BASE + 'conversation_reply_mobile_api.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function(response) {
            // console.log('Voice message response:', response);

            if (response.status === 'success') {
              clearPendingReply();
              // Reload conversations and then select to show new message
              loadConversations().then(function() {
                if (currentConversationId) {
                  selectConversation(currentConversationId);
                }
              }).catch(function(error) {
                console.error('Error reloading conversations:', error);
                // Still try to select conversation
                if (currentConversationId) {
                  selectConversation(currentConversationId);
                }
              });
            } else {
              alert('فشل إرسال الرسالة الصوتية: ' + (response.message || 'خطأ غير معروف'));
            }
          },
          error: function(xhr, status, error) {
            console.error('Error sending voice message:', error);
            console.error('XHR:', xhr);
            console.error('Status:', status);
            console.error('Response Text:', xhr.responseText);
            alert('فشل إرسال الرسالة الصوتية. يرجى المحاولة مرة أخرى.');
          }
        });
      }

      // Listen for language changes and re-render conversations
      if (window.TranslationSystem) {
        // Override updateTranslations to also re-render conversations
        const originalUpdateTranslations = window.TranslationSystem.updateTranslations;
        window.TranslationSystem.updateTranslations = function(lang) {
          // Clear language cache to force refresh
          cachedCurrentLang = null;

          // Call original update function
          originalUpdateTranslations.call(this, lang);
          
          if (typeof updateClientOrderButtonLabel === 'function') {
            updateClientOrderButtonLabel();
          }
          
          // Update order modal translations if modal is visible
          if (typeof updateOrderModalTranslations === 'function') {
            updateOrderModalTranslations();
          }
          
          // Update rejection modal translations
          if (typeof updateRejectionModalTranslations === 'function') {
            updateRejectionModalTranslations();
          }
          
          // Update payment modal buttons
          if (typeof updatePaymentModalButtons === 'function') {
            updatePaymentModalButtons();
          }
          
          // Update category selection modal translations
          if (typeof updateCategoryModalTranslations === 'function') {
            updateCategoryModalTranslations();
          }
          
          // Re-render category selection if modal is visible
          if ($('#categorySelectionModal').hasClass('show') || $('#categorySelectionModal').css('display') === 'flex') {
            // Re-fetch and render categories with new language
            if (typeof fetchCategoriesAndShowModal === 'function') {
              fetchCategoriesAndShowModal();
            }
          }
          
          // Update order creation modal translations
          if (typeof updateOrderModalTranslations === 'function') {
            updateOrderModalTranslations();
          }
          
          // Update manual order modal translations
          if (typeof updateManualOrderModalTranslations === 'function') {
            updateManualOrderModalTranslations();
          }
          
          // Update client order modal translations
          if (typeof updateClientOrderModalTranslations === 'function') {
            updateClientOrderModalTranslations();
          }
          
          // Update header buttons text
          if (typeof updateHeaderButtonsText === 'function') {
            updateHeaderButtonsText();
          }
          
          // Update convert user type modal translations if modal is visible
          if (typeof updateConvertUserTypeModalTranslations === 'function') {
            updateConvertUserTypeModalTranslations();
            // If modal is open, also update the user info text
            if ($('#convertUserTypeModal').is(':visible')) {
              const clientId = $('#convertChatUserId').val();
              const clientName = $('#convertUserTypeBtn').data('client-name') || '';
              if (clientId) {
                // Re-fetch and update user info
                const formData = new FormData();
                formData.append('user_id', clientId);
                $.ajax({
                  url: API_BASE + 'user_fetch_api.php',
                  type: 'POST',
                  data: formData,
                  processData: false,
                  contentType: false,
                  dataType: 'json',
                  success: function(response) {
                    let users = Array.isArray(response) ? response : [];
                    if (users.length > 0) {
                      const user = users[0];
                      const currentTypeName = user.user_type_name || '';
                      const currentLang = getCurrentLangInstant();
                      const t = {
                        'en': {
                          'convert_user_type_for': 'Convert user type for',
                          'current_type': 'Current Type'
                        },
                        'ar': {
                          'convert_user_type_for': 'تحويل نوع المستخدم لـ',
                          'current_type': 'النوع الحالي'
                        }
                      };
                      const translations = t[currentLang] || t['en'];
                      const infoText = translations.convert_user_type_for + ': <strong>' + (clientName || user.name || '') + '</strong><br>';
                      const currentTypeText = translations.current_type;
                      $('#convertChatUserInfo').html(infoText + currentTypeText + ': <strong>' + (currentTypeName || '-') + '</strong>');
                    }
                  }
                });
              }
            }
          }
          
          // Immediately re-render conversations with new language
          if (conversations && conversations.length > 0) {
            renderConversations();

            // If a conversation is selected, update its header instantly
            if (currentConversationId) {
              const conv = conversations.find(c => c.conversation_id == currentConversationId);
              if (conv) {
                const categoryName = getCategoryName(conv.category_name);
                const currentLangForHeader = getCurrentLangInstant();
                const isRTLForHeader = currentLangForHeader === 'ar';
                $('#selectedCategoryName').text(categoryName);
                $('#selectedCategoryName').css({
                  'text-align': isRTLForHeader ? 'right' : 'left',
                  'direction': isRTLForHeader ? 'rtl' : 'ltr'
                });
              }
            }
          }
        };
      }

      // Also listen for DOM changes to HTML dir attribute (instant fallback)
      const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
          if (mutation.type === 'attributes' && mutation.attributeName === 'dir') {
            // Clear cache when dir changes
            cachedCurrentLang = null;
            // Re-render conversations if they exist
            if (conversations && conversations.length > 0) {
              renderConversations();
              // Update header if conversation is selected
              if (currentConversationId) {
                const conv = conversations.find(c => c.conversation_id == currentConversationId);
                if (conv) {
                  const categoryName = getCategoryName(conv.category_name);
                  const currentLangForHeader = getCurrentLangInstant();
                  const isRTLForHeader = currentLangForHeader === 'ar';
                  $('#selectedCategoryName').text(categoryName);
                  $('#selectedCategoryName').css({
                    'text-align': isRTLForHeader ? 'right' : 'left',
                    'direction': isRTLForHeader ? 'rtl' : 'ltr'
                  });
                }
              }
            }
          }
        });
      });

      // Observe HTML element for dir attribute changes
      observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['dir']
      });

      // Function to adjust chat input for mobile browser bottom bars
      function adjustChatInputForMobileBar() {
        if (window.innerWidth <= 768) {
          // Calculate the difference between window.innerHeight and document.documentElement.clientHeight
          // This gives us the height of browser UI (address bar + bottom bar)
          const windowHeight = window.innerHeight;
          const documentHeight = document.documentElement.clientHeight;
          const browserUIHeight = windowHeight - documentHeight;
          
          // Get the chat input tray
          const chatTray = document.getElementById('chatBoxTray');
          if (chatTray) {
            // Calculate safe padding (browser bar height + extra padding)
            const safePadding = Math.max(20, browserUIHeight + 10);
            
            // Apply padding
            chatTray.style.paddingBottom = safePadding + 'px';
            
            // Also adjust messages container padding
            const messagesContainer = document.getElementById('messagesContainer');
            if (messagesContainer) {
              messagesContainer.style.paddingBottom = safePadding + 'px';
            }
          }
        }
      }
      
      // Initialize
      $(document).ready(function() {
        // console.log('Document ready, initializing chat...');
        
        // Initialize notification audio on page load
        initNotificationAudio();
        
        // Adjust chat input for mobile browser bars
        adjustChatInputForMobileBar();
        
        // Re-adjust on window resize and orientation change
        let resizeTimeout;
        $(window).on('resize orientationchange', function() {
          clearTimeout(resizeTimeout);
          resizeTimeout = setTimeout(function() {
            adjustChatInputForMobileBar();
          }, 100);
        });
        
        // Also adjust when viewport height changes (browser bars show/hide)
        let lastHeight = window.innerHeight;
        setInterval(function() {
          if (window.innerHeight !== lastHeight) {
            lastHeight = window.innerHeight;
            adjustChatInputForMobileBar();
          }
        }, 200);

        // Apply translation to "Select a conversation" on page load
        setTimeout(function() {
          if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
            window.TranslationSystem.updateTranslations();
          }
          
          // Update button texts on page load
          updateHeaderButtonsText();
        }, 100);
        
        // Function to update header buttons text
        function updateHeaderButtonsText() {
          // Update convert user type button
          const $convertUserTypeBtn = $('#convertUserTypeBtn');
          if ($convertUserTypeBtn.length) {
            const convertText = getTranslatedText('convert_user_type', 'Convert User Type');
            const $btnText = $convertUserTypeBtn.find('span');
            if ($btnText.length) {
              $btnText.text(convertText);
            }
            $convertUserTypeBtn.attr('title', convertText);
          }
          
          // Update create order button
          const $createOrderBtn = $('#createOrderBtn');
          if ($createOrderBtn.length) {
            let createText = getTranslatedText('create_order', 'Create Order');
            // If translation returns the key itself (with underscore), use fallback
            if (createText === 'create_order' || createText.indexOf('_') !== -1) {
              const currentLang = getCurrentLangInstant();
              createText = currentLang === 'ar' ? 'إنشاء طلب' : 'Create Order';
            }
            const $btnText = $createOrderBtn.find('span');
            if ($btnText.length) {
              $btnText.text(createText);
            }
            $createOrderBtn.attr('title', createText);
          }
          
          // Update manual order button
          const $createManualOrderBtn = $('#createManualOrderBtn');
          if ($createManualOrderBtn.length) {
            let manualText = getTranslatedText('manual_order', 'Manual Order');
            // If translation returns the key itself (with underscore), use fallback
            if (manualText === 'manual_order' || manualText.indexOf('_') !== -1) {
              const currentLang = getCurrentLangInstant();
              manualText = currentLang === 'ar' ? 'طلب يدوي' : 'Manual Order';
            }
            const $btnText = $createManualOrderBtn.find('span');
            if ($btnText.length) {
              $btnText.text(manualText);
            }
            $createManualOrderBtn.attr('title', manualText);
          }
        }

        // Hide logo initially if it's the default logo.png
        const initialImageSrc = $('#selectedCategoryImage').attr('src');
        if (initialImageSrc && initialImageSrc.includes('logo.png')) {
          $('#selectedCategoryImage').hide();
        }

        // Monitor for changes to selectedCategoryName to hide/show logo accordingly
        const observer = new MutationObserver(function(mutations) {
          mutations.forEach(function(mutation) {
            if (mutation.type === 'childList' || mutation.type === 'characterData') {
              const categoryName = $('#selectedCategoryName').text().trim();
              const imageSrc = $('#selectedCategoryImage').attr('src');

              // Get translated "Select a conversation" text
              const selectConversationText = getTranslatedText('select_a_conversation', 'Select a conversation');

              // Hide logo if text matches "Select a conversation" or image is logo.png
              if (categoryName === selectConversationText ||
                (imageSrc && imageSrc.includes('logo.png'))) {
                $('#selectedCategoryImage').hide();
              } else if (imageSrc && !imageSrc.includes('logo.png')) {
                // Show image if it's a category image (will be hidden on mobile via CSS)
                if (window.innerWidth > 767) {
                  $('#selectedCategoryImage').show();
                } else {
                  $('#selectedCategoryImage').hide();
                }
              }
            }
          });
        });

        // Observe changes to selectedCategoryName
        const categoryNameElement = document.getElementById('selectedCategoryName');
        if (categoryNameElement) {
          observer.observe(categoryNameElement, {
            childList: true,
            characterData: true,
            subtree: true
          });
        }

        // Set initial language cache immediately (don't wait for TranslationSystem)
        cachedCurrentLang = getCurrentLangInstant();
        
        // Request notification permission on page load
        requestNotificationPermission();
        // console.log('Initial language detected:', cachedCurrentLang);

        // استعادة فلتر القائمة من الرابط (الحالية / المفضلة / المحظورين) قبل تحميل المحادثات
        (function applyListFilterFromUrl() {
          var urlParams = new URLSearchParams(window.location.search);
          var filter = urlParams.get('list_filter');
          if (filter === 'fav' || filter === 'blocked' || filter === 'current') {
            window.chatListFilter = filter;
            $('.chat-filter-btn').removeClass('active').css({ background: '#fff', color: '#333', borderColor: '#ddd' });
            var $btn = $('.chat-filter-btn[data-filter="' + filter + '"]');
            if ($btn.length) {
              $btn.addClass('active').css({ background: '#008080', color: '#fff', borderColor: '#008080' });
            }
          }
        })();

        function escapeHtmlDriverLog(s) {
          if (s === undefined || s === null) return '';
          return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
        }

        function driverMovementTypeLabelAr(t) {
          switch (t) {
            case 'delivery_complete':
              return 'إكمال توصيل';
            case 'negative_balance_payment':
              return 'دفع رصيد سالب (فيزا)';
            case 'positive_balance_redemption':
              return 'استرداد نقاط (مكتمل)';
            default:
              return t || 'حركة';
          }
        }

        function driverActivityBubbleHtml(item) {
          var isArLog = (document.documentElement.getAttribute('dir') === 'rtl');
          function getLogLabel(key, arFallback, enFallback) {
            var txt = getTranslatedText(key, enFallback);
            if (isArLog && (!txt || txt === enFallback)) {
              return arFallback;
            }
            return txt || enFallback;
          }
          var title = '';
          var body = '';
          var time = escapeHtmlDriverLog(item.created_at || '');
          var statusRaw = (item.status || '').toString().toLowerCase();
          var statusText = '';
          if (statusRaw) {
            if (statusRaw === 'pending') {
              statusText = getLogLabel('pending', 'قيد الانتظار', 'Pending');
            } else if (statusRaw === 'completed') {
              statusText = getLogLabel('approved', 'مكتمل', 'Completed');
            } else {
              statusText = statusRaw;
            }
          }
          var deltaPrefix = '';
          var deltaValue = '';
          if (item.kind === 'movement') {
            title = driverMovementTypeLabelAr(item.movement_type);
            var note = item.note ? escapeHtmlDriverLog(item.note) : '';
            deltaValue = parseInt(item.points_delta, 10) || 0;
            deltaPrefix = deltaValue > 0 ? '+' : '';
            body = (note ? note + '<br>' : '') +
              'التغيير: ' + deltaPrefix + escapeHtmlDriverLog(deltaValue) +
              ' — الرصيد: ' + escapeHtmlDriverLog(item.balance_before) + ' ← ' + escapeHtmlDriverLog(item.balance_after);
          } else if (item.kind === 'redemption') {
            title = 'طلب استرداد نقاط';
            body = 'النقاط: ' + escapeHtmlDriverLog(item.redeemed_points) +
              ' — القيمة: ' + escapeHtmlDriverLog(item.cash_value) + ' JOD' +
              (statusText ? '<br>الحالة: ' + escapeHtmlDriverLog(statusText) : '');
            var qrImagePath = item.qr_image_url ? String(item.qr_image_url) : '';
            if (qrImagePath) {
              var qrImageSrc = qrImagePath.indexOf('http://') === 0 || qrImagePath.indexOf('https://') === 0
                ? qrImagePath
                : (IMG_BASE + qrImagePath);
              body += '<div style="margin-top:10px;"><img src="' + escapeHtmlDriverLog(qrImageSrc) + '" class="chat-image-thumbnail" style="max-width: 220px; width: 100%; border-radius: 8px; border:1px solid #dfe6e9; cursor:pointer;" alt="' + escapeHtmlDriverLog(getLogLabel('qr_code', 'رمز الاستجابة السريعة', 'QR Code')) + '" data-image-url="' + escapeHtmlDriverLog(qrImageSrc) + '" onerror="this.style.display=\'none\'"></div>';
            }
          } else if (item.kind === 'payment') {
            title = 'دفع بالفيزا';
            body = 'النقاط: ' + escapeHtmlDriverLog(item.paid_points) +
              ' — المبلغ: ' + escapeHtmlDriverLog(item.cash_value) + ' JOD' +
              (statusText ? '<br>الحالة: ' + escapeHtmlDriverLog(statusText) : '');
          } else {
            title = 'سجل';
            body = '';
          }
          return (
            '<div class="row no-gutters driver-points-row" style="margin-bottom: 12px;">' +
              '<div class="col-12 col-lg-9 col-xl-8">' +
                '<div class="chat-bubble chat-bubble--left driver-points-bubble" style="text-align: right; direction: rtl;">' +
                  '<div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:8px;">' +
                    '<div style="font-weight:700; color:#0b3a39;">' + escapeHtmlDriverLog(title) + '</div>' +
                    '<div style="font-size:11px; color:#667781; white-space:nowrap;">' + time + '</div>' +
                  '</div>' +
                  '<div style="font-size:14px; line-height:1.6; color:#1f2d3d;">' + body + '</div>' +
                  '<div style="margin-top:9px; font-size:11px; color:#7f8c8d;">AREPoints ' + escapeHtmlDriverLog(getLogLabel('activity_log', 'سجل الحركات', 'Activity Log')) + '</div>' +
                '</div>' +
              '</div>' +
            '</div>'
          );
        }

        function initDriverPointsLogMode() {
          if (!window.ARE_DRIVER_POINTS_LOG) {
            return false;
          }
          var ut = parseInt(getUserTypeId(), 10) || 0;
          if (ut !== 5) {
            window.location.replace('chat.php');
            return true;
          }
          if (!checkLogin()) {
            return true;
          }
          window.ARE_DRIVER_POINTS_LOG_ACTIVE = true;
          window.conversationSelected = true;

          // Keep normal chat skeleton (left list + right messages), but lock it to one "Points" thread.
          $('#sidebar').show();
          $('.row.no-gutters > .col-md-4.border-right').show();
          $('#mobileSidebarToggle').hide();
          $('#sidebarBackdrop').removeClass('show').hide();
          $('.chat-main-col').removeClass('col-md-12').addClass('col-md-8').css({ maxWidth: '', flex: '' });

          $('#convertUserTypeBtn, #blockClientBtn, #createOrderBtn, #createManualOrderBtn, #createClientOrderBtn').hide();
          $('#switchCategoryBtn').hide();
          $('#exitChatBtn').hide();
          $('#chatBoxTray').hide();
          $('#chatReplyPreviewBar').hide();
          $('#chatReplyActionMenu').hide();
          $('#attachmentLoading').hide();
          $('#voiceRecordingIndicator').hide();
          $('#voiceRecordingPreview').hide();

          var isAr = (document.documentElement.getAttribute('dir') === 'rtl');
          var pointsLabel = isAr ? 'النقاط' : 'Points';
          var pointsSub = isAr ? 'للقراءة فقط — سحب، دفع، وطلبات الاسترداد' : 'Read only - withdrawals, payments, redemption requests';

          $('#conversationSearchContainer').hide();
          $('#conversationsList').html(
            '<div class="friend-drawer friend-drawer--onhover active" style="cursor:default;">' +
              '<img class="profile-image" src="assets/images/logo.png" alt="Points">' +
              '<div class="text">' +
                '<h6>' + pointsLabel + '</h6>' +
                '<p>' + pointsSub + '</p>' +
              '</div>' +
            '</div>'
          );

          $('#selectedCategoryName').text(pointsLabel);
          $('#selectedCategorySubtitle').text(pointsSub);
          $('#selectedCategoryImage').attr('src', 'assets/images/logo.png');
          $('#noConversationSelected').hide();
          $('#messagesContainer')
            .css({
              display: 'block',
              flex: '1 1 auto',
              overflowY: 'auto',
              padding: '16px 18px 26px',
              background: '#efeae2'
            })
            .empty()
            .show();

          var uid = getUserId();
          $('#messagesContainer').html('<p style="text-align:center;color:#666;padding:20px;">جاري التحميل...</p>');
          var fd = new FormData();
          fd.append('user_id', uid);
          fetch(API_BASE + 'driver_points_activity_fetch_api.php', { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(res) {
              var $mc = $('#messagesContainer');
              $mc.empty();
              if (res.status !== 'success' || !res.data || !res.data.items || res.data.items.length === 0) {
                $mc.html('<p style="text-align:center;color:#666;padding:24px;">لا توجد حركات مسجلة بعد.</p>');
                return;
              }
              var html = '';
              res.data.items.forEach(function(it) {
                html += driverActivityBubbleHtml(it);
              });
              $mc.html(html);
              $mc.find('.driver-points-bubble').css({
                maxWidth: '100%',
                borderRadius: '12px',
                boxShadow: '0 1px 2px rgba(0,0,0,0.08)',
                padding: '12px 14px',
                border: '1px solid rgba(0,0,0,0.06)',
                background: '#ffffff'
              });
            })
            .catch(function() {
              $('#messagesContainer').html('<p style="text-align:center;color:#c82333;padding:24px;">تعذر تحميل السجل.</p>');
            });

          return true;
        }

        // Load conversations immediately without waiting for TranslationSystem
        // The getCurrentLangInstant() function will use HTML dir attribute as fallback
        function loadChatImmediately() {
          if (initDriverPointsLogMode()) {
            return;
          }
          checkLogin();
          
          // Check if admin needs to select category first
          const userTypeId = parseInt(getUserTypeId()) || 0;
          if (userTypeId === 1 && adminSelectedJobId === null) {
            const savedJobId = sessionStorage.getItem('adminSelectedJobId');
            if (!savedJobId) {
              // Admin needs to select category - don't load conversations yet
              console.log('⏸️ Skipping loadChatImmediately - admin needs to select category');
              return;
            }
          }
          
          loadConversations().catch(function(error) {
            // Only log error if it's not the "admin must select category" message
            if (error !== 'Admin must select category first') {
              console.error('Error loading conversations:', error);
            }
          });
        }

        // Check for payment return status
        const urlParams = new URLSearchParams(window.location.search);
        const paymentStatus = urlParams.get('payment');
        const orderId = urlParams.get('order_id');
        const driverPointsPayment = urlParams.get('driver_points_payment');

        if (driverPointsPayment === 'success') {
          showToast('تم الدفع بنجاح.', 'success');
          window.history.replaceState({}, document.title, 'chat.php?driver_points_log=1');
        } else if (driverPointsPayment === 'failed') {
          showToast('فشل الدفع. حاول مرة أخرى.', 'error');
          window.history.replaceState({}, document.title, 'chat.php?driver_points_log=1');
        } else if (driverPointsPayment === 'error') {
          showToast('حدث خطأ أثناء الدفع.', 'error');
          window.history.replaceState({}, document.title, 'chat.php?driver_points_log=1');
        }

        if (paymentStatus === 'success') {
          showToast(getTranslatedText('payment_success', 'Payment successful! Thank you.'), 'success');
          // Clean URL
          window.history.replaceState({}, document.title, window.location.pathname);
        } else if (paymentStatus === 'failed') {
          showToast(getTranslatedText('payment_failed', 'Payment failed. Please try again.'), 'error');
          window.history.replaceState({}, document.title, window.location.pathname);
        } else if (paymentStatus === 'error') {
          showToast(getTranslatedText('payment_error', 'An error occurred in the payment process. Please try again.'), 'error');
          window.history.replaceState({}, document.title, window.location.pathname);
        }

        // Wait for TranslationSystem, then load conversations
        // Load chat immediately without waiting
        loadChatImmediately();

        // Auto-fetch conversations every 3 seconds so client sees "Choose payment method" soon after admin approves
        let conversationRefreshInterval = setInterval(function() {
          if (window.ARE_DRIVER_POINTS_LOG_ACTIVE) {
            return;
          }
          if (currentClientId) {
            // Check if admin needs to select category first
            const userTypeId = parseInt(getUserTypeId()) || 0;
            if (userTypeId === 1 && adminSelectedJobId === null) {
              const savedJobId = sessionStorage.getItem('adminSelectedJobId');
              if (!savedJobId) {
                // Admin hasn't selected category yet - skip auto-refresh
                return;
              } else {
                // Use saved category ('all' or number)
                adminSelectedJobId = (savedJobId === 'all') ? 'all' : parseInt(savedJobId);
              }
            }
            
            loadConversations(true).catch(function(error) {
              // Only log error if it's not the "admin must select category" message
              if (error !== 'Admin must select category first') {
                console.error('Error auto-refreshing conversations:', error);
              }
            });
          }
        }, 3000); // 3 seconds so client_order approval shows "Choose payment method" without manual refresh

        // Function to check for new messages in all conversations
        function checkForNewMessages() {
          if (window.ARE_DRIVER_POINTS_LOG_ACTIVE) {
            return;
          }
          if (isDriverWebsiteUser()) {
            return;
          }
          if (!currentClientId) {
            return;
          }

          // Check if admin needs to select category first
          const userTypeId = parseInt(getUserTypeId()) || 0;
          if (userTypeId === 1 && adminSelectedJobId === null) {
            const savedJobId = sessionStorage.getItem('adminSelectedJobId');
            if (!savedJobId) {
              return;
            }
          }

          // Store current state before checking
          const currentClientIdNum = parseInt(currentClientId) || 0;
          const currentRenderedIds = currentConversationId ? new Set(renderedMessageIds) : new Set();
          const currentRenderedCount = currentConversationId ? renderedMessageIds.size : 0;
          
          // Store previous conversation state for comparison
          const previousConversationState = {};
          conversations.forEach(function(conv) {
            if (conv.replies && conv.replies.length > 0) {
              const lastReply = conv.replies[conv.replies.length - 1];
              previousConversationState[conv.conversation_id] = {
                lastMessageId: lastReply ? String(lastReply.id) : null,
                messageCount: conv.replies.length
              };
            }
          });

          // Get user_type_id for API request
          let apiUserTypeId = parseInt(getUserTypeId()) || 0;
          
          const apiUrl = API_BASE + 'conversation_fetch_list_api_v3.php';
          let apiData = {};

          if (apiUserTypeId === 3) {
            apiData = {
              client_id: currentClientId,
              user_type_id: apiUserTypeId
            };
          } else {
            apiData = {
              user_id: currentClientId,
              user_type_id: apiUserTypeId
            };
            if (apiUserTypeId === 1 && adminSelectedJobId !== null && adminSelectedJobId !== 'all') {
              apiData.user_type_id = 2;
              apiData.job_id = adminSelectedJobId;
            }
            var listFilter = (typeof window.chatListFilter !== 'undefined') ? window.chatListFilter : 'current';
            if (listFilter === 'fav') {
              apiData.is_favorite = 1;
            } else if (listFilter === 'blocked') {
              apiData.is_blocked = 1;
            } else {
              apiData.is_favorite = 0;
            }
          }

          let pollOpenThreadId = '';
          if (currentConversationId) {
            pollOpenThreadId = String(currentConversationId);
          } else {
            try {
              var _usp2 = new URLSearchParams(window.location.search);
              var _cid2 = _usp2.get('conversation_id');
              if (_cid2) pollOpenThreadId = String(_cid2);
            } catch (e) {}
          }
          const pollListOpts = { url: apiUrl, type: 'POST', data: apiData, dataType: 'json' };

          function runPollSuccess(data) {
              // Handle different response formats from different APIs
              let newConversations = [];
              if (data && typeof data === 'object') {
                if (Array.isArray(data)) {
                  // Direct array response (client API)
                  newConversations = data;
                } else if (data.conversations && Array.isArray(data.conversations)) {
                  // v2 API returns { conversations: [...] }
                  newConversations = data.conversations;
                } else if (data.data && Array.isArray(data.data)) {
                  // Object with data property
                  newConversations = data.data;
                } else if (data.status === 'error') {
                  return;
                }
              }

              // Filter out conversations that only contain the welcome message (skip for clients - user_type_id = 3)
              if (apiUserTypeId !== 3) {
                const welcomeMessage = 'مرحبا بك، كيف يمكنني مساعدتك؟';
                const welcomeMessageAlt = 'مرحبا بك كيف يمكنني مساعدتك ؟'; // Alternative without comma
                newConversations = newConversations.filter(function(conv) {
                  // If conversation has no replies, keep it
                  if (!conv.replies || conv.replies.length === 0) {
                    return true;
                  }
                  
                  // Check if all replies are only the welcome message
                  const hasOnlyWelcomeMessage = conv.replies.every(function(reply) {
                    if (reply.message_type && reply.message_type !== 'text') {
                      return false; // Has non-text messages, keep conversation
                    }
                    const message = (reply.message || '').trim();
                    return message === welcomeMessage || message === welcomeMessageAlt;
                  });
                  
                  // Exclude if only welcome message
                  return !hasOnlyWelcomeMessage;
                });
              }

              let hasNewMessagesFromOthers = false;
              let shouldUpdateOpenConversation = false;
              let shouldUpdateConversationList = false;

              // Check all conversations for new messages
              newConversations.forEach(function(conv) {
                if (!conv.replies || conv.replies.length === 0) {
                  return;
                }

                const lastReply = conv.replies[conv.replies.length - 1];
                const lastMessageId = lastReply ? String(lastReply.id) : null;
                const lastMessageSenderId = lastReply ? parseInt(lastReply.sender_id) || 0 : 0;
                const isFromCurrentUser = lastMessageSenderId === currentClientIdNum;
                
                // Check if this is a new message from someone else
                const prevState = previousConversationState[conv.conversation_id];
                const isNewMessage = prevState ? 
                  (lastMessageId !== prevState.lastMessageId || conv.replies.length !== prevState.messageCount) :
                  (conv.replies.length > 0);

                // Also check if any existing message has changed (e.g., client_order approved -> order)
                let hasMessageChanged = false;
                if (prevState && lastMessageId === prevState.lastMessageId) {
                  // Same message ID, but check if content/type/status changed
                  const oldConv = conversations.find(c => c.conversation_id == conv.conversation_id);
                  if (oldConv && oldConv.replies && oldConv.replies.length > 0) {
                    // Check all replies, not just the last one, in case order was in the middle
                    conv.replies.forEach(function(newReply) {
                      const oldReply = oldConv.replies.find(r => r.id == newReply.id);
                      if (oldReply) {
                        // Check if message_type changed (e.g., client_order -> order)
                        if (oldReply.message_type !== newReply.message_type) {
                          hasMessageChanged = true;
                        }
                        // Check if order_status changed
                        const oldStatus = oldReply.order_status !== undefined && oldReply.order_status !== null ? parseInt(oldReply.order_status) : null;
                        const newStatus = newReply.order_status !== undefined && newReply.order_status !== null ? parseInt(newReply.order_status) : null;
                        if (oldStatus !== newStatus) {
                          hasMessageChanged = true;
                        }
                        // Check if message content changed (for order approval)
                        if (oldReply.message !== newReply.message) {
                          hasMessageChanged = true;
                        }
                      }
                    });
                  }
                }

                if ((isNewMessage || hasMessageChanged) && !isFromCurrentUser) {
                  hasNewMessagesFromOthers = true;
                  
                  // If this is the currently open conversation, update it
                  if (currentConversationId && conv.conversation_id == currentConversationId) {
                    shouldUpdateOpenConversation = true;
                  }
                  
                  // Always update conversation list when new messages arrive or messages change
                  shouldUpdateConversationList = true;
                }
                
                // Also check if message changed even if it's from current user (for order approval updates)
                // When admin approves client_order, the message changes but sender might be the same
                if (hasMessageChanged && currentConversationId && conv.conversation_id == currentConversationId) {
                  shouldUpdateOpenConversation = true;
                  shouldUpdateConversationList = true;
                }
              });

              // Track notifications sent to avoid duplicates
              const notificationsSent = new Set();
              
              // If there are new messages from others
              if (hasNewMessagesFromOthers) {
                // Check if page is hidden (user is outside chat page/tab)
                const isPageHidden = document.hidden;
                
                // Find conversations with new messages from others
                newConversations.forEach(function(conv) {
                  if (!conv.replies || conv.replies.length === 0) {
                    return;
                  }
                  
                  const lastReply = conv.replies[conv.replies.length - 1];
                  const lastMessageId = String(lastReply.id);
                  const lastMessageSenderId = parseInt(lastReply.sender_id) || 0;
                  const isFromCurrentUser = lastMessageSenderId === currentClientIdNum;
                  
                  // Check if this conversation has new messages from others
                  const prevState = previousConversationState[conv.conversation_id];
                  const isNewMessage = prevState ? 
                    (lastMessageId !== prevState.lastMessageId || conv.replies.length !== prevState.messageCount) :
                    (conv.replies.length > 0);
                  
                  // CRITICAL: Check if user is currently viewing THIS specific conversation
                  // If user is viewing this conversation, DO NOT show notification
                  const isCurrentlyViewingThisConversation = currentConversationId && 
                    String(currentConversationId) === String(conv.conversation_id);
                  
                  // Play sound for any new message from others (even when viewing this conversation - user asked for sound when chat is open)
                  const shouldPlaySound = prevState && isNewMessage && !isFromCurrentUser;
                  // Show toast/browser notification only when NOT viewing this conversation (avoid duplicate visual when already in thread)
                  const shouldShowToastOrBrowser = shouldPlaySound && !isCurrentlyViewingThisConversation;
                  
                  if (shouldPlaySound) {
                    // Avoid duplicate notifications for the same message
                    const notificationKey = conv.conversation_id + '-' + lastMessageId;
                    if (notificationsSent.has(notificationKey)) {
                      return;
                    }
                    notificationsSent.add(notificationKey);
                    
                    // Play notification sound whenever new message received (including when chat is open and viewing this or another conversation)
                    if (!notificationAudio) {
                      initNotificationAudio();
                    }
                    if (!audioUnlocked && audioReady) {
                      unlockAudio();
                    }
                    playNotificationSound();
                    
                    // Get sender name first (needed for toast)
                    // API returns senderName (camelCase) or sender_name (snake_case) depending on API version
                    let senderName = 'رسالة جديدة';
                    if (lastReply.senderName) {
                      senderName = lastReply.senderName;
                    } else if (lastReply.sender_name) {
                      senderName = lastReply.sender_name;
                    } else {
                      // Fallback: determine sender name based on sender_user_type_id
                      const senderUserTypeId = lastReply.sender_user_type_id ? parseInt(lastReply.sender_user_type_id) : null;
                      if (senderUserTypeId === 3) {
                        // Message from client
                        senderName = conv.client_name || 'عميل';
                      } else if (senderUserTypeId === 1 || senderUserTypeId === 2) {
                        // Message from admin or employee - try to get user name from conversation
                        senderName = conv.user_name || conv.category_name || 'مسؤول';
                      } else {
                        // Final fallback
                        senderName = conv.client_name || conv.user_name || conv.category_name || 'رسالة جديدة';
                      }
                    }
                    
                    // Get message preview (all types so voice, location, points request, etc. get notification + sound)
                    let messagePreview = getTranslatedText('new_message', 'New message');
                    if (lastReply.message_type === 'text' && lastReply.message) {
                      // Points redemption request is stored as text with attachment
                      const isPointsRequest = lastReply.attachment_path && (String(lastReply.attachment_path).indexOf('external:') !== -1 || /نقاط|points|استبدال|redemption/i.test(lastReply.message));
                      messagePreview = isPointsRequest
                        ? getTranslatedText('points_request', 'Points request')
                        : (lastReply.message.length > 50 ? lastReply.message.substring(0, 50) + '...' : lastReply.message);
                    } else if (lastReply.message_type === 'image') {
                      messagePreview = getTranslatedText('image', 'Image');
                    } else if (lastReply.message_type === 'voice') {
                      messagePreview = getTranslatedText('voice_message', 'Voice message');
                    } else if (lastReply.message_type === 'location') {
                      messagePreview = getTranslatedText('location', 'Location');
                    } else if (lastReply.message_type === 'video') {
                      messagePreview = getTranslatedText('video', 'Video');
                    } else if (lastReply.message_type === 'file' || lastReply.message_type === 'pdf') {
                      messagePreview = getTranslatedText('file', 'File');
                    } else if (lastReply.message_type === 'product') {
                      messagePreview = getTranslatedText('product', 'Product');
                    } else if (lastReply.message_type === 'order' || lastReply.message_type === 'client_order') {
                      messagePreview = getTranslatedText('new_request', 'New Request');
                    }
                    // else: keep default 'New message'
                    
                    // Show toast or browser notification only when user is NOT viewing this conversation (sound already played above)
                    if (shouldShowToastOrBrowser) {
                      if (isPageHidden) {
                        showBrowserNotification(
                          senderName,
                          messagePreview,
                          conv.conversation_id
                        );
                      } else {
                        const toastMessage = senderName + ': ' + messagePreview;
                        const toastTitle = getTranslatedText('new_message', 'New message');
                        if (typeof showToast === 'function') {
                          showToast(toastMessage, 'info', toastTitle);
                        }
                      }
                    }
                  }
                });
              }

              // Update conversations array
              conversations = newConversations;
              allConversations = newConversations;

              // Update conversation list if needed (shows badges, updates timestamps, etc.)
              if (shouldUpdateConversationList) {
                renderConversations();
              }

              // Update the open conversation if there are new messages
              if (currentConversationId) {
                const conv = newConversations.find(c => c.conversation_id == currentConversationId);
                if (conv && conv.replies) {
                  // Get all message IDs from the API response
                  const apiMessageIds = new Set();
                  if (conv.replies && conv.replies.length > 0) {
                    conv.replies.forEach(function(reply) {
                      const replyId = reply.id ? String(reply.id) : null;
                      if (replyId) {
                        apiMessageIds.add(replyId);
                      }
                    });
                  }
                  
                  // Check if there are any messages in the API that aren't rendered
                  let hasMissingMessages = false;
                  apiMessageIds.forEach(function(messageId) {
                    if (!currentRenderedIds.has(messageId)) {
                      hasMissingMessages = true;
                    }
                  });
                  
                  // Also check if the count is different
                  if (!hasMissingMessages && conv.replies.length !== currentRenderedCount) {
                    hasMissingMessages = true;
                  }
                  
                  // Check if any existing message has changed (e.g., client_order changed to order after approval)
                  if (!hasMissingMessages) {
                    conv.replies.forEach(function(reply) {
                      if (reply.id && currentRenderedIds.has(String(reply.id))) {
                        // Check if message_type changed (e.g., client_order -> order)
                        const existingReply = conversations.find(c => c.conversation_id == currentConversationId);
                        if (existingReply && existingReply.replies) {
                          const oldReply = existingReply.replies.find(r => r.id == reply.id);
                          if (oldReply) {
                            // Check if message_type changed
                            if (oldReply.message_type !== reply.message_type) {
                              hasMissingMessages = true;
                            }
                            // Check if order_status changed
                            if (oldReply.order_status !== reply.order_status) {
                              hasMissingMessages = true;
                            }
                            // Check if message content changed (for order approval)
                            if (oldReply.message !== reply.message) {
                              hasMissingMessages = true;
                            }
                          }
                        }
                      }
                    });
                  }
                  
                  // If there are missing messages or changes, refresh the chat
                  if (hasMissingMessages) {
                    renderMessages(conv.replies || [], conv);
                  }
                }
              }
            }

          function pollConvError() {
              // Silently handle errors
          }

          if (pollOpenThreadId) {
            $.when($.ajax(pollListOpts), $.ajax($.extend({}, pollListOpts, { data: Object.assign({}, apiData, { conversation_id: pollOpenThreadId }) })))
              .done(function (a, b) {
                var merged = mergeV3FullThreadIntoList(normalizeConversationsResponse(a[0]), b[0]);
                runPollSuccess({ conversations: merged });
              })
              .fail(pollConvError);
          } else {
            $.ajax($.extend({}, pollListOpts, { success: runPollSuccess, error: pollConvError }));
          }

          // When admin is in a specific category: fetch ALL conversations to detect new messages in OTHER categories and notify with sound
          if (apiUserTypeId === 1 && adminSelectedJobId !== null && adminSelectedJobId !== 'all') {
            const apiDataAll = {
              user_id: currentClientId,
              user_type_id: 1
              // no job_id = get all categories
            };
            $.ajax({
            url: API_BASE + 'conversation_fetch_list_api_v3.php',
              type: 'POST',
              data: apiDataAll,
              dataType: 'json',
              success: function(dataAll) {
                let allConvs = [];
                if (dataAll && typeof dataAll === 'object') {
                  if (Array.isArray(dataAll)) allConvs = dataAll;
                  else if (dataAll.conversations && Array.isArray(dataAll.conversations)) allConvs = dataAll.conversations;
                  else if (dataAll.data && Array.isArray(dataAll.data)) allConvs = dataAll.data;
                }
                const dir = document.documentElement.getAttribute('dir');
                const isAr = (dir === 'rtl');
                const newMessageFromInMsg = isAr ? 'رسالة جديدة من ' : 'New message from ';
                const newMessageInCategorySuffix = isAr ? ' في ' : ' in ';
                const selectedJobStr = String(adminSelectedJobId);
                const $catModal = $('#categorySelectionModal');
                const categoryModalOpen = $catModal.length && ($catModal.hasClass('show') || $catModal.css('display') === 'flex');
                allConvs.forEach(function(conv) {
                  if (!conv.replies || conv.replies.length === 0) return;
                  const convJobId = conv.job_id != null ? String(conv.job_id) : null;
                  if (!convJobId) return;
                  const convKey = String(conv.conversation_id);
                  const lastReply = conv.replies[conv.replies.length - 1];
                  const lastMessageId = lastReply ? String(lastReply.id) : null;
                  const lastMessageSenderId = lastReply ? parseInt(lastReply.sender_id) || 0 : 0;
                  const isFromCurrentUser = lastMessageSenderId === currentClientIdNum;
                  const prevState = previousConversationStateOtherCategories[convKey];
                  const isOtherCategory = convJobId !== selectedJobStr;
                  // Only treat as "new" after we already have a baseline; never on first sight (fixes flood when admin switches category)
                  const isNewMessage = !!(prevState && (
                    lastMessageId !== prevState.lastMessageId ||
                    conv.replies.length !== prevState.messageCount
                  ));
                  if (isOtherCategory && isNewMessage && !isFromCurrentUser && otherCategoriesStateInitialized && !categoryModalOpen) {
                    const categoryDisplayName = (conv.category_name && typeof getCategoryName === 'function') ? getCategoryName(conv.category_name) : (conv.category_name || (isAr ? 'فئة أخرى' : 'Other category'));
                    const clientDisplayName = conv.client_name || (isAr ? 'العميل' : 'Client');
                    const toastMsg = newMessageFromInMsg + clientDisplayName + newMessageInCategorySuffix + categoryDisplayName;
                    const toastTitle = isAr ? 'إشعار' : 'Notification';
                    if (typeof playNotificationSound === 'function') {
                      if (typeof initNotificationAudio === 'function') initNotificationAudio();
                      if (typeof unlockAudio === 'function' && typeof audioUnlocked !== 'undefined' && !audioUnlocked && typeof audioReady !== 'undefined' && audioReady) unlockAudio();
                      playNotificationSound();
                    }
                    if (typeof showToast === 'function') showToast(toastMsg, 'info', toastTitle);
                  }
                  previousConversationStateOtherCategories[convKey] = { lastMessageId: lastMessageId, messageCount: conv.replies.length };
                });
                otherCategoriesStateInitialized = true;
              },
              error: function() {}
            });
          }
        }

        // Order status – poll and refresh chat when status changes
        // Admin/employee: client accepted (1) or rejected (5/7) → toast + refresh
        // Client: admin approved (6→1) → refresh so "Approved" and no Pay Now show without reload
        function checkForOrderStatusNotificationsInChat() {
          const uid = currentClientId ? parseInt(currentClientId, 10) : 0;
          const userTypeId = parseInt(getUserTypeId()) || 0;
          if (!uid || (userTypeId !== 1 && userTypeId !== 2 && userTypeId !== 3)) return;
          $.ajax({
            url: API_BASE + 'order_status_changes_fetch_api.php',
            type: 'POST',
            data: { user_id: uid, user_type_id: userTypeId },
            dataType: 'json',
            success: function(res) {
              var list = (res && res.data && Array.isArray(res.data)) ? res.data : [];
              if (list.length === 0) return;
              var isRtl = document.documentElement.getAttribute('dir') === 'rtl';
              var toastTitle = isRtl ? 'إشعار طلب' : 'Order notification';
              var hadChange = false;
              var isClient = (userTypeId === 3);
              list.forEach(function(o) {
                var orderId = o.order_id ? String(o.order_id) : null;
                var statusId = o.status_id != null ? parseInt(o.status_id, 10) : 0;
                if (!orderId) return;
                if (!previousOrderStatusPollInitialized) {
                  previousOrderStatusByOrderId[orderId] = statusId;
                  return;
                }
                var prevStatus = previousOrderStatusByOrderId[orderId];
                previousOrderStatusByOrderId[orderId] = statusId;
                // 6 = pending, 1 = accepted, 5 = cancelled, 7 = rejected
                if (prevStatus === 6 && (statusId === 1 || statusId === 5 || statusId === 7)) {
                  hadChange = true;
                  if (!isClient) {
                    var clientName = o.client_name || (isRtl ? 'العميل' : 'Client');
                    var serial = o.order_serial || orderId;
                    var serialPart = serial ? (' #' + serial) : '';
                    var toastMessage = '';
                    if (statusId === 1) {
                      toastMessage = isRtl ? ('العميل ' + clientName + ' قبل الطلب' + serialPart) : ('Client ' + clientName + ' accepted order' + serialPart);
                    } else {
                      toastMessage = isRtl ? ('العميل ' + clientName + ' رفض الطلب' + serialPart) : ('Client ' + clientName + ' rejected the order' + serialPart);
                    }
                    if (typeof showToast === 'function') showToast(toastMessage, 'info', toastTitle);
                  } else if (statusId === 1 && typeof showToast === 'function') {
                    showToast(isRtl ? 'تم الموافقة على طلبك' : 'Your order was approved', 'info', toastTitle);
                  }
                }
              });
              previousOrderStatusPollInitialized = true;
              if (hadChange) {
                if (typeof playNotificationSound === 'function') {
                  if (typeof initNotificationAudio === 'function') initNotificationAudio();
                  if (typeof unlockAudio === 'function' && typeof audioUnlocked !== 'undefined' && !audioUnlocked && typeof audioReady !== 'undefined' && audioReady) unlockAudio();
                  playNotificationSound();
                }
                // Refresh so admin/user or client sees the order card updated (e.g. client sees Approved, no Pay Now)
                loadConversations(true).then(function() {
                  if (currentConversationId) selectConversation(currentConversationId);
                }).catch(function() {});
              }
            },
            error: function() {}
          });
        }

        // Check for new messages every 5 seconds
        let messageCheckInterval = setInterval(function() {
          if (window.ARE_DRIVER_POINTS_LOG_ACTIVE) {
            return;
          }
          checkForNewMessages();
          var ut = parseInt(getUserTypeId()) || 0;
          if (ut === 1 || ut === 2 || ut === 3) checkForOrderStatusNotificationsInChat();
        }, 5000); // 5000 milliseconds = 5 seconds

        // Clear interval when page is unloaded
        $(window).on('beforeunload', function() {
          if (conversationRefreshInterval) {
            clearInterval(conversationRefreshInterval);
          }
          if (messageCheckInterval) {
            clearInterval(messageCheckInterval);
          }
        });

        // Also update when TranslationSystem becomes available (if it wasn't ready)
        if (!window.TranslationSystem || !window.TranslationSystem.getCurrentLang) {
          // Try to update cache when TranslationSystem becomes available
          setTimeout(function() {
            if (window.TranslationSystem && window.TranslationSystem.getCurrentLang) {
              cachedCurrentLang = null; // Clear cache to refresh
              if (conversations && conversations.length > 0) {
                // Re-translate and re-render
                conversations.forEach(function(conv) {
                  if (conv.category_name) {
                    conv._translatedName = getCategoryName(conv.category_name);
                  }
                });
                renderConversations();
              }
            }
          }, 500);
        }

        // Note: Conversations are loaded immediately via loadChatImmediately() above
        // No need to wait for TranslationSystem - it uses HTML dir attribute as fallback

        // Load payment methods
        function loadPaymentMethods() {
          return $.ajax({
            url: API_BASE + 'payment_method_api.php',
            type: 'POST',
            data: {
              is_active: 1
            },
            dataType: 'json',
            success: function(methods) {
              const $list = $('#paymentMethodList');
              $list.empty();

              if (!methods || methods.length === 0) {
                const noPaymentText = getTranslatedText('no_payment_methods_available', 'No payment methods available');
                $list.html('<div style="text-align: center; padding: 20px; color: #999;">' + noPaymentText + '</div>');
                return;
              }

              // Check Apple Pay support
              const isApplePaySupported = window.ApplePaySession && ApplePaySession.canMakePayments();

              methods.forEach(function(method) {
                // Skip Apple Pay if not supported
                if (method.id == 3 && !isApplePaySupported) {
                  return; // Skip this iteration
                }

                // Determine icon based on payment method
                let iconHtml = '';
                let iconColor = '#075e54';
                
                if (method.id == 1) {
                  // Cash on delivery - using local_atm icon for cash
                  iconHtml = '<i class="material-icons" style="color: ' + iconColor + '; font-size: 24px;">local_atm</i>';
                } else if (method.id == 2) {
                  // Visa/Mastercard
                  iconHtml = '<i class="material-icons" style="color: ' + iconColor + ';">credit_card</i>';
                } else if (method.id == 3) {
                  // Apple Pay
                  iconHtml = '<img src="https://developer.apple.com/pay/images/apple-pay-mark.png" alt="Apple Pay" style="height: 24px; width: auto;">';
                } else {
                  // Default icon
                  iconHtml = '<i class="material-icons" style="color: ' + iconColor + ';">payment</i>';
                }

                // Translate payment method name
                let paymentMethodName = method.name || method.name_en || 'طريقة دفع';
                const currentLang = getCurrentLangInstant();
                if (currentLang === 'ar') {
                  // Translate payment method names to Arabic
                  if (paymentMethodName.toLowerCase().includes('cash on delivery') || 
                      paymentMethodName.toLowerCase().includes('cash') && paymentMethodName.toLowerCase().includes('delivery')) {
                    paymentMethodName = 'الدفع عند الاستلام';
                  } else if (paymentMethodName.toLowerCase().includes('visa') || 
                             paymentMethodName.toLowerCase().includes('mastercard') ||
                             paymentMethodName.toLowerCase().includes('credit card')) {
                    paymentMethodName = method.name_ar || paymentMethodName; // Use Arabic name if available
                  } else if (paymentMethodName.toLowerCase().includes('apple pay')) {
                    paymentMethodName = method.name_ar || paymentMethodName; // Use Arabic name if available
                  }
                }

                const $item = $('<div>')
                  .addClass('payment-method-item')
                  .attr('data-method-id', method.id)
                  .html(
                    '<div class="payment-icon">' + iconHtml + '</div>' +
                    '<div class="payment-text">' + paymentMethodName + '</div>'
                  )
                  .on('click', function() {
                    $('.payment-method-item').removeClass('selected');
                    $(this).addClass('selected');
                  });
                $list.append($item);
              });

              // console.log('Payment methods loaded:', methods.length);
            },
            error: function(xhr, status, error) {
              console.error('Failed to load payment methods:', error, xhr.responseText);
              const $list = $('#paymentMethodList');
              const errorText = getTranslatedText('error_loading_payment_methods', 'Error loading payment methods. Please try again.');
              $list.html('<div style="text-align: center; padding: 20px; color: #f44336;">' + errorText + '</div>');
            }
          });
        }

        // Update order message in UI without reloading
        function updateOrderMessageInUI(replyId, orderStatus, orderId, rejectReason, orderSerial, qrImage) {
          // Find the order message card in the UI
          const $orderCard = $(`.order-message-card [data-reply-id="${replyId}"], .btn-accept-order[data-reply-id="${replyId}"], .btn-reject-order[data-reply-id="${replyId}"]`).closest('.order-message-card');
          
          if ($orderCard.length === 0) {
            // If not found, reload conversations
            loadConversations().then(function() {
              if (currentConversationId) {
                selectConversation(currentConversationId);
              }
            });
            return;
          }

          // Update status badge
          const $statusBadge = $orderCard.find('.order-status-badge');
          if (orderStatus == 1) {
            $statusBadge.removeClass('rejected').addClass('approved').html('✓ ' + getTranslatedText('approved', 'Approved'));
          } else if (orderStatus == 2) {
            $statusBadge.removeClass('approved').addClass('rejected').html('✗ ' + getTranslatedText('rejected', 'Rejected'));
          }

          // Update order title to show serial number if approved
          const $orderTitle = $orderCard.find('.order-card-title');
          if (orderStatus == 1) {
            // Use serial number if available, otherwise use orderId
            const orderNumber = orderSerial || orderId || '';
            if (orderNumber) {
              $orderTitle.text(getTranslatedText('order_number', 'Order #') + orderNumber);
            }
          }

          // QR code is not shown in chat (do not display with order in conversation)

          // Remove action buttons (accept/reject) since order is no longer pending
          $orderCard.find('.order-action-buttons').remove();

          // Add rejection reason if rejected
          if (orderStatus == 2 && rejectReason) {
            const rejectionHtml = `
              <div style="background: #ffebee; border-left: 4px solid #f44336; padding: 10px; margin: 10px 0; border-radius: 4px;">
                <div style="display: flex; align-items: center; gap: 8px;">
                  <span style="font-size: 18px;">⚠</span>
                  <div>
                    <div style="font-weight: 600; color: #f44336; font-size: 13px;">${getTranslatedText('rejection_reason', 'Rejection Reason:')}</div>
                    <div style="color: #f44336; font-size: 13px; margin-top: 4px;">${rejectReason}</div>
                  </div>
                </div>
              </div>
            `;
            // Insert before order-card-time
            const $orderTime = $orderCard.find('.order-card-time');
            if ($orderTime.length > 0) {
              $orderTime.before(rejectionHtml);
            } else {
              $orderCard.append(rejectionHtml);
            }
          }
        }

        // After approve, farm cards need full re-render (product map links + enriched JSON from API)
        function refreshOpenConversationIfFarmCategory() {
          if (!currentConversationId || typeof loadConversations !== 'function' || typeof selectConversation !== 'function') return;
          const conv = Array.isArray(conversations) ? conversations.find(c => String(c.conversation_id) === String(currentConversationId)) : null;
          const jid = conv ? parseInt(String(conv.job_id || conv.category_id || '0'), 10) : 0;
          if (jid !== 3) return;
          const cid = currentConversationId;
          loadConversations().then(function() {
            if (cid) selectConversation(cid);
          });
        }

        // Update order status (accept/reject)
        function updateOrderStatus(replyId, orderId, orderStatus, paymentMethodId) {
          if (!currentClientId) {
            showToast(getTranslatedText('please_login', 'Please login first'), 'warning');
            return;
          }

          const formData = {
            reply_id: replyId,
            order_status: orderStatus,
            client_id: currentClientId,
            message_type: 'order'
          };

          // If accepting (status = 1) and payment method is provided
          if (orderStatus == 1 && paymentMethodId) {
            // Determine the actual status based on payment method
            // Cash (id=1): Activate immediately (status_id = 1)
            // Visa (id=2) or Apple Pay (id=3): Keep pending (status_id = 6) for payment processing
            let actualStatusId = 1; // Default to approved
            if (paymentMethodId == 2 || paymentMethodId == 3) {
              // Visa or Apple Pay - keep pending until payment is confirmed
              actualStatusId = 6; // Keep as pending
            }

            // First update the conversation reply status
            $.ajax({
              url: API_BASE + 'conversation_reply_update_mobile_api.php',
              type: 'POST',
              data: formData,
              dataType: 'json',
              success: function(response) {
                if (response.status === 'success') {
                  // Then update the order with payment method and appropriate status
                  $.ajax({
                    url: API_BASE + 'orders_status_api.php',
                    type: 'POST',
                    data: {
                      order_id: orderId,
                      status_id: actualStatusId, // Use calculated status based on payment method
                      payment_method_id: paymentMethodId,
                      user_id: currentClientId
                    },
                    dataType: 'json',
                    success: function(orderResponse) {
                      // Re-enable button first
                      const $btn = $('#confirmPaymentBtn');
                      const originalText = $btn.data('original-text') || getTranslatedText('confirm', 'Confirm');
                      $btn.data('processing', false).prop('disabled', false).text(originalText);
                      
                      $('#paymentModal').removeClass('show');

                      // Fetch order details to get serial number
                      $.ajax({
                        url: API_BASE + 'orders_fetch_api.php',
                        type: 'POST',
                        data: {
                          order_id: orderId
                        },
                        dataType: 'json',
                        success: function(fetchResponse) {
                          if (fetchResponse.status === 'success' && fetchResponse.data && fetchResponse.data.length > 0) {
                            const orderSerial = fetchResponse.data[0].serial || null;
                            const qrImage = fetchResponse.data[0].qr_image || null;
                            // Update UI with serial number and QR code
                            updateOrderMessageInUI(replyId, actualStatusId, orderId, null, orderSerial, qrImage);
                            if (actualStatusId == 1) refreshOpenConversationIfFarmCategory();
                            
                            // Show success message with serial number
                            const orderNumber = orderSerial || orderId;
                            if (paymentMethodId == 2 || paymentMethodId == 3) {
                              showToast(getTranslatedText('order_accepted_payment', 'Order accepted. Please complete the payment process.'), 'info');
                            } else {
                              showToast(getTranslatedText('order_accepted_success', 'Order accepted successfully! Order #:') + orderNumber, 'success');
                            }
                          } else {
                            // Fallback: update without serial
                            updateOrderMessageInUI(replyId, actualStatusId, orderId, null, null, null);
                            if (actualStatusId == 1) refreshOpenConversationIfFarmCategory();
                            if (paymentMethodId == 2 || paymentMethodId == 3) {
                              showToast(getTranslatedText('order_accepted_payment', 'Order accepted. Please complete the payment process.'), 'info');
                            } else {
                              showToast(getTranslatedText('order_accepted_success', 'Order accepted successfully! Order #:') + orderId, 'success');
                            }
                          }
                        },
                        error: function() {
                          // Fallback: update without serial
                          updateOrderMessageInUI(replyId, actualStatusId, orderId, null, null, null);
                          if (actualStatusId == 1) refreshOpenConversationIfFarmCategory();
                          if (paymentMethodId == 2 || paymentMethodId == 3) {
                            showToast(getTranslatedText('order_accepted_payment', 'Order accepted. Please complete the payment process.'), 'info');
                          } else {
                            showToast(getTranslatedText('order_accepted_success', 'Order accepted successfully! Order #:') + orderId, 'success');
                          }
                        }
                      });
                    },
                    error: function() {
                      // Re-enable button
                      const $btn = $('#confirmPaymentBtn');
                      const originalText = $btn.data('original-text') || getTranslatedText('confirm', 'Confirm');
                      $btn.data('processing', false).prop('disabled', false).text(originalText);
                      
                      showToast(getTranslatedText('order_updated_payment_error', 'Order status updated but an error occurred while updating payment method'), 'warning');
                      // Still reload conversations
                      loadConversations().then(function() {
                        if (currentConversationId) {
                          selectConversation(currentConversationId);
                        }
                      });
                    }
                  });
                } else {
                  // Re-enable button
                  const $btn = $('#confirmPaymentBtn');
                  const originalText = $btn.data('original-text') || getTranslatedText('confirm', 'Confirm');
                  $btn.data('processing', false).prop('disabled', false).text(originalText);
                  
                  showToast(getTranslatedText('order_status_update_failed', 'Failed to update order status:') + ' ' + (response.message || getTranslatedText('unknown_error', 'Unknown error')), 'error');
                }
              },
              error: function(xhr, status, error) {
                // Re-enable button
                const $btn = $('#confirmPaymentBtn');
                const originalText = $btn.data('original-text') || getTranslatedText('confirm', 'Confirm');
                $btn.data('processing', false).prop('disabled', false).text(originalText);
                
                console.error('Error updating order status:', error);
                showToast(getTranslatedText('order_status_update_error', 'Failed to update order status. Please try again.'), 'error');
              }
            });
          } else {
            // For reject (status = 2) or accept without payment method
            $.ajax({
              url: API_BASE + 'conversation_reply_update_mobile_api.php',
              type: 'POST',
              data: formData,
              dataType: 'json',
              success: function(response) {
                if (response.status === 'success') {
                  $('#paymentModal').removeClass('show');
                  
                  // For accepted orders, fetch serial number
                  if (orderStatus == 1 && orderId) {
                    $.ajax({
                      url: API_BASE + 'orders_fetch_api.php',
                      type: 'POST',
                      data: {
                        order_id: orderId
                      },
                      dataType: 'json',
                      success: function(fetchResponse) {
                        if (fetchResponse.status === 'success' && fetchResponse.data && fetchResponse.data.length > 0) {
                          const orderSerial = fetchResponse.data[0].serial || null;
                          const qrImage = fetchResponse.data[0].qr_image || null;
                          updateOrderMessageInUI(replyId, orderStatus, orderId, null, orderSerial, qrImage);
                          refreshOpenConversationIfFarmCategory();
                          const orderNumber = orderSerial || orderId;
                          showToast(getTranslatedText('order_accepted_success', 'Order accepted successfully! Order #:') + orderNumber, 'success');
                        } else {
                          updateOrderMessageInUI(replyId, orderStatus, orderId, null, null, null);
                          refreshOpenConversationIfFarmCategory();
                          showToast(getTranslatedText('order_accepted_success', 'Order accepted successfully! Order #:') + (orderId || ''), 'success');
                        }
                      },
                      error: function() {
                        updateOrderMessageInUI(replyId, orderStatus, orderId, null, null, null);
                        refreshOpenConversationIfFarmCategory();
                        showToast(getTranslatedText('order_accepted_success', 'Order accepted successfully! Order #:') + (orderId || ''), 'success');
                      }
                    });
                  } else {
                    // For rejected orders, update UI directly
                    updateOrderMessageInUI(replyId, orderStatus, orderId, null, null, null);
                    if (orderStatus == 2) {
                      showToast(getTranslatedText('order_rejected_success', 'Order rejected successfully'), 'success');
                    }
                  }
                } else {
                  showToast(getTranslatedText('order_status_update_failed', 'Failed to update order status:') + ' ' + (response.message || getTranslatedText('unknown_error', 'Unknown error')), 'error');
                }
              },
              error: function(xhr, status, error) {
                console.error('Error updating order status:', error);
                showToast(getTranslatedText('order_status_update_error', 'Failed to update order status. Please try again.'), 'error');
              }
            });
          }
        }

        // Function to reject order with reason
        function rejectOrderWithReason(replyId, orderId, rejectReason) {
          if (!currentClientId) {
            showToast(getTranslatedText('please_login', 'Please login first'), 'warning');
            const rejectOrderText = getTranslatedText('reject_order', 'Reject Order');
            $('#confirmRejectionBtn').prop('disabled', false).text(rejectOrderText);
            return;
          }

          // Update the conversation reply status to rejected (order_status = 2) with reject_reason
          $.ajax({
            url: API_BASE + 'conversation_reply_update_mobile_api.php',
            type: 'POST',
            data: {
              reply_id: replyId,
              order_status: 2, // Rejected
              client_id: currentClientId,
              message_type: 'order',
              reject_reason: rejectReason // Include rejection reason
            },
            dataType: 'json',
            success: function(response) {
              if (response.status === 'success') {
                // Try to update the order status in orders table (only if order exists)
                // This is optional - if order doesn't exist yet, that's fine
                if (orderId && orderId !== '' && orderId !== '0') {
                  $.ajax({
                    url: API_BASE + 'orders_status_api.php',
                    type: 'POST',
                    data: {
                      order_id: orderId,
                      status_id: 7, // مرفوض (Rejected)
                      reject_reason: rejectReason,
                      user_id: currentClientId
                    },
                    dataType: 'json',
                    success: function(orderResponse) {
                      // Order updated successfully
                      // console.log('Order status updated in orders table');
                    },
                    error: function(xhr, status, error) {
                      // Order might not exist yet (for pending orders), which is fine
                      // console.log('Order not found in orders table (this is normal for pending orders)');
                    }
                  });
                }
                
                // Close modal and reset form
                $('#rejectionModal').removeClass('show');
                $('#rejectionReasonInput').val('');
                $('#rejectionError').hide().text('');
                $('#rejectionCharCount').text('0 / 255');
                
                // Re-enable button with translated text
                const rejectOrderText = getTranslatedText('reject_order', 'Reject Order');
                $('#confirmRejectionBtn').prop('disabled', false).text(rejectOrderText);
                
                // Show success message
                const successMsg = getTranslatedText('order_rejected_success', 'Order rejected successfully');
                showToast(successMsg, 'success');
                
                // Update UI immediately without reload
                updateOrderMessageInUI(replyId, 2, orderId, rejectReason, null, null);
              } else {
                const rejectOrderText = getTranslatedText('reject_order', 'Reject Order');
                $('#confirmRejectionBtn').prop('disabled', false).text(rejectOrderText);
                showToast(getTranslatedText('order_status_update_failed', 'Failed to update order status:') + ' ' + (response.message || getTranslatedText('unknown_error', 'Unknown error')), 'error');
              }
            },
            error: function(xhr, status, error) {
              console.error('Error updating conversation reply:', error);
              const rejectOrderText = getTranslatedText('reject_order', 'Reject Order');
              $('#confirmRejectionBtn').prop('disabled', false).text(rejectOrderText);
              showToast(getTranslatedText('order_status_update_error', 'Failed to update order status. Please try again.'), 'error');
            }
          });
        }
            
            // Check if there's a conversation_id in URL - if so, don't auto-open sidebar
            function hasConversationInUrl() {
                const urlParams = new URLSearchParams(window.location.search);
                return urlParams.get('conversation_id') !== null || urlParams.get('driver_points_log') === '1';
            }
            
            // Check if conversation is selected (either in URL or programmatically)
            function isConversationSelected() {
                return hasConversationInUrl() || (window.conversationSelected === true);
            }
            
            // Open sidebar by default on mobile/tablet (like WhatsApp)
            // BUT: Only if no conversation is selected
            function openSidebarOnMobile() {
                if ($(window).width() <= 1024 && !isConversationSelected()) {
                    $('#sidebar').addClass('show');
                    $('#sidebarBackdrop').addClass('show');
                }
            }
            
            // Open sidebar on page load if mobile (only if no conversation selected)
            $(document).ready(function() {
                if (!isConversationSelected()) {
                    openSidebarOnMobile();
                }
            });
            
            // Also check on window resize (but don't auto-open if conversation is selected)
            $(window).on('resize', function() {
                if ($(window).width() <= 1024 && !$('#sidebar').hasClass('show') && !isConversationSelected()) {
                    openSidebarOnMobile();
                } else if ($(window).width() > 1024 && $('#sidebar').hasClass('show')) {
                    $('#sidebar').removeClass('show');
                    $('#sidebarBackdrop').removeClass('show');
                }
            });
            
            // Mobile Sidebar Toggle - Use both click and touch events for better mobile support
            $(document).on('click touchstart', '#mobileSidebarToggle', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $('#sidebar').toggleClass('show');
                $('#sidebarBackdrop').toggleClass('show');
            });
            
            // Close sidebar when clicking backdrop
            $('#sidebarBackdrop').on('click', function() {
                $('#sidebar').removeClass('show');
                $('#sidebarBackdrop').removeClass('show');
            });
            
            // Close sidebar when selecting a conversation on mobile/iPad
            $(document).on('click', '.friend-drawer', function() {
                if ($(window).width() <= 1024) {
                    $('#sidebar').removeClass('show');
                    $('#sidebarBackdrop').removeClass('show');
                }
            });
            
            // Check Apple Pay support on page load
            $(document).ready(function() {
                try {
                    if (window.ApplePaySession && ApplePaySession.canMakePayments()) {
                        // Apple Pay is supported, show the option
                        $('#applePayLabel').show();
                    } else {
                        // Apple Pay is not supported, hide the option
                        $('#applePayLabel').hide();
                        // console.log('Apple Pay is not supported on this device/browser.');
                    }
                } catch (e) {
                    console.error('Error checking Apple Pay support:', e);
                    $('#applePayLabel').hide();
                }
            });
            
            // Handle payment method item click (from API)
            $(document).on('click', '.payment-method-item', function() {
                const methodId = $(this).data('method-id');
                $('.payment-method-item').removeClass('selected');
                $(this).addClass('selected');
                $('input[name="chat_payment"]').prop('checked', false);
                
                // Show Apple Pay option if supported and method is Apple Pay
                if (methodId == 3) {
                    try {
                        if (window.ApplePaySession && ApplePaySession.canMakePayments()) {
                            $('#applePayLabel').show();
                        } else {
                            $('#applePayLabel').hide();
                        }
                    } catch (e) {
                        $('#applePayLabel').hide();
                    }
                } else {
                    $('#applePayLabel').hide();
                }
            });
            
            $(document).on('click', '.btn-reject-order', function() {
                const replyId = $(this).data('reply-id');
                const orderId = $(this).data('order-id');
                
                // Store reply and order IDs in modal
                $('#rejectionModal').attr('data-reply-id', replyId);
                $('#rejectionModal').attr('data-order-id', orderId);
                
                // Reset form
                $('#rejectionReasonInput').val('');
                $('#rejectionCharCount').text('0 / 255');
                $('#rejectionError').hide().text('');
                
                // Show modal
                // Update translations before showing modal
                if (typeof updateRejectionModalTranslations === 'function') {
                  updateRejectionModalTranslations();
                }
                $('#rejectionModal').addClass('show');
                $('#rejectionReasonInput').focus();
            });
            
            // Character counter for rejection reason
            $('#rejectionReasonInput').on('input', function() {
                const length = $(this).val().length;
                $('#rejectionCharCount').text(length + ' / 255');
                
                if (length > 255) {
                    $(this).val($(this).val().substring(0, 255));
                    $('#rejectionCharCount').text('255 / 255');
                }
            });
            
            // Cancel rejection
            $('#cancelRejectionBtn').on('click', function() {
                $('#rejectionModal').removeClass('show');
                const rejectOrderText = getTranslatedText('reject_order', 'Reject Order');
                $('#confirmRejectionBtn').prop('disabled', false).text(rejectOrderText);
                $('#rejectionReasonInput').val('');
                $('#rejectionError').hide().text('');
            });
            
            // Confirm rejection
            $('#confirmRejectionBtn').on('click', function() {
                const replyId = $('#rejectionModal').attr('data-reply-id');
                const orderId = $('#rejectionModal').attr('data-order-id');
                const rejectReason = $('#rejectionReasonInput').val().trim();
                
                // Validate rejection reason
                if (!rejectReason) {
                    $('#rejectionError').text('Please enter a rejection reason').show();
                    $('#rejectionReasonInput').focus();
                    return;
                }
                
                if (rejectReason.length > 255) {
                    $('#rejectionError').text('Rejection reason must not exceed 255 characters').show();
                    $('#rejectionReasonInput').focus();
                    return;
                }
                
                // Hide error and disable button
                $('#rejectionError').hide();
                const rejectingText = getTranslatedText('rejecting', 'Rejecting...');
                $(this).prop('disabled', true).text(rejectingText);
                
                // Reject order with reason
                rejectOrderWithReason(replyId, orderId, rejectReason);
            });
            
            // Close rejection modal on overlay click
            $('#rejectionModal').on('click', function(e) {
                if ($(e.target).hasClass('payment-modal')) {
                    $(this).removeClass('show');
                    $('#rejectionReasonInput').val('');
                    $('#rejectionError').hide().text('');
                }
            });
            
            // Close rejection modal on Escape key
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    const modal = document.getElementById('rejectionModal');
                    if (modal && modal.classList.contains('show')) {
                        $('#rejectionModal').removeClass('show');
                        $('#rejectionReasonInput').val('');
                        $('#rejectionError').hide().text('');
                    }
                    // Also close image preview on Escape
                    const imageModal = document.getElementById('imagePreviewModal');
                    if (imageModal && imageModal.classList.contains('show')) {
                        $('#imagePreviewModal').removeClass('show');
                    }
                }
            });
            
            // Image Preview (Lightbox) Functionality
            // Open image preview when clicking on chat images
            $(document).on('click', '.chat-image-thumbnail', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const imageUrl = $(this).data('image-url') || $(this).attr('src');
                if (imageUrl) {
                    $('#previewImage').attr('src', imageUrl);
                    $('#imagePreviewModal').addClass('show');
                    // Prevent body scroll when modal is open
                    $('body').css('overflow', 'hidden');
                }
            });
            
            // Close image preview
            function closeImagePreview() {
                $('#imagePreviewModal').removeClass('show');
                $('body').css('overflow', '');
            }
            
            // Close on close button click
            $('#closeImagePreview').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeImagePreview();
            });
            
            // Close on overlay click
            $('.image-preview-overlay').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeImagePreview();
            });
            
            // Close on Escape key (already handled above)
            
            // Payment modal button handlers
            // REMOVED: Duplicate payment handler that was creating new orders
            // The correct handler is at line 7748 which updates existing orders
            
            $('#cancelPaymentBtn').on('click', function() {
                $('#paymentModal').removeClass('show');
            });
            
            // Close modal when clicking outside
            $('#paymentModal').on('click', function(e) {
                if ($(e.target).hasClass('payment-modal')) {
                    $(this).removeClass('show');
                }
            });
            
            // Exit Chat button - removed duplicate handler (using the one in document.ready)
            
            // Add spin animation
            $('<style>').prop('type', 'text/css').html('@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }').appendTo('head');
            
            // Send button - remove existing handlers first to prevent duplicates
            $('#sendBtn').off('click').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                sendMessage();
            });
            
            // Enter to send; Shift+Enter for new line (multi-line)
            $('#messageInput').off('keypress').on('keypress', function(e) {
                if (e.which === 13) {
                    if (e.shiftKey) return; // allow new line
                    e.preventDefault();
                    sendMessage();
                }
            });
            
            // Microphone button - press and hold to record (WhatsApp style)
            let micPressed = false;
            
            // Track mouse/touch position for cancel detection
            function getEventY(e) {
                if (e.touches && e.touches.length > 0) {
                    return e.touches[0].clientY;
                } else if (e.changedTouches && e.changedTouches.length > 0) {
                    return e.changedTouches[0].clientY;
                }
                return e.clientY;
            }
            
            $('#micBtn').on('mousedown touchstart', function(e) {
                e.preventDefault();
                if ($('#messageInput').prop('disabled')) return;
                
                micPressed = true;
                initialTouchY = getEventY(e);
                currentTouchY = initialTouchY;
                
                // Start recording immediately
                startVoiceRecording();
            });
            
            // Track movement to detect cancel gesture (drag up)
            $(document).on('mousemove touchmove', function(e) {
                if (!isRecording || !micPressed) return;
                
                currentTouchY = getEventY(e);
                const deltaY = initialTouchY - currentTouchY;
                
                // If dragged up more than 50px, show cancel hint
                if (deltaY > 50) {
                    $('#voiceRecordingIndicator').addClass('cancel-mode');
                    $('#cancelRecordingHint').show();
                } else {
                    $('#voiceRecordingIndicator').removeClass('cancel-mode');
                    $('#cancelRecordingHint').hide();
                }
            });
            
            // Release - stop recording and show preview (don't send automatically)
            $(document).on('mouseup touchend touchcancel', function(e) {
                if (!micPressed) return;
                
                if (isRecording) {
                    const deltaY = initialTouchY - (currentTouchY || getEventY(e));
                    
                    // If dragged up more than 50px, cancel recording
                    if (deltaY > 50) {
                        cancelVoiceRecording();
                    } else {
                        // Stop recording and show preview (don't send automatically)
                        stopVoiceRecording(true);
                    }
                }
                
                micPressed = false;
                initialTouchY = null;
                currentTouchY = null;
            });
            
            // Handle mouse leave (for desktop)
            $('#micBtn').on('mouseleave', function(e) {
                if (isRecording && micPressed) {
                    // Check if we're in cancel mode
                    const deltaY = initialTouchY - (currentTouchY || getEventY(e));
                    if (deltaY > 50) {
                        cancelVoiceRecording();
                    } else {
                        stopVoiceRecording(true);
                    }
                    micPressed = false;
                }
            });
            
            // Stop recording button - delete/cancel recording
            $(document).on('click', '#stopRecordingBtn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                if (isRecording) {
                    // Just stop the recording (will show preview)
                    stopVoiceRecording(true);
                }
            });
            
            // Send recording button (while recording) - sends directly
            $(document).on('click', '#voiceRecordingIndicator #sendRecordingBtn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                if (isRecording && mediaRecorder && mediaRecorder.state === 'recording') {
                    // Set flag to send directly
                    shouldSendDirectly = true;
                    shouldSendRecording = true;
                    
                    // Stop the recording - onstop handler will send it
                    if (mediaRecorder.state === 'recording') {
                        mediaRecorder.stop();
                    }
                    
                    // Update UI immediately
                    isRecording = false;
                    $('#micBtn').removeClass('recording');
                    $('#voiceRecordingIndicator').hide().removeClass('cancel-mode');
                    $('#cancelRecordingHint').hide();
                    $('#stopRecordingBtn').hide();
                    $('#sendRecordingBtn').hide();
                    
                    if (recordingTimer) {
                        clearInterval(recordingTimer);
                        recordingTimer = null;
                    }
                    
                    recordingStartTime = null;
                    initialTouchY = null;
                    currentTouchY = null;
                }
            });
            
            // Send recording button (from preview)
            $(document).on('click', '#sendRecordingPreviewBtn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                // console.log('=== SEND BUTTON CLICKED ===');
                // console.log('Send button clicked, currentAudioBlob:', currentAudioBlob);
                // console.log('currentAudioBlob type:', typeof currentAudioBlob);
                // console.log('currentAudioBlob size:', currentAudioBlob ? currentAudioBlob.size : 'N/A');
                // console.log('Preview visible:', $('#voiceRecordingPreview').is(':visible'));
                // console.log('Audio element src:', $('#previewAudio').attr('src'));
                
                // If currentAudioBlob is null but preview is visible, try to get blob from data attribute
                let blobToSend = currentAudioBlob;
                
                if (!blobToSend) {
                    // Try to recover from the preview element's data attribute
                    const previewElement = $('#voiceRecordingPreview');
                    const storedBlobData = previewElement.data('audioBlob');
                    if (storedBlobData) {
                        // console.log('Found blob in data attribute');
                        blobToSend = storedBlobData;
                    }
                }
                
                if (blobToSend && blobToSend.size > 0) {
                    // console.log('Sending blob, size:', blobToSend.size);
                    sendVoiceMessage(blobToSend);
                } else {
                    console.error('No audio blob available to send');
                    console.error('currentAudioBlob value:', currentAudioBlob);
                    console.error('blobToSend value:', blobToSend);
                    alert('لا توجد رسالة صوتية لإرسالها');
                }
            });
            
            // Delete recording button
            $(document).on('click', '#deleteRecordingBtn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                hideRecordingPreview();
                currentAudioBlob = null;
            });
            
            // Attachment button click
            $('#attachBtn').on('click', function() {
                $('#attachmentSheet').addClass('show');
                $('#attachmentOverlay').addClass('show');
            });
            
            // Close attachment sheet when overlay is clicked
            $('#attachmentOverlay').on('click', function() {
                $('#attachmentSheet').removeClass('show');
                $('#attachmentOverlay').removeClass('show');
            });
            
            // Handle attachment option clicks
            $('.attachment-option').on('click', function() {
                const type = $(this).data('type');
                $('#attachmentSheet').removeClass('show');
                $('#attachmentOverlay').removeClass('show');
                
                switch(type) {
                    case 'file':
                        $('#fileInput').click();
                        break;
                    case 'image':
                        $('#imageInput').click();
                        break;
                    case 'video':
                        $('#videoInput').click();
                        break;
                    case 'camera':
                        $('#cameraInput').click();
                        break;
                    case 'location':
                        // Open location picker modal
                        openLocationPicker();
                        break;
                }
            });
            
            // Handle file input changes
            $('#fileInput, #imageInput, #videoInput, #cameraInput').on('change', function(e) {
                const file = e.target.files[0];
                if (!file) {
                    // Reset input even if no file selected
                    $(this).val('');
                    return;
                }
                
                if (!currentClientId || !currentConversationId) {
                    showSelectConversationWarning();
                    $(this).val('');
                    return;
                }
                
                const conv = conversations.find(c => c.conversation_id == currentConversationId);
                if (!conv) {
                    $(this).val('');
                    return;
                }
                
                // console.log('Sending file:', file.name, 'Type:', file.type, 'Size:', file.size);
                
                // Get user_type_id to determine correct IDs to send
                const userTypeId = parseInt(getUserTypeId()) || 0;
                
                // For user_type 1 (admin) or 2 (employee), use conversation's client_id, not logged-in user's ID
                // This ensures the file is added to the correct conversation
                const clientIdForMessage = ((userTypeId === 1 || userTypeId === 2) && conv.client_id) ? conv.client_id : currentClientId;
                
                const formData = new FormData();
                formData.append('client_id', clientIdForMessage);
                formData.append('category_id', conv.job_id);
                formData.append('message', '');
                formData.append('sender_id', currentClientId);
                formData.append('created_by', currentClientId);
                formData.append('user_type_id', userTypeId);
                
                // For admin/employee, also send user_id (for backward compatibility)
                if (userTypeId === 1 || userTypeId === 2) {
                  formData.append('user_id', currentClientId);
                }
                
                // Determine message type based on input and file type
                let messageType = 'file';
                const fileExtension = file.name.split('.').pop().toLowerCase();
                
                if ($(this).attr('id') === 'imageInput' || $(this).attr('id') === 'cameraInput') {
                    messageType = 'image';
                } else if ($(this).attr('id') === 'videoInput') {
                    messageType = 'video';
                } else if ($(this).attr('id') === 'fileInput') {
                    // Check file extension for PDF
                    if (fileExtension === 'pdf') {
                        messageType = 'pdf';
                    } else {
                        messageType = 'file';
                    }
                }
                
                formData.append('message_type', messageType);
                formData.append('attachment', file);
                appendReplyToFormData(formData);
                
                // console.log('Sending attachment with message_type:', messageType, 'File:', file.name);
                
                // Validate message type is set
                if (!messageType || messageType === '') {
                    alert('Error: Message type not determined. Please try again.');
                    $(this).val('');
                    return;
                }
                
                // Send file
                $.ajax({
                    url: API_BASE + 'conversation_reply_mobile_api.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            clearPendingReply();
                            // Reload conversations and then select to show new message
                            loadConversations().then(function() {
                                if (currentConversationId) {
                                    selectConversation(currentConversationId);
                                }
                            }).catch(function(error) {
                                console.error('Error reloading conversations:', error);
                                // Still try to select conversation
                                if (currentConversationId) {
                                    selectConversation(currentConversationId);
                                }
                            });
                        } else {
                            alert('Failed to send attachment: ' + (response.message || 'Unknown error'));
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error sending attachment:', error);
                        alert('Failed to send attachment. Please try again.');
                    }
                });
            });

        // Accept/Reject button handlers (using event delegation for dynamically created buttons)
        $(document).on('click', '.btn-accept-order', function(e) {
          e.preventDefault();
          e.stopPropagation();

          // console.log('Accept button clicked');

          const replyId = $(this).data('reply-id');
          const orderId = $(this).data('order-id'); // This will be empty for pending orders

          // For pending orders, orderId will be empty - that's expected
          // Only replyId is required to find the order data
          if (!replyId) {
            console.error('Missing reply-id:', {
              replyId,
              orderId
            });
            showToast(getTranslatedText('order_data_incomplete', 'Error: Order data is incomplete'), 'error');
            return;
          }

          // Find the order message data from conversations
          let orderDataJson = null;
          let conversationId = null;
          let senderId = null;
          let actualOrderId = null;
          let messageType = null;

          // Search through conversations to find the reply with this replyId
          for (let conv of conversations) {
            if (conv.replies) {
              // Check for both 'order' and 'client_order' message types
              const reply = conv.replies.find(r => r.id == replyId && (r.message_type === 'order' || r.message_type === 'client_order'));
              if (reply) {
                orderDataJson = reply.message; // This is the JSON string
                conversationId = conv.conversation_id;
                senderId = reply.sender_id;
                messageType = reply.message_type;
                // Extract order_id from the message JSON
                try {
                  const orderData = JSON.parse(orderDataJson);
                  actualOrderId = orderData.order_id || null;
                } catch (e) {
                  console.error('Error parsing order data to get order_id:', e);
                }
                break;
              }
            }
          }
          
          // If this is a client_order and current user is admin/employee: approve it (Approve button)
          // If this is a client_order and current user is client: "Pay Now" → fall through to payment modal below
          const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
          const userTypeId = parseInt(userData.user_type_id || userData.user_type || 0);
          const isAdminOrEmployee = (userTypeId === 1 || userTypeId === 2);
          
          if (messageType === 'client_order' && isAdminOrEmployee) {
            if (!userData || !userData.id) {
              showToast(getTranslatedText('please_login', 'Please login first'), 'warning');
              return;
            }
            // Disable button
            const $btn = $(this);
            const originalText = $btn.text();
            $btn.prop('disabled', true).text(getTranslatedText('approving', 'Approving...'));
            
            // Call approve API
            $.ajax({
              url: API_BASE + 'client_order_approve_api.php',
              type: 'POST',
              data: {
                reply_id: replyId,
                user_id: parseInt(userData.id)
              },
              dataType: 'json',
              success: function(response) {
                if (response.status === 'success') {
                  showToast(getTranslatedText('order_approved', 'Order approved successfully'), 'success');
                  loadConversations().then(function() {
                    if (currentConversationId) {
                      selectConversation(currentConversationId);
                    }
                  });
                } else {
                  $btn.prop('disabled', false).text(originalText);
                  showToast(response.message || getTranslatedText('error_approving_order', 'Error approving order'), 'error');
                }
              },
              error: function(xhr, status, error) {
                $btn.prop('disabled', false).text(originalText);
                console.error('Error approving client order:', error);
                showToast(getTranslatedText('error_approving_order', 'Error approving order. Please try again.'), 'error');
              }
            });
            return; // Exit early for client_order (admin/employee approval)
          }
          
          // Client clicking "Pay Now" (client_order or order with order_id) → open payment modal
          // For regular orders (message_type = 'order'), check if it's pending client approval
          // If order_status = 0 and order_id exists, it means admin/employee approved it and waiting for client to accept/reject
          // In this case, show payment modal for client to accept
          // If order_status = 1, order is already accepted, don't show buttons

          if (!orderDataJson) {
            console.error('Order data not found for replyId:', replyId);
            showToast(getTranslatedText('order_data_not_found', 'Order data not found'), 'error');
            return;
          }

          // Use actualOrderId from message if available, otherwise use the one from button attribute
          const finalOrderId = actualOrderId || orderId;

          // Parse to get order total
          let orderTotal = 0;
          try {
            const orderData = JSON.parse(orderDataJson);
            orderTotal = parseFloat(orderData.total || 0);
          } catch (e) {
            console.error('Error parsing order data:', e);
            // Try to get from DOM as fallback
            const orderCard = $(this).closest('.order-message-card');
            const orderTotalText = orderCard.find('.order-card-total').text();
            orderTotal = parseFloat(orderTotalText.replace(/[^0-9.]/g, '')) || 0;
          }

          // Store all data in modal attributes and hidden fields
          $('#paymentModal').attr('data-reply-id', replyId);
          $('#paymentModal').attr('data-order-id', finalOrderId); // Use the actual order_id from message
          $('#paymentModal').attr('data-order-status', '0'); // Still pending until payment confirmed
          $('#paymentModal').attr('data-conversation-id', conversationId);
          $('#paymentModal').attr('data-sender-id', senderId);
          $('#order_total_amount').val(orderTotal);
          $('#order_data_json').val(orderDataJson); // Store the JSON string

          // Reset payment selection
          $('input[name="chat_payment"]').prop('checked', false);
          $('.payment-method-item').removeClass('selected');
          $('#paymentErrors').text('').hide();

          // Show modal with loading state
          const loadingText = getTranslatedText('loading', 'Loading...');
          $('#paymentMethodList').html('<div style="text-align: center; padding: 20px; color: #999;">' + loadingText + '</div>');
          $('#paymentModal').addClass('show');

          // Apple Pay support is checked in loadPaymentMethods function

          // Load payment methods
          loadPaymentMethods().then(function() {
            // console.log('Payment methods loaded successfully');
          }).catch(function(error) {
            console.error('Error loading payment methods:', error);
            $('#paymentMethodList').html('<div style="text-align: center; padding: 20px; color: #f44336;">حدث خطأ في تحميل طرق الدفع. يرجى المحاولة مرة أخرى.</div>');
          });
        });

        // Check if there's a conversation_id in URL - if so, don't auto-open sidebar
        function hasConversationInUrl() {
          const urlParams = new URLSearchParams(window.location.search);
          return urlParams.get('conversation_id') !== null || urlParams.get('driver_points_log') === '1';
        }
        
        // Check if conversation is selected (either in URL or programmatically)
        function isConversationSelected() {
          return hasConversationInUrl() || (window.conversationSelected === true);
        }
        
        // Open sidebar by default on mobile/tablet (like WhatsApp)
        // BUT: Only if no conversation is selected
        function openSidebarOnMobile() {
          if ($(window).width() <= 1024 && !isConversationSelected()) {
            $('#sidebar').addClass('show');
            $('#sidebarBackdrop').addClass('show');
          }
        }
        
        // Open sidebar on page load if mobile (only if no conversation selected)
        $(document).ready(function() {
          if (!isConversationSelected()) {
            openSidebarOnMobile();
          }
        });
        
        // Also check on window resize (but don't auto-open if conversation is selected)
        $(window).on('resize', function() {
          if ($(window).width() <= 1024 && !$('#sidebar').hasClass('show') && !isConversationSelected()) {
            openSidebarOnMobile();
          } else if ($(window).width() > 1024 && $('#sidebar').hasClass('show')) {
            $('#sidebar').removeClass('show');
            $('#sidebarBackdrop').removeClass('show');
          }
        });

        // Mobile Sidebar Toggle - Use both click and touch events for better mobile support
        $(document).on('click touchstart', '#mobileSidebarToggle', function(e) {
          e.preventDefault();
          e.stopPropagation();
          $('#sidebar').toggleClass('show');
          $('#sidebarBackdrop').toggleClass('show');
        });

        // Close sidebar when clicking backdrop
        $('#sidebarBackdrop').on('click', function() {
          $('#sidebar').removeClass('show');
          $('#sidebarBackdrop').removeClass('show');
        });

        // Close sidebar when selecting a conversation on mobile/iPad
        $(document).on('click', '.friend-drawer', function() {
          if ($(window).width() <= 1024) {
            $('#sidebar').removeClass('show');
            $('#sidebarBackdrop').removeClass('show');
          }
        });

        // Apple Pay support is checked in loadPaymentMethods function

        // Handle payment method item click (from API)
        $(document).on('click', '.payment-method-item', function() {
          const methodId = $(this).data('method-id');
          $('.payment-method-item').removeClass('selected');
          $(this).addClass('selected');
          $('input[name="chat_payment"]').prop('checked', false);
        });

        $(document).on('click', '.btn-reject-order', function() {
          const replyId = $(this).data('reply-id');
          const orderIdFromButton = $(this).data('order-id');
          
          // Extract order_id from message JSON if not in button attribute
          let actualOrderId = orderIdFromButton;
          if (!actualOrderId || actualOrderId === '' || actualOrderId === '0') {
            // Search through conversations to find the reply and extract order_id from message
            for (let conv of conversations) {
              if (conv.replies) {
                const reply = conv.replies.find(r => r.id == replyId && r.message_type === 'order');
                if (reply && reply.message) {
                  try {
                    const orderData = JSON.parse(reply.message);
                    actualOrderId = orderData.order_id || null;
                    break;
                  } catch (e) {
                    console.error('Error parsing order data to get order_id:', e);
                  }
                }
              }
            }
          }

          // Store reply and order IDs in modal
          $('#rejectionModal').attr('data-reply-id', replyId);
          $('#rejectionModal').attr('data-order-id', actualOrderId || '');

          // Reset form
          $('#rejectionReasonInput').val('');
          $('#rejectionCharCount').text('0 / 255');
          $('#rejectionError').hide().text('');
          
          // Update translations in modal
          if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
            window.TranslationSystem.updateTranslations();
          }

          // Show modal
          $('#rejectionModal').addClass('show');
          $('#rejectionReasonInput').focus();
        });

        // Character counter for rejection reason
        $('#rejectionReasonInput').on('input', function() {
          const length = $(this).val().length;
          $('#rejectionCharCount').text(length + ' / 255');

          if (length > 255) {
            $(this).val($(this).val().substring(0, 255));
            $('#rejectionCharCount').text('255 / 255');
          }
        });

        // Cancel rejection
        $('#cancelRejectionBtn').on('click', function() {
          $('#rejectionModal').removeClass('show');
          $('#rejectionReasonInput').val('');
          $('#rejectionError').hide().text('');
        });

        // Confirm rejection
        $('#confirmRejectionBtn').on('click', function() {
          const replyId = $('#rejectionModal').attr('data-reply-id');
          const orderId = $('#rejectionModal').attr('data-order-id');
          const rejectReason = $('#rejectionReasonInput').val().trim();
          
          // Get current language for translations
          const currentLang = getCurrentLangInstant();
          const getTranslation = function(key) {
            if (window.TranslationSystem && window.TranslationSystem.translate) {
              return window.TranslationSystem.translate(key, currentLang);
            }
            return key;
          };

          // Validate rejection reason
          if (!rejectReason) {
            const errorMsg = getTranslation('rejection_reason_empty');
            $('#rejectionError').text(errorMsg).show();
            $('#rejectionReasonInput').focus();
            return;
          }

          if (rejectReason.length > 255) {
            const errorMsg = getTranslation('rejection_reason_too_long');
            $('#rejectionError').text(errorMsg).show();
            $('#rejectionReasonInput').focus();
            return;
          }

          // Hide error and disable button with translated text
          $('#rejectionError').hide();
          const rejectingText = getTranslatedText('rejecting', 'Rejecting...');
          $(this).prop('disabled', true).text(rejectingText);

          // Reject order with reason
          rejectOrderWithReason(replyId, orderId, rejectReason);
        });

        // Close rejection modal on overlay click
        $('#rejectionModal').on('click', function(e) {
          if ($(e.target).hasClass('payment-modal')) {
            $(this).removeClass('show');
            $('#rejectionReasonInput').val('');
            $('#rejectionError').hide().text('');
          }
        });

        // Close rejection modal on Escape key
        $(document).on('keydown', function(e) {
          if (e.key === 'Escape') {
            const modal = document.getElementById('rejectionModal');
            if (modal && modal.classList.contains('show')) {
              $('#rejectionModal').removeClass('show');
              $('#rejectionReasonInput').val('');
              $('#rejectionError').hide().text('');
            }
            // Also close image preview on Escape
            const imageModal = document.getElementById('imagePreviewModal');
            if (imageModal && imageModal.classList.contains('show')) {
              $('#imagePreviewModal').removeClass('show');
            }
          }
        });

        // Image Preview (Lightbox) Functionality
        // Open image preview when clicking on chat images
        $(document).on('click', '.chat-image-thumbnail', function(e) {
          e.preventDefault();
          e.stopPropagation();

          const imageUrl = $(this).data('image-url') || $(this).attr('src');
          if (imageUrl) {
            $('#previewImage').attr('src', imageUrl);
            $('#imagePreviewModal').addClass('show');
            // Prevent body scroll when modal is open
            $('body').css('overflow', 'hidden');
          }
        });

        // Close image preview
        function closeImagePreview() {
          $('#imagePreviewModal').removeClass('show');
          $('body').css('overflow', '');
        }

        // Close on close button click
        $('#closeImagePreview').on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          closeImagePreview();
        });

        // Close on overlay click
        $('.image-preview-overlay').on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          closeImagePreview();
        });

        // Close on Escape key (already handled above)

        // Payment modal button handlers
        // IMPORTANT: Remove any existing handlers first to prevent duplicate order creation
        $('#confirmPaymentBtn').off('click').on('click', async function() {
          // Prevent double-click / multiple submissions
          const $btn = $(this);
          if ($btn.data('processing')) {
            return;
          }
          
          // Store original button text
          const originalText = $btn.text();
          $btn.data('original-text', originalText); // Store for later use
          const processingText = getTranslatedText('processing', 'Processing...');
          
          // Show loading state
          $btn.data('processing', true)
              .prop('disabled', true)
              .html('<i class="fa fa-spinner fa-spin" style="margin-right: 8px;"></i>' + processingText);
          
          const replyId = $('#paymentModal').attr('data-reply-id');
          const orderId = $('#paymentModal').attr('data-order-id');
          const orderStatus = $('#paymentModal').attr('data-order-status');
          const orderTotal = parseFloat($('#order_total_amount').val()) || 0;

          // Check which payment method is selected
          const selectedPayment = $('input[name="chat_payment"]:checked').val();
          const selectedMethod = $('.payment-method-item.selected');
          let paymentMethodId = null;

          // Determine payment method ID
          if (selectedPayment === 'applepay') {
            paymentMethodId = 3; // Apple Pay
          } else if (selectedPayment === 'visa' || selectedPayment === '2') {
            paymentMethodId = 2; // Visa
          } else if (selectedMethod.length > 0) {
            paymentMethodId = selectedMethod.data('method-id');
          }

          if (!paymentMethodId) {
            // Re-enable button
            $btn.data('processing', false).prop('disabled', false).text(originalText);
            showToast(getTranslatedText('please_select_payment_method', 'Please select a payment method'), 'warning');
            return;
          }

          // Cash payment - UPDATE existing order status (order was already created when message was sent)
          if (paymentMethodId == 1) {
            // IMPORTANT: Order was already created when the order message was sent
            // We should UPDATE the existing order, not create a new one
            if (!orderId || orderId === '' || orderId === '0') {
              // Re-enable button
              $btn.data('processing', false).prop('disabled', false).text(originalText);
              showToast(getTranslatedText('order_id_not_found', 'Error: Order ID not found. Please make sure the order was created successfully.'), 'error');
              return;
            }

            // Update the EXISTING order status using orders_status_api.php
            $.ajax({
              url: API_BASE + 'orders_status_api.php',
              type: 'POST',
              data: {
                order_id: parseInt(orderId), // Use the existing order_id
                status_id: 1, // Approved
                payment_method_id: paymentMethodId,
                user_id: currentClientId
              },
              dataType: 'json',
              success: function(orderResponse) {
                if (orderResponse.status === 'success') {
                  // Update conversation reply status
                  $.ajax({
                    url: API_BASE + 'conversation_reply_update_mobile_api.php',
                    type: 'POST',
                    data: {
                      reply_id: replyId,
                      order_status: 1, // Approved
                      order_id: orderId, // Use existing order_id
                      client_id: currentClientId,
                      message_type: 'order'
                    },
                    dataType: 'json',
                    success: function(updateResponse) {
                      // Re-enable button
                      $btn.data('processing', false).prop('disabled', false).text(originalText);
                      
                      $('#paymentModal').removeClass('show');
                      
                      // Fetch order details to get serial number
                      $.ajax({
                        url: API_BASE + 'orders_fetch_api.php',
                        type: 'POST',
                        data: {
                          order_id: orderId
                        },
                        dataType: 'json',
                        success: function(fetchResponse) {
                          if (fetchResponse.status === 'success' && fetchResponse.data && fetchResponse.data.length > 0) {
                            const orderSerial = fetchResponse.data[0].serial || null;
                            const qrImage = fetchResponse.data[0].qr_image || null;
                            // Update UI with serial number and QR code
                            updateOrderMessageInUI(replyId, 1, orderId, null, orderSerial, qrImage);
                            refreshOpenConversationIfFarmCategory();
                            
                            // Show success message with serial number
                            const orderNumber = orderSerial || orderId;
                            showToast(getTranslatedText('order_accepted_success', 'Order accepted successfully! Order #:') + orderNumber, 'success');
                          } else {
                            // Fallback: update without serial
                            updateOrderMessageInUI(replyId, 1, orderId, null, null, null);
                            refreshOpenConversationIfFarmCategory();
                            showToast(getTranslatedText('order_accepted_success', 'Order accepted successfully! Order #:') + orderId, 'success');
                          }
                        },
                        error: function() {
                          // Fallback: update without serial
                          updateOrderMessageInUI(replyId, 1, orderId, null, null, null);
                          refreshOpenConversationIfFarmCategory();
                          showToast(getTranslatedText('order_accepted_success', 'Order accepted successfully! Order #:') + orderId, 'success');
                        }
                      });
                    },
                    error: function() {
                      $btn.data('processing', false).prop('disabled', false);
                      showToast(getTranslatedText('order_accepted_update_failed', 'Order accepted but failed to update conversation status'), 'warning');
                    }
                  });
                } else {
                  $btn.data('processing', false).prop('disabled', false);
                  showToast(getTranslatedText('order_accept_failed', 'Failed to accept order:') + ' ' + (orderResponse.message || getTranslatedText('unknown_error', 'Unknown error')), 'error');
                }
              },
              error: function(xhr) {
                $btn.data('processing', false).prop('disabled', false);
                console.error('Error updating order status:', xhr);
                const errorMsg = xhr.responseJSON ? xhr.responseJSON.message : getTranslatedText('order_accept_error', 'An error occurred while accepting the order');
                showToast(errorMsg, 'error');
              }
            });
            return;
          }

          // Visa or Apple Pay - process payment first, then create order after payment success
          if (paymentMethodId == 2 || paymentMethodId == 3) {
            const orderDataJson = $('#order_data_json').val();
            if (!orderDataJson) {
              // Re-enable button
              $btn.data('processing', false).prop('disabled', false).text(originalText);
              alert('بيانات الطلب غير موجودة');
              return;
            }

            let orderData;
            try {
              orderData = JSON.parse(orderDataJson);
            } catch (e) {
              // Re-enable button
              $btn.data('processing', false).prop('disabled', false).text(originalText);
              alert('خطأ في بيانات الطلب');
              return;
            }

            // Get client info
            const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
            const clientPhone = userData.phone || '';
            const clientAddress = userData.address || 'Address not provided';

            if (!clientPhone) {
              // Re-enable button
              $btn.data('processing', false).prop('disabled', false).text(originalText);
              alert('يرجى إضافة رقم الهاتف في الملف الشخصي');
              return;
            }

            // Get category_id and user_id (sender)
            const conversationId = $('#paymentModal').attr('data-conversation-id');
            const senderId = parseInt($('#paymentModal').attr('data-sender-id')) || 0;
            const currentConv = conversations.find(c => c.conversation_id == conversationId);
            const categoryId = currentConv ? currentConv.job_id : 0;

            // Prepare order details from products
            const orderDetails = [];
            if (orderData.products && Array.isArray(orderData.products)) {
              orderData.products.forEach(product => {
                orderDetails.push({
                  product_id: product.product_id || product.id,
                  price: parseFloat(product.price || product.selected_price || 0),
                  note: product.note || ''
                });
              });
            }

            // Store order data in session for return.php to create order after payment success
            const orderDataForSession = {
              client_id: currentClientId,
              user_id: senderId || currentClientId,
              category_id: categoryId,
              phone: clientPhone,
              address: clientAddress,
              note: orderData.note || '',
              order_date: orderData.order_date || new Date().toISOString().slice(0, 19).replace('T', ' '),
              total: parseFloat(orderData.total || 0),
              payment_method_id: paymentMethodId,
              order_details: orderDetails,
              reply_id: replyId
            };

            // For Apple Pay
            if (paymentMethodId == 3) {
              try {
                const response = await fetch(API_BASE + 'order_payment_applepay_api.php', {
                  method: 'POST',
                  headers: {
                    'Content-Type': 'application/json'
                  },
                  body: JSON.stringify({
                    amount: orderTotal,
                    client_id: currentClientId,
                    order_data: orderDataForSession
                  })
                });
                const data = await response.json();

                if (data.error) {
                  // Re-enable button
                  $btn.data('processing', false).prop('disabled', false).text(originalText);
                  showToast(data.message || getTranslatedText('payment_start_failed', 'Failed to start payment process'), 'error');
                } else if (data.redirect_url) {
                  // Redirect to payment gateway
                  $('#paymentModal').removeClass('show');
                  window.location.href = data.redirect_url;
                } else {
                  // Re-enable button
                  $btn.data('processing', false).prop('disabled', false).text(originalText);
                  showToast(getTranslatedText('payment_start_failed', 'Failed to start payment process'), 'error');
                }
              } catch (err) {
                console.error('Apple Pay error:', err);
                // Re-enable button
                $btn.data('processing', false).prop('disabled', false).text(originalText);
                showToast(getTranslatedText('payment_processing_error', 'An error occurred while processing payment:') + ' ' + err.message, 'error');
              }
              return;
            }

            // For Visa - redirect to payment gateway
            if (paymentMethodId == 2) {
              $.ajax({
                url: API_BASE + 'order_payment_visa_api.php',
                type: 'POST',
                data: {
                  payment_method_id: paymentMethodId,
                  client_id: currentClientId,
                  amount: orderTotal,
                  order_data: JSON.stringify(orderDataForSession)
                },
                dataType: 'json',
                success: function(paymentResponse) {
                  if (paymentResponse.error) {
                    // Re-enable button
                    $btn.data('processing', false).prop('disabled', false).text(originalText);
                    showToast(paymentResponse.message || getTranslatedText('payment_start_failed', 'Failed to start payment process'), 'error');
                  } else if (paymentResponse.redirect_url) {
                    // Close modal and redirect to payment gateway page
                    $('#paymentModal').removeClass('show');
                    window.location.href = paymentResponse.redirect_url;
                  } else {
                    // Re-enable button
                    $btn.data('processing', false).prop('disabled', false).text(originalText);
                    showToast(getTranslatedText('payment_start_failed', 'Failed to start payment process'), 'error');
                  }
                },
                error: function() {
                  // Re-enable button
                  $btn.data('processing', false).prop('disabled', false).text(originalText);
                  showToast(getTranslatedText('payment_start_error', 'An error occurred while starting payment process'), 'error');
                }
              });
              return;
            }
          }
          
          // Re-enable button if we reach here without returning (shouldn't happen, but safety net)
          $btn.data('processing', false).prop('disabled', false).text(originalText);
        });

        $('#cancelPaymentBtn').on('click', function() {
          $('#paymentModal').removeClass('show');
        });

        // Close modal when clicking outside
        $('#paymentModal').on('click', function(e) {
          if ($(e.target).hasClass('payment-modal')) {
            $(this).removeClass('show');
          }
        });

        // Exit Chat button - Modern Modal (prevent duplicate handlers)
        $('#exitChatBtn').off('click').on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          
          // Prevent multiple clicks
          if ($('#exitChatModal').hasClass('show')) {
            return;
          }
          
          // Get translated confirmation message
          const currentLang = getCurrentLangInstant();
          const exitTitle = currentLang === 'ar' ? 'الخروج من الدردشة' : 'Exit Chat?';
          const exitMessage = currentLang === 'ar' ?
            'هل أنت متأكد أنك تريد الخروج من الدردشة؟' :
            'Are you sure you want to exit the chat?';
          const exitButtonText = currentLang === 'ar' ? 'خروج' : 'Exit';
          
          // Update modal text
          $('#exitChatModalTitle').text(exitTitle);
          $('#exitChatModalMessage').text(exitMessage);
          $('#confirmExitChat span').text(exitButtonText);
          
          // Show modal
          $('#exitChatModal').addClass('show');
        });

        // Confirm exit
        $('#confirmExitChat').on('click', function() {
          // Reset header to default translated text before leaving
          const selectConversationText = getTranslatedText('select_a_conversation', 'Select a conversation');
          $('#selectedCategoryName').text(selectConversationText);
          $('#selectedCategoryImage').attr('src', 'assets/images/logo.png').hide();
          $('#selectedCategorySubtitle').text('');
          
          // Clear admin category selection when exiting chat
          const userTypeId = parseInt(getUserTypeId()) || 0;
          if (userTypeId === 1) {
            adminSelectedJobId = null;
            sessionStorage.removeItem('adminSelectedJobId');
            // console.log('🧹 Cleared admin category selection on exit');
          }
          
          $('#exitChatModal').removeClass('show');
          window.location.href = 'index.php';
        });

        // Cancel exit
        $('#cancelExitChat').on('click', function() {
          $('#exitChatModal').removeClass('show');
        });

        // Close modal when clicking overlay
        $('.exit-chat-modal-overlay').on('click', function() {
          $('#exitChatModal').removeClass('show');
        });

        // Close modal on Escape key
        $(document).on('keydown', function(e) {
          if (e.key === 'Escape' && $('#exitChatModal').hasClass('show')) {
            $('#exitChatModal').removeClass('show');
          }
          if (e.key === 'Escape' && $('#selectConversationWarningModal').hasClass('show')) {
            closeSelectConversationWarningModal();
          }
        });

        // Select conversation warning modal: close on X, OK, or overlay
        $('#closeSelectConversationWarning').on('click', closeSelectConversationWarningModal);
        $('#okSelectConversationWarning').on('click', closeSelectConversationWarningModal);
        $('.select-conversation-warning-overlay').on('click', closeSelectConversationWarningModal);

        // Add spin animation
        $('<style>').prop('type', 'text/css').html('@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }').appendTo('head');

        // Send button - remove existing handlers first to prevent duplicates
        $('#sendBtn').off('click').on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          sendMessage();
        });

        // Enter to send; Shift+Enter for new line (multi-line)
        $('#messageInput').off('keypress').on('keypress', function(e) {
          if (e.which === 13) {
            if (e.shiftKey) return; // allow new line
            e.preventDefault();
            sendMessage();
          }
        });

        // Microphone button - press and hold to record (WhatsApp style)
        let micPressed2 = false;

        // Track mouse/touch position for cancel detection
        function getEventY2(e) {
          if (e.touches && e.touches.length > 0) {
            return e.touches[0].clientY;
          } else if (e.changedTouches && e.changedTouches.length > 0) {
            return e.changedTouches[0].clientY;
          }
          return e.clientY;
        }

        $('#micBtn').on('mousedown touchstart', function(e) {
          e.preventDefault();
          if ($('#messageInput').prop('disabled')) return;

          micPressed2 = true;
          initialTouchY = getEventY2(e);
          currentTouchY = initialTouchY;

          // Start recording immediately
          startVoiceRecording();
        });

        // Track movement to detect cancel gesture (drag up)
        $(document).on('mousemove touchmove', function(e) {
          if (!isRecording || !micPressed2) return;

          currentTouchY = getEventY2(e);
          const deltaY = initialTouchY - currentTouchY;

          // If dragged up more than 50px, show cancel hint
          if (deltaY > 50) {
            $('#voiceRecordingIndicator').addClass('cancel-mode');
            $('#cancelRecordingHint').show();
          } else {
            $('#voiceRecordingIndicator').removeClass('cancel-mode');
            $('#cancelRecordingHint').hide();
          }
        });

        // Release - stop recording and show preview (don't send automatically)
        $(document).on('mouseup touchend touchcancel', function(e) {
          if (!micPressed2) return;

          if (isRecording) {
            const deltaY = initialTouchY - (currentTouchY || getEventY2(e));

            // If dragged up more than 50px, cancel recording
            if (deltaY > 50) {
              cancelVoiceRecording();
            } else {
              // Stop recording and show preview (don't send automatically)
              stopVoiceRecording(true);
            }
          }

          micPressed2 = false;
          initialTouchY = null;
          currentTouchY = null;
        });

        // Handle mouse leave (for desktop)
        $('#micBtn').on('mouseleave', function(e) {
          if (isRecording && micPressed) {
            // Check if we're in cancel mode
            const deltaY = initialTouchY - (currentTouchY || getEventY(e));
            if (deltaY > 50) {
              cancelVoiceRecording();
            } else {
              stopVoiceRecording(true);
            }
            micPressed = false;
          }
        });

        // Stop recording button - delete/cancel recording
        $(document).on('click', '#stopRecordingBtn', function(e) {
          e.preventDefault();
          e.stopPropagation();
          if (isRecording) {
            // Just stop the recording (will show preview)
            stopVoiceRecording(true);
          }
        });

        // Send recording button (while recording) - sends directly
        $(document).on('click', '#voiceRecordingIndicator #sendRecordingBtn', function(e) {
          e.preventDefault();
          e.stopPropagation();
          if (isRecording && mediaRecorder && mediaRecorder.state === 'recording') {
            // Set flag to send directly
            shouldSendDirectly = true;
            shouldSendRecording = true;

            // Stop the recording - onstop handler will send it
            if (mediaRecorder.state === 'recording') {
              mediaRecorder.stop();
            }

            // Update UI immediately
            isRecording = false;
            $('#micBtn').removeClass('recording');
            $('#voiceRecordingIndicator').hide().removeClass('cancel-mode');
            $('#cancelRecordingHint').hide();
            $('#stopRecordingBtn').hide();
            $('#sendRecordingBtn').hide();

            if (recordingTimer) {
              clearInterval(recordingTimer);
              recordingTimer = null;
            }

            recordingStartTime = null;
            initialTouchY = null;
            currentTouchY = null;
          }
        });

        // Send recording button (from preview)
        $(document).on('click', '#sendRecordingPreviewBtn', function(e) {
          e.preventDefault();
          e.stopPropagation();
          // console.log('=== SEND BUTTON CLICKED ===');
          // console.log('Send button clicked, currentAudioBlob:', currentAudioBlob);
          // console.log('currentAudioBlob type:', typeof currentAudioBlob);
          // console.log('currentAudioBlob size:', currentAudioBlob ? currentAudioBlob.size : 'N/A');
          // console.log('Preview visible:', $('#voiceRecordingPreview').is(':visible'));
          // console.log('Audio element src:', $('#previewAudio').attr('src'));

          // If currentAudioBlob is null but preview is visible, try to get blob from data attribute
          let blobToSend = currentAudioBlob;

          if (!blobToSend) {
            // Try to recover from the preview element's data attribute
            const previewElement = $('#voiceRecordingPreview');
            const storedBlobData = previewElement.data('audioBlob');
            if (storedBlobData) {
              // console.log('Found blob in data attribute');
              blobToSend = storedBlobData;
            }
          }

          if (blobToSend && blobToSend.size > 0) {
            // console.log('Sending blob, size:', blobToSend.size);
            sendVoiceMessage(blobToSend);
          } else {
            console.error('No audio blob available to send');
            console.error('currentAudioBlob value:', currentAudioBlob);
            console.error('blobToSend value:', blobToSend);
            alert('لا توجد رسالة صوتية لإرسالها');
          }
        });

        // Delete recording button
        $(document).on('click', '#deleteRecordingBtn', function(e) {
          e.preventDefault();
          e.stopPropagation();
          hideRecordingPreview();
          currentAudioBlob = null;
        });

        // Function to send location message
        function sendLocationMessage(latitude, longitude, address) {
          if (!currentClientId || !currentConversationId) {
            showSelectConversationWarning();
            return;
          }

          const conv = conversations.find(c => c.conversation_id == currentConversationId);
          if (!conv) {
            alert('Conversation not found');
            return;
          }

          // Validate coordinates - more thorough validation
          const lat = parseFloat(latitude);
          const lng = parseFloat(longitude);

          // Check if values are valid numbers
          if (latitude === null || latitude === undefined ||
            longitude === null || longitude === undefined) {
            console.error('Coordinates are null/undefined:', latitude, longitude);
            alert('Please select a location on the map first.');
            return;
          }

          // Check if they can be parsed as numbers
          if (isNaN(lat) || isNaN(lng)) {
            console.error('Coordinates are not numbers:', latitude, longitude);
            alert('Invalid location coordinates. Please select a valid location on the map.');
            return;
          }

          // Check if they're within valid ranges
          if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
            console.error('Coordinates out of range:', lat, lng);
            alert('Invalid location coordinates. Please select a valid location on the map.');
            return;
          }

          // Use address if available, otherwise use coordinates
          const messageText = address && address.trim() ? address : `${lat.toFixed(6)}, ${lng.toFixed(6)}`;

          // Get user_type_id to determine correct IDs to send
          const userTypeId = parseInt(getUserTypeId()) || 0;
          
          // For user_type 1 (admin) or 2 (employee), use conversation's client_id, not logged-in user's ID
          // The conversation's client_id is the actual client in the conversation
          // This ensures messages are added to the existing conversation, not creating a new one
          const clientIdForMessage = ((userTypeId === 1 || userTypeId === 2) && conv.client_id) ? parseInt(conv.client_id) : parseInt(currentClientId);

          const formData = new FormData();
          formData.append('client_id', clientIdForMessage);
          formData.append('category_id', parseInt(conv.job_id));
          formData.append('message', messageText);
          formData.append('message_type', 'location');
          formData.append('latitude', lat);
          formData.append('longitude', lng);
          formData.append('sender_id', parseInt(currentClientId));
          formData.append('created_by', parseInt(currentClientId));
          formData.append('user_type_id', userTypeId);
          
          // For admin/employee, also send user_id (for backward compatibility)
          if (userTypeId === 1 || userTypeId === 2) {
            formData.append('user_id', parseInt(currentClientId));
          }
          appendReplyToFormData(formData);

          // console.log('Sending location:', {
          //   client_id: currentClientId,
          //   category_id: conv.job_id,
          //   latitude: lat,
          //   longitude: lng,
          //   address: messageText,
          //   sender_id: currentClientId
          // });

          $.ajax({
            url: API_BASE + 'conversation_reply_mobile_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
              // console.log('Location response:', response);
              if (response.status === 'success') {
                clearPendingReply();
                // Reload conversations and then select to show new message
                loadConversations().then(function() {
                  if (currentConversationId) {
                    selectConversation(currentConversationId);
                  }
                }).catch(function(error) {
                  console.error('Error reloading conversations:', error);
                  // Still try to select conversation
                  if (currentConversationId) {
                    selectConversation(currentConversationId);
                  }
                });
              } else {
                alert('Failed to send location: ' + (response.message || 'Unknown error'));
              }
            },
            error: function(xhr, status, error) {
              console.error('Error sending location:', error);
              console.error('Response:', xhr.responseText);
              let errorMsg = 'Failed to send location. Please try again.';
              try {
                const response = JSON.parse(xhr.responseText);
                if (response.message) {
                  errorMsg = response.message;
                }
              } catch (e) {
                // Use default error message
              }
              alert(errorMsg);
            }
          });
        }

        // Location Picker Variables
        let locationMap = null;
        let locationMarker = null;
        let selectedLatitude = null;
        let selectedLongitude = null;
        let selectedAddress = '';

        // Function to open location picker modal
        function openLocationPicker() {
          if (!currentClientId || !currentConversationId) {
            showSelectConversationWarning();
            return;
          }

          const modal = document.getElementById('locationPickerModal');
          modal.classList.add('show');

          // Wait a bit for modal to be visible before initializing map
          setTimeout(function() {
            // Initialize map if not already initialized
            if (!locationMap) {
              initLocationMap();
            } else {
              // Invalidate size to fix any rendering issues
              locationMap.invalidateSize();

              // Reset map to user's current location or default
              if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                  const lat = position.coords.latitude;
                  const lng = position.coords.longitude;
                  if (lat && lng && !isNaN(lat) && !isNaN(lng)) {
                    locationMap.setView([lat, lng], 13);
                    updateLocationMarker(lat, lng);
                  } else {
                    // Default to Jordan
                    locationMap.setView([31.9539, 35.9106], 13);
                    updateLocationMarker(31.9539, 35.9106);
                  }
                }, function() {
                  // Default to a central location (you can change this)
                  locationMap.setView([31.9539, 35.9106], 13); // Default to Jordan
                  updateLocationMarker(31.9539, 35.9106);
                });
              } else {
                locationMap.setView([31.9539, 35.9106], 13); // Default to Jordan
                updateLocationMarker(31.9539, 35.9106);
              }
            }
          }, 100);
        }

        // OpenStreetMap Nominatim search (no Google key) — used when Places API is unavailable
        function addNominatimSearchControlToMap(map, onLocationSelected) {
          try {
            if (!map || map._hasSearchControl) return;
            var container = map.getContainer();
            var searchWrapper = document.createElement('div');
            searchWrapper.style.position = 'absolute';
            searchWrapper.style.top = '10px';
            searchWrapper.style.right = '10px';
            searchWrapper.style.zIndex = 1000;
            searchWrapper.style.background = 'rgba(255,255,255,0.95)';
            searchWrapper.style.borderRadius = '20px';
            searchWrapper.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
            searchWrapper.style.padding = '4px 8px';
            searchWrapper.style.minWidth = '180px';
            searchWrapper.style.maxWidth = 'min(92%, 280px)';
            searchWrapper.style.display = 'flex';
            searchWrapper.style.alignItems = 'center';

            var input = document.createElement('input');
            input.type = 'text';
            var isRtlDoc = document.documentElement.getAttribute('dir') === 'rtl';
            input.dir = isRtlDoc ? 'rtl' : 'ltr';
            input.placeholder = '<?php echo t('address') ?: 'ابحث عن شارع أو معلم'; ?>';
            input.style.border = 'none';
            input.style.outline = 'none';
            input.style.width = '100%';
            input.style.fontSize = '13px';
            input.style.background = 'transparent';

            var iconSpan = document.createElement('span');
            iconSpan.innerHTML = '<i class=\"material-icons\" style=\"font-size:16px;\">search</i>';
            iconSpan.style.color = '#555';
            iconSpan.style.display = 'inline-flex';
            iconSpan.style.alignItems = 'center';
            if (isRtlDoc) { iconSpan.style.marginRight = '6px'; } else { iconSpan.style.marginLeft = '6px'; }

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

            var debounceTimer = null;
            function clearResults() {
              resultsBox.innerHTML = '';
              resultsBox.style.display = 'none';
            }

            input.addEventListener('focus', function() {
              try {
                map.dragging && map.dragging.disable();
                map.scrollWheelZoom && map.scrollWheelZoom.disable();
                map.touchZoom && map.touchZoom.disable();
                map.boxZoom && map.boxZoom.disable();
                map.keyboard && map.keyboard.disable();
              } catch (e) {}
            });
            input.addEventListener('blur', function() {
              try {
                map.dragging && map.dragging.enable();
                map.scrollWheelZoom && map.scrollWheelZoom.enable();
                map.touchZoom && map.touchZoom.enable();
                map.boxZoom && map.boxZoom.enable();
                map.keyboard && map.keyboard.enable();
              } catch (e) {}
            });

            input.addEventListener('input', function() {
              var q = input.value.trim();
              if (!q) {
                clearResults();
                return;
              }
              if (debounceTimer) clearTimeout(debounceTimer);
              debounceTimer = setTimeout(function() {
                var url = 'https://nominatim.openstreetmap.org/search?format=json&limit=6&countrycodes=jo&q=' + encodeURIComponent(q);
                fetch(url, {
                  headers: {
                    'Accept-Language': document.documentElement.getAttribute('lang') || (isRtlDoc ? 'ar' : 'en')
                  }
                })
                  .then(function(r) { return r.json(); })
                  .then(function(results) {
                    clearResults();
                    if (!results || !results.length) return;
                    resultsBox.style.display = 'block';
                    results.forEach(function(r) {
                      var lat = parseFloat(r.lat);
                      var lng = parseFloat(r.lon);
                      if (isNaN(lat) || isNaN(lng)) return;
                      var item = document.createElement('div');
                      item.style.padding = '6px 10px';
                      item.style.cursor = 'pointer';
                      item.style.borderBottom = '1px solid #eee';
                      item.dir = isRtlDoc ? 'rtl' : 'ltr';
                      var nameLine = (r.display_name || '').split(',')[0] || (r.display_name || '');
                      item.innerHTML = '<div style=\"font-size:13px;font-weight:600;\">' + nameLine.replace(/</g, '&lt;') + '</div>' +
                        '<div style=\"font-size:11px;color:#777;\">' + (r.display_name || '').replace(/</g, '&lt;') + '</div>';
                      item.addEventListener('click', function() {
                        map.setView([lat, lng], 16);
                        try {
                          var size = map.getSize();
                          map.panBy([0, -size.y * 0.18], { animate: false });
                        } catch (e) {}
                        if (typeof onLocationSelected === 'function') {
                          onLocationSelected(lat, lng);
                        }
                        clearResults();
                      });
                      resultsBox.appendChild(item);
                    });
                  })
                  .catch(function() { clearResults(); });
              }, 400);
            });

            document.addEventListener('click', function(e) {
              if (!searchWrapper.contains(e.target)) {
                clearResults();
              }
            });

            map._hasSearchControl = true;
          } catch (err) {
            console.error('Nominatim search init error:', err);
          }
        }

        // Google Places search on Leaflet map (when Maps JS + Places is loaded)
        function addGooglePlacesSearchControlToMap(map, onLocationSelected) {
          try {
            if (!map || map._hasSearchControl) return;
            if (typeof google === 'undefined' || !google.maps || !google.maps.places) return;
            var container = map.getContainer();
            var searchWrapper = document.createElement('div');
            searchWrapper.style.position = 'absolute';
            searchWrapper.style.top = '10px';
            searchWrapper.style.right = '10px';
            searchWrapper.style.zIndex = 1000;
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
            input.placeholder = '<?php echo t('address') ?: 'ابحث عن شارع أو معلم'; ?>';
            input.style.border = 'none';
            input.style.outline = 'none';
            input.style.width = '100%';
            input.style.fontSize = '13px';
            input.style.background = 'transparent';

            var iconSpan = document.createElement('span');
            iconSpan.innerHTML = '<i class=\"material-icons\" style=\"font-size:16px;\">search</i>';
            iconSpan.style.marginLeft = '6px';
            iconSpan.style.color = '#555';
            iconSpan.style.display = 'inline-flex';
            iconSpan.style.alignItems = 'center';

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

            // امنع سحب الخريطة أثناء الكتابة في مربع البحث
            input.addEventListener('focus', function() {
              try {
                map.dragging && map.dragging.disable();
                map.scrollWheelZoom && map.scrollWheelZoom.disable();
                map.touchZoom && map.touchZoom.disable();
                map.boxZoom && map.boxZoom.disable();
                map.keyboard && map.keyboard.disable();
              } catch (e) {}
            });
            input.addEventListener('blur', function() {
              try {
                map.dragging && map.dragging.enable();
                map.scrollWheelZoom && map.scrollWheelZoom.enable();
                map.touchZoom && map.touchZoom.enable();
                map.boxZoom && map.boxZoom.enable();
                map.keyboard && map.keyboard.enable();
              } catch (e) {}
            });

            input.addEventListener('input', function() {
              var q = input.value.trim();
              if (!q) {
                clearResults();
                return;
              }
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
                    item.dir = document.documentElement.getAttribute('dir') === 'rtl' ? 'rtl' : 'ltr';
                    item.innerHTML = '<div style=\"font-size:13px;font-weight:600;\">' + (place.name || '') + '</div>' +
                                     '<div style=\"font-size:11px;color:#777;\">' + (place.formatted_address || '') + '</div>';
                    item.addEventListener('click', function() {
                      var lat = place.geometry.location.lat();
                      var lng = place.geometry.location.lng();
                      map.setView([lat, lng], 16);
                      // حرك الخريطة قليلًا للأعلى حتى يظهر الدبوس في منتصف الخريطة بعيدًا عن مربع البحث
                      try {
                        var size = map.getSize();
                        map.panBy([0, -size.y * 0.18], { animate: false });
                      } catch (e) {}
                      if (typeof onLocationSelected === 'function') {
                        onLocationSelected(lat, lng);
                      }
                      clearResults();
                    });
                    resultsBox.appendChild(item);
                  });
                });
              }, 400);
            });

            document.addEventListener('click', function(e) {
              if (!searchWrapper.contains(e.target)) {
                clearResults();
              }
            });

            map._hasSearchControl = true;
          } catch (err) {
            console.error('Leaflet Google Places search error:', err);
          }
        }

        function addSearchControlToMap(map, onLocationSelected) {
          try {
            if (!map || map._hasSearchControl) return;
            if (typeof google !== 'undefined' && google.maps && google.maps.places) {
              addGooglePlacesSearchControlToMap(map, onLocationSelected);
            } else {
              addNominatimSearchControlToMap(map, onLocationSelected);
            }
          } catch (err) {
            console.error('Leaflet geocoder init error:', err);
          }
        }
        
        // Function to initialize Leaflet map
        function initLocationMap() {
          const mapContainer = document.getElementById('locationMap');
          if (!mapContainer) {
            console.error('Location map container not found');
            return;
          }

          // Default center (you can change this to your preferred default location)
          const defaultCenter = [31.9539, 35.9106]; // Jordan coordinates
          const defaultZoom = 13;

          try {
            // Initialize map
            locationMap = L.map('locationMap', {
              center: defaultCenter,
              zoom: defaultZoom,
              zoomControl: true
            });

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
              attribution: '© OpenStreetMap contributors',
              maxZoom: 19
            }).addTo(locationMap);

            loadGoogleMapsForChat(function() {
              addSearchControlToMap(locationMap, function(lat, lng) {
                updateLocationMarkerAndInputs(lat, lng);
              });
            });

            // Invalidate size after a short delay to ensure proper rendering
            setTimeout(function() {
              if (locationMap) {
                locationMap.invalidateSize();
              }
            }, 200);

            // Try to get user's current location
            if (navigator.geolocation) {
              navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                if (lat && lng && !isNaN(lat) && !isNaN(lng)) {
                  locationMap.setView([lat, lng], 13);
                  updateLocationMarker(lat, lng);
                } else {
                  // Use default location
                  updateLocationMarker(defaultCenter[0], defaultCenter[1]);
                }
              }, function(error) {
                // console.log('Geolocation error:', error);
                // Use default location
                updateLocationMarker(defaultCenter[0], defaultCenter[1]);
              });
            } else {
              // Use default location
              updateLocationMarker(defaultCenter[0], defaultCenter[1]);
            }

            // Handle map click
            locationMap.on('click', function(e) {
              if (e.latlng && e.latlng.lat && e.latlng.lng) {
                updateLocationMarker(e.latlng.lat, e.latlng.lng);
              }
            });

            // Handle map drag end (when user stops dragging)
            locationMap.on('dragend', function() {
              const center = locationMap.getCenter();
              if (center && center.lat && center.lng) {
                updateLocationMarker(center.lat, center.lng);
              }
            });

            // Handle zoom end
            locationMap.on('zoomend', function() {
              if (locationMarker) {
                const center = locationMap.getCenter();
                if (center && center.lat && center.lng) {
                  updateLocationMarker(center.lat, center.lng);
                }
              }
            });
          } catch (error) {
            console.error('Error initializing map:', error);
            alert('Error initializing map. Please refresh the page and try again.');
          }
        }

        // Function to update location marker and get address
        function updateLocationMarker(lat, lng) {
          // Validate coordinates
          if (!lat || !lng || isNaN(lat) || isNaN(lng)) {
            console.error('Invalid coordinates:', lat, lng);
            return;
          }

          // Ensure lat/lng are within valid ranges
          if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
            console.error('Coordinates out of range:', lat, lng);
            return;
          }

          selectedLatitude = lat;
          selectedLongitude = lng;

          // Update coordinates display
          const coordsElement = document.getElementById('locationCoordinates');
          if (coordsElement) {
            coordsElement.textContent = `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
          }

          // Enable send button
          const sendButton = document.getElementById('sendLocationPicker');
          if (sendButton) {
            sendButton.disabled = false;
          }

          // Check if map exists
          if (!locationMap) {
            console.error('Location map not initialized');
            return;
          }

          // Remove existing marker
          if (locationMarker) {
            locationMap.removeLayer(locationMarker);
          }

          // Add new marker
          try {
            locationMarker = L.marker([lat, lng], {
              draggable: true,
              icon: L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
              })
            }).addTo(locationMap);

            // Handle marker drag
            locationMarker.on('dragend', function(e) {
              const position = locationMarker.getLatLng();
              updateLocationMarker(position.lat, position.lng);
            });
          } catch (error) {
            console.error('Error adding marker:', error);
          }

          // Get address using reverse geocoding (using Nominatim - free service)
          getAddressFromCoordinates(lat, lng);
        }

        // Function to get address from coordinates using Nominatim
        function getAddressFromCoordinates(lat, lng) {
          const addressElement = document.getElementById('locationAddress');
          if (!addressElement) return;

          // Set default address to coordinates immediately
          selectedAddress = `Location: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
          addressElement.textContent = 'Loading address...';

          // Try to get address using a server-side proxy approach
          // Since CORS is blocking, we'll use coordinates as fallback
          // You can implement a server-side proxy if needed, but for now we'll skip geocoding
          // and just use coordinates to avoid CORS issues

          // For now, just use coordinates (you can add a server-side endpoint later if needed)
          setTimeout(function() {
            addressElement.textContent = selectedAddress;
          }, 500);

          // Optional: Try with a different CORS proxy (commented out to avoid errors)
          /*
          const proxyUrl = `https://cors-anywhere.herokuapp.com/https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;
          
          fetch(proxyUrl)
              .then(response => {
                  if (!response.ok) throw new Error('Network error');
                  return response.json();
              })
              .then(data => {
                  if (data && data.display_name) {
                      selectedAddress = data.display_name;
                      addressElement.textContent = data.display_name;
                  } else {
                      addressElement.textContent = selectedAddress;
                  }
              })
              .catch(error => {
                  console.log('Geocoding not available (using coordinates):', error.message);
                  addressElement.textContent = selectedAddress;
              });
          */
        }

        // Function to close location picker
        function closeLocationPicker() {
          const modal = document.getElementById('locationPickerModal');
          if (modal) {
            modal.classList.remove('show');
          }
          selectedLatitude = null;
          selectedLongitude = null;
          selectedAddress = '';
          const sendButton = document.getElementById('sendLocationPicker');
          if (sendButton) {
            sendButton.disabled = true;
          }
        }

        // Function to send selected location
        function sendSelectedLocation() {
          // Validate selected coordinates exist
          if (selectedLatitude === null || selectedLatitude === undefined ||
            selectedLongitude === null || selectedLongitude === undefined) {
            alert('Please select a location on the map');
            return;
          }

          // Parse and validate as numbers
          const lat = parseFloat(selectedLatitude);
          const lng = parseFloat(selectedLongitude);

          if (isNaN(lat) || isNaN(lng)) {
            console.error('Invalid coordinates:', selectedLatitude, selectedLongitude);
            alert('Invalid location coordinates. Please select a location on the map.');
            return;
          }

          // Additional range validation
          if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
            console.error('Coordinates out of range:', lat, lng);
            alert('Invalid location coordinates. Please select a valid location.');
            return;
          }

          closeLocationPicker();
          sendLocationMessage(lat, lng, selectedAddress);
        }

        // Event listeners for location picker
        $(document).ready(function() {
          // Close button
          $('#closeLocationPicker, #cancelLocationPicker').on('click', function() {
            closeLocationPicker();
          });

          // Send button
          $('#sendLocationPicker').on('click', function() {
            sendSelectedLocation();
          });

          // Close on overlay click
          $('#locationPickerModal').on('click', function(e) {
            if (e.target === this) {
              closeLocationPicker();
            }
          });

          // Close on Escape key
          $(document).on('keydown', function(e) {
            if (e.key === 'Escape') {
              const modal = document.getElementById('locationPickerModal');
              if (modal.classList.contains('show')) {
                closeLocationPicker();
              }
            }
          });
        });

        // Watermark uses #messagesContainer::before — delegate to the same updater as message loads
        function updateChatBackgroundHeight() {
          if (typeof updateMessagesBackgroundHeight === 'function') {
            updateMessagesBackgroundHeight();
          }
        }

        // Update background on scroll/resize/mutations of the element that actually scrolls
        $(document).ready(function() {
          const mc = document.getElementById('messagesContainer');
          if (!mc) return;

          $(mc).on('scroll', function() {
            setTimeout(updateChatBackgroundHeight, 50);
          });

          $(window).on('resize', function() {
            setTimeout(updateChatBackgroundHeight, 100);
          });

          const observer = new MutationObserver(function() {
            setTimeout(updateChatBackgroundHeight, 100);
          });
          observer.observe(mc, {
            childList: true,
            subtree: true,
            attributes: true
          });

          setTimeout(updateChatBackgroundHeight, 300);
          setTimeout(updateChatBackgroundHeight, 1000);
        });

        // Order Creation Variables
        let orderProducts = [];
        let orderProductAttachments = {};
        let allProductsList = [];
        /** Last conversation category_id (products.category_id) we loaded products for; null = none */
        let productsLoadedCategoryId = null;
        let filteredProductsList = [];
        const FARM_CATEGORY_ID = 3;
        const CLIENT_ORDER_DROPDOWN_CATEGORY_IDS = [2, 3, 5];
        let createOrderFarmMode = false;
        let clientOrderFarmMode = false;
        let clientOrderUseProductDropdown = true;
        let farmPeriodsList = [];
        let farmCalendarBusy = {};
        let farmCalendarCache = {};
        let datePickerFarmReservationMode = false;

        function farmBookingAllowedLocal(reservedPeriods, wantPeriod) {
          var r = [];
          (reservedPeriods || []).forEach(function(x) {
            var n = parseInt(x, 10);
            if (isNaN(n) || n <= 0) return;
            if (r.indexOf(n) === -1) r.push(n);
          });
          if (r.indexOf(3) !== -1) return false;
          if (r.indexOf(1) !== -1 && r.indexOf(2) !== -1) return false;
          if (wantPeriod === 3) return r.length === 0;
          if (wantPeriod === 1) {
            if (r.indexOf(1) !== -1) return false;
            return r.length === 0 || (r.length === 1 && r.indexOf(2) !== -1);
          }
          if (wantPeriod === 2) {
            if (r.indexOf(2) !== -1) return false;
            return r.length === 0 || (r.length === 1 && r.indexOf(1) !== -1);
          }
          return false;
        }

        function farmCalendarCacheKey(year, monthZeroBased) {
          return year + '-' + String(monthZeroBased + 1).padStart(2, '0');
        }

        function loadFarmCalendarMonth(year, monthZeroBased, done) {
          var key = farmCalendarCacheKey(year, monthZeroBased);
          if (farmCalendarCache[key]) {
            done();
            return;
          }
          $.ajax({
            url: API_BASE + 'farm_periods_calendar_api.php',
            type: 'GET',
            data: {
              action: 'calendar',
              category_id: FARM_CATEGORY_ID,
              year: year,
              month: monthZeroBased + 1
            },
            dataType: 'json'
          }).done(function(res) {
            if (res && res.status === 'ok' && res.days) {
              farmCalendarCache[key] = res.days;
            } else {
              farmCalendarCache[key] = {};
            }
          }).fail(function() {
            farmCalendarCache[key] = {};
          }).always(function() {
            done();
          });
        }

        function loadFarmPeriodsForDropdown(callback) {
          $.ajax({
            url: API_BASE + 'periods_fetch_api.php',
            type: 'GET',
            dataType: 'json'
          }).done(function(res) {
            if (res && res.status === 'success' && res.data) {
              farmPeriodsList = res.data;
            }
          }).always(function() {
            callback();
          });
        }

        function updateFarmPeriodOptionsForDate(dateStr) {
          if (!dateStr || !createOrderFarmMode) return;
          var monthApi = parseInt(dateStr.slice(5, 7), 10);
          var yearApi = parseInt(dateStr.slice(0, 4), 10);
          var cacheKey = yearApi + '-' + String(monthApi).padStart(2, '0');
          var days = farmCalendarCache[cacheKey] || {};
          var meta = days[dateStr] || { periods: [], full: false };
          var reserved = meta.periods || [];
          var $sel = $('#farmPeriodSelect');
          if (!$sel.length) return;
          $sel.find('option').each(function() {
            var v = $(this).val();
            if (!v) return;
            var pid = parseInt(v, 10);
            var allowed = !meta.full && farmBookingAllowedLocal(reserved, pid);
            $(this).prop('disabled', !allowed);
          });
          var cur = $sel.val();
          if (cur && $sel.find('option[value="' + cur + '"]:enabled').length === 0) {
            $sel.val('');
            if (orderProducts[0]) orderProducts[0].period = null;
          }
        }

        function updateClientFarmPeriodOptionsForDate(dateStr) {
          if (!dateStr || !clientOrderFarmMode) return;
          var monthApi = parseInt(dateStr.slice(5, 7), 10);
          var yearApi = parseInt(dateStr.slice(0, 4), 10);
          var cacheKey = yearApi + '-' + String(monthApi).padStart(2, '0');
          var days = farmCalendarCache[cacheKey] || {};
          var meta = days[dateStr] || { periods: [], full: false };
          var reserved = meta.periods || [];
          var $sel = $('#clientFarmPeriodSelect');
          if (!$sel.length) return;
          $sel.find('option').each(function() {
            var v = $(this).val();
            if (!v) return;
            var pid = parseInt(v, 10);
            var allowed = !meta.full && farmBookingAllowedLocal(reserved, pid);
            $(this).prop('disabled', !allowed);
          });
          var cur = $sel.val();
          if (cur && $sel.find('option[value="' + cur + '"]:enabled').length === 0) {
            $sel.val('');
            if (clientOrderProducts[0]) clientOrderProducts[0].period = null;
          }
        }

        function updateManualFarmPeriodOptionsForDate(dateStr) {
          if (!dateStr || !manualOrderFarmMode) return;
          var monthApi = parseInt(dateStr.slice(5, 7), 10);
          var yearApi = parseInt(dateStr.slice(0, 4), 10);
          var cacheKey = yearApi + '-' + String(monthApi).padStart(2, '0');
          var days = farmCalendarCache[cacheKey] || {};
          var meta = days[dateStr] || { periods: [], full: false };
          var reserved = meta.periods || [];
          var $sel = $('#manualFarmPeriodSelect');
          if (!$sel.length) return;
          $sel.find('option').each(function() {
            var v = $(this).val();
            if (!v) return;
            var pid = parseInt(v, 10);
            var allowed = !meta.full && farmBookingAllowedLocal(reserved, pid);
            $(this).prop('disabled', !allowed);
          });
          var cur = $sel.val();
          if (cur && $sel.find('option[value="' + cur + '"]:enabled').length === 0) {
            $sel.val('');
          }
        }

        // Update order modal translations
        function updateOrderModalTranslations() {
          const currentLang = getCurrentLangInstant();
          const translations = {
            'en': {
              'create_order': 'Create Order',
              'customer_information': 'Customer Information',
              'customer': 'Customer',
              'phone_number': 'Phone Number',
              'address': 'Address',
              'order_date': 'Order receipt date',
              'requested_products': 'Requested Products',
              'search_products': 'Search Products',
              'search_products_placeholder': 'Type to search products...',
              'add_product': 'Add Product',
              'cancel': 'Cancel',
              'select_product': 'Select Product',
              'price_jod': 'Price (JOD)',
              'price_jod_placeholder': 'Price (JOD)',
              'notes_optional': 'Notes (optional)',
              'notes_optional_placeholder': 'Notes (optional)',
              'choose_attachment': 'Choose Attachment',
              'no_attachment': 'No Attachment',
              'allowed_attachments_images_pdf_excel_word': 'Allowed: images, PDF, Excel, Word only.',
              'use_my_location': 'Use my location',
              'or_pick_on_map': 'or pick on map (optional)',
              'set_location_on_map': 'Set location on map (optional)',
              'address_map_optional': 'Address / map location (optional)'
            },
            'ar': {
              'create_order': 'إنشاء طلب',
              'manual_order': 'طلب يدوي',
              'customer_information': 'معلومات العميل',
              'customer': 'العميل',
              'phone_number': 'رقم الهاتف',
              'address': 'العنوان',
              'order_date': 'تاريخ استلام الطلب',
              'requested_products': 'المنتجات المطلوبة',
              'use_my_location': 'استخدم موقعي',
              'or_pick_on_map': 'أو اختر على الخريطة (اختياري)',
              'set_location_on_map': 'تحديد الموقع على الخريطة (اختياري)',
              'address_map_optional': 'العنوان والموقع على الخريطة (اختياري)',
              'search_products': 'البحث عن المنتجات',
              'search_products_placeholder': 'اكتب للبحث عن المنتجات...',
              'add_product': 'إضافة منتج',
              'cancel': 'إلغاء',
              'select_product': 'اختر المنتج',
              'price_jod': 'السعر (دينار)',
              'price_jod_placeholder': 'السعر (دينار)',
              'notes_optional': 'ملاحظات (اختياري)',
              'notes_optional_placeholder': 'ملاحظات (اختياري)',
              'choose_attachment': 'اختر المرفق',
              'no_attachment': 'لا يوجد مرفق',
              'allowed_attachments_images_pdf_excel_word': 'المسموح: صور، PDF، Excel، Word فقط.',
              'order_rejected_success': 'تم رفض الطلب بنجاح',
              'order_rejected_error': 'فشل رفض الطلب',
              'order_rejected_error_message': 'فشل رفض الطلب. يرجى المحاولة مرة أخرى.',
              'order_rejected_error_message_title': 'فشل رفض الطلب',
              'order_rejected_error_message_body': 'فشل رفض الطلب. يرجى المحاولة مرة أخرى.',
              'order_rejected_error_message_button': 'إعادة المحاولة',
              'order_rejected_error_message_button_text': 'إعادة المحاولة',
            }
          };
          
          const t = translations[currentLang] || translations['en'];
          
          const $header = $('#createOrderModal .co-modal-title[data-translate="create_order"]');
          if ($header.length) {
            $header.text(t.create_order);
          }
          
          // Update create order button text
          const $createOrderBtn = $('#createOrderBtn');
          if ($createOrderBtn.length) {
            const $btnText = $createOrderBtn.find('span');
            if ($btnText.length) {
              $btnText.text(t.create_order);
            }
            $createOrderBtn.attr('title', t.create_order);
          }
          
          // Update convert user type button text
          const $convertUserTypeBtn = $('#convertUserTypeBtn');
          if ($convertUserTypeBtn.length) {
            const convertText = getTranslatedText('convert_user_type', 'Convert User Type');
            const $btnText = $convertUserTypeBtn.find('span');
            if ($btnText.length) {
              $btnText.text(convertText);
            }
            $convertUserTypeBtn.attr('title', convertText);
          }
          
          // Update manual order button text
          const $createManualOrderBtn = $('#createManualOrderBtn');
          if ($createManualOrderBtn.length) {
            let manualText = t.manual_order || getTranslatedText('manual_order', 'Manual Order');
            // If translation returns the key itself (with underscore), use fallback
            if (manualText === 'manual_order' || manualText.indexOf('_') !== -1) {
              const currentLang = getCurrentLangInstant();
              manualText = currentLang === 'ar' ? 'طلب يدوي' : 'Manual Order';
            }
            const $btnText = $createManualOrderBtn.find('span');
            if ($btnText.length) {
              $btnText.text(manualText);
            }
            $createManualOrderBtn.attr('title', manualText);
          }
          
          // Update section headers
          $('#createOrderModal .co-section-title[data-translate="customer_information"]').text(t.customer_information);
          $('#createOrderModal .co-section-title[data-translate="requested_products"]').text(t.requested_products);
          
          // Update labels
          $('#createOrderModal label[data-translate="customer"]').text(t.customer);
          $('#createOrderModal label[data-translate="phone_number"]').text(t.phone_number);
          if ($('#createOrderModal').hasClass('farm-order-mode')) {
            $('#orderAddressFieldLabel').text(t.address_map_optional || 'Address / map location (optional)');
            $('#orderTitle').attr('placeholder', t.address_map_optional || '');
          } else {
            $('#orderAddressFieldLabel').text(t.address);
            $('#orderTitle').attr('placeholder', t.address);
          }
          $('#createOrderModal label[data-translate="order_date"]').text((t.order_date && t.order_date !== 'order_date') ? t.order_date : (getCurrentLangInstant() === 'ar' ? 'تاريخ استلام الطلب' : 'Order receipt date'));
          $('#createOrderModal span[data-translate="use_my_location"]').text(t.use_my_location);
          $('#createOrderModal [data-translate="or_pick_on_map"]').text(t.or_pick_on_map);
          $('#createOrderModal label[data-translate="set_location_on_map"]').text(t.set_location_on_map);
          
          // Update buttons - use more specific selectors
          const $addProductSpan = $('#addProductBtn').find('span[data-translate="add_product"]');
          if ($addProductSpan.length) {
            $addProductSpan.text(t.add_product);
          } else {
            // If span doesn't exist, update the button text directly
            const $addBtn = $('#addProductBtn');
            if ($addBtn.length) {
              $addBtn.html('<i class="material-icons" aria-hidden="true">add</i><span data-translate="add_product">' + t.add_product + '</span>');
            }
          }
          
          const $cancelBtn = $('#cancelCreateOrderBtn');
          if ($cancelBtn.length) {
            $cancelBtn.text(t.cancel);
          }
          
          const $submitBtn = $('#submitCreateOrderBtn');
          if ($submitBtn.length) {
            $submitBtn.text(t.create_order);
          }

          if (typeof refreshDatePickerModalI18n === 'function') {
            refreshDatePickerModalI18n();
          }
        }

        // Update rejection modal translations
        function updateRejectionModalTranslations() {
          const currentLang = getCurrentLangInstant();
          const translations = {
            'en': {
              'rejection_reason_title': 'Rejection Reason',
              'rejection_reason_required': 'Please enter the reason for rejecting this order (required)',
              'rejection_reason_placeholder': 'Enter rejection reason here...',
              'cancel': 'Cancel',
              'reject_order': 'Reject Order',
              'rejecting': 'Rejecting...'
            },
            'ar': {
              'rejection_reason_title': 'سبب الرفض',
              'rejection_reason_required': 'يرجى إدخال سبب رفض هذا الطلب (مطلوب)',
              'rejection_reason_placeholder': 'أدخل سبب الرفض هنا...',
              'cancel': 'إلغاء',
              'reject_order': 'رفض الطلب',
              'rejecting': 'جاري الرفض...'
            }
          };
          
          const t = translations[currentLang] || translations['en'];
          
          // Update modal header
          const $header = $('#rejectionModal .payment-modal-header div[data-translate="rejection_reason_title"]');
          if ($header.length) {
            $header.text(t.rejection_reason_title);
          }
          
          // Update body text
          const $requiredText = $('#rejectionModal p[data-translate="rejection_reason_required"]');
          if ($requiredText.length) {
            $requiredText.text(t.rejection_reason_required);
          }
          
          // Update placeholder
          const $textarea = $('#rejectionReasonInput');
          if ($textarea.length) {
            $textarea.attr('placeholder', t.rejection_reason_placeholder);
          }
          
          // Update buttons (only if not disabled/processing)
          const $cancelBtn = $('#cancelRejectionBtn');
          if ($cancelBtn.length && !$cancelBtn.prop('disabled')) {
            $cancelBtn.text(t.cancel);
          }
          
          const $rejectBtn = $('#confirmRejectionBtn');
          if ($rejectBtn.length && !$rejectBtn.prop('disabled')) {
            $rejectBtn.text(t.reject_order);
          }
        }

        // Update payment modal buttons
        function updatePaymentModalButtons() {
          const currentLang = getCurrentLangInstant();
          const confirmText = getTranslatedText('confirm', 'Confirm');
          const cancelText = getTranslatedText('cancel', 'Cancel');
          
          const $confirmBtn = $('#confirmPaymentBtn');
          if ($confirmBtn.length && !$confirmBtn.prop('disabled')) {
            $confirmBtn.text(confirmText);
          }
          
          const $cancelBtn = $('#cancelPaymentBtn');
          if ($cancelBtn.length) {
            $cancelBtn.text(cancelText);
          }
        }

        // Update category selection modal translations
        function updateCategoryModalTranslations() {
          const currentLang = getCurrentLangInstant();
          const translations = {
            'en': {
              'select_category': 'Select Category',
              'select_category_message': 'Please select a category to view conversations'
            },
            'ar': {
              'select_category': 'اختر التصنيف',
              'select_category_message': 'يرجى اختيار تصنيف لعرض المحادثات'
            }
          };
          
          const t = translations[currentLang] || translations['en'];
          
          // Update modal header
          const $header = $('#categorySelectionModal .payment-modal-header div[data-translate="select_category"]');
          if ($header.length) {
            $header.text(t.select_category);
          }
          
          // Update body message
          const $message = $('#categorySelectionModal p[data-translate="select_category_message"]');
          if ($message.length) {
            $message.text(t.select_category_message);
          }
        }
        
        // Initialize order creation modal
        function initOrderCreationModal() {
          // Update translations for the modal
          updateOrderModalTranslations();
          
          // Update rejection modal translations
          if (typeof updateRejectionModalTranslations === 'function') {
            updateRejectionModalTranslations();
          }
          
          // Update payment modal buttons
          if (typeof updatePaymentModalButtons === 'function') {
            updatePaymentModalButtons();
          }
          
          // Reset form — destroy Select2 only inside this modal (avoids errors + other modals)
          $('#createOrderModal .product-select').each(function() {
            var $el = $(this);
            if ($el.length && $el.hasClass('select2-hidden-accessible')) {
              try { $el.select2('destroy'); } catch (err) { /* ignore */ }
            }
          });
          orderProducts = [];
          orderProductAttachments = {};
          $('#orderProductsContainer').empty();
          $('#createOrderError').hide();
          createOrderFarmMode = false;
          farmPeriodsList = [];
          farmCalendarBusy = {};
          farmCalendarCache = {};
          $('#addProductBtn').show().prop('disabled', false);
          $('#submitCreateOrderBtn').prop('disabled', false);
          
          if (!currentConversationId) {
            showSelectConversationWarning();
            return;
          }
          
          const conv = conversations.find(c => c.conversation_id == currentConversationId);
          if (!conv) {
            const currentLang = getCurrentLangInstant();
            const alertMsg = currentLang === 'ar' ? 'المحادثة غير موجودة' : 'Conversation not found';
            alert(alertMsg);
            return;
          }
          
          createOrderFarmMode = parseInt(String(conv.job_id || 0), 10) === FARM_CATEGORY_ID;
          
          // Get client info from conversation
          $('#orderCustomerName').val(conv.client_name || '');
          $('#orderTitle').val('');
          // Set date in YYYY-MM-DD format
          const today = new Date();
          const year = today.getFullYear();
          const month = String(today.getMonth() + 1).padStart(2, '0');
          const day = String(today.getDate()).padStart(2, '0');
          $('#orderDate').val(`${year}-${month}-${day}`);
          
          // Fetch client phone from API
          // Determine which API endpoint to use based on user type
          const userTypeId = parseInt(getUserTypeId()) || 0;
          let phoneApiUrl;
          let phoneApiData = { conversation_id: currentConversationId };
          
          if (userTypeId === 3) {
            phoneApiUrl = API_BASE + 'conversation_fetch_list_api_v3.php';
            phoneApiData.client_id = currentClientId;
          } else {
            phoneApiUrl = API_BASE + 'conversation_fetch_list_api_v3.php';
            phoneApiData.user_id = currentClientId;
            phoneApiData.user_type_id = userTypeId;
          }

          // Open modal immediately; load phone asynchronously.
          loadProductsForOrder(conv.job_id || conv.category_id);
          addProductToOrder();
          if (createOrderFarmMode) {
            var nd = new Date();
            loadFarmCalendarMonth(nd.getFullYear(), nd.getMonth(), function() {});
          }
          $('#orderLatitude').val('');
          $('#orderLongitude').val('');
          $('#createOrderAddressSection').toggle(!createOrderFarmMode);
          $('#createOrderModal').toggleClass('farm-order-mode', !!createOrderFarmMode);
          if (createOrderFarmMode) {
            $('#orderTitle').val('');
          }
          setTimeout(function() {
            updateOrderModalTranslations();
            $('#createOrderModal').show();
            if (!createOrderFarmMode) {
              setTimeout(function() { initChatOrderMap('orderLocationMap', 'orderLatitude', 'orderLongitude'); }, 300);
            }
          }, 100);
          
          $.ajax({
            url: phoneApiUrl,
            type: 'POST',
            data: phoneApiData,
            dataType: 'json',
            success: function(response) {
              let phone = '';
              // Handle different response formats
              if (Array.isArray(response) && response.length > 0) {
                phone = response[0].client_phone || '';
              } else if (response && response.conversations && Array.isArray(response.conversations) && response.conversations.length > 0) {
                phone = response.conversations[0].client_phone || '';
              } else if (response && response.data && Array.isArray(response.data) && response.data.length > 0) {
                phone = response.data[0].client_phone || '';
              } else if (response && response.client_phone) {
                phone = response.client_phone || '';
              }
              $('#orderPhoneNumber').val(phone);
            },
            error: function(xhr, status, error) {
              console.error('Error fetching client phone:', error);
              // If fetch fails, try to get from user_data or show empty
              const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
              const phone = userData.phone || '';
              $('#orderPhoneNumber').val(phone);
            }
          });
        }
        
        // Optional location map for order modals (Leaflet) - same behavior as chat "send location": default to device location
        var chatOrderMaps = {};
        var CHAT_ORDER_MAP_DEFAULT = [31.9539, 35.9106];
        var CHAT_ORDER_MAP_ZOOM = 12;
        function updateChatOrderMapMarkerAndInputs(mapId, latInputId, lngInputId, lat, lng) {
          if (lat == null || lng == null || isNaN(lat) || isNaN(lng)) return;
          $('#' + latInputId).val(lat);
          $('#' + lngInputId).val(lng);
          var ref = chatOrderMaps[mapId];
          if (!ref || !ref.map) return;
          if (ref.marker) ref.map.removeLayer(ref.marker);
          ref.marker = L.marker([lat, lng]).addTo(ref.map);
          chatOrderMaps[mapId].marker = ref.marker;
        }
        function initChatOrderMap(mapId, latInputId, lngInputId) {
          var el = document.getElementById(mapId);
          if (!el || typeof L === 'undefined') return;
          if (chatOrderMaps[mapId]) {
            chatOrderMaps[mapId].map.invalidateSize();
            if (navigator.geolocation) {
              navigator.geolocation.getCurrentPosition(
                function(pos) {
                  var lat = pos.coords.latitude;
                  var lng = pos.coords.longitude;
                  chatOrderMaps[mapId].map.setView([lat, lng], 13);
                  updateChatOrderMapMarkerAndInputs(mapId, latInputId, lngInputId, lat, lng);
                },
                function() {
                  chatOrderMaps[mapId].map.setView(CHAT_ORDER_MAP_DEFAULT, CHAT_ORDER_MAP_ZOOM);
                },
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
              );
            }
            return;
          }
          try {
            var map = L.map(mapId, { center: CHAT_ORDER_MAP_DEFAULT, zoom: CHAT_ORDER_MAP_ZOOM, zoomControl: true });
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 19 }).addTo(map);
            chatOrderMaps[mapId] = { map: map, marker: null };
            // Load Google Places when available; otherwise Nominatim search (addSearchControlToMap)
            loadGoogleMapsForChat(function() {
              addSearchControlToMap(map, function(lat, lng) {
                updateChatOrderMapMarkerAndInputs(mapId, latInputId, lngInputId, lat, lng);
              });
            });
            setTimeout(function() { if (map) map.invalidateSize(); }, 200);
            if (navigator.geolocation) {
              navigator.geolocation.getCurrentPosition(
                function(pos) {
                  var lat = pos.coords.latitude;
                  var lng = pos.coords.longitude;
                  map.setView([lat, lng], 13);
                  updateChatOrderMapMarkerAndInputs(mapId, latInputId, lngInputId, lat, lng);
                },
                function() {
                  map.setView(CHAT_ORDER_MAP_DEFAULT, CHAT_ORDER_MAP_ZOOM);
                },
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
              );
            } else {
              map.setView(CHAT_ORDER_MAP_DEFAULT, CHAT_ORDER_MAP_ZOOM);
            }
            map.on('click', function(e) {
              if (e.latlng && e.latlng.lat != null && e.latlng.lng != null) {
                updateChatOrderMapMarkerAndInputs(mapId, latInputId, lngInputId, e.latlng.lat, e.latlng.lng);
              }
            });
            map.on('dragend', function() {
              var center = map.getCenter();
              if (center && center.lat != null && center.lng != null) {
                updateChatOrderMapMarkerAndInputs(mapId, latInputId, lngInputId, center.lat, center.lng);
              }
            });
            map.on('zoomend', function() {
              var ref = chatOrderMaps[mapId];
              if (ref && ref.marker) {
                var center = map.getCenter();
                if (center && center.lat != null && center.lng != null) {
                  updateChatOrderMapMarkerAndInputs(mapId, latInputId, lngInputId, center.lat, center.lng);
                }
              }
            });
          } catch (err) { console.error('Chat order map init error:', err); }
        }
        function setChatOrderMapMarker(mapId, latInputId, lngInputId, lat, lng) {
          var ref = chatOrderMaps[mapId];
          if (!ref || !ref.map) return;
          ref.map.setView([lat, lng], 15);
          updateChatOrderMapMarkerAndInputs(mapId, latInputId, lngInputId, lat, lng);
        }
        
        // Load products for order dropdown — only products in the conversation's category
        // (conv.job_id from API is conversations.category_id, same as products.category_id)
        function loadProductsForOrder(jobId) {
          const catId = parseInt(String(jobId || 0), 10);
          if (isNaN(catId) || catId <= 0) {
            allProductsList = [];
            productsLoadedCategoryId = null;
            setTimeout(function() {
              updateProductDropdowns();
              updateClientProductDropdowns();
            }, 0);
            return;
          }
          if (productsLoadedCategoryId === catId) {
            setTimeout(function() {
              updateProductDropdowns();
              updateClientProductDropdowns();
            }, 0);
            return;
          }
          $.ajax({
            url: API_BASE + 'product_fetch_api.php',
            type: 'POST',
            data: { category_id: catId },
            dataType: 'json',
            success: function(response) {
              if (response.status === 'success' && response.data) {
                allProductsList = response.data;
                productsLoadedCategoryId = catId;
                console.log('Loaded products for category', catId, ':', allProductsList.length);
                setTimeout(function() {
                  updateProductDropdowns();
                  updateClientProductDropdowns();
                }, 100);
              } else {
                console.error('Failed to load products:', response.message);
                allProductsList = [];
                productsLoadedCategoryId = null;
                $('#createOrderError').text('Failed to load products: ' + (response.message || 'Unknown error')).show();
              }
            },
            error: function(xhr, status, error) {
              console.error('Error loading products:', error);
              console.error('Response:', xhr.responseText);
              allProductsList = [];
              productsLoadedCategoryId = null;
              let errorMsg = 'Error loading products';
              try {
                const response = JSON.parse(xhr.responseText);
                if (response.message) {
                  errorMsg = response.message;
                }
              } catch (e) {
                // Use default error message
              }
              $('#createOrderError').text(errorMsg).show();
            }
          });
        }
        
        // Client order modal: Select2 for .client-product-select
        function updateClientProductDropdowns() {
          $('#createClientOrderModal .client-product-select').each(function() {
            const $select = $(this);
            const currentValue = $select.val();
            const isSelect2 = $select.hasClass('select2-hidden-accessible');
            if (isSelect2) {
              try {
                $select.select2('destroy');
              } catch (err) {
                $select.removeClass('select2-hidden-accessible').removeAttr('data-select2-id').next('.select2-container').remove();
              }
            }
            $select.empty();
            const currentLang = getCurrentLangInstant();
            const selectProductText = currentLang === 'ar' ? 'اختر المنتج' : 'Select Product';
            $select.append(`<option value="">${selectProductText}</option>`);
            if (allProductsList && allProductsList.length > 0) {
              allProductsList.forEach(function(product) {
                $select.append(`<option value="${product.id}" ${String(currentValue) === String(product.id) ? 'selected' : ''}>${product.name}</option>`);
              });
            }
            setTimeout(function() {
              const currentLangForSelect2 = getCurrentLangInstant();
              const select2Translations = {
                'en': { 'placeholder': 'Select Product', 'noResults': 'No products found', 'searching': 'Searching...' },
                'ar': { 'placeholder': 'اختر المنتج', 'noResults': 'لم يتم العثور على منتجات', 'searching': 'جاري البحث...' }
              };
              const select2T = select2Translations[currentLangForSelect2] || select2Translations['en'];
              $select.select2({
                placeholder: select2T.placeholder,
                allowClear: true,
                width: '100%',
                dropdownParent: $('#createClientOrderModal'),
                language: {
                  noResults: function() { return select2T.noResults; },
                  searching: function() { return select2T.searching; }
                }
              });
              if (currentValue) {
                $select.val(currentValue).trigger('change');
              }
            }, 10);
          });
        }
        
        // Update all product dropdowns and initialize Select2
        function updateProductDropdowns() {
          $('.product-select').each(function() {
            const $select = $(this);
            const currentValue = $select.val();
            const isSelect2 = $select.hasClass('select2-hidden-accessible');
            
            // Destroy Select2 if it exists
            if (isSelect2) {
              $select.select2('destroy');
            }
            
            // Clear and populate options
            $select.empty();
            const currentLang = getCurrentLangInstant();
            const selectProductText = currentLang === 'ar' ? 'اختر المنتج' : 'Select Product';
            $select.append(`<option value="">${selectProductText}</option>`);
            
            // Add all products to dropdown
            if (allProductsList && allProductsList.length > 0) {
              allProductsList.forEach(function(product) {
                $select.append(`<option value="${product.id}" ${currentValue == product.id ? 'selected' : ''}>${product.name}</option>`);
              });
            }
            
            // Initialize Select2 with a small delay to ensure DOM is ready
            setTimeout(function() {
              const currentLangForSelect2 = getCurrentLangInstant();
              const select2Translations = {
                'en': {
                  'placeholder': 'Select Product',
                  'noResults': 'No products found',
                  'searching': 'Searching...'
                },
                'ar': {
                  'placeholder': 'اختر المنتج',
                  'noResults': 'لم يتم العثور على منتجات',
                  'searching': 'جاري البحث...'
                }
              };
              const select2T = select2Translations[currentLangForSelect2] || select2Translations['en'];
              
              $select.select2({
                placeholder: select2T.placeholder,
                allowClear: true,
                width: '100%',
                dropdownParent: $('#createOrderModal'),
                language: {
                  noResults: function() {
                    return select2T.noResults;
                  },
                  searching: function() {
                    return select2T.searching;
                  }
                }
              });
              
              // Restore value if it was set
              if (currentValue) {
                $select.val(currentValue).trigger('change');
              }
            }, 10);
          });
        }
        
        // Add product to order
        function addProductToOrder() {
          const productIndex = orderProducts.length;
          const farmRow = createOrderFarmMode && productIndex === 0;
          orderProducts.push({
            product_id: '',
            price: '',
            note: '',
            quantity: '',
            attachment: null,
            period: null,
            reservation_date: ''
          });
          
          // Get translations
          const currentLang = getCurrentLangInstant();
          const translations = {
            'en': {
              'product': 'Product',
              'select_product': 'Select Product',
              'price_jod': 'Price (JOD)',
              'price_jod_placeholder': 'Price (JOD)',
              'notes_optional': 'Notes (optional)',
              'notes_optional_placeholder': 'Notes (optional)',
              'choose_attachment': 'Choose Attachment',
              'no_attachment': 'No Attachment',
              'allowed_attachments_images_pdf_excel_word': 'Allowed: images, PDF, Excel, Word only.',
              'reservation_date': 'Reservation date',
              'select_period': 'Select period',
              'period_label': 'Period'
            },
            'ar': {
              'product': 'المنتج',
              'select_product': 'اختر المنتج',
              'price_jod': 'السعر (دينار)',
              'price_jod_placeholder': 'السعر (دينار)',
              'notes_optional': 'ملاحظات (اختياري)',
              'notes_optional_placeholder': 'ملاحظات (اختياري)',
              'choose_attachment': 'اختر المرفق',
              'no_attachment': 'لا يوجد مرفق',
              'reservation_date': 'تاريخ الحجز',
              'select_period': 'اختر الفترة',
              'period_label': 'الفترة'
            }
          };
          const t = translations[currentLang] || translations['en'];
          const farmFieldsHtml = farmRow ? `
              <div class="product-field farm-reservation-fields">
                <label>${t.reservation_date}</label>
                <input type="text" id="farmReservationDate" readonly placeholder="${t.reservation_date}" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off">
              </div>
              <div class="product-field farm-reservation-fields">
                <label>${t.period_label}</label>
                <select id="farmPeriodSelect" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;">
                  <option value="">${t.select_period}</option>
                </select>
              </div>` : '';
          
          const productHtml = `
            <div class="product-item" data-index="${productIndex}">
              <div class="product-item-header">
                <span class="product-item-title">${t.product} #${productIndex + 1}</span>
                <i class="material-icons product-item-delete" onclick="removeProductFromOrder(${productIndex})">delete</i>
              </div>
              <div class="product-field">
                <label>${t.select_product}</label>
                <select class="product-select" data-index="${productIndex}" style="width: 100%;">
                  <option value="">${t.select_product}</option>
                </select>
              </div>
              <div class="product-field">
                <label>${t.price_jod}</label>
                <input type="number" class="product-price" data-index="${productIndex}" placeholder="${t.price_jod_placeholder}" step="0.01" min="0" autocomplete="off" autocorrect="off">
              </div>
              <div class="product-qty-field-wrap" data-index="${productIndex}" style="display:none;"></div>
              ${farmFieldsHtml}
              <div class="product-field">
                <label>${t.notes_optional}</label>
                <textarea class="product-note" data-index="${productIndex}" placeholder="${t.notes_optional_placeholder}" autocomplete="off" autocorrect="off"></textarea>
              </div>
              <div class="attachment-section" id="attachmentSection_${productIndex}">
                <div style="display: flex; flex-direction: column; gap: 8px; width: 100%;">
                  <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <button type="button" class="attachment-btn" onclick="chooseProductAttachment(${productIndex})">
                      <i class="material-icons" style="font-size: 18px;">attach_file</i>
                      <span>${t.choose_attachment}</span>
                    </button>
                    <span class="attachment-status" id="attachmentStatus_${productIndex}">${t.no_attachment}</span>
                  </div>
                  <div id="attachmentList_${productIndex}" style="display: flex; flex-direction: column; gap: 6px;">
                    <!-- Attachment items will be added here -->
                  </div>
                </div>
                <input type="file" id="productAttachment_${productIndex}" style="display: none;" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv" onchange="handleProductAttachment(${productIndex}, this)">
              </div>
            </div>
          `;
          
          $('#orderProductsContainer').append(productHtml);
          
          // Initialize Select2 for this specific dropdown after DOM is ready
          setTimeout(function() {
            const $select = $(`.product-select[data-index="${productIndex}"]`);
            if ($select.length && !$select.hasClass('select2-hidden-accessible')) {
              // Populate options first if products are loaded
              if (allProductsList && allProductsList.length > 0) {
                $select.empty();
                $select.append(`<option value="">${t.select_product}</option>`);
                allProductsList.forEach(function(product) {
                  $select.append(`<option value="${product.id}">${product.name}</option>`);
                });
              }
              
              // Initialize Select2 with translations
              const currentLangForSelect2 = getCurrentLangInstant();
              const select2Translations = {
                'en': {
                  'placeholder': 'Select Product',
                  'noResults': 'No products found',
                  'searching': 'Searching...'
                },
                'ar': {
                  'placeholder': 'اختر المنتج',
                  'noResults': 'لم يتم العثور على منتجات',
                  'searching': 'جاري البحث...'
                }
              };
              const select2T = select2Translations[currentLangForSelect2] || select2Translations['en'];
              
              $select.select2({
                placeholder: select2T.placeholder,
                allowClear: true,
                width: '100%',
                dropdownParent: $('#createOrderModal'),
                language: {
                  noResults: function() {
                    return select2T.noResults;
                  },
                  searching: function() {
                    return select2T.searching;
                  }
                }
              });
            } else {
              // If products not loaded yet, just populate when they arrive
              updateProductDropdowns();
            }
          }, 100);
          
          // Add event listeners
          const updateProductQtyAvailabilityLabel = function(idx, baseAvailable) {
            const $wrap = $(`.product-qty-field-wrap[data-index="${idx}"]`);
            const langQ = getCurrentLangInstant();
            const lbl = langQ === 'ar' ? 'الكمية' : 'Quantity';
            $wrap.find('.product-qty-label').text(lbl);
          };

          $(`.product-select[data-index="${productIndex}"]`).on('change', function() {
            const idx = parseInt($(this).data('index'));
            const productId = $(this).val();
            const $wrap = $(`.product-qty-field-wrap[data-index="${idx}"]`);
            if (!orderProducts[idx]) {
              return;
            }
            orderProducts[idx].product_id = productId;
            if (!productId) {
              $wrap.empty().hide();
              delete orderProducts[idx].quantity;
              return;
            }
            const product = allProductsList.find(p => p.id == productId);
            if (product && product.price) {
              $(`.product-price[data-index="${idx}"]`).val(product.price);
              orderProducts[idx].price = product.price;
            }
            const mid = product ? parseInt(String(product.main_category_id), 10) : NaN;
            if (product && (mid === 2 || mid === 5)) {
              const avail = (product.available_quantity != null && product.available_quantity !== '') ? product.available_quantity : (product.qty != null ? product.qty : 0);
              const currentQty = orderProducts[idx].quantity != null && orderProducts[idx].quantity !== '' ? orderProducts[idx].quantity : '';
              $wrap.html('<div class="product-field"><label class="product-qty-label"></label><input type="number" class="product-qty" data-index="' + idx + '" min="1" max="' + avail + '" step="1" value="' + currentQty + '" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off" /></div>').show();
              updateProductQtyAvailabilityLabel(idx, avail);
              $wrap.find('.product-qty').off('input.qty').on('input.qty', function() {
                if (orderProducts[idx]) {
                  orderProducts[idx].quantity = $(this).val();
                }
              });
            } else {
              $wrap.empty().hide();
              delete orderProducts[idx].quantity;
            }
          });
          
          $(`.product-price[data-index="${productIndex}"]`).on('input', function() {
            const idx = parseInt($(this).data('index'));
            if (orderProducts[idx]) {
              orderProducts[idx].price = $(this).val();
            }
          });
          
          $(`.product-note[data-index="${productIndex}"]`).on('input', function() {
            const idx = parseInt($(this).data('index'));
            if (orderProducts[idx]) {
              orderProducts[idx].note = $(this).val();
            }
          });

          if (createOrderFarmMode) {
            $('#addProductBtn').hide();
            if (farmRow) {
              loadFarmPeriodsForDropdown(function() {
                var $sel = $('#farmPeriodSelect');
                if ($sel.length) {
                  $sel.empty().append('<option value="">' + t.select_period + '</option>');
                  farmPeriodsList.forEach(function(p) {
                    $sel.append($('<option></option>').attr('value', p.id).text(p.name_ar || p.name || ('#' + p.id)));
                  });
                }
                $('#farmReservationDate').off('click.farm').on('click.farm', function(e) {
                  e.preventDefault();
                  openDatePicker('#farmReservationDate');
                });
                $('#farmPeriodSelect').off('change.farm').on('change.farm', function() {
                  var v = $(this).val();
                  if (orderProducts[0]) {
                    orderProducts[0].period = v ? parseInt(v, 10) : null;
                  }
                });
              });
            }
          } else {
            $('#addProductBtn').show();
          }
        }
        
        // Remove product from order
        window.removeProductFromOrder = function(index) {
          // Store current values before removing
          const productsToKeep = [];
          const attachmentsToKeep = {};
          
          orderProducts.forEach(function(product, idx) {
            if (idx !== index) {
              productsToKeep.push(product);
              if (orderProductAttachments[idx]) {
                attachmentsToKeep[productsToKeep.length - 1] = orderProductAttachments[idx];
              }
            }
          });
          
          // Update arrays
          orderProducts = productsToKeep;
          orderProductAttachments = attachmentsToKeep;
          
          // Destroy all Select2 instances before re-rendering
          $('.product-select').select2('destroy');
          
          // Re-render all products
          $('#orderProductsContainer').empty();
          orderProducts.forEach(function(product, idx) {
            addProductToOrder();
            // Restore values after a short delay to ensure DOM is ready
            setTimeout(function() {
              if (product.product_id) {
                $(`.product-select[data-index="${idx}"]`).val(product.product_id).trigger('change');
              }
              if (product.price) {
                $(`.product-price[data-index="${idx}"]`).val(product.price);
              }
              if (product.note) {
                $(`.product-note[data-index="${idx}"]`).val(product.note);
              }
              if (createOrderFarmMode && idx === 0) {
                if (product.reservation_date) {
                  $('#farmReservationDate').val(product.reservation_date);
                }
                if (product.period) {
                  $('#farmPeriodSelect').val(String(product.period));
                }
                if (product.reservation_date) {
                  updateFarmPeriodOptionsForDate(product.reservation_date);
                }
              }
              if (orderProductAttachments[idx]) {
                // Check if it's an array (multiple attachments) or single file
                if (Array.isArray(orderProductAttachments[idx])) {
                  updateAttachmentList(idx);
                } else {
                  // Single attachment (backward compatibility)
                  $(`#attachmentStatus_${idx}`).text(orderProductAttachments[idx].name);
                }
              }
            }, 50);
          });
        };
        
        // Choose product attachment
        window.chooseProductAttachment = function(index) {
          $(`#productAttachment_${index}`).click();
        };
        
        // Allowed attachment types: all images + PDF, Excel, Word only
        const ALLOWED_ATTACHMENT_EXTS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv'];
        function isAllowedAttachmentFile(file) {
          if (file.type && file.type.startsWith('image/')) return true;
          const name = (file.name || '').toLowerCase();
          const ext = name.split('.').pop() || '';
          return ALLOWED_ATTACHMENT_EXTS.indexOf(ext) !== -1;
        }
        
        // Handle product attachment (multiple files)
        window.handleProductAttachment = function(index, input) {
          if (!input.files || input.files.length === 0) return;
          
          const files = Array.from(input.files);
          const valid = files.filter(isAllowedAttachmentFile);
          const rejected = files.filter(function(f) { return !isAllowedAttachmentFile(f); });
          if (rejected.length > 0) {
            const msg = (typeof getTranslatedText === 'function' ? getTranslatedText('allowed_attachments_images_pdf_excel_word', 'Allowed: images, PDF, Excel, Word only.') : 'Allowed: images, PDF, Excel, Word only.');
            if (typeof showToast === 'function') showToast(msg, 'warning'); else alert(msg);
          }
          if (valid.length === 0) { input.value = ''; return; }
          
          if (!orderProductAttachments[index]) {
            orderProductAttachments[index] = [];
          }
          valid.forEach(function(file) { orderProductAttachments[index].push(file); });
          updateAttachmentList(index);
          input.value = '';
        };
        
        // Update attachment list UI
        function updateAttachmentList(productIndex) {
          const $attachmentList = $(`#attachmentList_${productIndex}`);
          const $attachmentStatus = $(`#attachmentStatus_${productIndex}`);
          
          if (!orderProductAttachments[productIndex] || orderProductAttachments[productIndex].length === 0) {
            $attachmentList.empty();
            const currentLang = getCurrentLangInstant();
            const noAttachmentText = currentLang === 'ar' ? 'لا يوجد مرفق' : 'No Attachment';
            $attachmentStatus.text(noAttachmentText);
            return;
          }
          
          const attachments = orderProductAttachments[productIndex];
          const currentLang = getCurrentLangInstant();
          const attachmentText = currentLang === 'ar' ? 'مرفق' : 'attachment';
          const attachmentsText = currentLang === 'ar' ? 'مرفقات' : 'attachments';
          $attachmentStatus.text(attachments.length + ' ' + (attachments.length === 1 ? attachmentText : attachmentsText));
          
          $attachmentList.empty();
          attachments.forEach(function(file, fileIndex) {
            const fileSize = (file.size / 1024).toFixed(2) + ' KB';
            const removeText = currentLang === 'ar' ? 'حذف' : 'Remove';
            const attachmentItem = `
              <div class="attachment-item" style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: #f5f5f5; border-radius: 6px; border: 1px solid #e0e0e0;">
                <div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0;">
                  <i class="material-icons" style="font-size: 18px; color: #666;">attach_file</i>
                  <span style="font-size: 13px; color: #333; overflow: hidden; /* text-overflow: ellipsis; */ white-space: nowrap;" title="${file.name}">${file.name}</span>
                  <span style="font-size: 11px; color: #999;">(${fileSize})</span>
                </div>
                <button type="button" onclick="removeProductAttachment(${productIndex}, ${fileIndex})" style="background: #f44336; color: #fff; border: none; border-radius: 4px; padding: 4px 8px; cursor: pointer; font-size: 12px; margin-left: 8px;" title="${removeText}">
                  <i class="material-icons" style="font-size: 16px; vertical-align: middle;">delete</i>
                </button>
              </div>
            `;
            $attachmentList.append(attachmentItem);
          });
        }
        
        // Remove product attachment
        window.removeProductAttachment = function(productIndex, fileIndex) {
          if (orderProductAttachments[productIndex] && orderProductAttachments[productIndex][fileIndex]) {
            orderProductAttachments[productIndex].splice(fileIndex, 1);
            updateAttachmentList(productIndex);
          }
        };
        
        /** Maps known orders_insert_api.php English messages for display only (API body unchanged). */
        function translateOrdersInsertApiMessage(msg) {
          if (!msg || typeof msg !== 'string') return msg;
          var exact = 'Client, User, Phone, and Address are required.';
          if (msg.trim() === exact) {
            return getCurrentLangInstant() === 'ar'
              ? 'العميل، المستخدم، رقم الهاتف، والعنوان مطلوبة.'
              : exact;
          }
          return msg;
        }
        
        // Submit order
        function submitCreateOrder() {
          $('#createOrderError').hide();
          
          if (!currentConversationId || !currentClientId) {
            $('#createOrderError').text('Please select a conversation first').show();
            return;
          }
          
          const conv = conversations.find(c => c.conversation_id == currentConversationId);
          if (!conv) {
            $('#createOrderError').text('Conversation not found').show();
            return;
          }
          
          // Validate customer info
          const customerName = $('#orderCustomerName').val().trim();
          const phoneNumber = $('#orderPhoneNumber').val().trim();
          const title = $('#orderTitle').val().trim();
          const orderDate = $('#orderDate').val();
          
          if (!customerName || !phoneNumber) {
            $('#createOrderError').text('Customer name and phone number are required').show();
            return;
          }

          if (createOrderFarmMode) {
            const farmPd = $('#farmReservationDate').val();
            const farmPr = $('#farmPeriodSelect').val();
            const langFarm = getCurrentLangInstant();
            if (!farmPd || !farmPr) {
              $('#createOrderError').text(langFarm === 'ar'
                ? 'يرجى اختيار تاريخ الحجز والفترة'
                : 'Please select reservation date and period').show();
              return;
            }
            var yf = parseInt(farmPd.slice(0, 4), 10);
            var mf = parseInt(farmPd.slice(5, 7), 10);
            var ck = yf + '-' + String(mf).padStart(2, '0');
            if (!farmCalendarCache[ck]) {
              $('#createOrderError').text(langFarm === 'ar'
                ? 'جاري تحميل التوفر. يرجى المحاولة مرة أخرى.'
                : 'Availability loading. Please try again.').show();
              return;
            }
            var metaDay = (farmCalendarCache[ck] || {})[farmPd] || { periods: [], full: false };
            if (metaDay.full || !farmBookingAllowedLocal(metaDay.periods || [], parseInt(farmPr, 10))) {
              $('#createOrderError').text(langFarm === 'ar'
                ? 'الفترة المختارة غير متاحة لهذا التاريخ.'
                : 'Selected period is not available for this date.').show();
              return;
            }
          }
          
          // Validate products
          const validProducts = orderProducts.filter(p => p.product_id && p.price);
          if (validProducts.length === 0) {
            $('#createOrderError').text('Please add at least one product with product and price').show();
            return;
          }
          
          // Calculate total
          let total = 0;
          validProducts.forEach(p => {
            total += parseFloat(p.price) || 0;
          });
          
          // Get user_id (who is creating the order)
          const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
          const userId = userData.id || currentClientId;
          
          // Prepare order details and map attachments to correct indices
          const orderDetails = [];
          const attachmentMap = {};
          
          validProducts.forEach(function(p, validIndex) {
            // Find original index in orderProducts
            const originalIndex = orderProducts.findIndex(op => 
              op.product_id === p.product_id && op.price === p.price
            );
            
            orderDetails.push({
              product_id: parseInt(p.product_id),
              price: parseFloat(p.price),
              quantity: (p.quantity != null && p.quantity !== '') ? parseInt(p.quantity, 10) : 1,
              note: p.note || ''
            });
            
            // Map attachments from original index to valid index (support multiple attachments)
            if (originalIndex >= 0 && orderProductAttachments[originalIndex]) {
              // Check if it's an array (multiple attachments) or single file
              if (Array.isArray(orderProductAttachments[originalIndex])) {
                attachmentMap[validIndex] = orderProductAttachments[originalIndex];
              } else {
                // Single attachment (backward compatibility)
                attachmentMap[validIndex] = [orderProductAttachments[originalIndex]];
              }
            }
          });
          
          // Create FormData for order
          const formData = new FormData();
          formData.append('client_id', parseInt(conv.client_id));
          formData.append('client_name', customerName);
          formData.append('user_id', parseInt(userId));
          formData.append('category_id', parseInt(conv.job_id));
          formData.append('phone', phoneNumber);
          formData.append('address', title || '');
          formData.append('note', '');
          formData.append('order_date', orderDate);
          formData.append('total', total.toFixed(2));
          formData.append('order_details', JSON.stringify(orderDetails));
          const orderLat = $('#orderLatitude').val();
          const orderLng = $('#orderLongitude').val();
          if (orderLat && orderLng) {
            formData.append('latitude', orderLat);
            formData.append('longitude', orderLng);
          }
          if (createOrderFarmMode) {
            formData.append('period', $('#farmPeriodSelect').val());
            formData.append('period_date', $('#farmReservationDate').val());
            formData.append('status_id', '8'); // تم الحجز (Booked)
          }
          
          // Add attachments - API expects attachment[name][index] format
          // The index should match the order_details array index
          // Support multiple attachments per product: attachment[productIndex][fileIndex]
          Object.keys(attachmentMap).forEach(function(productIndex) {
            const files = attachmentMap[productIndex];
            if (files && Array.isArray(files)) {
              // Multiple attachments for this product
              files.forEach(function(file, fileIndex) {
                if (file) {
                  formData.append(`attachment[${productIndex}][${fileIndex}]`, file);
                }
              });
            } else if (files) {
              // Single attachment (backward compatibility)
              formData.append(`attachment[${productIndex}]`, files);
            }
          });
          
          // Disable submit button
          $('#submitCreateOrderBtn').prop('disabled', true).text(getTranslatedText('creating', 'Creating...'));
          
          // Create order
          $.ajax({
            url: API_BASE + 'orders_insert_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
              if (response.status === 'success') {
                // Create order message in conversation
                const orderMessage = {
                  order_id: response.order_id,
                  total: total.toFixed(2),
                  order_date: orderDate,
                  status_id: createOrderFarmMode ? 8 : null,
                  period: createOrderFarmMode ? (() => {
                    const v = $('#farmPeriodSelect').val();
                    return v ? parseInt(v, 10) : null;
                  })() : null,
                  period_date: createOrderFarmMode ? ($('#farmReservationDate').val() || null) : null,
                  qr_image: response.order_details && response.order_details[0] ? (response.order_details[0].qr_image || '') : '',
                  qr_token: response.order_details && response.order_details[0] ? (response.order_details[0].qr_token || '') : '',
                  products: response.order_details && response.order_details[0] && response.order_details[0].details ? 
                    response.order_details[0].details.map(function(d, idx) {
                      var line = validProducts[idx];
                      var qty = line && line.quantity != null && line.quantity !== '' ? line.quantity : null;
                      var pm = null;
                      if (typeof allProductsList !== 'undefined' && allProductsList && allProductsList.length) {
                        pm = allProductsList.find(function(p) { return String(p.id) === String(d.product_id); });
                      }
                      return {
                        product_id: d.product_id,
                        product_name: d.product_name,
                        price: d.price,
                        note: d.note,
                        attachment: d.attachment,
                        latitude: d.product_latitude != null && d.product_latitude !== '' ? d.product_latitude : null,
                        longitude: d.product_longitude != null && d.product_longitude !== '' ? d.product_longitude : null,
                        quantity: qty,
                        main_category_id: pm && pm.main_category_id != null ? pm.main_category_id : null
                      };
                    }) : []
                };
                
                // Send order as message
                const userTypeId = parseInt(getUserTypeId()) || 0;
                let clientIdForMessage = currentClientId;
                let userIdForMessage = null;

                if (userTypeId === 1 || userTypeId === 2) {
                  clientIdForMessage = conv.client_id; // The actual client of the conversation
                  userIdForMessage = currentClientId; // The logged-in admin/employee
                }

                const messageFormData = new FormData();
                messageFormData.append('client_id', parseInt(clientIdForMessage));
                messageFormData.append('category_id', parseInt(conv.job_id));
                messageFormData.append('message', JSON.stringify(orderMessage));
                messageFormData.append('message_type', 'order');
                messageFormData.append('sender_id', parseInt(currentClientId));
                messageFormData.append('created_by', parseInt(currentClientId));
                if (createOrderFarmMode) {
                  messageFormData.append('order_status', '8');
                }
                if (userIdForMessage) {
                  messageFormData.append('user_id', parseInt(userIdForMessage));
                }
                
                $.ajax({
                  url: API_BASE + 'conversation_reply_mobile_api.php',
                  type: 'POST',
                  data: messageFormData,
                  processData: false,
                  contentType: false,
                  dataType: 'json',
                  success: function(msgResponse) {
                    if (msgResponse.status === 'success') {
                      $('#submitCreateOrderBtn').prop('disabled', false);
                      if (typeof updateOrderModalTranslations === 'function') {
                        updateOrderModalTranslations();
                      }
                      $('#createOrderModal').hide();
                      loadConversations().then(function() {
                        if (currentConversationId) {
                          selectConversation(currentConversationId);
                        }
                      });
                    } else {
                      $('#submitCreateOrderBtn').prop('disabled', false);
                      if (typeof updateOrderModalTranslations === 'function') {
                        updateOrderModalTranslations();
                      }
                      alert('Order created but failed to send message: ' + (msgResponse.message || 'Unknown error'));
                    }
                  },
                  error: function(xhr, status, error) {
                    console.error('Error sending order message:', error);
                    $('#submitCreateOrderBtn').prop('disabled', false);
                    if (typeof updateOrderModalTranslations === 'function') {
                      updateOrderModalTranslations();
                    }
                    alert('Order created but failed to send message. Please refresh the conversation.');
                  }
                });
              } else {
                var failMsg = response.message || 'Failed to create order';
                $('#createOrderError').text(translateOrdersInsertApiMessage(failMsg) || failMsg).show();
                $('#submitCreateOrderBtn').prop('disabled', false);
                if (typeof updateOrderModalTranslations === 'function') {
                  updateOrderModalTranslations();
                }
              }
            },
            error: function(xhr, status, error) {
              let errorMsg = 'Failed to create order. Please try again.';
              try {
                const response = JSON.parse(xhr.responseText);
                if (response.message) {
                  errorMsg = translateOrdersInsertApiMessage(response.message) || response.message;
                }
              } catch (e) {
                // Use default error message
              }
              $('#createOrderError').text(errorMsg).show();
              $('#submitCreateOrderBtn').prop('disabled', false);
              if (typeof updateOrderModalTranslations === 'function') {
                updateOrderModalTranslations();
              }
            }
          });
        }
        
        // Event handlers for order creation
        $('#createOrderBtn').on('click', function() {
          initOrderCreationModal();
        });
        
        $('#closeCreateOrderModal, #cancelCreateOrderBtn').on('click', function() {
          $('#createOrderModal').hide();
        });
        
        $('#addProductBtn').on('click', function() {
          addProductToOrder();
        });
        
        // Manual Order Variables
        let manualOrderProducts = [];
        let manualOrderProductAttachments = {};
        let manualOrderFarmMode = false;
        
        // Initialize manual order creation modal
        function initManualOrderModal() {
          // Reset form
          manualOrderProducts = [];
          manualOrderProductAttachments = {};
          manualOrderFarmMode = false;
          $('#manualOrderProductsContainer').empty();
          $('#createManualOrderError').hide();
          $('#manualOrderAddress').val('');
          $('#manualFarmReservationDate').val('');
          $('#manualFarmPeriodSelect').val('');
          
          if (!currentConversationId) {
            showSelectConversationWarning();
            return;
          }
          
          const conv = conversations.find(c => c.conversation_id == currentConversationId);
          if (!conv) {
            const currentLang = getCurrentLangInstant();
            const alertMsg = currentLang === 'ar' ? 'المحادثة غير موجودة' : 'Conversation not found';
            alert(alertMsg);
            return;
          }
          
          manualOrderFarmMode = parseInt(String(conv.job_id || 0), 10) === FARM_CATEGORY_ID;
          $('#manualOrderAddressSection').toggle(!manualOrderFarmMode);
          $('#manualOrderFarmSection').css('display', manualOrderFarmMode ? 'flex' : 'none');
          if (manualOrderFarmMode) {
            var ndm = new Date();
            loadFarmCalendarMonth(ndm.getFullYear(), ndm.getMonth(), function() {});
            loadFarmPeriodsForDropdown(function() {
              var langM = getCurrentLangInstant() === 'ar';
              var $sel = $('#manualFarmPeriodSelect');
              $sel.empty().append('<option value="">' + (langM ? 'اختر الفترة' : 'Select period') + '</option>');
              farmPeriodsList.forEach(function(p) {
                $sel.append($('<option></option>').attr('value', p.id).text(p.name_ar || p.name || ('#' + p.id)));
              });
            });
            $('#manualFarmReservationDate').off('click.farmmanual').on('click.farmmanual', function(e) {
              e.preventDefault();
              openDatePicker('#manualFarmReservationDate');
            });
          }
          
          // Get client info from conversation
          $('#manualOrderCustomerName').val(conv.client_name || '');
          // Set date in YYYY-MM-DD format
          const today = new Date();
          const year = today.getFullYear();
          const month = String(today.getMonth() + 1).padStart(2, '0');
          const day = String(today.getDate()).padStart(2, '0');
          $('#manualOrderDate').val(`${year}-${month}-${day}`);
          
          // Fetch client phone from API
          const userTypeId = parseInt(getUserTypeId()) || 0;
          let phoneApiUrl;
          let phoneApiData = { conversation_id: currentConversationId };
          
          if (userTypeId === 3) {
            phoneApiUrl = API_BASE + 'conversation_fetch_list_api_v3.php';
            phoneApiData.client_id = currentClientId;
          } else {
            phoneApiUrl = API_BASE + 'conversation_fetch_list_api_v3.php';
            phoneApiData.user_id = currentClientId;
            phoneApiData.user_type_id = userTypeId;
          }
          
          $.ajax({
            url: phoneApiUrl,
            type: 'POST',
            data: phoneApiData,
            dataType: 'json',
            success: function(response) {
              let phone = '';
              if (Array.isArray(response) && response.length > 0) {
                phone = response[0].client_phone || '';
              } else if (response && response.conversations && Array.isArray(response.conversations) && response.conversations.length > 0) {
                phone = response.conversations[0].client_phone || '';
              } else if (response && response.data && Array.isArray(response.data) && response.data.length > 0) {
                phone = response.data[0].client_phone || '';
              } else if (response && response.client_phone) {
                phone = response.client_phone || '';
              }
              $('#manualOrderPhoneNumber').val(phone);
              // Add first product and show modal
              addManualProductToOrder();
              setTimeout(function() {
                updateManualOrderModalTranslations();
                $('#createManualOrderModal').show();
                if (!manualOrderFarmMode) {
                  setTimeout(function() { initChatOrderMap('manualOrderLocationMap', 'manualOrderLatitude', 'manualOrderLongitude'); }, 300);
                }
              }, 100);
            },
            error: function(xhr, status, error) {
              console.error('Error fetching client phone:', error);
              const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
              const phone = userData.phone || '';
              $('#manualOrderPhoneNumber').val(phone);
              // Add first product and show modal
              addManualProductToOrder();
              setTimeout(function() {
                updateManualOrderModalTranslations();
                $('#createManualOrderModal').show();
                if (!manualOrderFarmMode) {
                  setTimeout(function() { initChatOrderMap('manualOrderLocationMap', 'manualOrderLatitude', 'manualOrderLongitude'); }, 300);
                }
              }, 100);
            }
          });
        }
        
        // Update manual order modal translations (use dir attribute so Arabic is correct after language switch)
        function updateManualOrderModalTranslations() {
          const dir = document.documentElement.getAttribute('dir');
          const currentLang = (dir === 'rtl') ? 'ar' : 'en';
          const translations = {
            'en': {
              'manual_order': 'Manual Order',
              'customer_information': 'Customer Information',
              'customer': 'Customer',
              'phone_number': 'Phone Number',
              'address': 'Address',
              'order_date': 'Order receipt date',
              'requested_products': 'Requested Products',
              'product': 'Product',
              'product_name': 'Product Name',
              'price_jod': 'Price (JOD)',
              'price_jod_placeholder': 'Price (JOD)',
              'notes_optional': 'Notes (optional)',
              'notes_optional_placeholder': 'Notes (optional)',
              'choose_attachment': 'Choose Attachment',
              'no_attachment': 'No Attachment',
              'allowed_attachments_images_pdf_excel_word': 'Allowed: images, PDF, Excel, Word only.',
              'add_product': 'Add Product',
              'cancel': 'Cancel',
              'create_order': 'Create Order',
              'use_my_location': 'Use my location',
              'or_pick_on_map': 'or pick on map (optional)',
              'set_location_on_map': 'Set location on map (optional)',
              'reservation_date': 'Reservation date',
              'period': 'Period',
              'select_period': 'Select period'
            },
            'ar': {
              'manual_order': 'طلب يدوي',
              'customer_information': 'معلومات العميل',
              'customer': 'العميل',
              'phone_number': 'رقم الهاتف',
              'address': 'العنوان',
              'order_date': 'تاريخ استلام الطلب',
              'requested_products': 'المنتجات المطلوبة',
              'product': 'المنتج',
              'product_name': 'اسم المنتج',
              'price_jod': 'السعر (دينار)',
              'price_jod_placeholder': 'السعر (دينار)',
              'notes_optional': 'ملاحظات (اختياري)',
              'notes_optional_placeholder': 'ملاحظات (اختياري)',
              'choose_attachment': 'اختر المرفق',
              'no_attachment': 'لا يوجد مرفق',
              'allowed_attachments_images_pdf_excel_word': 'المسموح: صور، PDF، Excel، Word فقط.',
              'add_product': 'إضافة منتج',
              'cancel': 'إلغاء',
              'create_order': 'إنشاء الطلب',
              'use_my_location': 'استخدم موقعي',
              'or_pick_on_map': 'أو اختر على الخريطة (اختياري)',
              'set_location_on_map': 'تحديد الموقع على الخريطة (اختياري)',
              'reservation_date': 'تاريخ الحجز',
              'period': 'الفترة',
              'select_period': 'اختر الفترة'
            }
          };
          const t = translations[currentLang] || translations['en'];
          
          $('#createManualOrderModal .co-modal-title[data-translate="manual_order"]').text(t.manual_order);
          
          $('#createManualOrderModal .co-section-title[data-translate="customer_information"]').text(t.customer_information);
          $('#createManualOrderModal .co-section-title[data-translate="requested_products"]').text(t.requested_products);
          
          // Update labels
          $('#createManualOrderModal label[data-translate="customer"]').text(t.customer);
          $('#createManualOrderModal label[data-translate="phone_number"]').text(t.phone_number);
          $('#createManualOrderModal label[data-translate="address"]').text(t.address);
          $('#createManualOrderModal label[data-translate="order_date"]').text((t.order_date && t.order_date !== 'order_date') ? t.order_date : (getCurrentLangInstant() === 'ar' ? 'تاريخ استلام الطلب' : 'Order receipt date'));
          $('#createManualOrderModal span[data-translate="use_my_location"]').text(t.use_my_location);
          $('#createManualOrderModal [data-translate="or_pick_on_map"]').text(t.or_pick_on_map);
          $('#createManualOrderModal label[data-translate="set_location_on_map"]').text(t.set_location_on_map);
          $('#createManualOrderModal label[data-translate="reservation_date"]').text(t.reservation_date);
          $('#createManualOrderModal label[data-translate="period"]').text(t.period);
          $('#manualFarmPeriodSelect option[value=""]').text(t.select_period);
          
          // Update placeholders
          $('#manualOrderAddress').attr('placeholder', t.address);
          
          // Update buttons
          $('#addManualProductBtn span[data-translate="add_product"]').text(t.add_product);
          $('#cancelManualOrderBtn').text(t.cancel);
          $('#submitManualOrderBtn').text(t.create_order);
        }
        
        // Add manual product to order
        function addManualProductToOrder() {
          const productIndex = manualOrderProducts.length;
          manualOrderProducts.push({
            product_name_custom: '',
            price: '',
            note: ''
          });
          
          const currentLang = getCurrentLangInstant();
          const translations = {
            'en': {
              'product': 'Product',
              'product_name': 'Product Name',
              'price_jod': 'Price (JOD)',
              'price_jod_placeholder': 'Price (JOD)',
              'notes_optional': 'Notes (optional)',
              'notes_optional_placeholder': 'Notes (optional)',
              'choose_attachment': 'Choose Attachment',
              'no_attachment': 'No Attachment',
              'allowed_attachments_images_pdf_excel_word': 'Allowed: images, PDF, Excel, Word only.'
            },
            'ar': {
              'product': 'المنتج',
              'product_name': 'اسم المنتج',
              'price_jod': 'السعر (دينار)',
              'price_jod_placeholder': 'السعر (دينار)',
              'notes_optional': 'ملاحظات (اختياري)',
              'notes_optional_placeholder': 'ملاحظات (اختياري)',
              'choose_attachment': 'اختر المرفق',
              'no_attachment': 'لا يوجد مرفق'
            }
          };
          const t = translations[currentLang] || translations['en'];
          
          const productHtml = `
            <div class="product-item" data-index="${productIndex}">
              <div class="product-item-header">
                <span class="product-item-title">${t.product} #${productIndex + 1}</span>
                <i class="material-icons product-item-delete" onclick="removeManualProductFromOrder(${productIndex})">delete</i>
              </div>
              <div class="product-field">
                <label>${t.product_name}</label>
                <input type="text" class="manual-product-name-custom" data-index="${productIndex}" placeholder="${t.product_name}" maxlength="21" autocomplete="off" autocorrect="off">
              </div>
              <div class="product-field">
                <label>${t.price_jod}</label>
                <input type="number" class="manual-product-price" data-index="${productIndex}" placeholder="${t.price_jod_placeholder}" step="0.01" min="0" autocomplete="off" autocorrect="off">
              </div>
              <div class="product-field">
                <label>${t.notes_optional}</label>
                <textarea class="manual-product-note" data-index="${productIndex}" placeholder="${t.notes_optional_placeholder}" rows="3" autocomplete="off" autocorrect="off"></textarea>
              </div>
              <div class="attachment-section" id="manualAttachmentSection_${productIndex}">
                <div style="display: flex; flex-direction: column; gap: 8px; width: 100%;">
                  <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <button type="button" class="attachment-btn" onclick="chooseManualProductAttachment(${productIndex})">
                      <i class="material-icons" style="font-size: 18px;">attach_file</i>
                      <span>${t.choose_attachment}</span>
                    </button>
                    <span class="attachment-status" id="manualAttachmentStatus_${productIndex}">${t.no_attachment}</span>
                  </div>
                  <div id="manualAttachmentList_${productIndex}" style="display: flex; flex-direction: column; gap: 6px;">
                    <!-- Attachment items will be added here -->
                  </div>
                </div>
                <input type="file" id="manualProductAttachment_${productIndex}" style="display: none;" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv" onchange="handleManualProductAttachment(${productIndex}, this)">
              </div>
            </div>
          `;
          
          $('#manualOrderProductsContainer').append(productHtml);
          
          // Add event listeners
          $(`.manual-product-name-custom[data-index="${productIndex}"]`).on('input', function() {
            const idx = parseInt($(this).data('index'));
            let productName = $(this).val() || '';
            if (productName.length > 21) {
              productName = productName.substring(0, 21);
              $(this).val(productName);
            }
            productName = productName.trim();
            if (manualOrderProducts[idx]) {
              manualOrderProducts[idx].product_name_custom = productName;
            }
          });
          
          $(`.manual-product-price[data-index="${productIndex}"]`).on('input', function() {
            const idx = parseInt($(this).data('index'));
            if (manualOrderProducts[idx]) {
              manualOrderProducts[idx].price = $(this).val();
            }
          });
          
          $(`.manual-product-note[data-index="${productIndex}"]`).on('input', function() {
            const idx = parseInt($(this).data('index'));
            if (manualOrderProducts[idx]) {
              manualOrderProducts[idx].note = $(this).val();
            }
          });
        }
        
        // Remove manual product from order
        window.removeManualProductFromOrder = function(index) {
          $('#createManualOrderModal .product-item[data-index="' + index + '"]').remove();
          manualOrderProducts.splice(index, 1);
          delete manualOrderProductAttachments[index];
          
          $('#createManualOrderModal .product-item').each(function(i) {
            $(this).attr('data-index', i);
            $(this).find('[data-index]').attr('data-index', i);
            const currentLang = getCurrentLangInstant();
            const productLabel = currentLang === 'ar' ? 'المنتج' : 'Product';
            $(this).find('.product-item-title').text(productLabel + ' #' + (i + 1));
          });
        };
        
        // Choose manual product attachment
        window.chooseManualProductAttachment = function(index) {
          $('#manualProductAttachment_' + index).click();
        };
        
        // Handle manual product attachment (multiple files) - images + PDF/Excel/Word only
        window.handleManualProductAttachment = function(index, input) {
          if (!input.files || input.files.length === 0) return;
          
          const files = Array.from(input.files);
          const valid = files.filter(function(f) { return (f.type && f.type.startsWith('image/')) || ['pdf','doc','docx','xls','xlsx','csv'].indexOf((f.name || '').split('.').pop().toLowerCase()) !== -1; });
          const rejected = files.length - valid.length;
          if (rejected > 0) {
            const msg = (typeof getTranslatedText === 'function' ? getTranslatedText('allowed_attachments_images_pdf_excel_word', 'Allowed: images, PDF, Excel, Word only.') : 'Allowed: images, PDF, Excel, Word only.');
            if (typeof showToast === 'function') showToast(msg, 'warning'); else alert(msg);
          }
          if (valid.length === 0) { input.value = ''; return; }
          
          if (!manualOrderProductAttachments[index]) {
            manualOrderProductAttachments[index] = [];
          }
          valid.forEach(function(file) { manualOrderProductAttachments[index].push(file); });
          updateManualAttachmentList(index);
          input.value = '';
        };
        
        // Update manual attachment list UI
        function updateManualAttachmentList(productIndex) {
          const $attachmentList = $(`#manualAttachmentList_${productIndex}`);
          const $attachmentStatus = $(`#manualAttachmentStatus_${productIndex}`);
          
          if (!manualOrderProductAttachments[productIndex] || manualOrderProductAttachments[productIndex].length === 0) {
            $attachmentList.empty();
            const currentLang = getCurrentLangInstant();
            const noAttachmentText = currentLang === 'ar' ? 'لا يوجد مرفق' : 'No Attachment';
            $attachmentStatus.text(noAttachmentText);
            return;
          }
          
          const attachments = manualOrderProductAttachments[productIndex];
          const currentLang = getCurrentLangInstant();
          const attachmentText = currentLang === 'ar' ? 'مرفق' : 'attachment';
          const attachmentsText = currentLang === 'ar' ? 'مرفقات' : 'attachments';
          $attachmentStatus.text(attachments.length + ' ' + (attachments.length === 1 ? attachmentText : attachmentsText));
          
          $attachmentList.empty();
          attachments.forEach(function(file, fileIndex) {
            const fileSize = (file.size / 1024).toFixed(2) + ' KB';
            const removeText = currentLang === 'ar' ? 'حذف' : 'Remove';
            const attachmentItem = `
              <div class="attachment-item" style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: #f5f5f5; border-radius: 6px; border: 1px solid #e0e0e0;">
                <div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0;">
                  <i class="material-icons" style="font-size: 18px; color: #666;">attach_file</i>
                  <span style="font-size: 13px; color: #333; overflow: hidden; /* text-overflow: ellipsis; */ white-space: nowrap;" title="${file.name}">${file.name}</span>
                  <span style="font-size: 11px; color: #999;">(${fileSize})</span>
                </div>
                <button type="button" onclick="removeManualProductAttachment(${productIndex}, ${fileIndex})" style="background: #f44336; color: #fff; border: none; border-radius: 4px; padding: 4px 8px; cursor: pointer; font-size: 12px; margin-left: 8px;" title="${removeText}">
                  <i class="material-icons" style="font-size: 16px; vertical-align: middle;">delete</i>
                </button>
              </div>
            `;
            $attachmentList.append(attachmentItem);
          });
        }
        
        // Remove manual product attachment
        window.removeManualProductAttachment = function(productIndex, fileIndex) {
          if (manualOrderProductAttachments[productIndex] && manualOrderProductAttachments[productIndex][fileIndex]) {
            manualOrderProductAttachments[productIndex].splice(fileIndex, 1);
            updateManualAttachmentList(productIndex);
          }
        };
        
        // Submit manual order
        function submitManualOrder() {
          const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
          if (!userData || !userData.id) {
            $('#createManualOrderError').text('User not logged in').show();
            return;
          }
          
          // Validate form
          const clientName = $('#manualOrderCustomerName').val().trim();
          const phone = $('#manualOrderPhoneNumber').val().trim();
          const address = $('#manualOrderAddress').val().trim();
          const orderDate = $('#manualOrderDate').val();
          const currentLang = getCurrentLangInstant();
          
          if (!clientName || !phone || !orderDate) {
            const errorMsg = currentLang === 'ar' 
              ? 'يرجى ملء جميع الحقول المطلوبة'
              : 'Please fill all required fields';
            $('#createManualOrderError').text(errorMsg).show();
            return;
          }
          if (!manualOrderFarmMode && !address) {
            const errorMsg = currentLang === 'ar' 
              ? 'يرجى ملء جميع الحقول المطلوبة'
              : 'Please fill all required fields';
            $('#createManualOrderError').text(errorMsg).show();
            return;
          }
          if (manualOrderFarmMode) {
            const farmPd = $('#manualFarmReservationDate').val();
            const farmPr = $('#manualFarmPeriodSelect').val();
            if (!farmPd || !farmPr) {
              $('#createManualOrderError').text(currentLang === 'ar'
                ? 'يرجى اختيار تاريخ الحجز والفترة'
                : 'Please select reservation date and period').show();
              return;
            }
            var yfm = parseInt(farmPd.slice(0, 4), 10);
            var mfm = parseInt(farmPd.slice(5, 7), 10);
            var ckm = yfm + '-' + String(mfm).padStart(2, '0');
            if (!farmCalendarCache[ckm]) {
              $('#createManualOrderError').text(currentLang === 'ar'
                ? 'جاري تحميل التوفر. يرجى المحاولة مرة أخرى.'
                : 'Availability loading. Please try again.').show();
              return;
            }
            var metaDayM = (farmCalendarCache[ckm] || {})[farmPd] || { periods: [], full: false };
            if (metaDayM.full || !farmBookingAllowedLocal(metaDayM.periods || [], parseInt(farmPr, 10))) {
              $('#createManualOrderError').text(currentLang === 'ar'
                ? 'الفترة المختارة غير متاحة لهذا التاريخ.'
                : 'Selected period is not available for this date.').show();
              return;
            }
          }
          
          // Validate products
          const validProducts = manualOrderProducts.filter(p => p.product_name_custom && p.product_name_custom.trim() && p.price);
          if (validProducts.length === 0) {
            const errorMsg = currentLang === 'ar' 
              ? 'يرجى إضافة منتج واحد على الأقل مع الاسم والسعر'
              : 'Please add at least one product with name and price';
            $('#createManualOrderError').text(errorMsg).show();
            return;
          }
          
          // Calculate total
          let total = 0;
          validProducts.forEach(p => {
            total += parseFloat(p.price) || 0;
          });
          
          const conv = conversations.find(c => c.conversation_id == currentConversationId);
          if (!conv) {
            $('#createManualOrderError').text('Conversation not found').show();
            return;
          }
          
          // Prepare form data
          const formData = new FormData();
          formData.append('client_id', parseInt(conv.client_id));
          formData.append('client_name', clientName);
          formData.append('user_id', parseInt(userData.id));
          formData.append('category_id', parseInt(conv.job_id));
          formData.append('phone', phone);
          formData.append('address', address || '');
          formData.append('note', '');
          formData.append('order_date', orderDate);
          formData.append('total', total);
          
          // Prepare order details with product_name_custom
          const orderDetails = validProducts.map(p => ({
            product_id: null,
            product_name_custom: p.product_name_custom.trim(),
            price: parseFloat(p.price),
            note: p.note || ''
          }));
          formData.append('order_details', JSON.stringify(orderDetails));
          const manualLat = $('#manualOrderLatitude').val();
          const manualLng = $('#manualOrderLongitude').val();
          if (manualLat && manualLng) {
            formData.append('latitude', manualLat);
            formData.append('longitude', manualLng);
          }
          if (manualOrderFarmMode) {
            formData.append('period', $('#manualFarmPeriodSelect').val());
            formData.append('period_date', $('#manualFarmReservationDate').val());
            formData.append('status_id', '8'); // تم الحجز (Booked)
          }
          
          // Add attachments
          const attachmentMap = {};
          validProducts.forEach(function(p, validIndex) {
            const originalIndex = manualOrderProducts.findIndex(op => 
              op.product_name_custom === p.product_name_custom && op.price === p.price
            );
            if (manualOrderProductAttachments[originalIndex]) {
              // Check if it's an array (multiple attachments) or single file
              if (Array.isArray(manualOrderProductAttachments[originalIndex])) {
                attachmentMap[validIndex] = manualOrderProductAttachments[originalIndex];
              } else {
                // Single attachment (backward compatibility)
                attachmentMap[validIndex] = [manualOrderProductAttachments[originalIndex]];
              }
            }
          });
          
          // Support multiple attachments per product: attachment[productIndex][fileIndex]
          Object.keys(attachmentMap).forEach(function(productIndex) {
            const files = attachmentMap[productIndex];
            if (files && Array.isArray(files)) {
              // Multiple attachments for this product
              files.forEach(function(file, fileIndex) {
                if (file) {
                  formData.append(`attachment[${productIndex}][${fileIndex}]`, file);
                }
              });
            } else if (files) {
              // Single attachment (backward compatibility)
              formData.append(`attachment[${productIndex}]`, files);
            }
          });
          
          // Disable submit button
          $('#submitManualOrderBtn').prop('disabled', true).text(getTranslatedText('creating', 'Creating...'));
          
          // Create order
          $.ajax({
            url: API_BASE + 'orders_insert_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
              if (response.status === 'success') {
                // Create order message in conversation
                const orderMessage = {
                  order_id: response.order_id,
                  total: total.toFixed(2),
                  order_date: orderDate,
                  status_id: manualOrderFarmMode ? 8 : null,
                  qr_image: response.order_details && response.order_details[0] ? (response.order_details[0].qr_image || '') : '',
                  qr_token: response.order_details && response.order_details[0] ? (response.order_details[0].qr_token || '') : '',
                  products: response.order_details && response.order_details[0] && response.order_details[0].details ? 
                    response.order_details[0].details.map(d => ({
                      product_id: d.product_id,
                      product_name: d.product_name || d.product_name_custom,
                      price: d.price,
                      note: d.note,
                      attachment: d.attachment,
                      // Same shape as client order: attachments array so order card shows PDF/photo thumbnails
                      attachments: Array.isArray(d.attachments) && d.attachments.length ? d.attachments : (d.attachment ? [d.attachment] : []),
                      latitude: d.product_latitude != null && d.product_latitude !== '' ? d.product_latitude : null,
                      longitude: d.product_longitude != null && d.product_longitude !== '' ? d.product_longitude : null
                    })) : []
                };
                
                // Send order as message
                const userTypeId = parseInt(getUserTypeId()) || 0;
                let clientIdForMessage = currentClientId;
                let userIdForMessage = null;

                if (userTypeId === 1 || userTypeId === 2) {
                  clientIdForMessage = conv.client_id;
                  userIdForMessage = currentClientId;
                }

                const messageFormData = new FormData();
                messageFormData.append('client_id', parseInt(clientIdForMessage));
                messageFormData.append('category_id', parseInt(conv.job_id));
                messageFormData.append('message', JSON.stringify(orderMessage));
                messageFormData.append('message_type', 'order');
                messageFormData.append('sender_id', parseInt(currentClientId));
                messageFormData.append('created_by', parseInt(currentClientId));
                messageFormData.append('order_status', manualOrderFarmMode ? '8' : '0');
                if (userIdForMessage) {
                  messageFormData.append('user_id', parseInt(userIdForMessage));
                }
                
                $.ajax({
                  url: API_BASE + 'conversation_reply_mobile_api.php',
                  type: 'POST',
                  data: messageFormData,
                  processData: false,
                  contentType: false,
                  dataType: 'json',
                  success: function(msgResponse) {
                    if (msgResponse.status === 'success') {
                      // Close modal
                      $('#createManualOrderModal').hide();
                      
                      // Create order message object directly from the data we have
                      const newOrderReply = {
                        id: msgResponse.reply_id || Date.now(), // Use reply_id from API or timestamp as fallback
                        message_type: 'order',
                        message: JSON.stringify(orderMessage),
                        sender_id: parseInt(currentClientId),
                        sender_user_type_id: userTypeId === 1 || userTypeId === 2 ? userTypeId : null,
                        order_status: manualOrderFarmMode ? 8 : 0,
                        created_at: new Date().toISOString().replace('T', ' ').substring(0, 19),
                        is_read: 0
                      };
                      
                      // Add the new message to current conversation
                      const currentConv = conversations.find(c => c.conversation_id == currentConversationId);
                      if (currentConv) {
                        if (!currentConv.replies) {
                          currentConv.replies = [];
                        }
                        currentConv.replies.push(newOrderReply);
                        
                        // Re-render messages to show the new order with buttons
                        renderMessages(currentConv.replies, currentConv);
                        
                        // Scroll to bottom to show new message
                        setTimeout(function() {
                          const messagesContainer = document.getElementById('messagesContainer');
                          if (messagesContainer) {
                            messagesContainer.scrollTop = messagesContainer.scrollHeight;
                          }
                        }, 100);
                      } else {
                        // Fallback: reload conversations if current conversation not found
                        loadConversations().then(function() {
                          if (currentConversationId) {
                            selectConversation(currentConversationId);
                          }
                        });
                      }
                    } else {
                      alert('Order created but failed to send message: ' + (msgResponse.message || 'Unknown error'));
                    }
                  },
                  error: function(xhr, status, error) {
                    console.error('Error sending order message:', error);
                    alert('Order created but failed to send message');
                  }
                });
              } else {
                var manualFail = response.message || 'Error creating order';
                $('#createManualOrderError').text(translateOrdersInsertApiMessage(manualFail) || manualFail).show();
                $('#submitManualOrderBtn').prop('disabled', false).text(document.documentElement.getAttribute('dir') === 'rtl' ? 'إنشاء الطلب' : 'Create Order');
              }
            },
            error: function(xhr, status, error) {
              console.error('Error creating manual order:', error);
              console.error('Response:', xhr.responseText);
              const currentLang = getCurrentLangInstant();
              const errorMsg = currentLang === 'ar' 
                ? 'خطأ في إنشاء الطلب. يرجى المحاولة مرة أخرى.'
                : 'Error creating order. Please try again.';
              try {
                const response = JSON.parse(xhr.responseText);
                if (response.message) {
                  $('#createManualOrderError').text(translateOrdersInsertApiMessage(response.message) || response.message).show();
                } else {
                  $('#createManualOrderError').text(errorMsg).show();
                }
              } catch(e) {
                $('#createManualOrderError').text(errorMsg).show();
              }
              $('#submitManualOrderBtn').prop('disabled', false).text(document.documentElement.getAttribute('dir') === 'rtl' ? 'إنشاء الطلب' : 'Create Order');
            }
          });
        }
        
        // Event handlers for manual order
        $('#createManualOrderBtn').on('click', function() {
          initManualOrderModal();
        });
        
        $('#closeManualOrderModal, #cancelManualOrderBtn').on('click', function() {
          $('#createManualOrderModal').hide();
        });
        
        $('#addManualProductBtn').on('click', function() {
          addManualProductToOrder();
        });
        
        $('#submitManualOrderBtn').on('click', function() {
          submitManualOrder();
        });
        
        // Client Order Variables
        let clientOrderProducts = [];
        let clientOrderProductAttachments = {};
        
        // Initialize client order creation modal
        function initClientOrderModal() {
          // Reset form
          clientOrderProducts = [];
          clientOrderProductAttachments = {};
          clientOrderFarmMode = false;
          $('#clientOrderProductsContainer').empty();
          $('#createClientOrderError').hide();
          $('#clientOrderAddress').val('');
          $('#addClientProductBtn').show();
          
          if (!currentConversationId) {
            showSelectConversationWarning();
            return;
          }
          
          const conv = conversations.find(c => c.conversation_id == currentConversationId);
          if (!conv) {
            const currentLang = getCurrentLangInstant();
            const alertMsg = currentLang === 'ar' ? 'المحادثة غير موجودة' : 'Conversation not found';
            alert(alertMsg);
            return;
          }
          
          const convCategoryId = parseInt(String(conv.job_id || conv.category_id || 0), 10);
          clientOrderFarmMode = convCategoryId === FARM_CATEGORY_ID;
          clientOrderUseProductDropdown = CLIENT_ORDER_DROPDOWN_CATEGORY_IDS.indexOf(convCategoryId) !== -1;
          $('#clientOrderAddressSection').toggle(!clientOrderFarmMode);
          if (clientOrderFarmMode) {
            $('#clientOrderAddress').val('');
            $('#clientOrderLatitude').val('');
            $('#clientOrderLongitude').val('');
          }
          loadProductsForOrder(conv.job_id || conv.category_id);
          if (clientOrderFarmMode) {
            var ndFarm = new Date();
            loadFarmCalendarMonth(ndFarm.getFullYear(), ndFarm.getMonth(), function() {});
          }
          
          // Get client info from conversation
          $('#clientOrderCustomerName').val(conv.client_name || '');
          
          // Set date in YYYY-MM-DD format
          const today = new Date();
          const year = today.getFullYear();
          const month = String(today.getMonth() + 1).padStart(2, '0');
          const day = String(today.getDate()).padStart(2, '0');
          $('#clientOrderDate').val(`${year}-${month}-${day}`);
          
          // Fetch client phone from API
          const userTypeId = parseInt(getUserTypeId()) || 0;
          let phoneApiUrl;
          let phoneApiData = { conversation_id: currentConversationId };
          
          if (userTypeId === 3) {
            phoneApiUrl = API_BASE + 'conversation_fetch_list_api_v3.php';
            phoneApiData.client_id = currentClientId;
          } else {
            phoneApiUrl = API_BASE + 'conversation_fetch_list_api_v3.php';
            phoneApiData.user_id = currentClientId;
            phoneApiData.user_type_id = userTypeId;
          }
          
          $.ajax({
            url: phoneApiUrl,
            type: 'POST',
            data: phoneApiData,
            dataType: 'json',
            success: function(response) {
              let phone = '';
              // Handle different response formats
              if (Array.isArray(response) && response.length > 0) {
                phone = response[0].client_phone || '';
              } else if (response && response.conversations && Array.isArray(response.conversations) && response.conversations.length > 0) {
                phone = response.conversations[0].client_phone || '';
              } else if (response && response.data && Array.isArray(response.data) && response.data.length > 0) {
                phone = response.data[0].client_phone || '';
              } else if (response && response.client_phone) {
                phone = response.client_phone || '';
              }
              
              // If phone not found in API response, try to get from user_data
              if (!phone) {
                const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
                phone = userData.phone || '';
              }
              
              $('#clientOrderPhoneNumber').val(phone);
              
              // Add first product and show modal
              addClientProductToOrder();
              setTimeout(function() {
                updateClientOrderModalTranslations();
                $('#createClientOrderModal').show();
                if (!clientOrderFarmMode) {
                  setTimeout(function() { initChatOrderMap('clientOrderLocationMap', 'clientOrderLatitude', 'clientOrderLongitude'); }, 300);
                }
              }, 100);
            },
            error: function(xhr, status, error) {
              console.error('Error fetching client phone:', error);
              // If fetch fails, try to get from user_data or show empty
              const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
              const phone = userData.phone || '';
              $('#clientOrderPhoneNumber').val(phone);
              
              // Add first product and show modal
              addClientProductToOrder();
              setTimeout(function() {
                updateClientOrderModalTranslations();
                $('#createClientOrderModal').show();
                if (!clientOrderFarmMode) {
                  setTimeout(function() { initChatOrderMap('clientOrderLocationMap', 'clientOrderLatitude', 'clientOrderLongitude'); }, 300);
                }
              }, 100);
            }
          });
        }
        
        // Update client order modal translations
        function updateClientOrderModalTranslations() {
          const currentLang = getCurrentLangInstant();
          const translations = {
            'en': {
              'add_order': 'Add Order',
              'customer_information': 'Customer Information',
              'customer': 'Customer',
              'phone_number': 'Phone Number',
              'address': 'Address',
              'order_date': 'Order receipt date',
              'products': 'Products',
              'add_product': 'Add Product',
              'cancel': 'Cancel',
              'send': 'Send',
              'use_my_location': 'Use my location',
              'or_pick_on_map': 'or pick on map (optional)',
              'set_location_on_map': 'Set location on map (optional)'
            },
            'ar': {
              'add_order': 'إضافة طلب',
              'customer_information': 'معلومات العميل',
              'customer': 'العميل',
              'phone_number': 'رقم الهاتف',
              'address': 'العنوان',
              'order_date': 'تاريخ استلام الطلب',
              'products': 'المنتجات',
              'add_product': 'إضافة منتج',
              'cancel': 'إلغاء',
              'send': 'إرسال',
              'use_my_location': 'استخدم موقعي',
              'or_pick_on_map': 'أو اختر على الخريطة (اختياري)',
              'set_location_on_map': 'تحديد الموقع على الخريطة (اختياري)'
            }
          };
          const t = translations[currentLang] || translations['en'];
          
          $('#createClientOrderModal .co-modal-title[data-translate="add_order"]').text(t.add_order);
          
          $('#createClientOrderModal .co-section-title[data-translate="customer_information"]').text(t.customer_information);
          $('#createClientOrderModal .co-section-title[data-translate="products"]').text(t.products);
          
          // Update labels
          $('#createClientOrderModal label[data-translate="customer"]').text(t.customer);
          $('#createClientOrderModal label[data-translate="phone_number"]').text(t.phone_number);
          $('#createClientOrderModal label[data-translate="address"]').text(t.address);
          $('#createClientOrderModal label[data-translate="order_date"]').text((t.order_date && t.order_date !== 'order_date') ? t.order_date : (getCurrentLangInstant() === 'ar' ? 'تاريخ استلام الطلب' : 'Order receipt date'));
          $('#createClientOrderModal span[data-translate="use_my_location"]').text(t.use_my_location);
          $('#createClientOrderModal [data-translate="or_pick_on_map"]').text(t.or_pick_on_map);
          $('#createClientOrderModal label[data-translate="set_location_on_map"]').text(t.set_location_on_map);
          
          // Update placeholders
          $('#clientOrderAddress').attr('placeholder', t.address);
          
          // Update buttons
          $('#addClientProductBtn span[data-translate="add_product"]').text(t.add_product);
          $('#cancelClientOrderBtn').text(t.cancel);
          $('#submitClientOrderBtn').text(t.send);
        }
        
        // Add client product to order (optional initialState when re-rendering after remove)
        function addClientProductToOrder(initialState) {
          const productIndex = clientOrderProducts.length;
          const defaults = { product_id: '', product_name_custom: '', price: '', note: '', quantity: '', period: null, reservation_date: '' };
          clientOrderProducts.push(Object.assign({}, defaults, initialState || {}));
          
          const farmRow = clientOrderFarmMode && productIndex === 0;
          const useProductDropdown = clientOrderUseProductDropdown;
          const currentLang = getCurrentLangInstant();
          const translations = {
            'en': {
              'product': 'Product',
              'select_product': 'Select Product',
              'product_name': 'Product Name',
              'product_name_placeholder': 'Enter product name',
              'price_jod': 'Price (JOD)',
              'price_jod_placeholder': 'Price (JOD)',
              'notes_optional': 'Notes (optional)',
              'notes_optional_placeholder': 'Notes (optional)',
              'choose_attachment': 'Choose Attachment',
              'no_attachment': 'No Attachment',
              'allowed_attachments_images_pdf_excel_word': 'Allowed: images, PDF, Excel, Word only.',
              'remove': 'Remove',
              'reservation_date': 'Reservation date',
              'select_period': 'Select period',
              'period_label': 'Period'
            },
            'ar': {
              'product': 'المنتج',
              'select_product': 'اختر المنتج',
              'product_name': 'اسم المنتج',
              'product_name_placeholder': 'ادخل اسم المنتج',
              'price_jod': 'السعر (دينار)',
              'price_jod_placeholder': 'السعر (دينار)',
              'notes_optional': 'ملاحظات (اختياري)',
              'notes_optional_placeholder': 'ملاحظات (اختياري)',
              'choose_attachment': 'اختر المرفق',
              'no_attachment': 'لا يوجد مرفق',
              'allowed_attachments_images_pdf_excel_word': 'المسموح: صور، PDF، Excel، Word فقط.',
              'remove': 'إزالة',
              'reservation_date': 'تاريخ الحجز',
              'select_period': 'اختر الفترة',
              'period_label': 'الفترة'
            }
          };
          const t = translations[currentLang] || translations['en'];
          const showRemoveBtn = !clientOrderFarmMode;
          const farmFieldsHtml = farmRow ? `
              <div class="product-field client-farm-reservation-fields">
                <label>${t.reservation_date}</label>
                <input type="text" id="clientFarmReservationDate" readonly placeholder="${t.reservation_date}" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off">
              </div>
              <div class="product-field client-farm-reservation-fields">
                <label>${t.period_label}</label>
                <select id="clientFarmPeriodSelect" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;">
                  <option value="">${t.select_period}</option>
                </select>
              </div>` : '';
          
          const productHtml = `
            <div class="product-item" data-index="${productIndex}">
              <div class="product-item-header">
                <span class="product-item-title">${t.product} #${productIndex + 1}</span>
                ${showRemoveBtn ? `<i class="material-icons product-item-delete" role="button" tabindex="0" onclick="removeClientProductFromOrder(${productIndex})" title="${t.remove}">delete</i>` : ''}
              </div>
              <div class="product-field">
                <label>${useProductDropdown ? t.select_product : t.product_name}</label>
                ${useProductDropdown
                  ? `<select class="client-product-select" data-index="${productIndex}" style="width: 100%;"><option value="">${t.select_product}</option></select>`
                  : `<input type="text" class="client-product-name-input" data-index="${productIndex}" placeholder="${t.product_name_placeholder}" autocomplete="off" autocorrect="off">`
                }
              </div>
              <div class="product-field">
                <label>${t.price_jod}</label>
                <input type="number" class="client-product-price-input" data-index="${productIndex}" step="0.01" min="0" placeholder="${t.price_jod_placeholder}" autocomplete="off" autocorrect="off">
              </div>
              <div class="client-product-qty-field-wrap" data-index="${productIndex}" style="display:none;"></div>
              ${farmFieldsHtml}
              <div class="product-field">
                <label>${t.notes_optional}</label>
                <textarea class="client-product-note-input" data-index="${productIndex}" placeholder="${t.notes_optional_placeholder}" rows="2" autocomplete="off" autocorrect="off"></textarea>
              </div>
              <div class="product-field">
                <label>${t.choose_attachment}</label>
                <input type="file" class="client-product-attachment-input" data-index="${productIndex}" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv" multiple>
                <div class="client-attachment-preview" data-index="${productIndex}" style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px;"></div>
              </div>
            </div>
          `;
          
          $('#clientOrderProductsContainer').append(productHtml);
          
          if (clientOrderFarmMode) {
            $('#addClientProductBtn').hide();
          } else {
            $('#addClientProductBtn').show();
          }
          
          const updateClientProductQtyAvailabilityLabel = function(idx, baseAvailable) {
            const $wrap = $(`#createClientOrderModal .client-product-qty-field-wrap[data-index="${idx}"]`);
            const langQ = getCurrentLangInstant();
            const lbl = langQ === 'ar' ? 'الكمية' : 'Quantity';
            $wrap.find('.client-product-qty-label').text(lbl);
          };
          
          if (useProductDropdown) {
            $(`#createClientOrderModal .client-product-select[data-index="${productIndex}"]`).on('change', function() {
              const idx = parseInt($(this).data('index'), 10);
              const productId = $(this).val();
              const $wrap = $(`#createClientOrderModal .client-product-qty-field-wrap[data-index="${idx}"]`);
              if (!clientOrderProducts[idx]) return;
              clientOrderProducts[idx].product_id = productId;
              clientOrderProducts[idx].product_name_custom = '';
              if (!productId) {
                $wrap.empty().hide();
                delete clientOrderProducts[idx].quantity;
                return;
              }
              const product = allProductsList.find(p => String(p.id) === String(productId));
              if (product && product.price) {
                $(`#createClientOrderModal .client-product-price-input[data-index="${idx}"]`).val(product.price);
                clientOrderProducts[idx].price = product.price;
              }
              const mid = product ? parseInt(String(product.main_category_id), 10) : NaN;
              if (product && (mid === 2 || mid === 5)) {
                const avail = (product.available_quantity != null && product.available_quantity !== '') ? product.available_quantity : (product.qty != null ? product.qty : 0);
                const currentQty = clientOrderProducts[idx].quantity != null && clientOrderProducts[idx].quantity !== '' ? clientOrderProducts[idx].quantity : '';
                $wrap.html('<div class="product-field"><label class="client-product-qty-label"></label><input type="number" class="client-product-qty-input" data-index="' + idx + '" min="1" max="' + avail + '" step="1" value="' + currentQty + '" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off" /></div>').show();
                updateClientProductQtyAvailabilityLabel(idx, avail);
                $wrap.find('.client-product-qty-input').off('input.qty').on('input.qty', function() {
                  if (clientOrderProducts[idx]) {
                    clientOrderProducts[idx].quantity = $(this).val();
                  }
                });
              } else {
                $wrap.empty().hide();
                delete clientOrderProducts[idx].quantity;
              }
            });
          } else {
            $(`#createClientOrderModal .client-product-name-input[data-index="${productIndex}"]`).on('input', function() {
              const idx = parseInt($(this).data('index'), 10);
              const $wrap = $(`#createClientOrderModal .client-product-qty-field-wrap[data-index="${idx}"]`);
              if (!clientOrderProducts[idx]) return;
              clientOrderProducts[idx].product_name_custom = ($(this).val() || '').trim();
              clientOrderProducts[idx].product_id = '';
              $wrap.empty().hide();
              delete clientOrderProducts[idx].quantity;
            });
          }
          
          $(`#createClientOrderModal .client-product-price-input[data-index="${productIndex}"]`).on('input', function() {
            const idx = parseInt($(this).data('index'), 10);
            if (clientOrderProducts[idx]) {
              clientOrderProducts[idx].price = $(this).val();
            }
          });
          
          $(`#createClientOrderModal .client-product-note-input[data-index="${productIndex}"]`).on('input', function() {
            const idx = parseInt($(this).data('index'), 10);
            if (clientOrderProducts[idx]) {
              clientOrderProducts[idx].note = $(this).val();
            }
          });

          // Handle attachment change
          $(`#createClientOrderModal .client-product-attachment-input[data-index="${productIndex}"]`).on('change', function() {
            const index = parseInt($(this).data('index'), 10);
            const files = this.files;
            if (files && files.length > 0) {
              const allowedExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv'];
              const valid = Array.from(files).filter(function(f) {
                if (f.type && f.type.startsWith('image/')) return true;
                const ext = (f.name || '').split('.').pop().toLowerCase();
                return allowedExts.indexOf(ext) !== -1;
              });
              if (valid.length < files.length) {
                const msg = (typeof getTranslatedText === 'function' ? getTranslatedText('allowed_attachments_images_pdf_excel_word', 'Allowed: images, PDF, Excel, Word only.') : 'Allowed: images, PDF, Excel, Word only.');
                if (typeof showToast === 'function') showToast(msg, 'warning'); else alert(msg);
              }
              clientOrderProductAttachments[index] = valid;
              const previewDiv = $(`#createClientOrderModal .client-attachment-preview[data-index="${index}"]`);
              previewDiv.empty();
              valid.forEach((file, fileIndex) => {
                if (file.type && file.type.startsWith('image/')) {
                  const reader = new FileReader();
                  reader.onload = function(e) {
                    previewDiv.append(`<img src="${e.target.result}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #e0e0e0;">`);
                  };
                  reader.readAsDataURL(file);
                } else {
                  const ext = (file.name || '').split('.').pop().toLowerCase();
                  const icon = ext === 'pdf' ? 'assets/images/pdf.svg' : (['xls','xlsx','csv'].indexOf(ext) !== -1 ? 'assets/images/excel.svg' : 'assets/images/word.svg');
                  previewDiv.append(`<div style="display: flex; align-items: center; gap: 6px; padding: 6px 10px; background: #f5f5f5; border-radius: 4px; border: 1px solid #e0e0e0;"><img src="${icon}" alt="" style="width: 24px; height: 24px; object-fit: contain;" onerror="this.style.display='none'"><span style="font-size: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 120px;" title="${file.name}">${file.name}</span></div>`);
                }
              });
            } else {
              delete clientOrderProductAttachments[index];
              $(`#createClientOrderModal .client-attachment-preview[data-index="${index}"]`).empty();
            }
          });
          
          setTimeout(function() {
            const $sel = $(`#createClientOrderModal .client-product-select[data-index="${productIndex}"]`);
            if (useProductDropdown) {
              if (allProductsList && allProductsList.length > 0) {
                $sel.empty();
                $sel.append(`<option value="">${t.select_product}</option>`);
                allProductsList.forEach(function(product) {
                  $sel.append(`<option value="${product.id}">${product.name}</option>`);
                });
              }
              const currentLangForSelect2 = getCurrentLangInstant();
              const select2Translations = {
                'en': { 'placeholder': 'Select Product', 'noResults': 'No products found', 'searching': 'Searching...' },
                'ar': { 'placeholder': 'اختر المنتج', 'noResults': 'لم يتم العثور على منتجات', 'searching': 'جاري البحث...' }
              };
              const select2T = select2Translations[currentLangForSelect2] || select2Translations['en'];
              if ($sel.length && !$sel.hasClass('select2-hidden-accessible')) {
                $sel.select2({
                  placeholder: select2T.placeholder,
                  allowClear: true,
                  width: '100%',
                  dropdownParent: $('#createClientOrderModal'),
                  language: {
                    noResults: function() { return select2T.noResults; },
                    searching: function() { return select2T.searching; }
                  }
                });
              }
              if (clientOrderProducts[productIndex] && clientOrderProducts[productIndex].product_id) {
                $sel.val(String(clientOrderProducts[productIndex].product_id)).trigger('change');
              }
            } else if (clientOrderProducts[productIndex] && clientOrderProducts[productIndex].product_name_custom) {
              $(`#createClientOrderModal .client-product-name-input[data-index="${productIndex}"]`).val(clientOrderProducts[productIndex].product_name_custom);
            }
            if (clientOrderProducts[productIndex] && clientOrderProducts[productIndex].price) {
              $(`#createClientOrderModal .client-product-price-input[data-index="${productIndex}"]`).val(clientOrderProducts[productIndex].price);
            }
            if (clientOrderProducts[productIndex] && clientOrderProducts[productIndex].note) {
              $(`#createClientOrderModal .client-product-note-input[data-index="${productIndex}"]`).val(clientOrderProducts[productIndex].note);
            }
          }, 100);
          
          if (clientOrderFarmMode && farmRow) {
            loadFarmPeriodsForDropdown(function() {
              var $pSel = $('#clientFarmPeriodSelect');
              if ($pSel.length) {
                const tt = translations[currentLang] || translations['en'];
                $pSel.empty().append('<option value="">' + tt.select_period + '</option>');
                farmPeriodsList.forEach(function(p) {
                  $pSel.append($('<option></option>').attr('value', p.id).text(p.name_ar || p.name || ('#' + p.id)));
                });
              }
              $('#clientFarmReservationDate').off('click.farmc').on('click.farmc', function(e) {
                e.preventDefault();
                openDatePicker('#clientFarmReservationDate');
              });
              $('#clientFarmPeriodSelect').off('change.farmc').on('change.farmc', function() {
                var v = $(this).val();
                if (clientOrderProducts[0]) {
                  clientOrderProducts[0].period = v ? parseInt(v, 10) : null;
                }
              });
              if (clientOrderProducts[0] && clientOrderProducts[0].reservation_date) {
                $('#clientFarmReservationDate').val(clientOrderProducts[0].reservation_date);
              }
              if (clientOrderProducts[0] && clientOrderProducts[0].period) {
                $('#clientFarmPeriodSelect').val(String(clientOrderProducts[0].period));
              }
              if (clientOrderProducts[0] && clientOrderProducts[0].reservation_date) {
                updateClientFarmPeriodOptionsForDate(clientOrderProducts[0].reservation_date);
              }
            });
          }
        }
        
        window.removeClientProductFromOrder = function(index) {
          const productsToKeep = [];
          const attachmentsToKeep = {};
          clientOrderProducts.forEach(function(product, idx) {
            if (idx !== index) {
              productsToKeep.push(product);
              if (clientOrderProductAttachments[idx]) {
                attachmentsToKeep[productsToKeep.length - 1] = clientOrderProductAttachments[idx];
              }
            }
          });
          clientOrderProducts = productsToKeep;
          clientOrderProductAttachments = attachmentsToKeep;
          $('#createClientOrderModal .client-product-select').each(function() {
            const $s = $(this);
            if ($s.hasClass('select2-hidden-accessible')) {
              try {
                $s.select2('destroy');
              } catch (err) {
                $s.removeClass('select2-hidden-accessible').removeAttr('data-select2-id').next('.select2-container').remove();
              }
            }
          });
          $('#clientOrderProductsContainer').empty();
          const saved = clientOrderProducts.slice();
          clientOrderProducts = [];
          saved.forEach(function(p) {
            addClientProductToOrder(p);
          });
          if (saved.length === 0) {
            addClientProductToOrder();
          }
        };
        
        // Submit client order
        function submitClientOrder() {
          const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
          if (!userData || !userData.id) {
            $('#createClientOrderError').text('User not logged in').show();
            return;
          }
          
          const clientName = $('#clientOrderCustomerName').val().trim();
          const phone = $('#clientOrderPhoneNumber').val().trim();
          const address = $('#clientOrderAddress').val().trim();
          const orderDate = $('#clientOrderDate').val();
          const lang = getCurrentLangInstant();
          
          if (!clientName || !phone || !orderDate || (!clientOrderFarmMode && !address)) {
            $('#createClientOrderError').text(lang === 'ar' ? 'يرجى ملء جميع الحقول المطلوبة' : 'Please fill all required fields').show();
            return;
          }
          
          const conv = conversations.find(c => c.conversation_id == currentConversationId);
          if (!conv) {
            $('#createClientOrderError').text('Conversation not found').show();
            return;
          }
          
          if (clientOrderFarmMode) {
            const farmPd = $('#clientFarmReservationDate').val();
            const farmPr = $('#clientFarmPeriodSelect').val();
            if (!farmPd || !farmPr) {
              $('#createClientOrderError').text(lang === 'ar'
                ? 'يرجى اختيار تاريخ الحجز والفترة'
                : 'Please select reservation date and period').show();
              return;
            }
            var yf = parseInt(farmPd.slice(0, 4), 10);
            var mf = parseInt(farmPd.slice(5, 7), 10);
            var ck = yf + '-' + String(mf).padStart(2, '0');
            if (!farmCalendarCache[ck]) {
              $('#createClientOrderError').text(lang === 'ar'
                ? 'جاري تحميل التوفر. يرجى المحاولة مرة أخرى.'
                : 'Availability loading. Please try again.').show();
              return;
            }
            var metaDay = (farmCalendarCache[ck] || {})[farmPd] || { periods: [], full: false };
            if (metaDay.full || !farmBookingAllowedLocal(metaDay.periods || [], parseInt(farmPr, 10))) {
              $('#createClientOrderError').text(lang === 'ar'
                ? 'الفترة المختارة غير متاحة لهذا التاريخ.'
                : 'Selected period is not available for this date.').show();
              return;
            }
          }
          
          const collectedProducts = [];
          let clientOrderLineError = false;
          $('#clientOrderProductsContainer .product-item').each(function() {
            const index = parseInt($(this).attr('data-index'), 10);
            const productId = clientOrderUseProductDropdown ? ($(this).find('select.client-product-select').val() || '') : '';
            const productNameCustom = clientOrderUseProductDropdown ? '' : (($(this).find('.client-product-name-input').val() || '').trim());
            const productPrice = $(this).find('.client-product-price-input').val() || '';
            const productNote = $(this).find('.client-product-note-input').val() || '';
            const qtyVal = $(this).find('.client-product-qty-input').val();
            const pm = clientOrderUseProductDropdown && productId && allProductsList && allProductsList.length
              ? allProductsList.find(p => String(p.id) === String(productId))
              : null;
            const mid = pm ? parseInt(String(pm.main_category_id), 10) : NaN;
            const needsQty = pm && (mid === 2 || mid === 5);
            const hasProductValue = clientOrderUseProductDropdown ? !!productId : !!productNameCustom;
            
            if (hasProductValue && productPrice) {
              const q = needsQty ? (qtyVal !== '' && qtyVal != null ? parseInt(qtyVal, 10) : NaN) : 1;
              if (needsQty && (!Number.isFinite(q) || q < 1)) {
                $('#createClientOrderError').text(lang === 'ar'
                  ? 'يرجى إدخال كمية صحيحة لكل منتج من الحفلات/الأطفال'
                  : 'Please enter a valid quantity for each parties/children product').show();
                clientOrderLineError = true;
                return false;
              }
              const maxAvail = needsQty ? Math.max(0, parseInt(String((pm.available_quantity != null && pm.available_quantity !== '') ? pm.available_quantity : (pm.qty != null ? pm.qty : 0)), 10)) : null;
              if (needsQty && maxAvail !== null && q > maxAvail) {
                $('#createClientOrderError').text(lang === 'ar'
                  ? 'الكمية تتجاوز المتاح'
                  : 'Quantity exceeds available stock').show();
                clientOrderLineError = true;
                return false;
              }
              collectedProducts.push({
                index: index,
                product_id: clientOrderUseProductDropdown ? parseInt(productId, 10) : null,
                product_name_custom: clientOrderUseProductDropdown ? (pm ? (pm.name || '') : '') : productNameCustom,
                price: parseFloat(productPrice) || 0,
                note: (productNote || '').trim(),
                quantity: needsQty ? q : 1,
                needsQty: needsQty,
                main_category_id: pm && pm.main_category_id != null ? pm.main_category_id : null
              });
            }
          });
          if (clientOrderLineError) {
            return;
          }
          
          if (collectedProducts.length === 0) {
            $('#createClientOrderError').text(lang === 'ar'
              ? 'يرجى إضافة منتج واحد على الأقل مع اسم المنتج والسعر'
              : 'Please add at least one product with product name and price').show();
            return;
          }
          
          let total = 0;
          collectedProducts.forEach(function(p) {
            const line = p.needsQty ? (parseFloat(p.price) || 0) * (parseInt(p.quantity, 10) || 1) : (parseFloat(p.price) || 0);
            total += line;
          });
          
          // Prepare form data
          const formData = new FormData();
          formData.append('client_id', parseInt(userData.id, 10));
          formData.append('client_name', clientName);
          formData.append('category_id', parseInt(conv.job_id, 10));
          formData.append('phone', phone);
          formData.append('address', clientOrderFarmMode ? '' : address);
          formData.append('order_date', orderDate);
          formData.append('total', total.toFixed(2));
          
          const orderDetails = collectedProducts.map(function(p) {
            const row = {
              product_id: p.product_id,
              product_name_custom: (p.product_name_custom != null && String(p.product_name_custom).trim() !== '')
                ? String(p.product_name_custom).trim()
                : '',
              price: p.price,
              quantity: p.quantity != null ? parseInt(p.quantity, 10) : 1,
              note: p.note || ''
            };
            if (p.main_category_id != null) {
              row.main_category_id = p.main_category_id;
            }
            return row;
          });
          formData.append('order_details', JSON.stringify(orderDetails));
          
          if (clientOrderFarmMode) {
            formData.append('period', $('#clientFarmPeriodSelect').val());
            formData.append('period_date', $('#clientFarmReservationDate').val());
            formData.append('status_id', '8'); // تم الحجز (Booked)
          } else {
            const clientLat = $('#clientOrderLatitude').val();
            const clientLng = $('#clientOrderLongitude').val();
            if (clientLat && clientLng) {
              formData.append('latitude', clientLat);
              formData.append('longitude', clientLng);
            }
          }
          
          // Add attachments
          const attachmentMap = {};
          collectedProducts.forEach(function(p, validIndex) {
            const originalIndex = p.index;
            if (clientOrderProductAttachments[originalIndex]) {
              if (Array.isArray(clientOrderProductAttachments[originalIndex])) {
                attachmentMap[validIndex] = clientOrderProductAttachments[originalIndex];
              } else {
                attachmentMap[validIndex] = [clientOrderProductAttachments[originalIndex]];
              }
            }
          });
          
          // Support multiple attachments per product
          Object.keys(attachmentMap).forEach(function(productIndex) {
            const files = attachmentMap[productIndex];
            if (files && Array.isArray(files)) {
              files.forEach(function(file, fileIndex) {
                if (file) {
                  formData.append(`attachment[${productIndex}][${fileIndex}]`, file);
                }
              });
            } else if (files) {
              formData.append(`attachment[${productIndex}]`, files);
            }
          });
          
          // Disable submit button
          $('#submitClientOrderBtn').prop('disabled', true).text(getTranslatedText('sending', 'Sending...'));
          
          // Submit client order
          $.ajax({
            url: API_BASE + 'client_order_insert_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
              $('#submitClientOrderBtn').prop('disabled', false).text(getTranslatedText('send', 'Send'));
              
              if (response.status === 'success') {
                // Close modal
                $('#createClientOrderModal').hide();
                // Reload conversations to show new order
                loadConversations().then(function() {
                  if (currentConversationId) {
                    selectConversation(currentConversationId);
                  }
                });
              } else {
                $('#createClientOrderError').text(response.message || 'Error creating order').show();
              }
            },
            error: function(xhr, status, error) {
              $('#submitClientOrderBtn').prop('disabled', false).text(getTranslatedText('send', 'Send'));
              console.error('Error creating client order:', error);
              $('#createClientOrderError').text('Error creating order. Please try again.').show();
            }
          });
        }
        
        // Event handlers for client order
        $('#createClientOrderBtn').on('click', function() {
          initClientOrderModal();
        });
        
        $('#closeClientOrderModal, #cancelClientOrderBtn').on('click', function() {
          $('#createClientOrderModal').hide();
        });
        
        // Use my location for order modals (optional)
        $(document).on('click', '#orderUseLocationBtn, #manualOrderUseLocationBtn, #clientOrderUseLocationBtn', function() {
          var btnId = $(this).attr('id');
          var latId = '', lngId = '', mapId = '';
          if (btnId === 'orderUseLocationBtn') { latId = 'orderLatitude'; lngId = 'orderLongitude'; mapId = 'orderLocationMap'; }
          else if (btnId === 'manualOrderUseLocationBtn') { latId = 'manualOrderLatitude'; lngId = 'manualOrderLongitude'; mapId = 'manualOrderLocationMap'; }
          else if (btnId === 'clientOrderUseLocationBtn') { latId = 'clientOrderLatitude'; lngId = 'clientOrderLongitude'; mapId = 'clientOrderLocationMap'; }
          if (!latId || !navigator.geolocation) return;
          var $btn = $(this);
          $btn.prop('disabled', true);
          navigator.geolocation.getCurrentPosition(
            function(pos) {
              var lat = pos.coords.latitude;
              var lng = pos.coords.longitude;
              $('#' + latId).val(lat);
              $('#' + lngId).val(lng);
              setChatOrderMapMarker(mapId, latId, lngId, lat, lng);
              $btn.prop('disabled', false);
            },
            function() { $btn.prop('disabled', false); },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
          );
        });
        
        $('#addClientProductBtn').on('click', function() {
          addClientProductToOrder();
        });
        
        $('#submitClientOrderBtn').on('click', function() {
          submitClientOrder();
        });
        
        $('#submitCreateOrderBtn').on('click', function() {
          submitCreateOrder();
        });
        
        // Custom Date Picker Functionality
        let currentPickerDate = null;
        let currentPickerMonth = null;
        let currentPickerYear = null;
        let selectedDateValue = null;

        function getDatePickerLocaleBundle() {
          var lang = getCurrentLangInstant();
          if (lang === 'ar') {
            return {
              title: 'اختر التاريخ',
              titleReservation: 'اختر تاريخ الحجز',
              cancel: 'إلغاء',
              ok: 'موافق',
              weekdayShort: ['ح', 'ن', 'ث', 'ر', 'خ', 'ج', 'س'],
              months: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
              weekdaysLong: ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت']
            };
          }
          return {
            title: 'Select date',
            titleReservation: 'Select reservation date',
            cancel: 'Cancel',
            ok: 'OK',
            weekdayShort: ['S', 'M', 'T', 'W', 'T', 'F', 'S'],
            months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            weekdaysLong: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']
          };
        }

        function refreshDatePickerModalI18n() {
          var b = getDatePickerLocaleBundle();
          var docDir = document.documentElement.getAttribute('dir') || 'ltr';
          $('#datePickerModal').attr('dir', docDir);
          var $title = $('#datePickerTitle');
          if ($title.length) {
            $title.text(datePickerFarmReservationMode ? b.titleReservation : b.title);
          }
          $('.date-picker-weekdays span').each(function(i) {
            if (b.weekdayShort[i] !== undefined) {
              $(this).text(b.weekdayShort[i]);
            }
          });
          $('#datePickerCancel').text(b.cancel);
          $('#datePickerOK').text(b.ok);
          // Legend text was removed; keep the element hidden.
          if ($('#farmCalendarLegend').length) {
            $('#farmCalendarLegend').hide().text('');
          }
        }
        
        // Format date for display
        function formatDateForDisplay(date) {
          var b = getDatePickerLocaleBundle();
          var dayName = b.weekdaysLong[date.getDay()] || '';
          var monthName = b.months[date.getMonth()] || '';
          var day = date.getDate();
          return dayName + ', ' + monthName + ' ' + day;
        }
        
        // Format date as YYYY-MM-DD
        function formatDateForInput(date) {
          const year = date.getFullYear();
          const month = String(date.getMonth() + 1).padStart(2, '0');
          const day = String(date.getDate()).padStart(2, '0');
          return `${year}-${month}-${day}`;
        }
        
        // Render calendar
        function renderDatePickerCalendar(year, month) {
          const firstDay = new Date(year, month, 1);
          const lastDay = new Date(year, month + 1, 0);
          const daysInMonth = lastDay.getDate();
          const startingDayOfWeek = firstDay.getDay();
          
          const monthNames = getDatePickerLocaleBundle().months;
          $('#datePickerMonthYear').text(monthNames[month] + ' ' + year);
          
          const daysContainer = $('#datePickerDays');
          daysContainer.empty();
          
          // Add empty cells for days before the first day of the month
          for (let i = 0; i < startingDayOfWeek; i++) {
            const prevMonth = month === 0 ? 11 : month - 1;
            const prevYear = month === 0 ? year - 1 : year;
            const prevMonthDays = new Date(prevYear, prevMonth + 1, 0).getDate();
            const day = prevMonthDays - startingDayOfWeek + i + 1;
            const dayElement = $('<div class="date-picker-day other-month">' + day + '</div>');
            daysContainer.append(dayElement);
          }
          
          // Add days of the current month
          const today = new Date();
          const todayStart = new Date(today.getFullYear(), today.getMonth(), today.getDate());
          const cacheKeyFarm = farmCalendarCacheKey(year, month);
          const monthDaysMeta = farmCalendarCache[cacheKeyFarm] || {};
          for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const ds = formatDateForInput(date);
            const dayElement = $('<div class="date-picker-day" data-date="' + ds + '">' + day + '</div>');
            if (datePickerFarmReservationMode) {
              const d0 = new Date(year, month, day);
              if (d0.getTime() < todayStart.getTime()) {
                dayElement.addClass('past-date-disabled');
              } else {
                const dayInfo = monthDaysMeta[ds];
                if (dayInfo) {
                  if (dayInfo.highlight) {
                    dayElement.css('background-color', dayInfo.highlight);
                  }
                  if (dayInfo.full) {
                    dayElement.addClass('farm-day-blocked');
                  }
                }
              }
            }
            if (date.toDateString() === today.toDateString()) {
              dayElement.addClass('today');
            }
            if (selectedDateValue && ds === selectedDateValue) {
              dayElement.addClass('selected');
            }
            dayElement.on('click', function() {
              if ($(this).hasClass('past-date-disabled') || $(this).hasClass('farm-day-blocked')) {
                return;
              }
              $('.date-picker-day').removeClass('selected');
              $(this).addClass('selected');
              selectedDateValue = $(this).data('date');
              const selectedDate = new Date(year, month, day);
              $('#datePickerSelectedDate').text(formatDateForDisplay(selectedDate));
            });
            daysContainer.append(dayElement);
          }
          
          // Add empty cells for days after the last day of the month
          const totalCells = startingDayOfWeek + daysInMonth;
          const remainingCells = 42 - totalCells; // 6 rows * 7 days
          for (let day = 1; day <= remainingCells && day <= 14; day++) {
            const dayElement = $('<div class="date-picker-day other-month">' + day + '</div>');
            daysContainer.append(dayElement);
          }
        }
        
        // Open date picker
        // Store which date input is currently being edited
        let currentDateInputId = null;
        
        function openDatePicker(dateInputId) {
          currentDateInputId = dateInputId || '#orderDate';
          datePickerFarmReservationMode = (currentDateInputId === '#farmReservationDate' || currentDateInputId === '#clientFarmReservationDate' || currentDateInputId === '#manualFarmReservationDate');
          const $dateInput = $(currentDateInputId);
          const currentValue = $dateInput.val();
          let initialDate;
          if (currentValue) {
            initialDate = new Date(currentValue + 'T12:00:00');
          } else {
            initialDate = new Date();
          }
          currentPickerYear = initialDate.getFullYear();
          currentPickerMonth = initialDate.getMonth();
          selectedDateValue = formatDateForInput(initialDate);
          function finishOpen() {
            refreshDatePickerModalI18n();
            $('#datePickerSelectedDate').text(formatDateForDisplay(initialDate));
            renderDatePickerCalendar(currentPickerYear, currentPickerMonth);
            $('#datePickerModal').addClass('show');
          }
          if (datePickerFarmReservationMode) {
            loadFarmCalendarMonth(currentPickerYear, currentPickerMonth, finishOpen);
          } else {
            finishOpen();
          }
        }
        
        // Close date picker
        function closeDatePicker() {
          $('#datePickerModal').removeClass('show');
          currentDateInputId = null;
          datePickerFarmReservationMode = false;
          if (typeof refreshDatePickerModalI18n === 'function') {
            refreshDatePickerModalI18n();
          }
        }
        
        // Event handlers for date picker
        $('#orderDate').on('click', function() {
          openDatePicker('#orderDate');
        });
        
        // Event handler for manual order date picker
        $('#manualOrderDate').on('click', function() {
          openDatePicker('#manualOrderDate');
        });
        
        // Event handler for client order date picker
        $('#clientOrderDate').on('click', function() {
          openDatePicker('#clientOrderDate');
        });
        
        $('.date-picker-overlay, #datePickerCancel').on('click', function() {
          closeDatePicker();
        });
        
        $('#datePickerOK').on('click', function() {
          if (selectedDateValue && currentDateInputId) {
            $(currentDateInputId).val(selectedDateValue);
            if (currentDateInputId === '#farmReservationDate' && orderProducts[0]) {
              orderProducts[0].reservation_date = selectedDateValue;
              updateFarmPeriodOptionsForDate(selectedDateValue);
            }
            if (currentDateInputId === '#clientFarmReservationDate' && clientOrderProducts[0]) {
              clientOrderProducts[0].reservation_date = selectedDateValue;
              updateClientFarmPeriodOptionsForDate(selectedDateValue);
            }
            if (currentDateInputId === '#manualFarmReservationDate') {
              updateManualFarmPeriodOptionsForDate(selectedDateValue);
            }
          }
          closeDatePicker();
        });
        
        $('#datePickerPrevMonth').on('click', function() {
          currentPickerMonth--;
          if (currentPickerMonth < 0) {
            currentPickerMonth = 11;
            currentPickerYear--;
          }
          if (datePickerFarmReservationMode) {
            loadFarmCalendarMonth(currentPickerYear, currentPickerMonth, function() {
              renderDatePickerCalendar(currentPickerYear, currentPickerMonth);
            });
          } else {
            renderDatePickerCalendar(currentPickerYear, currentPickerMonth);
          }
        });
        
        $('#datePickerNextMonth').on('click', function() {
          currentPickerMonth++;
          if (currentPickerMonth > 11) {
            currentPickerMonth = 0;
            currentPickerYear++;
          }
          if (datePickerFarmReservationMode) {
            loadFarmCalendarMonth(currentPickerYear, currentPickerMonth, function() {
              renderDatePickerCalendar(currentPickerYear, currentPickerMonth);
            });
          } else {
            renderDatePickerCalendar(currentPickerYear, currentPickerMonth);
          }
        });

      });

    })(jQuery);
  </script>

</body>

</html>