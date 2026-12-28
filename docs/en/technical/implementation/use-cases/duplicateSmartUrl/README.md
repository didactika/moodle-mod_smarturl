---
id: IMP-UC-011
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Duplicate a Smart URL — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/duplicateSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/duplicateSmartUrl/README.md) | [Design](../../../design/use-cases/duplicateSmartUrl/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/duplicateSmartUrl/README.md#tests) |

Design: [README](../../../design/use-cases/duplicateSmartUrl/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `backup_smarturl_activity_structure_step` | class | `backup/moodle2/backup_smarturl_stepslib.php:31` | yes |
| `restore_smarturl_activity_structure_step` | class | `backup/moodle2/restore_smarturl_stepslib.php:78` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A duplicate keeps the content of the resource¦Un duplicado conserva el contenido del recurso | main flow | `tests/resource_experience_test.php:157` | passing |
| No automated test | A1 |  | not run |
