# 😄 Xat Smileys for Codychat 10.1

![Visitors](https://hits.sh/github.com/cashifdev/codychat-xat-smileys.svg?label=visitors&color=2ea44f) ![Codychat](https://img.shields.io/badge/Codychat-10.1-blue) ![License](https://img.shields.io/badge/license-MIT-green)

Bring the classic **xat smileys** to your Codychat. Members type a smiley name in brackets, like **(hehe)**, and it shows as the animated xat smiley. **Mixes** work too: **(hehe#xd)** shows the two combined, just like on xat. Works in **room messages** and **private chat**, on phones and computers.

**Author:** [M Kashif](https://github.com/cashifdev) · **License:** MIT · **Tested on:** Codychat 10.1

## Screenshots

| Room and private chat |
|---|
| <img src="screenshots/1-chat.png" width="760"> |

| Phone |
|---|
| <img src="screenshots/2-phone.png" width="320"> |

## Features
- **Any xat smiley by name**: `(hehe)`, `(smile)`, `(wink)`, `(cry)`… whatever xat has
- **Mixes and colours**: up to 16 parts in one, like `(hehe#xd)`, `(hehe*xd)` or `(slheart#ffccff#shine3#ffccff)`
- **Room messages and private chat**, each on or off
- **Unknown names stay as text**, so `(lol)` that xat doesn't know is left alone
- **Your server never contacts xat**: pictures load straight from xat in each member's browser, sent with no referrer, so your site address isn't passed on
- **Light**: one small JavaScript file and a few lines of CSS. No tables, no cron, nothing to store
- **Admin settings** with a live preview and a "try it" box
- Works on messages that arrive live and on older messages already on screen

## How it works
The script watches the chat. When a message contains `(name)` or `(a#b#c)`, it swaps that text for a picture from `https://gs.xat.com/a_(name)_20` (a mix becomes `a_(a*b*c)_20`). If xat doesn't know the name, the picture fails to load and the text comes back as it was.

## Requirements
- Codychat **10.1**
- PHP 8.0+ (tested on 8.3)

## Install
1. Download this repo and upload the `xatsmileys` folder to `addons/` on your server, so you have `addons/xatsmileys/`.
2. Open your **Admin panel → Addons** and press **Install** next to *xatsmileys*.
3. Done. Members refresh the chat and type `(hehe)`.

## Admin settings
| Setting | What it does |
|---|---|
| Xat Smileys | On or off |
| In room messages | On or off |
| In private chat | On or off |
| Mixes | Allow `(a#b)` mixes |
| Size | 16 to 48 px (default 26). Big xat strips keep their shape and show larger |
| Most smileys in one message | The rest stay as text (default 10) |
| Never turn these into pictures | Names to leave as text, comma separated |

## Good to know
- The smiley pictures belong to **xat.com** and are loaded from their servers. This add-on doesn't copy or host them.
- Each member's browser asks xat for the pictures, the same as visiting a page that shows xat smileys.

## Support
Tested on Codychat **10.1** only. Need it on Codychat 11 or an older version? Open an issue titled **[Paid install help](https://github.com/cashifdev/codychat-xat-smileys/issues/new?template=paid_install_help.md)**.

Found a bug? [Open a bug report](https://github.com/cashifdev/codychat-xat-smileys/issues/new?template=bug_report.md) with your Codychat version and what you see. See the [changelog](CHANGELOG.md) for what's new.

More free add-ons: [Streaks](https://github.com/cashifdev/codychat-streaks) · [Backdrops](https://github.com/cashifdev/codychat-backdrops) · [Shake-ups](https://github.com/cashifdev/codychat-shakeups) · [Pranks](https://github.com/cashifdev/codychat-pranks) · [Smart Alerts](https://github.com/cashifdev/codychat-smart-alerts) · [Reactions](https://github.com/cashifdev/codychat-reactions) · [GPT Bot](https://github.com/cashifdev/codychat-gpt-bot)

⭐ If your members love it, star the repo and [follow me on GitHub](https://github.com/cashifdev) for more.

See it live at **[chatnoregister.com](https://chatnoregister.com)**.
