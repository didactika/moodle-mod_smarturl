---
id: DES-UC-004
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Read the details of a resource on the course page — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openResourceDetails/README.md) | [Analysis](../../../analysis/use-cases/openResourceDetails/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openResourceDetails/README.md) | [Tests](../../../implementation/use-cases/openResourceDetails/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openResourceDetails/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `smarturl_cm_info_view` | function | `lib.php:413` |
| `metadata_repository::for_instance` | method | `classes/local/metadata/metadata_repository.php:103` |
| `mod_smarturl/resource_tools` | AMD module | `amd/src/resource_tools.js:15` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl\output\renderer::resource_tools` | `fields`, `description`, `placement` | button and dialog content | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_meta_value, smarturl_meta_type, smarturl_meta_category | read |
