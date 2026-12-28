---
id: IMP-UC-033
status: draft
origin: code
sourceOfTruth: code
---

# UC-033 Set the details of a resource — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/setResourceDetails/README.md) | [Analysis](../../../analysis/use-cases/setResourceDetails/README.md) | [Design](../../../design/use-cases/setResourceDetails/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/setResourceDetails/README.md#tests) |

Design: [README](../../../design/use-cases/setResourceDetails/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `external\set_metadata` | web service | `classes/external/set_metadata.php:59` | yes |
| `metadata_repository::replace_for_instance` | method | `classes/local/metadata/metadata_repository.php:34` | yes |
| `metadata_repository::prepare` | method | `classes/local/metadata/metadata_repository.php:69` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | main flow | `tests/external_services_test.php:47` | passing |
| Many details and the life of a field¦Muchos datos y la vida de un campo | RN-011 | `tests/metadata_manager_test.php:36` | passing |
| A rejected value leaves nothing half saved¦Un valor rechazado no deja nada a medias | RN-010 | `tests/metadata_manager_test.php:90` | passing |
| No automated test | A1, A2 |  | not run |
