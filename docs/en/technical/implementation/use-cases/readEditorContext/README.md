---
id: IMP-UC-026
status: draft
origin: code
sourceOfTruth: code
---

# UC-026 Read what an editor of resources needs — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/readEditorContext/README.md) | [Analysis](../../../analysis/use-cases/readEditorContext/README.md) | [Design](../../../design/use-cases/readEditorContext/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/readEditorContext/README.md#tests) |

Design: [README](../../../design/use-cases/readEditorContext/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `external\get_editor_context` | web service | `classes/external/get_editor_context.php:56` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Who reads the editor catalogue¦Quién lee el catálogo del editor | main flow | `tests/resource_experience_test.php:121` | passing |
| No automated test | A1 |  | not run |
