---
id: IMP-UC-035
status: draft
origin: code
sourceOfTruth: code
---

# UC-035 Añadir un reproductor para un tipo de medio — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/addPlayer/README.md) | [Análisis](../../../analysis/use-cases/addPlayer/README.md) | [Diseño](../../../design/use-cases/addPlayer/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/addPlayer/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/addPlayer/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `local\url\player` | interfaz | `classes/local/url/player.php:26` | sí |
| `resource_target::describe` | método | `classes/local/url/resource_target.php:64` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| A frame lends the features of its player¦Un marco cede las funciones de su reproductor | RN-020 | `tests/resource_experience_test.php:264` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
