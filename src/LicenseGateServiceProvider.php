<?php

namespace Hasemon\LaravelLicenseGate;

use Hasemon\LaravelLicenseGate\Contracts\LicenseStore;
use Hasemon\LaravelLicenseGate\Repositories\SettingsTableLicenseStore;
use Hasemon\LaravelLicenseGate\Support\LicenseCipher;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class LicenseGateServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/license-gate.php', 'license-gate');

        $this->app->bind(LicenseStore::class, SettingsTableLicenseStore::class);

        $this->app->singleton(LicenseCipher::class, function (Application $app): LicenseCipher {
            return new LicenseCipher(
                secret: (string) $app['config']->get('license-gate.secret', 'hasemon'),
                cipher: (string) $app['config']->get('license-gate.cipher', 'aes-256-cbc'),
                ivLength: (int) $app['config']->get('license-gate.iv_length', 16),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/license-gate.php' => config_path('license-gate.php'),
            ], 'license-gate-config');
        }
    }
}
