---
id: DES-UC-034
status: draft
origin: code
sourceOfTruth: code
---

# UC-034 Search the details of a resource — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/searchResourceDetails/README.md) | [Analysis](../../../analysis/use-cases/searchResourceDetails/README.md) | **Design** | [Implementation](../../../implementation/use-cases/searchResourceDetails/README.md) | [Tests](../../../implementation/use-cases/searchResourceDetails/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/searchResourceDetails/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `external\get_metadata` | web service | `classes/external/get_metadata.php:60` |
| `metadata_repository::for_instance` | method | `classes/local/metadata/metadata_repository.php:103` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_get_metadata` | `cmid`, `query`, `group`, `page`, `perpage` | `items`, `groups`, `total`, `hasmore` | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_meta_value | read |
