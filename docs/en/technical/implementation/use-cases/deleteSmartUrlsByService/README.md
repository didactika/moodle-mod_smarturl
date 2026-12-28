---
id: IMP-UC-032
status: draft
origin: code
sourceOfTruth: code
---

# UC-032 Delete Smart URLs by web service — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteSmartUrlsByService/README.md) | [Analysis](../../../analysis/use-cases/deleteSmartUrlsByService/README.md) | [Design](../../../design/use-cases/deleteSmartUrlsByService/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteSmartUrlsByService/README.md#tests) |

Design: [README](../../../design/use-cases/deleteSmartUrlsByService/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `external\delete_instances` | web service | `classes/external/delete_instances.php:52` | yes |
| `course_module_actions::delete` | method | `classes/local/compat/course_module_actions.php:34` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | main flow | `tests/external_services_test.php:46` | passing |
| No automated test | A1 |  | not run |
