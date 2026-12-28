---
id: DES-UC-005
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Ver las Smart URL de un curso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openSmartUrls/README.md) | [Análisis](../../../analysis/use-cases/openSmartUrls/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openSmartUrls/README.md) | [Pruebas](../../../implementation/use-cases/openSmartUrls/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openSmartUrls/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `index.php` | página | `index.php:34` |
| `presentation::for_instance` | método | `classes/local/presentation.php:57` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `index.php` | `id` (curso) | tabla | sin acceso al curso |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl | lectura |
