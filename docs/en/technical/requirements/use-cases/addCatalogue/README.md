---
id: UC-037
name: addCatalogue
title: Add a resource catalogue
actor: Extension
package: Extending
status: draft
origin: code
sourceOfTruth: code
requirement: RF-023
includes:
extends:
entryPoints:
interface: api
---

# UC-037 Add a resource catalogue

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/addCatalogue/README.md) | [Design](../../../design/use-cases/addCatalogue/README.md) | [Implementation](../../../implementation/use-cases/addCatalogue/README.md) | [Tests](../../../implementation/use-cases/addCatalogue/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Extension |
| Package | Extending |
| Goal | Offer its resources to whoever writes a link. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-023 |
| Domain entities | Extension |

## Context

Subplugin type `smarturlsource`; filled by `smarturlsource_courseurls`. How it is done: [Develop an extension](page:guides/developers/develop-an-extension).

## Preconditions

- The extension is installed in the folder of its type, declares a dependency on `mod_smarturl` and is enabled.

## Postconditions

- Success: Its resources are listed in the catalogue dialog.
- Failure: Smart URL behaves as without it.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Lists the resources of a course. | Keeps the valid and distinct addresses and shows them. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | An address is not valid or repeats. | It is left out. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-019 | A disabled extension is not used. |
| RN-021 | A catalogue only copies a link and a name; addresses that are not valid or repeat are dropped. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
