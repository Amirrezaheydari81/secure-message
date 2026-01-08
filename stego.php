<?php
require_once 'fawords-array.php';

/* ========== Encode Hybrid ========== */
function encodeHybrid(string $text): string
{
    global $faWords, $emojis;

    $binary = '';
    foreach (str_split($text) as $c) {
        $binary .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
    }

    $out = [];

    for ($i = 0; $i < strlen($binary); $i += 8) {
        $byte = substr($binary, $i, 8);

        // 5 بیت فارسی + 3 بیت ایموجی
        $faBits = bindec(substr($byte, 0, 5));
        $emBits = bindec(substr($byte, 5, 3));

        $out[] = $faWords[$faBits];
        $out[] = $emojis[$emBits];

        // تزئینی تصادفی (فارسی یا emoji)
        $rand = rand(0, 2);
        if ($rand == 0) $out[] = $faWords[rand(0, count($faWords) - 1)];
        if ($rand == 1) $out[] = $emojis[rand(0, count($emojis) - 1)];
        // اگر 2، چیزی اضافه نمی‌شود
    }

    return implode(' ', $out);
}

/* ========== Decode Hybrid ========== */
function decodeHybrid(string $text): string
{
    global $faRev, $emRev;

    $tokens = preg_split('/\s+/u', trim($text));
    $binary = '';

    for ($i = 0; $i < count($tokens) - 1; $i++) {
        if (isset($faRev[$tokens[$i]]) && isset($emRev[$tokens[$i + 1]])) {
            $binary .= str_pad(decbin($faRev[$tokens[$i]]), 5, '0', STR_PAD_LEFT);
            $binary .= str_pad(decbin($emRev[$tokens[$i + 1]]), 3, '0', STR_PAD_LEFT);
            $i++; // جفت مصرف شد
        }
    }

    $out = '';
    for ($i = 0; $i < strlen($binary); $i += 8) {
        $out .= chr(bindec(substr($binary, $i, 8)));
    }

    return $out;
}
