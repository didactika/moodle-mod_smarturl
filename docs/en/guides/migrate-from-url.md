---
title: Migrate URL activities
summary: Replace the URL activities of a course, a category or the site with Smart URLs, keeping their place, settings and completions.
order: 80
---

The script `cli/migrate_from_url.php` replaces activities of the standard URL module with Smart URLs. Each new activity keeps the course, the section, the position, the ID number, the restrictions and the completion settings of the URL; the completions of the learners are replayed; the completion conditions of other activities that pointed at the URL are rewired to the Smart URL; and the URL is deleted. Everything goes through the APIs of Moodle, so every observer of Moodle events sees each change.

> [!CAUTION]
> The migration deletes the URL activities it replaces. Run it with `--dry-run` first, and take a backup of the courses involved.

## Run it

Run it from the root of Moodle, as the user of the web server:

```bash
# See what would change, without writing anything
php public/mod/smarturl/cli/migrate_from_url.php --courseid=42 --dry-run

# Migrate the URLs of one category whose address contains a domain
php public/mod/smarturl/cli/migrate_from_url.php --categoryid=7 --url-pattern=library.example.org
```

| Option | Selects |
|---|---|
| `--courseid=<id>` | The URLs of one course |
| `--categoryid=<id>` | The URLs of the courses in one category |
| `--cmids=1,2,3` | The URLs with those course module IDs |
| `--idnumber-prefix=<text>` | The URLs whose ID number starts with the text |
| `--url-pattern=<text or regex>` | The URLs whose address contains the text or matches the PCRE pattern |
| `--all-urls` | Every URL of the site; required to run without any other option |
| `--dry-run` | Reports what would be migrated, without changing anything |

The options can be combined: `--courseid=42 --url-pattern=youtube` migrates only the YouTube links of the course 42. The report is printed as JSON, with the result of each URL.

## How the new Smart URLs open

Each Smart URL opens as its URL did. Its course layout is **Link**, so the course page looks the same.

| Display of the URL | Open in | Viewer layout |
|---|---|---|
| Automatic | **Automatic** | **Automatic** |
| Embed | **Activity page** | **Embedded** |
| Open | **External site** | **External link** |
| In pop-up | **External window**, with the size of the pop-up of the URL | **External link** |
| New window | **External tab** | **External link** |

To show them as cards or in the viewer afterwards, edit them one by one, or update their presentation through the [web services](page:reference/web-services).

> [!TIP]
> To move the URLs of a course one by one instead, use the [Course links](https://github.com/didactika/moodle-smarturlsource_courseurls) catalogue: a teacher creates each Smart URL from a URL of the course with **Choose a resource...**, and deletes the URL when they are ready.
