---
id: IMP-UC-010
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Choose the link from a catalogue — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/chooseCatalogueResource/README.md) | [Analysis](../../../analysis/use-cases/chooseCatalogueResource/README.md) | [Design](../../../design/use-cases/chooseCatalogueResource/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/chooseCatalogueResource/README.md#tests) |

Design: [README](../../../design/use-cases/chooseCatalogueResource/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `mod_form::add_catalogue_picker` | method | `mod_form.php:348` | yes |
| `external\get_catalogue_resources` | web service | `classes/external/get_catalogue_resources.php:55` | yes |
| `catalogue::resources` | method | `classes/local/catalogue/catalogue.php:54` | yes |
| `local\catalogue\source` | interface | `classes/local/catalogue/source.php:26` | yes |
| `mod_smarturl/catalogue_picker` | AMD module | `amd/src/catalogue_picker.js:104` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Only who may write the link reads a catalogue¦Solo quien puede escribir el enlace lee un catálogo | RN-005 | `tests/external/get_catalogue_resources_test.php:40` | passing |
| A catalogue that is not enabled is refused¦Se rechaza un catálogo que no está activado | RN-019 | `tests/external/get_catalogue_resources_test.php:52` | passing |
| An activity of another course is refused¦Se rechaza una actividad de otro curso | RN-005 | `tests/external/get_catalogue_resources_test.php:64` | passing |
| No automated test | A1, A2 |  | not run |
