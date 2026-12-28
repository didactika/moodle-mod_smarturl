---
id: ANA-UC-012
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Restaurar una Smart URL de una copia de seguridad — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/restoreSmartUrl/README.md) | **Análisis** | [Diseño](../../../design/use-cases/restoreSmartUrl/README.md) | [Implementación](../../../implementation/use-cases/restoreSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/restoreSmartUrl/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/restoreSmartUrl/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| RestoreSmartUrlView | frontera | Las páginas de restauración de Moodle. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| MetadataValueController | control | Lee y sustituye los datos de un recurso. |
| SmartUrl | entidad | La actividad: un recurso que está en una dirección web, dentro de un curso. |
| MetadataValue | entidad | Un dato de un recurso: el valor de un campo o de una clave propia. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `MetadataValueController` conserva la clave como clave propia. |

## Colaboración

![Colaboración](./collaboration.svg)
