---
id: DES-UC-019
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Delete a resource field — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteField/README.md) | [Analysis](../../../analysis/use-cases/deleteField/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteField/README.md) | [Tests](../../../implementation/use-cases/deleteField/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteField/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` |
| `metadata_type_manager::delete` | method | `classes/local/metadata/metadata_type_manager.php:121` |
| `external\delete_meta_type` | web service | `classes/external/delete_meta_type.php:51` |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl\form\schema_item` | `section`, `id`, `remove` and the fields | rows of the three lists | no capability; validation |
| `mod_smarturl_delete_meta_type` | `id` | `deleted` | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_meta_type | delete |
| smarturl_meta_value | update |
