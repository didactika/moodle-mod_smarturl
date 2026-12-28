---
id: DES-UC-005
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 See the Smart URLs of a course — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openSmartUrls/README.md) | [Analysis](../../../analysis/use-cases/openSmartUrls/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openSmartUrls/README.md) | [Tests](../../../implementation/use-cases/openSmartUrls/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openSmartUrls/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `index.php` | page | `index.php:34` |
| `presentation::for_instance` | method | `classes/local/presentation.php:57` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `index.php` | `id` (course) | table | no course access |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl | read |
