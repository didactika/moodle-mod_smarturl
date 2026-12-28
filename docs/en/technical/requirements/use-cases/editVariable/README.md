---
id: UC-021
name: editVariable
title: Change a URL variable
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

# UC-021 Change a URL variable

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/editVariable/README.md) | [Design](../../../design/use-cases/editVariable/README.md) | [Implementation](../../../implementation/use-cases/editVariable/README.md) | [Tests](../../../implementation/use-cases/editVariable/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator, External system |
| Package | Catalogue |
| Goal | Change where a variable takes its value, or disable it. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-015 |
| Domain entities | UrlVariable |

## Context

A disabled variable is no longer offered in the form. How it is done: [Define a URL variable](page:guides/administrators/url-variables).

## Preconditions

- The person is a site administrator with `mod/smarturl:manageschema`.

## Postconditions

- Success: The variable is updated.
- Failure: The catalogue does not change.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the pencil of a row. | Shows the dialog. |
| 2 | Fills in the key, name, source and value, and saves. | Saves and redraws the lists. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The key or name is already used. | Shows the error in the dialog. | Step 2 |
| A2 | Step 2 | The person closes the dialog. | Nothing changes. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-003 | A disabled variable is not offered in the form, and links that use it still take its value. A deleted variable arrives empty. |
| RN-018 | Keys of fields and variables and names of categories are unique; a category name has at most 64 characters. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
