// Copyright 2026 The terCAD team. All rights reserved.
// Use of this source code is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

// Forwards uncaught WebView errors and unhandled promise rejections to Crashlytics
// as non-fatal issues ("JS.<ErrorName>"), with the parsed JavaScript stack as frames.
// Loaded only while crash reports are enabled (see resources/views/partials/telemetry.blade.php).
import { installErrorHandler } from '../../vendor/tercad/nativephp-firebase-telemetry/resources/js/firebaseTelemetry.js';

installErrorHandler();
