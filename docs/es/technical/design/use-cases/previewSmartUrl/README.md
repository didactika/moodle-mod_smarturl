---
id: DES-UC-009
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Ver una Smart URL antes de guardarla — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/previewSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/previewSmartUrl/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/previewSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/previewSmartUrl/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/previewSmartUrl/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `preview.php` | página | `preview.php:43` |
| `preview_draft::from_request` | método | `classes/local/preview_draft.php:47` |
| `url_resolver::preview_sample` | método | `classes/local/url/url_resolver.php:122` |
| `resource_target::describe` | método | `classes/local/url/resource_target.php:64` |
| `mod_smarturl/appearance_preview` | módulo AMD | `amd/src/appearance_preview.js:19` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `preview.php` | campos del borrador, `surface`, `language`, `courseid`, `cmid`, `sesskey` | página incrustada | sin capacidad; `sesskey` incorrecta |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_meta_type, smarturl_param_def | lectura |
