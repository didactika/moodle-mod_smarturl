---
id: DES-UC-029
status: draft
origin: code
sourceOfTruth: code
---

# UC-029 Save a batch of Smart URLs — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/saveSmartUrlBatch/README.md) | [Analysis](../../../analysis/use-cases/saveSmartUrlBatch/README.md) | **Design** | [Implementation](../../../implementation/use-cases/saveSmartUrlBatch/README.md) | [Tests](../../../implementation/use-cases/saveSmartUrlBatch/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/saveSmartUrlBatch/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `external\save_instances` | web service | `classes/external/save_instances.php:53` |
| `external\create_instances` | web service | `classes/external/create_instances.php:96` |
| `external\update_instances` | web service | `classes/external/update_instances.php:91` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_save_instances` | `items[]` (`reference`, `data`) | `reference`, `cmid`, `saved`, `error` | over 100 items |

## Data touched

| Table or entity | Operation |
| --- | --- |
| course_modules, smarturl | create, update |
