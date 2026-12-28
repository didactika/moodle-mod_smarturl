---
id: UC-003
name: showResourceInCourse
title: Show a resource inside the course page
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 Show a resource inside the course page

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/showResourceInCourse/README.md) | [Design](../../../design/use-cases/showResourceInCourse/README.md) | [Implementation](../../../implementation/use-cases/showResourceInCourse/README.md) | [Tests](../../../implementation/use-cases/showResourceInCourse/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Participant |
| Package | Viewing |
| Goal | Use the resource without leaving the course. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-003 |
| Domain entities | SmartUrl, Presentation |

## Context

An activity opened **In the course** (`INLINE`) has a control under it that loads the resource. How it is done: [How a resource looks and opens](page:concepts/presentation).

## Preconditions

- The launch of the activity is `INLINE` and the target is not a plain link.

## Postconditions

- Success: The resource is on the course page and the view is recorded.
- Failure: The course page stays as it was.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the control under the activity. | Inserts the player and records the view. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The target cannot be built. | No control is shown. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-008 | An address is embedded when a player or the built-in detection recognises it as media or a document; otherwise it is a link. |
| RN-017 | The title and description follow the translation of the language of the person, when there is one. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
