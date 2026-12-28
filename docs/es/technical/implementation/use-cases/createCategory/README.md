---
id: IMP-UC-014
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Añadir una categoría — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createCategory/README.md) | [Análisis](../../../analysis/use-cases/createCategory/README.md) | [Diseño](../../../design/use-cases/createCategory/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createCategory/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createCategory/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` | sí |
| `category_manager::save` | método | `classes/local/metadata/category_manager.php:81` | sí |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| A category is added and deleted¦Se añade y se elimina una categoría | flujo principal | `tests/behat/catalogue.feature:10` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
