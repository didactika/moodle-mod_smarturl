---
id: DES-UC-009
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Preview a Smart URL before saving — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/previewSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/previewSmartUrl/README.md) | **Design** | [Implementation](../../../implementation/use-cases/previewSmartUrl/README.md) | [Tests](../../../implementation/use-cases/previewSmartUrl/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/previewSmartUrl/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `preview.php` | page | `preview.php:43` |
| `preview_draft::from_request` | method | `classes/local/preview_draft.php:47` |
| `url_resolver::preview_sample` | method | `classes/local/url/url_resolver.php:122` |
| `resource_target::describe` | method | `classes/local/url/resource_target.php:64` |
| `mod_smarturl/appearance_preview` | AMD module | `amd/src/appearance_preview.js:19` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `preview.php` | draft fields, `surface`, `language`, `courseid`, `cmid`, `sesskey` | embedded page | no capability; bad `sesskey` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_meta_type, smarturl_param_def | read |
