---
id: DES-UC-035
status: draft
origin: code
sourceOfTruth: code
---

# UC-035 Añadir un reproductor para un tipo de medio — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addPlayer/README.md) | [Análisis](../../../analysis/use-cases/addPlayer/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/addPlayer/README.md) | [Pruebas](../../../implementation/use-cases/addPlayer/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/addPlayer/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `local\url\player` | interfaz | `classes/local/url/player.php:26` |
| `resource_target::describe` | método | `classes/local/url/resource_target.php:64` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `\smarturlplayer_<name>\player::describe(string $url): ?array` | dirección | `kind`, `embedurl`, `poster`, `markup`, `playable`, `allow` | `null`: no es suya |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| config_plugins (`disabled`) | lectura |
