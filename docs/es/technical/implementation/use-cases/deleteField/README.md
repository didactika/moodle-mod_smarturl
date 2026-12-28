---
id: IMP-UC-019
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Eliminar un campo de recurso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteField/README.md) | [Análisis](../../../analysis/use-cases/deleteField/README.md) | [Diseño](../../../design/use-cases/deleteField/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteField/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteField/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` | sí |
| `metadata_type_manager::delete` | método | `classes/local/metadata/metadata_type_manager.php:121` | sí |
| `external\delete_meta_type` | servicio web | `classes/external/delete_meta_type.php:51` | sí |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Many details and the life of a field¦Muchos datos y la vida de un campo | flujo principal | `tests/metadata_manager_test.php:36` | pasa |
| Disabled category and archived field¦Categoría desactivada y campo archivado | RN-012 | `tests/resource_experience_test.php:95` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
