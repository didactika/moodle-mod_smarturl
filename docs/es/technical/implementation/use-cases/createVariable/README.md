---
id: IMP-UC-020
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Añadir una variable de URL — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createVariable/README.md) | [Análisis](../../../analysis/use-cases/createVariable/README.md) | [Diseño](../../../design/use-cases/createVariable/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createVariable/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createVariable/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` | sí |
| `param_def_manager::save` | método | `classes/local/metadata/param_def_manager.php:50` | sí |
| `external\save_param_def` | servicio web | `classes/external/save_param_def.php:65` | sí |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Variables, custom fields and fixed values in a link¦Variables, campos personalizados y valores fijos en un enlace | flujo principal | `tests/url_resolver_test.php:35` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
