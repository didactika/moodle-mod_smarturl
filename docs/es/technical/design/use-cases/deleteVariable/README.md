---
id: DES-UC-022
status: draft
origin: code
sourceOfTruth: code
---

# UC-022 Eliminar una variable de URL — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteVariable/README.md) | [Análisis](../../../analysis/use-cases/deleteVariable/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteVariable/README.md) | [Pruebas](../../../implementation/use-cases/deleteVariable/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteVariable/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` |
| `param_def_manager::delete` | método | `classes/local/metadata/param_def_manager.php:130` |
| `external\delete_param_def` | servicio web | `classes/external/delete_param_def.php:51` |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl\form\schema_item` | `section`, `id`, `remove` y los campos | filas de las tres listas | sin capacidad; validación |
| `mod_smarturl_delete_param_def` | `id` | `deleted` | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_param_def | borrado |
