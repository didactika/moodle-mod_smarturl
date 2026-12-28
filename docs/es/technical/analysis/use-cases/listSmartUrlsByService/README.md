---
id: ANA-UC-030
status: draft
origin: code
sourceOfTruth: code
---

# UC-030 Listar las Smart URL de cursos — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/listSmartUrlsByService/README.md) | **Análisis** | [Diseño](../../../design/use-cases/listSmartUrlsByService/README.md) | [Implementación](../../../implementation/use-cases/listSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/listSmartUrlsByService/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/listSmartUrlsByService/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ListSmartUrlsByServiceApi | frontera | El servicio web. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| MetadataValueController | control | Lee y sustituye los datos de un recurso. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SmartUrlController` responde sin leer. |

## Colaboración

![Colaboración](./collaboration.svg)
