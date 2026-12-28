---
id: UC-025
name: migrateUrlActivities
title: Migrate URL activities
actor: Administrator
package: Site
status: draft
origin: code
sourceOfTruth: code
requirement: RF-018
includes:
extends:
entryPoints:
interface: commands
---

# UC-025 Migrate URL activities

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/migrateUrlActivities/README.md) | [Design](../../../design/use-cases/migrateUrlActivities/README.md) | [Implementation](../../../implementation/use-cases/migrateUrlActivities/README.md) | [Tests](../../../implementation/use-cases/migrateUrlActivities/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Site |
| Goal | Replace the URL activities of a course, a category or the site with Smart URLs. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-018 |
| Domain entities | SmartUrl, ParameterBinding, Presentation |

## Context

A command line script, with a dry run. How it is done: [Migrate URL activities](page:guides/administrators/migrate-url-activities).

## Preconditions

- Access to the server. A selector, or `--all-urls`.

## Postconditions

- Success: Each selected URL is replaced and deleted, except those skipped (A3) or failed (A4); a report is printed.
- Failure: A skipped or failed URL stays as it was.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Runs the script with a selector. | Creates the Smart URLs, copies completion, rewires restrictions, deletes the URLs and prints JSON. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | No selector and no `--all-urls`. | Stops with an error. | End |
| A2 | Step 1 | The run is a dry run (`--dry-run`). | Reports what would be migrated and changes nothing. | End |
| A3 | Step 1 | A parameter of the URL uses a variable with no equivalent in Smart URL. | Leaves the URL as it is and lists it under `skipped`, with the parameter and the reason, also in a dry run. | End |
| A4 | Step 1 | The migration of a URL fails. | Rolls back its transaction, lists it under `failed` with the reason and goes on with the others. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-016 | The migration deletes each URL activity it replaces. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
