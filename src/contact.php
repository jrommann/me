<?php
// Sends the contact form to the site owner using the server's PHP mail().
const TO_ADDRESS   = 'jacob@rommann.com';
const FROM_ADDRESS = 'jacob@rommann.com'; // should be an address on the server's own domain
const SITE_NAME    = 'Jacob Rommann';

function page(string $title, string $text, int $status = 200): void {
    http_response_code($status);
    $t = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $m = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    echo <<<HTML
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{$t} | Jacob Rommann</title>
<link rel="stylesheet" href="assets/css/terminal.css">
</head>
<body class="contact">
<div class="term">
<div class="bar"><span class="dots"><i></i><i></i><i></i></span> {$t}</div>
<div class="screen">
<div class="name">Jacob Rommann</div>
<div class="tag">Creator, builder, gamer and geek.</div>
<nav><a href="index.html">about</a> <a href="resume.html">resume</a> <a href="portfolio.html">portfolio</a> <a href="contact.html">contact</a></nav>
<hr>
<main><h2>{$t}</h2><div class="section-body"><p>{$m}</p><p><a href="contact.html">Back to the contact form</a></p></div></main>
</div>
</div>
</body>
</html>
HTML;
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: contact.html');
    exit;
}

// Honeypot: real visitors never fill this in. Pretend success so bots move on.
if (trim((string)($_POST['website'] ?? '')) !== '') {
    page('Message sent', 'Thanks! Your message has been sent.');
}

$name    = trim((string)($_POST['name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

// Strip anything that could break out of a mail header.
$nameClean = trim(preg_replace('/[\r\n\t]+/', ' ', $name));

if ($nameClean === '' || $email === '' || $message === '') {
    page('Missing information', 'Please enter your name, email and a message.', 400);
}
if (mb_strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    page('Invalid email', 'Please enter a valid email address.', 400);
}
if (mb_strlen($nameClean) > 100 || mb_strlen($message) > 5000) {
    page('Message too long', 'Your name or message is too long.', 400);
}

$subject = 'Contact Me: ' . $nameClean;
$body    = "Email: {$email}\r\n\r\n" . str_replace(["\r\n", "\r"], "\n", $message) . "\r\n";
$headers = [
    'From' => SITE_NAME . ' <' . FROM_ADDRESS . '>',
    'Reply-To' => $email,
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=UTF-8',
    'X-Mailer' => 'PHP/' . phpversion(),
];
$headerStr = '';
foreach ($headers as $k => $v) { $headerStr .= "{$k}: {$v}\r\n"; }

$ok = mail(TO_ADDRESS, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headerStr);

if ($ok) {
    page('Message sent', 'Thanks! Your message has been sent.');
}
page('Message not sent', 'Sorry, something went wrong sending your message. Please try again later.', 500);
