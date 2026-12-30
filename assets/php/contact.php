<?php
/*
 * Contact / quote form handler.
 * - Server-side validation and safe input handling
 * - Honeypot spam protection + simple per-IP throttle + same-origin check
 * - Sends through SMTP (PHPMailer) when configured in include/config.php, otherwise PHP mail()
 */
require_once __DIR__ . '/../../include/config.php';

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

function respond($code, $message, $isAjax)
{
    global $BASE;
    http_response_code($code);
    header('X-Robots-Tag: noindex, nofollow');
    if ($isAjax) {
        header('Content-Type: text/plain; charset=utf-8');
        echo $message;
    } else {
        header('Content-Type: text/html; charset=utf-8');
        $m = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
           . '<meta name="robots" content="noindex, nofollow"><title>Contact | Destination VISA &amp; Passport</title></head>'
           . '<body style="font-family:Arial,sans-serif;max-width:600px;margin:60px auto;padding:0 20px">'
           . '<p>' . $m . '</p><p><a href="' . $BASE . '/contact-us">&larr; Back to contact page</a></p></body></html>';
    }
    exit;
}

function clean($v, $max)
{
    $v = is_string($v) ? $v : '';
    $v = strip_tags($v);
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v);
    $v = trim($v);
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}

if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, 'Method not allowed.', $isAjax);
}

// Same-origin check
if (!empty($_SERVER['HTTP_ORIGIN'])) {
    $originHost = preg_replace('/^www\./', '', strtolower((string) parse_url($_SERVER['HTTP_ORIGIN'], PHP_URL_HOST)));
    if ($originHost !== $__host) {
        respond(403, 'Request not allowed.', $isAjax);
    }
}

// Honeypot: real visitors never see or fill this field. Pretend success to bots.
if (!empty($_POST['website'])) {
    respond(200, 'Thank you! Your message has been sent successfully.', $isAjax);
}

// Throttle: one submission per IP every 20 seconds
$ip   = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
$lock = rtrim(sys_get_temp_dir(), '/\\') . '/dvp_form_' . md5($ip);
if (is_file($lock) && (time() - (int) @filemtime($lock)) < 20) {
    respond(429, 'Please wait a few seconds before sending another message.', $isAjax);
}

$name    = clean(isset($_POST['name']) ? $_POST['name'] : '', 100);
$email   = clean(isset($_POST['email']) ? $_POST['email'] : '', 150);
$phone   = clean(isset($_POST['phone']) ? $_POST['phone'] : '', 20);
$subject = clean(isset($_POST['subject']) ? $_POST['subject'] : '', 150);
$message = clean(isset($_POST['message']) ? $_POST['message'] : '', 3000);
$visaIdx = clean(isset($_POST['visa']) ? $_POST['visa'] : '', 3);
$ctryIdx = clean(isset($_POST['country']) ? $_POST['country'] : '', 3);

$visaMap = ['1' => 'Business Visa', '2' => 'Student Visa', '3' => 'Job Seeker Visa', '4' => 'Tourist Visa', '5' => 'Migrate Visa', '6' => 'Transit Visa'];
$ctryMap = ['1' => 'USA', '2' => 'Canada', '3' => 'United States', '4' => 'United Kingdom', '5' => 'Singapore', '6' => 'Dubai', '7' => 'Australia', '8' => 'China', '9' => 'SCHENGEN (All countries)'];
$visa    = isset($visaMap[$visaIdx]) ? $visaMap[$visaIdx] : '';
$country = isset($ctryMap[$ctryIdx]) ? $ctryMap[$ctryIdx] : '';

$errors = [];
$len = function ($s) { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); };

if ($len($name) < 2)                                   { $errors[] = 'Please enter your name.'; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL))        { $errors[] = 'Please enter a valid email address.'; }
if ($phone !== '') {
    $digits = preg_replace('/\D/', '', $phone);
    if (!preg_match('/^[0-9+()\-\s]+$/', $phone) || strlen($digits) < 10 || strlen($digits) > 15) {
        $errors[] = 'Please enter a valid phone number (at least 10 digits).';
    }
}
if (isset($_POST['subject']) && $len($subject) < 2)    { $errors[] = 'Please enter a subject.'; }
if ($len($message) < 5)                                { $errors[] = 'Please write your message.'; }

if ($errors) {
    respond(422, implode(' ', $errors), $isAjax);
}

if ($subject === '') {
    $subject = 'Free consultation request' . ($visa !== '' ? ' - ' . $visa : '');
}
$subject = str_replace(["\r", "\n"], ' ', $subject);

$body  = "New enquiry from the website\n\n";
$body .= "Name: {$name}\nEmail: {$email}\n";
if ($phone !== '')   { $body .= "Phone: {$phone}\n"; }
if ($visa !== '')    { $body .= "Visa type: {$visa}\n"; }
if ($country !== '') { $body .= "Country: {$country}\n"; }
$body .= "Subject: {$subject}\n\nMessage:\n{$message}\n\n---\nSent from: " . $SITE_URL . "\nIP: {$ip}\n";

$sent = false;
try {
    if (!empty($SMTP['host'])) {
        require_once __DIR__ . '/../../include/phpmailer/Exception.php';
        require_once __DIR__ . '/../../include/phpmailer/PHPMailer.php';
        require_once __DIR__ . '/../../include/phpmailer/SMTP.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $SMTP['host'];
        $mail->Port       = (int) $SMTP['port'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $SMTP['username'];
        $mail->Password   = $SMTP['password'];
        $mail->SMTPSecure = $SMTP['secure'];
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom($SMTP['from'], $BUSINESS['name']);
        $mail->addAddress($MAIL_TO);
        $mail->addReplyTo($email, $name);
        $mail->Subject = 'Website enquiry: ' . $subject;
        $mail->Body    = $body;
        $mail->isHTML(false);
        $mail->send();
        $sent = true;
    } else {
        $from    = $SMTP['from'];
        $headers = "From: {$BUSINESS['name']} <{$from}>\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        $sent    = @mail($MAIL_TO, '=?UTF-8?B?' . base64_encode('Website enquiry: ' . $subject) . '?=', $body, $headers);
    }
} catch (Exception $e) {
    error_log('Contact form mail error: ' . $e->getMessage());
    $sent = false;
}

if ($sent) {
    @touch($lock);
    respond(200, 'Thank you! Your message has been sent successfully. We will contact you shortly.', $isAjax);
}
respond(500, 'Sorry, your message could not be sent right now. Please call us on ' . $BUSINESS['phone'] . '.', $isAjax);
