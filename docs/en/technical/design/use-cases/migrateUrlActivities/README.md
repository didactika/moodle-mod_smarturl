---
id: DES-UC-025
status: draft
origin: code
sourceOfTruth: code
---

# UC-025 Migrate URL activities — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/migrateUrlActivities/README.md) | [Analysis](../../../analysis/use-cases/migrateUrlActivities/README.md) | **Design** | [Implementation](../../../implementation/use-cases/migrateUrlActivities/README.md) | [Tests](../../../implementation/use-cases/migrateUrlActivities/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/migrateUrlActivities/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `cli/migrate_from_url.php` | CLI script | `cli/migrate_from_url.php:67` |
| `url_migrator::run` | method | `classes/local/migration/url_migrator.php:59` |
| `url_migrator::convert_legacy_parameters` | method | `classes/local/migration/url_migrator.php:370` |
| `url_migrator::migrate` | method | `classes/local/migration/url_migrator.php:260` |
| `course_module_actions::delete` | method | `classes/local/compat/course_module_actions.php:34` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `cli/migrate_from_url.php` | `--courseid`, `--categoryid`, `--cmids`, `--idnumber-prefix`, `--url-pattern`, `--all-urls`, `--dry-run` | JSON report with `items`, `skipped` and `failed` | no selector |

## Data touched

| Table or entity | Operation |
| --- | --- |
| course_modules, smarturl | create, delete |
| course_modules_completion, course_completion_criteria | update |
