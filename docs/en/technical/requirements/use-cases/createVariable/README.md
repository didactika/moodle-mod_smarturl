---
id: UC-020
name: createVariable
title: Add a URL variable
actor: Administrator, ExternalSystem
package: Catalogue
status: draft
origin: code
sourceOfTruth: code
requirement: RF-015
includes:
extends:
entryPoints:
interface: screens
---

# UC-020 Add a URL variable

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/createVariable/README.md) | [Design](../../../design/use-cases/createVariable/README.md) | [Implementation](../../../implementation/use-cases/createVariable/README.md) | [Tests](../../../implementation/use-cases/createVariable/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator, External system |
| Package | Catalogue |
| Goal | Offer a new value for links. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-015 |
| Domain entities | UrlVariable |

## Context

A variable takes a Moodle value, a custom course or profile field, or a constant. How it is done: [Define a URL variable](page:guides/administrators/url-variables).

## Preconditions

- The person is a site administrator with `mod/smarturl:manageschema`.

## Postconditions

- Success: The variable exists.
- Failure: The catalogue does not change.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the add button. | Shows the dialog. |
| 2 | Fills in the key, name, source and value, and saves. | Saves and redraws the lists. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The key or name is already used. | Shows the error in the dialog. | Step 2 |
| A2 | Step 2 | The person closes the dialog. | Nothing changes. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-018 | Keys of fields and variables and names of categories are unique; a category name has at most 64 characters. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
