<?php

$whatsappNumber = '905392503741';
$supportEmail = 'atakantulum334@gmail.com';
$supportSmtpUsername = trim((string) (getenv('MANOLD_SMTP_USERNAME') ?: $supportEmail));
$supportSmtpPassword = preg_replace('/\s+/', '', (string) (getenv('MANOLD_SMTP_PASSWORD') ?: '')) ?? '';
