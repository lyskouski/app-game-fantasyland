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
                <div class="main_top__header">Информация о персонаже</div>
            </div>
            <div class="main_middle">
                <table width="100%" colspacing="0" cellpadding="0">
                    @foreach($info as $i => $item)
                    <tr class="{{ $i % 2 == 0 ? 'light' : '' }}">
                        <td style="width: 20px">
                            <img src="{{ $item['image'] }}" width="15" height="15" />
                        </td>
                        <td>
                            <small>{{ $item['title'] }}</small>
                        </td>
                        <td align="right">
                            <small><b>{{ $item['value'] }}</b></small>
                        </td>
                        @if($item['update'] != null)
                        <td align="center">
                            <form method="POST"
                                @if($item['title'] == 'Сила' || $item['title'] == 'Ум')
                                action="/cgi/plus_char.php"
                                @else
                                action="/cgi/plus_skill.php"
                                @endif
                            >
                                @csrf
                                <input type="hidden" name="option" value="{{ $item['update'] }}" />
                                <input  width="15" height="15" name="key" type="image" src="https://www.fantasyland.ru/images/miscellaneous/plus.gif" />
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div></body>
</html>
