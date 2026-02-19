<?php

namespace Hasemon\LaravelLicenseGate\Contracts;

use Carbon\CarbonInterface;

interface LicenseStore
{
    public function getLicenseKey(): ?string;

    public function store(string $licenseKey, ?CarbonInterface $licenseExpiresAt): void;
}
