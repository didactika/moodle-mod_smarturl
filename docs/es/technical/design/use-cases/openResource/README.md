---
id: DES-UC-001
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Abrir un recurso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openResource/README.md) | [Análisis](../../../analysis/use-cases/openResource/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openResource/README.md) | [Pruebas](../../../implementation/use-cases/openResource/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openResource/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `view.php` | página | `view.php:60` |
| `presentation::for_instance` | método | `classes/local/presentation.php:57` |
| `viewer_data::target` | método | `classes/local/viewer_data.php:41` |
| `viewer_data::prepare` | método | `classes/local/viewer_data.php:62` |
| `url_resolver::resolve` | método | `classes/local/url/url_resolver.php:37` |
| `resource_target::describe` | método | `classes/local/url/resource_target.php:64` |
| `smarturl_view` | función | `lib.php:624` |
| `output\resource_page` | clase | `classes/output/resource_page.php:30` |
| `external\track_view` | servicio web | `classes/external/track_view.php:56` |
| `mod_smarturl/resource_view` | módulo AMD | `amd/src/resource_view.js:33` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `view.php` | `id` o `s`; `aux`, `forceview` | la página, o una redirección a `go.php` | sin capacidad; `deliveryretired`; `protectedmissing` |
| `mod_smarturl_track_view` | `cmid`, `fromviewer` | `cmid`, `tracked` | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_meta_value | lectura |
| logstore, course_modules_completion | escritura de Moodle |
