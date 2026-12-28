---
id: DES-UC-038
status: draft
origin: code
sourceOfTruth: code
---

# UC-038 Add a completion condition — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addCompletionRule/README.md) | [Analysis](../../../analysis/use-cases/addCompletionRule/README.md) | **Design** | [Implementation](../../../implementation/use-cases/addCompletionRule/README.md) | [Tests](../../../implementation/use-cases/addCompletionRule/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/addCompletionRule/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `completion\rule_provider` | interface | `classes/completion/rule_provider.php:27` |
| `rule_registry::providers` | method | `classes/completion/rule_registry.php:33` |
| `hook\collect_completion_rules` | hook | `classes/hook/collect_completion_rules.php:30` |
| `hook\evaluate_completion_rule` | hook | `classes/hook/evaluate_completion_rule.php:28` |
| `custom_completion::get_state` | method | `classes/completion/custom_completion.php:38` |
| `mod_form::add_completion_rules` | method | `mod_form.php:215` |
| `smarturl_extract_custom_completion_json` | function | `lib.php:748` |
| `backup_smarturl_activity_structure_step` | class | `backup/moodle2/backup_smarturl_stepslib.php:31` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `\smarturlcomp_<name>\completion\rule_provider` | `get_rule_key`, `extend_form`, `extract_config`, `get_state`, `get_description` | completion state | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl.completion_custom_json | write |
