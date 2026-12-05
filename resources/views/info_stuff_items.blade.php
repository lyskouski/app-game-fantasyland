<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Лига Героев</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/index.css'])
        @include('partials.telemetry')
    </head>
    <body><div class="body">
        <div class="main">
            <div class="main_top">
                <div class="main_top__header">{{ $title }}</div>
            </div>
            <div class="main_middle">
                @foreach($items as $item)
                <table class="colored" width="100%" colspacing="0" cellpadding="0">
                    <tr>
                        <td style="width: 80px" valign="top">
                            <strong class="main_middle__count">{{ $item['count'] }}</strong>
                            <a href="/cgi/item_desc.php?id={{ $item['id'] }}">
                                <img src="{{ $item['image'] }}" width="70" height="70" />
                            </a>
                        </td>
                        <td valign="top">
                            @if($item['wearable'])
                            <form method="GET" action="/cgi/inv_wear.php">
                                <input type="hidden" name="id" value="{{ $item['id'] }}" />
                                <input style="position:relative;float:right;" type="submit" value="Надеть" />
                            </form>
                            @endif
                            <small>
                                <strong>{!! $item['name'] !!}</strong><br />
                                {!! $item['lvl'] !!}<br />
                            </small>
                            <small class="tiny">{!! $item['effects'] !!}</small>
                        </td>
                    </tr>
                </table>
                @endforeach
            </div>
        </div>
        <a class="back" href="#back" onclick="history.back();">Вернуться назад</a>
    </div></body>
</html>
