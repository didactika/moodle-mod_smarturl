---
id: IMP-UC-012
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Restore a Smart URL from a backup — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/restoreSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/restoreSmartUrl/README.md) | [Design](../../../design/use-cases/restoreSmartUrl/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/restoreSmartUrl/README.md#tests) |

Design: [README](../../../design/use-cases/restoreSmartUrl/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `restore_smarturl_activity_structure_step` | class | `backup/moodle2/restore_smarturl_stepslib.php:78` | yes |
| `backup_smarturl_activity_structure_step` | class | `backup/moodle2/backup_smarturl_stepslib.php:31` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A duplicate keeps the content of the resource¦Un duplicado conserva el contenido del recurso | main flow | `tests/resource_experience_test.php:159` | passing |
| No automated test | A1 |  | not run |
