# Documentation captures

One recipe per capture. Each runs in English and in Spanish and writes to `docs/_assets/<language>/`. What the recipes share (site and account) is in `_defaults.json`.

## Site

A local Moodle 4.5 to 5.2 with Smart URL and its four extensions (YouTube player, Bunny Stream player, course links and bibliographic identifiers) installed from checkouts of their repositories, the English and Spanish language packs and the theme Boost, with its user tours off. Recipes point at `http://localhost:8405`; another one can be given when they run. The video and its cover are loaded from YouTube, so the site and the capture browser need internet access.

## Environment

`DOCS_PASSWORD`: password of the example accounts. `seed.php` sets it when it creates them.

## Example data

All names are invented. From the Moodle root, as the web server user:

```bash
DOCS_PASSWORD='<password>' php mod/smarturl/tests/docs/seed.php
```

From Moodle 5.1 the path starts with `public/`. The script does nothing when the course already exists, and `--remove` deletes the course, the accounts and the role.

| Account | Name | Roles |
| --- | --- | --- |
| `suadmin` | Elena Rocamora | Manager and `susiteadmin` (`moodle/site:config`) |
| `suteacher` | Tomás Aguirre | Teacher in the course |
| `sustudent` | Lía Montero | Student in the course |

The course `Film Workshop` (`SU-FILM`) has three Smart URLs and two URL activities for the course links catalogue.

## Capture

Run the recipes from the root of the repository with `DOCS_PASSWORD` set and remote addresses allowed (`--allow-remote`): the video player is a frame of another address. No recipe saves a form, so the data does not have to be reset between runs.
