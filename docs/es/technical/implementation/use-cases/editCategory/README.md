---
id: IMP-UC-015
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Cambiar una categoría — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editCategory/README.md) | [Análisis](../../../analysis/use-cases/editCategory/README.md) | [Diseño](../../../design/use-cases/editCategory/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/editCategory/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/editCategory/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` | sí |
| `category_manager::save` | método | `classes/local/metadata/category_manager.php:81` | sí |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | flujo principal, A1, A2 |  | sin ejecutar |
