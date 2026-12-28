---
id: DES-UC-003
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Mostrar un recurso en la página del curso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/showResourceInCourse/README.md) | [Análisis](../../../analysis/use-cases/showResourceInCourse/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/showResourceInCourse/README.md) | [Pruebas](../../../implementation/use-cases/showResourceInCourse/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/showResourceInCourse/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `smarturl_cm_info_view` | función | `lib.php:413` |
| `viewer_data::target` | método | `classes/local/viewer_data.php:41` |
| `viewer_data::player_markup` | método | `classes/local/viewer_data.php:197` |
| `external\track_view` | servicio web | `classes/external/track_view.php:56` |
| `mod_smarturl/course_preview` | módulo AMD | `amd/src/course_preview.js:16` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_track_view` | `cmid`, `fromviewer=false` | `cmid`, `tracked` | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl | lectura |
| logstore, course_modules_completion | escritura de Moodle |
