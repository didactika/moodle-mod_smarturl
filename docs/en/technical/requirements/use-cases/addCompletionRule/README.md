---
id: UC-038
name: addCompletionRule
title: Add a completion condition
actor: Extension
package: Extending
status: draft
origin: code
sourceOfTruth: code
requirement: RF-024
includes:
extends:
entryPoints:
interface: api
---

# UC-038 Add a completion condition

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/addCompletionRule/README.md) | [Design](../../../design/use-cases/addCompletionRule/README.md) | [Implementation](../../../implementation/use-cases/addCompletionRule/README.md) | [Tests](../../../implementation/use-cases/addCompletionRule/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Extension |
| Package | Extending |
| Goal | Complete an activity on something the extension knows. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-024 |
| Domain entities | Extension, SmartUrl |

## Context

Subplugin type `smarturlcomp`, or the two completion hooks from any plugin. No subplugin of this type is published. How it is done: [Extend the activity from another plugin](page:guides/developers/extend-the-activity).

## Preconditions

- The extension is installed in the folder of its type, declares a dependency on `mod_smarturl` and is enabled.

## Postconditions

- Success: The form offers the rule and Moodle asks it for the state.
- Failure: Smart URL behaves as without it.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Registers a rule provider. | Adds its fields, with the values stored for the activity, to the completion section of the form. |
| 2 | Answers the state of a person. | Moodle records it. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | No provider answers for the rule. | The hook may answer; without answer it is incomplete. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-019 | A disabled extension is not used. |
| RN-025 | A completion rule of an extension is offered in the completion section and saved with the activity; saving with completion unlocked and no rule enabled removes the stored ones. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
