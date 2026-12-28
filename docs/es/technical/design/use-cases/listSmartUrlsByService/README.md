---
id: DES-UC-030
status: draft
origin: code
sourceOfTruth: code
---

# UC-030 Listar las Smart URL de cursos — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/listSmartUrlsByService/README.md) | [Análisis](../../../analysis/use-cases/listSmartUrlsByService/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/listSmartUrlsByService/README.md) | [Pruebas](../../../implementation/use-cases/listSmartUrlsByService/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/listSmartUrlsByService/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `external\get_instances` | servicio web | `classes/external/get_instances.php:58` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_get_instances` | `courseids[]`, `page`, `perpage`, `includedetails` | `items`, `total`, `page`, `perpage`, `hasmore` | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_meta_value | lectura |
