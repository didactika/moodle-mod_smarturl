---
id: ANA-UC-008
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Eliminar una Smart URL — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteSmartUrl/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/deleteSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/deleteSmartUrl/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteSmartUrl/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DeleteSmartUrlView | frontera | La página del curso. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista no envía nada. |

## Colaboración

![Colaboración](./collaboration.svg)
