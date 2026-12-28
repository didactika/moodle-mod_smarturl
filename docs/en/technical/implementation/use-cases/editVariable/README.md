---
id: IMP-UC-021
status: draft
origin: code
sourceOfTruth: code
---

# UC-021 Change a URL variable — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editVariable/README.md) | [Analysis](../../../analysis/use-cases/editVariable/README.md) | [Design](../../../design/use-cases/editVariable/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/editVariable/README.md#tests) |

Design: [README](../../../design/use-cases/editVariable/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` | yes |
| `param_def_manager::save` | method | `classes/local/metadata/param_def_manager.php:50` | yes |
| `external\save_param_def` | web service | `classes/external/save_param_def.php:65` | yes |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1, A2 |  | not run |
