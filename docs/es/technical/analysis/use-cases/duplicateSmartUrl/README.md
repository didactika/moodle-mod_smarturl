---
id: ANA-UC-011
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Duplicar una Smart URL — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/duplicateSmartUrl/README.md) | **Análisis** | [Diseño](../../../design/use-cases/duplicateSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/duplicateSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/duplicateSmartUrl/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/duplicateSmartUrl/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DuplicateSmartUrlView | frontera | La página del curso. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| MetadataValueController | control | Lee y sustituye los datos de un recurso. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `MetadataValueController` lo inserta sin validarlo. |

## Colaboración

![Colaboración](./collaboration.svg)
