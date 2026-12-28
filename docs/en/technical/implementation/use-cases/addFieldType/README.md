---
id: IMP-UC-036
status: draft
origin: code
sourceOfTruth: code
---

# UC-036 Add a type of resource field — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addFieldType/README.md) | [Analysis](../../../analysis/use-cases/addFieldType/README.md) | [Design](../../../design/use-cases/addFieldType/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/addFieldType/README.md#tests) |

Design: [README](../../../design/use-cases/addFieldType/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `local\metadata\field_type` | interface | `classes/local/metadata/field_type.php:26` | yes |
| `field_types::extensions` | method | `classes/local/metadata/field_types.php:35` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1, A2 |  | not run |
