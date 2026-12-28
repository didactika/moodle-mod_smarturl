---
id: UC-007
name: editSmartUrl
title: Change a Smart URL
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-007 Change a Smart URL

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/editSmartUrl/README.md) | [Design](../../../design/use-cases/editSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/editSmartUrl/README.md) | [Tests](../../../implementation/use-cases/editSmartUrl/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Authoring |
| Goal | Change the link, the look or the details of a resource. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-007 |
| Domain entities | SmartUrl, Presentation, ParameterBinding, MetadataValue, Translation |

## Context

The same form, with the current values. What a person may not change is frozen and is not saved. How it is done: [Add or change a Smart URL](page:guides/teachers/add-a-smart-url).

## Preconditions

- The person can manage activities in the course.

## Postconditions

- Success: The groups the person may edit are saved.
- Failure: An invalid link (A1) or a rejected detail (A3) changes nothing.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the settings of the activity. | Shows the form with the current values, frozen where a capability is missing. |
| 2 | Changes values, such as the name or the link, and saves. | Saves each group the person may edit. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The link is not valid. | Shows the error on the field. | Step 2 |
| A2 | Step 2 | The activity used the retired server delivery. | The form warns; saving publishes it with loading on request. | End |
| A3 | Step 2 | A detail does not fit the type of its field. | Shows the error in **Resource details**, keeps what was typed and saves nothing. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-005 | Each group of settings is frozen in the form and is not saved without its `mod/smarturl:edit*` capability. |
| RN-006 | A saved presentation takes precedence over the old display mode. |
| RN-010 | A detail is checked and normalised by the type of its field when it is saved. Values already stored are not checked again. |
| RN-011 | The values of a disabled field or category, and archived values, are kept and not shown. |
| RN-014 | The retired server delivery is not shown; saving the activity turns it into loading on request. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
