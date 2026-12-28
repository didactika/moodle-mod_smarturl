---
id: DES-UC-028
status: draft
origin: code
sourceOfTruth: code
---

# UC-028 Crear Smart URL por servicio web — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createSmartUrlsByService/README.md) | [Análisis](../../../analysis/use-cases/createSmartUrlsByService/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/createSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/createSmartUrlsByService/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/createSmartUrlsByService/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `external\create_instances` | servicio web | `classes/external/create_instances.php:97` |
| `metadata_repository::validate_for_instance` | método | `classes/local/metadata/metadata_repository.php:57` |
| `smarturl_add_instance` | función | `lib.php:78` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_create_instances` | `instances[]` | `cmid`, `smarturlid`, `idnumber`, `created` | sin capacidad; datos no válidos |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| course_modules, smarturl, smarturl_meta_value | creación |
