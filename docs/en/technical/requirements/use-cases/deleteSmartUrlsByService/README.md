---
id: UC-032
name: deleteSmartUrlsByService
title: Delete Smart URLs by web service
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

# UC-032 Delete Smart URLs by web service

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteSmartUrlsByService/README.md) | [Design](../../../design/use-cases/deleteSmartUrlsByService/README.md) | [Implementation](../../../implementation/use-cases/deleteSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/deleteSmartUrlsByService/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | External system |
| Package | Integration |
| Goal | Remove resources that the other system no longer has. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-020 |
| Domain entities | SmartUrl |

## Context

Deletion goes through the course format of Moodle. How it is done: [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).

## Preconditions

- The account of the system is authorised on the service and has `mod/smarturl:manageexternal`.

## Postconditions

- Success: The activities are deleted.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Sends course module ids. | Deletes each Smart URL. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | An id is not of a Smart URL. | Its result has `deleted=false`. | End |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
