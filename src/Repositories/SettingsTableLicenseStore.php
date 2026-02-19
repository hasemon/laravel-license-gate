<?php

namespace Hasemon\LaravelLicenseGate\Repositories;

use Carbon\CarbonInterface;
use Hasemon\LaravelLicenseGate\Contracts\LicenseStore;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Database\DatabaseManager;
use RuntimeException;

class SettingsTableLicenseStore implements LicenseStore
{
    public function __construct(
        private readonly DatabaseManager $database,
        private readonly ConfigRepository $config,
    ) {}

    public function getLicenseKey(): ?string
    {
        $record = $this->database->table($this->table())->first();

        if ($record === null) {
            return null;
        }

        $licenseKeyColumn = $this->licenseKeyColumn();
        $licenseKey = $record->{$licenseKeyColumn} ?? null;

        if ($licenseKey === null) {
            return null;
        }

        return (string) $licenseKey;
    }

    public function store(string $licenseKey, ?CarbonInterface $licenseExpiresAt): void
    {
        $table = $this->database->table($this->table());
        $licenseKeyColumn = $this->licenseKeyColumn();
        $licenseExpiresAtColumn = $this->licenseExpiresAtColumn();
        $existing = $table->first();

        $payload = [
            $licenseKeyColumn => $licenseKey,
            $licenseExpiresAtColumn => $licenseExpiresAt,
            'updated_at' => now(),
        ];

        if ($existing === null) {
            $payload['created_at'] = now();
            $table->insert($payload);

            return;
        }

        if (! isset($existing->id)) {
            throw new RuntimeException('Settings table must include an id column to update license values.');
        }

        $table->where('id', $existing->id)->update($payload);
    }

    private function table(): string
    {
        return (string) $this->config->get('license-gate.storage.table', 'settings');
    }

    private function licenseKeyColumn(): string
    {
        return (string) $this->config->get('license-gate.storage.license_key_column', 'license_key');
    }

    private function licenseExpiresAtColumn(): string
    {
        return (string) $this->config->get('license-gate.storage.license_expires_at_column', 'license_expires_at');
    }
}
