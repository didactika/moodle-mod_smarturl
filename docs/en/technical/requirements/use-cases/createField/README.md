---
id: UC-017
name: createField
title: Add a resource field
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

# UC-017 Add a resource field

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/createField/README.md) | [Design](../../../design/use-cases/createField/README.md) | [Implementation](../../../implementation/use-cases/createField/README.md) | [Tests](../../../implementation/use-cases/createField/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator, External system |
| Package | Catalogue |
| Goal | Describe resources with a new detail. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-014 |
| Domain entities | ResourceField, Category |

## Context

Field types are the built-in ones and those of extensions. How it is done: [Categories and resource fields](page:guides/administrators/catalogue).

## Preconditions

- The person is a site administrator with `mod/smarturl:manageschema`.

## Postconditions

- Success: The field exists and is offered in the activity form.
- Failure: The catalogue does not change.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the add button. | Shows the dialog. |
| 2 | Fills in the key, name, category, type and priority, and saves. | Saves and redraws the lists. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The key or name is already used. | Shows the error in the dialog. | Step 2 |
| A2 | Step 2 | The person closes the dialog. | Nothing changes. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-010 | A detail is checked and normalised by the type of its field when it is saved. Values already stored are not checked again. |
| RN-018 | Keys of fields and variables and names of categories are unique; a category name has at most 64 characters. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
