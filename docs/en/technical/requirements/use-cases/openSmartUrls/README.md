---
id: UC-005
name: openSmartUrls
title: See the Smart URLs of a course
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 See the Smart URLs of a course

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openSmartUrls/README.md) | [Design](../../../design/use-cases/openSmartUrls/README.md) | [Implementation](../../../implementation/use-cases/openSmartUrls/README.md) | [Tests](../../../implementation/use-cases/openSmartUrls/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Participant |
| Package | Viewing |
| Goal | Find the resources of a course in one list. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-005 |
| Domain entities | SmartUrl |

## Context

The list of instances of the activity that Moodle offers per course.

## Preconditions

- The person can enter the course.

## Postconditions

- Success: A table with section, title and way of opening, and `course_module_instance_list_viewed` logged.
- Failure: No list.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the list of Smart URLs. | Shows one row per activity the person may see. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The course has no Smart URLs for the person. | Says so and links back to the course. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-017 | The title and description follow the translation of the language of the person, when there is one. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
