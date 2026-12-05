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
                <div class="main_top__header">{{ $user }}</div>
            </div>
            <div class="main_middle">
                @foreach($data as $option)
                <form method="POST" action="/cgi/change_info.php">
                    @csrf
                    <input type="hidden" name="option" value="{{ $option['key'] }}" />
                    <table width="100%"><tr><td width="25">
                    <input width="20" height="20" type="image" src="{{ $option['image'] }}" />&nbsp;
                    </td><td>
                    <input type="submit" style="width:100%" value="{{ $option['value'] }}" />
                    </td></tr></table>
                </form>
                <br />
                @endforeach
                <form method="GET" action="/smallhelp0.html">
                    @csrf
                    <table width="100%"><tr><td width="25">
                    <input width="20" height="20" type="image" src="https://www.fantasyland.ru/images/i/b5.gif" />&nbsp;
                    </td><td>
                    <input type="submit" style="width:100%" value="Помощь Новичку" />
                    </td></tr></table>
                </form>
            </div>
        </div>

        <div class="main">
            <div class="main_top">
                <div class="main_top__header">Управление</div>
            </div>
            <div class="main_middle">
                <form method="GET" action="/account/password">
                    @csrf
                    <input type="submit" style="width:100%" value="Смена пароля" />
                </form>
                <br />
                <form method="GET" action="/account/email">
                    @csrf
                    <input type="submit" style="width:100%" value="Смена email" />
                </form>
                <br />
                <form method="GET" action="/parental">
                    @csrf
                    <input type="submit" style="width:100%" value="Родительский контроль" />
                </form>
                <br />
                <form method="GET" action="/privacy">
                    @csrf
                    <input type="submit" style="width:100%" value="Конфиденциальность" />
                </form>
                <br />
                <br />
                <form method="GET" action="/account/delete">
                    @csrf
                    <input type="submit" style="width:100%" value="Удалить аккаунт" />
                </form>
            </div>
        </div>
    </div></body>
</html>
