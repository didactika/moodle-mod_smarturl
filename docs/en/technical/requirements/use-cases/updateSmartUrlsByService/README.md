---
id: UC-031
name: updateSmartUrlsByService
title: Update Smart URLs by web service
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

# UC-031 Update Smart URLs by web service

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/updateSmartUrlsByService/README.md) | [Design](../../../design/use-cases/updateSmartUrlsByService/README.md) | [Implementation](../../../implementation/use-cases/updateSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/updateSmartUrlsByService/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | External system |
| Package | Integration |
| Goal | Change only what is sent of existing resources. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-020 |
| Domain entities | SmartUrl, Presentation, MetadataValue |

## Context

The capabilities of each group are not asked again: `manageexternal` covers them. A `displaymode` sent without `presentationjson` also changes where the resource opens and the viewer layout in a saved presentation; the rest of it is kept. How it is done: [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).

## Preconditions

- The account of the system is authorised on the service and has `mod/smarturl:manageexternal`.

## Postconditions

- Success: Only the fields sent change; the course caches are rebuilt.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Sends the course module ids and fields. | Updates each activity. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The course module or the section does not exist. | The call fails. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-006 | A saved presentation takes precedence over the old display mode. |
| RN-010 | A detail is checked and normalised by the type of its field when it is saved. Values already stored are not checked again. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
