---
id: DES-UC-013
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Look through the catalogue of the site — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openCatalogue/README.md) | [Analysis](../../../analysis/use-cases/openCatalogue/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openCatalogue/README.md) | [Tests](../../../implementation/use-cases/openCatalogue/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openCatalogue/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `admin.php` | page | `admin.php:29` |
| `schema_catalogue::props` | method | `classes/local/metadata/schema_catalogue.php:143` |
| `external\list_meta_types` | web service | `classes/external/list_meta_types.php:56` |
| `external\list_param_defs` | web service | `classes/external/list_param_defs.php:56` |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `admin.php` | `tab` | page | not an administrator |
| `mod_smarturl_list_meta_types, mod_smarturl_list_param_defs` | `enabledonly`, `page`, `perpage` | `items`, `total`, `hasmore` | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_meta_category, smarturl_meta_type, smarturl_param_def | read |
