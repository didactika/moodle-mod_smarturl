---
id: UC-009
name: previewSmartUrl
title: Preview a Smart URL before saving
actor: Teacher
package: Authoring
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009
includes:
extends:
entryPoints:
interface: screens
---

# UC-009 Preview a Smart URL before saving

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/previewSmartUrl/README.md) | [Design](../../../design/use-cases/previewSmartUrl/README.md) | [Implementation](../../../implementation/use-cases/previewSmartUrl/README.md) | [Tests](../../../implementation/use-cases/previewSmartUrl/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Authoring |
| Goal | Check how the draft will look on each surface and in each language. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-009 |
| Domain entities | SmartUrl, Presentation, Translation |

## Context

A dialog of the form shows the draft on the course page, in the activity or in the viewer, with an optional phone width. How it is done: [Preview before saving](page:guides/teachers/preview).

## Preconditions

- The person has `moodle/course:manageactivities`, and `mod/smarturl:addinstance` for a new activity.

## Postconditions

- Success: The draft is shown. No view, completion or log is recorded.
- Failure: Nothing is shown of the draft.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the preview button. | Opens a dialog and draws the draft with sample values. |
| 2 | Changes place or language. | Draws it again. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | Step 1 | The link of the draft cannot be read as a web address. | Shows the message of an invalid address. A link with \{\{key\}\} in the address is one of these cases. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-006 | A saved presentation takes precedence over the old display mode. |
| RN-017 | The title and description follow the translation of the language of the person, when there is one. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
