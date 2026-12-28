---
id: DES-UC-024
status: draft
origin: code
sourceOfTruth: code
---

# UC-024 Activar o desactivar una extensión — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeExtensionStatus/README.md) | [Análisis](../../../analysis/use-cases/changeExtensionStatus/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/changeExtensionStatus/README.md) | [Pruebas](../../../implementation/use-cases/changeExtensionStatus/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/changeExtensionStatus/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `plugins.php` | página | `plugins.php:45` |
| `subplugins::register_settings` | método | `classes/local/subplugins.php:56` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `plugins.php` | `component`, `enabled`, `sesskey` | redirección | `invalidplugin` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| config_plugins, config_log | actualización |
