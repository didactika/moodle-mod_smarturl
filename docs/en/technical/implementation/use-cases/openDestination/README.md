---
id: IMP-UC-002
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Open a resource on its site — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openDestination/README.md) | [Analysis](../../../analysis/use-cases/openDestination/README.md) | [Design](../../../design/use-cases/openDestination/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openDestination/README.md#tests) |

Design: [README](../../../design/use-cases/openDestination/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `go.php` | page | `go.php:45` | yes |
| `viewer_data::target` | method | `classes/local/viewer_data.php:41` | yes |
| `url_resolver::resolve` | method | `classes/local/url/url_resolver.php:37` | yes |
| `smarturl_view` | function | `lib.php:624` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Variables, custom fields and fixed values in a link¦Variables, campos personalizados y valores fijos en un enlace | RN-002, RN-004 | `tests/url_resolver_test.php:35` | passing |
| An external link layout offers only the link¦La disposición de enlace externo solo ofrece el enlace | main flow | `tests/behat/resource_viewer.feature:30` | passing |
| No automated test | A1, A2 |  | not run |
