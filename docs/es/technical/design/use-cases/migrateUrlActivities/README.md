---
id: DES-UC-025
status: draft
origin: code
sourceOfTruth: code
---

# UC-025 Migrar actividades URL — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/migrateUrlActivities/README.md) | [Análisis](../../../analysis/use-cases/migrateUrlActivities/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/migrateUrlActivities/README.md) | [Pruebas](../../../implementation/use-cases/migrateUrlActivities/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/migrateUrlActivities/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `cli/migrate_from_url.php` | script de consola | `cli/migrate_from_url.php:67` |
| `url_migrator::run` | método | `classes/local/migration/url_migrator.php:59` |
| `url_migrator::convert_legacy_parameters` | método | `classes/local/migration/url_migrator.php:370` |
| `url_migrator::migrate` | método | `classes/local/migration/url_migrator.php:260` |
| `course_module_actions::delete` | método | `classes/local/compat/course_module_actions.php:34` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `cli/migrate_from_url.php` | `--courseid`, `--categoryid`, `--cmids`, `--idnumber-prefix`, `--url-pattern`, `--all-urls`, `--dry-run` | informe JSON con `items`, `skipped` y `failed` | sin selector |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| course_modules, smarturl | creación, borrado |
| course_modules_completion, course_completion_criteria | actualización |
