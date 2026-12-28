---
id: DES-UC-012
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Restore a Smart URL from a backup — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/restoreSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/restoreSmartUrl/README.md) | **Design** | [Implementation](../../../implementation/use-cases/restoreSmartUrl/README.md) | [Tests](../../../implementation/use-cases/restoreSmartUrl/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/restoreSmartUrl/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `restore_smarturl_activity_structure_step` | class | `backup/moodle2/restore_smarturl_stepslib.php:78` |
| `backup_smarturl_activity_structure_step` | class | `backup/moodle2/backup_smarturl_stepslib.php:31` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `restore step¦paso de restauración` | backup XML | activity | invalid values raise errors |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_meta_value | create |
