---
id: DES-UC-030
status: draft
origin: code
sourceOfTruth: code
---

# UC-030 List the Smart URLs of courses — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/listSmartUrlsByService/README.md) | [Analysis](../../../analysis/use-cases/listSmartUrlsByService/README.md) | **Design** | [Implementation](../../../implementation/use-cases/listSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/listSmartUrlsByService/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/listSmartUrlsByService/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `external\get_instances` | web service | `classes/external/get_instances.php:58` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_get_instances` | `courseids[]`, `page`, `perpage`, `includedetails` | `items`, `total`, `page`, `perpage`, `hasmore` | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_meta_value | read |
