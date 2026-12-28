---
id: DES-UC-007
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Cambiar una Smart URL — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/editSmartUrl/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/editSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/editSmartUrl/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/editSmartUrl/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `mod_form::definition_after_data` | método | `mod_form.php:273` |
| `mod_form::keep_submitted_rows` | método | `mod_form.php:378` |
| `mod_form::validation` | método | `mod_form.php:412` |
| `smarturl_update_instance` | función | `lib.php:157` |
| `field_access::can_edit` | método | `classes/local/field_access.php:46` |
| `presentation::from_submission` | método | `classes/local/presentation.php:155` |
| `metadata_repository::replace_for_instance` | método | `classes/local/metadata/metadata_repository.php:34` |
| `metadata_repository::validate_for_instance` | método | `classes/local/metadata/metadata_repository.php:57` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `smarturl_update_instance(data, mform)` | datos del formulario | `true` | enlace no válido; valor no válido; `protectedmissing` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_meta_value | actualización |
| archivos: poster, translation | actualización |
