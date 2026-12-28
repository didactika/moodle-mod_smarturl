---
id: IMP-UC-012
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Restaurar una Smart URL de una copia de seguridad — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/restoreSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/restoreSmartUrl/README.md) | [Diseño](../../../design/use-cases/restoreSmartUrl/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/restoreSmartUrl/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/restoreSmartUrl/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `restore_smarturl_activity_structure_step` | clase | `backup/moodle2/restore_smarturl_stepslib.php:78` | sí |
| `backup_smarturl_activity_structure_step` | clase | `backup/moodle2/backup_smarturl_stepslib.php:31` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| A duplicate keeps the content of the resource¦Un duplicado conserva el contenido del recurso | flujo principal | `tests/resource_experience_test.php:157` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
