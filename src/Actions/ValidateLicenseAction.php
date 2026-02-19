<?php

namespace Hasemon\LaravelLicenseGate\Actions;

use Hasemon\LaravelLicenseGate\Contracts\LicenseStore;
use Hasemon\LaravelLicenseGate\Support\LicenseCipher;

class ValidateLicenseAction
{
    public function __construct(
        private readonly LicenseStore $licenseStore,
        private readonly LicenseCipher $licenseCipher,
    ) {}

    public function __invoke(): bool
    {
        $licenseKey = $this->licenseStore->getLicenseKey();

        if ($licenseKey === null || trim($licenseKey) === '') {
            return false;
        }

        $expiresAt = $this->licenseCipher->decrypt($licenseKey);

        if ($expiresAt === null) {
            return false;
        }

        return ! $expiresAt->isPast();
    }
}
