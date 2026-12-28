---
id: ANA-UC-025
status: draft
origin: code
sourceOfTruth: code
---

# UC-025 Migrate URL activities — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/migrateUrlActivities/README.md) | **Analysis** | [Design](../../../design/use-cases/migrateUrlActivities/README.md) | [Implementation](../../../implementation/use-cases/migrateUrlActivities/README.md) | [Tests](../../../implementation/use-cases/migrateUrlActivities/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/migrateUrlActivities/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| MigrateUrlActivitiesCommand | boundary | The command. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |
| ParameterBinding | entity | A query parameter added to the link, with a variable or a fixed value. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SmartUrlController` raises an exception. |
| A2 | `SmartUrlController` only counts. |
| A3 | `ParameterBinding` finds no equivalent for a variable; `SmartUrlController` reports the URL as skipped. |
| A4 | `SmartUrlController` undoes the changes of that URL and reports it as failed. |

## Collaboration

![Collaboration](./collaboration.svg)
