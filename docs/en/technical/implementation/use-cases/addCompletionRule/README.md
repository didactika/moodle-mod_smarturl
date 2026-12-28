---
id: IMP-UC-038
status: draft
origin: code
sourceOfTruth: code
---

# UC-038 Add a completion condition — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addCompletionRule/README.md) | [Analysis](../../../analysis/use-cases/addCompletionRule/README.md) | [Design](../../../design/use-cases/addCompletionRule/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/addCompletionRule/README.md#tests) |

Design: [README](../../../design/use-cases/addCompletionRule/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `completion\rule_provider` | interface | `classes/completion/rule_provider.php:27` | yes |
| `rule_registry::providers` | method | `classes/completion/rule_registry.php:33` | yes |
| `hook\collect_completion_rules` | hook | `classes/hook/collect_completion_rules.php:30` | yes |
| `hook\evaluate_completion_rule` | hook | `classes/hook/evaluate_completion_rule.php:28` | yes |
| `custom_completion::get_state` | method | `classes/completion/custom_completion.php:38` | yes |
| `mod_form::add_completion_rules` | method | `mod_form.php:215` | yes |
| `smarturl_extract_custom_completion_json` | function | `lib.php:748` | yes |
| `backup_smarturl_activity_structure_step` | class | `backup/moodle2/backup_smarturl_stepslib.php:31` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The last custom completion rule can be removed¦Se puede quitar la última regla de finalización | RN-025 | `tests/field_access_and_availability_test.php:100` | passing |
| No automated test | main flow, A1 |  | not run |
