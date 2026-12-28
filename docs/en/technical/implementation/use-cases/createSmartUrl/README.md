---
id: IMP-UC-006
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Add a Smart URL — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/createSmartUrl/README.md) | [Design](../../../design/use-cases/createSmartUrl/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createSmartUrl/README.md#tests) |

Design: [README](../../../design/use-cases/createSmartUrl/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `mod_form::definition` | method | `mod_form.php:63` | yes |
| `mod_form::validation` | method | `mod_form.php:412` | yes |
| `mod_form::keep_submitted_rows` | method | `mod_form.php:378` | yes |
| `smarturl_add_instance` | function | `lib.php:78` | yes |
| `presentation::from_submission` | method | `classes/local/presentation.php:155` | yes |
| `activity_content::from_submission` | method | `classes/local/activity_content.php:75` | yes |
| `metadata_repository::replace_for_instance` | method | `classes/local/metadata/metadata_repository.php:34` | yes |
| `metadata_repository::validate_for_instance` | method | `classes/local/metadata/metadata_repository.php:57` | yes |
| `mod_smarturl/form_builders` | AMD module | `amd/src/form_builders.js:51` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Rows are added and removed and the preview shows the address¦Se añaden y quitan filas y la vista previa muestra la dirección | step 2 | `tests/behat/activity_form.feature:7` | passing |
| Presentation and translations are kept apart¦La presentación y las traducciones se guardan por separado | RN-006 | `tests/resource_experience_test.php:78` | passing |
| File type icon and launch behaviour¦Icono del tipo de archivo y forma de abrir | main flow | `tests/field_access_and_availability_test.php:75` | passing |
| A rejected value leaves nothing half saved¦Un valor rechazado no deja nada a medias | RN-010, A2 | `tests/metadata_manager_test.php:90` | passing |
| No automated test | A1 |  | not run |
