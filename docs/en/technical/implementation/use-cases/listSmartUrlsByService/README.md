---
id: IMP-UC-030
status: draft
origin: code
sourceOfTruth: code
---

# UC-030 List the Smart URLs of courses — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/listSmartUrlsByService/README.md) | [Analysis](../../../analysis/use-cases/listSmartUrlsByService/README.md) | [Design](../../../design/use-cases/listSmartUrlsByService/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/listSmartUrlsByService/README.md#tests) |

Design: [README](../../../design/use-cases/listSmartUrlsByService/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `external\get_instances` | web service | `classes/external/get_instances.php:58` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | main flow | `tests/external_services_test.php:46` | passing |
| No automated test | A1 |  | not run |
