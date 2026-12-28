---
id: IMP-UC-022
status: draft
origin: code
sourceOfTruth: code
---

# UC-022 Delete a URL variable — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteVariable/README.md) | [Analysis](../../../analysis/use-cases/deleteVariable/README.md) | [Design](../../../design/use-cases/deleteVariable/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteVariable/README.md#tests) |

Design: [README](../../../design/use-cases/deleteVariable/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` | yes |
| `param_def_manager::delete` | method | `classes/local/metadata/param_def_manager.php:130` | yes |
| `external\delete_param_def` | web service | `classes/external/delete_param_def.php:51` | yes |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1 |  | not run |
