---
id: UC-013
name: openCatalogue
title: Look through the catalogue of the site
actor: Administrator, ExternalSystem
package: Catalogue
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: screens
---

# UC-013 Look through the catalogue of the site

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openCatalogue/README.md) | [Design](../../../design/use-cases/openCatalogue/README.md) | [Implementation](../../../implementation/use-cases/openCatalogue/README.md) | [Tests](../../../implementation/use-cases/openCatalogue/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator, External system |
| Package | Catalogue |
| Goal | See the categories, fields and variables that exist. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-012 |
| Domain entities | Category, ResourceField, UrlVariable |

## Context

The configuration page has three tabs with search, status filter and pages. The web services list fields and variables. How it is done: [Categories and resource fields](page:guides/administrators/catalogue).

## Preconditions

- On the page, a site administrator. By web service, `manageschema`, `manageexternal` or `addinstance` in the system context.

## Postconditions

- Success: The list asked for.
- Failure: No list.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the catalogue. | Shows the categories. |
| 2 | Changes tab, searches or filters. | Shows the matching rows, page by page. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The caller lacks every one of the capabilities. | The request is refused. | End |
| A2 | Step 2 | Nothing matches. | Shows an empty state that offers to clear the filters. | Step 2 |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
