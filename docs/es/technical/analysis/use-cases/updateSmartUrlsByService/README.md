---
id: ANA-UC-031
status: draft
origin: code
sourceOfTruth: code
---

# UC-031 Actualizar Smart URL por servicio web — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/updateSmartUrlsByService/README.md) | **Análisis** | [Diseño](../../../design/use-cases/updateSmartUrlsByService/README.md) | [Implementación](../../../implementation/use-cases/updateSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/updateSmartUrlsByService/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/updateSmartUrlsByService/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| UpdateSmartUrlsByServiceApi | frontera | El servicio web. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| MetadataValueController | control | Lee y sustituye los datos de un recurso. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SmartUrlController` lanza el error. |

## Colaboración

![Colaboración](./collaboration.svg)
