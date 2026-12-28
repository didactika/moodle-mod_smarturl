---
id: IMP-UC-001
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Abrir un recurso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openResource/README.md) | [Análisis](../../../analysis/use-cases/openResource/README.md) | [Diseño](../../../design/use-cases/openResource/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openResource/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openResource/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `view.php` | página | `view.php:60` | sí |
| `presentation::for_instance` | método | `classes/local/presentation.php:57` | sí |
| `viewer_data::target` | método | `classes/local/viewer_data.php:41` | sí |
| `viewer_data::prepare` | método | `classes/local/viewer_data.php:62` | sí |
| `url_resolver::resolve` | método | `classes/local/url/url_resolver.php:37` | sí |
| `resource_target::describe` | método | `classes/local/url/resource_target.php:64` | sí |
| `smarturl_view` | función | `lib.php:620` | sí |
| `output\resource_page` | clase | `classes/output/resource_page.php:30` | sí |
| `external\track_view` | servicio web | `classes/external/track_view.php:56` | sí |
| `mod_smarturl/resource_view` | módulo AMD | `amd/src/resource_view.js:33` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| An embedded document with its description¦Un documento incrustado con su descripción | flujo principal | `tests/behat/resource_view.feature:7` | pasa |
| A cover loads the resource when launched¦Una portada carga el recurso al pulsarla | paso 2 | `tests/behat/resource_viewer.feature:18` | pasa |
| A dialog shows the resource¦Un diálogo muestra el recurso | paso 2 | `tests/behat/resource_viewer.feature:25` | pasa |
| An external link layout offers only the link¦La disposición de enlace externo solo ofrece el enlace | paso 2 | `tests/behat/resource_viewer.feature:30` | pasa |
| Kind of each address and YouTube formats¦Tipo de cada dirección y formatos de YouTube | RN-008 | `tests/resource_experience_test.php:46` | pasa |
| Variables, custom fields and fixed values in a link¦Variables, campos personalizados y valores fijos en un enlace | RN-002 | `tests/url_resolver_test.php:35` | pasa |
| The deferred player does not show the origin¦El reproductor diferido no muestra el origen | RN-017 | `tests/resource_experience_test.php:246` | pasa |
| A frame lends the features of its player¦Un marco cede las funciones de su reproductor | RN-020 | `tests/resource_experience_test.php:264` | pasa |
| A private copy uses a Moodle file address¦Una copia privada usa una dirección de archivo de Moodle | RN-013 | `tests/resource_experience_test.php:198` | pasa |
| Sin prueba automática | A1, A2, A3 |  | sin ejecutar |
