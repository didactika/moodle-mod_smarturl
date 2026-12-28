---
id: DES-UC-014
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Add a category — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createCategory/README.md) | [Analysis](../../../analysis/use-cases/createCategory/README.md) | **Design** | [Implementation](../../../implementation/use-cases/createCategory/README.md) | [Tests](../../../implementation/use-cases/createCategory/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/createCategory/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` |
| `category_manager::save` | method | `classes/local/metadata/category_manager.php:81` |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl\form\schema_item` | `section`, `id`, `remove` and the fields | rows of the three lists | no capability; validation |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_meta_category | create |
