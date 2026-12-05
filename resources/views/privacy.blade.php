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
        <div style="min-height:20%">&nbsp;</div>
        <div class="main">
            <div class="main_top">
                <div class="main_top__header">Конфиденциальность</div>
            </div>
            <div class="main_middle">
                @if(session('status'))
                    <p><b>{{ session('status') }}</b></p>
                @endif
                <form method="POST" action="/privacy">
                    @csrf
                    <p>
                        Отчёты о сбоях помогают находить и исправлять ошибки приложения.
                        Они содержат только техническое описание ошибки и не включают
                        никнейм, сообщения или данные аккаунта.
                    </p>
                    <p>
                        <label>
                            <input type="checkbox" name="crash_reports" value="1" @checked($crashReports) />
                            Отправлять отчёты о сбоях
                        </label>
                    </p>
                    <p>
                        <input type="submit" value="Сохранить" />
                    </p>
                </form>
                <br/>
                <p>
                    <a href="https://github.com/lyskouski/app-game-fantasyland/blob/main/docs/privacy_policy_ru.md" target="_blank" rel="noopener">Политика конфиденциальности</a>
                </p>
                <p>
                    <a href="https://github.com/lyskouski/app-game-fantasyland/blob/main/docs/terms_of_use_ru.md" target="_blank" rel="noopener">Условия использования</a>
                </p>
            </div>
        </div>
    </div>
    </body>
</html>
