---
id: UC-035
name: addPlayer
title: Add a player for a kind of media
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

# UC-035 Add a player for a kind of media

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/addPlayer/README.md) | [Design](../../../design/use-cases/addPlayer/README.md) | [Implementation](../../../implementation/use-cases/addPlayer/README.md) | [Tests](../../../implementation/use-cases/addPlayer/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Extension |
| Package | Extending |
| Goal | Have links of its own shown with its own player. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-023 |
| Domain entities | Extension, SmartUrl |

## Context

Subplugin type `smarturlplayer`; filled by `smarturlplayer_youtube` and `smarturlplayer_bunny`. How it is done: [Develop an extension](page:guides/developers/develop-an-extension).

## Preconditions

- The extension is installed in the folder of its type, declares a dependency on `mod_smarturl` and is enabled.

## Postconditions

- Success: Addresses it recognises show with the target it describes.
- Failure: Smart URL behaves as without it.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Describes an address it recognises. | Uses that target instead of the built-in detection. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | It returns `null`. | The next player, or the built-in detection, decides. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-019 | A disabled extension is not used. |
| RN-020 | Player extensions are asked before the built-in detection. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
