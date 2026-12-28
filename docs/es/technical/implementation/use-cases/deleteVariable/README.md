---
id: IMP-UC-022
status: draft
origin: code
sourceOfTruth: code
---

# UC-022 Eliminar una variable de URL — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteVariable/README.md) | [Análisis](../../../analysis/use-cases/deleteVariable/README.md) | [Diseño](../../../design/use-cases/deleteVariable/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteVariable/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteVariable/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` | sí |
| `param_def_manager::delete` | método | `classes/local/metadata/param_def_manager.php:130` | sí |
| `external\delete_param_def` | servicio web | `classes/external/delete_param_def.php:51` | sí |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | flujo principal, A1 |  | sin ejecutar |
