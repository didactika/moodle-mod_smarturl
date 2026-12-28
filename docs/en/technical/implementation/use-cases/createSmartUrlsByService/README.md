---
id: IMP-UC-028
status: draft
origin: code
sourceOfTruth: code
---

# UC-028 Create Smart URLs by web service — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createSmartUrlsByService/README.md) | [Analysis](../../../analysis/use-cases/createSmartUrlsByService/README.md) | [Design](../../../design/use-cases/createSmartUrlsByService/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createSmartUrlsByService/README.md#tests) |

Design: [README](../../../design/use-cases/createSmartUrlsByService/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `external\create_instances` | web service | `classes/external/create_instances.php:97` | yes |
| `metadata_repository::validate_for_instance` | method | `classes/local/metadata/metadata_repository.php:57` | yes |
| `smarturl_add_instance` | function | `lib.php:78` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | main flow | `tests/external_services_test.php:47` | passing |
| Availability tree¦Árbol de restricciones de acceso | main flow | `tests/field_access_and_availability_test.php:38` | passing |
| A refused metadata value creates no course module¦Un valor rechazado no crea ningún módulo de curso | RN-010 | `tests/external_services_test.php:177` | passing |
| No automated test | A1, A2 |  | not run |
