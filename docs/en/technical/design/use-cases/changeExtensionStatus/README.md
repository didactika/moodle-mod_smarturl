---
id: DES-UC-024
status: draft
origin: code
sourceOfTruth: code
---

# UC-024 Enable or disable an extension — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeExtensionStatus/README.md) | [Analysis](../../../analysis/use-cases/changeExtensionStatus/README.md) | **Design** | [Implementation](../../../implementation/use-cases/changeExtensionStatus/README.md) | [Tests](../../../implementation/use-cases/changeExtensionStatus/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/changeExtensionStatus/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `plugins.php` | page | `plugins.php:45` |
| `subplugins::register_settings` | method | `classes/local/subplugins.php:56` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `plugins.php` | `component`, `enabled`, `sesskey` | redirect | `invalidplugin` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| config_plugins, config_log | update |
