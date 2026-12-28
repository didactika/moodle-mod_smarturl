---
id: DES-UC-012
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Restaurar una Smart URL de una copia de seguridad — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/restoreSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/restoreSmartUrl/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/restoreSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/restoreSmartUrl/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/restoreSmartUrl/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `restore_smarturl_activity_structure_step` | clase | `backup/moodle2/restore_smarturl_stepslib.php:78` |
| `backup_smarturl_activity_structure_step` | clase | `backup/moodle2/backup_smarturl_stepslib.php:31` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `restore step¦paso de restauración` | XML de la copia | actividad | los valores no válidos dan error |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_meta_value | creación |
