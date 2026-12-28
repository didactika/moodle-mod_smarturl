---
title: Develop an extension
summary: The four subplugin types of Smart URL and the interface each one implements.
order: 20
---

This page is for developers. An extension is a Moodle plugin of one of these subplugin types. Paths are relative to the Moodle root; from Moodle 5.1 on they are under `public/`.

| Type | Folder | Class | Interface |
|---|---|---|---|
| `smarturlplayer` | `mod/smarturl/media/player/<name>` | `\smarturlplayer_<name>\player` | `\mod_smarturl\local\url\player` |
| `smarturlmeta` | `mod/smarturl/metadata/type/<name>` | `\smarturlmeta_<name>\field_type` | `\mod_smarturl\local\metadata\field_type` |
| `smarturlsource` | `mod/smarturl/catalogue/source/<name>` | `\smarturlsource_<name>\source` | `\mod_smarturl\local\catalogue\source` |
| `smarturlcomp` | `mod/smarturl/completion/rule/<name>` | `\smarturlcomp_<name>\completion\rule_provider` | `\mod_smarturl\completion\rule_provider` |

- A **player** implements `describe(string $url): ?array`, returning `kind`, `embedurl`, `poster`, `markup`, `playable` and `allow`, or `null` when the address is not its own.
- A **field type** implements `key()` (2 to 24 characters `A-Z`, `0-9` and `_`, starting with a letter, different from the built-in types), `label()` and `normalise(string)`.
- A **catalogue** implements `resources(\context_course)`, returning items with `title`, `url` and an optional `description`.
- A **completion rule** implements `get_rule_key`, `extend_form`, `extract_config`, `get_state` and `get_description`. Its form fields start with the values stored for the activity: saving without the rule removes it, unless completion is locked. Its data is backed up through the subplugin backup structure.

A `settings.php` in the extension adds its settings, opened from the **Extensions** page. Disabled extensions are not used.
