---
id: IMP-UC-004
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Leer los datos de un recurso en la página del curso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openResourceDetails/README.md) | [Análisis](../../../analysis/use-cases/openResourceDetails/README.md) | [Diseño](../../../design/use-cases/openResourceDetails/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openResourceDetails/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openResourceDetails/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `smarturl_cm_info_view` | función | `lib.php:417` | sí |
| `metadata_repository::for_instance` | método | `classes/local/metadata/metadata_repository.php:131` | sí |
| `mod_smarturl/resource_tools` | módulo AMD | `amd/src/resource_tools.js:15` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| A card opens its information in a dialog¦Una tarjeta abre su información en un diálogo | flujo principal | `tests/behat/course_presentation.feature:29` | pasa |
| Extra badges open in a dialog¦Las insignias sobrantes se abren en un diálogo | flujo principal | `tests/course_presentation_test.php:134` | pasa |
| A link shows its description and badges¦Un enlace muestra su descripción y sus insignias | RN-009 | `tests/course_presentation_test.php:78` | pasa |
| A link in the course page¦Un enlace en la página del curso | RN-009 | `tests/behat/course_presentation.feature:22` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
