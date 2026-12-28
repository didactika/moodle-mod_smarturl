---
id: DES-UC-011
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Duplicate a Smart URL — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/duplicateSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/duplicateSmartUrl/README.md) | **Design** | [Implementation](../../../implementation/use-cases/duplicateSmartUrl/README.md) | [Tests](../../../implementation/use-cases/duplicateSmartUrl/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/duplicateSmartUrl/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `backup_smarturl_activity_structure_step` | class | `backup/moodle2/backup_smarturl_stepslib.php:31` |
| `restore_smarturl_activity_structure_step` | class | `backup/moodle2/restore_smarturl_stepslib.php:78` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `backup / restore steps¦pasos de copia / restauración` | activity | new activity | errors of the Moodle restore |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_meta_value | create |
| files: intro, poster, resource, translation | copy |
