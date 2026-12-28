---
id: DES-UC-038
status: draft
origin: code
sourceOfTruth: code
---

# UC-038 Añadir una condición de finalización — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addCompletionRule/README.md) | [Análisis](../../../analysis/use-cases/addCompletionRule/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/addCompletionRule/README.md) | [Pruebas](../../../implementation/use-cases/addCompletionRule/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/addCompletionRule/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `completion\rule_provider` | interfaz | `classes/completion/rule_provider.php:27` |
| `rule_registry::providers` | método | `classes/completion/rule_registry.php:33` |
| `hook\collect_completion_rules` | hook | `classes/hook/collect_completion_rules.php:30` |
| `hook\evaluate_completion_rule` | hook | `classes/hook/evaluate_completion_rule.php:28` |
| `custom_completion::get_state` | método | `classes/completion/custom_completion.php:38` |
| `mod_form::add_completion_rules` | método | `mod_form.php:215` |
| `smarturl_extract_custom_completion_json` | función | `lib.php:748` |
| `backup_smarturl_activity_structure_step` | clase | `backup/moodle2/backup_smarturl_stepslib.php:31` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `\smarturlcomp_<name>\completion\rule_provider` | `get_rule_key`, `extend_form`, `extract_config`, `get_state`, `get_description` | estado de finalización | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl.completion_custom_json | escritura |
