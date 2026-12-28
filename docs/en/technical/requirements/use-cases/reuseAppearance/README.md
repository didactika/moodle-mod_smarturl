---
id: UC-039
name: reuseAppearance
title: Offer the appearance fields in another form
actor: Extension
package: Extending
status: draft
origin: code
sourceOfTruth: code
requirement: RF-025
includes:
extends:
entryPoints:
interface: api
---

# UC-039 Offer the appearance fields in another form

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/reuseAppearance/README.md) | [Design](../../../design/use-cases/reuseAppearance/README.md) | [Implementation](../../../implementation/use-cases/reuseAppearance/README.md) | [Tests](../../../implementation/use-cases/reuseAppearance/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Extension |
| Package | Extending |
| Goal | Edit the look of a Smart URL from another plugin with the same options and rules. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-025 |
| Domain entities | Presentation |

## Context

A public class, for any Moodle form. How it is done: [Extend the activity from another plugin](page:guides/developers/extend-the-activity).

## Preconditions

- The other plugin depends on `mod_smarturl`.

## Postconditions

- Success: The form has the appearance fields and can keep the cover.
- Failure: Smart URL behaves as without it.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Adds the fields to its form. | Adds them with their defaults and rules. |
| 2 | Saves the cover. | Stores the file of the activity. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The activity does not exist yet. | The defaults of the site are used. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-006 | A saved presentation takes precedence over the old display mode. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
