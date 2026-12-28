---
id: DES-UC-002
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Open a resource on its site — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openDestination/README.md) | [Analysis](../../../analysis/use-cases/openDestination/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openDestination/README.md) | [Tests](../../../implementation/use-cases/openDestination/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openDestination/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `go.php` | page | `go.php:45` |
| `viewer_data::target` | method | `classes/local/viewer_data.php:41` |
| `url_resolver::resolve` | method | `classes/local/url/url_resolver.php:37` |
| `smarturl_view` | function | `lib.php:620` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `go.php` | `id`, `fromviewer` | redirect | no capability; `deliveryretired` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_param_def | read |
| logstore | write by Moodle |
