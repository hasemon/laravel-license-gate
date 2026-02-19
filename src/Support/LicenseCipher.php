<?php

namespace Hasemon\LaravelLicenseGate\Support;

use Carbon\Carbon;
use DateTimeInterface;
use RuntimeException;
use Throwable;

class LicenseCipher
{
    private readonly string $key;

    public function __construct(
        private readonly string $secret,
        private readonly string $cipher,
        private readonly int $ivLength,
    ) {
        $this->key = hash('sha256', $this->secret, true);
    }

    public function encrypt(DateTimeInterface $expiresAt): string
    {
        $payload = $expiresAt->format('c');
        $iv = random_bytes($this->ivLength);
        $ciphertext = openssl_encrypt(
            $payload,
            $this->cipher,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv
        );

        if ($ciphertext === false) {
            throw new RuntimeException('License encryption failed.');
        }

        return base64_encode($iv.$ciphertext);
    }

    public function decrypt(string $licenseKey): ?Carbon
    {
        $normalizedKey = trim($licenseKey);

        if ($normalizedKey === '') {
            return null;
        }

        $raw = base64_decode($normalizedKey, true);

        if ($raw === false || strlen($raw) < $this->ivLength) {
            return null;
        }

        $iv = substr($raw, 0, $this->ivLength);
        $ciphertext = substr($raw, $this->ivLength);
        $payload = openssl_decrypt(
            $ciphertext,
            $this->cipher,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv
        );

        if ($payload === false) {
            return null;
        }

        try {
            return Carbon::parse($payload);
        } catch (Throwable) {
            return null;
        }
    }
}
