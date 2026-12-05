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
    <body>
        <br />
        <br />
        <div class="header">Лига Героев</div>

        <div class="main">
            <div class="main_top">
                <div class="main_top__header">Авторизация</div>
            </div>
            <div class="main_middle">
                <form method="POST" action="/login.php">
                    @csrf
                    <table align="center">
                        <tr>
                            <td class="cell" width="80" align="left">
                                <b>Логин:</b>
                            </td>
                            <td>
                                <input type="text" name="login" size="16" value="{{ $login }}" />
                            </td>
                        </tr>
                        <tr>
                            <td class="cell" width="80" align="left">
                                <b>Пароль:</b>
                            </td>
                            <td>
                                <input type="password" name="password" size="16" value="{{ $password }}" />
                            </td>
                        </tr>
                        <tr>
                            <td class="cell" colspan="2" align="right">
                                <input type="checkbox" name="save" />&nbsp;Запомнить меня
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="cell" width="100" align="right">
                                <input type="submit" value="Войти" />
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
            @if(isset($error))
                <p class="error">{{ $error }}</p>
            @endif
        </div>

        <div class="main">
            <div class="main_top">
                <div class="main_top__header">Регистрация</div>
            </div>
            <div class="main_middle">
                <form method="GET" action="/registration">
                    @csrf
                    <center><input type=submit value="Зарегистрироваться" /></center>
                </form>
            </div>
        </div>

        <div class="main">
            <div class="main_top">
                <div class="main_top__header">Гостевой вход</div>
            </div>
            <div class="main_middle">
                <form method="GET" action="/guestlogin.php">
                    @csrf
                    <input type="hidden" name="t" value="{{ $timestamp }}" />
                    <center><input type=submit value="Войти" /></center>
                </form>
            </div>
        </div>

        <div class="main">
            <div class="main_top">
                <div class="main_top__header">Условия использования (EULA)</div>
            </div>
            <div class="main_middle">
                <p><small><strong>
                    Пожалуйста, ознакомьтесь с
                    <a href="/rules.php">правилами игры</a>
                    перед регистрацией и входом.
                </strong></small></p>
                <p><small>
                    Регистрируясь и используя игру, вы соглашаетесь, что
                    недопустим любой оскорбительный, оскорбляющий,
                    незаконный контент, а также агрессивное и оскорбительное
                    поведение по отношению к другим пользователям. Весь
                    создаваемый пользователями контент (сообщения на форуме,
                    в чате и в почте) может быть удалён модераторами, а
                    нарушитель заблокирован, если его действия противоречат
                    правилам игры.
                </small></p>
                <p><small>
                    В случае, если Вы заметите нарушение правил, пожалуйста, сообщите об этом модераторам через <a href="/cgi/forum.php?rid=13&nr=425&p=1">соответствующий раздел форума</a>.
                </small></p>
                <p><small>
                    Чтобы пожаловаться на сообщение в чате, следует нажать на дату
                    сообщения и согласиться с запросом к модерации.
                </small></p>
            </div>
        </div>

        <br />
        <br />
    </body>
</html>
