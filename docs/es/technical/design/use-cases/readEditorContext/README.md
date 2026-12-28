---
id: DES-UC-026
status: draft
origin: code
sourceOfTruth: code
---

# UC-026 Leer lo que necesita un editor de recursos — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/readEditorContext/README.md) | [Análisis](../../../analysis/use-cases/readEditorContext/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/readEditorContext/README.md) | [Pruebas](../../../implementation/use-cases/readEditorContext/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/readEditorContext/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `external\get_editor_context` | servicio web | `classes/external/get_editor_context.php:56` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_get_editor_context` | `courseid`, `cmid` | `catalogue` (JSON) | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_meta_*, smarturl_param_def | lectura |
