---
id: IMP-UC-003
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Mostrar un recurso en la página del curso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/showResourceInCourse/README.md) | [Análisis](../../../analysis/use-cases/showResourceInCourse/README.md) | [Diseño](../../../design/use-cases/showResourceInCourse/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/showResourceInCourse/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/showResourceInCourse/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `smarturl_cm_info_view` | función | `lib.php:413` | sí |
| `viewer_data::target` | método | `classes/local/viewer_data.php:41` | sí |
| `viewer_data::player_markup` | método | `classes/local/viewer_data.php:197` | sí |
| `external\track_view` | servicio web | `classes/external/track_view.php:56` | sí |
| `mod_smarturl/course_preview` | módulo AMD | `amd/src/course_preview.js:16` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | flujo principal, A1 |  | sin ejecutar |
