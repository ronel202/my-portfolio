<?php
// Ito ang binubuksan ng "View My Card": card lang, walang customize.
require __DIR__ . '/lib/cards.php';
$card = card_load($_GET['c'] ?? '');
header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');
if (!$card) {
    http_response_code(404);
    echo '<!DOCTYPE html><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Card not found</title>'
       . '<body style="background:#0b1326;color:#fae8b8;font-family:sans-serif;text-align:center;padding-top:20vh"><h1>Card not found</h1><p>This link is incorrect or the card was removed.</p>';
    exit;
}
require __DIR__ . '/template.php';
