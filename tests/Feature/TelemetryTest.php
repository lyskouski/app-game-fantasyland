<?php

// Copyright 2026 The terCAD team. All rights reserved.
// Use of this source code is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

// php artisan test tests/Feature/TelemetryTest.php

namespace Tests\Feature;

use App\Services\AgeAssurance;
use App\Services\SecureStorage;
use App\Services\TelemetryConsent;
use Illuminate\Support\Facades\Vite;
use Native\Mobile\Testing\FakeBridge;
use RuntimeException;
use Tests\TestCase;

class TelemetryTest extends TestCase
{
    private string $originalPath;

    private FakeBridge $bridge;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalPath = SecureStorage::$storagePath;
        SecureStorage::$storagePath = 'testing_secure_storage_';
        $this->clearStorage();
        AgeAssurance::declare(now()->year - 30);
        $this->bridge = FakeBridge::enable();
    }

    protected function tearDown(): void
    {
        FakeBridge::disable();
        $this->clearStorage();
        SecureStorage::$storagePath = $this->originalPath;
        parent::tearDown();
    }

    private function clearStorage(): void
    {
        foreach (['birth_year', 'telemetry_crash_reports'] as $key) {
            SecureStorage::delete($key);
        }
    }

    public function test_crash_reports_are_enabled_by_default_without_analytics(): void
    {
        $this->assertTrue(TelemetryConsent::crashReportsEnabled());

        TelemetryConsent::apply();

        $this->bridge->assertTelemetryCollection(analytics: false, crashlytics: true);
    }

    public function test_minor_never_enables_analytics(): void
    {
        SecureStorage::delete('birth_year');
        AgeAssurance::declare(now()->year - 12);

        TelemetryConsent::apply();

        $this->bridge->assertTelemetryCollection(analytics: false, crashlytics: true);
    }

    public function test_crash_reports_can_be_disabled_in_settings(): void
    {
        $this->get('/privacy')->assertOk()->assertSee('Отправлять отчёты о сбоях');

        $this->post('/privacy', [])->assertRedirect('/privacy');
        $this->assertFalse(TelemetryConsent::crashReportsEnabled());
        $this->bridge->assertTelemetryCollection(analytics: false, crashlytics: false);

        $this->post('/privacy', ['crash_reports' => '1'])->assertRedirect('/privacy');
        $this->assertTrue(TelemetryConsent::crashReportsEnabled());
        $this->bridge->assertTelemetryCollection(analytics: false, crashlytics: true);
    }

    public function test_reported_php_exception_is_forwarded_with_redacted_message(): void
    {
        report(new RuntimeException('Session 123456 failed at https://game.test/cgi/a.php?sid=secret'));

        $this->bridge->assertTelemetryErrorRecorded(RuntimeException::class);
        /** @var list<array{params: array{message: string, frames: list<array{file: string}>}}> $calls */
        $calls = $this->bridge->callsTo('FirebaseTelemetry.RecordError');
        $params = $calls[0]['params'];
        $this->assertSame('Session *** failed at https://game.test/cgi/a.php?***', $params['message']);
        $this->assertNotEmpty($params['frames']);
        $this->assertStringStartsWith('tests/', $params['frames'][0]['file']);
    }

    public function test_reported_php_exception_is_not_forwarded_when_disabled(): void
    {
        TelemetryConsent::setCrashReports(false);

        report(new RuntimeException('boom'));

        $this->bridge->assertNotCalled('FirebaseTelemetry.RecordError');
    }

    public function test_javascript_error_handler_is_loaded_only_when_enabled(): void
    {
        $hotFile = storage_path('framework/testing/vite.hot');
        file_put_contents($hotFile, 'http://vite.test');
        Vite::useHotFile($hotFile);

        try {
            $this->get('/privacy')->assertSee('http://vite.test/resources/js/telemetry.js', false);

            TelemetryConsent::setCrashReports(false);
            $this->get('/privacy')->assertDontSee('resources/js/telemetry.js', false);
        } finally {
            unlink($hotFile);
        }
    }
}
