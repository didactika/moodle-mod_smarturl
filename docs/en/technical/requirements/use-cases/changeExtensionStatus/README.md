---
id: UC-024
name: changeExtensionStatus
title: Enable or disable an extension
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-017
includes:
extends:
entryPoints:
interface: screens
---

# UC-024 Enable or disable an extension

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/changeExtensionStatus/README.md) | [Design](../../../design/use-cases/changeExtensionStatus/README.md) | [Implementation](../../../implementation/use-cases/changeExtensionStatus/README.md) | [Tests](../../../implementation/use-cases/changeExtensionStatus/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Site |
| Goal | Decide which installed extensions work. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-017 |
| Domain entities | Extension |

## Context

The extensions page lists the installed subplugins of each type, with a switch and, when they have settings, a button to them. How it is done: [Manage extensions](page:guides/administrators/extensions).

## Preconditions

- The person has `moodle/site:config`.

## Postconditions

- Success: The extension is enabled or disabled and the change is in the configuration log.
- Failure: No change.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the extensions page. | Lists the extensions by type. |
| 2 | Changes a switch. | Saves the state and shows the page again. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The component is not an installed extension of Smart URL. | Shows the error of an invalid plugin. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-019 | A disabled extension is not used. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
