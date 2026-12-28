---
id: UC-030
name: listSmartUrlsByService
title: List the Smart URLs of courses
actor: ExternalSystem
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-021
includes:
extends:
entryPoints:
interface: api
---

# UC-030 List the Smart URLs of courses

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/listSmartUrlsByService/README.md) | [Design](../../../design/use-cases/listSmartUrlsByService/README.md) | [Implementation](../../../implementation/use-cases/listSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/listSmartUrlsByService/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | External system |
| Package | Integration |
| Goal | Know what resources courses hold. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-021 |
| Domain entities | SmartUrl, MetadataValue |

## Context

Pages of up to 200; hidden details are included when details are asked for. How it is done: [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).

## Preconditions

- The account of the system is authorised on the service and has `mod/smarturl:manageexternal`.

## Postconditions

- Success: A page of activities with the total.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Asks for one or more courses. | Returns a page of activities. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | No course identifier is valid. | Returns an empty page. | End |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
