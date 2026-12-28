---
id: ANA-UC-039
status: draft
origin: code
sourceOfTruth: code
---

# UC-039 Ofrecer los campos de apariencia en otro formulario — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/reuseAppearance/README.md) | **Análisis** | [Diseño](../../../design/use-cases/reuseAppearance/README.md) | [Implementación](../../../implementation/use-cases/reuseAppearance/README.md) | [Pruebas](../../../implementation/use-cases/reuseAppearance/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/reuseAppearance/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ReuseAppearanceApi | frontera | El contrato que implementa la extensión. |
| ExtensionController | control | Encuentra las extensiones instaladas y llama a sus contratos. |
| Presentation | entidad | Cómo se ve el recurso en la página del curso, dónde se abre y cómo se muestra. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ExtensionController` toma los valores del sitio. |

## Colaboración

![Colaboración](./collaboration.svg)
