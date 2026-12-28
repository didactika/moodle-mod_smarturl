---
id: DES-UC-008
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Eliminar una Smart URL — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/deleteSmartUrl/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/deleteSmartUrl/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteSmartUrl/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `smarturl_delete_instance` | función | `lib.php:269` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `smarturl_delete_instance(id)` | id de la instancia | `bool` | `false` si no existe |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_meta_value | borrado |
