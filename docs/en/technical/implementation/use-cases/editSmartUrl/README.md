---
id: IMP-UC-007
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Change a Smart URL — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/editSmartUrl/README.md) | [Design](../../../design/use-cases/editSmartUrl/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/editSmartUrl/README.md#tests) |

Design: [README](../../../design/use-cases/editSmartUrl/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `mod_form::definition_after_data` | method | `mod_form.php:273` | yes |
| `mod_form::keep_submitted_rows` | method | `mod_form.php:378` | yes |
| `mod_form::validation` | method | `mod_form.php:412` | yes |
| `smarturl_update_instance` | function | `lib.php:157` | yes |
| `field_access::can_edit` | method | `classes/local/field_access.php:46` | yes |
| `presentation::from_submission` | method | `classes/local/presentation.php:155` | yes |
| `metadata_repository::replace_for_instance` | method | `classes/local/metadata/metadata_repository.php:34` | yes |
| `metadata_repository::validate_for_instance` | method | `classes/local/metadata/metadata_repository.php:57` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Editing follows the capabilities¦La edición sigue las capacidades | RN-005 | `tests/field_access_and_availability_test.php:52` | passing |
| Presentation and translations are kept apart¦La presentación y las traducciones se guardan por separado | RN-006 | `tests/resource_experience_test.php:78` | passing |
| Many details and the life of a field¦Muchos datos y la vida de un campo | RN-011 | `tests/metadata_manager_test.php:36` | passing |
| A rejected value leaves nothing half saved¦Un valor rechazado no deja nada a medias | RN-010, A3 | `tests/metadata_manager_test.php:90` | passing |
| The form reports a rejected value¦El formulario informa de un valor rechazado | A3 | `tests/metadata_manager_test.php:141` | passing |
| No automated test | A1, A2 |  | not run |
