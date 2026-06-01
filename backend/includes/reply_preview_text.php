<?php
/**
 * Build a short human-readable preview for the message being replied to (WhatsApp-style),
 * instead of showing raw JSON for product/order messages.
 */
function format_reply_preview_for_parent_message($raw_message, $message_type, $attachment_path = null)
{
    $message_type = $message_type !== null && $message_type !== '' ? trim((string)$message_type) : 'text';
    $raw = $raw_message !== null ? (string)$raw_message : '';
    $att = $attachment_path !== null && $attachment_path !== '' ? (string)$attachment_path : '';

    if ($message_type === 'voice') {
        return 'Voice message';
    }
    if ($message_type === 'image') {
        return 'Photo';
    }
    if ($message_type === 'video') {
        return 'Video';
    }
    if ($message_type === 'pdf' || $message_type === 'file') {
        return 'Document';
    }
    if ($message_type === 'text' && $att !== '') {
        $ext = strtolower(pathinfo($att, PATHINFO_EXTENSION));
        $imgExt = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        if (in_array($ext, $imgExt, true) || strpos($att, 'external:') === 0) {
            return 'Photo';
        }
    }
    if ($message_type === 'location') {
        $t = trim($raw);
        if ($t !== '' && strpos($t, '{') !== 0) {
            return mb_strlen($t) > 120 ? mb_substr($t, 0, 117) . '…' : $t;
        }
        return 'Location';
    }

    if ($message_type === 'product') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $name = isset($decoded['name']) ? trim((string)$decoded['name']) : '';
            $opt = isset($decoded['selected_option']) ? trim((string)$decoded['selected_option']) : '';
            $price = isset($decoded['selected_price']) ? $decoded['selected_price'] : (isset($decoded['price']) ? $decoded['price'] : '');
            $parts = [];
            if ($name !== '') {
                $parts[] = $name;
            }
            if ($opt !== '') {
                $parts[] = $opt;
            }
            if ($price !== '' && $price !== null) {
                $parts[] = $price . ' JD';
            }
            $line = implode(' · ', $parts);
            return $line !== '' ? $line : 'Product';
        }
        return 'Product';
    }

    if ($message_type === 'order' || $message_type === 'client_order') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $prods = isset($decoded['products']) && is_array($decoded['products']) ? $decoded['products'] : [];
            $names = [];
            foreach ($prods as $p) {
                if (!is_array($p)) {
                    continue;
                }
                $n = $p['product_name'] ?? $p['product_name_custom'] ?? $p['name'] ?? '';
                if ($n !== '') {
                    $names[] = trim((string)$n);
                }
            }
            $names = array_values(array_filter($names));
            $line = '';
            if (!empty($names)) {
                $line = implode(', ', array_slice($names, 0, 2));
                if (count($names) > 2) {
                    $line .= '…';
                }
            }
            $total = isset($decoded['total']) ? trim((string)$decoded['total']) : '';
            if ($line === '' && $total !== '') {
                $line = 'Total: ' . $total . ' JD';
            }
            return $line !== '' ? $line : 'Order';
        }
        return 'Order';
    }

    $trim = trim($raw);
    if ($trim !== '' && $trim[0] === '{') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            if (!empty($decoded['name'])) {
                return mb_strlen($decoded['name']) > 120 ? mb_substr($decoded['name'], 0, 117) . '…' : (string)$decoded['name'];
            }
            if (!empty($decoded['order_id']) || !empty($decoded['products'])) {
                return format_reply_preview_for_parent_message($raw, 'order', null);
            }
        }
    }

    if ($trim === '') {
        return 'Message';
    }
    return mb_strlen($trim) > 120 ? mb_substr($trim, 0, 117) . '…' : $trim;
}
