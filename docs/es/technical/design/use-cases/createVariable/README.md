---
id: DES-UC-020
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Añadir una variable de URL — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createVariable/README.md) | [Análisis](../../../analysis/use-cases/createVariable/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/createVariable/README.md) | [Pruebas](../../../implementation/use-cases/createVariable/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/createVariable/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` |
| `param_def_manager::save` | método | `classes/local/metadata/param_def_manager.php:50` |
| `external\save_param_def` | servicio web | `classes/external/save_param_def.php:65` |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl\form\schema_item` | `section`, `id`, `remove` y los campos | filas de las tres listas | sin capacidad; validación |
| `mod_smarturl_save_param_def` | `id=0`, `shortname`, `source_type`, `source_key`… | la variable | clave repetida; sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_param_def | creación |
