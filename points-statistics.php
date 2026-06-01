<?php include 'header.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

<div class="breadcrumbs-area position-relative">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="breadcrumb-content position-relative section-content">
                    <h3 class="title-3"><?php echo t('points_statistics') ?: 'Points Statistics'; ?></h3>
                    <ul>
                        <li><a href="index.php"><?php echo t('home'); ?></a></li>
                        <li><?php echo t('points_statistics') ?: 'Points Statistics'; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="points-statistics-area section-space-top">
    <div class="container">
        <div id="summaryRowsContainer"></div>

        <div class="filters-panel mt-4">
            <div class="row">
                <div class="col-lg-2 col-md-4 mb-2">
                    <label id="lblFromDate">تاريخ من</label>
                    <input type="date" id="filterFromDate" class="form-control">
                </div>
                <div class="col-lg-2 col-md-4 mb-2">
                    <label id="lblToDate">إلى</label>
                    <input type="date" id="filterToDate" class="form-control">
                </div>
                <div class="col-lg-2 col-md-4 mb-2">
                    <label id="lblMovementType">حسب الحركات</label>
                    <select id="filterMovementType" class="form-control">
                        <option value="all" id="optMovementAll">الكل</option>
                        <option value="withdraw" id="optMovementWithdraw">سحب</option>
                        <option value="payment" id="optMovementPayment">دفع</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-6 mb-2">
                    <label id="lblClientsList">قائمة من العملاء مع البحث</label>
                    <select id="filterClientSelect" class="form-control">
                        <option value="">الكل</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-6 mb-2">
                    <label id="lblDriversList">قائمة من السائقين مع البحث</label>
                    <select id="filterDriverSelect" class="form-control">
                        <option value="">الكل</option>
                    </select>
                </div>
            </div>
            <div class="filters-actions mt-2">
                <button id="applyFiltersBtn" type="button" class="btn btn-apply-filters"><i class="fa fa-search"></i> بحث</button>
                <button id="clearFiltersBtn" class="btn btn-reset-filters">إعادة تعيين</button>
            </div>
        </div>

        <div class="table-container mt-4">
            <table id="pointsUsersTable" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th id="thUserName">الاسم</th>
                        <th id="thUserPhone">رقم الهاتف</th>
                        <th id="thUserType">نوع المستخدم</th>
                        <th id="thCurrentPoints">عدد النقاط الحالي</th>
                        <th id="thTotalWithdrawn">مجموع النقاط المسحوبة</th>
                        <th id="thTotalPaid">مجموع النقاط المدفوعة</th>
                        <th id="thMovements">الحركات</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th id="tfTotalsLabel" colspan="4">المجموع</th>
                        <th id="tfTotalWithdrawnValue">0</th>
                        <th id="tfTotalPaidValue">0</th>
                        <th></th>
                    </tr>
                </tfoot>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="movementsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="movModalTitle">سجل النقاط</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="movementUserInfo" class="mb-3"></div>
                <table id="movementDetailsTable" class="table table-bordered table-striped nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th id="thMovDate">التاريخ</th>
                            <th id="thMovType">نوع الحركة</th>
                            <th id="thMovValue">قيمة الحركة</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
.points-statistics-area{min-height:60vh;padding-bottom:80px}
.summary-row{background:#fff;border-radius:12px;padding:24px;box-shadow:0 2px 10px rgba(0,0,0,.1);margin-bottom:20px}
.summary-title{font-size:20px;font-weight:700;margin-bottom:16px;color:#333}
.statistics-card{
    background:#fff;border-radius:12px;padding:20px;box-shadow:0 2px 10px rgba(0,0,0,.08);
    display:flex;align-items:center;gap:16px;
    min-height:128px;height:128px;
}
.statistics-icon{width:58px;height:58px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;font-size:24px}
.statistics-icon.redeemed{background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%)}
.statistics-icon.remaining{background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%)}
.statistics-content h4{font-size:14px;color:#666;margin-bottom:4px}
.statistics-value{font-size:26px;font-weight:700;color:#333;margin:0}
.chart-wrapper{height:220px}
.filters-panel,.table-container{background:#fff;border-radius:12px;padding:18px;box-shadow:0 2px 10px rgba(0,0,0,.08)}
.dt-buttons{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
.dt-buttons .btn{border-radius:8px}
.dt-buttons .btn-outline-secondary{background:rgba(108,117,125,.12);border-color:#6c757d;color:#4b5563}
.dt-buttons .btn-outline-secondary:hover{background:#6c757d;border-color:#6c757d;color:#fff}
.dt-buttons .btn-outline-success{background:rgba(40,167,69,.12);border-color:#28a745;color:#1f7a34}
.dt-buttons .btn-outline-success:hover{background:#28a745;border-color:#28a745;color:#fff}
.dt-buttons .btn-outline-primary{background:rgba(0,123,255,.12);border-color:#007bff;color:#0056b3}
.dt-buttons .btn-outline-primary:hover{background:#007bff;border-color:#007bff;color:#fff}
#movementUserInfo{padding:10px 12px;border-radius:8px;background:#f8f9fa;border:1px solid #eee}
.btn-reset-filters{
    background: #f3f4f6;
    border: 1px solid #d1d5db;
    color: #374151;
    border-radius: 8px;
    padding: 7px 14px;
    min-width: 110px;
    font-weight: 600;
    transition: all .2s ease;
}
.btn-reset-filters:hover{
    background: #e5e7eb;
    border-color: #9ca3af;
    color: #111827;
}
.filters-actions{
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;
}
#applyFiltersBtn{
    min-width:110px;
    font-weight:600;
}
.btn-apply-filters{
    background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%) !important;
    border: 1px solid #2e7d32 !important;
    color: #fff !important;
    border-radius: 8px;
    padding: 7px 14px;
    min-width: 110px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.btn-apply-filters:hover{
    background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%) !important;
    border-color: #1b5e20 !important;
    color: #fff !important;
}
</style>

<script>
let adminUserId = 0;
let usersTable = null;
let movementTable = null;
let summaryCharts = { all: null, clients: null, drivers: null };
let filtersData = { clients: {}, drivers: {} };
const isAr = () => ((document.documentElement.getAttribute('lang') || '').toLowerCase() === 'ar' || document.documentElement.getAttribute('dir') === 'rtl');
const tx = {
    allTitleAr: 'للجميع',
    allTitleEn: 'Everyone',
    clientsTitleAr: 'العملاء',
    clientsTitleEn: 'Clients',
    driversTitleAr: 'السائقين',
    driversTitleEn: 'Drivers',
    totalPointsAr: 'إجمالي النقاط',
    totalPointsEn: 'Total Points',
    totalRedeemedAr: 'إجمالي النقاط المستردة',
    totalRedeemedEn: 'Total Redeemed Points',
    totalRemainingAr: 'إجمالي النقاط المتبقية',
    totalRemainingEn: 'Total Remaining Points',
    redeemedAr: 'المسترد',
    redeemedEn: 'Redeemed',
    remainingAr: 'المتبقي',
    remainingEn: 'Remaining',
    copyAr: 'نسخ',
    copyEn: 'Copy',
    excelAr: 'اكسل',
    excelEn: 'Excel',
    printAr: 'طباعة',
    printEn: 'Print',
    searchAr: 'بحث:',
    searchEn: 'Search:',
    showAr: 'عرض',
    showEn: 'Show',
    firstAr: 'الأول',
    firstEn: 'First',
    lastAr: 'الأخير',
    lastEn: 'Last',
    nextAr: 'التالي',
    nextEn: 'Next',
    prevAr: 'السابق',
    prevEn: 'Previous',
    viewAr: 'عرض',
    viewEn: 'View',
    clientAr: 'عميل',
    clientEn: 'Client',
    driverAr: 'سائق',
    driverEn: 'Driver',
    pointsAr: 'نقطة',
    pointsEn: 'points',
    fromDateAr: 'تاريخ من',
    fromDateEn: 'From Date',
    toDateAr: 'إلى',
    toDateEn: 'To Date',
    movementFilterAr: 'حسب الحركات',
    movementFilterEn: 'By Movement',
    clientsListAr: 'قائمة من العملاء',
    clientsListEn: 'Clients',
    driversListAr: 'قائمة من السائقين',
    driversListEn: 'Drivers',
    applyAr: 'بحث',
    applyEn: 'Search',
    resetAr: 'إعادة تعيين',
    resetEn: 'Reset',
    allAr: 'الكل',
    allEn: 'All',
    withdrawAr: 'سحب',
    withdrawEn: 'Withdraw',
    paymentAr: 'دفع',
    paymentEn: 'Payment',
    userNameAr: 'الاسم',
    userNameEn: 'Name',
    phoneAr: 'رقم الهاتف',
    phoneEn: 'Phone',
    userTypeAr: 'نوع المستخدم',
    userTypeEn: 'User Type',
    currentPointsAr: 'عدد النقاط الحالي',
    currentPointsEn: 'Current Points',
    totalWithdrawnAr: 'مجموع النقاط المسحوبة',
    totalWithdrawnEn: 'Total Withdrawn Points',
    totalPaidAr: 'مجموع النقاط المدفوعة',
    totalPaidEn: 'Total Paid Points',
    movementsAr: 'الحركات',
    movementsEn: 'Movements',
    totalAr: 'المجموع',
    totalEn: 'Total',
    pointsLogAr: 'سجل النقاط',
    pointsLogEn: 'Points Log',
    dateAr: 'التاريخ',
    dateEn: 'Date',
    movementTypeAr: 'نوع الحركة',
    movementTypeEn: 'Movement Type',
    movementValueAr: 'قيمة الحركة',
    movementValueEn: 'Movement Value'
};
const tr = (arKey, enKey) => isAr() ? tx[arKey] : tx[enKey];

function getAdminId() {
    try {
        const u = JSON.parse(localStorage.getItem('user_data') || '{}');
        if ((parseInt(u.user_type_id, 10) || 0) !== 1) return 0;
        return parseInt(u.id, 10) || 0;
    } catch (e) { return 0; }
}

function formatNum(v) { return (parseInt(v, 10) || 0).toLocaleString(); }

function filtersPayload() {
    return {
        action: 'dashboard',
        from_date: $('#filterFromDate').val(),
        to_date: $('#filterToDate').val(),
        movement_filter: $('#filterMovementType').val(),
        client_filter_id: parseInt($('#filterClientSelect').val(), 10) || 0,
        driver_filter_id: parseInt($('#filterDriverSelect').val(), 10) || 0
    };
}

function chartSection(id, summary) {
    const title = id === 'all' ? tr('allTitleAr','allTitleEn') : (id === 'clients' ? tr('clientsTitleAr','clientsTitleEn') : tr('driversTitleAr','driversTitleEn'));
    return `
      <div class="summary-row">
        <div class="summary-title">${title}</div>
        <div class="row">
          <div class="col-lg-8">
            <div class="row">
              <div class="col-md-4 mb-3">
                <div class="statistics-card">
                  <div class="statistics-icon"><i class="fa fa-star"></i></div>
                  <div class="statistics-content"><h4>${tr('totalPointsAr','totalPointsEn')}</h4><p class="statistics-value">${formatNum(summary.total_points)}</p></div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="statistics-card">
                  <div class="statistics-icon redeemed"><i class="fa fa-check-circle"></i></div>
                  <div class="statistics-content"><h4>${tr('totalRedeemedAr','totalRedeemedEn')}</h4><p class="statistics-value">${formatNum(summary.total_redeemed_points)}</p></div>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="statistics-card">
                  <div class="statistics-icon remaining"><i class="fa fa-clock-o"></i></div>
                  <div class="statistics-content"><h4>${tr('totalRemainingAr','totalRemainingEn')}</h4><p class="statistics-value">${formatNum(summary.total_remaining_points)}</p></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4"><div class="chart-wrapper"><canvas id="chart_${id}"></canvas></div></div>
        </div>
      </div>`;
}

function renderSummary(summary) {
    $('#summaryRowsContainer').html(
        chartSection('all', summary.all) +
        chartSection('clients', summary.clients) +
        chartSection('drivers', summary.drivers)
    );
    ['all', 'clients', 'drivers'].forEach(function(key) {
        if (summaryCharts[key]) summaryCharts[key].destroy();
        const d = summary[key];
        summaryCharts[key] = new Chart(document.getElementById('chart_' + key), {
            type: 'doughnut',
            data: {
                labels: [tr('redeemedAr','redeemedEn'), tr('remainingAr','remainingEn')],
                datasets: [{ data: [d.total_redeemed_points, d.total_remaining_points], backgroundColor: ['#f5576c', '#4facfe'] }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    });
}

function fillFilterLists(filters) {
    const cSel = $('#filterClientSelect');
    const dSel = $('#filterDriverSelect');
    cSel.empty().append('<option value="">' + tr('allAr','allEn') + '</option>');
    dSel.empty().append('<option value="">' + tr('allAr','allEn') + '</option>');
    (filters.clients || []).forEach(function(c) {
        const label = (c.name || '') + ' - ' + (c.phone || '');
        cSel.append('<option value="' + (parseInt(c.id, 10) || 0) + '">' + label.replace(/"/g, '&quot;') + '</option>');
    });
    (filters.drivers || []).forEach(function(d) {
        const label = (d.name || '') + ' - ' + (d.phone || '');
        dSel.append('<option value="' + (parseInt(d.id, 10) || 0) + '">' + label.replace(/"/g, '&quot;') + '</option>');
    });
    cSel.trigger('change.select2');
    dSel.trigger('change.select2');
}

function applyStaticI18nLabels() {
    $('#lblFromDate').text(tr('fromDateAr','fromDateEn'));
    $('#lblToDate').text(tr('toDateAr','toDateEn'));
    $('#lblMovementType').text(tr('movementFilterAr','movementFilterEn'));
    $('#lblClientsList').text(tr('clientsListAr','clientsListEn'));
    $('#lblDriversList').text(tr('driversListAr','driversListEn'));
    $('#applyFiltersBtn').html('<i class="fa fa-search"></i> ' + tr('applyAr','applyEn'));
    $('#clearFiltersBtn').text(tr('resetAr','resetEn'));
    $('#optMovementAll').text(tr('allAr','allEn'));
    $('#optMovementWithdraw').text(tr('withdrawAr','withdrawEn'));
    $('#optMovementPayment').text(tr('paymentAr','paymentEn'));
    $('#thUserName').text(tr('userNameAr','userNameEn'));
    $('#thUserPhone').text(tr('phoneAr','phoneEn'));
    $('#thUserType').text(tr('userTypeAr','userTypeEn'));
    $('#thCurrentPoints').text(tr('currentPointsAr','currentPointsEn'));
    $('#thTotalWithdrawn').text(tr('totalWithdrawnAr','totalWithdrawnEn'));
    $('#thTotalPaid').text(tr('totalPaidAr','totalPaidEn'));
    $('#thMovements').text(tr('movementsAr','movementsEn'));
    $('#tfTotalsLabel').text(tr('totalAr','totalEn'));
    $('#movModalTitle').text(tr('pointsLogAr','pointsLogEn'));
    $('#thMovDate').text(tr('dateAr','dateEn'));
    $('#thMovType').text(tr('movementTypeAr','movementTypeEn'));
    $('#thMovValue').text(tr('movementValueAr','movementValueEn'));
}

function initUsersTable(rows) {
    let tableWithdrawnTotal = 0;
    let tablePaidTotal = 0;
    const dtRows = (rows || []).map(function(r) {
        const withdrawn = parseInt(r.total_withdrawn_points, 10) || 0;
        const paid = parseInt(r.total_paid_points, 10) || 0;
        tableWithdrawnTotal += withdrawn;
        tablePaidTotal += paid;
        return [
            r.name || '',
            r.phone || '',
            r.user_type_text || '',
            formatNum(r.current_points),
            formatNum(withdrawn),
            formatNum(paid),
            '<button class="btn btn-sm btn-info btn-view-mov" data-id="' + (r.id || 0) + '" data-ut="' + (r.user_type_id || 0) + '">' + tr('viewAr','viewEn') + '</button>'
        ];
    });
    $('#tfTotalWithdrawnValue').text(formatNum(tableWithdrawnTotal));
    $('#tfTotalPaidValue').text(formatNum(tablePaidTotal));
    if (usersTable) {
        usersTable.clear().rows.add(dtRows).draw();
        return;
    }
    usersTable = $('#pointsUsersTable').DataTable({
        data: dtRows,
        responsive: true,
        pageLength: 10,
        dom: '<"row"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        buttons: [
            { extend: 'copy', text: '<i class="fa fa-copy"></i> ' + tr('copyAr','copyEn'), className: 'btn btn-outline-secondary btn-sm' },
            { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> ' + tr('excelAr','excelEn'), className: 'btn btn-outline-success btn-sm' },
            { extend: 'print', text: '<i class="fa fa-print"></i> ' + tr('printAr','printEn'), className: 'btn btn-outline-primary btn-sm' }
        ],
        language: {
            search: tr('searchAr','searchEn'),
            lengthMenu: tr('showAr','showEn') + ' _MENU_',
            info: 'عرض _START_ إلى _END_ من _TOTAL_',
            paginate: { first: tr('firstAr','firstEn'), last: tr('lastAr','lastEn'), next: tr('nextAr','nextEn'), previous: tr('prevAr','prevEn') }
        },
        footerCallback: function(row, data) {
            let withdrawnTotal = 0;
            let paidTotal = 0;
            for (let i = 0; i < data.length; i++) {
                withdrawnTotal += parseInt(String(data[i][4]).replace(/,/g, ''), 10) || 0;
                paidTotal += parseInt(String(data[i][5]).replace(/,/g, ''), 10) || 0;
            }
            $('#tfTotalWithdrawnValue').text(formatNum(withdrawnTotal));
            $('#tfTotalPaidValue').text(formatNum(paidTotal));
        }
    });
}

function loadDashboard() {
    const fd = new FormData();
    fd.append('user_id', String(adminUserId));
    const p = filtersPayload();
    Object.keys(p).forEach(function(k) { fd.append(k, String(p[k] || '')); });
    fetch(API_BASE + 'points_statistics_api.php', { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.status !== 'success') { alert(res.message || 'Failed'); return; }
            renderSummary(res.data.summary || { all: {}, clients: {}, drivers: {} });
            fillFilterLists(res.data.filters || {});
            initUsersTable(res.data.rows || []);
        })
        .catch(function() { alert('Failed to load statistics'); });
}

function openMovements(userId, userType) {
    const fd = new FormData();
    fd.append('user_id', String(adminUserId));
    fd.append('action', 'details');
    fd.append('target_user_id', String(userId));
    fd.append('target_user_type', String(userType));
    fd.append('from_date', $('#filterFromDate').val());
    fd.append('to_date', $('#filterToDate').val());
    fd.append('movement_filter', $('#filterMovementType').val());
    fetch(API_BASE + 'points_statistics_api.php', { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.status !== 'success') { alert(res.message || 'Failed'); return; }
            const u = res.data.user || {};
            $('#movementUserInfo').html(
                '<strong>الاسم:</strong> ' + (u.name || '') +
                ' | <strong>رقم الهاتف:</strong> ' + (u.phone || '') +
                ' | <strong>نوع المستخدم:</strong> ' + (u.user_type_id === 3 ? tr('clientAr','clientEn') : tr('driverAr','driverEn')) +
                ' | <strong>عدد النقاط الحالي:</strong> ' + formatNum(u.current_points)
            );
            const rows = (res.data.movements || []).map(function(m) {
                var signedVal = parseInt(m.movement_value_signed, 10);
                var rawVal = parseInt(m.movement_value, 10) || 0;
                var viewVal = Number.isNaN(signedVal) ? rawVal : signedVal;
                return [m.date || '', m.movement_type || '', formatNum(viewVal) + ' ' + tr('pointsAr','pointsEn')];
            });
            if (movementTable) {
                movementTable.clear().rows.add(rows).draw();
            } else {
                movementTable = $('#movementDetailsTable').DataTable({
                    data: rows,
                    responsive: true,
                    pageLength: 10,
                    dom: '<"row"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    buttons: [
                        { extend: 'copy', text: '<i class="fa fa-copy"></i> ' + tr('copyAr','copyEn'), className: 'btn btn-outline-secondary btn-sm' },
                        { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i> ' + tr('excelAr','excelEn'), className: 'btn btn-outline-success btn-sm' },
                        { extend: 'print', text: '<i class="fa fa-print"></i> ' + tr('printAr','printEn'), className: 'btn btn-outline-primary btn-sm' }
                    ],
                    language: {
                        search: tr('searchAr','searchEn'),
                        lengthMenu: tr('showAr','showEn') + ' _MENU_',
                        info: 'عرض _START_ إلى _END_ من _TOTAL_',
                        paginate: { first: tr('firstAr','firstEn'), last: tr('lastAr','lastEn'), next: tr('nextAr','nextEn'), previous: tr('prevAr','prevEn') }
                    }
                });
            }
            new bootstrap.Modal(document.getElementById('movementsModal')).show();
        });
}

$(function() {
    adminUserId = getAdminId();
    if (!adminUserId) { window.location.href = 'index.php'; return; }
    applyStaticI18nLabels();
    $('#filterClientSelect, #filterDriverSelect').select2({
        width: '100%',
        allowClear: true,
        placeholder: tr('allAr','allEn'),
        dir: isAr() ? 'rtl' : 'ltr'
    });
    loadDashboard();
    $('#applyFiltersBtn').on('click', loadDashboard);
    $('#clearFiltersBtn').on('click', function() {
        $('#filterFromDate,#filterToDate').val('');
        $('#filterClientSelect,#filterDriverSelect').val('').trigger('change');
        $('#filterMovementType').val('all');
        loadDashboard();
    });
    $('#pointsUsersTable tbody').on('click', '.btn-view-mov', function() {
        openMovements(parseInt($(this).attr('data-id'), 10) || 0, parseInt($(this).attr('data-ut'), 10) || 0);
    });
});
</script>
