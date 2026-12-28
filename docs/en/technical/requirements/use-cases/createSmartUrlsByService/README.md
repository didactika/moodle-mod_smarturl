---
id: UC-028
name: createSmartUrlsByService
title: Create Smart URLs by web service
actor: ExternalSystem
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-020
includes:
extends:
entryPoints:
interface: api
---

# UC-028 Create Smart URLs by web service

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/createSmartUrlsByService/README.md) | [Design](../../../design/use-cases/createSmartUrlsByService/README.md) | [Implementation](../../../implementation/use-cases/createSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/createSmartUrlsByService/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | External system |
| Package | Integration |
| Goal | Put resources of a catalogue into courses in one call. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-020 |
| Domain entities | SmartUrl, Presentation, MetadataValue |

## Context

Availability, visibility and completion of the course module travel with each item. How it is done: [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).

## Preconditions

- The account also has `mod/smarturl:addinstance` in each course.

## Postconditions

- Success: The activities exist and each result says whether it was created.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Sends the resources. | Creates each activity with its details. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The ID number already belongs to a Smart URL of the course. | Returns that activity with `created=false`. | End |
| A2 | Step 1 | The availability tree is not valid. | The call fails on that item. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-015 | Creating with an ID number that a Smart URL of the course already has returns that activity. |
| RN-010 | A detail is checked and normalised by the type of its field when it is saved. Values already stored are not checked again. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
