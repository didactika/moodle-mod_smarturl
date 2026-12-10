---
title: Settings and capabilities
summary: The settings of the site, the capabilities that split the editing of an activity by area, and what completion, backup and privacy do.
order: 10
---

## Settings

**Site administration > Plugins > Activity modules > Smart URL** holds the **General settings**, the [catalogue](page:guides/catalogue) (**Configuration**) and the [Extensions](page:guides/extensions) page.

| Setting | Default | What it does |
|---|---|---|
| **Use file type icons** | On | Shows the icons of Moodle for the file types it recognises, such as PDF or audio, instead of the icon of Smart URL. |
| **Course layout** | Link | Preselected in new activities. |
| **Open in** | Automatic | Preselected in new activities. |
| **Viewer layout** | Automatic | Preselected in new activities. |
| **Cover source** | Automatic | Preselected in new activities. |
| **Default pop-up window width (px)** | 1200 | Width of **Viewer window** and **External window** in new activities. |
| **Default pop-up window height (px)** | 800 | Height of **Viewer window** and **External window** in new activities. |

The defaults are preselected in new activities only: teachers can change them, and existing activities keep their values. What each option does is in [How a resource looks and opens](page:concepts/presentation).

<Screenshot src="asset:settings.webp" alt="The general settings of Smart URL, with the file type icons, the display defaults and the window size" caption="The general settings of Smart URL." url="/admin/settings.php?section=modsettingsmarturl" />

## Capabilities

Editing is split by area, so a role, or an integration that manages an activity, can be kept from changing only part of it. A part of the form whose capability is prohibited in the activity shows read-only.

| Capability | Context | Given by default to | Allows |
|---|---|---|---|
| `mod/smarturl:view` | Activity | Guest, Authenticated user, Student, Teachers, Manager | Opening a Smart URL |
| `mod/smarturl:addinstance` | Course | Editing teacher, Manager | Adding a Smart URL |
| `mod/smarturl:editgeneral` | Activity | Editing teacher, Manager | Changing the title, the description and the cover |
| `mod/smarturl:editurl` | Activity | Editing teacher, Manager | Changing the link and its URL variables |
| `mod/smarturl:editdisplay` | Activity | Editing teacher, Manager | Changing how the resource opens and shows |
| `mod/smarturl:editmetadata` | Activity | Editing teacher, Manager | Changing the resource details |
| `mod/smarturl:editcompletion` | Activity | Editing teacher, Manager | Changing the completion conditions |
| `mod/smarturl:editavailability` | Activity | Editing teacher, Manager | Changing the access restrictions |
| `mod/smarturl:delete` | Activity | Editing teacher, Manager | Deleting a Smart URL |
| `mod/smarturl:reorder` | Course | Editing teacher, Manager | Reordering Smart URLs inside a section |
| `mod/smarturl:movesection` | Course | Editing teacher, Manager | Moving Smart URLs to another section |
| `mod/smarturl:manageschema` | System | Manager | Managing the categories, the resource fields and the URL variables |
| `mod/smarturl:manageexternal` | System | Manager | Managing Smart URLs through the web services |

An integration that manages an activity can also freeze fields of the form from the callback `coursemodule_standard_elements`: when `externalurl` is frozen, the link and its URL variables show read-only.

## Completion, backup and privacy

- **Completion:** a Smart URL is complete when it is viewed, as the URL activity. [Completion rule extensions](page:guides/extensions) add their own conditions.
- **Backup and restore:** the link, the appearance, the translations, the cover and the resource details of an activity go with its backup, with the data of its completion rule extensions. The details are saved by the key of their field. The catalogue of the site is not part of the backup: to restore on another site, define there the fields and the variables with the same keys.
- **Privacy:** Smart URL stores no personal data. It implements the Privacy API, and declares the data of the user that [URL variables](page:concepts/url-variables) send to external sites.
