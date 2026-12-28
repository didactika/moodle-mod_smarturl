---
id: IMP-UC-031
status: draft
origin: code
sourceOfTruth: code
---

# UC-031 Update Smart URLs by web service — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/updateSmartUrlsByService/README.md) | [Analysis](../../../analysis/use-cases/updateSmartUrlsByService/README.md) | [Design](../../../design/use-cases/updateSmartUrlsByService/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/updateSmartUrlsByService/README.md#tests) |

Design: [README](../../../design/use-cases/updateSmartUrlsByService/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `external\update_instances` | web service | `classes/external/update_instances.php:92` | yes |
| `smarturl_update_instance` | function | `lib.php:157` | yes |
| `presentation::legacy` | method | `classes/local/presentation.php:70` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | main flow | `tests/external_services_test.php:47` | passing |
| A display mode changes a saved presentation¦El modo de visualización cambia una presentación guardada | main flow, RN-006 | `tests/external_services_test.php:148` | passing |
| No automated test | A1 |  | not run |
