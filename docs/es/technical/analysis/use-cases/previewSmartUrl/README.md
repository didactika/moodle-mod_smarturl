---
id: ANA-UC-009
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Ver una Smart URL antes de guardarla — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/previewSmartUrl/README.md) | **Análisis** | [Diseño](../../../design/use-cases/previewSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/previewSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/previewSmartUrl/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/previewSmartUrl/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| PreviewSmartUrlView | frontera | El diálogo de vista previa. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| Presentation | entidad | Cómo se ve el recurso en la página del curso, dónde se abre y cómo se muestra. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| Translation | entidad | Título y descripción de un recurso en un idioma. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista muestra el aviso en lugar del recurso. |

## Colaboración

![Colaboración](./collaboration.svg)
