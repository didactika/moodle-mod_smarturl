---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decision log

| ID | Date | Decision | Why |
| --- | --- | --- | --- |
| DEC-001 | 2026-11-26 | Do not change the markup of Moodle. | So an update of Moodle cannot break the plugin (changelog). |
| DEC-002 | 2026-11-26 | Keep no external governance in the module; integrations govern through the standard mechanisms of Moodle. | Stated in the changelog of the first release. |
| DEC-003 | 2026-11-26 | Players, field types, catalogues and completion rules are subplugins. | Other plugins add their own without changing the plugin. |

## Discarded

| Idea | Why it was discarded |
| --- | --- |
| Delivering the resource through the server. | Retired: saving an activity that used it turns it into loading on request. |
