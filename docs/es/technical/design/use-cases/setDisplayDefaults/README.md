---
id: DES-UC-023
status: draft
origin: code
sourceOfTruth: code
---

# UC-023 Fijar los valores de presentación — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/setDisplayDefaults/README.md) | [Análisis](../../../analysis/use-cases/setDisplayDefaults/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/setDisplayDefaults/README.md) | [Pruebas](../../../implementation/use-cases/setDisplayDefaults/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/setDisplayDefaults/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `settings.php` | página | `settings.php:49` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `settings.php` | `default*`, `usemimeicons`, `defaultpopup*` | ajustes guardados | sin permiso |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| config_plugins | actualización |
