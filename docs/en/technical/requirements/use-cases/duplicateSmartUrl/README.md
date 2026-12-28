---
id: UC-011
name: duplicateSmartUrl
title: Duplicate a Smart URL
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011
includes:
extends:
entryPoints:
interface: screens
---

# UC-011 Duplicate a Smart URL

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/duplicateSmartUrl/README.md) | [Design](../../../design/use-cases/duplicateSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/duplicateSmartUrl/README.md) | [Tests](../../../implementation/use-cases/duplicateSmartUrl/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Authoring |
| Goal | Start a new resource from an existing one. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-011 |
| Domain entities | SmartUrl, Presentation, MetadataValue, Translation |

## Context

Moodle duplicates the module through the backup and restore steps of the plugin.

## Preconditions

- The person can duplicate activities in the course.

## Postconditions

- Success: A second activity with the same link, presentation, translations, cover, files and details.
- Failure: No copy.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Duplicate** on the activity. | Backs it up and restores it in the same course. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | A detail belongs to a field that was archived. | It is copied as archived and stays hidden. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-011 | The values of a disabled field or category, and archived values, are kept and not shown. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
