---
id: DES-UC-002
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Abrir un recurso en su sitio — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openDestination/README.md) | [Análisis](../../../analysis/use-cases/openDestination/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openDestination/README.md) | [Pruebas](../../../implementation/use-cases/openDestination/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openDestination/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `go.php` | página | `go.php:45` |
| `viewer_data::target` | método | `classes/local/viewer_data.php:41` |
| `url_resolver::resolve` | método | `classes/local/url/url_resolver.php:37` |
| `smarturl_view` | función | `lib.php:624` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `go.php` | `id`, `fromviewer` | redirección | sin capacidad; `deliveryretired` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_param_def | lectura |
| logstore | escritura de Moodle |
