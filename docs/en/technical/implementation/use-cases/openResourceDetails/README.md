---
id: IMP-UC-004
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Read the details of a resource on the course page — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openResourceDetails/README.md) | [Analysis](../../../analysis/use-cases/openResourceDetails/README.md) | [Design](../../../design/use-cases/openResourceDetails/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openResourceDetails/README.md#tests) |

Design: [README](../../../design/use-cases/openResourceDetails/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `smarturl_cm_info_view` | function | `lib.php:413` | yes |
| `metadata_repository::for_instance` | method | `classes/local/metadata/metadata_repository.php:103` | yes |
| `mod_smarturl/resource_tools` | AMD module | `amd/src/resource_tools.js:15` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A card opens its information in a dialog¦Una tarjeta abre su información en un diálogo | main flow | `tests/behat/course_presentation.feature:29` | passing |
| Extra badges open in a dialog¦Las insignias sobrantes se abren en un diálogo | main flow | `tests/course_presentation_test.php:134` | passing |
| A link shows its description and badges¦Un enlace muestra su descripción y sus insignias | RN-009 | `tests/course_presentation_test.php:78` | passing |
| A link in the course page¦Un enlace en la página del curso | RN-009 | `tests/behat/course_presentation.feature:22` | passing |
| No automated test | A1 |  | not run |
