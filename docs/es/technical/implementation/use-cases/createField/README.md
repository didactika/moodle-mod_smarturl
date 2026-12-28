---
id: IMP-UC-017
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Añadir un campo de recurso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createField/README.md) | [Análisis](../../../analysis/use-cases/createField/README.md) | [Diseño](../../../design/use-cases/createField/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createField/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createField/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` | sí |
| `metadata_type_manager::save` | método | `classes/local/metadata/metadata_type_manager.php:58` | sí |
| `external\save_meta_type` | servicio web | `classes/external/save_meta_type.php:71` | sí |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| The dialog of a new field starts on General¦El diálogo de un campo nuevo empieza en General | paso 1 | `tests/behat/catalogue.feature:34` | pasa |
| The General category is listed once¦La categoría General aparece una sola vez | paso 1 | `tests/schema_item_form_test.php:51` | pasa |
| Many details and the life of a field¦Muchos datos y la vida de un campo | flujo principal | `tests/metadata_manager_test.php:36` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
