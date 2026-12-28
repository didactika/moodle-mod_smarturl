---
id: UC-033
name: setResourceDetails
title: Set the details of a resource
actor: ExternalSystem
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-022
includes:
extends:
entryPoints:
interface: api
---

# UC-033 Set the details of a resource

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/setResourceDetails/README.md) | [Design](../../../design/use-cases/setResourceDetails/README.md) | [Implementation](../../../implementation/use-cases/setResourceDetails/README.md) | [Tests](../../../implementation/use-cases/setResourceDetails/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | External system |
| Package | Integration |
| Goal | Keep the details of a resource in step with its source. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-022 |
| Domain entities | MetadataValue, ResourceField |

## Context

The mode replaces all the details or merges by key. How it is done: [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).

## Preconditions

- The user has `mod/smarturl:manageexternal`, or `mod/smarturl:editmetadata` in the activity.

## Postconditions

- Success: The details are stored; the visible count is returned.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Sends the entries and the mode. | Replaces or merges them. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | A value does not fit its field. | The call fails and nothing changes. | End |
| A2 | Step 1 | The mode is `merge`. | Sent keys replace theirs; the others stay. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-010 | A detail is checked and normalised by the type of its field when it is saved. Values already stored are not checked again. |
| RN-011 | The values of a disabled field or category, and archived values, are kept and not shown. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
