<?php

return [

    /*
    | Forward every reportable PHP exception to Crashlytics as a non-fatal
    | issue. Exceptions listed in Laravel's "dontReport" are skipped, and
    | nothing is sent until Crashlytics collection is enabled at runtime.
    |
    | Disabled here: bootstrap/app.php forwards exceptions itself, only while
    | TelemetryConsent allows crash reports, so that no report is cached on
    | the device after the user has turned them off.
    */
    'report_exceptions' => false,

    /*
    | Throw InvalidTelemetryData when an event or parameter name violates
    | Firebase rules. When false, the call is logged as a warning and dropped.
    */
    'strict' => env('FIREBASE_TELEMETRY_STRICT', true),

    /*
    | Maximum number of PHP stack frames attached to a Crashlytics issue.
    */
    'max_frames' => 64,

    /*
    | Upload iOS dSYM files to Crashlytics after a build:
    | "release" (archives only), "always", or "never".
    | Android mapping files are uploaded by the Crashlytics Gradle plugin.
    */
    'upload_symbols' => env('FIREBASE_TELEMETRY_UPLOAD_SYMBOLS', 'release'),

    /*
    | Fail the build when the dSYM upload fails, instead of printing a warning.
    */
    'fail_on_upload_error' => env('FIREBASE_TELEMETRY_FAIL_ON_UPLOAD_ERROR', false),

];
