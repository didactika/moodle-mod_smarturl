---
id: IMP-UC-038
status: draft
origin: code
sourceOfTruth: code
---

# UC-038 Añadir una condición de finalización — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addCompletionRule/README.md) | [Análisis](../../../analysis/use-cases/addCompletionRule/README.md) | [Diseño](../../../design/use-cases/addCompletionRule/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/addCompletionRule/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/addCompletionRule/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `completion\rule_provider` | interfaz | `classes/completion/rule_provider.php:27` | sí |
| `rule_registry::providers` | método | `classes/completion/rule_registry.php:33` | sí |
| `hook\collect_completion_rules` | hook | `classes/hook/collect_completion_rules.php:30` | sí |
| `hook\evaluate_completion_rule` | hook | `classes/hook/evaluate_completion_rule.php:28` | sí |
| `custom_completion::get_state` | método | `classes/completion/custom_completion.php:38` | sí |
| `mod_form::add_completion_rules` | método | `mod_form.php:215` | sí |
| `smarturl_extract_custom_completion_json` | función | `lib.php:748` | sí |
| `backup_smarturl_activity_structure_step` | clase | `backup/moodle2/backup_smarturl_stepslib.php:31` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| The last custom completion rule can be removed¦Se puede quitar la última regla de finalización | RN-025 | `tests/field_access_and_availability_test.php:100` | pasa |
| Sin prueba automática | flujo principal, A1 |  | sin ejecutar |
