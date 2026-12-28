---
id: DES-UC-008
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Delete a Smart URL — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/deleteSmartUrl/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteSmartUrl/README.md) | [Tests](../../../implementation/use-cases/deleteSmartUrl/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteSmartUrl/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `smarturl_delete_instance` | function | `lib.php:265` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `smarturl_delete_instance(id)` | instance id | `bool` | `false` when it does not exist |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_meta_value | delete |
