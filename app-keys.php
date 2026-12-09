<?php
/*
 * JobConnect - keys file
 * Fill the 3 values below. Nothing else needs editing.
 * (Do not share this file with anyone, it has your secret key.)
 */

// 0) COLLEGE PROJECT MODE: true = fake "demo" payment, no Razorpay account and no real money needed.
//    Set to false only if you want the real Razorpay checkout (test keys below).
define('PAYMENT_DEMO_MODE', true);

// 1) Google: console.cloud.google.com > APIs & Services > Credentials > OAuth client ID (Web application)
//    Authorized JavaScript origins:  http://localhost
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com');

// 2) Razorpay: dashboard.razorpay.com > (Test Mode ON) > Settings > API Keys > Generate Test Key
define('RAZORPAY_KEY_ID', 'rzp_test_XXXXXXXXXXXXXX');
define('RAZORPAY_KEY_SECRET', 'XXXXXXXXXXXXXXXXXXXXXXXX');

// 3) Only if you see an "SSL certificate problem" error on XAMPP (localhost), change false to true.
//    Never use true on a live website.
define('DEV_DISABLE_SSL_VERIFY', false);
