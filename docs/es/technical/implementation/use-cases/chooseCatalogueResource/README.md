---
id: IMP-UC-010
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Elegir el enlace de un catálogo — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/chooseCatalogueResource/README.md) | [Análisis](../../../analysis/use-cases/chooseCatalogueResource/README.md) | [Diseño](../../../design/use-cases/chooseCatalogueResource/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/chooseCatalogueResource/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/chooseCatalogueResource/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `mod_form::add_catalogue_picker` | método | `mod_form.php:351` | sí |
| `external\get_catalogue_resources` | servicio web | `classes/external/get_catalogue_resources.php:55` | sí |
| `catalogue::resources` | método | `classes/local/catalogue/catalogue.php:54` | sí |
| `local\catalogue\source` | interfaz | `classes/local/catalogue/source.php:26` | sí |
| `mod_smarturl/catalogue_picker` | módulo AMD | `amd/src/catalogue_picker.js:104` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Only who may write the link reads a catalogue¦Solo quien puede escribir el enlace lee un catálogo | RN-005 | `tests/external/get_catalogue_resources_test.php:40` | pasa |
| A catalogue that is not enabled is refused¦Se rechaza un catálogo que no está activado | RN-019 | `tests/external/get_catalogue_resources_test.php:52` | pasa |
| An activity of another course is refused¦Se rechaza una actividad de otro curso | RN-005 | `tests/external/get_catalogue_resources_test.php:64` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
