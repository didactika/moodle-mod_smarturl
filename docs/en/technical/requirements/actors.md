---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actors

| Actor | Type | Goal | Related use cases |
| --- | --- | --- | --- |
| Participant | Primary | Anyone who can view the activity (`mod/smarturl:view`): guest, user, student or teacher. Opens resources and reads their details. | UC-001, UC-002, UC-003, UC-004, UC-005 |
| Teacher | Primary | Manages the activities of a course. Each group of settings of an activity has its own `mod/smarturl:edit*` capability. | UC-006, UC-007, UC-008, UC-009, UC-010, UC-011, UC-012 |
| Administrator | Primary | Sets up the site: catalogue, defaults, extensions and migration. The administration pages need the site configuration permission. | UC-013, UC-014, UC-015, UC-016, UC-017, UC-018, UC-019, UC-020, UC-021, UC-022, UC-023, UC-024, UC-025 |
| External system | System | Another system that works through the web services, with `mod/smarturl:manageexternal` or the capability of each function. | UC-013, UC-017, UC-018, UC-019, UC-020, UC-021, UC-022, UC-026, UC-027, UC-028, UC-029, UC-030, UC-031, UC-032, UC-033, UC-034 |
| Extension | System | A subplugin or another plugin that adds behaviour through the contracts of Smart URL. | UC-035, UC-036, UC-037, UC-038, UC-039 |

What each capability allows is in [Permissions](page:reference/permissions).
