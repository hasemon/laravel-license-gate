<?php

namespace Hasemon\LaravelLicenseGate\Actions;

use Hasemon\LaravelLicenseGate\Contracts\LicenseStore;
use Hasemon\LaravelLicenseGate\Support\LicenseCipher;

class StoreLicenseAction
{
    public function __construct(
        private readonly LicenseStore $licenseStore,
        private readonly LicenseCipher $licenseCipher,
    ) {}

    public function __invoke(string $licenseKey): void
    {
        $normalizedKey = trim($licenseKey);
        $expiresAt = $this->licenseCipher->decrypt($normalizedKey);

        $this->licenseStore->store($normalizedKey, $expiresAt);
    }
}
