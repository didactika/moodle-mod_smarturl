---
id: DES-UC-027
status: draft
origin: code
sourceOfTruth: code
---

# UC-027 Comprobar cómo se compone un enlace — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/resolveLink/README.md) | [Análisis](../../../analysis/use-cases/resolveLink/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/resolveLink/README.md) | [Pruebas](../../../implementation/use-cases/resolveLink/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/resolveLink/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `external\preview_url` | servicio web | `classes/external/preview_url.php:66` |
| `url_resolver::preview` | método | `classes/local/url/url_resolver.php:52` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `mod_smarturl_preview_url` | `template`, `courseid`, `bindings[]` | `resolved` | sin capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| smarturl_param_def | lectura |
