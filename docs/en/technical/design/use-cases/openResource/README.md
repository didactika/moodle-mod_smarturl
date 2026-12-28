---
id: DES-UC-001
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Open a resource — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openResource/README.md) | [Analysis](../../../analysis/use-cases/openResource/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openResource/README.md) | [Tests](../../../implementation/use-cases/openResource/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openResource/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `view.php` | page | `view.php:60` |
| `presentation::for_instance` | method | `classes/local/presentation.php:57` |
| `viewer_data::target` | method | `classes/local/viewer_data.php:41` |
| `viewer_data::prepare` | method | `classes/local/viewer_data.php:62` |
| `url_resolver::resolve` | method | `classes/local/url/url_resolver.php:37` |
| `resource_target::describe` | method | `classes/local/url/resource_target.php:64` |
| `smarturl_view` | function | `lib.php:624` |
| `output\resource_page` | class | `classes/output/resource_page.php:30` |
| `external\track_view` | web service | `classes/external/track_view.php:56` |
| `mod_smarturl/resource_view` | AMD module | `amd/src/resource_view.js:33` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `view.php` | `id` or `s`; `aux`, `forceview` | the page, or a redirect to `go.php` | no capability; `deliveryretired`; `protectedmissing` |
| `mod_smarturl_track_view` | `cmid`, `fromviewer` | `cmid`, `tracked` | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_meta_value | read |
| logstore, course_modules_completion | write by Moodle |
