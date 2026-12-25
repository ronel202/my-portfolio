<?php
use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/lib/cards.php';
require __DIR__ . '/lib/email.php';
require __DIR__ . '/lib/PHPMailer/Exception.php';
require __DIR__ . '/lib/PHPMailer/PHPMailer.php';
require __DIR__ . '/lib/PHPMailer/SMTP.php';

header('Content-Type: application/json; charset=utf-8');

function reply($ok, $message, $status = 200, array $extra = []) {
    http_response_code($status);
    echo json_encode(['ok' => $ok, 'message' => $message] + $extra);
    exit;
}

// application/json lang: hindi ito kayang i-submit ng form galing sa ibang website.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
    reply(false, 'Invalid request.', 405);
}
$in = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($in)) reply(false, 'Invalid request.', 400);

$app = require __DIR__ . '/config/app.php';

$host  = $_SERVER['HTTP_HOST'] ?? '';
$local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
    && preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/i', $host)
    && empty($_SERVER['HTTP_X_FORWARDED_FOR']);
if (!$local && !hash_equals((string) $app['send_key'], (string) ($in['sendKey'] ?? ''))) {
    reply(false, 'Send key required.', 403, ['needKey' => true]);
}

$to = trim((string) ($in['to'] ?? ''));
if (!filter_var($to, FILTER_VALIDATE_EMAIL)) reply(false, 'Please enter a valid recipient email address.', 422);

$cred = is_file(__DIR__ . '/config/mail_credentials.php') ? include __DIR__ . '/config/mail_credentials.php' : null;
if (empty($cred['username']) || empty($cred['password'])) reply(false, 'Email is not configured (config/mail_credentials.php).', 500);

// Limit kada oras
$rateFile = __DIR__ . '/data/rate.json';
$times = is_file($rateFile) ? (json_decode((string) file_get_contents($rateFile), true) ?: []) : [];
$times = array_values(array_filter($times, function ($t) { return $t > time() - 3600; }));
if (count($times) >= (int) $app['max_per_hour']) reply(false, 'Hourly send limit reached. Try again later.', 429);

$card = card_clean(is_array($in['card'] ?? null) ? $in['card'] : []);
$id = card_save($card);
if (!$id) reply(false, 'Could not save the card. Check that the data folder is writable.', 500);

$base = rtrim((string) $app['base_url'], '/');
if ($base === '') {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $base = ($https ? 'https://' : 'http://') . $host . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
}
$link = $base . '/view.php?c=' . $id;

$subject = trim((string) ($in['subject'] ?? ''));
$subject = $subject !== '' ? mb_substr($subject, 0, 150, 'UTF-8') : 'You received a Christmas & New Year 2027 Gift Card!';

$body = card_email_html($card, $link);

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $cred['username'];
    $mail->Password   = $cred['password'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->Timeout    = 12;
    $mail->CharSet    = 'UTF-8';
    $mail->setFrom($cred['username'], $card['sender'] . ' (Holiday Card)');
    $mail->addAddress($to, $card['recipient']);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $body;
    $mail->AltBody = "Dear {$card['recipient']},\n\n{$card['sender']} sent you a 3D holiday card.\nView My Card: $link";
    $mail->send();
} catch (\Exception $ex) {
    @unlink(card_path($id));
    error_log('giftcard send: ' . $mail->ErrorInfo);
    reply(false, 'Email could not be sent: ' . $mail->ErrorInfo, 502);
}

$times[] = time();
file_put_contents($rateFile, json_encode($times), LOCK_EX);
reply(true, 'Card sent to ' . $to . '!', 200, ['link' => $link]);
