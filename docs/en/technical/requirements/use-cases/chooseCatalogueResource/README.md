---
id: UC-010
name: chooseCatalogueResource
title: Choose the link from a catalogue
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: screens
---

# UC-010 Choose the link from a catalogue

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/chooseCatalogueResource/README.md) | [Design](../../../design/use-cases/chooseCatalogueResource/README.md) | [Implementation](../../../implementation/use-cases/chooseCatalogueResource/README.md) | [Tests](../../../implementation/use-cases/chooseCatalogueResource/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Authoring |
| Goal | Fill in the link of a resource without copying it by hand. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-010 |
| Domain entities | Extension, SmartUrl |

## Context

A button under the link opens the enabled catalogues. The activity keeps a copy and is not linked to the resource. How it is done: [Choose a resource from a catalogue](page:guides/teachers/choose-a-resource).

## Preconditions

- At least one catalogue is enabled and the person has `mod/smarturl:editurl`.

## Postconditions

- Success: The link holds the address, and the title the name when it was empty. Nothing is saved yet.
- Failure: The form stays as it was.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the choose button. | Lists the catalogues and the resources of the first. |
| 2 | Searches and selects a resource. | Copies link and title into the form and closes. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The catalogue cannot be loaded. | Says so in the dialog. | Step 1 |
| A2 | Step 2 | No resource matches the search. | Says that nothing matches. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-019 | A disabled extension is not used. |
| RN-021 | A catalogue only copies a link and a name; addresses that are not valid or repeat are dropped. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
