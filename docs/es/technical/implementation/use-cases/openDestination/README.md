---
id: IMP-UC-002
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Abrir un recurso en su sitio — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openDestination/README.md) | [Análisis](../../../analysis/use-cases/openDestination/README.md) | [Diseño](../../../design/use-cases/openDestination/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openDestination/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openDestination/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `go.php` | página | `go.php:45` | sí |
| `viewer_data::target` | método | `classes/local/viewer_data.php:41` | sí |
| `url_resolver::resolve` | método | `classes/local/url/url_resolver.php:37` | sí |
| `smarturl_view` | función | `lib.php:624` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Variables, custom fields and fixed values in a link¦Variables, campos personalizados y valores fijos en un enlace | RN-002, RN-004 | `tests/url_resolver_test.php:35` | pasa |
| An external link layout offers only the link¦La disposición de enlace externo solo ofrece el enlace | flujo principal | `tests/behat/resource_viewer.feature:30` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
