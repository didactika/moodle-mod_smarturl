---
id: UC-006
name: createSmartUrl
title: Add a Smart URL
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: screens
---

# UC-006 Add a Smart URL

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/createSmartUrl/README.md) | [Design](../../../design/use-cases/createSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/createSmartUrl/README.md) | [Tests](../../../implementation/use-cases/createSmartUrl/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Authoring |
| Goal | Put a resource of the web in a course, with the look and details it needs. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-006 |
| Domain entities | SmartUrl, Presentation, ParameterBinding, MetadataValue, Translation, SiteDefaults |

## Context

The activity form of Moodle, with sections for appearance, URL variables, resource details and translations. How it is done: [Add or change a Smart URL](page:guides/teachers/add-a-smart-url).

## Preconditions

- The person has `mod/smarturl:addinstance` in the course.

## Postconditions

- Success: The activity is in the course with its link, presentation, variables, details and translations.
- Failure: An invalid link creates nothing. A rejected detail stops the save part way (A2).

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Adds an activity of type Smart URL. | Shows the form with the defaults of the site. |
| 2 | Fills in title and link, and what else is wanted, and saves. | Checks the link, creates the activity and its details. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 2 | The link is not a valid web address. | Shows the error on the field. | Step 2 |
| A2 | Step 2 | A detail does not fit the type of its field. | Saving stops with the error of an invalid value, after the activity record is already written. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | A link is an `http` or `https` address with a host and no user, password or spaces, or a path of the site starting with one slash. Without a scheme, `https` is added. |
| RN-004 | A parameter row without a name is ignored. |
| RN-005 | Each group of settings is frozen in the form and is not saved without its `mod/smarturl:edit*` capability. |
| RN-006 | A saved presentation takes precedence over the old display mode. |
| RN-010 | A detail is checked and normalised by the type of its field when it is saved. Values already stored are not checked again. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
