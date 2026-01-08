<?php
require 'crypto.php';
require 'stego.php';

$message = $_POST['message'] ?? '';
if (!$message) exit('پیامی وارد نشده');

$encrypted = encryptMessage($message);
$hidden = encodeHybrid($encrypted);

echo $hidden;
