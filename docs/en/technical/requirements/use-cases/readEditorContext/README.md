---
id: UC-026
name: readEditorContext
title: Read what an editor of resources needs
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

# UC-026 Read what an editor of resources needs

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/readEditorContext/README.md) | [Design](../../../design/use-cases/readEditorContext/README.md) | [Implementation](../../../implementation/use-cases/readEditorContext/README.md) | [Tests](../../../implementation/use-cases/readEditorContext/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | External system |
| Package | Integration |
| Goal | Build a form of its own with the catalogue and the values of an activity. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-019 |
| Domain entities | Category, ResourceField, UrlVariable, Presentation, Translation |

## Context

One call returns categories, fields, variables, languages, presentation and translations. How it is done: [Manage resources through web services](page:guides/developers/manage-resources-through-web-services).

## Preconditions

- The user has `moodle/course:manageactivities` in the activity, or `mod/smarturl:addinstance` in the course.

## Postconditions

- Success: The catalogue as JSON.
- Failure: Nothing changes.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Asks for the context of a course or activity. | Returns the enabled catalogue and the current values. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The user lacks the capability. | The call is refused. | End |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
