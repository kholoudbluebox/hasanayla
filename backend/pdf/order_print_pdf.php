<?php
/**
 * Order Print PDF
 * GET: id = order_id, lang = ar|en (default ar)
 * Outputs single order as PDF.
 */

// 1. Params and labels
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$lang = 'ar';
$is_rtl = true;

$L = [
    'ar' => [
        'customer_details' => 'بيانات العميل',
        'customer_name' => 'اسم العميل',
        'address' => 'العنوان',
        'phone' => 'رقم هاتف العميل',
        'order_notes' => 'ملاحظات الطلب',
        'order_info' => 'معلومات الطلب',
        'date' => 'تاريخ استلام الطلب',
        'order_number' => 'رقم الطلب',
        'status' => 'الحالة',
        'category_contact_phone' => 'رقم الهاتف',
        'item' => '#',
        'description' => 'الوصف',
        'total' => 'الإجمالي',
        'subtotal' => 'المجموع الفرعي',
        'total_label' => 'الإجمالي',
    ],
    'en' => [
        'customer_details' => 'بيانات العميل',
        'customer_name' => 'اسم العميل',
        'address' => 'العنوان',
        'phone' => 'رقم هاتف العميل',
        'order_notes' => 'ملاحظات الطلب',
        'order_info' => 'معلومات الطلب',
        'date' => 'تاريخ استلام الطلب',
        'order_number' => 'رقم الطلب',
        'status' => 'الحالة',
        'category_contact_phone' => 'Phone Number',
        'item' => '#',
        'description' => 'الوصف',
        'total' => 'الإجمالي',
        'subtotal' => 'المجموع الفرعي',
        'total_label' => 'الإجمالي',
    ],
][$lang];

// 2. Load order from DB
include "../includes/functions.php";
global $conn;

if ($order_id <= 0) {
    header('HTTP/1.0 400 Bad Request');
    exit('Invalid order id');
}

$oid = mysqli_real_escape_string($conn, $order_id);
$order = get_record("SELECT o.id AS order_id, o.serial, o.phone, o.address, o.note, o.total, o.order_date, o.qr_image, o.category_id,
    COALESCE(o.client_name, u.name) AS client_name, s.name AS status_name, cat.name AS category_name
    FROM orders o
    LEFT JOIN users u ON o.client_id = u.id
    LEFT JOIN statuses s ON o.status_id = s.id
    LEFT JOIN categories cat ON o.category_id = cat.id
    WHERE o.id = " . $oid);
if (!$order) {
    header('HTTP/1.0 404 Not Found');
    exit('Order not found');
}

$details = [];
$res = mysqli_query($conn, "SELECT od.product_name_custom, od.price, od.note, COALESCE(p.name, od.product_name_custom) AS product_name
    FROM order_details od LEFT JOIN products p ON od.product_id = p.id
    WHERE od.order_id = " . $oid . " ORDER BY od.id ASC");
while ($r = mysqli_fetch_assoc($res)) {
    $details[] = $r;
}

function normalize_status_ar($status) {
    $s = trim((string)$status);
    if ($s === '') {
        return '—';
    }
    $map = [
        'pending' => 'قيد الانتظار',
        'new' => 'جديد',
        'confirmed' => 'مؤكد',
        'processing' => 'قيد التجهيز',
        'in progress' => 'قيد التنفيذ',
        'ready' => 'جاهز',
        'delivered' => 'تم التسليم',
        'completed' => 'مكتمل',
        'cancelled' => 'ملغي',
        'canceled' => 'ملغي',
    ];
    $key = strtolower($s);
    return $map[$key] ?? $s;
}

function format_currency_ar($amount) {
    return 'دينار ' . number_format((float)$amount, 2, '.', '');
}

function sanitize_pdf_text($text) {
    $value = trim((string)$text);
    if ($value === '') {
        return '';
    }

    // Remove bidi and invisible control marks that may render as '?' in TCPDF.
    $value = preg_replace('/[\x{200E}\x{200F}\x{202A}-\x{202E}\x{2066}-\x{2069}\x{FEFF}]/u', '', $value);
    // Normalize tabs/newlines to spaces for single-line table cells.
    $value = preg_replace('/[\r\n\t]+/u', ' ', $value);
    $value = preg_replace('/\s{2,}/u', ' ', $value);

    return trim($value);
}

function get_category_contact_phone($category_id, $category_name) {
    $cid = (int)$category_id;
    // Prefer exact category id mapping when available (from categories table shared by user):
    // 1=البلالين, 2=الحفلات, 3=المزارع, 4=الطباعة, 5=الأطفال, 6=الورد.
    if ($cid === 1) return '0777606024'; // البلالين
    if ($cid === 2) return '0777606010'; // الحفلات / مركز الافراح
    if ($cid === 3) return '0777606028'; // المزارع
    if ($cid === 4) return '0777050409'; // الطباعة
    if ($cid === 5) return '0777606010'; // الأطفال (fallback to مركز الافراح)
    if ($cid === 6) return '0777050809'; // الورد / الازهار

    $name = mb_strtolower(trim((string)$category_name), 'UTF-8');
    if ($name === '') {
        return '0777606010'; // default: مركز الافراح
    }
    if (
        mb_strpos($name, 'بالون', 0, 'UTF-8') !== false ||
        mb_strpos($name, 'بلالين', 0, 'UTF-8') !== false ||
        mb_strpos($name, 'balloon', 0, 'UTF-8') !== false
    ) {
        return '0777606024';
    }
    if (mb_strpos($name, 'مزرع', 0, 'UTF-8') !== false || mb_strpos($name, 'farm', 0, 'UTF-8') !== false) {
        return '0777606028';
    }
    if (mb_strpos($name, 'ازهار', 0, 'UTF-8') !== false || mb_strpos($name, 'ورود', 0, 'UTF-8') !== false || mb_strpos($name, 'flower', 0, 'UTF-8') !== false) {
        return '0777050809';
    }
    if (mb_strpos($name, 'طباع', 0, 'UTF-8') !== false || mb_strpos($name, 'print', 0, 'UTF-8') !== false) {
        return '0777050409';
    }
    // events / weddings center
    return '0777606010';
}

$category_name = trim((string)($order['category_name'] ?? ''));
$category_contact_phone = get_category_contact_phone((int)($order['category_id'] ?? 0), $category_name);

// 3. Paths
$root = defined('PROJECT_ROOT') ? rtrim(PROJECT_ROOT, '/\\') : realpath(__DIR__ . '/../..');
$logo_path = $root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'logo.png';
if (!is_file($logo_path)) {
    $logo_path = $root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'logo' . DIRECTORY_SEPARATOR . 'logo.png';
}
$uploads = defined('UPLOAD') ? rtrim(UPLOAD, '/\\') : $root  . DIRECTORY_SEPARATOR . 'uploads';
$order_qr_path = !empty($order['qr_image']) ? $uploads . DIRECTORY_SEPARATOR . $order['qr_image'] : '';
$header_qr_path = $root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'qr.png';

// 4. TCPDF
require_once __DIR__ . '/tcpdf_include.php';

class OrderPdf extends TCPDF {
    public $logo_path = '';
    public $qr_path = '';
    public $title = 'AREvents World';
    public $subtitle_phone = '';
    public $footer_txt = '';
    public $document_rtl = false;

    public function Header() {
        $this->setRTL(false);
        $pw = $this->getPageWidth();
        $lm = $this->original_lMargin;
        $rm = $this->original_rMargin;
        $table_w = $pw - $lm - $rm;
        $y = $this->GetY();
        $h = 20;
        $logo_w = 24;
        $logo_h = 16;

        $this->SetFont('freeserif', 'B', 11);
        $this->SetDrawColor(0, 0, 0);
        $this->SetTextColor(0, 0, 0);

        if ($this->logo_path && is_file($this->logo_path)) {
            $x_logo = $lm + ($table_w - $logo_w) / 2;
            $this->Image($this->logo_path, $x_logo, $y + ($h - $logo_h) / 2, $logo_w, $logo_h, '', '', '', false, 300, '', false, false, 0, true);
        }

        $this->SetY($y + $h + 1);
        $this->Cell($table_w, 5, $this->title, 0, 1, 'C');
        if (trim((string)$this->subtitle_phone) !== '') {
            $this->SetFont('freeserif', 'B', 9);
            $this->Cell($table_w, 4, trim((string)$this->subtitle_phone), 0, 1, 'C');
        }
        $this->SetY($this->GetY() + 2);

        if ($this->document_rtl) {
            $this->setRTL(true);
        }
    }

    public function Footer() {
        $this->setRTL(false);
        $this->SetY(-10);
        $pw = $this->getPageWidth();
        $lm = $this->original_lMargin;
        $rm = $this->original_rMargin;
        $table_w = $pw - $lm - $rm;

        $this->SetX($lm);
        $this->SetFont('freeserif', 'I', 10);
        $this->Cell($table_w, 5, $this->footer_txt ?: ' ', 0, 0, 'C');
        $this->SetTextColor(0, 0, 0);

        if ($this->document_rtl) {
            $this->setRTL(true);
        }
    }
}

$thermal_size = [80, 220];
$pdf = new OrderPdf('P', PDF_UNIT, $thermal_size, true, 'UTF-8', false);
$pdf->logo_path = $logo_path;
$pdf->qr_path = $header_qr_path;
$pdf->title = 'معلومات الطلب';
$pdf->subtitle_phone = $category_contact_phone;
$pdf->footer_txt = '';
$pdf->document_rtl = $is_rtl;

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetMargins(4, 34, 4);
$pdf->SetHeaderMargin(4);
$pdf->SetFooterMargin(0);
$pdf->SetAutoPageBreak(true, 8);
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(false);

if ($is_rtl) {
    $pdf->setRTL(true);
    $pdf->setLanguageArray(['a_meta_charset' => 'UTF-8', 'a_meta_dir' => 'rtl', 'a_meta_language' => 'ar', 'w_page' => 'صفحة']);
}

$pdf->AddPage();
$pdf->SetFont('freeserif', 'B', 9);

$pw = $pdf->getPageWidth();
$lm = 4;
$rm = 4;
$cw = $pw - $lm - $rm;
$tw = $cw;
$tx = $lm + ($cw - $tw) / 2;

$row_h = 6;
$label_w = 28;
$val_w = $tw - $label_w;
$border = 1;
$align1 = 'C';
$align2 = 'C';

$pdf->SetDrawColor(0, 0, 0);
$pdf->SetLineWidth(0.3);
$pdf->SetFillColor(230, 230, 230);

// Space below header (keep original visual spacing)
$pdf->Ln(2);

// --- Customer ---
$pdf->SetX($tx);
$pdf->SetFont('freeserif', 'B', 10);
$pdf->Cell($tw, $row_h, $L['customer_details'], $border, 1, $align1, true);
$pdf->SetFont('freeserif', 'B', 9);
$pdf->SetX($tx);
$pdf->Cell($label_w, $row_h, $L['customer_name'], $border, 0, $align1);
$pdf->Cell($val_w, $row_h, trim($order['client_name'] ?: '—'), $border, 1, $align2);
$pdf->SetX($tx);
$pdf->Cell($label_w, $row_h, $L['address'], $border, 0, $align1);
$pdf->Cell($val_w, $row_h, trim($order['address'] ?: '—'), $border, 1, $align2);
$pdf->Ln(3);

// --- Order info ---
$pdf->Ln(8);
$pdf->SetX($tx);
$pdf->SetFont('freeserif', 'B', 10);
$pdf->Cell($tw, $row_h, $L['order_info'], $border, 1, $align1, true);
$pdf->SetFont('freeserif', 'B', 9);
$date = !empty($order['order_date']) ? date('d/m/Y', strtotime($order['order_date'])) : '—';
$serial = (isset($order['serial']) && $order['serial'] !== '' && $order['serial'] !== null) ? $order['serial'] : $order['order_id'];
$order_number_with_category = "\xE2\x80\x8E#" . (string)$serial . "\xE2\x80\x8E" . ($category_name !== '' ? ' ' . $category_name : '');
$pdf->SetX($tx);
$pdf->Cell($label_w, $row_h, $L['date'], $border, 0, $align1);
$pdf->setRTL(false);
$pdf->Cell($val_w, $row_h, $date, $border, 1, 'C');
$pdf->setRTL(true);
$pdf->SetX($tx);
$pdf->Cell($label_w, $row_h, $L['order_number'], $border, 0, $align1);
$pdf->Cell($val_w, $row_h, $order_number_with_category, $border, 1, $align2);
$pdf->SetX($tx);
$pdf->Cell($label_w, $row_h, $L['status'], $border, 0, $align1);
$pdf->Cell($val_w, $row_h, normalize_status_ar($order['status_name'] ?? ''), $border, 1, $align2);
$pdf->Ln(3);

// --- Items ---
$pdf->SetX($tx);
$pdf->SetFont('freeserif', 'B', 9);
$col1 = 12;
$col2 = $tw - 12 - 22;
$col3 = 22;
$pdf->Cell($col1, 7, $L['item'], $border, 0, 'C', true);
$pdf->Cell($col2, 7, $L['description'], $border, 0, $align1, true);
$pdf->Cell($col3, 7, $L['total'], $border, 1, $align2, true);
$pdf->SetFont('freeserif', 'B', 9);

$subtotal = 0;
$n = 1;
foreach ($details as $d) {
    $name = sanitize_pdf_text($d['product_name'] ?: $d['product_name_custom'] ?: '—');
    $item_note = sanitize_pdf_text($d['note'] ?? '');
    $price = (float)($d['price'] ?? 0);
    $subtotal += $price;
    $pdf->SetX($tx);
    $pdf->Cell($col1, $row_h, (string)$n++, $border, 0, 'C');
    $pdf->Cell($col2, $row_h, $name, $border, 0, $align1);
    $pdf->setRTL(false);
    $pdf->Cell($col3, $row_h, format_currency_ar($price), $border, 1, 'C');
    $pdf->setRTL(true);

    if ($item_note !== '') {
        $pdf->SetFont('freeserif', '', 8);
        $pdf->SetX($tx);
        $pdf->MultiCell($tw, 5, 'ملاحظات: ' . $item_note, 'LRB', $align1, false, 1, $tx, '', true, 0, false, true, 0, 'T', false);
        $pdf->SetFont('freeserif', 'B', 9);
    }
}
if (count($details) === 0) {
    $pdf->SetX($tx);
    $pdf->Cell($col1, $row_h, '—', $border, 0, 'C');
    $pdf->Cell($col2, $row_h, '—', $border, 0, $align1);
    $pdf->setRTL(false);
    $pdf->Cell($col3, $row_h, format_currency_ar(0), $border, 1, 'C');
    $pdf->setRTL(true);
}
$pdf->Ln(3);

// --- Total (below items table) ---
$pdf->SetX($tx);
$pdf->SetFont('freeserif', 'B', 10);
$pdf->Cell($tw - 24, 7, $L['total_label'], $border, 0, $align1, true);
$pdf->setRTL(false);
$pdf->Cell(24, 7, format_currency_ar((float)$order['total']), $border, 1, 'C', true);
$pdf->setRTL(true);
$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(4);

if (is_file($header_qr_path)) {
    $qr_size = 26;
    $x_qr = $tx + (($tw - $qr_size) / 2);
    $pdf->setRTL(false);
    $pdf->Image($header_qr_path, $x_qr, $pdf->GetY(), $qr_size, $qr_size, '', '', '', false, 300, '', false, false, 0, true);
    $pdf->setRTL(true);
    $pdf->Ln(28);
}

if (function_exists('ob_get_clean')) {
    while (ob_get_level()) {
        ob_end_clean();
    }
}
$pdf->Output('order_' . $order_id . '.pdf', 'I');
