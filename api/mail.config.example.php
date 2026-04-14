<?php

/**
 * Salin ke api/mail.config.php dan isi kredensial SMTP agar OTP terkirim ke email.
 * File mail.config.php tidak di-commit (.gitignore).
 */
return [
    'enabled' => true,
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'encryption' => 'tls',
    'username' => '',
    'password' => '',
    'from_email' => '',
    'from_name' => 'ASA Berjodoh',
];
