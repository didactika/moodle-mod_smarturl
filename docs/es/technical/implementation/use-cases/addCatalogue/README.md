---
id: IMP-UC-037
status: draft
origin: code
sourceOfTruth: code
---

# UC-037 Añadir un catálogo de recursos — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addCatalogue/README.md) | [Análisis](../../../analysis/use-cases/addCatalogue/README.md) | [Diseño](../../../design/use-cases/addCatalogue/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/addCatalogue/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/addCatalogue/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `local\catalogue\source` | interfaz | `classes/local/catalogue/source.php:26` | sí |
| `catalogue::resources` | método | `classes/local/catalogue/catalogue.php:54` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| A catalogue that is not enabled is refused¦Se rechaza un catálogo que no está activado | RN-019 | `tests/external/get_catalogue_resources_test.php:52` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
