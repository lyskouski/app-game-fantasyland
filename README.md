[ English | [Русский](./README_ru.md) ]

# Liga of Heroes (powered by Citadel)

[![License: CC BY-NC-ND 4.0](https://img.shields.io/badge/License-CC_BY--NC--ND_4.0-lightgrey.svg)](https://creativecommons.org/licenses/by-nc-nd/4.0/)

Unofficial client to League of Heroes (fantasyland.ru) made by Citadel (https://www.citadel-liga.info/liga)

[Dev Manual](./docs/implementation-flow/README.md)

| Type                     | Alpha Version         | Pre-Release                   | Release                       |
| ------------------------ | ----------------------| ----------------------------- | ----------------------------- |
| ![Apple](./docs/design-flow/icons/apple.png) iOS (Apple Store)    | [fantasyland_iOS.ipa](https://github.com/lyskouski/app-game-fantasyland/releases/latest) | [TestFlight](https://testflight.apple.com/join/xRJqAzNK) | [![iOS Apple Store](./docs/design-flow/badges/ios.png)](https://apps.apple.com/app/fantasyland-%D0%BB%D0%B8%D0%B3%D0%B0-%D0%B3%D0%B5%D1%80%D0%BE%D0%B5%D0%B2/id6760421192) |
| ![Android](./docs/design-flow/icons/android.png) Android (Google Play)    | [fantasyland_Android.aab](https://github.com/lyskouski/app-game-fantasyland/releases/latest) | [Google Play](https://play.google.com/store/apps/details?id=com.tercad.fantasyland) | [![Fantasyland](./docs/design-flow/badges/google.png)](https://play.google.com/store/apps/details?id=com.tercad.fantasyland) |
| ![Android](./docs/design-flow/icons/android.png) Android (Galaxy Store)   | [fantasyland_Android.aab](https://github.com/lyskouski/app-game-fantasyland/releases/latest) | [Galaxy Store](https://galaxystore.samsung.com/detail/com.tercad.fantasyland) | [![Fantasyland](./docs/design-flow/badges/galaxy-store.png)](https://galaxystore.samsung.com/detail/com.tercad.fantasyland) |
| ![Android](./docs/design-flow/icons/android.png) Android (Huawei Gallery) | [fantasyland_Android.aab](https://github.com/lyskouski/app-game-fantasyland/releases/latest) | [App Gallery](https://appgallery.huawei.com/#/app/C119179987) | [![App Gallery](./docs/design-flow/badges/huawei.png)](https://appgallery.huawei.com/#/app/C119179987) |

[Privacy Policy {RU}](./docs/privacy_policy_ru.md), [Terms of User {RU}](./docs/terms_of_use_ru.md)

## Functionality:
- Personal information
- Chat and Forum
- Movements between locations and inside them
- Communications with NPC
- Tents: sell, buy, order, search
- Labyrinth: movements, pick up, actions, attack mob/user
- Fights: ring, chaos, group types
- Craft and Mining
- Arena Trainings

<img alt="Login" style="border-width:0;width:200px" src="./docs/design-flow/login.jpg" /> . <img alt="Movements" style="border-width:0;width:200px" src="./docs/design-flow/movements.jpg" /> . <img alt="Mining" style="border-width:0;width:200px" src="./docs/design-flow/mining.jpg" /> . <img alt="Map" style="border-width:0;width:200px" src="./docs/design-flow/map.jpg" />
<img alt="Craft (initial page)" style="border-width:0;width:200px" src="./docs/design-flow/craft_1.jpg" /> . <img alt="Craft (chosen recept)" style="border-width:0;width:200px" src="./docs/design-flow/craft_2.jpg" /> . <img alt="Forum Rooms" style="border-width:0;width:200px" src="./docs/design-flow/forum.jpg" /> . <img alt="Forum" style="border-width:0;width:200px" src="./docs/design-flow/forum_2.jpg" />
<img alt="Forum Topic" style="border-width:0;width:200px" src="./docs/design-flow/forum_3.jpg" /> . <img alt="Profile" style="border-width:0;width:200px" src="./docs/design-flow/info_1.jpg" /> . <img alt="Profile - Help" style="border-width:0;width:200px" src="./docs/design-flow/info_2.jpg" /> . <img alt="Profile - Mailbox" style="border-width:0;width:200px" src="./docs/design-flow/info_diary_mail.jpg" />
<img alt="Info" style="border-width:0;width:200px" src="./docs/design-flow/info_3.jpg" /> . <img alt="Info Army" style="border-width:0;width:200px" src="./docs/design-flow/info_4.jpg" /> . <img alt="Stuff" style="border-width:0;width:200px" src="./docs/design-flow/info_5.jpg" /> . <img alt="Labyrinth" style="border-width:0;width:200px" src="./docs/design-flow/lab_1.jpg" />
<img alt="Labyrinth Settings" style="border-width:0;width:200px" src="./docs/design-flow/lab_2.jpg" /> . <img alt="Sidebar" style="border-width:0;width:200px" src="./docs/design-flow/sidebar.jpg" /> . <img alt="System Message" style="border-width:0;width:200px" src="./docs/design-flow/chat_1.jpg" /> . <img alt="Chat" style="border-width:0;width:200px" src="./docs/design-flow/chat_2.jpg" />
<img alt="Runes" style="border-width:0;width:200px" src="./docs/design-flow/info_6.jpg" /> . <img alt="Store Items" style="border-width:0;width:200px" src="./docs/design-flow/store_1.jpg" /> . <img alt="Store Army" style="border-width:0;width:200px" src="./docs/design-flow/store_2.jpg" /> . <img alt="Tents" style="border-width:0;width:200px" src="./docs/design-flow/store_3.jpg" />
<img alt="Tent Selection" style="border-width:0;width:200px" src="./docs/design-flow/store_4.jpg" /> . <img alt="Labyrinth with doors" style="border-width:0;width:200px" src="./docs/design-flow/lab_3.jpg" /> . <img alt="Arena Training" style="border-width:0;width:200px" src="./docs/design-flow/arena_1.jpg" /> . <img alt="Arena Training" style="border-width:0;width:200px" src="./docs/design-flow/arena_2.jpg" />
<img alt="Detailed info: Items" style="border-width:0;width:200px" src="./docs/design-flow/info_7.jpg" /> . <img alt="Detailed info: Army" style="border-width:0;width:200px" src="./docs/design-flow/info_8.jpg" /> . <img alt="Detailed Fight Panel" style="border-width:0;width:200px" src="./docs/design-flow/fight_1.jpg" /> . <img alt="Fight Panel" style="border-width:0;width:200px" src="./docs/design-flow/fight_2.jpg" />
<img alt="Fight Flow" style="border-width:0;width:200px" src="./docs/design-flow/fight_3.jpg" /> . <img alt="Fight Logs" style="border-width:0;width:200px" src="./docs/design-flow/fight_4.jpg" /> . <img alt="Mob Info" style="border-width:0;width:200px" src="./docs/design-flow/mob_info.jpg" /> . <img alt="User List in Chat" style="border-width:0;width:200px" src="./docs/design-flow/chat_3.jpg" />
<img alt="Mining / craft" style="border-width:0;width:200px" src="./docs/design-flow/mining_2.jpg" /> .

## Support (Sponsorship)

As an open-source project, subscribing will not unlock any additional features in the app. However, it would serve as
an investment in the continuous evolution and improvement of the application. So, if you'd like to contribute
financially towards the efforts, please consider these options:

* [Github Sponsorship](https://github.com/users/lyskouski/sponsorship)
* [Paypal](https://www.paypal.me/terCAD)
* [Patreon](https://www.patreon.com/terCAD)
* [Donorbox](https://donorbox.org/tercad)

Or, [buy a :coffee:](https://www.buymeacoffee.com/lyskouski).

## Contributions

Any made contribution **is greatly appreciated** (also, by mentioning in `Contributors` section, `Release` notes, and
in the app `About` - `Contributors` as a gratitude), check [Contribution Section](./CONTRIBUTING.md) for more details.

However, if it's been chosen a contribution (not just typo corrections) to this repo, you agree that you're giving
me a non-exclusive license to use that content, as I (and my possible team) deem appropriate. You probably guessed
that already, but I just wanted to be extra clear on that.

## License & Copyright

The content herein are all &copy; 2026 **terCAD** Team (Viachaslau Lyskouski).

<a rel="license" href="http://creativecommons.org/licenses/by-nc-nd/4.0/"><img alt="Creative Commons License" style="border-width:0" src="https://i.creativecommons.org/l/by-nc-nd/4.0/88x31.png" /></a><br />This work is licensed under a <a rel="license" href="http://creativecommons.org/licenses/by-nc-nd/4.0/">Creative Commons Attribution-NonCommercial-NoDerivs 4.0 Unported License</a>:
- **Attribution**: provide a link to the license, and indicate if changes were made
- **NonCommercial**: cannot be used as a part of a commercial solution
- **NoDerivatives**: any modification (remix, transform, or build upon the material) cannot be distributed by your own.

Push it back to the main repository (https://github.com/lyskouski/app-game-fantasyland) to unblock the distribution
for made changes.
