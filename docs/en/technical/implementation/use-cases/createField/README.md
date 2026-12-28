---
id: IMP-UC-017
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Add a resource field — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createField/README.md) | [Analysis](../../../analysis/use-cases/createField/README.md) | [Design](../../../design/use-cases/createField/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createField/README.md#tests) |

Design: [README](../../../design/use-cases/createField/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` | yes |
| `metadata_type_manager::save` | method | `classes/local/metadata/metadata_type_manager.php:58` | yes |
| `external\save_meta_type` | web service | `classes/external/save_meta_type.php:71` | yes |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The dialog of a new field starts on General¦El diálogo de un campo nuevo empieza en General | step 1 | `tests/behat/catalogue.feature:34` | passing |
| The General category is listed once¦La categoría General aparece una sola vez | step 1 | `tests/schema_item_form_test.php:51` | passing |
| Many details and the life of a field¦Muchos datos y la vida de un campo | main flow | `tests/metadata_manager_test.php:36` | passing |
| No automated test | A1, A2 |  | not run |
