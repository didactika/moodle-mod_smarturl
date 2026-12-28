---
id: IMP-UC-019
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Delete a resource field — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteField/README.md) | [Analysis](../../../analysis/use-cases/deleteField/README.md) | [Design](../../../design/use-cases/deleteField/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteField/README.md#tests) |

Design: [README](../../../design/use-cases/deleteField/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` | yes |
| `metadata_type_manager::delete` | method | `classes/local/metadata/metadata_type_manager.php:121` | yes |
| `external\delete_meta_type` | web service | `classes/external/delete_meta_type.php:51` | yes |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Many details and the life of a field¦Muchos datos y la vida de un campo | main flow | `tests/metadata_manager_test.php:36` | passing |
| Disabled category and archived field¦Categoría desactivada y campo archivado | RN-012 | `tests/resource_experience_test.php:93` | passing |
| No automated test | A1, A2 |  | not run |
