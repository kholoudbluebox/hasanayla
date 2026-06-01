<?php

/**
 * Resolve API / push notification language (ar|en).
 */
function api_resolve_lang($hint = null): string
{
    if (is_string($hint) && in_array($hint, ['ar', 'en'], true)) {
        return $hint;
    }

    foreach (['lang', 'language'] as $key) {
        if (!empty($_POST[$key]) && in_array($_POST[$key], ['ar', 'en'], true)) {
            return (string)$_POST[$key];
        }
        if (!empty($_GET[$key]) && in_array($_GET[$key], ['ar', 'en'], true)) {
            return (string)$_GET[$key];
        }
    }

    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }
    if (!empty($_SESSION['lang']) && in_array($_SESSION['lang'], ['ar', 'en'], true)) {
        return (string)$_SESSION['lang'];
    }

    $cookieName = defined('AREVENTS_LANG_COOKIE') ? AREVENTS_LANG_COOKIE : 'arevents_lang';
    if (!empty($_COOKIE[$cookieName]) && in_array($_COOKIE[$cookieName], ['ar', 'en'], true)) {
        return (string)$_COOKIE[$cookieName];
    }

    return 'ar';
}

/**
 * Pick Arabic or English string.
 */
function api_localize(string $ar, string $en, $lang = null): string
{
    return api_resolve_lang($lang) === 'en' ? $en : $ar;
}

/**
 * Build a bilingual push notification payload.
 */
function api_push_notification(string $titleAr, string $titleEn, string $bodyAr, string $bodyEn, array $data = [], $lang = null): array
{
    $lang = api_resolve_lang($lang);
    $data['title_ar'] = $titleAr;
    $data['title_en'] = $titleEn;
    $data['message_ar'] = $bodyAr;
    $data['message_en'] = $bodyEn;

    return [
        'title_ar' => $titleAr,
        'title_en' => $titleEn,
        'message_ar' => $bodyAr,
        'message_en' => $bodyEn,
        'title' => api_localize($titleAr, $titleEn, $lang),
        'message' => api_localize($bodyAr, $bodyEn, $lang),
        'data' => $data,
        'lang' => $lang,
    ];
}

/**
 * Order status labels for notifications (matches mobile UI mapping).
 */
function api_order_status_labels(int $statusId, string $fallbackName = ''): array
{
    $map = [
        1 => ['ar' => 'قيد العمل', 'en' => 'In Progress'],
        2 => ['ar' => 'جاهز', 'en' => 'Ready'],
        3 => ['ar' => 'قيد التوصيل', 'en' => 'In Delivery'],
        4 => ['ar' => 'تم الاستلام', 'en' => 'Delivered'],
        5 => ['ar' => 'ملغي', 'en' => 'Cancelled'],
        7 => ['ar' => 'مرفوض', 'en' => 'Rejected'],
        9 => ['ar' => 'جاري التوصيل داخلي', 'en' => 'In Delivery Internal'],
        10 => ['ar' => 'جاري التوصيل خارجي', 'en' => 'In Delivery External'],
    ];

    if (isset($map[$statusId])) {
        return $map[$statusId];
    }

    $raw = trim($fallbackName);
    if ($raw !== '') {
        return ['ar' => $raw, 'en' => $raw];
    }

    return ['ar' => 'قيد التوصيل', 'en' => 'In Delivery'];
}

function api_order_status_label(int $statusId, string $fallbackName = '', $lang = null): string
{
    $labels = api_order_status_labels($statusId, $fallbackName);
    return api_localize($labels['ar'], $labels['en'], $lang);
}

function api_points_effect_labels(int $pointsEffect): array
{
    if ($pointsEffect === -1) {
        return ['ar' => 'نقصان', 'en' => 'Decrease'];
    }
    return ['ar' => 'زيادة', 'en' => 'Increase'];
}

function api_push_chat_notification(string $body, array $data = [], $lang = null): array
{
    return api_push_notification(
        'لديك رسالة جديدة',
        'You have a new message',
        $body,
        $body,
        $data,
        $lang
    );
}

function api_normalize_push_message(array $message, $lang = null): array
{
    if (!empty($message['title_ar']) || !empty($message['title_en'])) {
        $titleAr = (string)($message['title_ar'] ?? $message['title'] ?? '');
        $titleEn = (string)($message['title_en'] ?? $titleAr);
        $bodyAr = (string)($message['message_ar'] ?? $message['message'] ?? '');
        $bodyEn = (string)($message['message_en'] ?? $bodyAr);
        $lang = api_resolve_lang($lang ?? ($message['lang'] ?? null));

        $message['title_ar'] = $titleAr;
        $message['title_en'] = $titleEn;
        $message['message_ar'] = $bodyAr;
        $message['message_en'] = $bodyEn;
        $message['title'] = api_localize($titleAr, $titleEn, $lang);
        $message['message'] = api_localize($bodyAr, $bodyEn, $lang);
        $message['lang'] = $lang;

        if (!isset($message['data']) || !is_array($message['data'])) {
            $message['data'] = [];
        }
        $message['data']['title_ar'] = $titleAr;
        $message['data']['title_en'] = $titleEn;
        $message['data']['message_ar'] = $bodyAr;
        $message['data']['message_en'] = $bodyEn;
    }

    return $message;
}
