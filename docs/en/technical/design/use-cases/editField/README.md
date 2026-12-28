---
id: DES-UC-018
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Change a resource field — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editField/README.md) | [Analysis](../../../analysis/use-cases/editField/README.md) | **Design** | [Implementation](../../../implementation/use-cases/editField/README.md) | [Tests](../../../implementation/use-cases/editField/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/editField/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` |
| `metadata_type_manager::save` | method | `classes/local/metadata/metadata_type_manager.php:58` |
| `external\save_meta_type` | web service | `classes/external/save_meta_type.php:71` |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl\form\schema_item` | `section`, `id`, `remove` and the fields | rows of the three lists | no capability; validation |
| `mod_smarturl_save_meta_type` | `id`, … | the field | duplicate key; no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_meta_type | update |
