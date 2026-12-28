---
id: IMP-UC-025
status: draft
origin: code
sourceOfTruth: code
---

# UC-025 Migrate URL activities — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/migrateUrlActivities/README.md) | [Analysis](../../../analysis/use-cases/migrateUrlActivities/README.md) | [Design](../../../design/use-cases/migrateUrlActivities/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/migrateUrlActivities/README.md#tests) |

Design: [README](../../../design/use-cases/migrateUrlActivities/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `cli/migrate_from_url.php` | CLI script | `cli/migrate_from_url.php:67` | yes |
| `url_migrator::run` | method | `classes/local/migration/url_migrator.php:59` | yes |
| `url_migrator::convert_legacy_parameters` | method | `classes/local/migration/url_migrator.php:370` | yes |
| `url_migrator::migrate` | method | `classes/local/migration/url_migrator.php:260` | yes |
| `course_module_actions::delete` | method | `classes/local/compat/course_module_actions.php:34` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Selective migration keeps completion¦La migración selectiva conserva la finalización | main flow | `tests/migration_service_test.php:34` | passing |
| Parameters are mapped or the activity is skipped¦Los parámetros se traducen o la actividad se omite | A2, A3 | `tests/migration_service_test.php:124` | passing |
| A failure keeps the original and goes on¦Un fallo conserva la original y sigue | A4 | `tests/migration_service_test.php:163` | passing |
| No automated test | A1 |  | not run |
