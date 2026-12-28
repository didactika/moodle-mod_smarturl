---
title: Troubleshooting
summary: Usual problems and their causes.
order: 90
---

| Problem | Cause and solution |
|---|---|
| An embedded page is blank | The site refuses to be framed. Use **Automatic** or **External link** as viewer layout |
| Saving shows **Invalid parameter value detected** | A resource detail does not fit its field type. Go back and correct it |
| "Please enter a valid web address" | The link has spaces, a user and password, or a protocol other than HTTP or HTTPS |
| A variable arrives empty | It is disabled or deleted, or the course or user has no value for it |
| A pop-up window does not open | The browser blocked it. Allow pop-ups, or use a tab option |
| Part of the form is read-only | Your role lacks a [capability](page:reference/permissions), or an integration manages the link |
| A card has no cover | The cover source is **No image**, no image was given, or the provider has no thumbnail (Vimeo has none) |
| **Choose a resource...** is missing | No catalogue is enabled, or you cannot edit the link |
| A field type is not offered | Its extension is disabled |
| A field does not show on the course page | It is not **Highlighted**, it or its category is disabled, or the activity chooses its own fields |
| The translated title does not show | The language has no translation |
| **Configuration** is not in the menu | Only site administrators see it |
| A web service is denied | Check the [capabilities](page:reference/permissions), the authorised users of the service and that web services are enabled |

Report problems in the [issue tracker](https://github.com/didactika/moodle-mod_smarturl/issues) with your Moodle and PHP versions.
