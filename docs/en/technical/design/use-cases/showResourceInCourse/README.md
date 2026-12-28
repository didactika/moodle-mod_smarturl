---
id: DES-UC-003
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Show a resource inside the course page — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/showResourceInCourse/README.md) | [Analysis](../../../analysis/use-cases/showResourceInCourse/README.md) | **Design** | [Implementation](../../../implementation/use-cases/showResourceInCourse/README.md) | [Tests](../../../implementation/use-cases/showResourceInCourse/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/showResourceInCourse/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `smarturl_cm_info_view` | function | `lib.php:413` |
| `viewer_data::target` | method | `classes/local/viewer_data.php:41` |
| `viewer_data::player_markup` | method | `classes/local/viewer_data.php:197` |
| `external\track_view` | web service | `classes/external/track_view.php:56` |
| `mod_smarturl/course_preview` | AMD module | `amd/src/course_preview.js:16` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_track_view` | `cmid`, `fromviewer=false` | `cmid`, `tracked` | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl | read |
| logstore, course_modules_completion | write by Moodle |
