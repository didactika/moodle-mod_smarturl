---
id: IMP-UC-027
status: draft
origin: code
sourceOfTruth: code
---

# UC-027 Check how a link is built — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/resolveLink/README.md) | [Analysis](../../../analysis/use-cases/resolveLink/README.md) | [Design](../../../design/use-cases/resolveLink/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/resolveLink/README.md#tests) |

Design: [README](../../../design/use-cases/resolveLink/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `external\preview_url` | web service | `classes/external/preview_url.php:66` | yes |
| `url_resolver::preview` | method | `classes/local/url/url_resolver.php:52` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1 |  | not run |
