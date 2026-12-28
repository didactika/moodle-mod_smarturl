---
id: UC-023
name: setDisplayDefaults
title: Set the display defaults
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-016
includes:
extends:
entryPoints:
interface: screens
---

# UC-023 Set the display defaults

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/setDisplayDefaults/README.md) | [Design](../../../design/use-cases/setDisplayDefaults/README.md) | [Implementation](../../../implementation/use-cases/setDisplayDefaults/README.md) | [Tests](../../../implementation/use-cases/setDisplayDefaults/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Site |
| Goal | Choose what new resources start with and whether files show their type icon. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-016 |
| Domain entities | SiteDefaults |

## Context

The general settings page of the module. How it is done: [Set the display defaults](page:guides/administrators/set-display-defaults).

## Preconditions

- The person has `moodle/site:config`.

## Postconditions

- Success: New activities start with these values; existing ones keep theirs.
- Failure: The settings do not change.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the general settings. | Shows the current values. |
| 2 | Chooses how it looks on the course page, where it opens in, the resource viewer and the cover image, and saves. | Stores them. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The file type icons are switched. | The course cache is rebuilt. | End |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
