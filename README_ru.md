[ [English](./README.md) | Русский ]

# Лига Героев (от Цитадели)

[![License: CC BY-NC-ND 4.0](https://img.shields.io/badge/License-CC_BY--NC--ND_4.0-lightgrey.svg)](https://creativecommons.org/licenses/by-nc-nd/4.0/)

Неофициальный клиент к игре Лига Героев (fantasyland.ru), сделанный Цитаделью (https://www.citadel-liga.info/liga) с открытым исходным кодом.

[Руководство для разработчиков](./docs/implementation-flow/README.md)

| Тип                      | Альфа версия          | Бетта версия                  | Релиз                         |
| ------------------------ | ----------------------| ----------------------------- | ----------------------------- |
| ![Apple](./docs/design-flow/icons/apple.png) iOS (Apple Store)    | [fantasyland_iOS.ipa](https://github.com/lyskouski/app-game-fantasyland/releases/latest) | [TestFlight](https://testflight.apple.com/join/xRJqAzNK) | [![iOS Apple Store](./docs/design-flow/badges/ios.png)](https://apps.apple.com/app/fantasyland-%D0%BB%D0%B8%D0%B3%D0%B0-%D0%B3%D0%B5%D1%80%D0%BE%D0%B5%D0%B2/id6760421192) |
| ![Android](./docs/design-flow/icons/android.png) Android (Google Play)    | [fantasyland_Android.aab](https://github.com/lyskouski/app-game-fantasyland/releases/latest) | [Google Play](https://play.google.com/store/apps/details?id=com.tercad.fantasyland) | [![Fantasyland](./docs/design-flow/badges/google.png)](https://play.google.com/store/apps/details?id=com.tercad.fantasyland) |
| ![Android](./docs/design-flow/icons/android.png) Android (Galaxy Store)   | [fantasyland_Android.aab](https://github.com/lyskouski/app-game-fantasyland/releases/latest) | [Galaxy Store](https://galaxystore.samsung.com/detail/com.tercad.fantasyland) | [![Fantasyland](./docs/design-flow/badges/galaxy-store.png)](https://galaxystore.samsung.com/detail/com.tercad.fantasyland) |
| ![Android](./docs/design-flow/icons/android.png) Android (Huawei Gallery) | [fantasyland_Android.aab](https://github.com/lyskouski/app-game-fantasyland/releases/latest) | [App Gallery](https://appgallery.huawei.com/#/app/C119179987) | [![App Gallery](./docs/design-flow/badges/huawei.png)](https://appgallery.huawei.com/#/app/C119179987) |

[Политика конфиденциальности](./docs/privacy_policy_ru.md), [Условия использования](./docs/terms_of_use_ru.md)

## Функционал:
- Персональная информация игрока
- Чат и Форум
- Перемещение между локациями и внутри них
- Взаимодействие с NPC
- Палатки: продажа, покупка, сортировка, поиск
- Лабиринт: передвижения, подбор вещей, взаимодействие, аката мобов / игроков
- Бои: ринг, групповые, хаос
- Крафт и добыча
- Арена: треннировка последователей


<img alt="Логин" style="border-width:0;width:200px" src="./docs/design-flow/login.jpg" /> . <img alt="Переходы" style="border-width:0;width:200px" src="./docs/design-flow/movements.jpg" /> . <img alt="Добыча" style="border-width:0;width:200px" src="./docs/design-flow/mining.jpg" /> . <img alt="Карта" style="border-width:0;width:200px" src="./docs/design-flow/map.jpg" />
<img alt="Крафт (выбор)" style="border-width:0;width:200px" src="./docs/design-flow/craft_1.jpg" /> . <img alt="Крафт (выбор рецепта)" style="border-width:0;width:200px" src="./docs/design-flow/craft_2.jpg" /> . <img alt="Разделы форума" style="border-width:0;width:200px" src="./docs/design-flow/forum.jpg" /> . <img alt="Форум" style="border-width:0;width:200px" src="./docs/design-flow/forum_2.jpg" />
<img alt="Тема форума" style="border-width:0;width:200px" src="./docs/design-flow/forum_3.jpg" /> . <img alt="Профиль" style="border-width:0;width:200px" src="./docs/design-flow/info_1.jpg" /> . <img alt="Профиль - Помощь" style="border-width:0;width:200px" src="./docs/design-flow/info_2.jpg" /> . <img alt="Профиль - Почта" style="border-width:0;width:200px" src="./docs/design-flow/info_diary_mail.jpg" />
<img alt="Информация о персонаже" style="border-width:0;width:200px" src="./docs/design-flow/info_3.jpg" /> . <img alt="Информация об армиях" style="border-width:0;width:200px" src="./docs/design-flow/info_4.jpg" /> . <img alt="Вещи" style="border-width:0;width:200px" src="./docs/design-flow/info_5.jpg" /> . <img alt="Лабиринт" style="border-width:0;width:200px" src="./docs/design-flow/lab_1.jpg" />
<img alt="Настройки лабиринта" style="border-width:0;width:200px" src="./docs/design-flow/lab_2.jpg" /> . <img alt="Боковая панель" style="border-width:0;width:200px" src="./docs/design-flow/sidebar.jpg" /> .  <img alt="Системное сообщение" style="border-width:0;width:200px" src="./docs/design-flow/chat_1.jpg" /> . <img alt="Сообщения" style="border-width:0;width:200px" src="./docs/design-flow/chat_2.jpg" />
<img alt="Руны" style="border-width:0;width:200px" src="./docs/design-flow/info_6.jpg" /> . <img alt="Магазин Вещей" style="border-width:0;width:200px" src="./docs/design-flow/store_1.jpg" /> . <img alt="Магазин Последователей" style="border-width:0;width:200px" src="./docs/design-flow/store_2.jpg" /> . <img alt="Палатки" style="border-width:0;width:200px" src="./docs/design-flow/store_3.jpg" />
<img alt="Выбор айтема" style="border-width:0;width:200px" src="./docs/design-flow/store_4.jpg" /> . <img alt="Лабиринт с дверьми" style="border-width:0;width:200px" src="./docs/design-flow/lab_3.jpg" /> . <img alt="Тренировка последователей" style="border-width:0;width:200px" src="./docs/design-flow/arena_1.jpg" /> . <img alt="Тренировка последователей" style="border-width:0;width:200px" src="./docs/design-flow/arena_2.jpg" />
<img alt="Детализация по предметам" style="border-width:0;width:200px" src="./docs/design-flow/info_7.jpg" /> . <img alt="Детализация по последователям" style="border-width:0;width:200px" src="./docs/design-flow/info_8.jpg" /> . <img alt="Бой, детализация" style="border-width:0;width:200px" src="./docs/design-flow/fight_1.jpg" /> . <img alt="Бой" style="border-width:0;width:200px" src="./docs/design-flow/fight_2.jpg" />
<img alt="Процесс боя" style="border-width:0;width:200px" src="./docs/design-flow/fight_3.jpg" /> . <img alt="Лог боя" style="border-width:0;width:200px" src="./docs/design-flow/fight_4.jpg" /> . <img alt="Информация моба" style="border-width:0;width:200px" src="./docs/design-flow/mob_info.jpg" /> . <img alt="Список игроков в локации" style="border-width:0;width:200px" src="./docs/design-flow/chat_3.jpg" />
<img alt="Добыча / крафт" style="border-width:0;width:200px" src="./docs/design-flow/mining_2.jpg" /> .

## Поддержка (Спонсорство)

Поскольку это проект с открытым исходным кодом, подписка не дает доступа к дополнительным функциям приложения. Однако
она станет вкладом в постоянное развитие и улучшение приложения. Если вы хотите поддержать нас финансово, рассмотрите
следующие варианты:

* [Github Sponsorship](https://github.com/users/lyskouski/sponsorship)
* [Paypal](https://www.paypal.me/terCAD)
* [Patreon](https://www.patreon.com/terCAD)
* [Donorbox](https://donorbox.org/tercad)

Или [купите чашечку кофе](https://www.buymeacoffee.com/lyskouski).

## Вклад

Любой вклад **очень ценится** (также, в знак благодарности, он будет упомянут в разделе «Участники», в примечаниях к
«Релизу» и в самом приложении). Более подробную информацию можно найти в разделе
[Contribution Section](./CONTRIBUTING.md).

Однако, если ваш вклад (не только исправление опечаток) в этот репозиторий был одобрен, вы соглашаетесь предоставить
мне неисключительную лицензию на использование этого контента по своему усмотрению (и усмотрению моей возможной
команды). Вы, вероятно, уже догадались об этом, но я просто хотел прояснить этот момент.

## Лицензия и авторские права

Всё содержание данного репозитория является собственностью &copy; 2026 **terCAD** Команды (Вячеслав Лысковский).

<a rel="license" href="http://creativecommons.org/licenses/by-nc-nd/4.0/"><img alt="Creative Commons License" style="border-width:0" src="https://i.creativecommons.org/l/by-nc-nd/4.0/88x31.png" /></a><br />Эта работа лицензирована в соответствии с <a rel="license" href="http://creativecommons.org/licenses/by-nc-nd/4.0/">лицензией Creative Commons Attribution-NonCommercial-NoDerivs 4.0 Unported License</a>:
- **Атрибуция**: предоставьте ссылку на лицензию и укажите, были ли внесены изменения
- **Некоммерческое использование**: не может быть использовано в составе коммерческого решения
- **Без производных работ**: любые модификации (ремиксы, преобразования или доработки материала) не могут распространяться самостоятельно.

Отправьте изменения обратно в основной репозиторий (https://github.com/lyskouski/app-game-fantasyland), чтобы
разблокировать распространение внесенных правок.
