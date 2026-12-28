---
id: ANA-UC-003
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Show a resource inside the course page — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/showResourceInCourse/README.md) | **Analysis** | [Design](../../../design/use-cases/showResourceInCourse/README.md) | [Implementation](../../../implementation/use-cases/showResourceInCourse/README.md) | [Tests](../../../implementation/use-cases/showResourceInCourse/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/showResourceInCourse/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ShowResourceInCourseView | boundary | The resource under the activity, on the course page. |
| SmartUrlController | control | Checks who asks, and shows, saves, copies, migrates or deletes resources. |
| SmartUrl | entity | The activity: a resource that lives at a web address, in a course. |
| Presentation | entity | How the resource looks on the course page, where it opens and how it is shown. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The exception is caught and the target counts as a link. |

## Collaboration

![Collaboration](./collaboration.svg)
