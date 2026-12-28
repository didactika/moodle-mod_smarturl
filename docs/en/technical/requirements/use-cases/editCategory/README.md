---
id: UC-015
name: editCategory
title: Change a category
actor: Administrator
package: Catalogue
status: draft
origin: code
sourceOfTruth: code
requirement: RF-013
includes:
extends:
entryPoints:
interface: screens
---

# UC-015 Change a category

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/editCategory/README.md) | [Design](../../../design/use-cases/editCategory/README.md) | [Implementation](../../../implementation/use-cases/editCategory/README.md) | [Tests](../../../implementation/use-cases/editCategory/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Catalogue |
| Goal | Rename, reorder, enable or disable a category. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-013 |
| Domain entities | Category, ResourceField |

## Context

Renaming it renames the group of its fields. Disabling it hides them. How it is done: [Categories and resource fields](page:guides/administrators/catalogue).

## Preconditions

- The person is a site administrator with `mod/smarturl:manageschema`.

## Postconditions

- Success: The category and the group of its fields are updated.
- Failure: The catalogue does not change.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the pencil of a row. | Shows the dialog. |
| 2 | Fills in the name, the status and the order, and saves. | Saves and redraws the lists. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The key or name is already used. | Shows the error in the dialog. | Step 2 |
| A2 | Step 2 | The person closes the dialog. | Nothing changes. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-011 | The values of a disabled field or category, and archived values, are kept and not shown. |
| RN-018 | Keys of fields and variables and names of categories are unique; a category name has at most 64 characters. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
