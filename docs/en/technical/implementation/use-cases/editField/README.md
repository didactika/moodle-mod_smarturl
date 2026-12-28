---
id: IMP-UC-018
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Change a resource field — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editField/README.md) | [Analysis](../../../analysis/use-cases/editField/README.md) | [Design](../../../design/use-cases/editField/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/editField/README.md#tests) |

Design: [README](../../../design/use-cases/editField/README.md)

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
| Many details and the life of a field¦Muchos datos y la vida de un campo | main flow | `tests/metadata_manager_test.php:36` | passing |
| Disabled category and archived field¦Categoría desactivada y campo archivado | RN-011 | `tests/resource_experience_test.php:93` | passing |
| No automated test | A1, A2 |  | not run |
