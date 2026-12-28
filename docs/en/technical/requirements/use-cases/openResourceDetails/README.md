---
id: UC-004
name: openResourceDetails
title: Read the details of a resource on the course page
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-004 Read the details of a resource on the course page

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openResourceDetails/README.md) | [Design](../../../design/use-cases/openResourceDetails/README.md) | [Implementation](../../../implementation/use-cases/openResourceDetails/README.md) | [Tests](../../../implementation/use-cases/openResourceDetails/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Participant |
| Package | Viewing |
| Goal | Know what a resource is before opening it. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-004 |
| Domain entities | SmartUrl, MetadataValue, ResourceField, Category |

## Context

A link shows up to three details as badges; a card or an image has a button. The dialog groups them by category. How it is done: [Resource details](page:guides/teachers/resource-details).

## Preconditions

- The person sees the activity on the course page and there is something to show.

## Postconditions

- Success: The description and the details are shown in a dialog.
- Failure: The dialog does not open.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the information button or the badge with the count. | Opens a dialog titled with the resource. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | There are no details and no description. | No button is drawn. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-009 | On the course page the description follows the Moodle option to show it there. |
| RN-011 | The values of a disabled field or category, and archived values, are kept and not shown. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
