---
id: UC-034
name: searchResourceDetails
title: Search the details of a resource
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

# UC-034 Search the details of a resource

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/searchResourceDetails/README.md) | [Design](../../../design/use-cases/searchResourceDetails/README.md) | [Implementation](../../../implementation/use-cases/searchResourceDetails/README.md) | [Tests](../../../implementation/use-cases/searchResourceDetails/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | External system |
| Package | Integration |
| Goal | Read the visible details, narrowed by text or group. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-022 |
| Domain entities | MetadataValue, ResourceField |

## Context

Text is matched only in searchable fields; hidden fields are left out. How it is done: [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).

## Preconditions

- The user has `mod/smarturl:view` in the activity.

## Postconditions

- Success: A page of entries and the count of each group.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Asks with a text, a group and a page. | Returns entries and group counts. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The user may not view the activity. | The call is refused. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-011 | The values of a disabled field or category, and archived values, are kept and not shown. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
