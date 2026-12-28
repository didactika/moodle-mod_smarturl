---
id: IMP-UC-034
status: draft
origin: code
sourceOfTruth: code
---

# UC-034 Search the details of a resource — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/searchResourceDetails/README.md) | [Analysis](../../../analysis/use-cases/searchResourceDetails/README.md) | [Design](../../../design/use-cases/searchResourceDetails/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/searchResourceDetails/README.md#tests) |

Design: [README](../../../design/use-cases/searchResourceDetails/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `external\get_metadata` | web service | `classes/external/get_metadata.php:60` | yes |
| `metadata_repository::for_instance` | method | `classes/local/metadata/metadata_repository.php:131` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | main flow | `tests/external_services_test.php:47` | passing |
| No automated test | A1 |  | not run |
