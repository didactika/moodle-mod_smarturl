---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Project configuration

| Item | Value |
| --- | --- |
| Language | PHP 8.3, 8.4; TypeScript |
| Framework | Moodle 5.3, activity module (`version.php:33`) |
| Persistence | Moodle XMLDB (`db/install.xml`) |
| Testing | PHPUnit, Behat |
| Build and run | Installed as `mod/smarturl`; React modules built from `js/esm/src` with the tools of Moodle. |
| Continuous integration | `.github/workflows/ci.yml`, 4 test jobs |

## Settings of the site

| Setting | Default | What it does | Location |
| --- | --- | --- | --- |
| usemimeicons | 1 | Shows file type icons. | `settings.php:57` |
| defaultcoursestyle | LINK | How a new activity looks on the course page. | `settings.php:65` |
| defaultlaunch, defaultviewer, defaultposter | AUTO | Where it opens, how it is shown, its cover. | `settings.php:79` |
| defaultpopupwidth, defaultpopupheight | 1200, 800 | Size of the window. | `settings.php:94` |

## Environment variables

None: the plugin reads only the configuration of Moodle.
