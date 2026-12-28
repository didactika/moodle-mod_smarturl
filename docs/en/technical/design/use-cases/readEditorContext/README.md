---
id: DES-UC-026
status: draft
origin: code
sourceOfTruth: code
---

# UC-026 Read what an editor of resources needs — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/readEditorContext/README.md) | [Analysis](../../../analysis/use-cases/readEditorContext/README.md) | **Design** | [Implementation](../../../implementation/use-cases/readEditorContext/README.md) | [Tests](../../../implementation/use-cases/readEditorContext/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/readEditorContext/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `external\get_editor_context` | web service | `classes/external/get_editor_context.php:56` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_get_editor_context` | `courseid`, `cmid` | `catalogue` (JSON) | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_meta_*, smarturl_param_def | read |
