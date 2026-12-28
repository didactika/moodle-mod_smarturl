---
id: UC-029
name: saveSmartUrlBatch
title: Save a batch of Smart URLs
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

# UC-029 Save a batch of Smart URLs

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/saveSmartUrlBatch/README.md) | [Design](../../../design/use-cases/saveSmartUrlBatch/README.md) | [Implementation](../../../implementation/use-cases/saveSmartUrlBatch/README.md) | [Tests](../../../implementation/use-cases/saveSmartUrlBatch/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | External system |
| Package | Integration |
| Goal | Create or update up to 100 resources and know which failed. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-020 |
| Domain entities | SmartUrl |

## Context

Each item is saved in its own transaction. How it is done: [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).

## Preconditions

- The account of the system is authorised on the service and has `mod/smarturl:manageexternal`.

## Postconditions

- Success: A result per item.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Sends the items. | Creates or updates each one and returns its result. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | More than 100 items. | The call is refused. | End |
| A2 | Step 1 | An item fails. | It is rolled back and its result carries the error code; the rest go on. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-015 | Creating with an ID number that a Smart URL of the course already has returns that activity. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
