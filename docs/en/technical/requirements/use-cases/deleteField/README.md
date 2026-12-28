---
id: UC-019
name: deleteField
title: Delete a resource field
actor: Administrator, ExternalSystem
package: Catalogue
status: draft
origin: code
sourceOfTruth: code
requirement: RF-014
includes:
extends:
entryPoints:
interface: screens
---

# UC-019 Delete a resource field

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteField/README.md) | [Design](../../../design/use-cases/deleteField/README.md) | [Implementation](../../../implementation/use-cases/deleteField/README.md) | [Tests](../../../implementation/use-cases/deleteField/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator, External system |
| Package | Catalogue |
| Goal | Remove a field from the catalogue. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-014 |
| Domain entities | ResourceField, MetadataValue |

## Context

Stored values are not deleted. How it is done: [Categories and resource fields](page:guides/administrators/catalogue).

## Preconditions

- The person is a site administrator with `mod/smarturl:manageschema`.

## Postconditions

- Success: The field is gone; its values stay under its key.
- Failure: The catalogue does not change.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the bin of a row. | Asks for confirmation. |
| 2 | Confirms. | Saves and redraws the lists. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The field, or its category, was disabled, or it was Hidden. | Its values are archived and stay out of sight. | End |
| A2 | Step 2 | The person closes the dialog. | Nothing changes. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-012 | Deleting a field keeps its values as details of their own under its key; if the field was disabled, hidden or in a disabled category, they are archived. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
