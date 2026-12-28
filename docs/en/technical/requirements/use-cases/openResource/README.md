---
id: UC-001
name: openResource
title: Open a resource
actor: Participant
package: Viewing
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 Open a resource

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openResource/README.md) | [Design](../../../design/use-cases/openResource/README.md) | [Implementation](../../../implementation/use-cases/openResource/README.md) | [Tests](../../../implementation/use-cases/openResource/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Participant |
| Package | Viewing |
| Goal | See the resource of an activity and its details. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-001 |
| Domain entities | SmartUrl, Presentation, MetadataValue, Translation |

## Context

The activity page, or the viewer without course navigation in a new tab or window. How it is done: [How a resource looks and opens](page:concepts/presentation).

## Preconditions

- The person can view the course and has `mod/smarturl:view` in the activity.

## Postconditions

- Success: The resource is shown, the view is logged and view completion is marked.
- Failure: Nothing of the resource is shown.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the activity. | Builds the link for the person, logs the view and shows the resource, its description and its details. |
| 2 | Launches a resource that is not embedded. | Loads it in its place or in a dialog and records the view, or opens it in another tab through the redirect page. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The person may not view the activity. | Moodle refuses the page. | End |
| A2 | Step 1 | The activity opens on the external site, or is automatic and the target is a plain link. | Sends the person to the redirect page, which continues at the site. | End |
| A3 | Step 1 | The activity still uses the retired server delivery. | Shows the error that the mode is retired. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-002 | Every \{\{key\}\} of a link and every parameter is replaced by the value for the person and the course, encoded for a URL. Nothing is replaced after `#`. |
| RN-007 | The automatic launch goes to the external site when the target is a plain link. |
| RN-008 | An address is embedded when a player or the built-in detection recognises it as media or a document; otherwise it is a link. |
| RN-009 | On the course page the description follows the Moodle option to show it there. |
| RN-017 | The title and description follow the translation of the language of the person, when there is one. |
| RN-020 | Player extensions are asked before the built-in detection. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
