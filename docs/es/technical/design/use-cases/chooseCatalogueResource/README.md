---
id: DES-UC-010
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Elegir el enlace de un catálogo — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/chooseCatalogueResource/README.md) | [Análisis](../../../analysis/use-cases/chooseCatalogueResource/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/chooseCatalogueResource/README.md) | [Pruebas](../../../implementation/use-cases/chooseCatalogueResource/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/chooseCatalogueResource/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `mod_form::add_catalogue_picker` | método | `mod_form.php:348` |
| `external\get_catalogue_resources` | servicio web | `classes/external/get_catalogue_resources.php:55` |
| `catalogue::resources` | método | `classes/local/catalogue/catalogue.php:54` |
| `local\catalogue\source` | interfaz | `classes/local/catalogue/source.php:26` |
| `mod_smarturl/catalogue_picker` | módulo AMD | `amd/src/catalogue_picker.js:104` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_get_catalogue_resources` | `courseid`, `cmid`, `catalogue` | `title`, `url`, `host`, `description` | sin capacidad; catálogo desconocido |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| recursos de la extensión | lectura |
