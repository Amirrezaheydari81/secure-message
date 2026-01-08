<?php
require 'crypto.php';
require 'stego.php';

$text = $_POST['text'] ?? '';
if (!$text) exit('متنی ارسال نشده');

$decoded = decodeHybrid($text);
$plain = decryptMessage($decoded);

if ($plain === false) exit('❌ پیام معتبر نیست یا دستکاری شده');

echo $plain;
