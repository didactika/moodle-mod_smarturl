---
id: DES-UC-016
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Eliminar una categoría — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteCategory/README.md) | [Análisis](../../../analysis/use-cases/deleteCategory/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteCategory/README.md) | [Pruebas](../../../implementation/use-cases/deleteCategory/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteCategory/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` |
| `category_manager::delete` | método | `classes/local/metadata/category_manager.php:112` |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl\form\schema_item` | `section`, `id`, `remove` y los campos | filas de las tres listas | sin capacidad; validación |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_meta_category | borrado |
| smarturl_meta_type | actualización |
