---
id: DES-UC-039
status: draft
origin: code
sourceOfTruth: code
---

# UC-039 Offer the appearance fields in another form — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/reuseAppearance/README.md) | [Analysis](../../../analysis/use-cases/reuseAppearance/README.md) | **Design** | [Implementation](../../../implementation/use-cases/reuseAppearance/README.md) | [Tests](../../../implementation/use-cases/reuseAppearance/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/reuseAppearance/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `local\appearance_fields` | class | `classes/local/appearance_fields.php:35` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `appearance_fields::add, field_names, poster_draft, save_poster` | form, instance, context | fields, names, draft id | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| files: poster | write |
