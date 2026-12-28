---
id: DES-UC-039
status: draft
origin: code
sourceOfTruth: code
---

# UC-039 Ofrecer los campos de apariencia en otro formulario — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/reuseAppearance/README.md) | [Análisis](../../../analysis/use-cases/reuseAppearance/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/reuseAppearance/README.md) | [Pruebas](../../../implementation/use-cases/reuseAppearance/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/reuseAppearance/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `local\appearance_fields` | clase | `classes/local/appearance_fields.php:35` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `appearance_fields::add, field_names, poster_draft, save_poster` | formulario, instancia, contexto | campos, nombres, id de borrador | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| archivos: poster | escritura |
