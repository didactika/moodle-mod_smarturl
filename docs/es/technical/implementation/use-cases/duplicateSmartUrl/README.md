---
id: IMP-UC-011
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Duplicar una Smart URL — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/duplicateSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/duplicateSmartUrl/README.md) | [Diseño](../../../design/use-cases/duplicateSmartUrl/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/duplicateSmartUrl/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/duplicateSmartUrl/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `backup_smarturl_activity_structure_step` | clase | `backup/moodle2/backup_smarturl_stepslib.php:31` | sí |
| `restore_smarturl_activity_structure_step` | clase | `backup/moodle2/restore_smarturl_stepslib.php:78` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| A duplicate keeps the content of the resource¦Un duplicado conserva el contenido del recurso | flujo principal | `tests/resource_experience_test.php:159` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
