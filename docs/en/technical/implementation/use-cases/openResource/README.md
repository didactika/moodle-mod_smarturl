---
id: IMP-UC-001
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Open a resource — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openResource/README.md) | [Analysis](../../../analysis/use-cases/openResource/README.md) | [Design](../../../design/use-cases/openResource/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openResource/README.md#tests) |

Design: [README](../../../design/use-cases/openResource/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `view.php` | page | `view.php:60` | yes |
| `presentation::for_instance` | method | `classes/local/presentation.php:57` | yes |
| `viewer_data::target` | method | `classes/local/viewer_data.php:41` | yes |
| `viewer_data::prepare` | method | `classes/local/viewer_data.php:62` | yes |
| `url_resolver::resolve` | method | `classes/local/url/url_resolver.php:37` | yes |
| `resource_target::describe` | method | `classes/local/url/resource_target.php:64` | yes |
| `smarturl_view` | function | `lib.php:620` | yes |
| `output\resource_page` | class | `classes/output/resource_page.php:30` | yes |
| `external\track_view` | web service | `classes/external/track_view.php:56` | yes |
| `mod_smarturl/resource_view` | AMD module | `amd/src/resource_view.js:33` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| An embedded document with its description¦Un documento incrustado con su descripción | main flow | `tests/behat/resource_view.feature:7` | passing |
| A cover loads the resource when launched¦Una portada carga el recurso al pulsarla | step 2 | `tests/behat/resource_viewer.feature:18` | passing |
| A dialog shows the resource¦Un diálogo muestra el recurso | step 2 | `tests/behat/resource_viewer.feature:25` | passing |
| An external link layout offers only the link¦La disposición de enlace externo solo ofrece el enlace | step 2 | `tests/behat/resource_viewer.feature:30` | passing |
| Kind of each address and YouTube formats¦Tipo de cada dirección y formatos de YouTube | RN-008 | `tests/resource_experience_test.php:46` | passing |
| Variables, custom fields and fixed values in a link¦Variables, campos personalizados y valores fijos en un enlace | RN-002 | `tests/url_resolver_test.php:35` | passing |
| The deferred player does not show the origin¦El reproductor diferido no muestra el origen | RN-017 | `tests/resource_experience_test.php:246` | passing |
| A frame lends the features of its player¦Un marco cede las funciones de su reproductor | RN-020 | `tests/resource_experience_test.php:264` | passing |
| A private copy uses a Moodle file address¦Una copia privada usa una dirección de archivo de Moodle | RN-013 | `tests/resource_experience_test.php:198` | passing |
| No automated test | A1, A2, A3 |  | not run |
