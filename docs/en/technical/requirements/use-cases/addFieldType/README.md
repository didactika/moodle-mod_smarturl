---
id: UC-036
name: addFieldType
title: Add a type of resource field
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

# UC-036 Add a type of resource field

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/addFieldType/README.md) | [Design](../../../design/use-cases/addFieldType/README.md) | [Implementation](../../../implementation/use-cases/addFieldType/README.md) | [Tests](../../../implementation/use-cases/addFieldType/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Extension |
| Package | Extending |
| Goal | Have values of its own checked and normalised. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-023 |
| Domain entities | Extension, ResourceField, MetadataValue |

## Context

Subplugin type `smarturlmeta`; filled by `smarturlmeta_identifier`. How it is done: [Develop an extension](page:guides/developers/develop-an-extension).

## Preconditions

- The extension is installed in the folder of its type, declares a dependency on `mod_smarturl` and is enabled.

## Postconditions

- Success: The type is offered to fields and checks their values.
- Failure: Smart URL behaves as without it.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Declares a key and a label. | Offers the type in the dialog of a field. |
| 2 | Normalises a value. | Stores what it returns. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The key is malformed or is a built-in type. | The type is ignored. | End |
| A2 | Step 2 | It rejects the value. | The save fails. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-010 | A detail is checked and normalised by the type of its field when it is saved. Values already stored are not checked again. |
| RN-019 | A disabled extension is not used. |
| RN-024 | A field type key has 2 to 24 capitals, digits or underscores and cannot replace a built-in type. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
