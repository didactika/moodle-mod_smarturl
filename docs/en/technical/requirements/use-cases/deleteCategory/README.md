---
id: UC-016
name: deleteCategory
title: Delete a category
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

# UC-016 Delete a category

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteCategory/README.md) | [Design](../../../design/use-cases/deleteCategory/README.md) | [Implementation](../../../implementation/use-cases/deleteCategory/README.md) | [Tests](../../../implementation/use-cases/deleteCategory/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Catalogue |
| Goal | Remove a category that is not needed. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-013 |
| Domain entities | Category, ResourceField |

## Context

With fields in it, the dialog asks where they go. How it is done: [Categories and resource fields](page:guides/administrators/catalogue).

## Preconditions

- The person is a site administrator with `mod/smarturl:manageschema`.

## Postconditions

- Success: The category is gone; its fields moved or were disabled.
- Failure: The catalogue does not change.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the bin of a row. | Asks for confirmation. |
| 2 | Says whether its fields go to another category or stay inactive, and confirms. | Saves and redraws the lists. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The person keeps the fields inactive instead of moving them. | The fields are disabled and have no category. | End |
| A2 | Step 2 | The person closes the dialog. | Nothing changes. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-023 | Deleting a category moves its fields to another one or leaves them disabled. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
