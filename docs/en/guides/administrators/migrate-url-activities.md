---
title: Migrate URL activities
summary: Replace the URL activities of a course, a category or the site with Smart URLs.
order: 60
---

This page is for site administrators. The script `cli/migrate_from_url.php` replaces URL activities with Smart URLs. Each new activity keeps the course, section, position, ID number, restrictions and completion settings of the URL; completions of the learners are copied, completion conditions of other activities that pointed at the URL point at the Smart URL, and the URL is deleted.

Parameters of the URL become URL parameters of the Smart URL when Smart URL has an equivalent variable: course ID, short name and ID number; user ID, username, email, ID number and language; course module ID and site address. A URL with any other variable, such as the full name of the site, is not migrated: the report lists it under `skipped` with the parameter and the reason, also with `--dry-run`. A URL that fails to migrate stays as it was and is listed under `failed`, and the others are migrated.

> [!CAUTION]
> The migration deletes the URL activities it replaces. Run it with `--dry-run` first and back up the courses.

## Run it

From the root of Moodle, as the user of the web server:

```bash
php mod/smarturl/cli/migrate_from_url.php --courseid=42 --dry-run
php mod/smarturl/cli/migrate_from_url.php --categoryid=7 --url-pattern=library.example.org
```

From Moodle 5.1 on the path is `public/mod/smarturl/cli/migrate_from_url.php`.

| Option | Selects |
|---|---|
| `--courseid=<id>` | URLs of one course |
| `--categoryid=<id>` | URLs of the courses of one category |
| `--cmids=1,2,3` | URLs with those course module IDs |
| `--idnumber-prefix=<text>` | URLs whose ID number starts with the text |
| `--url-pattern=<text or regex>` | URLs whose address contains the text or matches the PCRE pattern |
| `--all-urls` | Every URL of the site; required when no other selector is given |
| `--dry-run` | Reports without changing anything |
| `-h`, `--help` | Help |

The selectors can be combined. The result is printed as JSON.

## How the new activities open

The course layout is **Link**.

| Display of the URL | Open in | Viewer layout |
|---|---|---|
| Automatic | Automatic | Automatic |
| Embed | Activity page | Embedded |
| Open | External site | External link |
| In pop-up | External window, with the same size | External link |
| New window | External tab | External link |

To move URLs one by one instead, use [Course links](https://docs.didactika.org/en/plugins/smarturlsource-courseurls/).
