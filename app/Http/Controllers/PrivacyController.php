<?php

// Copyright 2026 The terCAD team. All rights reserved.
// Use of this source code is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

namespace App\Http\Controllers;

use App\Services\TelemetryConsent;

final class PrivacyController extends Controller
{
    public function index()
    {
        return view('privacy', ['crashReports' => TelemetryConsent::crashReportsEnabled()]);
    }

    public function save()
    {
        TelemetryConsent::setCrashReports(request()->boolean('crash_reports'));

        return redirect('/privacy')->with('status', 'Настройки сохранены');
    }
}
