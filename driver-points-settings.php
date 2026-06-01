<?php include 'header.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
    .my-account-wrapper {
        min-height: 60vh;
        padding-bottom: 80px;
    }

    .myaccount-content {
        background: #fff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .payment-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow-y: auto;
    }

    .payment-modal-content {
        background: #fff;
        margin: auto;
        width: 100%;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        border-radius: 16px;
        animation: modalFadeIn 0.25s ease;
    }

    .driver-settings-open-btn {
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        color: #fff;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .driver-settings-open-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(0,0,0,0.25);
    }
    .driver-settings-open-btn i {
        margin-right: 6px;
    }

    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(-12px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="breadcrumbs-area position-relative">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="breadcrumb-content position-relative section-content">
                    <h3 class="title-3" id="pageTitleText">اعداد نقاط السائقين</h3>
                    <ul>
                        <li><a href="index.php"><?php echo t('home'); ?></a></li>
                        <li id="pageBreadcrumbText">اعداد نقاط السائقين</li>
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
                            <h3 id="pageHeaderText">اعداد نقاط السائقين</h3>
                            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                <button id="openInternalSettingsBtn" class="driver-settings-open-btn" style="background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);">
                                    <i class="fa fa-plus"></i> <span id="openInternalSettingsBtnText">اعدادات نقاط السائقين الداخليين</span>
                                </button>
                                <button id="openExternalSettingsBtn" class="driver-settings-open-btn" style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);">
                                    <i class="fa fa-plus"></i> <span id="openExternalSettingsBtnText">اعدادات نقاط السائقين الخارجيين</span>
                                </button>
                            </div>
                        </div>

                        <div class="table-container">
                            <table class="table table-striped table-bordered" id="driverPointsSettingsTable" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th id="thType">نوع السائق</th>
                                        <th id="thFrom">من</th>
                                        <th id="thTo">إلى</th>
                                        <th id="thEffect">تأثير</th>
                                        <th id="thValue">قيمة النقاط</th>
                                        <th id="thRedeem">حد السحب</th>
                                        <th id="thPayment">حد الدفع</th>
                                        <th id="thActions">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody id="driverPointsSettingsBody">
                                    <tr><td colspan="8" style="text-align:center;">جاري التحميل...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="internalSettingsModal" class="payment-modal" style="display:none;">
    <div class="payment-modal-content" style="max-width:780px; max-height:90vh; overflow-y:auto; border-radius:16px;">
        <div class="payment-modal-header" style="background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color:#fff; padding:20px; text-align:center; font-size:20px; font-weight:600; position:relative;">
            <span id="closeInternalSettingsModal" style="position:absolute; left:20px; cursor:pointer; font-size:24px;">&times;</span>
            <div id="internalSettingsModalTitle">اعدادات نقاط السائقين الداخليين</div>
        </div>
        <div class="create-order-modal-body" style="padding:24px; background:#fff;">
            <div class="row">
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="internalFromLabel">ساري من</label><input type="date" id="internal_valid_from" class="form-control"></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="internalToLabel">ساري إلى</label><input type="date" id="internal_valid_to" class="form-control"></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="internalEffectLabel">تأثير النقاط</label><select id="internal_points_effect" class="form-control"><option value="1">زيادة</option><option value="-1">نقصان</option></select></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="internalValueLabel">قيمة النقاط</label><input type="number" min="0" id="internal_points_value" class="form-control"></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="internalRedeemLabel">حد السحب بالنقاط</label><input type="number" min="0" id="internal_redeem_limit_points" class="form-control"></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="internalPaymentLabel">حد الدفع بالنقاط</label><input type="number" min="0" id="internal_payment_limit_points" class="form-control"></div>
            </div>
            <div id="internalMsg" style="display:none; margin-top:8px; padding:10px; border-radius:8px; font-size:13px;"></div>
        </div>
        <div class="payment-modal-footer" style="display:flex; gap:12px; padding: 16px 24px; background:#fafafa; border-top:1px solid #e8e8e8;">
            <button id="clearInternalBtn" type="button" style="flex:1; background:#f5f5f5; border:1px solid #ddd; border-radius:8px; padding:12px;">مسح</button>
            <button id="saveInternalBtn" type="button" style="flex:1; background:linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color:#fff; border:none; border-radius:8px; padding:12px;">حفظ</button>
        </div>
    </div>
</div>

<div id="externalSettingsModal" class="payment-modal" style="display:none;">
    <div class="payment-modal-content" style="max-width:780px; max-height:90vh; overflow-y:auto; border-radius:16px;">
        <div class="payment-modal-header" style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%); color:#fff; padding:20px; text-align:center; font-size:20px; font-weight:600; position:relative;">
            <span id="closeExternalSettingsModal" style="position:absolute; left:20px; cursor:pointer; font-size:24px;">&times;</span>
            <div id="externalSettingsModalTitle">اعدادات نقاط السائقين الخارجيين</div>
        </div>
        <div class="create-order-modal-body" style="padding:24px; background:#fff;">
            <div class="row">
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="externalFromLabel">ساري من</label><input type="date" id="external_valid_from" class="form-control"></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="externalToLabel">ساري إلى</label><input type="date" id="external_valid_to" class="form-control"></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="externalEffectLabel">تأثير النقاط</label><select id="external_points_effect" class="form-control"><option value="1">زيادة</option><option value="-1">نقصان</option></select></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="externalValueLabel">قيمة النقاط</label><input type="number" min="0" id="external_points_value" class="form-control"></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="externalRedeemLabel">حد السحب بالنقاط</label><input type="number" min="0" id="external_redeem_limit_points" class="form-control"></div>
                <div class="col-md-4 col-sm-6" style="margin-bottom:16px;"><label id="externalPaymentLabel">حد الدفع بالنقاط</label><input type="number" min="0" id="external_payment_limit_points" class="form-control"></div>
            </div>
            <div id="externalMsg" style="display:none; margin-top:8px; padding:10px; border-radius:8px; font-size:13px;"></div>
        </div>
        <div class="payment-modal-footer" style="display:flex; gap:12px; padding: 16px 24px; background:#fafafa; border-top:1px solid #e8e8e8;">
            <button id="clearExternalBtn" type="button" style="flex:1; background:#f5f5f5; border:1px solid #ddd; border-radius:8px; padding:12px;">مسح</button>
            <button id="saveExternalBtn" type="button" style="flex:1; background:linear-gradient(135deg, #ff9800 0%, #f57c00 100%); color:#fff; border:none; border-radius:8px; padding:12px;">حفظ</button>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
(function bootPage() {
    if (!window.jQuery) { setTimeout(bootPage, 50); return; }
    (function($) {
        'use strict';
        var internalJobId = null;
        var externalJobId = null;
        var editing = { internal: 0, external: 0, override_job_id: null };
        var settingsDataTable = null;
        var settingsRowsCache = [];

        function lang() {
            if (window.TranslationSystem && typeof window.TranslationSystem.getCurrentLang === 'function') {
                return (window.TranslationSystem.getCurrentLang() || '').toLowerCase();
            }
            return '<?php echo getCurrentLang(); ?>';
        }
        function isAr() { return lang().indexOf('ar') === 0 || document.documentElement.getAttribute('dir') === 'rtl'; }
        function t(ar, en) { return isAr() ? ar : en; }

        function normalizeDateForInput(val) {
            if (!val) return '';
            var s = String(val).trim();
            if (s.length >= 10 && /^\d{4}-\d{2}-\d{2}/.test(s)) return s.substring(0, 10);
            return s;
        }

        function syncJobIdsFromSettingsRows(rows) {
            if (!Array.isArray(rows) || !rows.length) return;
            var seen = {};
            var ids = [];
            rows.forEach(function(r) {
                var id = parseInt(r.driver_job_id, 10) || 0;
                if (id && !seen[id]) {
                    seen[id] = true;
                    ids.push(id);
                }
            });
            ids.sort(function(a, b) { return a - b; });
            if (!internalJobId && ids[0]) internalJobId = ids[0];
            if (!externalJobId && ids[1]) externalJobId = ids[1];
        }

        function checkAccess() {
            try {
                var u = JSON.parse(localStorage.getItem('user_data') || '{}');
                if (!u.id) { window.location.href = 'login.php'; return false; }
                if (parseInt(u.user_type_id, 10) !== 1) { window.location.href = 'index.php'; return false; }
                return true;
            } catch (e) {
                window.location.href = 'login.php';
                return false;
            }
        }

        function showMsg(id, msg, ok) {
            var normalizedMsg = String(msg || '').trim();
            if (normalizedMsg === 'Invalid driver points settings data provided.') {
                normalizedMsg = t('البيانات المدخلة لإعدادات نقاط السائق غير صحيحة', 'Invalid driver points settings data provided');
            } else if (normalizedMsg === 'Overlapping settings are not allowed for the same driver type.') {
                normalizedMsg = t('لا يمكن حفظ إعدادات متداخلة لنفس نوع السائق', 'Overlapping settings are not allowed for the same driver type');
            } else if (normalizedMsg === 'valid_from must be before or equal to valid_to.') {
                normalizedMsg = t('يجب أن يكون تاريخ من قبل أو يساوي تاريخ إلى', 'valid_from must be before or equal to valid_to');
            } else if (normalizedMsg === 'Invalid driver_job_id provided.') {
                normalizedMsg = t('نوع السائق المحدد غير صحيح', 'Invalid driver type provided');
            }
            $('#' + id).text(normalizedMsg).css({
                display: 'block',
                background: ok ? '#e8f5e9' : '#ffebee',
                color: ok ? '#2e7d32' : '#f44336',
                borderLeft: '4px solid ' + (ok ? '#4caf50' : '#f44336')
            });
        }

        function clearForm(type) {
            editing[type] = 0;
            editing.override_job_id = null;
            $('#' + type + '_valid_from, #' + type + '_valid_to, #' + type + '_points_value, #' + type + '_redeem_limit_points, #' + type + '_payment_limit_points').val('');
            $('#' + type + '_points_effect').val('1');
            $('#' + type + 'Msg').hide().text('');
        }

        function detectJobsAndLoad() {
            $.ajax({
                url: API_BASE + 'jobs_api.php',
                type: 'GET',
                dataType: 'json',
                success: function(resp) {
                    var jobs = Array.isArray(resp) ? resp : [];
                    jobs.forEach(function(j) {
                        var name = String(j.job_name || '').toLowerCase();
                        if (!internalJobId && (name.indexOf('داخلي') !== -1 || name.indexOf('internal') !== -1)) internalJobId = parseInt(j.id, 10);
                        if (!externalJobId && (name.indexOf('خارجي') !== -1 || name.indexOf('external') !== -1)) externalJobId = parseInt(j.id, 10);
                    });
                    if (!internalJobId || !externalJobId) {
                        var driverJobs = jobs.filter(function(j) {
                            var n = String(j.job_name || '').toLowerCase();
                            return n.indexOf('سائق') !== -1 || n.indexOf('driver') !== -1;
                        });
                        if (!internalJobId && driverJobs[0]) internalJobId = parseInt(driverJobs[0].id, 10);
                        if (!externalJobId && driverJobs[1]) externalJobId = parseInt(driverJobs[1].id, 10);
                    }
                    loadMainTable();
                },
                error: function() {
                    $('#driverPointsSettingsBody').html('<tr><td colspan="8" style="text-align:center;">' + t('تعذر تحميل أنواع السائقين', 'Failed to load driver types') + '</td></tr>');
                }
            });
        }

        function driverTypeText(jobId, jobName) {
            if (internalJobId && parseInt(jobId, 10) === internalJobId) return t('داخلي', 'Internal');
            if (externalJobId && parseInt(jobId, 10) === externalJobId) return t('خارجي', 'External');
            if (jobName) return jobName;
            return '-';
        }

        function initSettingsDataTable() {
            if (!$.fn.DataTable) return;
            if ($.fn.dataTable && $.fn.dataTable.ext) {
                $.fn.dataTable.ext.errMode = 'none';
            }
            settingsDataTable = $('#driverPointsSettingsTable').DataTable({
                responsive: true,
                paging: true,
                pageLength: 10,
                searching: true,
                ordering: true,
                info: true,
                order: [],
                language: isAr() ? {
                    emptyTable: 'لا توجد بيانات متاحة في الجدول',
                    info: 'عرض _START_ إلى _END_ من _TOTAL_ إدخال',
                    infoEmpty: 'عرض 0 إلى 0 من 0 إدخال',
                    infoFiltered: '(منتقاة من _MAX_ إدخال)',
                    lengthMenu: 'عرض _MENU_ إدخال',
                    search: 'بحث:',
                    zeroRecords: 'لا توجد سجلات مطابقة',
                    paginate: { first: 'الأول', last: 'الأخير', next: 'التالي', previous: 'السابق' }
                } : {
                    emptyTable: 'No data available in table',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    infoEmpty: 'Showing 0 to 0 of 0 entries',
                    infoFiltered: '(filtered from _MAX_ total entries)',
                    lengthMenu: 'Show _MENU_ entries',
                    search: 'Search:',
                    zeroRecords: 'No matching records found',
                    paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' }
                }
            });

            $('#driverPointsSettingsTable').off('error.dt').on('error.dt', function() {
                // Keep page usable even if DataTables internal parser hits stale state.
                // We intentionally suppress alert popups and rely on table HTML content.
            });
        }

        function destroySettingsDataTableIfExists() {
            if (!$.fn.DataTable) return;
            var tblSel = '#driverPointsSettingsTable';
            var isInit = ($.fn.dataTable && $.fn.dataTable.isDataTable(tblSel)) ||
                ($.fn.DataTable && typeof $.fn.DataTable.isDataTable === 'function' && $.fn.DataTable.isDataTable(tblSel));
            if (isInit) {
                try {
                    $(tblSel).DataTable().destroy();
                } catch (e) {}
            } else if (settingsDataTable) {
                try {
                    settingsDataTable.destroy();
                } catch (e2) {}
            }
            settingsDataTable = null;
        }

        function renderRows(rows) {
            // Critical: destroy existing DataTable BEFORE replacing tbody content.
            // If destroy happens after DOM update, DataTables can restore stale internal data.
            destroySettingsDataTableIfExists();
            if (!Array.isArray(rows) || !rows.length) {
                $('#driverPointsSettingsBody').html('<tr><td colspan="8" style="text-align:center;">' + t('لا يوجد بيانات', 'No data') + '</td></tr>');
                return;
            }
            syncJobIdsFromSettingsRows(rows);
            var html = '';
            rows.forEach(function(r) {
                var effect = parseInt(r.points_effect, 10) === 1 ? t('زيادة', 'Increase') : t('نقصان', 'Decrease');
                var jid = parseInt(r.driver_job_id, 10) || 0;
                var rowType = (internalJobId && jid === internalJobId) ? 'internal' : ((externalJobId && jid === externalJobId) ? 'external' : '');
                html += '<tr>';
                html += '<td>' + driverTypeText(r.driver_job_id, r.job_name) + '</td>';
                html += '<td>' + (r.valid_from || '-') + '</td>';
                html += '<td>' + (r.valid_to || '-') + '</td>';
                html += '<td>' + effect + '</td>';
                html += '<td>' + r.points_value + '</td>';
                html += '<td>' + r.redeem_limit_points + '</td>';
                html += '<td>' + r.payment_limit_points + '</td>';
                html += '<td>';
                html += '<button type="button" class="btn-edit-setting" data-type="' + rowType + '" data-driver-job-id="' + jid + '" data-id="' + r.id + '" data-valid-from="' + (r.valid_from || '') + '" data-valid-to="' + (r.valid_to || '') + '" data-points-effect="' + r.points_effect + '" data-points-value="' + r.points_value + '" data-redeem-limit="' + r.redeem_limit_points + '" data-payment-limit="' + r.payment_limit_points + '" style="margin:2px; padding:6px 10px; border:none; border-radius:6px; background:#2196f3; color:#fff;">' + t('تعديل', 'Edit') + '</button>';
                html += '<button type="button" class="btn-delete-setting" data-id="' + r.id + '" style="margin:2px; padding:6px 10px; border:none; border-radius:6px; background:#f44336; color:#fff;">' + t('حذف', 'Delete') + '</button>';
                html += '</td>';
                html += '</tr>';
            });
            $('#driverPointsSettingsBody').html(html);
            initSettingsDataTable();
        }

        function loadMainTable(onDone, silent) {
            if (!silent || !Array.isArray(settingsRowsCache) || settingsRowsCache.length === 0) {
                $('#driverPointsSettingsBody').html('<tr><td colspan="8" style="text-align:center;">' + t('جاري التحميل...', 'Loading...') + '</td></tr>');
            }
            $.ajax({
                url: API_BASE + 'driver_points_settings_fetch_api.php',
                type: 'POST',
                dataType: 'json',
                cache: false,
                data: { _ts: Date.now() },
                success: function(resp) {
                    if (resp.status !== 'success' || !Array.isArray(resp.data)) {
                        if (Array.isArray(settingsRowsCache) && settingsRowsCache.length > 0) {
                            renderRows(settingsRowsCache);
                        }
                        if (typeof onDone === 'function') onDone();
                        return;
                    }
                    settingsRowsCache = resp.data.slice();
                    renderRows(settingsRowsCache);
                    if (typeof onDone === 'function') onDone();
                },
                error: function() {
                    if (Array.isArray(settingsRowsCache) && settingsRowsCache.length > 0) {
                        renderRows(settingsRowsCache);
                    } else {
                        $('#driverPointsSettingsBody').html('<tr><td colspan="8" style="text-align:center;">' + t('تعذر تحميل البيانات', 'Failed to load data') + '</td></tr>');
                        destroySettingsDataTableIfExists();
                    }
                    if (typeof onDone === 'function') onDone();
                }
            });
        }

        function save(type) {
            var jobId = editing.override_job_id || ((type === 'internal') ? internalJobId : externalJobId);
            if (!jobId) {
                showMsg(type + 'Msg', t('تعذر تحديد نوع السائق', 'Could not detect driver type'), false);
                return;
            }
            var u = JSON.parse(localStorage.getItem('user_data') || '{}');
            var payload = {
                id: editing[type] || 0,
                driver_job_id: jobId,
                valid_from: $('#' + type + '_valid_from').val(),
                valid_to: $('#' + type + '_valid_to').val(),
                points_effect: $('#' + type + '_points_effect').val(),
                points_value: $('#' + type + '_points_value').val(),
                redeem_limit_points: $('#' + type + '_redeem_limit_points').val(),
                payment_limit_points: $('#' + type + '_payment_limit_points').val(),
                user_id: u.id || ''
            };
            var btn = type === 'internal' ? '#saveInternalBtn' : '#saveExternalBtn';
            $(btn).prop('disabled', true).text(t('جاري الحفظ...', 'Saving...'));
            $.ajax({
                url: API_BASE + 'driver_points_settings_save_api.php',
                type: 'POST',
                dataType: 'json',
                data: payload,
                complete: function() { $(btn).prop('disabled', false).text(t('حفظ', 'Save')); },
                success: function(resp) {
                    if (resp.status === 'success') {
                        showMsg(type + 'Msg', t('تم الحفظ بنجاح', 'Saved successfully'), true);
                        clearForm(type);
                        // Force a fresh fetch from API after save.
                        // Clear local cache first so UI never falls back to stale values.
                        settingsRowsCache = [];
                        loadMainTable(function() {
                            $('#' + type + 'SettingsModal').hide();
                        }, false);
                        // One delayed sync to ensure latest DB write is reflected.
                        setTimeout(function() { loadMainTable(null, false); }, 350);
                    } else {
                        showMsg(type + 'Msg', resp.message || t('تعذر الحفظ', 'Save failed'), false);
                    }
                },
                error: function(xhr) {
                    var msg = t('تعذر الحفظ', 'Save failed');
                    try {
                        var p = JSON.parse(xhr.responseText || '{}');
                        if (p.message) msg = p.message;
                    } catch (e) {}
                    showMsg(type + 'Msg', msg, false);
                }
            });
        }

        function deleteSetting(id) {
            if (!id) return;
            if (!confirm(t('هل أنت متأكد من الحذف؟', 'Are you sure you want to delete?'))) return;
            $.ajax({
                url: API_BASE + 'driver_points_settings_delete_api.php',
                type: 'POST',
                dataType: 'json',
                cache: false,
                data: { id: id },
                success: function(resp) {
                    if (resp.status === 'success') {
                        loadMainTable();
                    } else {
                        alert(resp.message || t('تعذر الحذف', 'Delete failed'));
                    }
                },
                error: function(xhr) {
                    var msg = t('تعذر الحذف', 'Delete failed');
                    try {
                        var p = JSON.parse(xhr.responseText || '{}');
                        if (p.message) msg = p.message;
                    } catch (e) {}
                    alert(msg);
                }
            });
        }

        function applyLabels() {
            $('#pageTitleText,#pageHeaderText,#pageBreadcrumbText').text(t('اعداد نقاط السائقين', 'Driver Points Settings'));
            $('#openInternalSettingsBtnText,#internalSettingsModalTitle').text(t('اعدادات نقاط السائقين الداخليين', 'Internal Drivers Points Settings'));
            $('#openExternalSettingsBtnText,#externalSettingsModalTitle').text(t('اعدادات نقاط السائقين الخارجيين', 'External Drivers Points Settings'));
            $('#internalFromLabel,#externalFromLabel').text(t('ساري من', 'Valid From'));
            $('#internalToLabel,#externalToLabel').text(t('ساري إلى', 'Valid To'));
            $('#internalEffectLabel,#externalEffectLabel').text(t('تأثير النقاط', 'Points Effect'));
            $('#internalValueLabel,#externalValueLabel').text(t('قيمة النقاط', 'Points Value'));
            $('#internalRedeemLabel,#externalRedeemLabel').text(t('حد السحب بالنقاط', 'Redeem Limit Points'));
            $('#internalPaymentLabel,#externalPaymentLabel').text(t('حد الدفع بالنقاط', 'Payment Limit Points'));
            $('#saveInternalBtn,#saveExternalBtn').text(t('حفظ', 'Save'));
            $('#clearInternalBtn,#clearExternalBtn').text(t('إلغاء', 'Cancel'));
            $('#internal_points_effect option[value="1"],#external_points_effect option[value="1"]').text(t('زيادة', 'Increase'));
            $('#internal_points_effect option[value="-1"],#external_points_effect option[value="-1"]').text(t('نقصان', 'Decrease'));
            $('#thType').text(t('نوع السائق', 'Driver Type'));
            $('#thFrom').text(t('من', 'From'));
            $('#thTo').text(t('إلى', 'To'));
            $('#thEffect').text(t('تأثير', 'Effect'));
            $('#thValue').text(t('قيمة النقاط', 'Points Value'));
            $('#thRedeem').text(t('حد السحب', 'Redeem Limit'));
            $('#thPayment').text(t('حد الدفع', 'Payment Limit'));
            $('#thActions').text(t('الإجراءات', 'Actions'));
        }

        $(document).on('click', '#openInternalSettingsBtn', function() { clearForm('internal'); $('#internalSettingsModal').show(); });
        $(document).on('click', '#openExternalSettingsBtn', function() { clearForm('external'); $('#externalSettingsModal').show(); });
        $(document).on('click', '#closeInternalSettingsModal', function() { $('#internalSettingsModal').hide(); });
        $(document).on('click', '#closeExternalSettingsModal', function() { $('#externalSettingsModal').hide(); });
        $(document).on('click', '#internalSettingsModal,#externalSettingsModal', function(e) { if (e.target === this) $(this).hide(); });
        $(document).on('click', '#saveInternalBtn', function() { save('internal'); });
        $(document).on('click', '#saveExternalBtn', function() { save('external'); });
        $(document).on('click', '#clearInternalBtn', function() { $('#internalSettingsModal').hide(); });
        $(document).on('click', '#clearExternalBtn', function() { $('#externalSettingsModal').hide(); });

        $(document).on('click', '.btn-edit-setting', function() {
            var jobId = parseInt($(this).attr('data-driver-job-id'), 10) || 0;
            var attrType = $(this).attr('data-type') || '';
            var type;
            editing.override_job_id = null;
            if (attrType === 'internal' || attrType === 'external') {
                type = attrType;
            } else if (jobId && externalJobId && jobId === externalJobId) {
                type = 'external';
            } else if (jobId && internalJobId && jobId === internalJobId) {
                type = 'internal';
            } else if (jobId) {
                editing.override_job_id = jobId;
                type = 'internal';
            } else {
                alert(t('نوع السائق غير معروف لهذا السجل', 'Unknown driver type for this record'));
                return;
            }
            editing.internal = 0;
            editing.external = 0;
            editing[type] = parseInt($(this).attr('data-id'), 10) || 0;
            $('#' + type + '_valid_from').val(normalizeDateForInput($(this).attr('data-valid-from') || ''));
            $('#' + type + '_valid_to').val(normalizeDateForInput($(this).attr('data-valid-to') || ''));
            $('#' + type + '_points_effect').val(String($(this).attr('data-points-effect') || '1'));
            $('#' + type + '_points_value').val($(this).attr('data-points-value') || '');
            $('#' + type + '_redeem_limit_points').val($(this).attr('data-redeem-limit') || '');
            $('#' + type + '_payment_limit_points').val($(this).attr('data-payment-limit') || '');
            $('#' + type + 'SettingsModal').show();
            showMsg(type + 'Msg', t('تم تحميل الإعداد للتعديل', 'Setting loaded for edit'), true);
        });

        $(document).on('click', '.btn-delete-setting', function() {
            deleteSetting(parseInt($(this).attr('data-id'), 10) || 0);
        });

        $(function() {
            if (!checkAccess()) return;
            applyLabels();
            detectJobsAndLoad();
            setTimeout(applyLabels, 200);
        });
    })(window.jQuery);
})();
</script>


