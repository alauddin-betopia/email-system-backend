<?php

namespace App\Helper;

use Illuminate\Encryption\Encrypter;

class EncryptionHelper
{
    protected static function encrypter(): Encrypter
    {
        $key =  config('services.encryption.secret_key');
        $cipher = 'aes-256-cbc';

        if (str_starts_with($key, 'base64:')) {
            $key = base64_decode(substr($key, 7), true);
        }

        if ($key === false || strlen($key) !== 32) {
            throw new \RuntimeException('ENCRYPTION_SECRET_KEY must be 32 bytes for AES-256-CBC');
        }

        return new Encrypter($key, $cipher);
    }

    /**
     * Encrypt a string or array
     */
    public static function encrypt($value): string
    {
        if (is_array($value)) {
            $value = json_encode($value);
        }

        return self::encrypter()->encrypt($value);
    }

    /**
     * Decrypt a string and return array if JSON
     */
    public static function decrypt($encrypted)
    {
        $decrypted = self::encrypter()->decrypt($encrypted);

        // If JSON, convert back to array
        $decoded = json_decode($decrypted, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $decrypted;
    }
}
