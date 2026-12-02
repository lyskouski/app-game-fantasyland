<?php

// Copyright 2026 The terCAD team. All rights reserved.
// Use of this source code is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

namespace App\Http\Controllers;

use App\Providers\AppProxyProvider;
use App\Settings\Defines;

abstract class Controller
{
    protected AppProxyProvider $curl;

    public function __construct()
    {
        $this->curl = new AppProxyProvider;
    }

    public function generic(string $url, ?array $get = null, ?array $post = null)
    {
        $addr = Defines::URL;
        $data = $this->curl->boot($addr.$url, $get, $post);
        $data = preg_replace_callback(
            '/(src|background)\s*=\s*(["\']?)(?:\.\.\/|\/)?(?!https?:\/\/)([^"\'\s>]*)/i',
            static function ($matches) use ($addr) {
                $prefix = $matches[1];
                $quote = $matches[2];
                $path = $matches[3];
                if (! preg_match('~^(?:https?://|/)~', $path)) {
                    $path = $addr.$path;
                }

                return "{$prefix}={$quote}{$path}";
            },
            $data,
        );
        $data = str_replace('target="_BLANK"', '', $data);
        $data = str_replace(
            "window.open('help','_blank','scrollbars=yes,width=900,height=560,resizable=yes')",
            "document.location.href='/help/enc.php?type=menu'",
            $data,
        );

        return view('generic', ['data' => $data]);
    }

    public function captcha(?string $t)
    {
        $t ??= random_int(0, 1_000_000);
        $html = $this->curl->boot(Defines::URL.'cgi/png.php', ['c' => $t], null, false);

        return 'data:image/png;base64,'.base64_encode($html);
    }

    public function get(string $url, ?array $get = null)
    {
        return $this->post($url, $get, []);
    }

    public function post(string $url, ?array $get = null, ?array $post = null)
    {
        $get ??= request()->input();
        $post ??= request()->post();

        return $this->curl->boot(Defines::URL.$url, $get, $post);
    }
}
