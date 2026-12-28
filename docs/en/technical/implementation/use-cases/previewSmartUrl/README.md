---
id: IMP-UC-009
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Preview a Smart URL before saving — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/previewSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/previewSmartUrl/README.md) | [Design](../../../design/use-cases/previewSmartUrl/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/previewSmartUrl/README.md#tests) |

Design: [README](../../../design/use-cases/previewSmartUrl/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `preview.php` | page | `preview.php:43` | yes |
| `preview_draft::from_request` | method | `classes/local/preview_draft.php:47` | yes |
| `url_resolver::preview_sample` | method | `classes/local/url/url_resolver.php:122` | yes |
| `resource_target::describe` | method | `classes/local/url/resource_target.php:64` | yes |
| `mod_smarturl/appearance_preview` | AMD module | `amd/src/appearance_preview.js:19` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The preview draft keeps links with variables¦El borrador de la vista previa conserva los enlaces con variables | main flow, A1 | `tests/resource_experience_test.php:287` | passing |
