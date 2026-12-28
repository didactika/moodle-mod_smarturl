---
id: DES-UC-036
status: draft
origin: code
sourceOfTruth: code
---

# UC-036 Add a type of resource field — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addFieldType/README.md) | [Analysis](../../../analysis/use-cases/addFieldType/README.md) | **Design** | [Implementation](../../../implementation/use-cases/addFieldType/README.md) | [Tests](../../../implementation/use-cases/addFieldType/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/addFieldType/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `local\metadata\field_type` | interface | `classes/local/metadata/field_type.php:26` |
| `field_types::extensions` | method | `classes/local/metadata/field_types.php:35` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `\smarturlmeta_<name>\field_type::key(), label(), normalise(string): string` | key `^[A-Z][A-Z0-9_]{1,23}$` | normalised value | exception on a bad value |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_meta_type, smarturl_meta_value | read, write |
