---
id: UC-008
name: deleteSmartUrl
title: Delete a Smart URL
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008
includes:
extends:
entryPoints:
interface: screens
---

# UC-008 Delete a Smart URL

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteSmartUrl/README.md) | [Design](../../../design/use-cases/deleteSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/deleteSmartUrl/README.md) | [Tests](../../../implementation/use-cases/deleteSmartUrl/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Authoring |
| Goal | Take a resource out of a course. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-008 |
| Domain entities | SmartUrl, MetadataValue |

## Context

Moodle deletes the course module under its own permissions; the plugin removes its records.

## Preconditions

- The person can manage activities in the course.

## Postconditions

- Success: The activity and its details are gone.
- Failure: The activity stays.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Delete** on the activity and confirms. | Deletes the module; the plugin deletes the instance and its details. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The person cancels the confirmation. | Nothing is deleted. | End |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
