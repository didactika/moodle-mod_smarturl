---
id: DES-UC-011
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Duplicar una Smart URL — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/duplicateSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/duplicateSmartUrl/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/duplicateSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/duplicateSmartUrl/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/duplicateSmartUrl/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `backup_smarturl_activity_structure_step` | clase | `backup/moodle2/backup_smarturl_stepslib.php:31` |
| `restore_smarturl_activity_structure_step` | clase | `backup/moodle2/restore_smarturl_stepslib.php:78` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `backup / restore steps¦pasos de copia / restauración` | actividad | actividad nueva | errores de la restauración de Moodle |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_meta_value | creación |
| archivos: intro, poster, resource, translation | copia |
