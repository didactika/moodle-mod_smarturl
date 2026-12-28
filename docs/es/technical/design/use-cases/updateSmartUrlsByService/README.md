---
id: DES-UC-031
status: draft
origin: code
sourceOfTruth: code
---

# UC-031 Actualizar Smart URL por servicio web — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/updateSmartUrlsByService/README.md) | [Análisis](../../../analysis/use-cases/updateSmartUrlsByService/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/updateSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/updateSmartUrlsByService/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/updateSmartUrlsByService/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `external\update_instances` | servicio web | `classes/external/update_instances.php:92` |
| `smarturl_update_instance` | función | `lib.php:157` |
| `presentation::legacy` | método | `classes/local/presentation.php:70` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_update_instances` | `cmid` y cualquier campo) | `cmid`, `smarturlid`, `updated` | sin capacidad; no existe |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, course_modules, smarturl_meta_value | actualización |
