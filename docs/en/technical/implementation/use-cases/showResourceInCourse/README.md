---
id: IMP-UC-003
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Show a resource inside the course page — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/showResourceInCourse/README.md) | [Analysis](../../../analysis/use-cases/showResourceInCourse/README.md) | [Design](../../../design/use-cases/showResourceInCourse/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/showResourceInCourse/README.md#tests) |

Design: [README](../../../design/use-cases/showResourceInCourse/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `smarturl_cm_info_view` | function | `lib.php:417` | yes |
| `viewer_data::target` | method | `classes/local/viewer_data.php:41` | yes |
| `viewer_data::player_markup` | method | `classes/local/viewer_data.php:197` | yes |
| `external\track_view` | web service | `classes/external/track_view.php:56` | yes |
| `mod_smarturl/course_preview` | AMD module | `amd/src/course_preview.js:16` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1 |  | not run |
