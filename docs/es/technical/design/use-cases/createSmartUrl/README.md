---
id: DES-UC-006
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Añadir una Smart URL — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createSmartUrl/README.md) | [Análisis](../../../analysis/use-cases/createSmartUrl/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/createSmartUrl/README.md) | [Pruebas](../../../implementation/use-cases/createSmartUrl/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/createSmartUrl/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `mod_form::definition` | método | `mod_form.php:63` |
| `mod_form::validation` | método | `mod_form.php:412` |
| `mod_form::keep_submitted_rows` | método | `mod_form.php:378` |
| `smarturl_add_instance` | función | `lib.php:78` |
| `presentation::from_submission` | método | `classes/local/presentation.php:155` |
| `activity_content::from_submission` | método | `classes/local/activity_content.php:75` |
| `metadata_repository::replace_for_instance` | método | `classes/local/metadata/metadata_repository.php:34` |
| `metadata_repository::validate_for_instance` | método | `classes/local/metadata/metadata_repository.php:57` |
| `mod_smarturl/form_builders` | módulo AMD | `amd/src/form_builders.js:51` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `smarturl_add_instance(data, mform)` | datos del formulario | id de la instancia | enlace no válido; valor no válido; `protectedmissing` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl, smarturl_meta_value | creación |
| archivos: poster, translation, intro | creación |
