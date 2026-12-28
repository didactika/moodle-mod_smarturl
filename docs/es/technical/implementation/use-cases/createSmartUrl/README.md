---
id: IMP-UC-006
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Añadir una Smart URL — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/createSmartUrl/README.md) | [Diseño](../../../design/use-cases/createSmartUrl/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createSmartUrl/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createSmartUrl/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `mod_form::definition` | método | `mod_form.php:63` | sí |
| `mod_form::validation` | método | `mod_form.php:412` | sí |
| `mod_form::keep_submitted_rows` | método | `mod_form.php:378` | sí |
| `smarturl_add_instance` | función | `lib.php:78` | sí |
| `presentation::from_submission` | método | `classes/local/presentation.php:155` | sí |
| `activity_content::from_submission` | método | `classes/local/activity_content.php:75` | sí |
| `metadata_repository::replace_for_instance` | método | `classes/local/metadata/metadata_repository.php:34` | sí |
| `metadata_repository::validate_for_instance` | método | `classes/local/metadata/metadata_repository.php:57` | sí |
| `mod_smarturl/form_builders` | módulo AMD | `amd/src/form_builders.js:51` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Rows are added and removed and the preview shows the address¦Se añaden y quitan filas y la vista previa muestra la dirección | paso 2 | `tests/behat/activity_form.feature:7` | pasa |
| Presentation and translations are kept apart¦La presentación y las traducciones se guardan por separado | RN-006 | `tests/resource_experience_test.php:78` | pasa |
| File type icon and launch behaviour¦Icono del tipo de archivo y forma de abrir | flujo principal | `tests/field_access_and_availability_test.php:75` | pasa |
| A rejected value leaves nothing half saved¦Un valor rechazado no deja nada a medias | RN-010, A2 | `tests/metadata_manager_test.php:90` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
