---
id: IMP-UC-029
status: draft
origin: code
sourceOfTruth: code
---

# UC-029 Save a batch of Smart URLs — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/saveSmartUrlBatch/README.md) | [Analysis](../../../analysis/use-cases/saveSmartUrlBatch/README.md) | [Design](../../../design/use-cases/saveSmartUrlBatch/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/saveSmartUrlBatch/README.md#tests) |

Design: [README](../../../design/use-cases/saveSmartUrlBatch/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `external\save_instances` | web service | `classes/external/save_instances.php:53` | yes |
| `external\create_instances` | web service | `classes/external/create_instances.php:97` | yes |
| `external\update_instances` | web service | `classes/external/update_instances.php:92` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A batch reuses an ID number¦Un lote reutiliza un número ID | main flow | `tests/resource_experience_test.php:137` | passing |
| No automated test | A1, A2 |  | not run |
