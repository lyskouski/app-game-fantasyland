<?php

// Copyright 2026 The terCAD team. All rights reserved.
// Use of this source code is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

namespace App\Http\Controllers;

use App\Jobs\ListenStream;
use App\NativeComponents\HomeShell;
use App\Services\SecureStorage;
use App\Settings\Defines;
use Illuminate\Support\Facades\Cache;

final class LoginController extends Controller
{
    private function getTimestamp(): ?string
    {
        $html = $this->get('', []);
        preg_match('/guestlogin\.php\?t=([a-z0-9]+)/i', $html, $matches);

        return $matches[1] ?? null;
    }

    private function bindOnError(string $html)
    {
        if (preg_match("#<FONT COLOR='\\#FF0000'>(.*?)</FONT>#is", $html, $matches)) {
            return view('login', [
                'error' => $matches[1],
                'timestamp' => $this->getTimestamp(),
                'login' => '',
                'password' => '',
            ]);
        }

        return null;
    }

    private function startStream(): void
    {
        $chMain = $this->get('ch/chmain.php', []);
        ListenStream::start(ListenStream::sessionIdFrom($chMain));
    }

    // Once the native shell exists, the login page lives in a tab webview, which can't open /shell/home (SIGABRT).
    private function home()
    {
        $shellExists = Cache::get(HomeShell::SHELL_PID_KEY) === getmypid();

        return redirect($shellExists ? '/cgi/no_combat.php' : '/shell/home');
    }

    public function index()
    {
        return view('login', [
            'timestamp' => $this->getTimestamp(),
            'login' => SecureStorage::get('login'),
            'password' => SecureStorage::get('password'),
        ]);
    }

    public function login()
    {
        $data = request()->only(['login', 'password']);
        $loginResult = $this->post('login.php', [], $data);
        if ($errorView = $this->bindOnError($loginResult)) {
            return $errorView;
        }
        $this->get('ch/chch.php', []);
        $opt = request()->only(['save']);
        if (isset($opt['save']) && $opt['save']) {
            SecureStorage::set('login', $data['login']);
            SecureStorage::set('password', $data['password']);
        }
        $this->startStream();

        return $this->home();
    }

    public function guestLogin()
    {
        $data = request()->only(['t']);
        $html = $this->get('guestlogin.php', $data);
        if ($errorView = $this->bindOnError($html)) {
            return $errorView;
        }
        $this->get('ch/chch.php', []);
        $this->startStream();

        return $this->home();
    }

    public function indexRegister()
    {
        return view('registry');
    }

    public function register()
    {
        $data = request()->post();
        $data['t'] = $this->getTimestamp();
        $registerResult = $this->get('cgi/register.php', $data);
        if (strlen(trim($registerResult)) > 0 && trim($registerResult) !== 'ok') {
            return view('registry', ['error' => $registerResult]);
        }

        return $this->home();
    }

    public function rules()
    {
        $html = $this->get('rules.php', []);
        $html = str_replace('BACKGROUND="images', 'BACKGROUND="'.Defines::URL.'images', $html);
        $html = str_replace('SRC="images', 'SRC="'.Defines::URL.'images', $html);

        return view('generic', ['data' => $html]);
    }
}
