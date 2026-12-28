---
id: IMP-UC-035
status: draft
origin: code
sourceOfTruth: code
---

# UC-035 Add a player for a kind of media — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addPlayer/README.md) | [Analysis](../../../analysis/use-cases/addPlayer/README.md) | [Design](../../../design/use-cases/addPlayer/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/addPlayer/README.md#tests) |

Design: [README](../../../design/use-cases/addPlayer/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `local\url\player` | interface | `classes/local/url/player.php:26` | yes |
| `resource_target::describe` | method | `classes/local/url/resource_target.php:64` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A frame lends the features of its player¦Un marco cede las funciones de su reproductor | RN-020 | `tests/resource_experience_test.php:264` | passing |
| No automated test | A1 |  | not run |
