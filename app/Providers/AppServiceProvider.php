<?php

// Copyright 2026 The terCAD team. All rights reserved.
// Use of this source code is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Tercad\FirebaseTelemetry\Facades\FirebaseTelemetry;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        FirebaseTelemetry::redactUsing(self::redact(...));
    }

    /**
     * Strip personal data from crash report messages before they leave the device:
     * query strings of game server URLs (sessions, logins) and long numbers (IDs, PINs)
     */
    public static function redact(string $message): string
    {
        return (string) preg_replace(['/\?[^\s"\'<>]*/', '/\d{3,}/'], ['?***', '***'], $message);
    }
}
