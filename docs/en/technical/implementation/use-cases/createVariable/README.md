---
id: IMP-UC-020
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Add a URL variable — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createVariable/README.md) | [Analysis](../../../analysis/use-cases/createVariable/README.md) | [Design](../../../design/use-cases/createVariable/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createVariable/README.md#tests) |

Design: [README](../../../design/use-cases/createVariable/README.md)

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
| Variables, custom fields and fixed values in a link¦Variables, campos personalizados y valores fijos en un enlace | main flow | `tests/url_resolver_test.php:35` | passing |
| No automated test | A1, A2 |  | not run |
