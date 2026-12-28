---
id: DES-UC-032
status: draft
origin: code
sourceOfTruth: code
---

# UC-032 Eliminar Smart URL por servicio web — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteSmartUrlsByService/README.md) | [Análisis](../../../analysis/use-cases/deleteSmartUrlsByService/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/deleteSmartUrlsByService/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteSmartUrlsByService/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `external\delete_instances` | servicio web | `classes/external/delete_instances.php:52` |
| `course_module_actions::delete` | método | `classes/local/compat/course_module_actions.php:34` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_delete_instances` | `cmids[]` | `cmid`, `deleted` | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| course_modules, smarturl, smarturl_meta_value | borrado |
