---
id: DES-UC-033
status: draft
origin: code
sourceOfTruth: code
---

# UC-033 Set the details of a resource — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/setResourceDetails/README.md) | [Analysis](../../../analysis/use-cases/setResourceDetails/README.md) | **Design** | [Implementation](../../../implementation/use-cases/setResourceDetails/README.md) | [Tests](../../../implementation/use-cases/setResourceDetails/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/setResourceDetails/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `external\set_metadata` | web service | `classes/external/set_metadata.php:59` |
| `metadata_repository::replace_for_instance` | method | `classes/local/metadata/metadata_repository.php:34` |
| `metadata_repository::prepare` | method | `classes/local/metadata/metadata_repository.php:69` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_set_metadata` | `cmid`, `entries[]`, `mode` | `cmid`, `count` | no capability; invalid value |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_meta_value | create, delete |
