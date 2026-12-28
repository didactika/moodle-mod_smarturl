---
id: DES-UC-027
status: draft
origin: code
sourceOfTruth: code
---

# UC-027 Check how a link is built — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/resolveLink/README.md) | [Analysis](../../../analysis/use-cases/resolveLink/README.md) | **Design** | [Implementation](../../../implementation/use-cases/resolveLink/README.md) | [Tests](../../../implementation/use-cases/resolveLink/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/resolveLink/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `external\preview_url` | web service | `classes/external/preview_url.php:66` |
| `url_resolver::preview` | method | `classes/local/url/url_resolver.php:52` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_preview_url` | `template`, `courseid`, `bindings[]` | `resolved` | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl_param_def | read |
