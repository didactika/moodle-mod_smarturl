---
id: UC-002
name: openDestination
title: Open a resource on its site
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Open a resource on its site

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openDestination/README.md) | [Design](../../../design/use-cases/openDestination/README.md) | [Implementation](../../../implementation/use-cases/openDestination/README.md) | [Tests](../../../implementation/use-cases/openDestination/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Participant |
| Package | Viewing |
| Goal | Reach the external address of the resource, built for the person. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-002 |
| Domain entities | SmartUrl, ParameterBinding, UrlVariable |

## Context

Used by the external launch options, by the automatic option for plain web pages and by the links of the viewer. How it is done: [URL variables](page:concepts/url-variables).

## Preconditions

- The person has `mod/smarturl:view` in the activity.

## Postconditions

- Success: The browser is at the built address and `resource_opened` is logged.
- Failure: No redirect happens.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the link. | Builds the address, records the view unless it comes from the viewer and redirects. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The person may not view the activity. | Moodle refuses the request. | End |
| A2 | Step 1 | The request comes from the viewer (`fromviewer`). | Logs `resource_opened` but no second view. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | A link is an `http` or `https` address with a host and no user, password or spaces, or a path of the site starting with one slash. Without a scheme, `https` is added. |
| RN-002 | Every \{\{key\}\} of a link and every parameter is replaced by the value for the person and the course, encoded for a URL. Nothing is replaced after `#`. |
| RN-003 | A disabled variable is not offered in the form, and links that use it still take its value. A deleted variable arrives empty. |
| RN-004 | A parameter row without a name is ignored. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
