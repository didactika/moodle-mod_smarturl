---
id: IMP-UC-026
status: draft
origin: code
sourceOfTruth: code
---

# UC-026 Leer lo que necesita un editor de recursos — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/readEditorContext/README.md) | [Análisis](../../../analysis/use-cases/readEditorContext/README.md) | [Diseño](../../../design/use-cases/readEditorContext/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/readEditorContext/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/readEditorContext/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `external\get_editor_context` | servicio web | `classes/external/get_editor_context.php:56` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Who reads the editor catalogue¦Quién lee el catálogo del editor | flujo principal | `tests/resource_experience_test.php:121` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
