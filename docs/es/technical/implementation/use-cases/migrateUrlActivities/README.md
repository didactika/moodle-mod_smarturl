---
id: IMP-UC-025
status: draft
origin: code
sourceOfTruth: code
---

# UC-025 Migrar actividades URL — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/migrateUrlActivities/README.md) | [Análisis](../../../analysis/use-cases/migrateUrlActivities/README.md) | [Diseño](../../../design/use-cases/migrateUrlActivities/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/migrateUrlActivities/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/migrateUrlActivities/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `cli/migrate_from_url.php` | script de consola | `cli/migrate_from_url.php:67` | sí |
| `url_migrator::run` | método | `classes/local/migration/url_migrator.php:59` | sí |
| `url_migrator::convert_legacy_parameters` | método | `classes/local/migration/url_migrator.php:370` | sí |
| `url_migrator::migrate` | método | `classes/local/migration/url_migrator.php:260` | sí |
| `course_module_actions::delete` | método | `classes/local/compat/course_module_actions.php:34` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Selective migration keeps completion¦La migración selectiva conserva la finalización | flujo principal | `tests/migration_service_test.php:34` | pasa |
| Parameters are mapped or the activity is skipped¦Los parámetros se traducen o la actividad se omite | A2, A3 | `tests/migration_service_test.php:124` | pasa |
| A failure keeps the original and goes on¦Un fallo conserva la original y sigue | A4 | `tests/migration_service_test.php:163` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
