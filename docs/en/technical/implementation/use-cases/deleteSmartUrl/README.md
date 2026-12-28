---
id: IMP-UC-008
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Delete a Smart URL — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/deleteSmartUrl/README.md) | [Design](../../../design/use-cases/deleteSmartUrl/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteSmartUrl/README.md#tests) |

Design: [README](../../../design/use-cases/deleteSmartUrl/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `smarturl_delete_instance` | function | `lib.php:269` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Create, read, update and delete through the web services¦Crear, leer, actualizar y eliminar por los servicios web | main flow | `tests/external_services_test.php:47` | passing |
| No automated test | A1 |  | not run |
