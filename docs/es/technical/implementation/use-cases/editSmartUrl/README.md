---
id: IMP-UC-007
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Cambiar una Smart URL — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/editSmartUrl/README.md) | [Diseño](../../../design/use-cases/editSmartUrl/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/editSmartUrl/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/editSmartUrl/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `mod_form::definition_after_data` | método | `mod_form.php:273` | sí |
| `mod_form::keep_submitted_rows` | método | `mod_form.php:378` | sí |
| `mod_form::validation` | método | `mod_form.php:412` | sí |
| `smarturl_update_instance` | función | `lib.php:157` | sí |
| `field_access::can_edit` | método | `classes/local/field_access.php:46` | sí |
| `presentation::from_submission` | método | `classes/local/presentation.php:155` | sí |
| `metadata_repository::replace_for_instance` | método | `classes/local/metadata/metadata_repository.php:34` | sí |
| `metadata_repository::validate_for_instance` | método | `classes/local/metadata/metadata_repository.php:57` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Editing follows the capabilities¦La edición sigue las capacidades | RN-005 | `tests/field_access_and_availability_test.php:52` | pasa |
| Presentation and translations are kept apart¦La presentación y las traducciones se guardan por separado | RN-006 | `tests/resource_experience_test.php:78` | pasa |
| Many details and the life of a field¦Muchos datos y la vida de un campo | RN-011 | `tests/metadata_manager_test.php:36` | pasa |
| A rejected value leaves nothing half saved¦Un valor rechazado no deja nada a medias | RN-010, A3 | `tests/metadata_manager_test.php:90` | pasa |
| The form reports a rejected value¦El formulario informa de un valor rechazado | A3 | `tests/metadata_manager_test.php:141` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
