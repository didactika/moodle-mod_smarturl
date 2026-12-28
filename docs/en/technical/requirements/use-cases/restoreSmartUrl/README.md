---
id: UC-012
name: restoreSmartUrl
title: Restore a Smart URL from a backup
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

# UC-012 Restore a Smart URL from a backup

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/restoreSmartUrl/README.md) | [Design](../../../design/use-cases/restoreSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/restoreSmartUrl/README.md) | [Tests](../../../implementation/use-cases/restoreSmartUrl/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Authoring |
| Goal | Get a resource back, or move it to another course or site. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-011 |
| Domain entities | SmartUrl, MetadataValue, Extension |

## Context

The backup carries the activity, its details by field key and the data of completion rule extensions, not the catalogue of the site.

## Preconditions

- A course backup with the activity and permission to restore it.

## Postconditions

- Success: The activity exists in the target course with its details and files.
- Failure: The restore of Moodle fails.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Restores the backup. | Creates the instance, its files and its details, matching fields by key. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The target site lacks a field of the backup. | The value is kept as a detail of its own, under its key. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-011 | The values of a disabled field or category, and archived values, are kept and not shown. |
| RN-022 | A backup carries the details by field key; the catalogue of the site is not in it. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
