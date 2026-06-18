<?php include 'header.php'; ?>

<div class="breadcrumbs-area position-relative">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="breadcrumb-content position-relative section-content">
                    <h3 class="title-3"><?php echo getCurrentLang() === 'ar' ? 'الطلبات المقبولة' : 'Accepted Orders'; ?></h3>
                    <ul>
                        <li><a href="index.php"><?php echo t('home'); ?></a></li>
                        <li><?php echo getCurrentLang() === 'ar' ? 'الطلبات المقبولة' : 'Accepted Orders'; ?></li>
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
                            <h3><?php echo getCurrentLang() === 'ar' ? 'شاشة الطلبات المقبولة' : 'Accepted Orders Screen'; ?></h3>
                            <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                                <select id="acceptedStatusFilter" class="form-control" style="min-width:220px;">
                                    <option value="0"><?php echo getCurrentLang() === 'ar' ? 'كل الحالات' : 'All statuses'; ?></option>
                                    <option value="9"><?php echo getCurrentLang() === 'ar' ? 'جاري التوصيل داخلي' : 'Internal Delivery'; ?></option>
                                    <option value="10"><?php echo getCurrentLang() === 'ar' ? 'جاري التوصيل خارجي' : 'External Delivery'; ?></option>
                                    <option value="4"><?php echo getCurrentLang() === 'ar' ? 'تم التوصيل' : 'Delivered'; ?></option>
                                </select>
                                <button type="button" id="refreshAcceptedBtn" class="add-category-btn" style="padding:10px 16px;">
                                    <i class="fa fa-refresh"></i> <span><?php echo getCurrentLang() === 'ar' ? 'تحديث' : 'Refresh'; ?></span>
                                </button>
                            </div>
                        </div>

                        <div id="acceptedMessage" class="accepted-message" style="display:none;"></div>
                        <div id="acceptedCardsContainer" class="accepted-grid">
                            <div class="loading-accepted">
                                <i class="fa fa-spinner fa-spin"></i>
                                <p><?php echo getCurrentLang() === 'ar' ? 'جاري تحميل الطلبات المقبولة...' : 'Loading accepted orders...'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="returnOrderModal" class="payment-modal" style="display:none;">
    <div class="payment-modal-content return-order-modal" style="max-width:520px; padding:0; overflow:hidden;">
        <div style="background: linear-gradient(135deg, #f44336 0%, #c62828 100%); color: #fff; padding: 16px 44px 16px 18px; position: relative;">
            <span class="close" data-close-return-modal="1" style="position: absolute; top: 10px; right: 12px; font-size: 26px; cursor: pointer; color: #fff; line-height: 1;">&times;</span>
            <h4 style="margin:0; font-size:18px; font-weight:600;"><?php echo getCurrentLang() === 'ar' ? 'إرجاع الطلب' : 'Return Order'; ?></h4>
        </div>
        <div style="padding: 18px 20px;">
            <div class="form-group" style="margin-bottom:0;">
                <label for="returnReason" style="display:block; margin-bottom:8px; font-weight:600;"><?php echo getCurrentLang() === 'ar' ? 'سبب الإرجاع (إجباري)' : 'Return reason (required)'; ?></label>
                <textarea id="returnReason" class="form-control" rows="4" style="width:100%; min-height:100px; border:1px solid #ccc; border-radius:8px; padding:10px; font-size:14px;"></textarea>
            </div>
        </div>
        <div class="return-modal-footer" style="display:flex; gap:12px; flex-wrap:wrap; padding:16px 20px; background:#f5f5f5; border-top:1px solid #e0e0e0;">
            <button type="button" id="cancelReturnBtn" style="flex:1; min-width:120px; background:#fff; color:#333; border:2px solid #ccc; padding:12px 16px; border-radius:10px; font-size:15px; font-weight:600; cursor:pointer;"><?php echo getCurrentLang() === 'ar' ? 'إلغاء' : 'Cancel'; ?></button>
            <button type="button" id="confirmReturnBtn" style="flex:1; min-width:120px; background:linear-gradient(135deg, #f44336 0%, #c62828 100%); color:#fff; border:none; padding:12px 16px; border-radius:10px; font-size:15px; font-weight:600; cursor:pointer; box-shadow:0 4px 12px rgba(244,67,54,0.35);"><?php echo getCurrentLang() === 'ar' ? 'تأكيد الإرجاع' : 'Confirm Return'; ?></button>
        </div>
    </div>
</div>

<div id="deliverOrderModal" class="payment-modal" style="display:none;">
    <div class="payment-modal-content deliver-order-modal" style="max-width:520px; padding:0; overflow:hidden;">
        <div style="background: linear-gradient(135deg, #8bc34a 0%, #689f38 100%); color: #fff; padding: 16px 44px 16px 18px; position: relative;">
            <span class="close" data-close-deliver-modal="1" style="position: absolute; top: 10px; right: 12px; font-size: 26px; cursor: pointer; color: #fff; line-height: 1;">&times;</span>
            <h4 style="margin:0; font-size:18px; font-weight:600;"><?php echo getCurrentLang() === 'ar' ? 'تأكيد التسليم' : 'Confirm delivery'; ?></h4>
        </div>
        <div style="padding: 22px 20px; font-size: 15px; line-height: 1.5; color: #333;">
            <p style="margin: 0 0 8px; font-weight: 600;"><?php echo getCurrentLang() === 'ar' ? 'هل أكملت تسليم هذا الطلب للعميل؟' : 'Confirm that you have delivered this order to the customer.'; ?></p>
            <p style="margin: 0; color: #666; font-size: 14px;"><?php echo getCurrentLang() === 'ar' ? 'رقم الطلب:' : 'Order:'; ?> <strong id="deliverOrderModalOrderNo">—</strong></p>
        </div>
        <div class="deliver-modal-footer" style="display:flex; gap:12px; flex-wrap:wrap; padding:16px 20px; background:#f5f5f5; border-top:1px solid #e0e0e0;">
            <button type="button" id="cancelDeliverBtn" style="flex:1; min-width:120px; background:#fff; color:#333; border:2px solid #ccc; padding:12px 16px; border-radius:10px; font-size:15px; font-weight:600; cursor:pointer;"><?php echo getCurrentLang() === 'ar' ? 'إلغاء' : 'Cancel'; ?></button>
            <button type="button" id="confirmDeliverBtn" style="flex:1; min-width:120px; background:linear-gradient(135deg, #8bc34a 0%, #689f38 100%); color:#fff; border:none; padding:12px 16px; border-radius:10px; font-size:15px; font-weight:600; cursor:pointer; box-shadow:0 4px 12px rgba(139,195,74,0.4);"><?php echo getCurrentLang() === 'ar' ? 'نعم، تم التسليم' : 'Yes, mark as delivered'; ?></button>
        </div>
    </div>
</div>

<style>
    .my-account-wrapper { min-height: 60vh; padding-bottom: 80px; }
    .myaccount-content { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .accepted-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(340px,1fr)); gap:18px; }
    .accepted-card { border:1px solid #ececec; border-radius:12px; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.08); overflow:hidden; }
    .accepted-head { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:14px 16px; background:#f8fbff; border-bottom:1px solid #ececec; }
    .accepted-no { font-weight:700; color:#1565c0; font-size:15px; }
    .accepted-date { color:#777; font-size:12px; }
    .accepted-chip { padding:5px 10px; border-radius:20px; font-size:11px; font-weight:700; color:#fff; }
    .accepted-body { padding:14px 16px 12px; }
    .accepted-meta { margin:0 0 8px; font-size:13px; color:#333; }
    .accepted-products { margin-top:10px; border-top:1px dashed #e5e5e5; padding-top:10px; }
    .accepted-products-title { font-size:13px; font-weight:700; margin-bottom:8px; }
    .accepted-product-list { display:flex; flex-direction:column; gap:8px; }
    .accepted-product-item { border:1px solid #efefef; border-radius:8px; padding:8px; background:#fcfcfc; }
    .accepted-product-top { display:flex; align-items:center; gap:8px; }
    .accepted-product-image { width:44px; height:44px; border-radius:6px; object-fit:cover; border:1px solid #ddd; background:#fff; }
    .accepted-product-name { font-size:12px; font-weight:700; color:#333; }
    .accepted-product-price { font-size:12px; color:#2e7d32; font-weight:700; margin-top:2px; }
    .accepted-attachments { margin-top:6px; display:flex; gap:6px; flex-wrap:wrap; }
    .accepted-attachment-thumb { width:34px; height:34px; border-radius:6px; object-fit:cover; border:1px solid #ddd; background:#fff; display:block; }
    .accepted-attachment-file { font-size:11px; color:#1e88e5; text-decoration:underline; }
    .accepted-actions { display:flex; gap:8px; padding:12px 14px 14px; }
    .accepted-btn { border:none; border-radius:8px; padding:9px 10px; font-size:13px; font-weight:700; color:#fff; cursor:pointer; flex:1; }
    .accepted-btn-delivered { background:linear-gradient(135deg,#8bc34a 0%,#689f38 100%); }
    .accepted-btn-return { background:linear-gradient(135deg,#f44336 0%,#c62828 100%); }
    .accepted-btn-details { background: linear-gradient(135deg, #ffffff 0%, #5e7e34 100%); margin:0 14px 12px; width:calc(100% - 28px); }
    .accepted-details { display:none; padding:0 14px 14px; }
    .accepted-details.open { display:block; }
    .accepted-detail-box { background:#fafafa; border:1px solid #ececec; border-radius:8px; padding:10px; font-size:12px; color:#444; }
    .loading-accepted, .empty-accepted { grid-column:1/-1; text-align:center; padding:45px 12px; color:#6e6e6e; }
    .loading-accepted i { font-size:34px; color:#1e88e5; margin-bottom:12px; }
    .accepted-message { margin-bottom:14px; border-radius:8px; padding:10px 12px; font-size:13px; font-weight:600; }
    .accepted-message.success { background:#e8f5e9; color:#2e7d32; }
    .accepted-message.error { background:#ffebee; color:#c62828; }
    .payment-modal { position: fixed; z-index: 10050; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background: rgba(0,0,0,0.5); }
    .return-order-modal, .deliver-order-modal { margin: 5% auto; border-radius: 16px; width: 92%; box-shadow: 0 12px 40px rgba(0,0,0,0.25); position: relative; background: #fff; }
    html[dir="rtl"] .return-modal-footer, html[dir="rtl"] .deliver-modal-footer { flex-direction: row-reverse; }

    /* Tablet */
    @media (max-width: 991px) {
        .myaccount-content { padding: 16px; border-radius: 10px; }
        .accepted-grid { grid-template-columns: 1fr; gap: 14px; }
        .category-table-header { display: flex; flex-direction: column; align-items: stretch; gap: 10px; }
        #acceptedStatusFilter, #refreshAcceptedBtn { width: 100%; min-width: 0 !important; }
        .accepted-head { padding: 12px; }
        .accepted-body { padding: 12px; }
        .accepted-btn-details { margin: 0 12px 10px; width: calc(100% - 24px); }
        .accepted-actions { padding: 10px 12px 12px; }
    }

    /* Mobile */
    @media (max-width: 576px) {
        .my-account-wrapper { padding-bottom: 48px; }
        .myaccount-content { padding: 12px; }
        .accepted-no { font-size: 14px; }
        .accepted-date { font-size: 11px; }
        .accepted-chip { font-size: 10px; padding: 4px 8px; }
        .accepted-meta { font-size: 12px; line-height: 1.55; margin-bottom: 6px; word-break: break-word; }
        .accepted-product-item { padding: 7px; }
        .accepted-product-image { width: 38px; height: 38px; }
        .accepted-product-name { font-size: 11px; }
        .accepted-product-price { font-size: 11px; }
        .accepted-btn { font-size: 12px; padding: 8px 8px; }
        .accepted-actions { flex-direction: column; }
        .return-order-modal, .deliver-order-modal { width: 96%; margin: 8% auto; }
        #cancelReturnBtn, #confirmReturnBtn, #cancelDeliverBtn, #confirmDeliverBtn { min-width: 0 !important; width: 100%; }
    }
</style>

<script>
(function bootAcceptedOrders() {
    if (!window.jQuery) { setTimeout(bootAcceptedOrders, 50); return; }
    (function($) {
        var currentDriverId = 0;
        var activeReturnOrderId = 0;
        var activeDeliverOrderId = 0;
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
        function refreshDriverPointsNow(){
            if (!currentDriverId) return;
            var fd = new FormData();
            fd.append('user_id', String(currentDriverId));
            fetch(resolveApiBase() + 'driver_points_balance_fetch_api.php', {
                method: 'POST',
                body: fd
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (!res || res.status !== 'success' || !res.data) return;
                var d = res.data;
                var total = parseInt(d.total_points, 10) || 0;
                var redeemable = Math.floor((parseInt(d.redeemable_points, 10) || 0) / 100) * 100;
                var redeemCash = d.redeemable_cash || '0.00';
                var payablePts = parseInt(d.payable_points, 10) || 0;
                var payableCash = d.payable_cash || '0.00';

                var badgeText = document.getElementById('pointsBadgeText');
                if (badgeText) badgeText.textContent = String(total);

                var modalTotal = document.getElementById('driverPointsModalTotalBalance');
                if (modalTotal) modalTotal.textContent = total + ' AREPoints';
                var modalWithdrawable = document.getElementById('driverPointsModalWithdrawable');
                if (modalWithdrawable) modalWithdrawable.textContent = redeemable + ' AREPoints';
                var modalWithdrawableCash = document.getElementById('driverPointsModalWithdrawableCash');
                if (modalWithdrawableCash) modalWithdrawableCash.textContent = redeemCash + ' JOD';
                var modalPayablePts = document.getElementById('driverPointsModalPayablePts');
                if (modalPayablePts) modalPayablePts.textContent = payablePts + ' AREPoints';
                var modalPayableCash = document.getElementById('driverPointsModalPayableCash');
                if (modalPayableCash) modalPayableCash.textContent = payableCash + ' JOD';

                var drvRedeemBtn = document.getElementById('driverSendPointsBtn');
                if (drvRedeemBtn) drvRedeemBtn.disabled = redeemable < 100;
                var drvVisaBtn = document.getElementById('driverPayVisaBtn');
                if (drvVisaBtn) drvVisaBtn.disabled = !d.must_pay;

                // Keep header banner in sync when available.
                if (typeof window.loadDriverHeaderPointsBannerDirect === 'function') {
                    try { window.loadDriverHeaderPointsBannerDirect(); } catch (e2) {}
                }
            })
            .catch(function(){});
        }
        function localizeApiMessage(msg){
            var raw = String(msg || '').trim();
            if (!raw) return '';
            var map = {
                'Order accepted successfully.': tt('تم قبول الطلب بنجاح', 'Order accepted successfully.'),
                'Order declined successfully.': tt('تم رفض الطلب بنجاح', 'Order declined successfully.'),
                'Order marked as delivered successfully.': tt('بعد توصيل الطلب تم تحديث الحالة بنجاح', 'Order marked as delivered successfully.'),
                'Order returned successfully.': tt('تم إرجاع الطلب بنجاح', 'Order returned successfully.'),
                'Order status updated successfully': tt('تم تحديث حالة الطلب بنجاح', 'Order status updated successfully')
            };
            return map[raw] || raw;
        }
        function showMessage(text,type){ var b=$('#acceptedMessage'); b.removeClass('success error').addClass(type==='success'?'success':'error').text(text).show(); setTimeout(function(){ b.fadeOut(200); },3500); }
        function orderNo(o){ if(o && o.serial && String(o.serial).trim()!=='') return o.serial; return o && o.order_id ? o.order_id : '-'; }
        function resolveMediaUrl(path){ var raw=String(path||'').trim(); if(!raw){ return ''; } if(/^(https?:)?\/\//i.test(raw)||raw.indexOf('data:')===0){ return raw; } raw=raw.replace(/^\/+/,''); return String(IMG_BASE).replace(/\/+$/,'') + '/' + raw; }
        function isImageFile(path){ return /\.(png|jpg|jpeg|gif|webp|bmp|svg)$/i.test(String(path||'')); }
        function getLocalizedStatusName(order){
            var id = parseInt(order && order.status_id, 10) || 0;
            if (id === 9) return tt('جاري التوصيل داخلي', 'In Delivery Internal');
            if (id === 10) return tt('جاري التوصيل خارجي', 'In Delivery External');
            if (id === 4) return tt('تم التوصيل', 'Delivered');
            if (id === 3) return tt('قيد التوصيل', 'In Delivery');
            if (id === 2) return tt('جاهز', 'Ready');
            if (id === 1) return tt('قيد العمل', 'In Progress');
            if (id === 5) return tt('ملغي', 'Cancelled');
            if (id === 7) return tt('مرفوض', 'Rejected');
            var raw = String((order && order.status_name) || '').trim();
            return raw || tt('مقبول', 'Accepted');
        }

        function buildProductHtml(it){
            var name = it.product_name || it.product_name_custom || tt('منتج','Product');
            var price = (it && it.price != null && it.price !== '') ? ('JOD ' + esc(it.price)) : tt('السعر غير محدد','No price');
            var image = resolveMediaUrl(it.main_image || ((Array.isArray(it.additional_images) && it.additional_images.length) ? it.additional_images[0] : ''));
            var imageHtml = image ? '<img class="accepted-product-image" src="'+esc(image)+'" alt="'+esc(name)+'">' : '<div class="accepted-product-image"></div>';
            var attachments = Array.isArray(it.attachments) ? it.attachments : [];
            var attachmentsHtml = '';
            if (attachments.length > 0) {
                attachmentsHtml = '<div class="accepted-attachments">' + attachments.map(function(att){
                    var url = resolveMediaUrl(att);
                    if(!url){ return ''; }
                    if(isImageFile(url)){ return '<a href="'+esc(url)+'" target="_blank" rel="noopener"><img class="accepted-attachment-thumb" src="'+esc(url)+'" alt="attachment"></a>'; }
                    return '<a class="accepted-attachment-file" href="'+esc(url)+'" target="_blank" rel="noopener">'+tt('ملف مرفق','Attached file')+'</a>';
                }).join('') + '</div>';
            }
            return '<div class="accepted-product-item"><div class="accepted-product-top">'+imageHtml+'<div><div class="accepted-product-name">'+esc(name)+'</div><div class="accepted-product-price">'+price+'</div></div></div>'+attachmentsHtml+'</div>';
        }

        function buildCard(order){
            var statusId = parseInt(order.status_id, 10) || 0;
            var products = Array.isArray(order.details) ? order.details : [];
            var productsHtml = products.length ? products.map(buildProductHtml).join('') : '<div>'+tt('لا يوجد منتجات','No products')+'</div>';
            var noteText = esc(order.note || tt('لا يوجد','N/A'));
            var returnInfo = '';
            if (Array.isArray(order.driver_returns) && order.driver_returns.length > 0) {
                var lastReturn = order.driver_returns[order.driver_returns.length - 1];
                if (lastReturn && lastReturn.reason) {
                    returnInfo = '<p style="margin:6px 0 0; color:#c62828;"><strong>'+tt('سبب الإرجاع','Return Reason')+':</strong> '+esc(lastReturn.reason)+'</p>';
                }
            }
            var actions = '';
            if (statusId === 9 || statusId === 10) {
                actions = '<div class="accepted-actions"><button type="button" class="accepted-btn accepted-btn-return btn-order-return">'+tt('إرجاع','Return')+'</button><button type="button" class="accepted-btn accepted-btn-delivered btn-order-delivered">'+tt('تم التوصيل','Delivered')+'</button></div>';
            } else {
                actions = '';
            }
            return '' +
                '<div class="accepted-card" data-order-id="'+esc(order.order_id)+'">' +
                    '<div class="accepted-head">' +
                        '<div><div class="accepted-no">#'+esc(orderNo(order))+'</div><div class="accepted-date">'+esc(order.order_date || order.created_at || '')+'</div></div>' +
                        '<span class="accepted-chip" style="background:'+esc(order.status_color || '#1e88e5')+';">'+esc(getLocalizedStatusName(order))+'</span>' +
                    '</div>' +
                    '<div class="accepted-body">' +
                        '<p class="accepted-meta"><i class="fa fa-user"></i> '+tt('العميل','Client')+': '+esc(order.client_name || '-')+'</p>' +
                        '<p class="accepted-meta"><i class="fa fa-phone"></i> '+tt('هاتف العميل','Client Phone')+': '+esc(order.phone || '-')+'</p>' +
                        '<p class="accepted-meta"><i class="fa fa-map-marker"></i> '+tt('العنوان','Address')+': '+esc(order.address || '-')+'</p>' +
                        '<p class="accepted-meta"><i class="fa fa-money"></i> '+tt('الإجمالي','Total')+': JOD '+esc(order.total || 0)+'</p>' +
                        '<div class="accepted-products"><div class="accepted-products-title">'+tt('المنتجات المطلوبة','Requested Products')+'</div><div class="accepted-product-list">'+productsHtml+'</div></div>' +
                    '</div>' +
                    '<button type="button" class="accepted-btn accepted-btn-details btn-toggle-accepted-details">'+tt('تفاصيل الطلب','Order Details')+'</button>' +
                    '<div class="accepted-details"><div class="accepted-detail-box"><p style="margin:0 0 6px;"><strong>'+tt('اسم الموظف','Created By')+':</strong> '+esc(order.created_by || '-')+'</p><p style="margin:0;"><strong>'+tt('ملاحظة','Note')+':</strong> '+noteText+'</p>'+returnInfo+'</div></div>' +
                    actions +
                '</div>';
        }

        function renderOrders(list){
            var c = $('#acceptedCardsContainer');
            if(!Array.isArray(list) || list.length===0){
                c.html('<div class="empty-accepted">'+tt('لا توجد طلبات مقبولة حالياً','No accepted orders right now')+'</div>');
                return;
            }
            c.html(list.map(buildCard).join(''));
        }

        function loadOrders(){
            if(!currentDriverId){ showMessage(tt('لم يتم العثور على جلسة السائق','Driver session not found'),'error'); return; }
            $('#acceptedCardsContainer').html('<div class="loading-accepted"><i class="fa fa-spinner fa-spin"></i><p>'+tt('جاري تحميل الطلبات المقبولة...','Loading accepted orders...')+'</p></div>');
            var statusId = parseInt($('#acceptedStatusFilter').val(), 10) || 0;
            var payload = { user_id: currentDriverId };
            if (statusId > 0) { payload.status_id = statusId; }
            $.ajax({
                url: resolveApiBase() + 'orders_fetch_accepted_api.php',
                type: 'POST',
                data: payload,
                dataType: 'json'
            }).done(function(res){
                if (res && res.status === 'success') {
                    renderOrders(res.data || []);
                    return;
                }
                showMessage((res && res.message) || tt('تعذر تحميل الطلبات المقبولة','Failed to load accepted orders'), 'error');
                renderOrders([]);
            }).fail(function(xhr){
                var apiMsg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : '';
                showMessage(apiMsg || tt('تعذر تحميل الطلبات المقبولة','Failed to load accepted orders'), 'error');
                renderOrders([]);
            });
        }

        function sendAction(orderId, action, extra, onDone){
            var p = { order_id: orderId, user_id: currentDriverId, action: action };
            if(extra){ Object.keys(extra).forEach(function(k){ p[k] = extra[k]; }); }
            $.post(resolveApiBase() + 'orders_driver_response_api.php', p, function(res){
                if(res && res.status === 'success'){
                    showMessage(localizeApiMessage(res.message || tt('تم تحديث حالة الطلب بنجاح','Order status updated successfully')), 'success');
                    loadOrders();
                    // Refresh points instantly without full page refresh.
                    refreshDriverPointsNow();
                    setTimeout(refreshDriverPointsNow, 350);
                    if(onDone) onDone(true);
                } else {
                    showMessage((res && res.message) || tt('تعذر تنفيذ العملية','Failed to process action'),'error');
                    if(onDone) onDone(false);
                }
            }, 'json').fail(function(xhr){
                var m = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : tt('حدث خطأ أثناء تنفيذ العملية','Unexpected error while processing action');
                showMessage(m, 'error');
                if(onDone) onDone(false);
            });
        }

        function openReturnModal(orderId){
            activeReturnOrderId = parseInt(orderId, 10) || 0;
            $('#returnReason').val('');
            $('#returnOrderModal').fadeIn(150);
        }
        function closeReturnModal(){
            activeReturnOrderId = 0;
            $('#returnOrderModal').fadeOut(120);
        }

        function openDeliverConfirm(orderId){
            activeDeliverOrderId = parseInt(orderId, 10) || 0;
            if (!activeDeliverOrderId) { return; }
            var card = $('#acceptedCardsContainer .accepted-card[data-order-id="' + activeDeliverOrderId + '"]');
            var labelNo = (card.length && card.find('.accepted-no').length) ? card.find('.accepted-no').text().replace(/^#/, '') : String(activeDeliverOrderId);
            $('#deliverOrderModalOrderNo').text(labelNo);
            $('#deliverOrderModal').fadeIn(150);
        }
        function closeDeliverConfirm(){
            activeDeliverOrderId = 0;
            $('#deliverOrderModal').fadeOut(120);
        }

        function init(){
            var ud = null;
            try { ud = JSON.parse(localStorage.getItem('user_data') || '{}'); } catch(e){ ud = null; }
            if(!ud || parseInt(ud.user_type_id, 10) !== 5){ window.location.href = 'index.php'; return; }
            currentDriverId = parseInt(ud.id, 10) || 0;

            loadOrders();

            $('#refreshAcceptedBtn').on('click', loadOrders);
            $('#acceptedStatusFilter').on('change', loadOrders);
            $('#acceptedCardsContainer').on('click', '.btn-toggle-accepted-details', function(){
                $(this).siblings('.accepted-details').toggleClass('open');
            });
            $('#acceptedCardsContainer').on('click', '.btn-order-delivered', function(){
                var orderId = parseInt($(this).closest('.accepted-card').attr('data-order-id'), 10) || 0;
                if(orderId){ openDeliverConfirm(orderId); }
            });
            $('#confirmDeliverBtn').on('click', function(){
                if (!activeDeliverOrderId) { return; }
                sendAction(activeDeliverOrderId, 'delivered', null, function(ok){
                    if (ok) { closeDeliverConfirm(); }
                });
            });
            $('#cancelDeliverBtn, [data-close-deliver-modal]').on('click', closeDeliverConfirm);
            $('#deliverOrderModal').on('click', function(e){ if (e.target === this) { closeDeliverConfirm(); } });
            $('#acceptedCardsContainer').on('click', '.btn-order-return', function(){
                var orderId = parseInt($(this).closest('.accepted-card').attr('data-order-id'), 10) || 0;
                if(orderId){ openReturnModal(orderId); }
            });
            $('#confirmReturnBtn').on('click', function(){
                var reason = $.trim($('#returnReason').val() || '');
                if(!activeReturnOrderId){ return; }
                if(!reason){
                    showMessage(tt('سبب الإرجاع إجباري','Return reason is required'), 'error');
                    return;
                }
                sendAction(activeReturnOrderId, 'returned', { return_reason: reason }, function(ok){
                    if(ok){ closeReturnModal(); }
                });
            });
            $('#cancelReturnBtn,[data-close-return-modal]').on('click', closeReturnModal);
            $('#returnOrderModal').on('click', function(e){ if(e.target === this){ closeReturnModal(); } });
        }

        $(document).ready(init);
    })(window.jQuery);
})();
</script>

<?php include 'footer.php'; ?>
