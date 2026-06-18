<?php include 'header.php'; ?>

<div class="breadcrumbs-area position-relative">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="breadcrumb-content position-relative section-content">
                    <h3 class="title-3"><?php echo getCurrentLang() === 'ar' ? 'اشعارات الطلبات' : 'Order Notifications'; ?></h3>
                    <ul>
                        <li><a href="index.php"><?php echo t('home'); ?></a></li>
                        <li><?php echo getCurrentLang() === 'ar' ? 'اشعارات الطلبات' : 'Order Notifications'; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="my-account-wrapper mt-no-text">
    <div class="container container-default-2 custom-area">
        <div class="row">
            <div class="col-lg-12 col-custom">
                <div class="myaccount-page-wrapper">
                    <div class="myaccount-content">
                        <div class="category-table-header">
                            <h3><?php echo getCurrentLang() === 'ar' ? 'سجل الطلبات' : 'Orders Feed'; ?></h3>
                            <button type="button" id="refreshNotificationsBtn" class="add-category-btn" style="padding: 10px 18px;">
                                <i class="fa fa-refresh"></i> <span><?php echo getCurrentLang() === 'ar' ? 'تحديث' : 'Refresh'; ?></span>
                            </button>
                        </div>
                        <div id="notificationsMessage" class="driver-notification-message" style="display:none;"></div>
                        <div id="driverNegativePointsNotice" class="driver-negative-points-notice" style="display:none;" role="status"></div>
                        <h5 style="margin:10px 0 12px; font-weight:700; color:#2e7d32;">
                            <?php echo getCurrentLang() === 'ar' ? 'طلبات بانتظار القبول' : 'Pending Requests'; ?>
                        </h5>
                        <div id="notificationsCardsContainer" class="driver-notifications-grid">
                            <div class="loading-driver-notifications">
                                <i class="fa fa-spinner fa-spin"></i>
                                <p><?php echo getCurrentLang() === 'ar' ? 'جاري تحميل اشعارات الطلبات...' : 'Loading order notifications...'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="declineOrderModal" class="payment-modal" style="display:none;">
    <div class="payment-modal-content decline-notify-modal" style="max-width: 520px; padding: 0; overflow: hidden;">
        <div class="decline-notify-header" style="background: linear-gradient(135deg, #f44336 0%, #c62828 100%); color: #fff; padding: 16px 44px 16px 18px; position: relative;">
            <span class="close" data-close-decline-modal="1" style="position: absolute; top: 10px; right: 12px; font-size: 26px; cursor: pointer; color: #fff; line-height: 1; opacity: 0.95;" role="button" tabindex="0">&times;</span>
            <h4 style="margin: 0; font-size: 18px; font-weight: 600;"><?php echo getCurrentLang() === 'ar' ? 'رفض الطلب' : 'Decline Order'; ?></h4>
        </div>
        <div class="decline-notify-body" style="padding: 18px 20px;">
            <p style="margin: 0 0 8px; font-weight: 600;" id="declineOrderModalLine1"><?php echo getCurrentLang() === 'ar' ? 'هل أنت متأكد من رفض هذا الطلب؟' : 'Are you sure you want to decline this order?'; ?></p>
            <p style="margin: 0; color: #666; font-size: 14px;"><span id="declineOrderModalOrderLabel"><?php echo getCurrentLang() === 'ar' ? 'رقم الطلب:' : 'Order:'; ?></span> <strong id="declineOrderModalOrderNo">—</strong></p>
        </div>
        <div class="decline-notify-footer" style="display: flex; gap: 12px; flex-wrap: wrap; padding: 16px 20px; background: #f5f5f5; border-top: 1px solid #e0e0e0;">
            <button type="button" id="declineOrderCancelBtn" style="flex: 1; min-width: 120px; background: #fff; color: #333; border: 2px solid #ccc; padding: 12px 16px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer;"><?php echo getCurrentLang() === 'ar' ? 'إلغاء' : 'Cancel'; ?></button>
            <button type="button" id="declineOrderConfirmBtn" style="flex: 1; min-width: 120px; background: linear-gradient(135deg, #f44336 0%, #c62828 100%); color: #fff; border: none; padding: 12px 16px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(244, 67, 54, 0.35);"><?php echo getCurrentLang() === 'ar' ? 'تأكيد الرفض' : 'Confirm Decline'; ?></button>
        </div>
    </div>
</div>

<div id="acceptOrderModal" class="payment-modal" style="display:none;">
    <div class="payment-modal-content accept-notify-modal" style="max-width: 520px; padding: 0; overflow: hidden;">
        <div class="accept-notify-header" style="background: linear-gradient(135deg, #8bc34a 0%, #689f38 100%); color: #fff; padding: 16px 44px 16px 18px; position: relative;">
            <span class="close" data-close-accept-modal="1" style="position: absolute; top: 10px; right: 12px; font-size: 26px; cursor: pointer; color: #fff; line-height: 1; opacity: 0.95;" role="button" tabindex="0">&times;</span>
            <h4 style="margin: 0; font-size: 18px; font-weight: 600;"><?php echo getCurrentLang() === 'ar' ? 'تأكيد قبول الطلب' : 'Confirm acceptance'; ?></h4>
        </div>
        <div class="accept-notify-body" style="padding: 22px 20px; font-size: 15px; line-height: 1.5; color: #333;">
            <p style="margin: 0 0 8px; font-weight: 600;" id="acceptOrderModalLine1"><?php echo getCurrentLang() === 'ar' ? 'هل تريد قبول هذا الطلب؟' : 'Do you want to accept this order?'; ?></p>
            <p style="margin: 0; color: #666; font-size: 14px;"><span id="acceptOrderModalOrderLabel"><?php echo getCurrentLang() === 'ar' ? 'رقم الطلب:' : 'Order:'; ?></span> <strong id="acceptOrderModalOrderNo">—</strong></p>
        </div>
        <div class="accept-notify-footer" style="display: flex; gap: 12px; flex-wrap: wrap; padding: 16px 20px; background: #f5f5f5; border-top: 1px solid #e0e0e0;">
            <button type="button" id="acceptOrderCancelBtn" style="flex: 1; min-width: 120px; background: #fff; color: #333; border: 2px solid #ccc; padding: 12px 16px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer;"><?php echo getCurrentLang() === 'ar' ? 'إلغاء' : 'Cancel'; ?></button>
            <button type="button" id="acceptOrderConfirmBtn" style="flex: 1; min-width: 120px; background: linear-gradient(135deg, #8bc34a 0%, #689f38 100%); color: #fff; border: none; padding: 12px 16px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(139, 195, 74, 0.4);"><?php echo getCurrentLang() === 'ar' ? 'نعم، قبول الطلب' : 'Yes, accept order'; ?></button>
        </div>
    </div>
</div>

<style>
    .my-account-wrapper { min-height: 60vh; padding-bottom: 80px; }
    .myaccount-content { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .driver-notifications-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(330px, 1fr)); gap: 18px; }
    .driver-order-card { border: 1px solid #ececec; border-radius: 12px; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden; }
    .driver-order-card-head { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:14px 16px; background:#f8fbf8; border-bottom:1px solid #ececec; }
    .driver-order-no { font-weight:700; color:#2e7d32; font-size:15px; }
    .driver-order-date { color:#777; font-size:12px; }
    .driver-status-chip { padding:5px 10px; border-radius:20px; font-size:11px; font-weight:700; color:#fff; }
    .driver-order-card-body { padding:14px 16px 12px; }
    .driver-order-meta { margin:0 0 8px; font-size:13px; color:#333; }
    .driver-order-products { margin-top:10px; border-top:1px dashed #e5e5e5; padding-top:10px; }
    .driver-order-products-title { font-size:13px; font-weight:700; margin-bottom:6px; }
    .driver-order-products-list { display:flex; flex-direction:column; gap:8px; }
    .driver-product-item { border:1px solid #efefef; border-radius:8px; padding:8px; background:#fcfcfc; }
    .driver-product-top { display:flex; align-items:center; gap:8px; }
    .driver-product-image { width:44px; height:44px; border-radius:6px; object-fit:cover; border:1px solid #ddd; background:#fff; }
    .driver-product-name { font-size:12px; font-weight:700; color:#333; }
    .driver-product-price { font-size:12px; color:#2e7d32; font-weight:700; margin-top:2px; }
    .driver-product-attachments { margin-top:6px; display:flex; gap:6px; flex-wrap:wrap; }
    .driver-attachment-thumb { width:34px; height:34px; border-radius:6px; object-fit:cover; border:1px solid #ddd; background:#fff; display:block; }
    .driver-attachment-file { font-size:11px; color:#1e88e5; text-decoration:underline; }
    .driver-order-actions { display:flex; gap:8px; padding:12px 14px 14px; }
    .driver-btn { border:none; border-radius:8px; padding:9px 10px; font-size:13px; font-weight:700; color:#fff; cursor:pointer; flex:1; }
    .driver-btn-accept { background: linear-gradient(135deg, #8bc34a 0%, #689f38 100%); }
    .driver-btn-accept[disabled],
    .driver-btn-accept.driver-btn-accept--blocked {
        opacity: 0.55;
        cursor: not-allowed;
        pointer-events: none;
        box-shadow: none;
    }
    .driver-negative-points-notice {
        margin: 0 0 14px;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 600;
        background: #fff3e0;
        color: #e65100;
        border: 1px solid #ffcc80;
    }
    .driver-btn-decline { background: linear-gradient(135deg, #f44336 0%, #c62828 100%); }
    .driver-btn-details { background: linear-gradient(135deg, #ffffff 0%, #5e7e34 100%); margin:0 14px 12px; width:calc(100% - 28px); }
    .driver-order-details { display:none; padding:0 14px 14px; }
    .driver-order-details.open { display:block; }
    .driver-detail-box { background:#fafafa; border:1px solid #ececec; border-radius:8px; padding:10px; font-size:12px; }
    .loading-driver-notifications, .empty-driver-notifications { grid-column:1/-1; text-align:center; padding:45px 12px; color:#6e6e6e; }
    .loading-driver-notifications i { font-size:34px; color:#ffffff; margin-bottom:12px; }
    .driver-notification-message { margin-bottom:14px; border-radius:8px; padding:10px 12px; font-size:13px; font-weight:600; }
    .driver-notification-message.success { background:#e8f5e9; color:#2e7d32; }
    .driver-notification-message.error { background:#ffebee; color:#c62828; }
    .payment-modal { position: fixed; z-index: 10050; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background: rgba(0,0,0,0.5); }
    .decline-notify-modal, .accept-notify-modal { background: #fff; margin: 5% auto; border-radius: 16px; width: 92%; max-width: 520px; box-shadow: 0 12px 40px rgba(0,0,0,0.25); position: relative; }
    html[dir="rtl"] .decline-notify-footer, html[dir="rtl"] .accept-notify-footer { flex-direction: row-reverse; }

    /* Tablet */
    @media (max-width: 991px) {
        .myaccount-content { padding: 16px; border-radius: 10px; }
        .driver-notifications-grid { grid-template-columns: 1fr; gap: 14px; }
        .category-table-header { display: flex; flex-direction: column; align-items: stretch; gap: 10px; }
        #refreshNotificationsBtn { width: 100%; }
        .driver-order-card-head { padding: 12px; }
        .driver-order-card-body { padding: 12px; }
        .driver-btn-details { margin: 0 12px 10px; width: calc(100% - 24px); }
        .driver-order-actions { padding: 10px 12px 12px; }
    }

    /* Mobile */
    @media (max-width: 576px) {
        .my-account-wrapper { padding-bottom: 48px; }
        .myaccount-content { padding: 12px; }
        .driver-order-no { font-size: 14px; }
        .driver-order-date { font-size: 11px; }
        .driver-status-chip { font-size: 10px; padding: 4px 8px; }
        .driver-order-meta { font-size: 12px; line-height: 1.55; margin-bottom: 6px; word-break: break-word; }
        .driver-product-item { padding: 7px; }
        .driver-product-image { width: 38px; height: 38px; }
        .driver-product-name { font-size: 11px; }
        .driver-product-price { font-size: 11px; }
        .driver-btn { font-size: 12px; padding: 8px 8px; }
        .driver-order-actions { flex-direction: column; }
        .decline-notify-modal, .accept-notify-modal { width: 96%; margin: 8% auto; }
        #declineOrderCancelBtn, #declineOrderConfirmBtn, #acceptOrderCancelBtn, #acceptOrderConfirmBtn { min-width: 0 !important; width: 100%; }
    }
</style>

<script>
(function boot() {
    if (!window.jQuery) { setTimeout(boot, 50); return; }
    (function($) {
        var activeDeclineOrderId = 0;
        var activeAcceptOrderId = 0;
        var currentDriverId = 0;
        var driverPointsBalance = 0;
        function canDriverAcceptOrder(){ return driverPointsBalance >= 0; }
        var IMG_BASE = '<?php echo IMG; ?>';
        var DRIVER_ORDERS_API_BASE = <?php echo json_encode(defined('API_BASE') ? API_BASE : 'backend/api/'); ?>;
        function resolveApiBase(){
            if (typeof DRIVER_ORDERS_API_BASE === 'string' && DRIVER_ORDERS_API_BASE) {
                return DRIVER_ORDERS_API_BASE;
            }
            return (typeof API_BASE !== 'undefined' && API_BASE) ? API_BASE : 'backend/api/';
        }
        function isArabic(){ return (document.documentElement.getAttribute('dir') || '').toLowerCase() === 'rtl'; }
        function tt(ar,en){ return isArabic() ? ar : en; }
        function esc(v){ return String(v == null ? '' : v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }
        function msg(text,type){ var b=$('#notificationsMessage'); b.removeClass('success error').addClass(type==='success'?'success':'error').text(text).show(); setTimeout(function(){ b.fadeOut(200); },3500); }
        function orderNo(o){ if(o && o.serial && String(o.serial).trim()!=='') return o.serial; return o && o.order_id ? o.order_id : '-'; }
        function normalizeApiMessage(text){
            var s = String(text || '').trim();
            if (!s) return s;
            var ar = isArabic();
            var map = {
                'Order declined successfully.': ar ? 'تم رفض الطلب بنجاح.' : 'Order declined successfully.',
                'Order accepted successfully.': ar ? 'تم قبول الطلب بنجاح.' : 'Order accepted successfully.',
                'Order returned successfully.': ar ? 'تم إرجاع الطلب بنجاح.' : 'Order returned successfully.',
                'Updated successfully': ar ? 'تم التحديث بنجاح' : 'Updated successfully',
                'Cannot accept orders while driver points balance is negative.': ar ? 'لا يمكنك قبول طلبات جديدة طالما رصيد نقاطك سالب.' : 'Cannot accept orders while your points balance is negative.'
            };
            return map[s] || s;
        }
        function formatOrderDateTime(orderDate, createdAt){
            var raw = String(orderDate || '').trim();
            if (!raw) raw = String(createdAt || '').trim();
            if (!raw) return '';
            // If order_date comes without time, use created_at time as fallback.
            if (/^\d{4}-\d{2}-\d{2}$/.test(raw)) {
                var created = String(createdAt || '').trim();
                if (/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}/.test(created)) {
                    return raw + ' ' + created.substring(11, 16);
                }
                return raw + ' 00:00';
            }
            // Datetime case: if time is 00:00, try replacing with created_at time.
            if (/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}/.test(raw)) {
                var datePart = raw.substring(0, 10);
                var timePart = raw.substring(11, 16);
                if (timePart === '00:00') {
                    var created2 = String(createdAt || '').trim();
                    if (/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}/.test(created2)) {
                        var createdTime = created2.substring(11, 16);
                        if (createdTime !== '00:00') {
                            return datePart + ' ' + createdTime;
                        }
                    }
                }
                return raw.substring(0, 16);
            }
            return raw;
        }
        function resolveMediaUrl(path){
            var raw = String(path || '').trim();
            if(!raw){ return ''; }
            if (/^(https?:)?\/\//i.test(raw) || raw.indexOf('data:') === 0) { return raw; }
            raw = raw.replace(/^\/+/, '');
            if (IMG_BASE) { return String(IMG_BASE).replace(/\/+$/,'') + '/' + raw; }
            return raw;
        }
        function isImageFile(path){
            return /\.(png|jpg|jpeg|gif|webp|bmp|svg)$/i.test(String(path || ''));
        }
        function getLocalizedStatusName(o){
            var id = parseInt(o && o.status_id, 10);
            if (id === 9) return tt('جاري التوصيل داخلي', 'In Delivery Internal');
            if (id === 10) return tt('جاري التوصيل خارجي', 'In Delivery External');
            if (id === 3) return tt('قيد التوصيل', 'In Delivery');
            if (id === 4) return tt('تم الاستلام', 'Delivered');
            if (id === 2) return tt('جاهز', 'Ready');
            if (id === 1) return tt('قيد العمل', 'In Progress');
            if (id === 5) return tt('ملغي', 'Cancelled');
            if (id === 7) return tt('مرفوض', 'Rejected');
            var raw = String((o && o.status_name) || '').trim();
            return raw || tt('قيد التوصيل', 'In Delivery');
        }
        function card(o, mode){
            mode = mode || 'pending';
            var isAccepted = mode === 'accepted';
            var d = Array.isArray(o.details) ? o.details : [];
            var items = d.length ? d.map(function(it){
                var productName = it.product_name || it.product_name_custom || tt('منتج','Product');
                var rawPrice = (it && it.price != null && it.price !== '') ? it.price : null;
                var priceText = rawPrice === null ? tt('السعر غير محدد','No price') : ('JOD ' + esc(rawPrice));
                var imageSrc = resolveMediaUrl(it.main_image || ((Array.isArray(it.additional_images) && it.additional_images.length) ? it.additional_images[0] : ''));
                var imageHtml = imageSrc ? '<img class="driver-product-image" src="'+esc(imageSrc)+'" alt="'+esc(productName)+'">' : '<div class="driver-product-image"></div>';
                var attachments = Array.isArray(it.attachments) ? it.attachments : [];
                var attachmentsHtml = '';
                if (attachments.length > 0) {
                    attachmentsHtml = '<div class="driver-product-attachments">' + attachments.map(function(att){
                        var attUrl = resolveMediaUrl(att);
                        if (!attUrl) { return ''; }
                        if (isImageFile(attUrl)) {
                            return '<a href="'+esc(attUrl)+'" target="_blank" rel="noopener"><img class="driver-attachment-thumb" src="'+esc(attUrl)+'" alt="attachment"></a>';
                        }
                        return '<a class="driver-attachment-file" href="'+esc(attUrl)+'" target="_blank" rel="noopener">'+tt('ملف مرفق','Attached file')+'</a>';
                    }).join('') + '</div>';
                }
                return '<div class="driver-product-item"><div class="driver-product-top">'+ imageHtml +'<div><div class="driver-product-name">'+esc(productName)+'</div><div class="driver-product-price">'+priceText+'</div></div></div>'+ attachmentsHtml +'</div>';
            }).join('') : '<div>'+tt('لا يوجد منتجات','No products')+'</div>';
            var n = esc(o.note || tt('لا يوجد','N/A'));
            var phoneRow = '';
            if (isAccepted) {
                phoneRow = '<p style="margin:0 0 6px;"><strong>'+tt('هاتف العميل','Client Phone')+':</strong> '+esc(o.phone || '-')+'</p>';
            }
            var acceptedPhoneMeta = isAccepted
                ? '<p class="driver-order-meta"><i class="fa fa-phone"></i> '+tt('هاتف العميل','Client Phone')+': '+esc(o.phone || '-')+'</p>'
                : '';
            var acceptBlocked = !isAccepted && !canDriverAcceptOrder();
            var acceptBtnClass = 'driver-btn driver-btn-accept btn-accept-order' + (acceptBlocked ? ' driver-btn-accept--blocked' : '');
            var acceptBtnAttrs = acceptBlocked ? ' disabled aria-disabled="true" title="'+esc(tt('رصيد نقاطك سالب — لا يمكن قبول الطلبات','Your points balance is negative — accepting orders is disabled'))+'"' : '';
            var actionsHtml = isAccepted
                ? '<div class="driver-order-actions"><button type="button" class="driver-btn driver-btn-accept" style="background:linear-gradient(135deg,#1e88e5 0%,#1565c0 100%);">'+tt('تم قبول الطلب','Order Accepted')+'</button></div>'
                : '<div class="driver-order-actions"><button type="button" class="driver-btn driver-btn-decline btn-decline-order">'+tt('رفض الطلب','Decline Order')+'</button><button type="button" class="'+acceptBtnClass+'"'+acceptBtnAttrs+'>'+tt('قبول الطلب','Accept Order')+'</button></div>';
            return '<div class="driver-order-card" data-order-id="'+esc(o.order_id)+'">'+
                '<div class="driver-order-card-head"><div><div class="driver-order-no">#'+esc(orderNo(o))+'</div><div class="driver-order-date">'+esc(formatOrderDateTime(o.order_date, o.created_at))+'</div></div><span class="driver-status-chip" style="background:'+esc(o.status_color || '#ffffff')+';">'+esc(getLocalizedStatusName(o))+'</span></div>'+
                '<div class="driver-order-card-body">'+
                '<p class="driver-order-meta"><i class="fa fa-user"></i> '+tt('العميل','Client')+': '+esc(o.client_name || '-')+'</p>'+
                '<p class="driver-order-meta"><i class="fa fa-map-marker"></i> '+tt('العنوان','Address')+': '+esc(o.address || '-')+'</p>'+
                '<p class="driver-order-meta"><i class="fa fa-money"></i> '+tt('الإجمالي','Total')+': JOD '+esc(o.total || 0)+'</p>'+
                acceptedPhoneMeta +
                '<div class="driver-order-products"><div class="driver-order-products-title">'+tt('المنتجات المطلوبة','Requested Products')+'</div><div class="driver-order-products-list">'+items+'</div></div>'+
                '</div>'+
                '<button type="button" class="driver-btn driver-btn-details btn-toggle-details">'+tt('تفاصيل الطلب','Order Details')+'</button>'+
                '<div class="driver-order-details"><div class="driver-detail-box"><p style="margin:0 0 6px;"><strong>'+tt('منشئ الطلب','Order Creator')+':</strong> '+esc(o.created_by || '-')+'</p>'+ phoneRow +'<p style="margin:0;"><strong>'+tt('ملاحظة','Note')+':</strong> '+n+'</p></div></div>'+
                actionsHtml +
                '</div>';
        }
        function render(list, containerSel, mode, emptyTextAr, emptyTextEn){
            var c = $(containerSel);
            if(!Array.isArray(list) || list.length===0){ c.html('<div class="empty-driver-notifications">'+tt(emptyTextAr, emptyTextEn)+'</div>'); return; }
            c.html(list.map(function(item){ return card(item, mode); }).join(''));
        }
        function load(){
            if(!currentDriverId){ msg(tt('لم يتم العثور على جلسة السائق','Driver session not found'),'error'); return; }
            $('#notificationsCardsContainer').html('<div class="loading-driver-notifications"><i class="fa fa-spinner fa-spin"></i><p>'+tt('جاري تحميل اشعارات الطلبات...','Loading order notifications...')+'</p></div>');
            $.ajax({
                url: resolveApiBase() + 'orders_notification_fetch_api.php',
                type: 'POST',
                data: { user_id: currentDriverId },
                dataType: 'json'
            }).done(function(res){
                if (res && res.status === 'success' && res.driver_points_balance !== undefined && res.driver_points_balance !== null) {
                    var pb = parseInt(res.driver_points_balance, 10);
                    driverPointsBalance = isNaN(pb) ? 0 : pb;
                } else {
                    driverPointsBalance = 0;
                }
                var $neg = $('#driverNegativePointsNotice');
                if (driverPointsBalance < 0) {
                    $neg.text(tt('رصيد نقاطك سالب — زر قبول الطلب غير متاح حتى يصبح الرصيد صفراً أو أكثر.', 'Your points balance is negative — accept order is disabled until your balance is zero or positive.')).show();
                } else {
                    $neg.hide().empty();
                }
                if (res && res.status === 'success') {
                    render(res.data || [], '#notificationsCardsContainer', 'pending', 'لا توجد طلبات بانتظارك حالياً', 'No pending order notifications right now');
                    return;
                }
                msg((res && res.message) || tt('تعذر تحميل اشعارات الطلبات','Failed to load order notifications'), 'error');
                render([], '#notificationsCardsContainer', 'pending', 'لا توجد طلبات بانتظارك حالياً', 'No pending order notifications right now');
            }).fail(function(xhr){
                driverPointsBalance = 0;
                $('#driverNegativePointsNotice').hide().empty();
                var apiMsg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : '';
                msg(apiMsg || tt('تعذر تحميل اشعارات الطلبات','Failed to load order notifications'), 'error');
                render([], '#notificationsCardsContainer', 'pending', 'لا توجد طلبات بانتظارك حالياً', 'No pending order notifications right now');
            });
        }
        function act(orderId,action,extra,onDone){
            var p = { order_id: orderId, user_id: currentDriverId, action: action };
            if(extra){ Object.keys(extra).forEach(function(k){ p[k] = extra[k]; }); }
            $.post(resolveApiBase() + 'orders_driver_response_api.php', p, function(res){
                if(res && res.status==='success'){ msg(normalizeApiMessage(res.message) || tt('تم التحديث بنجاح','Updated successfully'),'success'); load(); if(onDone) onDone(true); }
                else { msg(normalizeApiMessage((res && res.message)) || tt('تعذر تنفيذ العملية','Failed to process action'),'error'); if(onDone) onDone(false); }
            }, 'json').fail(function(xhr){ var m=(xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : tt('حدث خطأ أثناء تنفيذ العملية','Unexpected error while processing action'); msg(m,'error'); if(onDone) onDone(false); });
        }
        function openDecline(orderId){
            activeDeclineOrderId = parseInt(orderId,10)||0;
            if (!activeDeclineOrderId) { return; }
            var card = $('#notificationsCardsContainer .driver-order-card[data-order-id="' + activeDeclineOrderId + '"]');
            var labelNo = (card.length && card.find('.driver-order-no').length) ? card.find('.driver-order-no').text().replace(/^#/, '') : String(activeDeclineOrderId);
            $('#declineOrderModalOrderNo').text(labelNo);
            $('#declineOrderModal').fadeIn(150);
        }
        function closeDecline(){ activeDeclineOrderId = 0; $('#declineOrderModal').fadeOut(120); }
        function openAcceptConfirm(orderId){
            if (!canDriverAcceptOrder()) {
                msg(tt('لا يمكنك قبول طلبات جديدة طالما رصيد نقاطك سالب.', 'Cannot accept orders while your points balance is negative.'), 'error');
                return;
            }
            activeAcceptOrderId = parseInt(orderId, 10) || 0;
            if (!activeAcceptOrderId) { return; }
            var card = $('#notificationsCardsContainer .driver-order-card[data-order-id="' + activeAcceptOrderId + '"]');
            var labelNo = (card.length && card.find('.driver-order-no').length) ? card.find('.driver-order-no').text().replace(/^#/, '') : String(activeAcceptOrderId);
            $('#acceptOrderModalOrderNo').text(labelNo);
            $('#acceptOrderModal').fadeIn(150);
        }
        function closeAcceptConfirm(){
            activeAcceptOrderId = 0;
            $('#acceptOrderModal').fadeOut(120);
        }
        function init(){
            var ud = null; try { ud = JSON.parse(localStorage.getItem('user_data') || '{}'); } catch(e){ ud = null; }
            if(!ud || parseInt(ud.user_type_id,10)!==5){ window.location.href = 'index.php'; return; }
            currentDriverId = parseInt(ud.id,10) || 0;
            load();
            $('#refreshNotificationsBtn').on('click', load);
            $('#notificationsCardsContainer').on('click','.btn-toggle-details',function(){ $(this).siblings('.driver-order-details').toggleClass('open'); });
            $('#notificationsCardsContainer').on('click','.btn-accept-order',function(){
                var id = parseInt($(this).closest('.driver-order-card').attr('data-order-id'),10)||0;
                if(id){ openAcceptConfirm(id); }
            });
            $('#notificationsCardsContainer').on('click','.btn-decline-order',function(){ var id = parseInt($(this).closest('.driver-order-card').attr('data-order-id'),10)||0; if(id){ openDecline(id); }});
            $('#acceptOrderConfirmBtn').on('click', function(){
                if (!activeAcceptOrderId) { return; }
                if (!canDriverAcceptOrder()) {
                    msg(tt('لا يمكنك قبول طلبات جديدة طالما رصيد نقاطك سالب.', 'Cannot accept orders while your points balance is negative.'), 'error');
                    closeAcceptConfirm();
                    return;
                }
                act(activeAcceptOrderId, 'accept', null, function(ok){ if (ok) { closeAcceptConfirm(); } });
            });
            $('#acceptOrderCancelBtn, [data-close-accept-modal]').on('click', closeAcceptConfirm);
            $('#acceptOrderModal').on('click', function(e){ if (e.target === this) { closeAcceptConfirm(); } });
            $('#declineOrderConfirmBtn').on('click',function(){
                if(!activeDeclineOrderId){ return; }
                act(activeDeclineOrderId,'decline',null, function(ok){ if(ok){ closeDecline(); }});
            });
            $('#declineOrderCancelBtn,[data-close-decline-modal]').on('click', closeDecline);
            $('#declineOrderModal').on('click', function(e){ if(e.target===this){ closeDecline(); } });
        }
        $(document).ready(init);
    })(window.jQuery);
})();
</script>

<?php include 'footer.php'; ?>
