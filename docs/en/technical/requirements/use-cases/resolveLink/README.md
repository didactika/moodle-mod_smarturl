---
id: UC-027
name: resolveLink
title: Check how a link is built
actor: ExternalSystem
package: Integration
status: draft
origin: code
sourceOfTruth: code
requirement: RF-019
includes:
extends:
entryPoints:
interface: api
---

# UC-027 Check how a link is built

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/resolveLink/README.md) | [Design](../../../design/use-cases/resolveLink/README.md) | [Implementation](../../../implementation/use-cases/resolveLink/README.md) | [Tests](../../../implementation/use-cases/resolveLink/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | External system |
| Package | Integration |
| Goal | See the address a template and its parameters give. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-019 |
| Domain entities | UrlVariable, ParameterBinding |

## Context

The values are those of the calling user and of a course. How it is done: [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).

## Preconditions

- The user has `mod/smarturl:manageschema`.

## Postconditions

- Success: The resolved address.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Sends a template and its parameters. | Returns the address. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The course does not exist. | The site course is used. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-002 | Every \{\{key\}\} of a link and every parameter is replaced by the value for the person and the course, encoded for a URL. Nothing is replaced after `#`. |
| RN-004 | A parameter row without a name is ignored. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
