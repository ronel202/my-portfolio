<?php
/** HTML ng email: sumusunod sa kulay ng card (tema o custom na kulay). */

/** Kapareho ng default ng bawat tema sa template.php. */
function card_palette(array $card) {
    $themes = [
        'pine'     => ['base' => '#0b241c', 'foil' => '#d4af37', 'studio' => '#0b1326'],
        'crimson'  => ['base' => '#3c0d16', 'foil' => '#e0be86', 'studio' => '#120b18'],
        'obsidian' => ['base' => '#121318', 'foil' => '#d4af37', 'studio' => '#0b1020'],
    ];
    return !empty($card['colors']) ? $card['colors'] : $themes[$card['theme']];
}

/** Puti o maitim na sulat, depende kung alin ang mas mababasa sa background. */
function ink_on($hex) {
    list($r, $g, $b) = sscanf($hex, '#%02x%02x%02x');
    return (0.299 * $r + 0.587 * $g + 0.114 * $b) > 140 ? '#16181c' : '#ffffff';
}

function card_email_html(array $card, $link) {
    $e = function ($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); };
    $c = card_palette($card);
    $ink = ink_on($c['base']);
    // Kung halos magkakulay ang foil at card, gamitin ang kulay ng sulat para mabasa.
    $lum = function ($hex) { list($r, $g, $b) = sscanf($hex, '#%02x%02x%02x'); return 0.299 * $r + 0.587 * $g + 0.114 * $b; };
    $accent = abs($lum($c['foil']) - $lum($c['base'])) < 60 ? $ink : $c['foil'];

    return '<div style="background-color:' . $c['studio'] . ';padding:32px 16px;font-family:Arial,sans-serif;text-align:center">'
        . '<div style="max-width:460px;margin:0 auto;background-color:' . $c['base'] . ';border:1px solid ' . $c['foil'] . ';border-radius:16px;padding:34px 24px">'
        . '<p style="margin:0;color:' . $ink . ';font-size:11px;letter-spacing:4px;text-transform:uppercase">' . $e($card['coverSubtitle']) . '</p>'
        . '<h1 style="margin:14px 0 24px;color:' . $accent . ';font-family:Georgia,serif;font-size:22px">' . $e($card['coverTitle']) . '</h1>'
        . '<p style="margin:0 0 26px;color:' . $ink . ';font-size:15px;line-height:1.6">Dear ' . $e($card['recipient']) . ',<br>'
        . '<strong>' . $e($card['sender']) . '</strong> sent you a 3D holiday card.</p>'
        . '<a href="' . $e($link) . '" style="display:inline-block;background-color:' . $accent . ';color:' . ink_on($accent) . ';text-decoration:none;font-weight:bold;font-size:15px;padding:14px 34px;border-radius:999px">View My Card</a>'
        . '<p style="margin:26px 0 0;color:' . $ink . ';font-size:11px;word-break:break-all">If the button does not work, open this link:<br>'
        . '<a href="' . $e($link) . '" style="color:' . $ink . '">' . $e($link) . '</a></p>'
        . '</div></div>';
}
