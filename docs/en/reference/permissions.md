---
title: Permissions
summary: The capabilities of Smart URL and the roles that get them on installation.
order: 20
---

| Capability | Context | Roles by default | Allows |
|---|---|---|---|
| `mod/smarturl:addinstance` | Course | Editing teacher, manager | Add a Smart URL |
| `mod/smarturl:view` | Activity | Guest, user, student, teacher, editing teacher, manager | View the activity |
| `mod/smarturl:editgeneral` | Activity | Editing teacher, manager | Edit title, description, translations and cover |
| `mod/smarturl:editurl` | Activity | Editing teacher, manager | Edit the link and its variables, and choose from catalogues |
| `mod/smarturl:editdisplay` | Activity | Editing teacher, manager | Edit appearance |
| `mod/smarturl:editmetadata` | Activity | Editing teacher, manager | Edit resource details |
| `mod/smarturl:editcompletion` | Activity | Editing teacher, manager | Edit completion conditions |
| `mod/smarturl:editavailability` | Activity | Editing teacher, manager | Edit access restrictions |
| `mod/smarturl:manageexternal` | System | Manager | Use the web services that manage activities |
| `mod/smarturl:manageschema` | System | Manager | Manage fields and variables through web services |

`mod/smarturl:delete`, `mod/smarturl:reorder` and `mod/smarturl:movesection` are declared, but deleting and moving Smart URLs follows the course permissions of Moodle.

The **Configuration** and **Extensions** pages of the administration are available to site administrators.
