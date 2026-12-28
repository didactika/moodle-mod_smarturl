---
id: IMP-UC-009
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Ver una Smart URL antes de guardarla — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/previewSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/previewSmartUrl/README.md) | [Diseño](../../../design/use-cases/previewSmartUrl/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/previewSmartUrl/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/previewSmartUrl/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `preview.php` | página | `preview.php:43` | sí |
| `preview_draft::from_request` | método | `classes/local/preview_draft.php:47` | sí |
| `url_resolver::preview_sample` | método | `classes/local/url/url_resolver.php:122` | sí |
| `resource_target::describe` | método | `classes/local/url/resource_target.php:64` | sí |
| `mod_smarturl/appearance_preview` | módulo AMD | `amd/src/appearance_preview.js:19` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| The preview draft keeps links with variables¦El borrador de la vista previa conserva los enlaces con variables | flujo principal, A1 | `tests/resource_experience_test.php:287` | pasa |
