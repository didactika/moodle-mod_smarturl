---
id: UC-022
name: deleteVariable
title: Delete a URL variable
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

# UC-022 Delete a URL variable

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteVariable/README.md) | [Design](../../../design/use-cases/deleteVariable/README.md) | [Implementation](../../../implementation/use-cases/deleteVariable/README.md) | [Tests](../../../implementation/use-cases/deleteVariable/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator, External system |
| Package | Catalogue |
| Goal | Remove a variable. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-015 |
| Domain entities | UrlVariable |

## Context

Links that used it receive nothing in its place. How it is done: [Define a URL variable](page:guides/administrators/url-variables).

## Preconditions

- The person is a site administrator with `mod/smarturl:manageschema`.

## Postconditions

- Success: The variable is gone.
- Failure: The catalogue does not change.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the bin of a row. | Asks for confirmation. |
| 2 | Confirms. | Saves and redraws the lists. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The person closes the dialog. | Nothing changes. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-003 | A disabled variable is not offered in the form, and links that use it still take its value. A deleted variable arrives empty. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
