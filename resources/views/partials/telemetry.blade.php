{{-- Crashlytics for WebView JavaScript: only while the user allows crash reports --}}
@if(\App\Services\TelemetryConsent::crashReportsEnabled())
    @vite(['resources/js/telemetry.js'])
@endif
