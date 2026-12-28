---
id: DES-UC-036
status: draft
origin: code
sourceOfTruth: code
---

# UC-036 Añadir un tipo de campo — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addFieldType/README.md) | [Análisis](../../../analysis/use-cases/addFieldType/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/addFieldType/README.md) | [Pruebas](../../../implementation/use-cases/addFieldType/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/addFieldType/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `local\metadata\field_type` | interfaz | `classes/local/metadata/field_type.php:26` |
| `field_types::extensions` | método | `classes/local/metadata/field_types.php:35` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `\smarturlmeta_<name>\field_type::key(), label(), normalise(string): string` | clave `^[A-Z][A-Z0-9_]{1,23}$` | valor normalizado | excepción si el valor no vale |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_meta_type, smarturl_meta_value | lectura, escritura |
