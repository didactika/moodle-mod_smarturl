---
id: DES-UC-021
status: draft
origin: code
sourceOfTruth: code
---

# UC-021 Change a URL variable — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editVariable/README.md) | [Analysis](../../../analysis/use-cases/editVariable/README.md) | **Design** | [Implementation](../../../implementation/use-cases/editVariable/README.md) | [Tests](../../../implementation/use-cases/editVariable/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/editVariable/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` |
| `param_def_manager::save` | method | `classes/local/metadata/param_def_manager.php:50` |
| `external\save_param_def` | web service | `classes/external/save_param_def.php:65` |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl\form\schema_item` | `section`, `id`, `remove` and the fields | rows of the three lists | no capability; validation |
| `mod_smarturl_save_param_def` | `id`, … | the variable | duplicate key; no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_param_def | update |
