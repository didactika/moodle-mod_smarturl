---
id: DES-UC-023
status: draft
origin: code
sourceOfTruth: code
---

# UC-023 Set the display defaults — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/setDisplayDefaults/README.md) | [Analysis](../../../analysis/use-cases/setDisplayDefaults/README.md) | **Design** | [Implementation](../../../implementation/use-cases/setDisplayDefaults/README.md) | [Tests](../../../implementation/use-cases/setDisplayDefaults/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/setDisplayDefaults/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `settings.php` | page | `settings.php:49` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `settings.php` | `default*`, `usemimeicons`, `defaultpopup*` | saved settings | no permission |

## Data touched

| Table or entity | Operation |
| --- | --- |
| config_plugins | update |
