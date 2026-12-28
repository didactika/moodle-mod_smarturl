---
title: Installation
summary: Requirements, and how to install, update and remove Smart URL and its extensions.
order: 10
---

This page is for site administrators.

## Requirements

- Moodle 5.3, with PHP 8.3 or later.
- Moodle 4.5 to 5.2 have a line of their own. See [Compatibility](page:reference/compatibility).

## Install from a release

1. Download the latest `-m503` ZIP from the [releases](https://github.com/didactika/moodle-mod_smarturl/releases).
2. Go to **Site administration > Plugins > Install plugins** and select **Choose a file...** (1) to pick the ZIP.
3. Select **Install plugin from the ZIP file** (2) and follow the prompts.

![The plugin installer with the Choose a file button (1) and the Install plugin from the ZIP file button (2)](asset:en/install-zip.png)

Moodle places the plugin in `public/mod/smarturl`. The web server must be able to write in the folder of activity modules.

## Install from Git

Run these commands from the root of Moodle:

```bash
git clone -b main https://github.com/didactika/moodle-mod_smarturl.git public/mod/smarturl
php admin/cli/upgrade.php
```

The installation creates eleven URL variables and fourteen resource fields in the categories General, Academic, Bibliographic and Technical. You can edit, disable or delete them: see [the catalogue](page:guides/administrators/catalogue).

## Install extensions

Extensions are installed inside Smart URL, in the folder of their type, after Smart URL itself. Use the release or branch that matches your Moodle. Each one has its own documentation:

| Extension | Folder |
|---|---|
| [Player for YouTube](https://docs.didactika.org/en/plugins/smarturlplayer-youtube/) | `public/mod/smarturl/media/player/youtube` |
| [Bunny Stream player](https://docs.didactika.org/en/plugins/smarturlplayer-bunny/) | `public/mod/smarturl/media/player/bunny` |
| [Course links](https://docs.didactika.org/en/plugins/smarturlsource-courseurls/) | `public/mod/smarturl/catalogue/source/courseurls` |
| [Bibliographic identifiers](https://docs.didactika.org/en/plugins/smarturlmeta-identifier/) | `public/mod/smarturl/metadata/type/identifier` |

## Update

Install the newer ZIP the same way, or run `git pull` in the plugin folder and then `php admin/cli/upgrade.php`.

## Uninstall

Uninstalling removes the Smart URL activities of every course, the stored details, translations and files, and the site catalogue. Back up first.

1. Go to **Site administration > Plugins > Plugins overview**.
2. Find **Smart URL** and select **Uninstall** (1). Moodle asks you to confirm.

![The Smart URL row of the plugins overview with its Uninstall link marked as 1](asset:en/uninstall.png)

Moodle uninstalls the extensions of Smart URL along with it.

## Next

Follow the [quick start](page:getting-started/quick-start).
