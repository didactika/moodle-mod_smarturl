---
id: IMP-UC-024
status: draft
origin: code
sourceOfTruth: code
---

# UC-024 Activar o desactivar una extensión — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeExtensionStatus/README.md) | [Análisis](../../../analysis/use-cases/changeExtensionStatus/README.md) | [Diseño](../../../design/use-cases/changeExtensionStatus/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/changeExtensionStatus/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/changeExtensionStatus/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `plugins.php` | página | `plugins.php:45` | sí |
| `subplugins::register_settings` | método | `classes/local/subplugins.php:56` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | flujo principal, A1 |  | sin ejecutar |
