<?php

// Copyright 2026 The terCAD team. All rights reserved.
// Use of this source code is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

namespace App\Services;

use Tercad\FirebaseTelemetry\Facades\FirebaseTelemetry;

/**
 * Single place that decides what may leave the device.
 *
 * Crash reports are sent under legitimate interest (announced in the privacy
 * policy) unless the user turns them off; they never carry user identifiers.
 * Analytics stays disabled: it requires an explicit opt-in that is not offered yet.
 */
final class TelemetryConsent
{
    private const CRASH_REPORTS = 'telemetry_crash_reports';

    public static function crashReportsEnabled(): bool
    {
        return SecureStorage::get(self::CRASH_REPORTS) !== '0';
    }

    public static function setCrashReports(bool $enabled): void
    {
        $enabled ? SecureStorage::delete(self::CRASH_REPORTS) : SecureStorage::set(self::CRASH_REPORTS, '0');
        self::apply();
    }

    /**
     * Push the stored choice to the native SDKs. Disabling Crashlytics also
     * deletes the reports that are still cached on the device.
     */
    public static function apply(): void
    {
        FirebaseTelemetry::setCollectionEnabled(analytics: false, crashlytics: self::crashReportsEnabled());
    }
}
