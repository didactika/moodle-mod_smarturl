---
id: ANA-UC-001
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Abrir un recurso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openResource/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openResource/README.md) | [Implementación](../../../implementation/use-cases/openResource/README.md) | [Pruebas](../../../implementation/use-cases/openResource/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openResource/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenResourceView | frontera | La página del recurso. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| Presentation | entidad | Cómo se ve el recurso en la página del curso, dónde se abre y cómo se muestra. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |
| Translation | entidad | Título y descripción de un recurso en un idioma. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SmartUrlController` comprueba el acceso y no compone nada. |
| A2 | La vista redirige y se aplica `openDestination`. |
| A3 | `SmartUrlController` lanza `deliveryretired`. |

## Colaboración

![Colaboración](./collaboration.svg)
