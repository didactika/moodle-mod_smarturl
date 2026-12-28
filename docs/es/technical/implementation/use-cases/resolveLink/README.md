---
id: IMP-UC-027
status: draft
origin: code
sourceOfTruth: code
---

# UC-027 Comprobar cómo se compone un enlace — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/resolveLink/README.md) | [Análisis](../../../analysis/use-cases/resolveLink/README.md) | [Diseño](../../../design/use-cases/resolveLink/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/resolveLink/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/resolveLink/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `external\preview_url` | servicio web | `classes/external/preview_url.php:66` | sí |
| `url_resolver::preview` | método | `classes/local/url/url_resolver.php:52` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | flujo principal, A1 |  | sin ejecutar |
