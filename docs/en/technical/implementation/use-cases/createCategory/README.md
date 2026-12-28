---
id: IMP-UC-014
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Add a category — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createCategory/README.md) | [Analysis](../../../analysis/use-cases/createCategory/README.md) | [Design](../../../design/use-cases/createCategory/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createCategory/README.md#tests) |

Design: [README](../../../design/use-cases/createCategory/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` | yes |
| `category_manager::save` | method | `classes/local/metadata/category_manager.php:81` | yes |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A category is added and deleted¦Se añade y se elimina una categoría | main flow | `tests/behat/catalogue.feature:10` | passing |
| No automated test | A1, A2 |  | not run |
