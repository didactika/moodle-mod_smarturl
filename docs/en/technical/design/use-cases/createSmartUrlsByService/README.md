---
id: DES-UC-028
status: draft
origin: code
sourceOfTruth: code
---

# UC-028 Create Smart URLs by web service — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createSmartUrlsByService/README.md) | [Analysis](../../../analysis/use-cases/createSmartUrlsByService/README.md) | **Design** | [Implementation](../../../implementation/use-cases/createSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/createSmartUrlsByService/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/createSmartUrlsByService/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `external\create_instances` | web service | `classes/external/create_instances.php:97` |
| `metadata_repository::validate_for_instance` | method | `classes/local/metadata/metadata_repository.php:57` |
| `smarturl_add_instance` | function | `lib.php:78` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_create_instances` | `instances[]` | `cmid`, `smarturlid`, `idnumber`, `created` | no capability; invalid data |

## Data touched

| Table or entity | Operation |
| --- | --- |
| course_modules, smarturl, smarturl_meta_value | create |
