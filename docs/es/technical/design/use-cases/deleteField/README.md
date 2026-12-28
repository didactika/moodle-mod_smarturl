---
id: DES-UC-019
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Eliminar un campo de recurso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteField/README.md) | [Análisis](../../../analysis/use-cases/deleteField/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteField/README.md) | [Pruebas](../../../implementation/use-cases/deleteField/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteField/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` |
| `metadata_type_manager::delete` | método | `classes/local/metadata/metadata_type_manager.php:121` |
| `external\delete_meta_type` | servicio web | `classes/external/delete_meta_type.php:51` |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl\form\schema_item` | `section`, `id`, `remove` y los campos | filas de las tres listas | sin capacidad; validación |
| `mod_smarturl_delete_meta_type` | `id` | `deleted` | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_meta_type | borrado |
| smarturl_meta_value | actualización |
