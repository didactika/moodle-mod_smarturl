---
id: ANA-UC-029
status: draft
origin: code
sourceOfTruth: code
---

# UC-029 Guardar un lote de Smart URL — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/saveSmartUrlBatch/README.md) | **Análisis** | [Diseño](../../../design/use-cases/saveSmartUrlBatch/README.md) | [Implementación](../../../implementation/use-cases/saveSmartUrlBatch/README.md) | [Pruebas](../../../implementation/use-cases/saveSmartUrlBatch/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/saveSmartUrlBatch/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| SaveSmartUrlBatchApi | frontera | El servicio web. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SmartUrlController` rechaza el lote. |
| A2 | `SmartUrlController` deshace ese elemento. |

## Colaboración

![Colaboración](./collaboration.svg)
