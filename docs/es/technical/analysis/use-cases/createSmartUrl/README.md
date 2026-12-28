---
id: ANA-UC-006
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Añadir una Smart URL — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createSmartUrl/README.md) | **Análisis** | [Diseño](../../../design/use-cases/createSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/createSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/createSmartUrl/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/createSmartUrl/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CreateSmartUrlView | frontera | El formulario de actividad, nuevo. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| MetadataValueController | control | Lee y sustituye los datos de un recurso. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| Presentation | entidad | Cómo se ve el recurso en la página del curso, dónde se abre y cómo se muestra. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista conserva el formulario; no se envía `create`. |
| A2 | `MetadataValueController` rechaza el valor antes de escribir nada; la vista muestra el error y conserva el formulario. |

## Colaboración

![Colaboración](./collaboration.svg)
