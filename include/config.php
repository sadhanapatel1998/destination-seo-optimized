<?php
/*
 * Site-wide settings. This file is blocked from direct web access by .htaccess.
 */

// Business details (used for schema, emails and NAP consistency)
$BUSINESS = [
    'name'    => 'Destination VISA & Passport',
    'phone'   => '+91 9810679846',
    'phone2'  => '+91 9310679846',
    'landline'=> '0120-4254737',
    'email'   => 'destination0707@gmail.com',
    'street'  => 'Office No. 111, Block No. 4, First floor, Ganga Shopping Complex, Sector 29',
    'city'    => 'Noida',
    'state'   => 'Uttar Pradesh',
    'zip'     => '201303',
    'country' => 'IN',
];

// Canonical site URL: always HTTPS and non-www, taken from the live host name.
$__host   = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : 'localhost';
$__host   = preg_replace('/:\d+$/', '', $__host);
$__host   = preg_replace('/^www\./', '', $__host);
// Folder of this site relative to the web root ('' on a normal domain, '/folder' when run in a sub-folder, e.g. XAMPP).
$__root = str_replace('\\', '/', (string) realpath(dirname(__DIR__)));
$__doc  = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'])) : '';
$BASE   = ($__doc !== '' && stripos($__root, $__doc) === 0) ? rtrim(substr($__root, strlen($__doc)), '/') : '';

$SITE_URL = 'https://' . $__host . $BASE;

// Staging / development hosts must never be indexed (robots.txt + meta robots + X-Robots-Tag).
$IS_STAGING = (bool) preg_match('/^(localhost|127\.|10\.|192\.168\.)|(^|[.-])(staging|stage|dev|test|demo|preview)([.-]|$)/', $__host);

// ---- Contact form mail settings ----
// Mail is received at this address.
$MAIL_TO = 'destination0707@gmail.com';

// SMTP (fill in real details; leave SMTP_HOST empty to use PHP mail() instead).
// Example for Gmail: host smtp.gmail.com, port 587, secure 'tls', use an App Password.
$SMTP = [
    'host'     => '',                         // e.g. smtp.gmail.com
    'port'     => 587,
    'secure'   => 'tls',                      // 'tls' (587) or 'ssl' (465)
    'username' => '',                         // SMTP login (full e-mail address)
    'password' => '',                         // SMTP password / app password
    'from'     => 'destination0707@gmail.com',// must belong to the SMTP account/domain
];
