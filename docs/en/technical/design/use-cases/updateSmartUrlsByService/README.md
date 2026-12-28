---
id: DES-UC-031
status: draft
origin: code
sourceOfTruth: code
---

# UC-031 Update Smart URLs by web service — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/updateSmartUrlsByService/README.md) | [Analysis](../../../analysis/use-cases/updateSmartUrlsByService/README.md) | **Design** | [Implementation](../../../implementation/use-cases/updateSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/updateSmartUrlsByService/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/updateSmartUrlsByService/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `external\update_instances` | web service | `classes/external/update_instances.php:92` |
| `smarturl_update_instance` | function | `lib.php:157` |
| `presentation::legacy` | method | `classes/local/presentation.php:70` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_update_instances` | `instances[]` (`cmid` and any field | `cmid`, `smarturlid`, `updated` | no capability; not found |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, course_modules, smarturl_meta_value | update |
