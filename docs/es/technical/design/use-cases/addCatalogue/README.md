---
id: DES-UC-037
status: draft
origin: code
sourceOfTruth: code
---

# UC-037 Añadir un catálogo de recursos — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addCatalogue/README.md) | [Análisis](../../../analysis/use-cases/addCatalogue/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/addCatalogue/README.md) | [Pruebas](../../../implementation/use-cases/addCatalogue/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/addCatalogue/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `local\catalogue\source` | interfaz | `classes/local/catalogue/source.php:26` |
| `catalogue::resources` | método | `classes/local/catalogue/catalogue.php:54` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `\smarturlsource_<name>\source::resources(\context_course): array` | contexto del curso | `title`, `url`, `description` | los suyos |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| config_plugins (`disabled`) | lectura |
