---
id: IMP-UC-013
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Look through the catalogue of the site — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openCatalogue/README.md) | [Analysis](../../../analysis/use-cases/openCatalogue/README.md) | [Design](../../../design/use-cases/openCatalogue/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openCatalogue/README.md#tests) |

Design: [README](../../../design/use-cases/openCatalogue/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `admin.php` | page | `admin.php:29` | yes |
| `schema_catalogue::props` | method | `classes/local/metadata/schema_catalogue.php:143` | yes |
| `external\list_meta_types` | web service | `classes/external/list_meta_types.php:56` | yes |
| `external\list_param_defs` | web service | `classes/external/list_param_defs.php:56` | yes |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Search and status filters of the fields¦Búsqueda y filtros de estado de los campos | step 2 | `tests/behat/catalogue.feature:22` | passing |
| No automated test | A1, A2 |  | not run |
