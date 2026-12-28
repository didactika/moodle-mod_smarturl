---
id: IMP-UC-024
status: draft
origin: code
sourceOfTruth: code
---

# UC-024 Enable or disable an extension — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeExtensionStatus/README.md) | [Analysis](../../../analysis/use-cases/changeExtensionStatus/README.md) | [Design](../../../design/use-cases/changeExtensionStatus/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/changeExtensionStatus/README.md#tests) |

Design: [README](../../../design/use-cases/changeExtensionStatus/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `plugins.php` | page | `plugins.php:45` | yes |
| `subplugins::register_settings` | method | `classes/local/subplugins.php:56` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1 |  | not run |
