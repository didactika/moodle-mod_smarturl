---
id: IMP-UC-037
status: draft
origin: code
sourceOfTruth: code
---

# UC-037 Add a resource catalogue — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addCatalogue/README.md) | [Analysis](../../../analysis/use-cases/addCatalogue/README.md) | [Design](../../../design/use-cases/addCatalogue/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/addCatalogue/README.md#tests) |

Design: [README](../../../design/use-cases/addCatalogue/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `local\catalogue\source` | interface | `classes/local/catalogue/source.php:26` | yes |
| `catalogue::resources` | method | `classes/local/catalogue/catalogue.php:54` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A catalogue that is not enabled is refused¦Se rechaza un catálogo que no está activado | RN-019 | `tests/external/get_catalogue_resources_test.php:52` | passing |
| No automated test | A1 |  | not run |
