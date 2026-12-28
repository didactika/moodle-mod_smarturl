---
id: ANA-UC-027
status: draft
origin: code
sourceOfTruth: code
---

# UC-027 Comprobar cómo se compone un enlace — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/resolveLink/README.md) | **Análisis** | [Diseño](../../../design/use-cases/resolveLink/README.md) | [Implementación](../../../implementation/use-cases/resolveLink/README.md) | [Pruebas](../../../implementation/use-cases/resolveLink/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/resolveLink/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ResolveLinkApi | frontera | El servicio web. |
| SmartUrlController | control | Comprueba quién lo pide y muestra, guarda, copia, migra o elimina recursos. |
| UrlVariable | entidad | Un valor con nombre que cambia según el curso o la persona, para los enlaces. |
| ParameterBinding | entidad | Un parámetro de consulta que se añade al enlace, con una variable o un valor fijo. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `SmartUrlController` recurre al sitio. |

## Colaboración

![Colaboración](./collaboration.svg)
