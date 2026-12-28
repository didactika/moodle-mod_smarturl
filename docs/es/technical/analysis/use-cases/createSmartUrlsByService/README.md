---
id: ANA-UC-028
status: draft
origin: code
sourceOfTruth: code
---

# UC-028 Crear Smart URL por servicio web — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createSmartUrlsByService/README.md) | **Análisis** | [Diseño](../../../design/use-cases/createSmartUrlsByService/README.md) | [Implementación](../../../implementation/use-cases/createSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/createSmartUrlsByService/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/createSmartUrlsByService/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CreateSmartUrlsByServiceApi | frontera | El servicio web. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| MetadataValueController | control | Lee y sustituye los datos de un recurso. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SmartUrlController` devuelve la existente. |
| A2 | `SmartUrlController` lo rechaza. |

## Colaboración

![Colaboración](./collaboration.svg)
