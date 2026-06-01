<?php 
include 'header.php';
?>
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3" id="pageTitle" data-translate="orders"><?php echo t('orders'); ?></h3>
                        <ul>
                            <li><a href="index.php" data-translate="home"><?php echo t('home'); ?></a></li>
                            <li id="breadcrumbCategory" data-translate="orders"><?php echo t('orders'); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    
    <!-- My Account Wrapper Start -->
    <div class="my-account-wrapper mt-no-text">
        <div class="container container-default-2 custom-area" style="max-width: none !important;">
            <div class="row">
                <div class="col-lg-12 col-custom">
                    <!-- My Account Page Start -->
                    <div class="myaccount-page-wrapper">
                        <!-- My Account Tab Menu Start -->
                        <div class="row">
                            <div class="col-lg-2 col-md-4 col-custom">
                                <div class="myaccount-tab-menu nav" role="tablist" id="categoryTabs">
                                    <!-- Tabs will be dynamically generated here -->
                                    <div class="loading-spinner" style="text-align: center; padding: 20px;">
                                        <i class="fa fa-spinner fa-spin" style="font-size: 24px; color: #075e54;"></i>
                                        <p style="margin-top: 10px; color: #666;" data-translate="loading"><?php echo t('loading'); ?></p>
                                    </div>
                                </div>
                            </div>
                            <!-- My Account Tab Menu End -->

                            <!-- My Account Tab Content Start -->
                            <div class="col-lg-10 col-md-8 col-custom">
                                <div class="tab-content" id="myaccountContent">
                                    <!-- Tab contents will be dynamically generated here -->
                                    <div class="myaccount-content" id="initialLoadingContent">
                                        <div class="loading-spinner" style="text-align: center; padding: 50px;">
                                            <i class="fa fa-spinner fa-spin" style="font-size: 40px; color: #075e54;"></i>
                                            <p style="margin-top: 15px; color: #666;" data-translate="loading"><?php echo t('loading'); ?></p>
                                        </div>
                                    </div>
                                    <script>
                                    // Hide initial loading when content is loaded
                                    // Wait for jQuery to be available
                                    (function() {
                                        function hideInitialLoading() {
                                            if (typeof jQuery !== 'undefined') {
                                                jQuery(document).ready(function() {
                                                    // Check if content is loaded
                                                    setTimeout(function() {
                                                        if (jQuery('#myaccountContent .tab-pane').length > 0 || 
                                                            jQuery('#myaccountContent .myaccount-content').length > 0 ||
                                                            jQuery('#myaccountContent .alert').length > 0) {
                                                            jQuery('#initialLoadingContent').hide();
                                                        }
                                                    }, 100);
                                                    
                                                    // Fallback: Hide loading after 5 seconds regardless
                                                    setTimeout(function() {
                                                        jQuery('#initialLoadingContent').hide();
                                                    }, 5000);
                                                });
                                            } else {
                                                setTimeout(hideInitialLoading, 100);
                                            }
                                        }
                                        hideInitialLoading();
                                    })();
                                    </script>
                                </div>
                            </div> <!-- My Account Tab Content End -->
                        </div>
                    </div> <!-- My Account Page End -->
                </div>
            </div>
        </div>
    </div>
    <!-- My Account Wrapper End -->

    <!-- View Modal -->
    <div id="viewModal" class="view-modal">
        <div class="view-modal-content">
            <div class="view-modal-header">
                <h3 id="viewModalTitle" data-translate="view_details"><?php echo t('view_details'); ?></h3>
                <button class="view-modal-close" id="closeViewModal">&times;</button>
            </div>
            <div class="view-modal-body" id="viewModalBody">
                <!-- Content will be dynamically loaded here -->
            </div>
        </div>
    </div>

    <!-- Attachment View Modal -->
    <div id="attachmentModal" class="view-modal" style="display: none;">
        <div class="view-modal-content" style="max-width: 90%; max-height: 90vh;">
            <div class="view-modal-header">
                <h3 id="attachmentModalTitle"><?php echo t('attachment') ?: 'Attachment'; ?></h3>
                <button class="view-modal-close" id="closeAttachmentModal">&times;</button>
            </div>
            <div class="view-modal-body" id="attachmentModalBody" style="text-align: center; padding: 20px;">
                <!-- Attachment content will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Create Order Modal -->
    <div id="createOrderModal" class="payment-modal" style="display: none;">
        <div class="payment-modal-content" style="max-width: 600px; max-height: 90vh; overflow-y: auto; border-radius: 16px;">
            <div class="payment-modal-header" style="background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color: #fff; padding: 20px; text-align: center; font-size: 20px; font-weight: 600; position: relative;">
                <span style="position: absolute; left: 20px; cursor: pointer; font-size: 24px;" id="closeCreateOrderModal">&times;</span>
                <div data-translate="create_order"><?php echo t('create_order'); ?></div>
            </div>
            <div class="create-order-modal-body" style="padding: 24px; background: #fff;">
                <!-- Hidden input for category_id -->
                <input type="hidden" id="orderCategoryId" value="">
                
                <!-- Customer Information Section -->
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #333;" data-translate="customer_information"><?php echo t('customer_information'); ?></h3>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="customer"><?php echo t('customer'); ?></label>
                            <div style="position: relative;">
                                <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px;">person</i>
                                <input type="text" id="orderClientName" data-translate-placeholder="customer" placeholder="<?php echo t('customer'); ?>" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" required autocomplete="off" autocorrect="off">
                            </div>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="phone_number"><?php echo t('phone_number'); ?></label>
                            <div style="position: relative;">
                                <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px;">phone</i>
                                <input type="text" id="orderPhoneNumber" data-translate-placeholder="phone_number" placeholder="<?php echo t('phone_number'); ?>" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" required autocomplete="off" autocorrect="off">
                            </div>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="address"><?php echo t('address'); ?></label>
                            <div style="position: relative;">
                                <i class="material-icons" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px;">location_on</i>
                                <input type="text" id="orderAddress" data-translate-placeholder="address" placeholder="<?php echo t('address'); ?>" style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" required autocomplete="off" autocorrect="off">
                            </div>
                            <input type="hidden" id="orderLatitude" value="">
                            <input type="hidden" id="orderLongitude" value="">
                            <div style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                                <button type="button" id="orderUseLocationBtn" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #e3f2fd; color: #1976d2; border: 1px solid #90caf9; border-radius: 8px; font-size: 13px; cursor: pointer;">
                                    <i class="fa fa-map-marker"></i> <span data-translate="use_my_location"><?php $u = t('use_my_location'); echo ($u && $u !== 'use_my_location') ? $u : 'Use my location'; ?></span>
                                </button>
                                <span style="font-size: 12px; color: #666;" data-translate="or_pick_on_map"><?php $o = t('or_pick_on_map'); echo ($o && $o !== 'or_pick_on_map') ? $o : 'or pick on map (optional)'; ?></span>
                            </div>
                            <div class="order-map-section" style="margin-top: 12px;">
                                <label style="display: block; margin-bottom: 6px; font-size: 13px; color: #666; font-weight: 500;" data-translate="set_location_on_map"><?php $s = t('set_location_on_map'); echo ($s && $s !== 'set_location_on_map') ? $s : 'Set location on map (optional)'; ?></label>
                                <div id="orderLocationMap" style="width: 100%; height: 220px; border: 1px solid #e0e0e0; border-radius: 8px; background: #f5f5f5;"></div>
                                <p id="orderMapHint" style="margin-top: 6px; font-size: 12px; color: #999;" data-translate="click_map_to_set_location"><?php $c = t('click_map_to_set_location'); echo ($c && $c !== 'click_map_to_set_location') ? $c : 'Click on the map to set delivery location.'; ?></p>
                            </div>
                        </div>
                        <div id="orderDateFieldWrapper">
                            <label style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;" data-translate="order_date"><?php $od = t('order_date'); echo ($od && $od !== 'order_date') ? $od : 'Order receipt date'; ?></label>
                            <div style="position: relative;">
                                <input type="date" id="orderDate" style="width: 100%; padding: 12px 40px 12px 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; cursor: pointer; background: #fff;" required autocomplete="off" autocorrect="off">
                                <i class="material-icons" id="orderDateIcon" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #999; font-size: 20px; cursor: pointer; z-index: 2; pointer-events: auto;">calendar_today</i>
                            </div>
                        </div>
                        <div id="farmReservationFields" style="display: none;">
                            <label id="farmReservationDateLabel" style="display: block; margin-bottom: 6px; font-size: 14px; color: #666; font-weight: 500;">Reservation date</label>
                            <input type="date" id="farmReservationDate" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;" autocomplete="off" autocorrect="off">
                            <label id="farmReservationPeriodLabel" style="display: block; margin: 12px 0 6px; font-size: 14px; color: #666; font-weight: 500;">Period</label>
                            <select id="farmReservationPeriod" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;">
                                <option value="">Select period</option>
                                <option value="1">Morning</option>
                                <option value="2">Evening</option>
                                <option value="3">Full day</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Requested Products Section -->
                <div>
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #333;" data-translate="requested_products"><?php echo t('requested_products'); ?></h3>
                    <div id="orderProductsContainer">
                        <!-- Product items will be added here -->
                    </div>
                    <button type="button" id="addProductBtn" style="display: flex; align-items: center; gap: 8px; margin-top: 16px; padding: 12px 20px; background: #4caf50; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500;">
                        <i class="material-icons" style="font-size: 20px;">add</i>
                        <span data-translate="add_product"><?php echo t('add_product'); ?></span>
                    </button>
                </div>

                <div id="createOrderError" style="color: #f44336; font-size: 13px; margin-top: 16px; padding: 12px; background: #ffebee; border-radius: 8px; border-left: 4px solid #f44336; display: none;"></div>
            </div>
            <div class="payment-modal-footer" style="display: flex; gap: 12px; padding: 20px 24px; background: #f5f5f5; border-top: 1px solid #e8e8e8;">
                <button id="cancelCreateOrderBtn" class="payment-modal-btn" style="flex: 1; background: #f5f5f5; color: #333; border: 2px solid #e0e0e0; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 500; cursor: pointer;" data-translate="cancel"><?php echo t('cancel'); ?></button>
                <button id="submitCreateOrderBtn" class="payment-modal-btn" style="flex: 1; background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color: #fff; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);" data-translate="create_order"><?php echo t('create_order'); ?></button>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="confirm-modal">
        <div class="confirm-modal-content">
            <div class="confirm-modal-header" id="confirmModalTitle"><?php echo t('confirm') ?: 'Confirm'; ?></div>
            <div class="confirm-modal-body" id="confirmModalMessage"></div>
            <div class="confirm-modal-footer">
                <button class="confirm-btn confirm-btn-cancel" id="confirmModalCancel"><?php echo t('cancel') ?: 'Cancel'; ?></button>
                <button class="confirm-btn confirm-btn-ok" id="confirmModalOk"><?php echo t('ok') ?: 'OK'; ?></button>
            </div>
        </div>
    </div>

    <!-- Cancel Order Reason Modal (same vibe as chat rejection modal) -->
    <div id="cancelReasonModal" class="payment-modal" style="display: none; align-items: center; justify-content: center;">
        <div class="payment-modal-content" style="width: 90%; max-width: 640px; min-width: 400px; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
            <div class="payment-modal-header" style="background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%); color: #fff; padding: 28px 32px; text-align: center; font-size: 22px; font-weight: 600; border-bottom: none;">
                <div id="cancelReasonModalTitle" data-translate="cancel_reason"><?php echo t('cancel_reason') ?: 'سبب الإلغاء'; ?></div>
            </div>
            <div class="cancel-reason-modal-body" style="padding: 32px 36px; background: #fafafa;">
                <p style="margin: 0 0 20px 0; color: #555; font-size: 16px; line-height: 1.6;" id="cancelReasonRequiredText" data-translate="cancel_reason_required"><?php echo t('cancel_reason_required') ?: 'الرجاء إدخال سبب إلغاء الطلب.'; ?></p>
                <div style="position: relative;">
                    <textarea
                        id="cancelReasonInput"
                        data-translate-placeholder="cancel_reason_placeholder"
                        placeholder="<?php echo t('cancel_reason_placeholder') ?: 'اكتب سبب الإلغاء...'; ?>"
                        maxlength="255"
                        rows="6"
                        style="width: 100%; padding: 20px; border: 2px solid #e0e0e0; border-radius: 12px; font-size: 16px; font-family: inherit; resize: vertical; min-height: 180px; transition: all 0.3s ease; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); line-height: 1.5;" autocomplete="off" autocorrect="off"></textarea>
                    <div style="position: absolute; bottom: 16px; right: 20px; pointer-events: none;">
                        <span id="cancelReasonCharCount" style="font-size: 13px; color: #999; background: rgba(255,255,255,0.9); padding: 6px 10px; border-radius: 12px;">0 / 255</span>
                    </div>
                </div>
                <div id="cancelReasonError" style="color: #f44336; font-size: 14px; margin-top: 16px; padding: 14px; background: #ffebee; border-radius: 8px; border-left: 4px solid #f44336; display: none;"></div>
            </div>
            <div class="payment-modal-footer" style="display: flex; gap: 16px; padding: 24px 36px; background: #fff; border-top: 1px solid #e8e8e8;">
                <button id="cancelCancelReasonBtn" class="payment-modal-btn" style="flex: 1; background: #f5f5f5; color: #333; border: 2px solid #e0e0e0; padding: 16px 20px; border-radius: 10px; font-size: 16px; font-weight: 500; transition: all 0.2s ease; cursor: pointer;" data-translate="cancel"><?php echo t('cancel'); ?></button>
                <button id="confirmCancelReasonBtn" class="payment-modal-btn" style="flex: 1; background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%); color: #fff; border: none; padding: 16px 20px; border-radius: 10px; font-size: 16px; font-weight: 600; transition: all 0.2s ease; cursor: pointer; box-shadow: 0 4px 12px rgba(244, 67, 54, 0.3);" data-translate="cancel_order"><?php echo t('cancel_order') ?: 'ملغي'; ?></button>
            </div>
        </div>
    </div>

    <!-- Delivery Driver Selection Modal -->
    <div id="deliveryDriversModal" class="payment-modal" style="display: none; align-items: center; justify-content: center;">
        <div class="payment-modal-content" style="width: 95%; max-width: 980px; border-radius: 16px; overflow: hidden;">
            <div class="payment-modal-header" style="background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%); color: #fff; padding: 20px; text-align: center; font-size: 20px; font-weight: 600; position: relative;">
                <span style="position: absolute; left: 20px; cursor: pointer; font-size: 24px;" id="closeDeliveryDriversModal">&times;</span>
                <div id="deliveryDriversModalTitle">تحديد السائقين</div>
            </div>
            <div style="padding: 20px 24px; background: #fff;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; margin-bottom: 14px;">
                    <input type="text" id="driverFilterName" placeholder="بحث بالاسم" style="padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px;">
                    <input type="text" id="driverFilterPhone" placeholder="بحث برقم الهاتف" style="padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px;">
                    <input type="text" id="driverFilterCarType" placeholder="بحث بنوع السيارة" style="padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px;">
                    <input type="text" id="driverFilterCarNumber" placeholder="بحث برقم السيارة" style="padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                    <label style="display:flex; align-items:center; gap:8px; margin:0;">
                        <input type="checkbox" id="selectAllDeliveryDrivers">
                        <span>تحديد الكل / إلغاء الكل</span>
                    </label>
                    <span id="selectedDriversCount" style="font-size:13px; color:#666;">0 محدد</span>
                </div>
                <div style="max-height: 380px; overflow: auto; border: 1px solid #e0e0e0; border-radius: 10px;">
                    <table style="width:100%; border-collapse: collapse;">
                        <thead style="position: sticky; top: 0; background: #f7f7f7;">
                            <tr>
                                <th style="padding:10px; border-bottom:1px solid #e0e0e0; width:60px;">#</th>
                                <th style="padding:10px; border-bottom:1px solid #e0e0e0;">الاسم</th>
                                <th style="padding:10px; border-bottom:1px solid #e0e0e0;">الهاتف</th>
                                <th style="padding:10px; border-bottom:1px solid #e0e0e0;">نوع السيارة</th>
                                <th style="padding:10px; border-bottom:1px solid #e0e0e0;">رقم السيارة</th>
                            </tr>
                        </thead>
                        <tbody id="deliveryDriversTableBody">
                            <tr><td colspan="5" style="text-align:center; padding:20px; color:#888;">جاري تحميل السائقين...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div id="deliveryDriversError" style="display:none; margin-top:12px; padding:10px; background:#ffebee; color:#c62828; border-radius:8px;"></div>
            </div>
            <div class="payment-modal-footer" style="display:flex; gap:12px; padding: 16px 24px; background:#fafafa; border-top:1px solid #e8e8e8;">
                <button id="cancelDeliveryDriversBtn" type="button" style="flex:1; background:#f5f5f5; border:1px solid #ddd; border-radius:8px; padding:12px;">إلغاء</button>
                <button id="confirmDeliveryDriversBtn" type="button" style="flex:1; background:linear-gradient(135deg, #1976d2 0%, #0d47a1 100%); color:#fff; border:none; border-radius:8px; padding:12px;">حفظ</button>
            </div>
        </div>
    </div>

    <!-- Manual Driver Assignment Modal -->
    <div id="manualAssignDriverModal" class="payment-modal" style="display: none; align-items: center; justify-content: center;">
        <div class="payment-modal-content" style="width: 92%; max-width: 760px; border-radius: 16px; overflow: hidden;">
            <div class="payment-modal-header" style="background: linear-gradient(135deg, #546e7a 0%, #37474f 100%); color: #fff; padding: 20px; text-align: center; font-size: 20px; font-weight: 600; position: relative;">
                <span style="position: absolute; left: 20px; cursor: pointer; font-size: 24px;" id="closeManualAssignDriverModal">&times;</span>
                <div id="manualAssignDriverModalTitle">تعيين السائق اليدوي</div>
            </div>
            <div style="padding: 20px 24px; background: #fff;">
                <label id="manualAssignDriverSelectLabel" for="manualAssignDriverSelect" style="display:block; margin-bottom:8px; font-weight:600; color:#333;">اختر السائق</label>
                <select id="manualAssignDriverSelect" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
                    <option value="">جاري تحميل السائقين...</option>
                </select>
                <div id="manualAssignDriverError" style="display:none; margin-top:12px; padding:10px; background:#ffebee; color:#c62828; border-radius:8px;"></div>
            </div>
            <div class="payment-modal-footer" style="display:flex; gap:12px; padding: 16px 24px; background:#fafafa; border-top:1px solid #e8e8e8;">
                <button id="cancelManualAssignDriverBtn" type="button" style="flex:1; background:#f5f5f5; border:1px solid #ddd; border-radius:8px; padding:12px;">إلغاء</button>
                <button id="confirmManualAssignDriverBtn" type="button" style="flex:1; background:linear-gradient(135deg, #546e7a 0%, #37474f 100%); color:#fff; border:none; border-radius:8px; padding:12px;">تعيين</button>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>

<!-- Material Icons CSS -->
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/material-design-icons/3.0.1/iconfont/material-icons.min.css'>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Leaflet for order location map picker -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

<style>
    .my-account-wrapper {
        min-height: 60vh;
        padding-bottom: 80px;
    }
    
    .myaccount-tab-menu {
        background: #fff;
        border-radius: 12px;
        padding: 20px 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .myaccount-tab-menu a {
        display: block;
        padding: 15px 20px;
        color: #333;
        text-decoration: none;
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }
    
    .myaccount-tab-menu a:last-child {
        border-bottom: none;
    }
    
    .myaccount-tab-menu a:hover,
    .myaccount-tab-menu a.active {
        background: #4caf50;
        color: #fff;
    }
    
    .myaccount-tab-menu a i {
        margin-right: 10px;
        width: 20px;
    }
    
    .myaccount-content {
        background: #fff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .category-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .category-table-header h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
        color: #333;
    }
    
    .add-category-btn {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .add-category-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
    }
    
    .table-container {
        overflow-x: auto;
        margin: 0 auto;
        padding: 0;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #dee2e6;
        max-width: 100%;
    }
    
    table.dataTable {
        width: 100% !important;
        margin: 0 auto !important;
        border-collapse: collapse !important;
        border-spacing: 0 !important;
        border: none !important;
    }
    
    table.dataTable thead th {
        border: none !important;
        border-bottom: 1px solid #dee2e6 !important;
        border-right: 1px solid #dee2e6 !important;
        background-color: #f8f9fa !important;
        padding: 12px 15px !important;
        text-align: center !important;
    }
    
    table.dataTable thead th:last-child {
        border-right: none !important;
    }
    
    table.dataTable tbody td {
        border: none !important;
        border-bottom: 1px solid #dee2e6 !important;
        border-right: 1px solid #dee2e6 !important;
        padding: 12px 15px !important;
        text-align: center !important;
    }
    
    table.dataTable tbody td:last-child {
        border-right: none !important;
    }
    
    table.dataTable tbody tr:last-child td {
        border-bottom: none !important;
    }
    
    table.dataTable tbody tr:hover {
        background-color: #f8f9fa !important;
    }
    
    /* Ensure table wrapper has no extra spacing */
    .dataTables_wrapper {
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin: 15px 0 !important;
        padding: 0 !important;
    }
    
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin: 15px 0 !important;
        padding: 0 !important;
    }
    
    .category-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-self: center;
    }
    
    .btn-view {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }
    
    .btn-view:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        opacity: 0.9;
    }
    
    /* Modal Styles */
    .view-modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.5);
    }
    
    .view-modal-content {
        background-color: #fefefe;
        margin: 1% auto;
        padding: 0;
        border: none;
        border-radius: 16px;
        width: 98%;
        max-width: 1400px;
        max-height: 98vh;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        animation: modalFadeIn 0.3s ease;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .view-modal-header {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        padding: 20px 30px;
        border-radius: 16px 16px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .view-modal-header h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
    }
    
    .view-modal-close {
        color: #fff;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        background: none;
        border: none;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
    }
    
    .view-modal-close:hover {
        background: rgba(255,255,255,0.2);
    }
    
    .view-modal-body {
        padding: 30px;
        overflow-y: auto;
        flex: 1;
        min-height: 0;
        max-height: none;
    }
    
    /* Only show scrollbar when absolutely necessary */
    .view-modal-body::-webkit-scrollbar {
        width: 8px;
    }
    
    .view-modal-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .view-modal-body::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }
    
    .view-modal-body::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    
    
    .view-modal-item {
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .view-modal-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .view-modal-label {
        font-weight: 600;
        color: #666;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .view-modal-value {
        color: #333;
        font-size: 16px;
    }
    
    .view-modal-image {
        max-width: 100%;
        max-height: 300px;
        border-radius: 8px;
        margin-top: 10px;
    }
    
    /* Row and Column Layout for Modal */
    .view-modal-body .row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -10px;
    }
    
    .view-modal-body .col-md-4,
    .view-modal-body .col-sm-6 {
        padding: 0 10px;
        margin-bottom: 20px;
    }
    
    @media (max-width: 768px) {
        .view-modal-body .col-md-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
    
    #changeOrderStatusBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(76, 175, 80, 0.4);
    }
    
    #changeOrderStatusBtn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* Ensure delivery-driver checkboxes stay visible */
    #deliveryDriversModal input[type="checkbox"],
    #deliveryDriversModal .delivery-driver-checkbox,
    #deliveryDriversModal #selectAllDeliveryDrivers {
        appearance: checkbox !important;
        -webkit-appearance: checkbox !important;
        opacity: 1 !important;
        display: inline-block !important;
        width: 18px !important;
        height: 18px !important;
        cursor: pointer;
        vertical-align: middle;
    }
    
    /* Cancel order button - outline danger with Bootstrap-style hover */
    #cancelOrderBtn:hover,
    #cancelOrderBtn:focus {
        background-color: #dc3545 !important;
        color: #fff !important;
        border-color: #dc3545 !important;
    }
    
    /* Cancel Reason Modal (same vibe as chat rejection modal) */
    #cancelReasonModal.payment-modal {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 10500;
        align-items: center;
        justify-content: center;
    }
    #cancelReasonModal.payment-modal[style*="display: flex"],
    #cancelReasonModal.payment-modal.show {
        display: flex !important;
    }
    #cancelReasonInput:focus {
        outline: none;
        border-color: #f44336 !important;
        box-shadow: 0 0 0 3px rgba(244, 67, 54, 0.1) !important;
    }
    #cancelCancelReasonBtn:hover {
        background: #eeeeee !important;
        transform: translateY(-1px);
    }
    #confirmCancelReasonBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(244, 67, 54, 0.4) !important;
    }
    #confirmCancelReasonBtn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }
    
    .view-attachment-btn:hover {
        background: #ce93d8 !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(225, 190, 231, 0.4);
    }
    
    /* Image thumbnail styles for attachments */
    .view-attachment-btn img,
    img.view-attachment-btn {
        transition: all 0.3s ease;
    }
    
    img.view-attachment-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(225, 190, 231, 0.5);
        border-color: #ce93d8 !important;
    }
    
    .attachment-preview-image {
        max-width: 100%;
        max-height: 70vh;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .attachment-download-link {
        display: inline-block;
        padding: 12px 24px;
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 500;
        margin-top: 20px;
        transition: all 0.3s ease;
    }
    
    .attachment-download-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
    }
    
    /* RTL Support */
    html[dir="rtl"] .myaccount-tab-menu a i {
        margin-right: 0;
        margin-left: 10px;
    }
    
    html[dir="rtl"] .category-table-header {
        flex-direction: row-reverse;
    }
    
    html[dir="rtl"] .add-category-btn {
        flex-direction: row-reverse;
    }
    
    /* Create Order Modal Styles */
    .payment-modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.5);
    }
    
    .payment-modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 0;
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        animation: modalFadeIn 0.3s ease;
    }
    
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
    
    .product-field select,
    .product-field input,
    .product-field textarea {
        width: 100%; 
        padding: 10px; 
        border: 1px solid #e0e0e0; 
        border-radius: 8px; 
        font-size: 14px;
    }
    
    .product-field textarea {
        resize: vertical;
        min-height: 80px;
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
    }
    
    .attachment-btn:hover {
        background: #ce93d8;
    }
    
    .attachment-status {
        color: #999;
        font-size: 13px;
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
    
    /* Hide placeholder text for date inputs */
    input[type="date"]::placeholder,
    input[type="date"]::-webkit-input-placeholder,
    input[type="date"]::-moz-placeholder,
    input[type="date"]:-ms-input-placeholder {
        color: transparent;
    }
    
    /* Hide browser default calendar icon for date input */
    #orderDate::-webkit-calendar-picker-indicator {
        display: none;
        opacity: 0;
        width: 0;
        height: 0;
        position: absolute;
        pointer-events: none;
    }
    
    /* For Firefox */
    #orderDate::-moz-calendar-picker-indicator {
        display: none;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }
    
    
    input[type="date"]:invalid::-webkit-datetime-edit {
        color: transparent;
    }
    
    input[type="date"]:focus::-webkit-datetime-edit {
        color: inherit;
    }
    
    /* Filters Section Collapsible Styles */
    .filters-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        cursor: pointer;
        user-select: none;
    }
    
    .filters-header h4 {
        margin: 0;
        flex: 1;
    }
    
    .filters-toggle-btn {
        background: #e8f5e9;
        color: #388e3c;
        border: none;
        border-radius: 6px;
        padding: 8px 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .filters-toggle-btn:hover {
        background: #c8e6c9;
    }
    
    .filters-toggle-btn i {
        font-size: 14px;
        transition: transform 0.3s ease;
    }
    
    .filters-toggle-btn.collapsed i {
        transform: rotate(180deg);
    }
    
    .filters-body {
        overflow: hidden;
        transition: max-height 0.3s ease, opacity 0.3s ease;
        max-height: 2000px;
        opacity: 1;
    }
    
    .filters-body.collapsed {
        max-height: 0;
        opacity: 0;
        margin-bottom: 0;
    }
    
    /* RTL Support for filters */
    html[dir="rtl"] .filters-header {
        flex-direction: row-reverse;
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
    
    /* Confirmation Modal Styles */
    .confirm-modal {
        display: none;
        position: fixed;
        z-index: 10002;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.5);
    }
    
    .confirm-modal-content {
        background-color: #fff;
        margin: 15% auto;
        padding: 0;
        border: none;
        border-radius: 16px;
        max-width: 400px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        animation: modalFadeIn 0.3s ease;
    }
    
    .confirm-modal-header {
        background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
        color: #fff;
        padding: 20px;
        border-radius: 16px 16px 0 0;
        text-align: center;
        font-size: 18px;
        font-weight: 600;
    }
    
    .confirm-modal-body {
        padding: 24px;
        text-align: center;
        font-size: 15px;
        color: #333;
    }
    
    .confirm-modal-footer {
        display: flex;
        gap: 12px;
        padding: 20px 24px;
        background: #f5f5f5;
        border-top: 1px solid #e8e8e8;
        border-radius: 0 0 16px 16px;
    }
    
    .confirm-btn {
        flex: 1;
        padding: 12px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
    }
    
    .confirm-btn-cancel {
        background: #f5f5f5;
        color: #333;
        border: 2px solid #e0e0e0;
    }
    
    .confirm-btn-cancel:hover {
        background: #e8e8e8;
    }
    
    .confirm-btn-ok {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
    }
    
    .confirm-btn-ok:hover {
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
    }
    
    /* DataTables Buttons Styling - Modern Design */
    .dt-buttons {
        margin-bottom: 20px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
        width: 25%; /* col-3 equivalent */
        max-width: 25%;
    }
    
    @media (max-width: 768px) {
        .dt-buttons {
            width: 100%;
            max-width: 100%;
        }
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
        position: relative;
        overflow: hidden;
    }
    
    .dt-buttons .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .dt-buttons .btn:hover::before {
        left: 100%;
    }
    
    .dt-buttons .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    
    .dt-buttons .btn:active {
        transform: translateY(0);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }
    
    .dt-buttons .btn i {
        font-size: 13px;
    }
    
    /* Copy Button - Gray with gradient */
    .dt-buttons .btn-outline-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        color: #fff;
    }
    
    .dt-buttons .btn-outline-secondary:hover {
        background: linear-gradient(135deg, #5a6268 0%, #495057 100%);
        color: #fff;
    }
    
    /* Excel Button - Green with gradient */
    .dt-buttons .btn-outline-success {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: #fff;
    }
    
    .dt-buttons .btn-outline-success:hover {
        background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%);
        color: #fff;
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4);
    }
    
    /* Print Button - Blue with gradient */
    .dt-buttons .btn-outline-primary {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
        color: #fff;
    }
    
    .dt-buttons .btn-outline-primary:hover {
        background: linear-gradient(135deg, #1976D2 0%, #1565C0 100%);
        color: #fff;
        box-shadow: 0 4px 12px rgba(33, 150, 243, 0.4);
    }
    
    /* RTL Support for Buttons */
    html[dir="rtl"] .dt-buttons {
        flex-direction: row-reverse;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .dt-buttons {
            gap: 6px;
            width: 100%;
            max-width: 100%;
        }
        
        .dt-buttons .btn {
            padding: 5px 10px;
            font-size: 11px;
        }
        
        .dt-buttons .btn i {
            font-size: 12px;
        }
    }
    
    /* Table Footer Total Styling - Modern Design */
    table.dataTable tfoot {
        background: #f8f9fa;
    }
    
    table.dataTable tfoot td {
        font-weight: 600;
        font-size: 16px;
        padding: 15px !important;
        color: #000 !important;
    }
    
    table.dataTable tfoot td[colspan]:not([id*="_total"]) {
        background-color: #f8f9fa !important;
        border-top: 2px solid #4caf50 !important;
        border-bottom: none !important;
        border-left: 1px solid #dee2e6 !important;
        border-right: 1px solid #dee2e6 !important;
        text-align: right !important;
        color: #000 !important;
    }
    
    table.dataTable tfoot td[id*="_total"] {
        background-color: #f8f9fa !important;
        border-top: 2px solid #4caf50 !important;
        border-bottom: none !important;
        border-left: 1px solid #dee2e6 !important;
        border-right: 1px solid #dee2e6 !important;
        font-weight: 700;
        font-size: 16px;
        text-align: center !important;
        color: #000 !important;
    }
    
    table.dataTable tfoot td:last-child:not([id*="_total"]) {
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
    }
    
    table.dataTable tfoot td strong {
        color: #000 !important;
        font-size: 16px;
    }
    
    /* RTL Support for Footer */
    html[dir="rtl"] table.dataTable tfoot td[colspan]:not([id*="_total"]) {
        text-align: left !important;
    }
    
    html[dir="rtl"] table.dataTable tfoot td[id*="_total"] {
        text-align: center !important;
    }
    
    /* Print: RTL for Arabic, LTR for English + show total footer */
    @media print {
        body.orders-print-rtl,
        body.orders-print-rtl table {
            direction: rtl !important;
            text-align: right !important;
        }
        body.orders-print-rtl table th,
        body.orders-print-rtl table td {
            text-align: right !important;
        }
        body.orders-print-rtl table thead th:first-child {
            text-align: right !important;
        }
        table.orders-print-table tfoot td {
            font-weight: 700 !important;
            border-top: 2px solid #333 !important;
            padding: 10px !important;
            background: #f5f5f5 !important;
        }
    }
</style>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<!-- DataTables Buttons JS -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAO3b4WrG-2FolonlpDqo1YNk2a2Xml1VA&libraries=places&language=ar&region=JO"></script>

<script>
(function($) {
    'use strict';
    
    // Get API base path from PHP
    const API_BASE = "<?php echo API_BASE; ?>";
    const IMG_BASE = "<?php echo IMG; ?>";
    const ROOT_BASE = "<?php echo Root; ?>";
    
    // Verify API_BASE is defined
    if (!API_BASE || API_BASE === '') {
        console.error('API_BASE is not defined!');
    }
    
    // Store DataTable instances
    const dataTableInstances = {};
    // Auto-refresh orders every minute (interval id for cleanup)
    var ordersAutoRefreshIntervalId = null;
    var allDeliveryDrivers = [];
    var filteredDeliveryDrivers = [];
    var deliverySelectionContext = null;
    var allManualAssignDrivers = [];
    var manualAssignContext = null;
    
    
    // Check user access
    function checkUserAccess() {
        var userDataStr = localStorage.getItem('user_data');
        if (!userDataStr) {
            window.location.href = 'login.php';
            return false;
        }
        
        var userData = JSON.parse(userDataStr);
        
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
        
        if (userData.user_type_id != 1 && userData.user_type_id != 2) {
            window.location.href = 'index.php';
            return false;
        }
        
        return userData;
    }
    
    // Get current language
    function getCurrentLang() {
        if (window.TranslationSystem && typeof window.TranslationSystem.getCurrentLang === 'function') {
            return window.TranslationSystem.getCurrentLang();
        }
        return localStorage.getItem('language') || 'en';
    }
    
    // Get translation
    function getTranslation(key) {
        var currentLang = getCurrentLang();
        if (window.TranslationSystem && typeof window.TranslationSystem.translate === 'function') {
            var translated = window.TranslationSystem.translate(key);
            if ((translated === key || !translated) && key === 'order_date') {
                return currentLang === 'ar' ? 'تاريخ استلام الطلب' : 'Order receipt date';
            }
            // If translation returns the same key (meaning not found), format it nicely
            if (translated === key && key.indexOf('_') !== -1) {
                // Replace underscores with spaces and capitalize first letter of each word
                return key.split('_').map(function(word) {
                    return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
                }).join(' ');
            }
            return translated;
        }
        if (key === 'order_date') {
            return currentLang === 'ar' ? 'تاريخ استلام الطلب' : 'Order receipt date';
        }
        // Fallback: format the key nicely
        if (key.indexOf('_') !== -1) {
            return key.split('_').map(function(word) {
                return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
            }).join(' ');
        }
        return key;
    }
    
    // Modern Toast Notification Function
    function showToast(message, type, title) {
        type = type || 'success'; // success, error, warning, info
        if (!title) {
            // Get translated titles based on type
            if (type === 'success') {
                title = getTranslation('success') || getTranslation('success_message') || 'Success';
            } else if (type === 'error') {
                title = getTranslation('error') || getTranslation('error_message') || 'Error';
            } else if (type === 'warning') {
                title = getTranslation('warning') || getTranslation('warning_message') || 'Warning';
            } else {
                title = getTranslation('info') || getTranslation('info_message') || 'Info';
            }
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
    
    // Modern Confirmation Dialog Function
    function showConfirm(message, title, onConfirm, onCancel) {
        title = title || getTranslation('confirm') || 'Confirm';
        message = message || getTranslation('are_you_sure') || 'Are you sure?';
        
        $('#confirmModalTitle').text(title);
        $('#confirmModalMessage').text(message);
        $('#confirmModal').show();
        
        // Remove previous handlers
        $('#confirmModalOk').off('click');
        $('#confirmModalCancel').off('click');
        $('#confirmModal').off('click');
        
        // OK button handler
        $('#confirmModalOk').on('click', function(e) {
            e.stopPropagation();
            $('#confirmModal').hide();
            if (typeof onConfirm === 'function') {
                onConfirm();
            }
        });
        
        // Cancel button handler
        $('#confirmModalCancel').on('click', function(e) {
            e.stopPropagation();
            $('#confirmModal').hide();
            if (typeof onCancel === 'function') {
                onCancel();
            }
        });
        
        // Close on background click
        $('#confirmModal').on('click', function(e) {
            if (e.target === this) {
                $('#confirmModal').hide();
                if (typeof onCancel === 'function') {
                    onCancel();
                }
            }
        });
    }
    
    // Helper function to get darker shade of a color for gradient
    function getDarkerColor(hexColor) {
        // Remove # if present
        hexColor = hexColor.replace('#', '');
        
        // Convert to RGB
        var r = parseInt(hexColor.substr(0, 2), 16);
        var g = parseInt(hexColor.substr(2, 2), 16);
        var b = parseInt(hexColor.substr(4, 2), 16);
        
        // Darken by 20%
        r = Math.max(0, Math.floor(r * 0.8));
        g = Math.max(0, Math.floor(g * 0.8));
        b = Math.max(0, Math.floor(b * 0.8));
        
        // Convert back to hex
        var darkerHex = '#' + r.toString(16).padStart(2, '0') + g.toString(16).padStart(2, '0') + b.toString(16).padStart(2, '0');
        return darkerHex;
    }

    // Normalize order status display by status_id (prevents wrong labels across roles/views)
    function getLocalizedOrderStatusName(orderOrRow) {
        var lang = getCurrentLang();
        var isArabic = (lang === 'ar') || (document.documentElement.getAttribute('dir') === 'rtl');
        var statusId = parseInt(orderOrRow && orderOrRow.status_id, 10);
        if (statusId === 8) return isArabic ? 'تم الحجز' : 'Booked';
        if (statusId === 9) return isArabic ? 'جاري التوصيل داخلي' : 'In Delivery Internal';
        if (statusId === 10) return isArabic ? 'جاري التوصيل خارجي' : 'In Delivery External';
        if (statusId === 3) return isArabic ? 'جاري التوصيل' : 'In Delivery';
        if (statusId === 4) return isArabic ? 'تم الاستلام' : 'Delivered';
        if (statusId === 5) return isArabic ? 'ملغي' : 'Cancelled';
        if (statusId === 7) return isArabic ? 'مرفوض' : 'Rejected';
        if (statusId === 6) return isArabic ? 'معلق' : 'Pending';
        if (statusId === 2) return isArabic ? 'جاهز' : 'Ready';
        if (statusId === 1) return isArabic ? 'جاري العمل' : 'In Progress';
        return (orderOrRow && orderOrRow.status_name) || getTranslation('pending') || (isArabic ? 'قيد الانتظار' : 'Pending');
    }
    
    // Update button text based on translation
    function updateButtonText($button, translationKey) {
        if ($button && $button.length) {
            var $span = $button.find('span');
            if ($span.length) {
                $span.text(getTranslation(translationKey));
            } else {
                // If no span, update button text directly (preserving icon)
                var $icon = $button.find('i');
                var iconHtml = $icon.length ? $icon[0].outerHTML + ' ' : '';
                $button.html(iconHtml + getTranslation(translationKey));
            }
        }
    }
    
    // Update all dynamic buttons when language changes
    function updateDynamicButtons() {
        // Update add buttons
        $('.add-category-btn[data-translate-btn="add"]').each(function() {
            updateButtonText($(this), 'add');
        });
        
        // Update view buttons
        $('.btn-view[data-translate-btn="view"]').each(function() {
            var $span = $(this).find('.view-btn-text');
            if ($span.length) {
                $span.text(getTranslation('view'));
            } else {
                var $icon = $(this).find('i');
                var iconHtml = $icon.length ? $icon[0].outerHTML + ' ' : '';
                $(this).html(iconHtml + getTranslation('view'));
            }
        });
        
        // Update print order buttons (so they translate when switching lang)
        $('.btn-print-pdf[data-translate-btn="print"]').each(function() {
            var $span = $(this).find('.print-btn-text');
            var isArabic = (getCurrentLang() === 'ar') || (document.documentElement.getAttribute('dir') === 'rtl');
            var label = getTranslation('print_order');
            if (isArabic) {
                if (!label || label === 'print_order' || label === 'Print Order') label = 'طباعة الطلب';
            } else {
                if (!label || label === 'print_order') label = 'Print Order';
            }
            if ($span.length) {
                $span.text(label);
            } else {
                var $icon = $(this).find('i');
                var iconHtml = $icon.length ? $icon[0].outerHTML + ' ' : '';
                $(this).html(iconHtml + label);
            }
        });
        
        // Update DataTable column headers
        $.each(dataTableInstances, function(tableId, dataTable) {
            if (dataTable && dataTable.columns) {
                try {
                    var colCount = dataTable.columns().count()[0];
                    if (colCount >= 10) {
                        // Update all column headers: Order Number, Order Date, Client Name, Phone Number, Address, Products, Order Status, Driver, Total, Actions
                        if (dataTable.column(0).header()) {
                            dataTable.column(0).header().textContent = getTranslation('order_number');
                        }
                        if (dataTable.column(1).header()) {
                            dataTable.column(1).header().textContent = getTranslation('order_date');
                        }
                        if (dataTable.column(2).header()) {
                            dataTable.column(2).header().textContent = getTranslation('customer') || 'Client Name';
                        }
                        if (dataTable.column(3).header()) {
                            dataTable.column(3).header().textContent = getTranslation('phone_number');
                        }
                        if (dataTable.column(4).header()) {
                            dataTable.column(4).header().textContent = getTranslation('address');
                        }
                        if (dataTable.column(5).header()) {
                            dataTable.column(5).header().textContent = getTranslation('products') || getTranslation('product_name') || 'Products';
                        }
                        if (dataTable.column(6).header()) {
                            dataTable.column(6).header().textContent = getTranslation('order_status');
                        }
                        if (dataTable.column(7).header()) {
                            dataTable.column(7).header().textContent = getTranslation('driver') || (getCurrentLang() === 'ar' ? 'السائق' : 'Driver');
                        }
                        if (dataTable.column(8).header()) {
                            dataTable.column(8).header().textContent = getTranslation('total');
                        }
                        if (dataTable.column(9).header()) {
                            dataTable.column(9).header().textContent = getTranslation('actions') || 'Actions';
                        }
                    }
                    // Re-draw to update button texts
                    dataTable.draw(false);
                } catch(e) {
                    console.error('Error updating DataTable headers:', e);
                }
            }
        });
    }
    
    // Flag to prevent concurrent fetchCategories calls
    var isFetchingCategories = false;
    
    // Fetch categories
    function fetchCategories() {
        // Prevent concurrent calls (like chat.php prevents concurrent message checks)
        if (isFetchingCategories) {
            return;
        }
        
        isFetchingCategories = true;
        var userData = checkUserAccess();
        if (!userData) {
            // Hide loading if user access check fails
            $('#initialLoadingContent').hide();
            isFetchingCategories = false;
            return;
        }
        var formData = new FormData();
        formData.append('parent_id', 0); // Get only top-level categories (parent_id is null)
        
        // Set a timeout to ensure loading doesn't hang forever
        var timeoutId = setTimeout(function() {
            isFetchingCategories = false; // Reset flag on timeout
            $('#initialLoadingContent').hide();
            showErrorMessage(getTranslation('error_loading_categories') || 'Error loading categories. Please refresh the page.');
        }, 30000); // 30 second timeout
        
        $.ajax({
            url: API_BASE + 'category_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            timeout: 30000, // 30 second timeout
            success: function(response) {
                clearTimeout(timeoutId);
                isFetchingCategories = false; // Reset flag on success
                
                if (response.status === 'success' && response.data) {
                    var categories = response.data;
                    
                    // Filter categories based on user type
                    if (userData.user_type_id == 2) {
                        // User type 2: only show categories matching job_id
                        categories = categories.filter(function(cat) {
                            return cat.id == userData.job_id;
                        });
                    }
                    // User type 1: show all categories (no filtering)
                    
                    if (categories.length === 0) {
                        showNoCategoriesMessage();
                        return;
                    }
                    
                    renderCategoryTabs(categories);
                    renderCategoryContent(categories);
                    // Hide initial loading content after content is rendered
                    $('#initialLoadingContent').hide();
                } else {
                    showErrorMessage(getTranslation('failed_load_categories'));
                }
            },
            error: function(xhr, status, error) {
                clearTimeout(timeoutId);
                isFetchingCategories = false; // Reset flag on error
                $('#initialLoadingContent').hide();
                var errorMsg = getTranslation('error_loading_categories') || 'Error loading categories. Please try again.';
                if (status === 'timeout') {
                    errorMsg = 'Request timeout. Please check your connection and try again.';
                } else if (status === 'error' && xhr.status === 0) {
                    errorMsg = 'Network error. Please check your connection.';
                }
                showErrorMessage(errorMsg);
            }
        });
    }
    
    // Save active tab to localStorage
    function saveActiveTab(categoryId) {
        try {
            localStorage.setItem('myAccountActiveTab', categoryId);
        } catch(e) {
            console.error('Error saving active tab:', e);
        }
    }
    
    // Get saved active tab from localStorage
    function getSavedActiveTab() {
        try {
            var userData = checkUserAccess();
            var userTypeId = userData ? parseInt(userData.user_type_id) : null;
            var savedTab = localStorage.getItem('myAccountActiveTab');
            
            // If user is employee (user_type_id = 2) and saved tab is "all", return null to select first category
            if (userTypeId === 2 && savedTab === 'all') {
                return null;
            }
            
            return savedTab || (userTypeId === 1 ? 'all' : null);
        } catch(e) {
            console.error('Error getting saved active tab:', e);
            var userData = checkUserAccess();
            var userTypeId = userData ? parseInt(userData.user_type_id) : null;
            return userTypeId === 1 ? 'all' : null;
        }
    }
    
    // Render category tabs
    function renderCategoryTabs(categories) {
        var $tabMenu = $('#categoryTabs');
        $tabMenu.empty();
        
        if (categories.length === 0) {
            $tabMenu.html('<p style="padding: 20px; text-align: center; color: #666;">' + getTranslation('no_categories') + '</p>');
            return;
        }
        
        // Get user type to check if "All" tab should be shown
        var userData = checkUserAccess();
        var userTypeId = userData ? parseInt(userData.user_type_id) : null;
        
        // Get saved active tab
        var savedTabId = getSavedActiveTab();
        var activeTabId = savedTabId;
        
        // Validate saved tab exists
        if (savedTabId !== 'all') {
            var categoryExists = categories.some(function(cat) {
                return cat.id == savedTabId;
            });
            if (!categoryExists) {
                // If "All" tab is not available (user_type_id = 2), select first category
                if (userTypeId === 2 && categories.length > 0) {
                    activeTabId = categories[0].id;
                } else if (userTypeId === 1) {
                    activeTabId = 'all';
                }
            }
        } else if (userTypeId === 2) {
            // If saved tab is "all" but user is employee, select first category
            if (categories.length > 0) {
                activeTabId = categories[0].id;
            }
        }
        
        // Add "All" tab first - only for admin (user_type_id = 1)
        if (userTypeId === 1) {
            var allLabel = getTranslation('all') || 'الكل';
            var isAllActive = (activeTabId === 'all');
            var $allTab = $('<a>')
                .attr('href', '#category-all')
                .addClass(isAllActive ? 'active' : '')
                .attr('data-bs-toggle', 'tab')
                .attr('role', 'tab')
                .attr('data-category-id', 'all')
                .html('<i class="fa fa-list"></i> ' + allLabel);
            $tabMenu.append($allTab);
        }
        
        categories.forEach(function(category, index) {
            var isActive = (activeTabId == category.id);
            var categoryName = getCategoryName(category);
            var categoryIcon = getCategoryIcon(category);
            var tabId = 'category-' + category.id;
            
            var $tab = $('<a>')
                .attr('href', '#' + tabId)
                .addClass(isActive ? 'active' : '')
                .attr('data-bs-toggle', 'tab')
                .attr('role', 'tab')
                .attr('data-category-id', category.id)
                .html('<i class="fa ' + categoryIcon + '"></i> ' + categoryName);
            
            $tabMenu.append($tab);
        });
    }
    
    // Get category name based on language
    function getCategoryName(category) {
        var lang = getCurrentLang();
        if (lang === 'ar' && category.name_ar) {
            return category.name_ar;
        }
        return category.name || category.name_en || 'Category';
    }
    
    // Get icon for category based on name
    function getCategoryIcon(category) {
        var lang = getCurrentLang();
        var categoryName = '';
        
        if (lang === 'ar' && category.name_ar) {
            categoryName = category.name_ar.toLowerCase();
        } else {
            categoryName = (category.name || category.name_en || '').toLowerCase();
        }
        
        // Map category names to icons (check both Arabic and English)
        // البلالين / Balloons
        if (categoryName.includes('بالون') || categoryName.includes('balloon') || category.id == 1) {
            return 'fa-birthday-cake'; // Balloon/Birthday icon
        }
        // الورد / Flowers
        else if (categoryName.includes('ورد') || categoryName.includes('flower') || category.id == 6) {
            return 'fa-leaf'; // Flower/Leaf icon
        }
        // الحفلات / Events/Parties
        else if (categoryName.includes('حفل') || categoryName.includes('party') || categoryName.includes('event') || category.id == 2) {
            return 'fa-calendar-check-o'; // Event/Calendar icon
        }
        // الاطفال / Children/Kids
        else if (categoryName.includes('طفل') || categoryName.includes('baby') || categoryName.includes('kid') || categoryName.includes('children') || category.id == 5) {
            return 'fa-child'; // Child icon
        }
        // المزارع / Farms
        else if (categoryName.includes('مزرع') || categoryName.includes('farm') || category.id == 3) {
            return 'fa-tree'; // Farm/Tree icon
        }
        // الطباعة / Printing
        else if (categoryName.includes('طباع') || categoryName.includes('print') || category.id == 4) {
            return 'fa-print'; // Print icon
        }
        else {
            return 'fa-folder'; // Default folder icon
        }
    }
    
    // Render category content
    function renderCategoryContent(categories) {
        var $content = $('#myaccountContent');
        
        // Get user data first
        var userData = checkUserAccess();
        var userTypeId = userData ? parseInt(userData.user_type_id) : null;
        
        // Prevent re-rendering if content already exists and categories haven't changed
        if ($content.children().length > 0) {
            // Check if we're just refreshing due to language change - don't recreate everything
            var existingCategoryIds = [];
            $content.find('[data-category-id]').each(function() {
                var catId = $(this).attr('data-category-id');
                if (catId && existingCategoryIds.indexOf(catId) === -1) {
                    existingCategoryIds.push(catId);
                }
            });
            
            // If categories match, just update translations, don't recreate
            var newCategoryIds = categories.map(function(cat) { return String(cat.id); });
            if (categories.length > 0 && userTypeId === 1) {
                newCategoryIds.push('all');
            }
            
            var categoriesMatch = existingCategoryIds.length === newCategoryIds.length &&
                existingCategoryIds.every(function(id) { return newCategoryIds.indexOf(id) !== -1; });
            
            if (categoriesMatch) {
                // Categories match - just update text, don't recreate
                return;
            }
        }
        
        $content.empty();
        // Reset filter options loaded flags when recreating content
        filterOptionsLoaded = {};
        
        // Hide initial loading content
        $('#initialLoadingContent').hide();
        
        if (categories.length === 0) {
            $content.html('<div class="myaccount-content"><p>' + getTranslation('no_categories') + '</p></div>');
            return;
        }
        
        // Get saved active tab
        var savedTabId = getSavedActiveTab();
        var activeTabId = savedTabId;
        
            // Validate saved tab exists
            if (savedTabId !== 'all') {
                var categoryExists = categories.some(function(cat) {
                    return cat.id == savedTabId;
                });
                if (!categoryExists) {
                    // If "All" tab is not available (user_type_id = 2), select first category
                    if (userTypeId === 2 && categories.length > 0) {
                        activeTabId = categories[0].id;
                    } else if (userTypeId === 1) {
                        activeTabId = 'all';
                    }
                }
            } else if (userTypeId === 2) {
                // If saved tab is "all" but user is employee, select first category
                if (categories.length > 0) {
                    activeTabId = categories[0].id;
                }
            }
            
            // Add "All" tab content first - only for admin (user_type_id = 1)
            if (userTypeId === 1) {
            var allLabel = getTranslation('all') || 'الكل';
            var isAllActive = (activeTabId === 'all');
            var $allTabPane = $('<div>')
                .addClass('tab-pane fade ' + (isAllActive ? 'show active' : ''))
                .attr('id', 'category-all')
                .attr('role', 'tabpanel')
                .attr('data-category-id', 'all');
            
            var $allContentDiv = $('<div>').addClass('myaccount-content');
            
            // Header with title (no add button for "All")
            var $allHeader = $('<div>').addClass('category-table-header');
            $allHeader.append($('<h3>').text(allLabel));
            $allContentDiv.append($allHeader);
            
            // Filters Section for "All"
            var $allFiltersSection = createFiltersSection('all');
            $allContentDiv.append($allFiltersSection);
            
            // Table container for "All"
            var $allTableContainer = $('<div>').addClass('table-container');
            var $allTable = $('<table>')
                .addClass('table table-striped table-bordered')
                .attr('id', 'categoryTable-all')
                .css('width', '100%');
            
            $allTableContainer.append($allTable);
            $allContentDiv.append($allTableContainer);
            
            $allTabPane.append($allContentDiv);
            $content.append($allTabPane);
            
            // Initialize DataTable for "All"
            initializeDataTable({id: 'all', name: allLabel, name_ar: allLabel});
        }
        
        categories.forEach(function(category, index) {
            var isActive = (activeTabId == category.id);
            var tabId = 'category-' + category.id;
            var categoryName = getCategoryName(category);
            
            var $tabPane = $('<div>')
                .addClass('tab-pane fade ' + (isActive ? 'show active' : ''))
                .attr('id', tabId)
                .attr('role', 'tabpanel')
                .attr('data-category-id', category.id);
            
            var $contentDiv = $('<div>').addClass('myaccount-content');
            
            // Header with title and add button
            var $header = $('<div>').addClass('category-table-header');
            $header.append($('<h3>').text(categoryName));
            
            var $addBtn = $('<button>')
                .addClass('add-category-btn')
                .attr('data-category-id', category.id)
                .attr('data-translate-btn', 'add')
                .html('<i class="fa fa-plus"></i> <span>' + getTranslation('add') + '</span>')
                .on('click', function() {
                    handleAddCategory(category.id);
                });
            
            // Update button text when language changes
            updateButtonText($addBtn, 'add');
            
            $header.append($addBtn);
            $contentDiv.append($header);
            
            // Filters Section
            var $filtersSection = createFiltersSection(category.id);
            $contentDiv.append($filtersSection);
            
            // Table container
            var $tableContainer = $('<div>').addClass('table-container');
            var $table = $('<table>')
                .addClass('table table-striped table-bordered')
                .attr('id', 'categoryTable-' + category.id)
                .css('width', '100%');
            
            $tableContainer.append($table);
            $contentDiv.append($tableContainer);
            
            $tabPane.append($contentDiv);
            $content.append($tabPane);
        });
        
        // Initialize DataTables for each category
        categories.forEach(function(category) {
            initializeDataTable(category);
        });
        
        // Activate saved tab after a short delay to ensure DOM is ready
        setTimeout(function() {
            var savedTabId = getSavedActiveTab();
            var tabSelector = savedTabId === 'all' ? '#category-all' : '#category-' + savedTabId;
            var $savedTab = $('a[href="' + tabSelector + '"]');
            
            if ($savedTab.length) {
                // Trigger tab click to activate it
                $savedTab.tab('show');
            }
        }, 100);
        
        // Update page title when tab changes and save active tab
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
            var categoryId = $(e.target).attr('data-category-id');
            var previousCategoryId = $(e.relatedTarget).attr('data-category-id');
            
            // Save active tab
            saveActiveTab(categoryId);
            
            if (categoryId === 'all') {
                var allLabel = getTranslation('all') || 'الكل';
                updatePageTitle({id: 'all', name: allLabel, name_ar: allLabel});
            } else {
                var category = categories.find(function(cat) {
                    return cat.id == categoryId;
                });
                if (category) {
                    updatePageTitle(category);
                }
            }
        });
        
        // Set initial page title based on saved tab
        var savedTabId = getSavedActiveTab();
        if (savedTabId === 'all') {
            var allLabel = getTranslation('all') || 'الكل';
            updatePageTitle({id: 'all', name: allLabel, name_ar: allLabel});
        } else {
            var category = categories.find(function(cat) {
                return cat.id == savedTabId;
            });
            if (category) {
                updatePageTitle(category);
            } else {
                var allLabel = getTranslation('all') || 'الكل';
                updatePageTitle({id: 'all', name: allLabel, name_ar: allLabel});
            }
        }
        
        // Auto-refresh orders section every minute
        if (ordersAutoRefreshIntervalId) {
            clearInterval(ordersAutoRefreshIntervalId);
        }
        ordersAutoRefreshIntervalId = setInterval(function() {
            var $activePane = $('#myaccountContent .tab-pane.show.active');
            if ($activePane.length) {
                var categoryId = $activePane.attr('data-category-id');
                if (categoryId && dataTableInstances['categoryTable-' + categoryId]) {
                    applyFilters(categoryId);
                }
            }
        }, 60000); // 60 seconds
    }
    
    // Create filters section
    function createFiltersSection(categoryId) {
        var isArabicUi = (getCurrentLang() === 'ar') || (document.documentElement.getAttribute('dir') === 'rtl');
        var $filtersDiv = $('<div>').addClass('filters-section').attr('data-category-id', categoryId);
        $filtersDiv.css({
            'background': '#f8f9fa',
            'padding': '20px',
            'border-radius': '12px',
            'margin-bottom': '20px',
            'border': '1px solid #e0e0e0'
        });
        
        // Header with combined title + toggle button (acts as title and button)
        var $filtersHeader = $('<div>').addClass('filters-header');
        var filtersLabel = getTranslation('filters') || 'Filters';
        var $toggleBtn = $('<button>')
            .addClass('filters-toggle-btn collapsed')
            .attr('type', 'button')
            .html(
                '<span class="filters-label-text">' + filtersLabel + '</span>' +
                ' <i class="fa fa-chevron-up"></i>'
            );
        
        // Only button inside header so it serves as both title and toggle
        $filtersHeader.append($toggleBtn);
        $filtersDiv.append($filtersHeader);
        
        // Container for all filter rows (collapsible) - start collapsed by default
        var $filtersBody = $('<div>').addClass('filters-body collapsed');
        
        // Row 1: Order Date (from - to), User Name, Sort Order
        var $row1 = $('<div>').addClass('row').css({'margin': '0 -10px', 'margin-bottom': '12px'});
        
        // Order Date From
        var $dateFromCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        var fromDateLabel = getTranslation('order_date_from');
        if (!fromDateLabel || fromDateLabel === 'order_date_from') {
            var lang = getCurrentLang();
            if (lang === 'ar') {
                fromDateLabel = (getTranslation('order_date') || 'تاريخ استلام الطلب') + ' (' + (getTranslation('from') || 'من') + ')';
            } else {
                fromDateLabel = (getTranslation('order_date') || 'Order receipt date') + ' (' + (getTranslation('from') || 'From') + ')';
            }
        }
        $dateFromCol.append($('<label>').text(fromDateLabel).css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        $dateFromCol.append($('<input>').attr({
            'type': 'date',
            'class': 'filter-input',
            'data-filter': 'order_date_from',
            'data-category-id': categoryId,
            'placeholder': ''
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        }));
        $row1.append($dateFromCol);
        
        // Order Date To
        var $dateToCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        var toDateLabel = getTranslation('order_date_to');
        if (!toDateLabel || toDateLabel === 'order_date_to') {
            var lang = getCurrentLang();
            if (lang === 'ar') {
                toDateLabel = (getTranslation('order_date') || 'تاريخ استلام الطلب') + ' (' + (getTranslation('to') || 'إلى') + ')';
            } else {
                toDateLabel = (getTranslation('order_date') || 'Order receipt date') + ' (' + (getTranslation('to') || 'To') + ')';
            }
        }
        $dateToCol.append($('<label>').text(toDateLabel).css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        $dateToCol.append($('<input>').attr({
            'type': 'date',
            'class': 'filter-input',
            'data-filter': 'order_date_to',
            'data-category-id': categoryId,
            'placeholder': '',
            'autocomplete': 'off',
            'autocorrect': 'off'
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        }));
        $row1.append($dateToCol);
        
        // User Name (dropdown)
        var $userNameCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        var userNameLabel = getTranslation('user_name');
        if (!userNameLabel || userNameLabel === 'user_name') {
            var lang = getCurrentLang();
            if (lang === 'ar') {
                userNameLabel = getTranslation('created_by') || getTranslation('user') || 'اسم المستخدم';
            } else {
                userNameLabel = getTranslation('created_by') || getTranslation('user') || 'User Name';
            }
        }
        $userNameCol.append($('<label>').text(userNameLabel).css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        var $userSelect = $('<select>').addClass('filter-select').attr({
            'data-filter': 'user_id',
            'data-category-id': categoryId
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        });
        $userSelect.append($('<option>').val('').text(getTranslation('all') || (getCurrentLang() === 'ar' ? 'الكل' : 'All')));
        $userNameCol.append($userSelect);
        $row1.append($userNameCol);
        
        // Sort Order (dropdown)
        var $sortCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        var sortLabel = getTranslation('sort_order');
        if (!sortLabel || sortLabel === 'sort_order') {
            var lang = getCurrentLang();
            if (lang === 'ar') {
                sortLabel = getTranslation('sort_by') || 'ترتيب';
            } else {
                sortLabel = getTranslation('sort_by') || 'Sort Order';
            }
        }
        $sortCol.append($('<label>').text(sortLabel).css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        var $sortSelect = $('<select>').addClass('filter-select').attr({
            'data-filter': 'sort_order',
            'data-category-id': categoryId
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        });
        $sortSelect.append($('<option>').val('id_desc').text(getTranslation('newest_first') || (getCurrentLang() === 'ar' ? 'الأحدث أولاً' : 'Newest First')));
        $sortSelect.append($('<option>').val('id_asc').text(getTranslation('oldest_first') || (getCurrentLang() === 'ar' ? 'الأقدم أولاً' : 'Oldest First')));
        // Set default to newest first
        $sortSelect.val('id_desc');
        $sortCol.append($sortSelect);
        $row1.append($sortCol);
        
        $filtersBody.append($row1);
        
        // Row 2: Order Number, Order Status, Address, Accountant/Not Accountant
        var $row2 = $('<div>').addClass('row').css({'margin': '0 -10px', 'margin-bottom': '12px'});
        
        // Order Number
        var $orderNumCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        $orderNumCol.append($('<label>').text(getTranslation('order_number') || 'Order Number').css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        $orderNumCol.append($('<input>').attr({
            'type': 'text',
            'class': 'filter-input',
            'data-filter': 'order_number',
            'data-category-id': categoryId,
            'placeholder': getTranslation('order_number') || 'Order Number',
            'autocomplete': 'off',
            'autocorrect': 'off'
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        }));
        $row2.append($orderNumCol);
        
        // Order Status
        var $statusCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        $statusCol.append($('<label>').text(getTranslation('order_status') || 'Order Status').css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        var $statusSelect = $('<select>').addClass('filter-select').attr({
            'data-filter': 'status_id',
            'data-category-id': categoryId
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        });
        $statusSelect.append($('<option>').val('').text(getTranslation('all') || (getCurrentLang() === 'ar' ? 'الكل' : 'All')));
        $statusCol.append($statusSelect);
        $row2.append($statusCol);
        
        // Address
        var $addressCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        $addressCol.append($('<label>').text(getTranslation('address') || 'Address').css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        $addressCol.append($('<input>').attr({
            'type': 'text',
            'class': 'filter-input',
            'data-filter': 'address',
            'data-category-id': categoryId,
            'placeholder': getTranslation('address') || 'Address',
            'autocomplete': 'off',
            'autocorrect': 'off'
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        }));
        $row2.append($addressCol);
        
        // Accountant or Not Accountant
        var $accountantCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        var accountantLabel = getTranslation('accountant_status');
        if (!accountantLabel || accountantLabel === 'accountant_status') {
            var lang = getCurrentLang();
            if (lang === 'ar') {
                accountantLabel = getTranslation('accountant') || 'حالة المحاسب';
            } else {
                accountantLabel = getTranslation('accountant') || 'Accountant Status';
            }
        }
        $accountantCol.append($('<label>').text(accountantLabel).css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        var $accountantSelect = $('<select>').addClass('filter-select').attr({
            'data-filter': 'is_scanned',
            'data-category-id': categoryId
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        });
        $accountantSelect.append($('<option>').val('').text(getTranslation('all') || (getCurrentLang() === 'ar' ? 'الكل' : 'All')));
        $accountantSelect.append($('<option>').val('1').text(getCurrentLang() === 'ar' ? 'محاسب' : 'Accountant'));
        $accountantSelect.append($('<option>').val('0').text(getCurrentLang() === 'ar' ? 'غير محاسب' : 'Not Accountant'));
        $accountantCol.append($accountantSelect);
        $row2.append($accountantCol);
        
        $filtersBody.append($row2);
        
        // Row 3: Client Name, Phone Number, Driver Name, Car Type
        var $row3 = $('<div>').addClass('row').css({'margin': '0 -10px', 'margin-bottom': '12px'});
        
        // Client Name
        var $clientNameCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        $clientNameCol.append($('<label>').text(getTranslation('customer') || 'Client Name').css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        $clientNameCol.append($('<input>').attr({
            'type': 'text',
            'class': 'filter-input',
            'data-filter': 'client_name',
            'data-category-id': categoryId,
            'placeholder': getTranslation('customer') || 'Client Name',
            'autocomplete': 'off',
            'autocorrect': 'off'
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        }));
        $row3.append($clientNameCol);
        
        // Phone Number
        var $phoneCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        $phoneCol.append($('<label>').text(getTranslation('phone_number') || 'Phone Number').css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        $phoneCol.append($('<input>').attr({
            'type': 'text',
            'class': 'filter-input',
            'data-filter': 'phone',
            'data-category-id': categoryId,
            'placeholder': getTranslation('phone_number') || 'Phone Number',
            'autocomplete': 'off',
            'autocorrect': 'off'
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        }));
        $row3.append($phoneCol);

        // Driver Name (dropdown)
        var $driverNameCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        var driverLabel = getTranslation('driver');
        if (!driverLabel || driverLabel === 'driver' || driverLabel === 'Driver') {
            driverLabel = isArabicUi ? 'السائق' : 'Driver';
        }
        $driverNameCol.append($('<label>').text(driverLabel).css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        var $driverSelect = $('<select>').addClass('filter-select').attr({
            'data-filter': 'driver_id',
            'data-category-id': categoryId
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        });
        $driverSelect.append($('<option>').val('').text(getTranslation('all') || (isArabicUi ? 'الكل' : 'All')));
        $driverNameCol.append($driverSelect);
        $row3.append($driverNameCol);

        // Car Type
        var $carTypeCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        var carTypeLabel = getTranslation('car_type');
        if (!carTypeLabel || carTypeLabel === 'car_type' || (isArabicUi && carTypeLabel === 'Car Type')) {
            carTypeLabel = isArabicUi ? 'نوع السيارة' : 'Car Type';
        }
        $carTypeCol.append($('<label>').text(carTypeLabel).css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        $carTypeCol.append($('<input>').attr({
            'type': 'text',
            'class': 'filter-input',
            'data-filter': 'driver_car_type',
            'data-category-id': categoryId,
            'placeholder': carTypeLabel,
            'autocomplete': 'off',
            'autocorrect': 'off'
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        }));
        $row3.append($carTypeCol);
        
        $filtersBody.append($row3);
        
        // Row 4: Car Number, Filter Buttons
        var $row4 = $('<div>').addClass('row').css({'margin': '0 -10px', 'margin-bottom': '12px'});
        
        // Car Number
        var $carNumberCol = $('<div>').addClass('col-md-3 col-sm-6').css('padding', '0 10px');
        var carNumberLabel = getTranslation('car_number');
        if (!carNumberLabel || carNumberLabel === 'car_number' || (isArabicUi && carNumberLabel === 'Car Number')) {
            carNumberLabel = isArabicUi ? 'رقم السيارة' : 'Car Number';
        }
        $carNumberCol.append($('<label>').text(carNumberLabel).css({
            'display': 'block',
            'margin-bottom': '6px',
            'font-size': '13px',
            'color': '#666',
            'font-weight': '500'
        }));
        $carNumberCol.append($('<input>').attr({
            'type': 'text',
            'class': 'filter-input',
            'data-filter': 'driver_car_number',
            'data-category-id': categoryId,
            'placeholder': carNumberLabel,
            'autocomplete': 'off',
            'autocorrect': 'off'
        }).css({
            'width': '100%',
            'padding': '8px',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px'
        }));
        $row4.append($carNumberCol);
        
        // Filter Buttons
        var $buttonsCol = $('<div>').addClass('col-md-9 col-sm-12').css({
            'padding': '0 10px',
            'display': 'flex',
            'align-items': 'flex-end',
            'gap': '10px'
        });
        var applyFiltersLabel = getTranslation('apply_filters');
        if (!applyFiltersLabel || applyFiltersLabel === 'apply_filters') {
            applyFiltersLabel = (getCurrentLang() === 'ar') ? 'تطبيق الفلاتر' : 'Apply Filters';
        }
        var clearFiltersLabel = getTranslation('clear_filters');
        if (!clearFiltersLabel || clearFiltersLabel === 'clear_filters') {
            clearFiltersLabel = (getCurrentLang() === 'ar') ? 'مسح الفلاتر' : 'Clear Filters';
        }
        var $applyBtn = $('<button>').addClass('btn btn-primary').attr({
            'data-category-id': categoryId,
            'type': 'button'
        }).text(applyFiltersLabel).css({
            'padding': '8px 20px',
            'background': '#4caf50',
            'color': '#fff',
            'border': 'none',
            'border-radius': '6px',
            'font-size': '14px',
            'font-weight': '500',
            'cursor': 'pointer'
        });
        var $clearBtn = $('<button>').addClass('btn btn-secondary').attr({
            'data-category-id': categoryId,
            'type': 'button'
        }).text(clearFiltersLabel).css({
            'padding': '8px 20px',
            'background': '#f5f5f5',
            'color': '#333',
            'border': '1px solid #e0e0e0',
            'border-radius': '6px',
            'font-size': '14px',
            'font-weight': '500',
            'cursor': 'pointer'
        });
        $buttonsCol.append($applyBtn);
        $buttonsCol.append($clearBtn);
        $row4.append($buttonsCol);
        
        $filtersBody.append($row4);
        
        // Append filters body to main container
        $filtersDiv.append($filtersBody);
        
        // Toggle functionality
        $toggleBtn.on('click', function() {
            $filtersBody.toggleClass('collapsed');
            $toggleBtn.toggleClass('collapsed');
        });
        
        // Load filter options (users and statuses)
        loadFilterOptions(categoryId);
        
        // Event handlers
        $applyBtn.on('click', function() {
            applyFilters(categoryId);
        });
        
        $clearBtn.on('click', function() {
            clearFilters(categoryId);
        });
        
        return $filtersDiv;
    }
    
    // Track which categories have already loaded filter options
    var filterOptionsLoaded = {};
    
    // Load filter options (users and statuses)
    function loadFilterOptions(categoryId) {
        // Prevent duplicate calls - if already loaded, don't call again
        if (filterOptionsLoaded[categoryId]) {
            return;
        }
        
        // Mark as loading to prevent concurrent calls
        filterOptionsLoaded[categoryId] = true;
        
        // Load users with user_type_id 1 or 2
        var formData = new FormData();
        formData.append('user_type_ids', '1,2'); // Filter for user types 1 and 2
        
        $.ajax({
            url: API_BASE + 'users_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            timeout: 10000, // 10 second timeout
            success: function(response) {
                var $userSelect = $('.filters-section[data-category-id="' + categoryId + '"] select[data-filter="user_id"]');
                if (response.status === 'success' && response.data && response.data.length > 0) {
                    response.data.forEach(function(user) {
                        var userName = user.name || 'User #' + user.id;
                        $userSelect.append($('<option>').val(user.id).text(userName));
                    });
                }
                // Initialize Select2 for user dropdown
                if (!$userSelect.hasClass('select2-hidden-accessible')) {
                    $userSelect.select2({
                        placeholder: getTranslation('select_user') || 'Select User',
                        allowClear: true,
                        width: '100%',
                        language: {
                            noResults: function() {
                                return getTranslation('no_results') || 'No results found';
                            },
                            searching: function() {
                                return getTranslation('searching') || 'Searching...';
                            }
                        }
                    });
                }
            },
            error: function(xhr, status, error) {
                // Reset flag on error so it can be retried
                filterOptionsLoaded[categoryId] = false;
                // Silently fail - don't show errors for filter loading
                // The 500 error from users_fetch_api.php will be ignored
            }
        });

        // Load drivers for driver filter dropdown
        var driverFormData = new FormData();
        driverFormData.append('user_type_ids', '5');
        $.ajax({
            url: API_BASE + 'users_fetch_api.php',
            type: 'POST',
            data: driverFormData,
            processData: false,
            contentType: false,
            dataType: 'json',
            timeout: 10000,
            success: function(response) {
                var $driverSelect = $('.filters-section[data-category-id="' + categoryId + '"] select[data-filter="driver_id"]');
                if (response.status === 'success' && response.data && response.data.length > 0) {
                    response.data.forEach(function(driver) {
                        var driverName = driver.name || ('Driver #' + driver.id);
                        $driverSelect.append($('<option>').val(driver.id).text(driverName));
                    });
                }
                if (!$driverSelect.hasClass('select2-hidden-accessible')) {
                    var isArabicUi = (getCurrentLang() === 'ar') || (document.documentElement.getAttribute('dir') === 'rtl');
                    var selectDriverLabel = getTranslation('select_driver');
                    if (!selectDriverLabel || selectDriverLabel === 'select_driver' || (isArabicUi && selectDriverLabel === 'Select Driver')) {
                        selectDriverLabel = isArabicUi ? 'اختر السائق' : 'Select Driver';
                    }
                    $driverSelect.select2({
                        placeholder: selectDriverLabel,
                        allowClear: true,
                        width: '100%',
                        language: {
                            noResults: function() {
                                return getTranslation('no_results') || 'No results found';
                            },
                            searching: function() {
                                return getTranslation('searching') || 'Searching...';
                            }
                        }
                    });
                }
            },
            error: function() {
                // Silently ignore driver filter loading errors
            }
        });
        
        // Load statuses from database
        var statusFormData = new FormData();
        $.ajax({
            url: API_BASE + 'statuses_fetch_api.php',
            type: 'POST',
            data: statusFormData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                var $statusSelect = $('.filters-section[data-category-id="' + categoryId + '"] select[data-filter="status_id"]');
                if (response.status === 'success' && response.data && response.data.length > 0) {
                    response.data.forEach(function(status) {
                        var statusName = status.name || 'Status #' + status.id;
                        $statusSelect.append($('<option>').val(status.id).text(statusName));
                    });
                }
                // Initialize Select2 for status dropdown
                if (!$statusSelect.hasClass('select2-hidden-accessible')) {
                    $statusSelect.select2({
                        placeholder: getTranslation('select_status') || 'Select Status',
                        allowClear: true,
                        width: '100%',
                        language: {
                            noResults: function() {
                                return getTranslation('no_results') || 'No results found';
                            },
                            searching: function() {
                                return getTranslation('searching') || 'Searching...';
                            }
                        }
                    });
                }
            },
            error: function() {
                // Fallback: use hardcoded statuses
                var statuses = [
                    {id: 1, name: 'قيد العمل', name_en: 'In Progress'},
                    {id: 2, name: 'جاهز', name_en: 'Ready'},
                    {id: 9, name: 'جاري التوصيل داخلي', name_en: 'In Delivery Internal'},
                    {id: 10, name: 'جاري التوصيل خارجي', name_en: 'In Delivery External'},
                    {id: 4, name: 'تم الاستلام', name_en: 'Delivered'},
                    {id: 5, name: 'ملغي', name_en: 'Cancelled'}
                ];
                var $statusSelect = $('.filters-section[data-category-id="' + categoryId + '"] select[data-filter="status_id"]');
                statuses.forEach(function(status) {
                    var statusName = getCurrentLang() === 'ar' ? status.name : status.name_en;
                    $statusSelect.append($('<option>').val(status.id).text(statusName));
                });
                // Initialize Select2
                if (!$statusSelect.hasClass('select2-hidden-accessible')) {
                    $statusSelect.select2({
                        placeholder: getTranslation('select_status') || 'Select Status',
                        allowClear: true,
                        width: '100%'
                    });
                }
            }
        });
        
        // Initialize Select2 for sort order dropdown
        setTimeout(function() {
            var $sortSelect = $('.filters-section[data-category-id="' + categoryId + '"] select[data-filter="sort_order"]');
            if ($sortSelect.length && !$sortSelect.hasClass('select2-hidden-accessible')) {
                $sortSelect.select2({
                    placeholder: getTranslation('select_sort') || 'Select Sort Order',
                    allowClear: true,
                    width: '100%',
                    minimumResultsForSearch: Infinity // Disable search for sort (small list)
                });
            }
            
            // Initialize Select2 for accountant status dropdown
            var $accountantSelect = $('.filters-section[data-category-id="' + categoryId + '"] select[data-filter="is_scanned"]');
            if ($accountantSelect.length && !$accountantSelect.hasClass('select2-hidden-accessible')) {
                $accountantSelect.select2({
                    placeholder: getTranslation('select_accountant_status') || 'Select Accountant Status',
                    allowClear: true,
                    width: '100%',
                    minimumResultsForSearch: Infinity // Disable search (only 2 options)
                });
            }
        }, 100);
    }
    
    // Apply filters
    function applyFilters(categoryId) {
        var tableId = 'categoryTable-' + categoryId;
        if (dataTableInstances[tableId]) {
            fetchCategoryData(categoryId, dataTableInstances[tableId]);
        }
    }
    
    // Clear filters
    function clearFilters(categoryId) {
        var $filtersSection = $('.filters-section[data-category-id="' + categoryId + '"]');
        
        // Clear regular text inputs
        $filtersSection.find('.filter-input').val('');
        
        // Clear Select2 dropdowns properly
        $filtersSection.find('.filter-select').each(function() {
            var $select = $(this);
            var filterType = $select.attr('data-filter');
            
            if ($select.hasClass('select2-hidden-accessible')) {
                // Handle special cases
                if (filterType === 'sort_order') {
                    // Reset sort_order to default (id_desc)
                    $select.val('id_desc').trigger('change');
                } else {
                    // Clear other Select2 dropdowns
                    $select.val(null).trigger('change');
                }
            } else {
                // Regular select, handle special cases
                if (filterType === 'sort_order') {
                    $select.val('id_desc');
                } else {
                    $select.val('');
                }
            }
        });
        
        // Apply filters after clearing
        applyFilters(categoryId);
    }
    
    // Initialize DataTable for a category
    function initializeDataTable(category) {
        var tableId = 'categoryTable-' + category.id;
        var $table = $('#' + tableId);
        
        if ($table.length === 0) return;
        
        // Destroy existing instance if any
        if (dataTableInstances[tableId]) {
            dataTableInstances[tableId].destroy();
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
                'paginate': {
                    'first': 'First',
                    'last': 'Last',
                    'next': 'Next',
                    'previous': 'Previous'
                },
                'buttons': {
                    'copy': 'Copy',
                    'excel': 'Excel',
                    'print': 'Print',
                    'copyTitle': 'Copy to clipboard',
                    'copySuccess': {
                        '1': 'Copied 1 row to clipboard',
                        '_': 'Copied %d rows to clipboard'
                    }
                }
            },
            'ar': {
                'emptyTable': 'لا توجد بيانات متاحة في الجدول',
                'info': 'عرض _START_ إلى _END_ من _TOTAL_ إدخال',
                'infoEmpty': 'عرض 0 إلى 0 من 0 إدخال',
                'infoFiltered': '(منتقاة من _MAX_ إدخال)',
                'lengthMenu': 'عرض _MENU_ إدخال',
                'search': 'بحث:',
                'zeroRecords': 'لا توجد سجلات مطابقة',
                'paginate': {
                    'first': 'الأول',
                    'last': 'الأخير',
                    'next': 'التالي',
                    'previous': 'السابق'
                },
                'buttons': {
                    'copy': 'نسخ',
                    'excel': 'إكسل',
                    'print': 'طباعة',
                    'copyTitle': 'نسخ إلى الحافظة',
                    'copySuccess': {
                        '1': 'تم نسخ صف واحد إلى الحافظة',
                        '_': 'تم نسخ %d صف إلى الحافظة'
                    }
                }
            }
        };
        
        var dataTable = $table.DataTable({
            'processing': true,
            'serverSide': false,
            'responsive': true,
            'language': languageConfig[lang] || languageConfig['en'],
            'order': [], // Disable initial sorting - let API handle it
            'columns': [
                {
                    'data': 'serial',
                    'title': getTranslation('order_number'),
                    'orderable': true,
                    'searchable': true,
                    'render': function(data, type, row) {
                        var num = data || row.order_id || row.id || '';
                        var prefix = '#' + num;
                        // In "All" tab: show order number + category name (e.g. #70 بلالين)
                        if (category.id === 'all' && row.category_name) {
                            return prefix + ' ' + row.category_name;
                        }
                        return prefix;
                    }
                },
                {
                    'data': 'order_date',
                    'title': getTranslation('order_date'),
                    'orderable': true,
                    'searchable': false,
                    'render': function(data, type, row) {
                        if (!data) return '';
                        // Format date to YYYY-MM-DD
                        var date = new Date(data);
                        if (isNaN(date.getTime())) {
                            // If not a valid date, try to parse as string
                            return data.split(' ')[0] || data;
                        }
                        var year = date.getFullYear();
                        var month = String(date.getMonth() + 1).padStart(2, '0');
                        var day = String(date.getDate()).padStart(2, '0');
                        return year + '-' + month + '-' + day;
                    }
                },
                {
                    'data': 'client_name',
                    'title': getTranslation('customer') || 'Client Name',
                    'orderable': true,
                    'searchable': true,
                    'render': function(data, type, row) {
                        return data || '-';
                    }
                },
                {
                    'data': 'phone',
                    'title': getTranslation('phone_number'),
                    'orderable': true,
                    'searchable': true,
                    'render': function(data, type, row) {
                        if (!data) return '-';
                        // Keep phone numbers LTR in RTL UI to avoid reversed digits.
                        var phoneText = String(data).trim();
                        return '<span dir="ltr" style="display:inline-block; unicode-bidi:isolate;">' + phoneText + '</span>';
                    }
                },
                {
                    'data': 'address',
                    'title': getTranslation('address'),
                    'orderable': true,
                    'searchable': true,
                    'render': function(data, type, row) {
                        return data || '-';
                    }
                },
                {
                    'data': 'details',
                    'title': getTranslation('products') || getTranslation('product_name') || 'Products',
                    'orderable': false,
                    'searchable': true,
                    'render': function(data, type, row) {
                        if (!data || !Array.isArray(data) || data.length === 0) return '-';
                        var names = data.map(function(d) { return d.product_name || d.product_name_custom || ''; }).filter(Boolean);
                        return names.length ? names.join(', ') : '-';
                    }
                },
                {
                    'data': 'status_name',
                    'title': getTranslation('order_status'),
                    'orderable': true,
                    'searchable': true,
                    'render': function(data, type, row) {
                        return getLocalizedOrderStatusName(row);
                    }
                },
                {
                    'data': 'driver_name',
                    'title': (function() {
                        var isArabic = (getCurrentLang() === 'ar') || (document.documentElement.getAttribute('dir') === 'rtl');
                        var lbl = getTranslation('driver');
                        if (!lbl || lbl === 'driver' || (isArabic && lbl === 'Driver')) {
                            lbl = isArabic ? 'السائق' : 'Driver';
                        }
                        return lbl;
                    })(),
                    'orderable': true,
                    'searchable': true,
                    'render': function(data, type, row) {
                        var isFarmRow = isFarmOrderRow(row) || parseInt(category.id, 10) === 3;
                        if (isFarmRow) {
                            return '-';
                        }
                        var isArabic = (getCurrentLang() === 'ar') || (document.documentElement.getAttribute('dir') === 'rtl');
                        if (data && String(data).trim() !== '') {
                            var raw = String(data).trim();
                            var lowerRaw = raw.toLowerCase();
                            if (lowerRaw === 'driver') {
                                return isArabic ? 'سائق' : 'Driver';
                            }
                            // Localize synthetic labels like "Internal driver", "Internal driver 2", "External driver"
                            if (isArabic) {
                                raw = raw
                                    .replace(/internal\s*driver/ig, 'سائق داخلي')
                                    .replace(/external\s*driver/ig, 'سائق خارجي');
                            }
                            return raw;
                        }
                        if (row.driver_id) return '#' + row.driver_id;
                        return '-';
                    }
                },
                {
                    'data': 'total',
                    'title': getTranslation('total'),
                    'orderable': true,
                    'searchable': false,
                    'render': function(data, type, row) {
                        var total = parseFloat(data || 0).toFixed(2);
                        return total + ' JOD';
                    }
                },
                {
                    'data': 'order_id',
                    'title': getTranslation('actions') || 'Actions',
                    'orderable': false,
                    'searchable': false,
                    'render': function(data, type, row) {
                        // Get status color from row data, default to green if not available
                        var statusColor = row.status_color || '#4caf50';
                        var darkerColor = getDarkerColor(statusColor);
                        
                        // Determine text color based on background brightness
                        var textColor = '#fff';
                        if (statusColor === '#FFFF00' || statusColor === '#ffff00') { // Yellow - use dark text
                            textColor = '#333';
                        }
                        
                        var categoryIdForBtn = category.id || 'all';
                        var viewBtn = '<button class="btn-view" data-order-id="' + data + '" data-category-id="' + categoryIdForBtn + '" data-translate-btn="view" data-status-color="' + statusColor + '" style="background: linear-gradient(135deg, ' + statusColor + ' 0%, ' + darkerColor + ' 100%); color: ' + textColor + ';"><i class="fa fa-eye"></i> <span class="view-btn-text">' + getTranslation('view') + '</span></button>';
                        var pdfLang = (getCurrentLang() === 'ar') ? 'ar' : 'en';
                        var printPdfUrl = (typeof ROOT_BASE !== 'undefined' ? ROOT_BASE : '') + 'pdf/order_print_pdf.php?id=' + encodeURIComponent(data) + '&lang=' + pdfLang;
                        // Use document dir so label matches visible language (e.g. Arabic when dir=rtl even if localStorage not set)
                        var isArabic = (getCurrentLang() === 'ar') || (document.documentElement.getAttribute('dir') === 'rtl');
                        var printLabel = getTranslation('print_order');
                        if (isArabic) {
                            if (!printLabel || printLabel === 'print_order' || printLabel === 'Print Order') printLabel = 'طباعة الطلب';
                        } else {
                            if (!printLabel || printLabel === 'print_order') printLabel = 'Print Order';
                        }
                        var printBtn = '<a href="' + printPdfUrl + '" target="_blank" rel="noopener" class="btn-print-pdf" data-translate-btn="print" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:linear-gradient(135deg,#2196F3 0%,#1976D2 100%);color:#fff;border-radius:6px;font-size:13px;font-weight:500;text-decoration:none;box-shadow:0 2px 6px rgba(33,150,243,0.3);"><i class="fa fa-print"></i> <span class="print-btn-text">' + printLabel + '</span></a>';
                        var isArabicAssign = (getCurrentLang() === 'ar') || (document.documentElement.getAttribute('dir') === 'rtl');
                        var assignTooltip = getTranslation('manual_assign_driver');
                        if (!assignTooltip || assignTooltip === 'manual_assign_driver') {
                            assignTooltip = isArabicAssign ? 'تعيين السائق اليدوي' : 'Manual driver assignment';
                        }
                        var assignBtn = '';
                        if (!isFarmOrderRow(row) && parseInt(category.id, 10) !== 3) {
                            assignBtn = '<button type="button" class="btn-assign-driver" data-order-id="' + data + '" data-status-id="' + (row.status_id || '') + '" title="' + assignTooltip + '" style="display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:8px 12px;background:linear-gradient(135deg,#ff9800 0%,#ef6c00 100%);color:#fff;border:none;border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;box-shadow:0 2px 6px rgba(239,108,0,0.3);"><i class="fa fa-car"></i></button>';
                        }
                        return '<div class="action-buttons">' + viewBtn + ' ' + printBtn + (assignBtn ? (' ' + assignBtn) : '') + '</div>';
                    }
                }
            ],
            'columnDefs': (function() {
                // Hide Driver column completely for farm category.
                // Column index 7 = Driver
                if (parseInt(category.id, 10) === 3) {
                    return [
                        { targets: [7], visible: false, searchable: false }
                    ];
                }
                return [];
            })(),
            'data': [], // Will be populated by fetchCategoryData
            'dom': 'Bfrtip',
            'buttons': [
                {
                    extend: 'copy',
                    text: '<i class="fa fa-copy"></i> ' + (getTranslation('copy') || 'Copy'),
                    className: 'btn btn-sm btn-outline-secondary',
                    exportOptions: {
                        columns: ':not(:last-child)' // Exclude view column
                    }
                },
                {
                    extend: 'excel',
                    text: '<i class="fa fa-file-excel-o"></i> ' + (getTranslation('excel') || 'Excel'),
                    className: 'btn btn-sm btn-outline-success',
                    filename: function() {
                        var categoryName = category.id === 'all' ? (getTranslation('all') || 'All') : getCategoryName(category);
                        return 'Orders_' + categoryName + '_' + new Date().toISOString().split('T')[0];
                    },
                    exportOptions: {
                        columns: ':not(:last-child)' // Exclude view column
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> ' + (getTranslation('print') || 'Print'),
                    className: 'btn btn-sm btn-outline-primary',
                    exportOptions: {
                        columns: ':not(:last-child)' // Exclude view column
                    },
                    customize: function(win) {
                        var isRtl = getCurrentLang() === 'ar';
                        var $body = $(win.document.body);
                        var $table = $body.find('table');
                        
                        $table.addClass('table table-striped table-bordered orders-print-table');
                        $body.css('font-size', '12px');
                        $body.find('h1').css('text-align', 'center');
                        
                        // RTL for Arabic, LTR for English
                        $(win.document.documentElement).attr('dir', isRtl ? 'rtl' : 'ltr');
                        $body.attr('dir', isRtl ? 'rtl' : 'ltr');
                        if (isRtl) {
                            $body.addClass('orders-print-rtl');
                            $table.css({ 'direction': 'rtl', 'text-align': 'right' });
                        }
                        
                        // Add total row at bottom (المجموع) when printing (Total is second-to-last; last is View)
                        var totalColIndex = $table.find('thead th').length - 2;
                        var sum = 0;
                        $table.find('tbody tr').each(function() {
                            var $cells = $(this).find('td');
                            if ($cells.length > totalColIndex) {
                                var txt = $cells.eq(totalColIndex).text().trim().replace(/\s*JOD\s*/gi, '');
                                var num = parseFloat(txt) || 0;
                                sum += num;
                            }
                        });
                        var totalLabel = getTranslation('total') || 'Total';
                        var totalText = sum.toFixed(2) + ' JOD';
                        var colCount = $table.find('thead th').length;
                        var $tfoot = $('<tfoot></tfoot>');
                        var $row = $('<tr></tr>');
                        $row.append($('<td>').attr('colspan', colCount - 1).css({ 'font-weight': 'bold', 'text-align': isRtl ? 'left' : 'right', 'padding': '10px', 'border-top': '2px solid #333', 'background': '#f5f5f5' }).text(totalLabel));
                        $row.append($('<td>').css({ 'font-weight': 'bold', 'text-align': 'center', 'padding': '10px', 'border-top': '2px solid #333', 'background': '#f5f5f5' }).text(totalText));
                        $tfoot.append($row);
                        $table.append($tfoot);
                        
                        // Print header, footer, watermark (same as order PDF)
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
        
        dataTableInstances[tableId] = dataTable;
        
        // Add footer for total sum
        addTableFooter(tableId);
        
        // Fetch and populate data
        fetchCategoryData(category.id, dataTable);
    }
    
    // Add footer row to table for total sum
    function addTableFooter(tableId) {
        var $table = $('#' + tableId);
        if ($table.length === 0) return;
        
        // Check if footer already exists
        if ($table.find('tfoot').length > 0) {
            return;
        }
        
        var $tfoot = $('<tfoot>').appendTo($table);
        var $footerRow = $('<tr>').appendTo($tfoot);
        
        // Count columns - typically: Order #, Date, Customer, Phone, Address, Products, Status, Total, View
        var colCount = $table.find('thead th').length;
        
        // First cell spans all columns before Total (colCount - 3: all except Total (2 cols) and View)
        var totalLabel = getTranslation('total') || 'Total';
        var $totalLabelCell = $('<td>')
            .attr('colspan', colCount - 3)
            .css({
                'font-weight': 'bold',
                'font-size': '16px',
                'text-align': 'right',
                'padding': '15px',
                'background-color': '#f8f9fa',
                'border-top': '2px solid #4caf50',
                'color': '#000'
            })
            .text(totalLabel);
        $footerRow.append($totalLabelCell);
        
        // Total amount cell with id for updating (colspan 2)
        var $totalCell = $('<td>')
            .attr('id', tableId + '_total')
            .attr('colspan', 2)
            .css({
                'font-weight': 'bold',
                'font-size': '16px',
                'text-align': 'center',
                'padding': '15px',
                'background-color': '#f8f9fa',
                'border-top': '2px solid #4caf50',
                'color': '#000'
            })
            .text('0.00 JOD');
        
        $footerRow.append($totalCell);
        
        // Empty cell for View column
        var $viewCell = $('<td>')
            .attr('colspan', 1)
            .css({
                'border': 'none',
                'background': 'transparent'
            });
        $footerRow.append($viewCell);
    }
    
    // Update table footer with total sum
    function updateTableTotal(tableId, data) {
        var total = 0;
        
        if (data && data.length > 0) {
            data.forEach(function(row) {
                var orderTotal = parseFloat(row.total || 0);
                total += orderTotal;
            });
        }
        
        var $totalCell = $('#' + tableId + '_total');
        if ($totalCell.length) {
            $totalCell.html('<strong>' + total.toFixed(2) + ' JOD</strong>');
        }
    }
    
    // Fetch orders for a specific category
    function fetchCategoryData(categoryId, dataTable) {
        var formData = new FormData();
        
        // Only add category_id if not "all"
        if (categoryId !== 'all' && categoryId !== null) {
            formData.append('category_id', categoryId);
        }
        
        // Add job_id filter for user_type 2
        var userData = checkUserAccess();
        if (userData && userData.user_type_id == 2 && userData.job_id) {
            formData.append('job_id', userData.job_id);
        }
        
        // Add filter values
        var $filtersSection = $('.filters-section[data-category-id="' + categoryId + '"]');
        if ($filtersSection.length) {
            // Order Date From
            var orderDateFrom = $filtersSection.find('input[data-filter="order_date_from"]').val();
            if (orderDateFrom) {
                formData.append('order_date_from', orderDateFrom);
            }
            
            // Order Date To
            var orderDateTo = $filtersSection.find('input[data-filter="order_date_to"]').val();
            if (orderDateTo) {
                formData.append('order_date_to', orderDateTo);
            }
            
            // User ID
            var userId = $filtersSection.find('select[data-filter="user_id"]').val();
            if (userId) {
                formData.append('user_id', userId);
            }
            
            // Client Name
            var clientName = $filtersSection.find('input[data-filter="client_name"]').val();
            if (clientName) {
                formData.append('client_name', clientName);
            }
            
            // Sort Order
            var $sortSelect = $filtersSection.find('select[data-filter="sort_order"]');
            var sortOrder = '';
            // Handle Select2 if initialized
            if ($sortSelect.hasClass('select2-hidden-accessible')) {
                sortOrder = $sortSelect.select2('val');
            } else {
                sortOrder = $sortSelect.val();
            }
            if (sortOrder && sortOrder !== '' && sortOrder !== null) {
                formData.append('sort_order', sortOrder);
            }
            
            // Order Number
            var orderNumber = $filtersSection.find('input[data-filter="order_number"]').val();
            if (orderNumber) {
                formData.append('order_number', orderNumber);
            }
            
            // Status ID
            var statusId = $filtersSection.find('select[data-filter="status_id"]').val();
            if (statusId) {
                formData.append('status_id', statusId);
            }

            // Driver ID
            var driverId = $filtersSection.find('select[data-filter="driver_id"]').val();
            if (driverId) {
                formData.append('driver_id', driverId);
            }
            
            // Address
            var address = $filtersSection.find('input[data-filter="address"]').val();
            if (address) {
                formData.append('address', address);
            }
            
            // Is Scanned (Accountant Status)
            var isScanned = $filtersSection.find('select[data-filter="is_scanned"]').val();
            if (isScanned !== '') {
                formData.append('is_scanned', isScanned);
            }
            
            // Phone
            var phone = $filtersSection.find('input[data-filter="phone"]').val();
            if (phone) {
                formData.append('phone', phone);
            }

            // Driver car filters
            var driverCarType = $filtersSection.find('input[data-filter="driver_car_type"]').val();
            if (driverCarType) {
                formData.append('driver_car_type', driverCarType);
            }

            var driverCarNumber = $filtersSection.find('input[data-filter="driver_car_number"]').val();
            if (driverCarNumber) {
                formData.append('driver_car_number', driverCarNumber);
            }
        }
        
        $.ajax({
            url: API_BASE + 'orders_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    dataTable.clear();
                    dataTable.rows.add(response.data);
                    // Check if sort_order filter is applied
                    var sortOrder = $filtersSection.find('select[data-filter="sort_order"]').val();
                    if (sortOrder && sortOrder !== '') {
                        // Disable DataTable sorting - API has already sorted the data
                        dataTable.order([]).draw(false);
                    } else {
                        dataTable.draw(false);
                    }
                    
                    // Update table total
                    var tableId = 'categoryTable-' + categoryId;
                    updateTableTotal(tableId, response.data);
                } else {
                    dataTable.clear();
                    dataTable.draw();
                    
                    // Update table total to 0
                    var tableId = 'categoryTable-' + categoryId;
                    updateTableTotal(tableId, []);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching orders:', error);
                dataTable.clear();
                dataTable.draw();
                
                // Update table total to 0 on error
                var tableId = 'categoryTable-' + categoryId;
                updateTableTotal(tableId, []);
            }
        });
    }
    
    // Handle add category button
    var currentCategoryForOrder = null;
    var allProductsList = [];
    var orderProducts = [];
    var orderProductAttachments = {};
    
    function handleAddCategory(categoryId) {
        // Find the category
        var category = null;
        $.ajax({
            url: API_BASE + 'category_fetch_api.php',
            type: 'POST',
            data: new FormData(),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    category = response.data.find(function(cat) {
                        return cat.id == categoryId;
                    });
                    if (category) {
                        currentCategoryForOrder = category;
                        openCreateOrderModal(category);
                    }
                }
            }
        });
    }
    
    // Check if category requires text field (balloons, printing, flowers)
    function isTextFieldCategory(category) {
        if (!category) return false;
        var categoryName = '';
        var lang = getCurrentLang();
        if (lang === 'ar' && category.name_ar) {
            categoryName = category.name_ar.toLowerCase();
        } else {
            categoryName = (category.name || category.name_en || '').toLowerCase();
        }
        // Category IDs: 1 = Balloons, 4 = Printing, 6 = Flowers
        return category.id == 1 || category.id == 4 || category.id == 6 ||
               categoryName.includes('بالون') || categoryName.includes('balloon') ||
               categoryName.includes('طباع') || categoryName.includes('print') ||
               categoryName.includes('ورد') || categoryName.includes('flower');
    }

    function isFarmCategory(category) {
        if (!category) return false;
        var categoryName = '';
        var lang = getCurrentLang();
        if (lang === 'ar' && category.name_ar) {
            categoryName = String(category.name_ar || '').toLowerCase();
        } else {
            categoryName = String(category.name || category.name_en || '').toLowerCase();
        }
        return parseInt(category.id, 10) === 3 || categoryName.indexOf('مزرع') !== -1 || categoryName.indexOf('farm') !== -1;
    }

    function isFarmOrderRow(orderOrRow) {
        if (!orderOrRow) return false;
        var cid = parseInt(orderOrRow.category_id, 10);
        if (cid === 3) return true;
        var cName = String(orderOrRow.category_name || '').toLowerCase();
        return cName.indexOf('مزرع') !== -1 || cName.indexOf('farm') !== -1;
    }

    // Farm reservation calendar behavior (same booking rules used in chat)
    var farmCalendarCacheMyAccount = {};
    var FARM_CATEGORY_ID = 3;

    function farmBookingAllowedLocalMyAccount(reservedPeriods, wantPeriod) {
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

    function farmCalendarCacheKeyMyAccount(year, monthZeroBased, productId) {
        var pid = parseInt(productId, 10) || 0;
        return year + '-' + String(monthZeroBased + 1).padStart(2, '0') + '-p' + pid;
    }

    function loadFarmCalendarMonthMyAccount(year, monthZeroBased, productId, done) {
        var pid = parseInt(productId, 10) || 0;
        var key = farmCalendarCacheKeyMyAccount(year, monthZeroBased, pid);
        if (farmCalendarCacheMyAccount[key]) {
            if (typeof done === 'function') done();
            return;
        }
        $.ajax({
            url: API_BASE + 'farm_periods_calendar_api.php',
            type: 'GET',
            data: {
                action: 'calendar',
                category_id: FARM_CATEGORY_ID,
                year: year,
                month: monthZeroBased + 1,
                product_id: pid
            },
            dataType: 'json'
        }).done(function(res) {
            if (res && res.status === 'ok' && res.days) {
                farmCalendarCacheMyAccount[key] = res.days;
            } else {
                farmCalendarCacheMyAccount[key] = {};
            }
        }).fail(function() {
            farmCalendarCacheMyAccount[key] = {};
        }).always(function() {
            if (typeof done === 'function') done();
        });
    }

    function getSelectedFarmProductIdMyAccount() {
        var v = $('.product-select[data-index="0"]').val();
        var pid = parseInt(v, 10);
        return isNaN(pid) ? 0 : pid;
    }

    function updateFarmPeriodOptionsForDateMyAccount(dateStr, productId) {
        if (!dateStr || !isFarmCategory(currentCategoryForOrder)) return;
        var pid = parseInt(productId, 10) || 0;
        var monthApi = parseInt(String(dateStr).slice(5, 7), 10);
        var yearApi = parseInt(String(dateStr).slice(0, 4), 10);
        var cacheKey = yearApi + '-' + String(monthApi).padStart(2, '0') + '-p' + pid;
        var days = farmCalendarCacheMyAccount[cacheKey] || {};
        var meta = days[dateStr] || { periods: [], full: false };
        var reserved = meta.periods || [];
        var $sel = $('.farm-product-reservation-period[data-index="0"]');
        if (!$sel.length) return;

        if (pid <= 0) {
            $sel.val('');
            $sel.find('option').each(function() {
                var v0 = $(this).val();
                if (!v0) return;
                $(this).prop('disabled', true);
            });
            return;
        }

        $sel.find('option').each(function() {
            var v = $(this).val();
            if (!v) return;
            var pid = parseInt(v, 10);
            var allowed = !meta.full && farmBookingAllowedLocalMyAccount(reserved, pid);
            $(this).prop('disabled', !allowed);
        });

        var cur = $sel.val();
        if (cur && $sel.find('option[value="' + cur + '"]:enabled').length === 0) {
            $sel.val('');
        }
    }

    function bindFarmReservationDateBehaviorMyAccount() {
        if (!isFarmCategory(currentCategoryForOrder)) return;
        var $date = $('.farm-product-reservation-date[data-index="0"]');
        var $period = $('.farm-product-reservation-period[data-index="0"]');
        if (!$date.length || !$period.length) return;

        var now = new Date();
        var yyyy = now.getFullYear();
        var mm = String(now.getMonth() + 1).padStart(2, '0');
        var dd = String(now.getDate()).padStart(2, '0');
        var todayStr = yyyy + '-' + mm + '-' + dd;

        $date.attr('min', todayStr);
        if (!$date.val() || $date.val() < todayStr) {
            $date.val(todayStr);
        }

        function loadAndApplyFor(dateStr) {
            if (!dateStr) return;
            var y = parseInt(String(dateStr).slice(0, 4), 10);
            var m = parseInt(String(dateStr).slice(5, 7), 10) - 1;
            if (isNaN(y) || isNaN(m) || m < 0) return;
            var pid = getSelectedFarmProductIdMyAccount();
            loadFarmCalendarMonthMyAccount(y, m, pid, function() {
                updateFarmPeriodOptionsForDateMyAccount(dateStr, pid);
            });
        }

        $date.off('change.farmMyAccount').on('change.farmMyAccount', function() {
            var v = $(this).val();
            if (v && v < todayStr) {
                $(this).val(todayStr);
                v = todayStr;
            }
            loadAndApplyFor(v);
        });

        var $productSelect = $('.product-select[data-index="0"]');
        if ($productSelect.length) {
            $productSelect.off('change.farmMyAccount').on('change.farmMyAccount', function() {
                // Product-dependent behavior: reset reservation date/period on product change.
                $date.val(todayStr);
                $period.val('');
                loadAndApplyFor(todayStr);
            });
        }

        loadAndApplyFor($date.val());
    }
    
    // Update order modal translations
    function updateOrderModalTranslations() {
        // Update modal header
        $('#createOrderModal .payment-modal-header div[data-translate="create_order"]').text(getTranslation('create_order'));
        
        // Update section headers
        $('#createOrderModal h3[data-translate="customer_information"]').text(getTranslation('customer_information'));
        $('#createOrderModal h3[data-translate="requested_products"]').text(getTranslation('requested_products'));
        
        // Update labels
        $('#createOrderModal label[data-translate="customer"]').text(getTranslation('customer'));
        $('#createOrderModal label[data-translate="phone_number"]').text(getTranslation('phone_number'));
        $('#createOrderModal label[data-translate="address"]').text(getTranslation('address'));
        $('#createOrderModal label[data-translate="order_date"]').text(getTranslation('order_date') || (getCurrentLang() === 'ar' ? 'تاريخ استلام الطلب' : 'Order receipt date'));
        var isArabicUi = (getCurrentLang() === 'ar') || (document.documentElement.getAttribute('dir') === 'rtl');
        var farmMode = isFarmCategory(currentCategoryForOrder);
        $('#farmReservationDateLabel').text(isArabicUi ? 'تاريخ الحجز' : 'Reservation date');
        $('#farmReservationPeriodLabel').text(isArabicUi ? 'الفترة' : 'Period');
        $('#farmReservationPeriod option[value=""]').text(isArabicUi ? 'اختر الفترة' : 'Select period');
        $('#farmReservationPeriod option[value="1"]').text(isArabicUi ? 'صباح' : 'Morning');
        $('#farmReservationPeriod option[value="2"]').text(isArabicUi ? 'مساء' : 'Evening');
        $('#farmReservationPeriod option[value="3"]').text(isArabicUi ? 'يوم كامل' : 'Full day');
        var createLabel = getTranslation('create_order') || (isArabicUi ? 'إضافة طلب' : 'Create Order');
        if (farmMode) {
            var farmBookingLabel = getTranslation('add_farm_booking');
            // If Arabic UI is active but translation is missing or still English, force Arabic label.
            if (
                isArabicUi &&
                (!farmBookingLabel ||
                 farmBookingLabel === 'add_farm_booking' ||
                 farmBookingLabel.toLowerCase() === 'add farm booking' ||
                 farmBookingLabel.toLowerCase() === 'add farm reservation')
            ) {
                farmBookingLabel = 'إضافة حجز في المزارع';
            }
            createLabel = farmBookingLabel || (isArabicUi ? 'إضافة حجز في المزارع' : 'Add farm reservation');
        }
        $('#createOrderModal .payment-modal-header div[data-translate="create_order"]').text(createLabel);
        $('#submitCreateOrderBtn').text(createLabel);
        
        // Update location map labels (create order modal)
        $('#createOrderModal span[data-translate="use_my_location"]').text(getTranslation('use_my_location') || 'Use my location');
        $('#createOrderModal [data-translate="or_pick_on_map"]').text(getTranslation('or_pick_on_map') || 'or pick on map (optional)');
        $('#createOrderModal label[data-translate="set_location_on_map"]').text(getTranslation('set_location_on_map') || 'Set location on map (optional)');
        $('#createOrderModal #orderMapHint').text(getTranslation('click_map_to_set_location') || 'Click on the map to set delivery location.');
        
        // Update placeholders
        $('#orderClientName').attr('placeholder', getTranslation('customer'));
        $('#orderPhoneNumber').attr('placeholder', getTranslation('phone_number'));
        $('#orderAddress').attr('placeholder', getTranslation('address'));
        
        // Update buttons
        $('#addProductBtn span[data-translate="add_product"]').text(getTranslation('add_product'));
        $('#cancelCreateOrderBtn').text(getTranslation('cancel'));
        if (!farmMode) {
            $('#submitCreateOrderBtn').text(getTranslation('create_order'));
        }
    }
    
    // Open create order modal
    function openCreateOrderModal(category) {
        currentCategoryForOrder = category;
        
        // Reset form
        $('.product-select').select2('destroy');
        orderProducts = [];
        orderProductAttachments = {};
        $('#orderProductsContainer').empty();
        $('#createOrderError').hide();
        $('#orderClientName').val('');
        $('#orderPhoneNumber').val('');
        $('#orderAddress').val('');
        $('#orderLatitude').val('');
        $('#orderLongitude').val('');
        $('#orderCategoryId').val(category.id); // Set category_id from the current tab
        
        // Set date to today in YYYY-MM-DD format
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const day = String(today.getDate()).padStart(2, '0');
        $('#orderDate').val(`${year}-${month}-${day}`);
        var farmMode = isFarmCategory(category);
        if (farmMode) {
            $('#farmReservationFields').hide();
            $('#orderDateFieldWrapper').hide();
            $('#farmReservationDate').val(`${year}-${month}-${day}`);
            $('#farmReservationPeriod').val('');
            $('#addProductBtn').hide();
        } else {
            $('#farmReservationFields').hide();
            $('#orderDateFieldWrapper').show();
            $('#farmReservationDate').val('');
            $('#farmReservationPeriod').val('');
            $('#addProductBtn').show();
        }
        
        // Update translations
        updateOrderModalTranslations();
        
        // Fetch products if not text field category
        if (!isTextFieldCategory(category)) {
            fetchProductsForCategory(category.id);
        }
        
        // Add first product
        addProductToOrder();
        
        // Show modal
        $('#createOrderModal').show();
        // Init or refresh map after modal is visible (so map div has size)
        setTimeout(function() { initOrderLocationMap(); }, 350);
    }
    
    // Helper: add Google Places search control to a Leaflet map
    function addSearchControlToMap(map, onLocationSelected) {
        try {
            if (!map || map._hasSearchControl || typeof google === 'undefined' || !google.maps || !google.maps.places) return;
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
            input.dir = 'rtl';
            input.placeholder = '<?php echo t('address') ?: 'ابحث عن شارع أو معلم'; ?>';
            input.style.border = 'none';
            input.style.outline = 'none';
            input.style.width = '100%';
            input.style.fontSize = '13px';
            input.style.background = 'transparent';

            var iconSpan = document.createElement('span');
            iconSpan.innerHTML = '<i class=\"fa fa-search\"></i>';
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
                            item.dir = 'rtl';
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
            console.error('Leaflet geocoder init error:', err);
        }
    }
    
    // Order location map (optional picker) - Leaflet
    var orderLocationMapInstance = null;
    var orderLocationMarkerInstance = null;
    var ORDER_MAP_DEFAULT = [31.9539, 35.9106]; // Jordan
    var ORDER_MAP_DEFAULT_ZOOM = 12;
    
    function updateOrderMapMarkerAndInputs(lat, lng) {
        if (lat == null || lng == null || isNaN(lat) || isNaN(lng)) return;
        $('#orderLatitude').val(lat);
        $('#orderLongitude').val(lng);
        if (orderLocationMarkerInstance) {
            orderLocationMapInstance.removeLayer(orderLocationMarkerInstance);
        }
        orderLocationMarkerInstance = L.marker([lat, lng]).addTo(orderLocationMapInstance);
    }
    
    function initOrderLocationMap() {
        var mapEl = document.getElementById('orderLocationMap');
        if (!mapEl || typeof L === 'undefined') return;
        if (orderLocationMapInstance) {
            orderLocationMapInstance.invalidateSize();
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(pos) {
                        var lat = pos.coords.latitude;
                        var lng = pos.coords.longitude;
                        orderLocationMapInstance.setView([lat, lng], 13);
                        updateOrderMapMarkerAndInputs(lat, lng);
                    },
                    function() {
                        orderLocationMapInstance.setView(ORDER_MAP_DEFAULT, ORDER_MAP_DEFAULT_ZOOM);
                    },
                    { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
                );
            }
            return;
        }
        try {
            orderLocationMapInstance = L.map('orderLocationMap', {
                center: ORDER_MAP_DEFAULT,
                zoom: ORDER_MAP_DEFAULT_ZOOM,
                zoomControl: true
            });
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap',
                maxZoom: 19
            }).addTo(orderLocationMapInstance);
            // Enable search by street/hotel/hospital using OpenStreetMap Nominatim
            addSearchControlToMap(orderLocationMapInstance, function(lat, lng) {
                updateOrderMapMarkerAndInputs(lat, lng);
            });
            setTimeout(function() {
                if (orderLocationMapInstance) orderLocationMapInstance.invalidateSize();
            }, 200);
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(pos) {
                        var lat = pos.coords.latitude;
                        var lng = pos.coords.longitude;
                        orderLocationMapInstance.setView([lat, lng], 13);
                        updateOrderMapMarkerAndInputs(lat, lng);
                    },
                    function() {
                        orderLocationMapInstance.setView(ORDER_MAP_DEFAULT, ORDER_MAP_DEFAULT_ZOOM);
                    },
                    { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
                );
            } else {
                orderLocationMapInstance.setView(ORDER_MAP_DEFAULT, ORDER_MAP_DEFAULT_ZOOM);
            }
            orderLocationMapInstance.on('click', function(e) {
                if (e.latlng && e.latlng.lat != null && e.latlng.lng != null) {
                    updateOrderMapMarkerAndInputs(e.latlng.lat, e.latlng.lng);
                }
            });
            orderLocationMapInstance.on('dragend', function() {
                var center = orderLocationMapInstance.getCenter();
                if (center && center.lat != null && center.lng != null) {
                    updateOrderMapMarkerAndInputs(center.lat, center.lng);
                }
            });
            orderLocationMapInstance.on('zoomend', function() {
                if (orderLocationMarkerInstance) {
                    var center = orderLocationMapInstance.getCenter();
                    if (center && center.lat != null && center.lng != null) {
                        updateOrderMapMarkerAndInputs(center.lat, center.lng);
                    }
                }
            });
        } catch (err) {
            console.error('Order location map init error:', err);
        }
    }
    
    function setOrderMapMarker(lat, lng) {
        if (!orderLocationMapInstance || typeof L === 'undefined') return;
        orderLocationMapInstance.setView([lat, lng], 15);
        updateOrderMapMarkerAndInputs(lat, lng);
    }
    
    // Fetch products for category
    function fetchProductsForCategory(categoryId) {
        var formData = new FormData();
        formData.append('category_id', categoryId);
        
        $.ajax({
            url: API_BASE + 'product_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    allProductsList = response.data;
                    // Update all existing product dropdowns
                    $('.product-select').each(function() {
                        var $select = $(this);
                        var index = $select.attr('data-index');
                        updateProductDropdown($select, index);
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching products:', error);
            }
        });
    }
    
    // Update product dropdown options
    function updateProductDropdown($select, index) {
        if (!$select || !$select.length) return;
        
        $select.empty();
        $select.append('<option value="">' + getTranslation('select_product') + '</option>');
        
        if (allProductsList && allProductsList.length > 0) {
            allProductsList.forEach(function(product) {
                var productName = getCurrentLang() === 'ar' && product.name_ar ? product.name_ar : (product.name || product.name_en || '');
                $select.append('<option value="' + product.id + '">' + productName + '</option>');
            });
        }
    }
    
    // Add product to order
    function addProductToOrder() {
        var farmMode = isFarmCategory(currentCategoryForOrder);
        // Farm follows chat behavior: only one product card.
        if (farmMode && orderProducts.length >= 1) {
            return;
        }
        var productIndex = orderProducts.length;
        orderProducts.push({
            product_id: null,
            product_name_custom: null,
            price: 0,
            note: ''
        });
        
        var isTextField = isTextFieldCategory(currentCategoryForOrder);
        var t = {
            product: getTranslation('product'),
            select_product: getTranslation('select_product'),
            product_name: getTranslation('product_name') || 'Product Name',
            price_jod: getTranslation('price_jod') || 'Price (JOD)',
            reservation_date: (getCurrentLang() === 'ar' ? 'تاريخ الحجز' : 'Reservation date'),
            period: (getCurrentLang() === 'ar' ? 'الفترة' : 'Period'),
            select_period: (getCurrentLang() === 'ar' ? 'اختر الفترة' : 'Select period'),
            morning: (getCurrentLang() === 'ar' ? 'صباح' : 'Morning'),
            evening: (getCurrentLang() === 'ar' ? 'مساء' : 'Evening'),
            full_day: (getCurrentLang() === 'ar' ? 'يوم كامل' : 'Full day'),
            notes_optional: getTranslation('notes_optional') || 'Notes (optional)',
            choose_attachment: getTranslation('choose_attachment') || 'Choose Attachment',
            no_attachment: getTranslation('no_attachment') || 'No Attachment'
        };
        
        var productHtml = '<div class="product-item" data-index="' + productIndex + '">';
        productHtml += '<div class="product-item-header">';
        productHtml += '<span class="product-item-title">' + t.product + ' #' + (productIndex + 1) + '</span>';
        if (!farmMode) {
            productHtml += '<i class="material-icons product-item-delete" data-product-index="' + productIndex + '">delete</i>';
        }
        productHtml += '</div>';
        
        if (isTextField) {
            // Text field for balloons, printing, flowers
            productHtml += '<div class="product-field">';
            productHtml += '<label>' + t.product_name + '</label>';
            productHtml += '<input type="text" class="product-name-custom" data-index="' + productIndex + '" placeholder="' + t.product_name + '" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off" autocorrect="off">';
            productHtml += '</div>';
        } else {
            // Dropdown for other categories
            productHtml += '<div class="product-field">';
            productHtml += '<label>' + t.select_product + '</label>';
            productHtml += '<select class="product-select" data-index="' + productIndex + '" style="width: 100%;">';
            productHtml += '<option value="">' + t.select_product + '</option>';
            productHtml += '</select>';
            productHtml += '</div>';
        }
        
        productHtml += '<div class="product-field">';
        productHtml += '<label>' + t.price_jod + '</label>';
        productHtml += '<input type="number" class="product-price" data-index="' + productIndex + '" placeholder="' + t.price_jod + '" step="0.01" min="0" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;" autocomplete="off" autocorrect="off">';
        productHtml += '</div>';
        if (farmMode) {
            var today = new Date();
            var yyyy = today.getFullYear();
            var mm = String(today.getMonth() + 1).padStart(2, '0');
            var dd = String(today.getDate()).padStart(2, '0');
            var farmDefaultDate = yyyy + '-' + mm + '-' + dd;
            productHtml += '<div class="product-field">';
            productHtml += '<label>' + t.reservation_date + '</label>';
            productHtml += '<input type="date" class="farm-product-reservation-date" data-index="' + productIndex + '" value="' + farmDefaultDate + '" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;" autocomplete="off" autocorrect="off">';
            productHtml += '</div>';
            productHtml += '<div class="product-field">';
            productHtml += '<label>' + t.period + '</label>';
            productHtml += '<select class="farm-product-reservation-period" data-index="' + productIndex + '" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #fff;">';
            productHtml += '<option value="">' + t.select_period + '</option>';
            productHtml += '<option value="1">' + t.morning + '</option>';
            productHtml += '<option value="2">' + t.evening + '</option>';
            productHtml += '<option value="3">' + t.full_day + '</option>';
            productHtml += '</select>';
            productHtml += '</div>';
        }
        
        productHtml += '<div class="product-field">';
        productHtml += '<label>' + t.notes_optional + '</label>';
        productHtml += '<textarea class="product-note" data-index="' + productIndex + '" placeholder="' + t.notes_optional + '" style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; resize: vertical; min-height: 80px;" autocomplete="off" autocorrect="off"></textarea>';
        productHtml += '</div>';
        
        productHtml += '<div class="attachment-section" id="attachmentSection_' + productIndex + '">';
        productHtml += '<div style="display: flex; flex-direction: column; gap: 8px; width: 100%;">';
        productHtml += '<div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">';
        productHtml += '<button type="button" class="attachment-btn" data-product-index="' + productIndex + '">';
        productHtml += '<i class="material-icons" style="font-size: 18px;">attach_file</i>';
        productHtml += '<span>' + t.choose_attachment + '</span>';
        productHtml += '</button>';
        productHtml += '<span class="attachment-status" id="attachmentStatus_' + productIndex + '">' + t.no_attachment + '</span>';
        productHtml += '</div>';
        productHtml += '<div id="attachmentList_' + productIndex + '" style="display: flex; flex-direction: column; gap: 6px;">';
        productHtml += '<!-- Attachment items will be added here -->';
        productHtml += '</div>';
        productHtml += '</div>';
        productHtml += '<input type="file" class="product-attachment-input" data-product-index="' + productIndex + '" id="productAttachment_' + productIndex + '" style="display: none;" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv">';
        productHtml += '</div>';
        
        productHtml += '</div>';
        
        $('#orderProductsContainer').append(productHtml);

        if (farmMode) {
            // Farm reservation date/period availability should behave like chat.
            setTimeout(function() {
                bindFarmReservationDateBehaviorMyAccount();
            }, 50);
        }
        
        // Initialize Select2 for dropdown if not text field
        if (!isTextField) {
            setTimeout(function() {
                var $select = $('.product-select[data-index="' + productIndex + '"]');
                if ($select.length && !$select.hasClass('select2-hidden-accessible')) {
                    updateProductDropdown($select, productIndex);
                    
                    var currentLangForSelect2 = getCurrentLang();
                    var select2Translations = {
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
                    var select2T = select2Translations[currentLangForSelect2] || select2Translations['en'];
                    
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
                }
            }, 100);
        }
    }
    
    // Remove product from order
    function removeProductFromOrder(index) {
        $('.product-item[data-index="' + index + '"]').remove();
        orderProducts.splice(index, 1);
        delete orderProductAttachments[index];
        
        // Re-index remaining products
        $('.product-item').each(function(i) {
            $(this).attr('data-index', i);
            $(this).find('[data-index]').attr('data-index', i);
            $(this).find('.product-item-title').text(getTranslation('product') + ' #' + (i + 1));
        });
    }
    
    // Choose product attachment
    function chooseProductAttachment(index) {
        $('#productAttachment_' + index).click();
    }
    
    // Allowed attachment types: all images + PDF, Excel, Word only (same as chat)
    var ALLOWED_ATTACHMENT_EXTS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv'];
    function isAllowedAttachmentFile(file) {
        if (file.type && file.type.indexOf('image/') === 0) return true;
        var name = (file.name || '').toLowerCase();
        var ext = name.split('.').pop() || '';
        return ALLOWED_ATTACHMENT_EXTS.indexOf(ext) !== -1;
    }
    
    // Handle product attachment (multiple files) - images + PDF/Excel/Word only
    function handleProductAttachment(index, input) {
        if (!input.files || input.files.length === 0) return;
        
        var files = Array.from(input.files);
        var valid = files.filter(isAllowedAttachmentFile);
        var rejected = files.filter(function(f) { return !isAllowedAttachmentFile(f); });
        if (rejected.length > 0) {
            var msg = getTranslation('allowed_attachments_images_pdf_excel_word') || 'Allowed: images, PDF, Excel, Word only.';
            if (typeof showToast === 'function') showToast(msg, 'warning'); else alert(msg);
        }
        if (valid.length === 0) { input.value = ''; return; }
        
        if (!orderProductAttachments[index]) {
            orderProductAttachments[index] = [];
        }
        
        valid.forEach(function(file) {
            orderProductAttachments[index].push(file);
        });
        
        // Update UI
        updateAttachmentList(index);
        
        // Clear input to allow selecting same files again
        input.value = '';
    }
    
    // Update attachment list UI
    function updateAttachmentList(productIndex) {
        var $attachmentList = $('#attachmentList_' + productIndex);
        var $attachmentStatus = $('#attachmentStatus_' + productIndex);
        
        if (!orderProductAttachments[productIndex] || orderProductAttachments[productIndex].length === 0) {
            $attachmentList.empty();
            var currentLang = getCurrentLang();
            var noAttachmentText = currentLang === 'ar' ? 'لا يوجد مرفق' : 'No Attachment';
            $attachmentStatus.text(noAttachmentText);
            return;
        }
        
        var attachments = orderProductAttachments[productIndex];
        var currentLang = getCurrentLang();
        var attachmentText = currentLang === 'ar' ? 'مرفق' : 'attachment';
        var attachmentsText = currentLang === 'ar' ? 'مرفقات' : 'attachments';
        $attachmentStatus.text(attachments.length + ' ' + (attachments.length === 1 ? attachmentText : attachmentsText));
        
        $attachmentList.empty();
        attachments.forEach(function(file, fileIndex) {
            var fileSize = (file.size / 1024).toFixed(2) + ' KB';
            var removeText = currentLang === 'ar' ? 'حذف' : 'Remove';
            var ext = (file.name || '').split('.').pop().toLowerCase();
            var imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
            var isImage = file.type && file.type.indexOf('image/') === 0;
            var iconHtml = isImage
                ? '<img src="" data-file="' + file.name + '" style="width: 24px; height: 24px; object-fit: cover; border-radius: 4px; background: #eee;" class="attachment-list-preview">'
                : (ext === 'pdf' ? '<img src="assets/images/pdf.svg" alt="" style="width: 24px; height: 24px; object-fit: contain;" onerror="this.style.display=\'none\'">' : (['xls', 'xlsx', 'csv'].indexOf(ext) !== -1 ? '<img src="assets/images/excel.svg" alt="" style="width: 24px; height: 24px; object-fit: contain;" onerror="this.style.display=\'none\'">' : (['doc', 'docx'].indexOf(ext) !== -1 ? '<img src="assets/images/word.svg" alt="" style="width: 24px; height: 24px; object-fit: contain;" onerror="this.style.display=\'none\'">' : '<i class="material-icons" style="font-size: 18px; color: #666;">attach_file</i>')));
            var attachmentItem = '<div class="attachment-item" style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: #f5f5f5; border-radius: 6px; border: 1px solid #e0e0e0;">' +
                '<div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0;">' +
                iconHtml +
                '<span style="font-size: 13px; color: #333; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="' + file.name + '">' + file.name + '</span>' +
                '<span style="font-size: 11px; color: #999;">(' + fileSize + ')</span>' +
                '</div>' +
                '<button type="button" onclick="removeProductAttachment(' + productIndex + ', ' + fileIndex + ')" style="background: #f44336; color: #fff; border: none; border-radius: 4px; padding: 4px 8px; cursor: pointer; font-size: 12px; margin-left: 8px;" title="' + removeText + '">' +
                '<i class="material-icons" style="font-size: 16px; vertical-align: middle;">delete</i>' +
                '</button>' +
                '</div>';
            $attachmentList.append(attachmentItem);
        });
        // Fill image previews for image files
        $attachmentList.find('.attachment-list-preview').each(function() {
            var $img = $(this);
            var fileIndex = $img.data('file-index');
            var file = attachments[fileIndex];
            if (file && file.type && file.type.indexOf('image/') === 0) {
                var reader = new FileReader();
                reader.onload = function(e) { $img.attr('src', e.target.result); };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Remove product attachment
    window.removeProductAttachment = function(productIndex, fileIndex) {
        if (orderProductAttachments[productIndex] && orderProductAttachments[productIndex][fileIndex]) {
            orderProductAttachments[productIndex].splice(fileIndex, 1);
            updateAttachmentList(productIndex);
        }
    };
    
    // Submit create order
    function submitCreateOrder() {
        var userData = checkUserAccess();
        if (!userData) return;
        
        // Validate form
        var clientName = $('#orderClientName').val().trim();
        var phone = $('#orderPhoneNumber').val().trim();
        var address = $('#orderAddress').val().trim();
        var orderDate = $('#orderDate').val();
        var farmMode = isFarmCategory(currentCategoryForOrder);
        var reservationDate = '';
        var reservationPeriod = '';
        if (farmMode) {
            reservationDate = $('.farm-product-reservation-date[data-index="0"]').val() || $('#farmReservationDate').val();
            reservationPeriod = $('.farm-product-reservation-period[data-index="0"]').val() || $('#farmReservationPeriod').val();
        }
        
        if (!clientName || !phone || (!farmMode && !address) || (!farmMode && !orderDate)) {
            $('#createOrderError').text(getTranslation('please_fill_all_fields') || 'Please fill all required fields').show();
            return;
        }
        if (farmMode && (!reservationDate || !reservationPeriod)) {
            $('#createOrderError').text((getCurrentLang() === 'ar') ? 'تاريخ الحجز والفترة مطلوبان للمزارع' : 'Reservation date and period are required for farm orders').show();
            return;
        }
        
        // Collect products with their original indices
        var products = [];
        var productIndices = []; // Track original indices for attachment mapping
        var total = 0;
        var hasValidProduct = false;
        
        $('.product-item').each(function() {
            var originalIndex = parseInt($(this).attr('data-index'));
            var isTextField = isTextFieldCategory(currentCategoryForOrder);
            var productId = null;
            var productNameCustom = null;
            
            if (isTextField) {
                productNameCustom = $(this).find('.product-name-custom').val().trim();
                if (!productNameCustom) return; // Skip if empty
            } else {
                productId = $(this).find('.product-select').val();
                if (!productId) return; // Skip if not selected
            }
            
            var price = parseFloat($(this).find('.product-price').val()) || 0;
            var note = $(this).find('.product-note').val().trim();
            
            if (price > 0) {
                products.push({
                    product_id: productId || null,
                    product_name_custom: productNameCustom || null,
                    price: price,
                    note: note
                });
                productIndices.push(originalIndex); // Store original index for attachment mapping
                total += price;
                hasValidProduct = true;
            }
        });
        
        if (!hasValidProduct) {
            $('#createOrderError').text(getTranslation('please_add_at_least_one_product') || 'Please add at least one product').show();
            return;
        }
        
        // Prepare form data
        var formData = new FormData();
        formData.append('user_id', userData.id);
        var categoryId = $('#orderCategoryId').val() || currentCategoryForOrder.id;
        formData.append('category_id', categoryId);
        formData.append('order_category_id', categoryId); // For storing in orders.category_id
        formData.append('client_name', clientName);
        formData.append('phone', phone);
        formData.append('address', address);
        formData.append('note', '');
        var effectiveOrderDate = farmMode ? reservationDate : orderDate;
        formData.append('order_date', effectiveOrderDate);
        formData.append('total', total);
        formData.append('order_details', JSON.stringify(products));
        if (farmMode) {
            formData.append('period_date', reservationDate);
            formData.append('period', reservationPeriod);
            formData.append('status_id', '8'); // تم الحجز (Booked)
        }
        var orderLat = $('#orderLatitude').val();
        var orderLng = $('#orderLongitude').val();
        if (orderLat && orderLng) {
            formData.append('latitude', orderLat);
            formData.append('longitude', orderLng);
        }
        
        // Add attachments - map by product index in the products array
        // Support multiple attachments per product: attachment[productIndex][fileIndex]
        for (var i = 0; i < products.length; i++) {
            var originalIndex = productIndices[i];
            if (orderProductAttachments[originalIndex]) {
                // Check if it's an array (multiple attachments) or single file
                if (Array.isArray(orderProductAttachments[originalIndex])) {
                    // Multiple attachments for this product
                    orderProductAttachments[originalIndex].forEach(function(file, fileIndex) {
                        if (file) {
                            formData.append('attachment[' + i + '][' + fileIndex + ']', file);
                        }
                    });
                } else {
                    // Single attachment (backward compatibility)
                    formData.append('attachment[' + i + ']', orderProductAttachments[originalIndex]);
                }
            }
        }
        
        // Submit
        $.ajax({
            url: API_BASE + 'orders_insert_direct_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#createOrderModal').hide();
                    // Refresh the current category's DataTable
                    if (currentCategoryForOrder) {
                        var tableId = 'categoryTable-' + currentCategoryForOrder.id;
                        if (dataTableInstances[tableId]) {
                            fetchCategoryData(currentCategoryForOrder.id, dataTableInstances[tableId]);
                        }
                    }
                    showToast(getTranslation('order_created_successfully') || 'Order created successfully', 'success');
                } else {
                    $('#createOrderError').text(response.message || getTranslation('error_occurred')).show();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error creating order:', error);
                console.error('Response:', xhr.responseText);
                var errorMsg = getTranslation('error_creating_order') || 'Error creating order. Please try again.';
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMsg = response.message;
                    }
                } catch(e) {
                    // Use default error message
                }
                $('#createOrderError').text(errorMsg).show();
            }
        });
    }
    
    // Event handlers
    $(document).on('click', '#addProductBtn', function() {
        if (isFarmCategory(currentCategoryForOrder)) {
            return;
        }
        addProductToOrder();
    });
    
    $(document).on('click', '#closeCreateOrderModal, #cancelCreateOrderBtn', function() {
        $('#createOrderModal').hide();
    });
    
    // Use my location: get geolocation and fill hidden lat/long for order
    $(document).on('click', '#orderUseLocationBtn', function() {
        var $btn = $(this);
        var loadingText = getTranslation('loading') || 'Loading...';
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + loadingText);
        if (!navigator.geolocation) {
            showToast(getTranslation('geolocation_not_supported') || 'Geolocation is not supported by your browser', 'error');
            $btn.prop('disabled', false).html(origHtml);
            return;
        }
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                var lat = pos.coords.latitude;
                var lng = pos.coords.longitude;
                $('#orderLatitude').val(lat);
                $('#orderLongitude').val(lng);
                setOrderMapMarker(lat, lng);
                showToast(getTranslation('location_captured') || 'Location captured', 'success');
                $btn.prop('disabled', false).html(origHtml);
            },
            function(err) {
                showToast(getTranslation('location_error') || 'Could not get location', 'error');
                $btn.prop('disabled', false).html(origHtml);
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
        );
    });
    
    $(document).on('click', '#submitCreateOrderBtn', function() {
        submitCreateOrder();
    });
    
    // Product item event handlers (using event delegation)
    $(document).on('click', '.product-item-delete', function() {
        var index = parseInt($(this).attr('data-product-index'));
        removeProductFromOrder(index);
    });
    
    $(document).on('click', '.attachment-btn', function() {
        var index = parseInt($(this).attr('data-product-index'));
        $('#productAttachment_' + index).click();
    });
    
    $(document).on('change', '.product-attachment-input', function() {
        var index = parseInt($(this).attr('data-product-index'));
        handleProductAttachment(index, this);
    });
    
    // Date picker - ensure date input works properly
    $(document).on('click', '#orderDate', function() {
        // Ensure it's a date input
        if (this.type !== 'date') {
            this.type = 'date';
        }
        // Show the date picker
        this.showPicker && this.showPicker();
    });
    
    // Click on calendar icon to open date picker
    $(document).on('click', '#orderDateIcon', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $dateInput = $('#orderDate');
        if ($dateInput.length) {
            // Focus and show picker
            $dateInput[0].focus();
            if ($dateInput[0].showPicker) {
                $dateInput[0].showPicker();
            } else {
                // Fallback: trigger click on input
                $dateInput[0].click();
            }
        }
    });
    
    // Update page title
    function updatePageTitle(category) {
        var categoryName = getCategoryName(category);
        $('#pageTitle').text(categoryName);
        $('#breadcrumbCategory').text(categoryName);
    }
    
    // Show error message
    function showErrorMessage(message) {
        var errorMsg = message || getTranslation('error_occurred');
        // Hide initial loading content
        $('#initialLoadingContent').hide();
        $('#myaccountContent').html(
            '<div class="myaccount-content">' +
            '<div class="alert alert-danger" role="alert">' +
            '<i class="fa fa-exclamation-circle"></i> ' + errorMsg +
            '</div>' +
            '</div>'
        );
    }
    
    // Show no categories message
    function showNoCategoriesMessage() {
        var noCategoriesMsg = getTranslation('no_categories_found');
        // Hide initial loading content
        $('#initialLoadingContent').hide();
        $('#categoryTabs').html('<p style="padding: 20px; text-align: center; color: #666;">' + noCategoriesMsg + '</p>');
        $('#myaccountContent').html(
            '<div class="myaccount-content">' +
            '<p>' + noCategoriesMsg + '</p>' +
            '</div>'
        );
    }
    
    // Handle view button click
    $(document).on('click', '.btn-view', function() {
        var orderId = $(this).attr('data-order-id');
        var categoryId = $(this).attr('data-category-id');
        openViewModal(orderId, categoryId);
    });
    
    // Open view modal
    function openViewModal(orderId, categoryId) {
        // Fetch order details
        var formData = new FormData();
        formData.append('order_id', orderId);
        
        $.ajax({
            url: API_BASE + 'orders_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data && response.data.length > 0) {
                    var order = response.data[0];
                    order._view_category_id = categoryId;
                    displayViewModal(order);
                } else {
                    showToast(getTranslation('item_not_found'), 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching order details:', error);
                showToast(getTranslation('error_loading_details'), 'error');
            }
        });
    }
    
    // Display order in modal
    function displayViewModal(order) {
        var lang = getCurrentLang();
        var userData = checkUserAccess();
        var isFarmOrderInView = isFarmOrderRow(order);
        if (!isFarmOrderInView) {
            var viewCategoryId = parseInt(order._view_category_id, 10);
            if (viewCategoryId === 3) {
                isFarmOrderInView = true;
            }
        }
        
        // Update modal title (remove underscores)
        var modalTitle = (getTranslation('view_details') || 'View Details').replace(/_/g, ' ');
        $('#viewModalTitle').text(modalTitle);
        
        var modalContent = '';
        
        // Header Section: Order Serial, Created By, QR Code, Status Badge
        modalContent += '<div style="display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 20px; background: #f8f9fa; border-radius: 12px; margin-bottom: 24px; flex-wrap: wrap;">';
        
        // Order Serial Number
        if (order.serial || order.order_id) {
            var orderNumber = order.serial ? '#' + order.serial : '#' + order.order_id;
            var orderNumberLabel = (getTranslation('order_number') || 'Order Number').replace(/_/g, ' ');
            modalContent += '<div style="flex: 1; min-width: 150px;">';
            modalContent += '<div style="font-size: 12px; color: #666; margin-bottom: 4px;">' + orderNumberLabel + '</div>';
            modalContent += '<div style="font-size: 20px; font-weight: 600; color: #333;">' + orderNumber + '</div>';
            modalContent += '</div>';
        }
        
        // Created By
        if (order.created_by) {
            var createdByLabel = (getTranslation('created_by') || 'Created By').replace(/_/g, ' ');
            modalContent += '<div style="flex: 1; min-width: 150px;">';
            modalContent += '<div style="font-size: 12px; color: #666; margin-bottom: 4px;">' + createdByLabel + '</div>';
            modalContent += '<div style="font-size: 16px; font-weight: 500; color: #333;">' + order.created_by + '</div>';
            modalContent += '</div>';
        }
        
        // QR Code
        if (order.qr_image) {
            // QR codes are stored in uploads folder at root level
            var qrImageUrl = IMG_BASE + order.qr_image;
            var qrCodeLabel = getTranslation('qr_code') || 'QR Code';
            modalContent += '<div style="flex: 0 0 auto;">';
            modalContent += '<div style="font-size: 12px; color: #666; margin-bottom: 4px; text-align: center;">' + qrCodeLabel + '</div>';
            modalContent += '<img src="' + qrImageUrl + '" alt="' + qrCodeLabel + '" style="width: 80px; height: 80px; border: 2px solid #e0e0e0; border-radius: 8px; padding: 4px; background: #fff;">';
            modalContent += '</div>';
        }
        
        // Status Badge
        if (order.status_name) {
            var statusColor = order.status_color || '#666';
            var statusId = order.status_id || 0;
            // Use black text for status_id 5 (ملغي - Cancelled) which has yellow background
            var textColor = '#fff';
            if (statusId == 5) {
                textColor = '#000';
            }
            var orderStatusLabel = (getTranslation('order_status') || 'Order Status').replace(/_/g, ' ');
            modalContent += '<div style="flex: 0 0 auto;">';
            modalContent += '<div class="order-status-label" style="font-size: 12px; color: #666; margin-bottom: 4px; text-align: center;">' + orderStatusLabel + '</div>';
            modalContent += '<span style="display: inline-block; padding: 8px 16px; background: ' + statusColor + '; color: ' + textColor + '; border-radius: 20px; font-size: 14px; font-weight: 500;">' + getLocalizedOrderStatusName(order) + '</span>';
            modalContent += '</div>';
        }
        
        modalContent += '</div>';
        
        // Fields in 4 columns layout
        modalContent += '<div class="row" style="margin: 0 -10px;">';
        
        // Helper function to create field with proper label (no underscores)
        function createField(label, value, colClass) {
            if (!value && value !== 0 && value !== '') return '';
            // Get translation and replace underscores with spaces in label
            var translatedLabel = getTranslation(label) || label;
            var cleanLabel = translatedLabel.replace(/_/g, ' ');
            return '<div class="' + colClass + '" style="padding: 0 10px; margin-bottom: 20px;">' +
                   '<div class="view-modal-item">' +
                   '<div class="view-modal-label">' + cleanLabel + '</div>' +
                   '<div class="view-modal-value">' + value + '</div>' +
                   '</div>' +
                   '</div>';
        }
        
        // Order Date
        if (order.order_date) {
            var orderDate = order.order_date;
            if (orderDate.includes(' ')) {
                orderDate = orderDate.split(' ')[0];
            }
            modalContent += createField(getTranslation('order_date'), orderDate, 'col-md-4 col-sm-6');
        }
        
        // Total
        if (order.total !== undefined) {
            var total = parseFloat(order.total || 0).toFixed(2) + ' JOD';
            modalContent += createField(getTranslation('total'), total, 'col-md-4 col-sm-6');
        }
        
        // Client Name
        if (order.client_name) {
            modalContent += createField(getTranslation('customer'), order.client_name, 'col-md-4 col-sm-6');
        }
        
        function formatPhoneForView(value) {
            if (value === null || value === undefined || value === '') return '';
            return '<span dir="ltr" style="display:inline-block; unicode-bidi:isolate;">' + String(value).trim() + '</span>';
        }

        // Phone (prefer order phone, with fallbacks used by some APIs)
        var modalPhone = order.phone || order.client_phone || order.customer_phone || order.client_mobile || '';
        if (modalPhone) {
            modalContent += createField(getTranslation('phone_number'), formatPhoneForView(modalPhone), 'col-md-4 col-sm-6');
        }

        // Assigned driver (show whenever driver is attached to the order)
        var driverDisplay = '';
        if (order.driver_name && String(order.driver_name).trim() !== '') {
            driverDisplay = String(order.driver_name).trim();
            if (driverDisplay.toLowerCase() === 'driver') {
                driverDisplay = (lang === 'ar') ? 'سائق' : 'Driver';
            }
        } else if (order.driver_id) {
            driverDisplay = '#' + order.driver_id;
        }
        if (driverDisplay !== '' && !isFarmOrderInView) {
            var driverPhoneText = (order.driver_phone && String(order.driver_phone).trim() !== '') ? formatPhoneForView(order.driver_phone) : '-';
            var driverCarTypeText = (order.driver_car_type && String(order.driver_car_type).trim() !== '') ? String(order.driver_car_type).trim() : '-';
            var driverNameLabel = (lang === 'ar') ? 'اسم السائق' : 'Driver Name';
            var driverPhoneLabel = (lang === 'ar') ? 'رقم هاتف السائق' : 'Driver Phone';
            var driverCarTypeLabel = (lang === 'ar') ? 'نوع السيارة' : 'Car Type';
            var driverInfoText = driverNameLabel + ' : ' + driverDisplay + ' / ' + driverPhoneLabel + ' : ' + driverPhoneText + ' / ' + driverCarTypeLabel + ' : ' + driverCarTypeText;
            modalContent += createField((lang === 'ar') ? 'معلومات السائق' : 'Driver Info', driverInfoText, 'col-md-12 col-sm-12');
        }
        
        // Address
        if (order.address) {
            modalContent += createField(getTranslation('address'), order.address, 'col-md-4 col-sm-6');
        }
        
        // Location (lat/long) - show map link when available
        if (order.latitude != null && order.longitude != null && order.latitude !== '' && order.longitude !== '') {
            var lat = parseFloat(order.latitude);
            var lng = parseFloat(order.longitude);
            if (!isNaN(lat) && !isNaN(lng)) {
                var locationLabel = getTranslation('location') || 'Location';
                if (locationLabel === 'location') locationLabel = 'Location';
                var mapUrl = 'https://www.google.com/maps?q=' + lat + ',' + lng;
                var viewOnMapText = getTranslation('view_on_map') || 'View on map';
                if (viewOnMapText === 'view_on_map') viewOnMapText = 'View on map';
                modalContent += '<div class="' + (getCurrentLang() === 'ar' ? 'col-md-4 col-sm-6' : 'col-md-4 col-sm-6') + '" style="margin-bottom: 15px;">';
                modalContent += '<div class="view-modal-label" style="margin-bottom: 6px; font-weight: 600; color: #333;">' + locationLabel + '</div>';
                modalContent += '<div class="view-modal-value"><a href="' + mapUrl + '" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; color: #1976d2; text-decoration: none; font-weight: 500;"><i class="fa fa-map-marker" style="font-size: 18px;"></i> ' + viewOnMapText + '</a></div>';
                modalContent += '</div>';
            }
        }
        
        // Note
        if (order.note) {
            modalContent += createField(getTranslation('notes'), order.note, 'col-md-4 col-sm-6');
        }
        
        // Reject reason: show whenever it exists (not only for specific statuses)
        if (order.reject_reason && String(order.reject_reason).trim() !== '') {
            var rejectReasonLabel = (lang === 'ar') ? 'سبب الرفض' : 'Reject reason';
            modalContent += createField(rejectReasonLabel, order.reject_reason, 'col-md-12 col-sm-12');
        }
        
        modalContent += '</div>';
        
        // Order Details (Products) - Full width
        if (order.details && order.details.length > 0) {
            modalContent += 
                '<div class="view-modal-item" style="margin-top: 20px;">' +
                '<div class="view-modal-label">' + getTranslation('products') + '</div>' +
                '<div class="view-modal-value">';

            // Farm booking metadata in Products section (same place user expects in farm flow)
            if (isFarmOrderInView) {
                var farmReservationDate = (order.period_date && String(order.period_date).trim() !== '') ? String(order.period_date).trim() : '';
                var farmPeriodId = (order.period != null && String(order.period).trim() !== '') ? parseInt(String(order.period), 10) : 0;
                var farmPeriodText = '';
                if (farmPeriodId === 1) farmPeriodText = (lang === 'ar') ? 'صباح' : 'Morning';
                else if (farmPeriodId === 2) farmPeriodText = (lang === 'ar') ? 'مساء' : 'Evening';
                else if (farmPeriodId === 3) farmPeriodText = (lang === 'ar') ? 'يوم كامل' : 'Full day';
                else if (farmPeriodId > 0) farmPeriodText = String(farmPeriodId);

                if (farmReservationDate || farmPeriodText) {
                    var reservationDateLabel = (lang === 'ar') ? 'تاريخ الحجز' : 'Reservation date';
                    var periodLabel = (lang === 'ar') ? 'الفترة' : 'Period';
                    modalContent +=
                        '<div style="margin-bottom: 12px; padding: 10px 12px; border-radius: 8px; background: #f1f8e9; border: 1px solid #dcedc8; color: #33691e; font-size: 13px;">' +
                        '<strong>' + reservationDateLabel + ':</strong> ' + (farmReservationDate || '-') +
                        ' &nbsp; | &nbsp; ' +
                        '<strong>' + periodLabel + ':</strong> ' + (farmPeriodText || '-') +
                        '</div>';
                }
            }
            
            order.details.forEach(function(detail, index) {
                var productName = detail.product_name || getTranslation('product') + ' #' + (index + 1);
                var price = parseFloat(detail.price || 0).toFixed(2);
                modalContent += '<div style="margin-bottom: 10px; padding: 10px; background: #f5f5f5; border-radius: 6px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">';
                modalContent += '<div style="flex: 1;">';
                modalContent += '<strong>' + productName + '</strong> - ' + price + ' JOD';
                if (detail.note) {
                    modalContent += '<br><small style="color: #666;">' + detail.note + '</small>';
                }
                modalContent += '</div>';
                
                // Attachments - display all attachments (multiple attachments per product)
                var attachments = [];
                if (detail.attachments && Array.isArray(detail.attachments) && detail.attachments.length > 0) {
                    // Use attachments array if available
                    attachments = detail.attachments;
                } else if (detail.attachment) {
                    // Fallback to single attachment for backward compatibility
                    attachments = [detail.attachment];
                }
                
                if (attachments.length > 0) {
                    var attachmentTooltip = getTranslation('view_attachment') || 'View Attachment';
                    var imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
                    modalContent += '<div style="flex: 0 0 auto; display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">';
                    
                    attachments.forEach(function(attachment, attachIndex) {
                        var attachmentUrl = IMG_BASE + attachment;
                        var fileName = attachment.split('/').pop() || attachment;
                        var fileExtension = fileName.split('.').pop().toLowerCase();
                        var isImage = imageExts.indexOf(fileExtension) !== -1;
                        
                        if (isImage) {
                            // Show image thumbnail
                            modalContent += '<div style="position: relative; flex: 0 0 auto;">';
                            modalContent += '<img src="' + attachmentUrl + '" alt="' + fileName + '" class="view-attachment-btn attachment-image-thumbnail" data-attachment-url="' + attachmentUrl + '" data-is-image="true" data-file-name="' + fileName + '" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; cursor: pointer; border: 2px solid #e1bee7; transition: all 0.3s ease; margin-right: 4px;" title="' + attachmentTooltip + ' (' + (attachIndex + 1) + '/' + attachments.length + ')">';
                            modalContent += '<button class="view-attachment-btn attachment-fallback-btn" data-attachment-url="' + attachmentUrl + '" data-is-image="true" data-file-name="' + fileName + '" style="display: none; padding: 8px; background: #e1bee7; color: #7b1fa2; border: none; border-radius: 6px; cursor: pointer; align-items: center; justify-content: center; width: 36px; height: 36px; transition: all 0.3s ease; position: absolute; top: 0; left: 0;" title="' + attachmentTooltip + ' (' + (attachIndex + 1) + '/' + attachments.length + ')">';
                            modalContent += '<i class="material-icons" style="font-size: 20px;">attach_file</i>';
                            modalContent += '</button>';
                            modalContent += '</div>';
                        } else {
                            // Show PDF/Excel/Word icon (same as chat) - clickable to view/download
                            var fileIcon = (fileExtension === 'pdf') ? 'assets/images/pdf.svg' : (['xls', 'xlsx', 'csv'].indexOf(fileExtension) !== -1 ? 'assets/images/excel.svg' : (['doc', 'docx'].indexOf(fileExtension) !== -1 ? 'assets/images/word.svg' : 'assets/images/pdf.svg'));
                            modalContent += '<button type="button" class="view-attachment-btn" data-attachment-url="' + attachmentUrl + '" data-is-image="false" data-file-name="' + fileName + '" style="flex: 0 0 auto; padding: 6px; background: transparent; border: 2px solid #e1bee7; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; transition: all 0.3s ease;" title="' + attachmentTooltip + ' - ' + fileName + '">';
                            modalContent += '<img src="' + fileIcon + '" alt="' + fileName + '" style="width: 36px; height: 36px; object-fit: contain;" onerror="this.src=\'assets/images/logo.png\'">';
                            modalContent += '</button>';
                        }
                    });
                    
                    modalContent += '</div>';
                }
                
                modalContent += '</div>';
            });

            modalContent += '</div></div>';
        }

        // Return reasons: always show when present (especially for admin/employee order details)
        var driverReturns = order.driver_returns;
        if (driverReturns && Array.isArray(driverReturns) && driverReturns.length > 0) {
            var returnsTitle = (lang === 'ar') ? 'أسباب الإرجاع' : 'Return Reasons';
            modalContent +=
                '<div class="view-modal-item" style="margin-top: 20px;">' +
                '<div class="view-modal-label">' + returnsTitle + '</div>' +
                '<div class="view-modal-value">';

            driverReturns.forEach(function(entry) {
                var dId = entry.driver_id != null ? parseInt(entry.driver_id, 10) : 0;
                var dName = (entry.driver_name && String(entry.driver_name).trim() !== '')
                    ? String(entry.driver_name).replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    : ((lang === 'ar') ? ('سائق #' + dId) : ('Driver #' + dId));
                var reasonText = entry.reason ? String(entry.reason) : '';
                reasonText = reasonText.replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
                var driverLbl = (lang === 'ar') ? 'السائق' : 'Driver';
                var reasonLbl = (lang === 'ar') ? 'سبب الإرجاع' : 'Return reason';
                modalContent +=
                    '<div style="margin-bottom: 10px; padding: 12px; background: #fff8e1; border-radius: 8px; border-left: 4px solid #ff9800;">' +
                    '<div style="font-size: 14px; margin-bottom: 6px;"><strong>' + driverLbl + ':</strong> ' + dName + '</div>' +
                    '<div style="font-size: 13px; color: #444;"><strong>' + reasonLbl + ':</strong> ' + (reasonText || '—') + '</div>' +
                    '</div>';
            });
            modalContent += '</div></div>';
        }
        
        // Status Change Button
        var currentStatusId = order.status_id || 0;
        var isFarmOrderForStatus = isFarmOrderInView;
        var nextStatusId = null;
        var nextStatusName = '';
        var nextStatusColor = null;
        
        // Status color mapping (based on add_color_to_statuses.sql)
        var statusColors = {
            1: '#FF0000', // قيد العمل - Red
            2: '#0000FF', // جاهز - Blue
            3: '#A52A2A', // جاري التوصيل - Brown
            9: '#8B4513', // جاري التوصيل داخلي
            10: '#CD853F', // جاري التوصيل خارجي
            4: '#008000', // تم الاستلام - Green
            5: '#FFFF00', // ملغي - Yellow
            6: '#FFA500', // معلق - Orange
            7: '#808080', // مرفوض - Gray
            8: '#4CAF50'  // تم الحجز - Green
        };
        
        // Determine next status based on current status (ASC order)
        if (currentStatusId == 1) {
            // From "قيد العمل" (1) to "جاهز" (2)
            nextStatusId = 2;
            nextStatusName = 'جاهز';
            nextStatusColor = statusColors[2] || '#0000FF';
        } else if (currentStatusId == 2) {
            if (isFarmOrderForStatus) {
                // Farms have no delivery/driver flow: جاهز -> تم الاستلام
                nextStatusId = 4;
                nextStatusName = 'تم الاستلام';
                nextStatusColor = statusColors[4] || '#008000';
            } else {
                // Non-farm: جاهز -> choose internal/external delivery (9/10)
                nextStatusId = null;
            }
        } else if (currentStatusId == 3 || currentStatusId == 9 || currentStatusId == 10) {
            // Delivery (legacy/new) -> Delivered
            nextStatusId = 4;
            nextStatusName = 'تم الاستلام';
            nextStatusColor = statusColors[4] || '#008000';
        } else if (currentStatusId == 8) {
            // Farm reservation booked -> delivered/received
            if (isFarmOrderForStatus) {
                nextStatusId = 4;
                nextStatusName = 'تم الاستلام';
                nextStatusColor = statusColors[4] || '#008000';
            } else {
                // Safe fallback for non-farm rows carrying status 8
                nextStatusId = 2;
                nextStatusName = 'جاهز';
                nextStatusColor = statusColors[2] || '#0000FF';
            }
        }
        
        var showCancelBtn = userData && parseInt(userData.user_type_id) === 1 && currentStatusId != 5 && currentStatusId != 7;
        // For farm reservations, hide change-status buttons (keep cancel button logic intact).
        var showStatusChangeControls = !isFarmOrderForStatus && ((nextStatusId && nextStatusColor) || currentStatusId == 2);
        if (showStatusChangeControls || showCancelBtn) {
            modalContent += '<div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #e0e0e0; text-align: center; display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; align-items: center;">';
            if (currentStatusId == 2 && !isFarmOrderForStatus) {
                var internalColor = statusColors[9] || '#8B4513';
                var externalColor = statusColors[10] || '#CD853F';
                var internalDark = getDarkerColor(internalColor);
                var externalDark = getDarkerColor(externalColor);
                modalContent += '<button id="changeOrderStatusBtnInternal" data-order-id="' + order.order_id + '" data-current-status="' + currentStatusId + '" data-next-status="9" data-requires-drivers="1" style="padding: 12px 20px; background: linear-gradient(135deg, ' + internalColor + ' 0%, ' + internalDark + ' 100%); color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);">تغيير الحالة إلى جاري التوصيل داخلي</button>';
                modalContent += '<button id="changeOrderStatusBtnExternal" data-order-id="' + order.order_id + '" data-current-status="' + currentStatusId + '" data-next-status="10" data-requires-drivers="1" style="padding: 12px 20px; background: linear-gradient(135deg, ' + externalColor + ' 0%, ' + externalDark + ' 100%); color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);">تغيير الحالة إلى جاري التوصيل خارجي</button>';
            } else if (!isFarmOrderForStatus && nextStatusId && nextStatusColor) {
                var changeStatusLabel = (getTranslation('change_status_to') || 'Change Status To').replace(/_/g, ' ');
                var changeStatusText = changeStatusLabel + ' ' + nextStatusName;
                var textColor = '#fff';
                if (nextStatusId == 5) {
                    textColor = '#333';
                }
                var baseColor = nextStatusColor;
                var darkerColor = getDarkerColor(baseColor);
                modalContent += '<button id="changeOrderStatusBtn" data-order-id="' + order.order_id + '" data-current-status="' + currentStatusId + '" data-next-status="' + nextStatusId + '" style="padding: 12px 32px; background: linear-gradient(135deg, ' + baseColor + ' 0%, ' + darkerColor + ' 100%); color: ' + textColor + '; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); transition: all 0.3s ease;">';
                modalContent += changeStatusText;
                modalContent += '</button>';
            }
            if (showCancelBtn) {
                var cancelLabel = getTranslation('cancel_order') || 'ملغي';
                if (cancelLabel === 'cancel_order') cancelLabel = 'Cancel Order';
                modalContent += '<button type="button" id="cancelOrderBtn" class="btn btn-outline-danger" data-order-id="' + order.order_id + '" style="padding: 12px 32px; font-size: 16px; font-weight: 600; cursor: pointer; border-radius: 8px; border: 2px solid #dc3545; background: transparent; color: #dc3545;">' + cancelLabel + '</button>';
            }
        }
        modalContent += '</div>';
        
        $('#viewModalBody').html(modalContent);
        $('#viewModal').show();
        
        // Handle image loading errors - show fallback button if image fails to load
        $('.attachment-image-thumbnail').on('error', function() {
            $(this).hide();
            $(this).siblings('.attachment-fallback-btn').show();
        });
        
        // Store current order data for status update
        $('#viewModal').data('currentOrder', order);
    }
    
    // Print order as PDF (using pdfmake) - for the order currently shown in the modal
    function printOrderAsPdf(order) {
        if (!order || typeof pdfMake === 'undefined') {
            if (typeof pdfMake === 'undefined') showToast(getTranslation('error') || 'Error', 'error');
            return;
        }
        var lang = getCurrentLang();
        var isRtl = (lang === 'ar' || document.documentElement.getAttribute('dir') === 'rtl');
        var orderNum = (order.serial || order.order_id || '').toString();
        var orderNumberLabel = (getTranslation('order_number') || 'Order Number').replace(/_/g, ' ');
        var dateLabel = (getTranslation('order_date') || (lang === 'ar' ? 'تاريخ استلام الطلب' : 'Order receipt date')).replace(/_/g, ' ');
        var customerLabel = (getTranslation('customer') || 'Customer').replace(/_/g, ' ');
        var phoneLabel = (getTranslation('phone_number') || 'Phone').replace(/_/g, ' ');
        var addressLabel = (getTranslation('address') || 'Address').replace(/_/g, ' ');
        var notesLabel = (getTranslation('notes') || 'Notes').replace(/_/g, ' ');
        var productLabel = (getTranslation('product') || 'Product').replace(/_/g, ' ');
        var priceLabel = (getTranslation('price') || 'Price').replace(/_/g, ' ');
        var totalLabel = (getTranslation('total') || 'Total').replace(/_/g, ' ');
        var statusLabel = (getTranslation('order_status') || 'Status').replace(/_/g, ' ');
        var orderDate = (order.order_date || '').toString().split(' ')[0] || '-';
        var total = parseFloat(order.total || 0).toFixed(2) + ' JOD';
        var content = [];
        content.push({ text: orderNumberLabel + ' #' + orderNum, style: 'header', alignment: isRtl ? 'right' : 'left' });
        content.push({ text: dateLabel + ': ' + orderDate, margin: [0, 4, 0, 0], alignment: isRtl ? 'right' : 'left' });
        content.push({ text: statusLabel + ': ' + (getLocalizedOrderStatusName(order) || '-'), margin: [0, 2, 0, 0], alignment: isRtl ? 'right' : 'left' });
        content.push({ text: customerLabel + ': ' + (order.client_name || '-'), margin: [0, 2, 0, 8], alignment: isRtl ? 'right' : 'left' });
        content.push({ text: phoneLabel + ': ' + (order.phone || '-'), margin: [0, 0, 0, 2], alignment: isRtl ? 'right' : 'left' });
        content.push({ text: addressLabel + ': ' + (order.address || '-'), margin: [0, 0, 0, 8], alignment: isRtl ? 'right' : 'left' });
        if (order.latitude != null && order.longitude != null && order.latitude !== '' && order.longitude !== '') {
            var lat = parseFloat(order.latitude), lng = parseFloat(order.longitude);
            if (!isNaN(lat) && !isNaN(lng)) {
                var locationLabel = (getTranslation('location') || 'Location').replace(/_/g, ' ');
                content.push({ text: locationLabel + ': ' + lat + ', ' + lng + ' (https://www.google.com/maps?q=' + lat + ',' + lng + ')', margin: [0, 0, 0, 8], alignment: isRtl ? 'right' : 'left', fontSize: 10 });
            }
        }
        if (order.note) {
            content.push({ text: notesLabel + ': ' + order.note, margin: [0, 0, 0, 8], alignment: isRtl ? 'right' : 'left' });
        }
        var tableBody = [[productLabel, priceLabel + ' (JOD)']];
        if (order.details && order.details.length > 0) {
            order.details.forEach(function(d) {
                var name = d.product_name || productLabel + ' #' + (tableBody.length);
                var price = parseFloat(d.price || 0).toFixed(2);
                tableBody.push([name, price]);
            });
        }
        content.push({
            table: {
                headerRows: 1,
                widths: ['*', 80],
                body: tableBody
            },
            layout: 'lightHorizontalLines',
            margin: [0, 8, 0, 8]
        });
        content.push({ text: totalLabel + ': ' + total, style: 'totalRow', alignment: isRtl ? 'right' : 'left' });
        var docDef = {
            pageSize: 'A4',
            pageMargins: [40, 60, 40, 60],
            defaultStyle: { fontSize: 11, alignment: isRtl ? 'right' : 'left' },
            styles: {
                header: { fontSize: 18, bold: true },
                totalRow: { fontSize: 12, bold: true, margin: [0, 4, 0, 0] }
            },
            content: content
        };
        pdfMake.createPdf(docDef).download('order-' + orderNum + '.pdf');
    }
    
    $(document).on('click', '#printOrderPdfBtn', function() {
        var order = $('#viewModal').data('currentOrder');
        printOrderAsPdf(order);
    });
    
    // Close modal
    $('#closeViewModal, #viewModal').on('click', function(e) {
        if (e.target === this || $(e.target).hasClass('view-modal-close') || $(e.target).hasClass('view-modal')) {
            $('#viewModal').hide();
        }
    });
    
    // Close attachment modal
    $('#closeAttachmentModal, #attachmentModal').on('click', function(e) {
        if (e.target === this || $(e.target).hasClass('view-modal-close') || $(e.target).hasClass('view-modal')) {
            $('#attachmentModal').hide();
        }
    });
    
    // Handle attachment button click
    $(document).on('click', '.view-attachment-btn', function(e) {
        e.stopPropagation();
        var attachmentUrl = $(this).data('attachment-url');
        var isImage = $(this).data('is-image') === true || $(this).data('is-image') === 'true';
        var fileName = $(this).data('file-name') || 'attachment';
        
        var attachmentContent = '';
        
        if (isImage) {
            // Display image
            var errorLoadingImage = getTranslation('error_loading_image') || 'Error loading image';
            attachmentContent = '<img src="' + attachmentUrl + '" alt="' + fileName + '" class="attachment-preview-image" onerror="this.parentElement.innerHTML=\'<p style=\'color: #f44336;\'>' + errorLoadingImage + '</p>\'">';
        } else {
            // Display download link for non-image files
            var fileType = fileName.split('.').pop().toUpperCase();
            attachmentContent = '<div style="padding: 40px;">';
            attachmentContent += '<i class="material-icons" style="font-size: 64px; color: #999; margin-bottom: 20px;">insert_drive_file</i>';
            var fileTypeLabel = getTranslation('file_type') || 'File Type';
            attachmentContent += '<p style="font-size: 18px; color: #666; margin-bottom: 10px;">' + fileName + '</p>';
            attachmentContent += '<p style="font-size: 14px; color: #999; margin-bottom: 20px;">' + fileTypeLabel + ': ' + fileType + '</p>';
            attachmentContent += '<a href="' + attachmentUrl + '" download="' + fileName + '" class="attachment-download-link">';
            attachmentContent += '<i class="material-icons" style="font-size: 20px; vertical-align: middle; margin-right: 8px;">download</i>';
            attachmentContent += (getTranslation('download') || 'Download') + ' ' + fileName;
            attachmentContent += '</a>';
            attachmentContent += '</div>';
        }
        
        $('#attachmentModalBody').html(attachmentContent);
        $('#attachmentModal').show();
    });

    function renderDeliveryDriversTable() {
        var $tbody = $('#deliveryDriversTableBody');
        if (!$tbody.length) return;

        if (!filteredDeliveryDrivers.length) {
            $tbody.html('<tr><td colspan="5" style="text-align:center; padding:20px; color:#888;">لا يوجد سائقون مطابقون.</td></tr>');
            $('#selectedDriversCount').text('0 محدد');
            $('#selectAllDeliveryDrivers').prop('checked', false);
            return;
        }

        var rows = '';
        filteredDeliveryDrivers.forEach(function(driver) {
            var checkedAttr = (deliverySelectionContext && deliverySelectionContext.selectedIds[driver.id]) ? 'checked' : '';
            rows += '<tr>';
            rows += '<td style="padding:10px; border-bottom:1px solid #eee; text-align:center;"><input type="checkbox" class="delivery-driver-checkbox" data-driver-id="' + driver.id + '" ' + checkedAttr + ' style="accent-color:#1976d2; border:1px solid #1976d2;"></td>';
            rows += '<td style="padding:10px; border-bottom:1px solid #eee;">' + (driver.name || '-') + '</td>';
            rows += '<td style="padding:10px; border-bottom:1px solid #eee;">' + (driver.phone || '-') + '</td>';
            rows += '<td style="padding:10px; border-bottom:1px solid #eee;">' + (driver.car_type || '-') + '</td>';
            rows += '<td style="padding:10px; border-bottom:1px solid #eee;">' + (driver.car_number || '-') + '</td>';
            rows += '</tr>';
        });
        $tbody.html(rows);
        updateSelectedDriversInfo();
    }

    function applyDeliveryDriversFilters() {
        var nameFilter = ($('#driverFilterName').val() || '').toLowerCase().trim();
        var phoneFilter = ($('#driverFilterPhone').val() || '').toLowerCase().trim();
        var carTypeFilter = ($('#driverFilterCarType').val() || '').toLowerCase().trim();
        var carNumberFilter = ($('#driverFilterCarNumber').val() || '').toLowerCase().trim();

        filteredDeliveryDrivers = allDeliveryDrivers.filter(function(driver) {
            var name = String(driver.name || '').toLowerCase();
            var phone = String(driver.phone || '').toLowerCase();
            var carType = String(driver.car_type || '').toLowerCase();
            var carNumber = String(driver.car_number || '').toLowerCase();
            return (!nameFilter || name.indexOf(nameFilter) !== -1) &&
                   (!phoneFilter || phone.indexOf(phoneFilter) !== -1) &&
                   (!carTypeFilter || carType.indexOf(carTypeFilter) !== -1) &&
                   (!carNumberFilter || carNumber.indexOf(carNumberFilter) !== -1);
        });

        renderDeliveryDriversTable();
    }

    function updateSelectedDriversInfo() {
        if (!deliverySelectionContext) return;
        var selectedCount = Object.keys(deliverySelectionContext.selectedIds).length;
        $('#selectedDriversCount').text(selectedCount + ' محدد');
        var allVisibleSelected = filteredDeliveryDrivers.length > 0 && filteredDeliveryDrivers.every(function(driver) {
            return !!deliverySelectionContext.selectedIds[driver.id];
        });
        $('#selectAllDeliveryDrivers').prop('checked', allVisibleSelected);
    }

    function openDeliveryDriversModal(orderId, nextStatusId, $sourceBtn, originalBtnText, userData) {
        deliverySelectionContext = {
            orderId: orderId,
            nextStatusId: nextStatusId,
            sourceBtn: $sourceBtn,
            originalBtnText: originalBtnText,
            userData: userData,
            selectedIds: {}
        };
        allDeliveryDrivers = [];
        filteredDeliveryDrivers = [];
        $('#deliveryDriversError').hide().text('');
        $('#deliveryDriversTableBody').html('<tr><td colspan="5" style="text-align:center; padding:20px; color:#888;">جاري تحميل السائقين...</td></tr>');
        $('#driverFilterName, #driverFilterPhone, #driverFilterCarType, #driverFilterCarNumber').val('');
        $('#selectAllDeliveryDrivers').prop('checked', false);
        $('#selectedDriversCount').text('0 محدد');
        $('#deliveryDriversModal').addClass('show').css('display', 'flex');

        var formData = new FormData();
        if (parseInt(nextStatusId, 10) === 9) {
            formData.append('driver_type', 'سائق داخلي');
        } else if (parseInt(nextStatusId, 10) === 10) {
            formData.append('driver_type', 'سائق خارجي');
        }

        $.ajax({
            url: API_BASE + 'drivers_fetch_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status !== 'success' || !Array.isArray(response.data)) {
                    $('#deliveryDriversTableBody').html('<tr><td colspan="5" style="text-align:center; padding:20px; color:#c62828;">فشل تحميل السائقين.</td></tr>');
                    return;
                }
                allDeliveryDrivers = response.data;
                filteredDeliveryDrivers = allDeliveryDrivers.slice();
                renderDeliveryDriversTable();
            },
            error: function() {
                $('#deliveryDriversTableBody').html('<tr><td colspan="5" style="text-align:center; padding:20px; color:#c62828;">فشل تحميل السائقين.</td></tr>');
            }
        });
    }

    function renderManualAssignDriverSelect() {
        var $select = $('#manualAssignDriverSelect');
        if (!$select.length) return;
        var i18n = getManualAssignI18n();
        $select.empty();
        $select.append('<option value="">' + i18n.selectPlaceholder + '</option>');

        if (!allManualAssignDrivers.length) {
            $select.append('<option value="">' + i18n.noDrivers + '</option>');
            return;
        }

        allManualAssignDrivers.forEach(function(driver) {
            var label = (driver.name || '-') + ' - ' + (driver.phone || '-') + ' - ' + (driver.driver_type || '-');
            $select.append('<option value="' + driver.id + '">' + label + '</option>');
        });

        if (manualAssignContext && manualAssignContext.selectedDriverId) {
            $select.val(String(manualAssignContext.selectedDriverId));
        }

        initManualAssignDriverSelect2(i18n);
    }

    function initManualAssignDriverSelect2(i18n) {
        var $select = $('#manualAssignDriverSelect');
        if (!$select.length || typeof $select.select2 !== 'function') return;

        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }

        $select.select2({
            placeholder: i18n.selectPlaceholder,
            allowClear: true,
            width: '100%',
            dropdownParent: $('#manualAssignDriverModal'),
            language: {
                noResults: function() {
                    return i18n.noDrivers;
                },
                searching: function() {
                    return i18n.loadingDrivers;
                }
            }
        });
    }

    function getManualAssignI18n() {
        var htmlLang = (document.documentElement.getAttribute('lang') || '').toLowerCase();
        var htmlDir = (document.documentElement.getAttribute('dir') || '').toLowerCase();
        var isArabic = (htmlDir === 'rtl') || htmlLang.indexOf('ar') === 0 || (getCurrentLang() === 'ar');

        // Force Arabic copy when UI is RTL/Arabic, even if TranslationSystem returns English.
        if (isArabic) {
            return {
                modalTitle: 'تعيين السائق اليدوي',
                selectLabel: 'اختر السائق',
                selectPlaceholder: 'اختر السائق',
                loadingDrivers: 'جاري تحميل السائقين...',
                loadingFailed: 'فشل تحميل السائقين',
                noDrivers: 'لا يوجد سائقون',
                assignButton: 'تعيين',
                cancelButton: 'إلغاء',
                chooseFirst: 'الرجاء اختيار سائق أولاً.',
                assignFailed: 'تعذر تعيين السائق.',
                assignSuccess: 'تم تعيين السائق بنجاح.',
                assignTooltip: 'تعيين السائق اليدوي'
            };
        }

        return {
            modalTitle: getTranslation('manual_driver_assignment') || 'Manual Driver Assignment',
            selectLabel: getTranslation('select_driver') || 'Select Driver',
            selectPlaceholder: getTranslation('select_driver') || 'Select Driver',
            loadingDrivers: getTranslation('loading_drivers') || 'Loading drivers...',
            loadingFailed: getTranslation('failed_load_drivers') || 'Failed to load drivers',
            noDrivers: getTranslation('no_matching_drivers') || 'No drivers found',
            assignButton: getTranslation('assign_driver') || 'Assign',
            cancelButton: getTranslation('cancel') || 'Cancel',
            chooseFirst: getTranslation('please_select_driver_first') || 'Please select a driver first.',
            assignFailed: getTranslation('failed_assign_driver') || 'Failed to assign driver.',
            assignSuccess: getTranslation('driver_assigned_successfully') || 'Driver assigned successfully.',
            assignTooltip: getTranslation('manual_assign_driver') || 'Manual driver assignment'
        };
    }

    function openManualAssignDriverModal(orderId) {
        manualAssignContext = {
            orderId: orderId,
            selectedDriverId: null
        };
        var i18n = getManualAssignI18n();
        allManualAssignDrivers = [];
        $('#manualAssignDriverError').hide().text('');
        $('#manualAssignDriverModalTitle').text(i18n.modalTitle);
        $('#manualAssignDriverSelectLabel').text(i18n.selectLabel);
        $('#cancelManualAssignDriverBtn').text(i18n.cancelButton);
        $('#manualAssignDriverSelect').html('<option value="">' + i18n.loadingDrivers + '</option>');
        initManualAssignDriverSelect2(i18n);
        $('#confirmManualAssignDriverBtn').prop('disabled', false).text(i18n.assignButton);
        $('#manualAssignDriverModal').addClass('show').css('display', 'flex');

        $.ajax({
            url: API_BASE + 'drivers_fetch_api.php',
            type: 'POST',
            data: new FormData(),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status !== 'success' || !Array.isArray(response.data)) {
                    $('#manualAssignDriverSelect').html('<option value="">' + i18n.loadingFailed + '</option>');
                    initManualAssignDriverSelect2(i18n);
                    return;
                }
                allManualAssignDrivers = response.data;
                renderManualAssignDriverSelect();
            },
            error: function() {
                $('#manualAssignDriverSelect').html('<option value="">' + i18n.loadingFailed + '</option>');
                initManualAssignDriverSelect2(i18n);
            }
        });
    }

    function assignDriverDirectly(orderId, driverId) {
        var i18n = getManualAssignI18n();
        var formData = new FormData();
        formData.append('order_id', orderId);
        formData.append('driver_id', driverId);

        $('#confirmManualAssignDriverBtn').prop('disabled', true).text(getTranslation('updating') || 'Updating...');

        $.ajax({
            url: API_BASE + 'orders_driver_assign_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    if ($('#manualAssignDriverSelect').hasClass('select2-hidden-accessible')) {
                        $('#manualAssignDriverSelect').select2('destroy');
                    }
                    $('#manualAssignDriverModal').removeClass('show').hide();
                    manualAssignContext = null;
                    showToast(response.message || i18n.assignSuccess, 'success');

                    var activeTab = $('#categoryTabs a.active');
                    if (activeTab.length) {
                        var categoryId = activeTab.attr('data-category-id');
                        if (categoryId) {
                            var tableId = 'categoryTable-' + categoryId;
                            if (dataTableInstances[tableId]) {
                                fetchCategoryData(categoryId, dataTableInstances[tableId]);
                            }
                        }
                    }
                } else {
                    $('#confirmManualAssignDriverBtn').prop('disabled', false).text(i18n.assignButton);
                    $('#manualAssignDriverError').text(response.message || i18n.assignFailed).show();
                }
            },
            error: function(xhr) {
                $('#confirmManualAssignDriverBtn').prop('disabled', false).text(i18n.assignButton);
                var msg = i18n.assignFailed;
                try {
                    var parsed = JSON.parse(xhr.responseText || '{}');
                    if (parsed.message) msg = parsed.message;
                } catch (e) {}
                $('#manualAssignDriverError').text(msg).show();
            }
        });
    }
    
    // Proceed with status change (extracted from click handler)
    function proceedWithStatusChange(orderId, nextStatusId, $btn, originalBtnText, userData, rejectReason, potentialDriverIds) {
        
        // Disable button during request
        $btn.prop('disabled', true).text(getTranslation('updating') || 'Updating...');
        
        // Update order status
        var formData = new FormData();
        formData.append('order_id', orderId);
        formData.append('status_id', nextStatusId);
        formData.append('user_id', userData.id);
        if (Array.isArray(potentialDriverIds) && potentialDriverIds.length > 0) {
            formData.append('potential_driver_ids', JSON.stringify(potentialDriverIds));
        }
        if (rejectReason !== undefined && rejectReason !== null && String(rejectReason).trim() !== '') {
            formData.append('reject_reason', String(rejectReason).trim());
        }
        
        $.ajax({
            url: API_BASE + 'orders_status_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Refresh order data
                    var refreshFormData = new FormData();
                    refreshFormData.append('order_id', orderId);
                    
                    $.ajax({
                        url: API_BASE + 'orders_fetch_api.php',
                        type: 'POST',
                        data: refreshFormData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        success: function(refreshResponse) {
                            if (refreshResponse.status === 'success' && refreshResponse.data && refreshResponse.data.length > 0) {
                                // Update modal with new data
                                displayViewModal(refreshResponse.data[0]);
                                
                                // Refresh the DataTable - find active category tab
                                var activeTab = $('#categoryTabs a.active');
                                if (activeTab.length) {
                                    var categoryId = activeTab.attr('data-category-id');
                                    if (categoryId) {
                                        var tableId = 'categoryTable-' + categoryId;
                                        if (dataTableInstances[tableId]) {
                                            fetchCategoryData(categoryId, dataTableInstances[tableId]);
                                        }
                                    }
                                }
                                
                                showToast(getTranslation('status_updated_successfully') || 'Order status updated successfully', 'success');
                            }
                        },
                        error: function() {
                            showToast(getTranslation('status_updated_but_refresh_failed') || 'Status updated but failed to refresh order details', 'warning');
                        }
                    });
                } else {
                    showToast(response.message || getTranslation('error_updating_status') || 'Error updating order status', 'error');
                    $btn.prop('disabled', false).text(originalBtnText);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error updating order status:', error);
                var errorMsg = getTranslation('error_updating_status') || 'Error updating order status';
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMsg = response.message;
                    }
                } catch(e) {
                    // Use default error message
                }
                showToast(errorMsg, 'error');
                $btn.prop('disabled', false).text(originalBtnText);
            }
        });
    }
    
    // Handle status change button click
    $(document).on('click', '#changeOrderStatusBtn, #changeOrderStatusBtnInternal, #changeOrderStatusBtnExternal', function() {
        var $btn = $(this);
        var orderId = $btn.data('order-id');
        var nextStatusId = $btn.data('next-status');
        var requiresDrivers = String($btn.data('requires-drivers') || '0') === '1';
        
        if (!orderId || !nextStatusId) {
            showToast(getTranslation('error_occurred') || 'Error occurred', 'error');
            return;
        }
        
        // Get current user
        var userData = checkUserAccess();
        if (!userData) return;
        
        // Store original button text
        var originalBtnText = $btn.text();
        
        // For delivery to internal (9) or external (10): go straight to driver table — no confirm modal
        if (requiresDrivers) {
            openDeliveryDriversModal(orderId, nextStatusId, $btn, originalBtnText, userData);
            return;
        }
        
        var confirmMsg = getTranslation('confirm_status_change') || 'Are you sure you want to change the order status?';
        var confirmTitle = getTranslation('confirm') || 'Confirm';
        
        showConfirm(confirmMsg, confirmTitle, function() {
            proceedWithStatusChange(orderId, nextStatusId, $btn, originalBtnText, userData);
        }, function() {
            // User cancelled - do nothing
        });
        
        return;
    });

    $(document).on('input', '#driverFilterName, #driverFilterPhone, #driverFilterCarType, #driverFilterCarNumber', function() {
        applyDeliveryDriversFilters();
    });

    $(document).on('change', '.delivery-driver-checkbox', function() {
        if (!deliverySelectionContext) return;
        var driverId = parseInt($(this).data('driver-id'), 10);
        if (isNaN(driverId)) return;
        if ($(this).is(':checked')) {
            deliverySelectionContext.selectedIds[driverId] = true;
        } else {
            delete deliverySelectionContext.selectedIds[driverId];
        }
        updateSelectedDriversInfo();
    });

    $(document).on('change', '#selectAllDeliveryDrivers', function() {
        if (!deliverySelectionContext) return;
        var shouldSelect = $(this).is(':checked');
        filteredDeliveryDrivers.forEach(function(driver) {
            if (shouldSelect) {
                deliverySelectionContext.selectedIds[driver.id] = true;
            } else {
                delete deliverySelectionContext.selectedIds[driver.id];
            }
        });
        renderDeliveryDriversTable();
    });

    $(document).on('click', '#closeDeliveryDriversModal, #cancelDeliveryDriversBtn', function() {
        $('#deliveryDriversModal').removeClass('show').hide();
        deliverySelectionContext = null;
    });

    $(document).on('click', '#deliveryDriversModal', function(e) {
        if (e.target === this || $(e.target).hasClass('payment-modal')) {
            $('#deliveryDriversModal').removeClass('show').hide();
            deliverySelectionContext = null;
        }
    });

    $(document).on('click', '#confirmDeliveryDriversBtn', function() {
        if (!deliverySelectionContext) return;
        var selectedIds = Object.keys(deliverySelectionContext.selectedIds).map(function(id) {
            return parseInt(id, 10);
        }).filter(function(id) { return !isNaN(id); });

        if (!selectedIds.length) {
            $('#deliveryDriversError').text('الرجاء تحديد سائق واحد على الأقل.').show();
            return;
        }

        $('#deliveryDriversError').hide().text('');
        $('#deliveryDriversModal').removeClass('show').hide();

        proceedWithStatusChange(
            deliverySelectionContext.orderId,
            deliverySelectionContext.nextStatusId,
            deliverySelectionContext.sourceBtn,
            deliverySelectionContext.originalBtnText,
            deliverySelectionContext.userData,
            null,
            selectedIds
        );
        deliverySelectionContext = null;
    });

    $(document).on('click', '.btn-assign-driver', function() {
        var orderId = parseInt($(this).attr('data-order-id'), 10);
        if (isNaN(orderId) || orderId <= 0) {
            showToast(getTranslation('error_occurred') || 'Error occurred', 'error');
            return;
        }
        openManualAssignDriverModal(orderId);
    });

    $(document).on('change', '#manualAssignDriverSelect', function() {
        if (!manualAssignContext) return;
        var driverId = parseInt($(this).val(), 10);
        if (!isNaN(driverId)) {
            manualAssignContext.selectedDriverId = driverId;
        } else {
            manualAssignContext.selectedDriverId = null;
        }
        if (manualAssignContext.selectedDriverId !== null) {
            $('#manualAssignDriverError').hide().text('');
        }
    });

    $(document).on('click', '#closeManualAssignDriverModal, #cancelManualAssignDriverBtn', function() {
        if ($('#manualAssignDriverSelect').hasClass('select2-hidden-accessible')) {
            $('#manualAssignDriverSelect').select2('destroy');
        }
        $('#manualAssignDriverModal').removeClass('show').hide();
        manualAssignContext = null;
    });

    $(document).on('click', '#manualAssignDriverModal', function(e) {
        if (e.target === this || $(e.target).hasClass('payment-modal')) {
            if ($('#manualAssignDriverSelect').hasClass('select2-hidden-accessible')) {
                $('#manualAssignDriverSelect').select2('destroy');
            }
            $('#manualAssignDriverModal').removeClass('show').hide();
            manualAssignContext = null;
        }
    });

    $(document).on('click', '#confirmManualAssignDriverBtn', function() {
        if (!manualAssignContext) return;
        var i18n = getManualAssignI18n();
        var selectedDriverId = parseInt(manualAssignContext.selectedDriverId, 10);
        if (isNaN(selectedDriverId) || selectedDriverId <= 0) {
            $('#manualAssignDriverError').text(i18n.chooseFirst).show();
            return;
        }
        $('#manualAssignDriverError').hide().text('');
        assignDriverDirectly(manualAssignContext.orderId, selectedDriverId);
    });
    
    // Handle cancel order button click (admin only - status 5 ملغي) - open cancel reason modal
    $(document).on('click', '#cancelOrderBtn', function() {
        var $btn = $(this);
        var orderId = $btn.data('order-id');
        
        if (!orderId) {
            showToast(getTranslation('error_occurred') || 'Error occurred', 'error');
            return;
        }
        
        var userData = checkUserAccess();
        if (!userData || parseInt(userData.user_type_id) !== 1) {
            showToast(getTranslation('access_denied') || 'Access denied', 'error');
            return;
        }
        
        var originalBtnText = $btn.text();
        $('#cancelReasonModal').data('cancelOrderId', orderId).data('cancelOrderBtn', $btn).data('cancelOrderOriginalText', originalBtnText).data('cancelOrderUserData', userData);
        $('#cancelReasonInput').val('');
        $('#cancelReasonCharCount').text('0 / 255');
        $('#cancelReasonError').hide().text('');
        $('#confirmCancelReasonBtn').prop('disabled', false).text(getTranslation('cancel_order') || 'ملغي');
        // Set modal texts from current language so Cancel Reason is translated when lang is Arabic
        $('#cancelReasonModalTitle').text(getTranslation('cancel_reason') || 'سبب الإلغاء');
        $('#cancelReasonRequiredText').text(getTranslation('cancel_reason_required') || 'الرجاء إدخال سبب إلغاء هذا الطلب.');
        $('#cancelReasonInput').attr('placeholder', getTranslation('cancel_reason_placeholder') || 'اكتب سبب الإلغاء هنا...');
        $('#cancelCancelReasonBtn').text(getTranslation('cancel') || 'إلغاء');
        $('#confirmCancelReasonBtn').text(getTranslation('cancel_order') || 'ملغي');
        $('#cancelReasonModal').addClass('show').css('display', 'flex');
        setTimeout(function() { $('#cancelReasonInput').focus(); }, 100);
    });
    
    // Cancel reason modal - character counter
    $(document).on('input', '#cancelReasonInput', function() {
        var length = $(this).val().length;
        $('#cancelReasonCharCount').text(length + ' / 255');
        if (length > 255) {
            $(this).val($(this).val().substring(0, 255));
            $('#cancelReasonCharCount').text('255 / 255');
        }
    });
    
    // Cancel reason modal - close (cancel button)
    $(document).on('click', '#cancelCancelReasonBtn', function() {
        $('#cancelReasonModal').removeClass('show').hide();
        $('#cancelReasonInput').val('');
        $('#cancelReasonError').hide().text('');
    });
    
    // Cancel reason modal - confirm (submit reason)
    $(document).on('click', '#confirmCancelReasonBtn', function() {
        var orderId = $('#cancelReasonModal').data('cancelOrderId');
        var $btn = $('#cancelReasonModal').data('cancelOrderBtn');
        var originalBtnText = $('#cancelReasonModal').data('cancelOrderOriginalText');
        var userData = $('#cancelReasonModal').data('cancelOrderUserData');
        var reason = $('#cancelReasonInput').val().trim();
        
        var errMsg = getTranslation('please_enter_cancel_reason') || 'Please enter a reason for cancellation';
        if (errMsg === 'please_enter_cancel_reason') errMsg = 'الرجاء إدخال سبب الإلغاء';
        if (!reason) {
            $('#cancelReasonError').text(errMsg).show();
            $('#cancelReasonInput').focus();
            return;
        }
        if (reason.length > 255) {
            $('#cancelReasonError').text(getTranslation('reason_max_255') || 'السبب لا يجب أن يتجاوز 255 حرفاً').show();
            $('#cancelReasonInput').focus();
            return;
        }
        
        $('#cancelReasonError').hide();
        var updatingText = getTranslation('updating') || 'Updating...';
        $(this).prop('disabled', true).text(updatingText);
        
        $('#cancelReasonModal').removeClass('show').hide();
        proceedWithStatusChange(orderId, 5, $btn, originalBtnText, userData, reason);
    });
    
    // Cancel reason modal - close on overlay click
    $(document).on('click', '#cancelReasonModal', function(e) {
        if (e.target === this || $(e.target).hasClass('payment-modal')) {
            $(this).removeClass('show').hide();
            $('#cancelReasonInput').val('');
            $('#cancelReasonError').hide().text('');
        }
    });
    
    // Cancel reason modal - close on Escape
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $('#cancelReasonModal').hasClass('show')) {
            $('#cancelReasonModal').removeClass('show').hide();
            $('#cancelReasonInput').val('');
            $('#cancelReasonError').hide().text('');
        }
    });
    
    // Store original updateTranslations function (only once)
    var originalUpdateTranslationsStored = false;
    
    // Initialize on page load
    $(document).ready(function() {
        try {
            if (checkUserAccess()) {
                // Set up translation override only once
                if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function' && !originalUpdateTranslationsStored) {
                    // Store the original function
                    var originalUpdateTranslations = window.TranslationSystem.updateTranslations.bind(window.TranslationSystem);
                    originalUpdateTranslationsStored = true;
                    
                    // Override updateTranslations to refresh categories on language change
                    window.TranslationSystem.updateTranslations = function(lang) {
                        // Call original function first (this won't recurse because we stored the original)
                        originalUpdateTranslations(lang);
                        
                        // Update dynamic buttons
                        updateDynamicButtons();
                        
                        // Update modal title if modal is open
                        if ($('#viewModal').is(':visible')) {
                            var modalTitle = (getTranslation('view_details') || 'View Details').replace(/_/g, ' ');
                            $('#viewModalTitle').text(modalTitle);
                            
                            // Update order status label in modal header if it exists
                            var orderStatusLabel = (getTranslation('order_status') || 'Order Status').replace(/_/g, ' ');
                            $('#viewModalBody').find('.order-status-label').text(orderStatusLabel);
                        }
                        
                        // Update attachment modal title if open
                        if ($('#attachmentModal').is(':visible')) {
                            var attachmentTitle = getTranslation('attachment') || 'Attachment';
                            $('#attachmentModalTitle').text(attachmentTitle);
                        }
                        
                        // Update cancel reason modal texts (so they show correctly in Arabic/English)
                        $('#cancelReasonModalTitle').text(getTranslation('cancel_reason') || 'Cancel Reason');
                        $('#cancelReasonRequiredText').text(getTranslation('cancel_reason_required') || 'Please enter the reason for cancelling this order.');
                        $('#cancelReasonInput').attr('placeholder', getTranslation('cancel_reason_placeholder') || 'Enter cancel reason here...');
                        $('#cancelCancelReasonBtn').text(getTranslation('cancel') || 'Cancel');
                        $('#confirmCancelReasonBtn').text(getTranslation('cancel_order') || 'Cancel Order');
                        
                        // Update create order modal location map labels
                        $('#createOrderModal span[data-translate="use_my_location"]').text(getTranslation('use_my_location') || 'Use my location');
                        $('#createOrderModal [data-translate="or_pick_on_map"]').text(getTranslation('or_pick_on_map') || 'or pick on map (optional)');
                        $('#createOrderModal label[data-translate="set_location_on_map"]').text(getTranslation('set_location_on_map') || 'Set location on map (optional)');
                        $('#createOrderModal #orderMapHint').text(getTranslation('click_map_to_set_location') || 'Click on the map to set delivery location.');
                        
                        // Don't re-fetch categories on language change - just update translations
                        // Categories don't need to be re-fetched, only text needs translation
                        // This prevents excessive API calls to category_fetch_api.php
                    };
                }
                
                // Apply translations
                if (window.TranslationSystem && typeof window.TranslationSystem.updateTranslations === 'function') {
                    window.TranslationSystem.updateTranslations();
                }
                
                // Fetch categories only once on page load
                // Don't call if categories are already loaded (prevents re-fetching)
                if ($('#categoryTabs a').length === 0) {
                    fetchCategories();
                }
            } else {
                // Hide loading if user access check fails
                $('#initialLoadingContent').hide();
            }
        } catch(error) {
            console.error('Error initializing page:', error);
            // Hide loading on error
            $('#initialLoadingContent').hide();
            showErrorMessage(getTranslation('error_loading_page') || 'Error loading page. Please refresh.');
        }
    });
    
    
})(jQuery);
</script>

