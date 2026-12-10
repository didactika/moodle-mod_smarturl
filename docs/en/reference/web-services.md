---
title: Web services
summary: Create, read, update and delete Smart URLs from other systems, with their presentation, restrictions, details and translations.
order: 20
---

The plugin installs an external service, **Smart URL External API** (`mod_smarturl`), restricted to the users it authorises. Authorise on it a user who has `mod/smarturl:manageexternal`, and use their token.

| Function | Type | What it does |
|---|---|---|
| `mod_smarturl_get_editor_context` | read | The catalogue an editor needs (categories, fields and variables) in one call. |
| `mod_smarturl_get_instances` | read | Reads Smart URLs, optionally with a light projection of their details. |
| `mod_smarturl_save_instances` | write | Creates or updates a batch of complete resources, with a result for each one. |
| `mod_smarturl_create_instances` | write | Creates Smart URLs with their restrictions, parameters, details, presentation and translations. |
| `mod_smarturl_update_instances` | write | Updates Smart URLs. |
| `mod_smarturl_delete_instances` | write | Deletes Smart URLs by course module ID or by ID number. |

The service also has the functions that the interface of the plugin calls: the details, the catalogue, the link preview and the tracking of views. Every function checks the capabilities of the user who calls it.

```bash
curl -X POST "https://yourmoodle.example.com/webservice/rest/server.php" \
  -d "wstoken=YOUR_TOKEN" \
  -d "wsfunction=mod_smarturl_get_editor_context" \
  -d "moodlewsrestformat=json" \
  -d "courseid=2"
```

## The rules

- **The ID number is the key of an integration.** `create_instances` returns the existing activity of an ID number instead of creating another one, so a call can be repeated safely.
- **Standard restrictions.** The functions take and return the standard `availability` of the course module, as JSON.
- **No governance of its own.** Smart URL stores no locks or policies. An integration that manages an activity uses the mechanisms of Moodle: the ID number of the course module, its restrictions, the capabilities, and form elements frozen from the callback `coursemodule_standard_elements`. The link shows read-only in the form when `externalurl` is frozen.

## Presentation

The write functions take the appearance of a resource as the JSON object `presentationjson`, and the read functions return it. Every key is optional: a key that is left out keeps its stored value, or its default for a new resource.

| Key | Values | Default |
|---|---|---|
| `course` | `LINK`, `CARD`, `IMAGE` | `LINK` |
| `launch` | `AUTO`, `ACTIVITY`, `VIEWERTAB`, `VIEWERWINDOW`, `EXTERNAL`, `EXTERNALTAB`, `EXTERNALWINDOW`, `INLINE` | `AUTO` |
| `viewer` | `AUTO`, `EMBED`, `POSTER`, `LINK`, `MODAL` | `AUTO` |
| `poster` | `AUTO`, `UPLOAD`, `URL`, `PROVIDER`, `NONE` | `AUTO` |
| `title`, `icon` | Whether a card shows the name and the icon of the activity | `true` |
| `play` | A play button over the cover of audio and video | `false` |
| `deferred` | The resource loads when someone opens it, after Moodle checks access | `false` |
| `coursefields`, `viewerfields` | `null` for the defaults, `[]` for none, or the keys of the fields to show, in order | `null` |
| `cardwidth` | Width of a card or an image on the course page, in %: `100`, `75`, `66`, `50`, `33` or `25` | `100` |
| `coverratio` | `ORIGINAL`, `2:1`, `16:9`, `4:3`, `1:1` or `21:9` | `2:1` |

The values of `course`, `launch`, `viewer` and `poster` are the options of [How a resource looks and opens](page:concepts/presentation). The description shows on the course page when the standard `showdescription` of the course module is on. `deferred` is not offered in the form: an activity keeps the value it has, and an integration can still set it.
