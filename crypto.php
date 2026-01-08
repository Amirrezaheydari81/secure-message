<?php
define('SECRET_KEY', 'CHANGE_THIS_SECRET_KEY_32_CHARS_MIN');

function getKey(): string
{
    return hash('sha256', SECRET_KEY, true);
}

function encryptMessage(string $message): string
{
    $key = getKey();
    $nonce = random_bytes(SODIUM_CRYPTO_AEAD_CHACHA20POLY1305_NPUBBYTES);
    $cipher = sodium_crypto_aead_chacha20poly1305_encrypt($message, '', $nonce, $key);
    return base64_encode($nonce . $cipher);
}

function decryptMessage(string $encoded)
{
    $key = getKey();
    $data = base64_decode($encoded, true);
    if ($data === false) return false;

    $nonceLen = SODIUM_CRYPTO_AEAD_CHACHA20POLY1305_NPUBBYTES;
    if (strlen($data) <= $nonceLen) return false;

    $nonce = substr($data, 0, $nonceLen);
    $cipher = substr($data, $nonceLen);

    return sodium_crypto_aead_chacha20poly1305_decrypt($cipher, '', $nonce, $key);
}
