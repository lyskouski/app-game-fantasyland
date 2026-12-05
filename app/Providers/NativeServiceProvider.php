<?php

namespace App\Providers;

use App\Services\TelemetryConsent;
use Illuminate\Support\ServiceProvider;
use Native\Mobile\UI\NativeUIServiceProvider;
use SRWieZ\NativePHP\Mobile\Screen\ScreenServiceProvider;
use Tercad\FirebaseTelemetry\FirebaseTelemetryServiceProvider;

class NativeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void {}

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Collection is disabled in the native manifests until the stored choice is applied;
        // artisan commands (builds, Jump) have no device to talk to
        if (! $this->app->runningInConsole()) {
            TelemetryConsent::apply();
        }
    }

    /**
     * The NativePHP plugins to enable.
     *
     * Only plugins listed here will be compiled into your native builds.
     * This is a security measure to prevent transitive dependencies from
     * automatically registering plugins without your explicit consent.
     *
     * @return array<int, class-string<ServiceProvider>>
     */
    public function plugins(): array
    {
        return [
            NativeUIServiceProvider::class,
            ScreenServiceProvider::class,
            FirebaseTelemetryServiceProvider::class,
        ];
    }
}
