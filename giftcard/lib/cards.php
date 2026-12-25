<?php
/** JSON storage ng mga card (walang database) - isang file kada card sa data/cards/. */

const CARD_DIR = __DIR__ . '/../data/cards';

function card_path($id) {
    return preg_match('/^[a-f0-9]{32}$/', (string) $id) ? CARD_DIR . '/' . $id . '.json' : null;
}

function card_load($id) {
    $p = card_path($id);
    if (!$p || !is_file($p)) return null;
    $card = json_decode((string) file_get_contents($p), true);
    return is_array($card) ? $card : null;
}

/** Nililinis ang galing sa browser; mga kilalang field lang ang itinatabi. */
function card_clean(array $in) {
    $text = function ($key, $max, $default) use ($in) {
        $v = isset($in[$key]) && is_string($in[$key]) ? trim($in[$key]) : '';
        if (function_exists('mb_substr')) $v = mb_substr($v, 0, $max, 'UTF-8');
        return $v !== '' ? $v : $default;
    };

    $colors = null;
    if (!empty($in['colors']) && is_array($in['colors'])) {
        $colors = [];
        foreach (['base', 'foil', 'text', 'studio'] as $k) {
            $v = $in['colors'][$k] ?? '';
            if (!is_string($v) || !preg_match('/^#[0-9a-fA-F]{6}$/', $v)) { $colors = null; break; }
            $colors[$k] = $v;
        }
    }

    $photo = '';
    if (!empty($in['photo']) && is_string($in['photo']) && strlen($in['photo']) < 2000000
        && preg_match('#^data:image/jpeg;base64,([A-Za-z0-9+/=]+)$#', $in['photo'], $m)) {
        $info = @getimagesizefromstring((string) base64_decode($m[1], true));
        if ($info && $info[2] === IMAGETYPE_JPEG) $photo = $in['photo'];
    }

    return [
        'coverTitle'    => $text('coverTitle', 80, 'MERRY CHRISTMAS & HAPPY NEW YEAR'),
        'coverSubtitle' => $text('coverSubtitle', 60, "Season's Greetings"),
        'recipient'     => $text('recipient', 60, 'Friend'),
        'sender'        => $text('sender', 60, 'Someone Special'),
        'leftHeading'   => $text('leftHeading', 60, 'Warmest Wishes'),
        'message'       => $text('message', 8000, 'Merry Christmas and a Happy New Year!'),
        'theme'         => in_array($in['theme'] ?? '', ['pine', 'crimson', 'obsidian'], true) ? $in['theme'] : 'pine',
        'colors'        => $colors,
        'photo'         => $photo,
    ];
}

function card_save(array $card) {
    if (!is_dir(CARD_DIR)) mkdir(CARD_DIR, 0775, true);
    $id = bin2hex(random_bytes(16));
    $json = json_encode($card, JSON_UNESCAPED_UNICODE);
    if ($json === false || file_put_contents(card_path($id), $json, LOCK_EX) === false) return null;
    return $id;
}
