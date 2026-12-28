---
id: DES-UC-035
status: draft
origin: code
sourceOfTruth: code
---

# UC-035 Add a player for a kind of media — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/addPlayer/README.md) | [Analysis](../../../analysis/use-cases/addPlayer/README.md) | **Design** | [Implementation](../../../implementation/use-cases/addPlayer/README.md) | [Tests](../../../implementation/use-cases/addPlayer/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/addPlayer/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `local\url\player` | interface | `classes/local/url/player.php:26` |
| `resource_target::describe` | method | `classes/local/url/resource_target.php:64` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `\smarturlplayer_<name>\player::describe(string $url): ?array` | address | `kind`, `embedurl`, `poster`, `markup`, `playable`, `allow` | `null`: not its address |

## Data touched

| Table or entity | Operation |
| --- | --- |
| config_plugins (`disabled`) | read |
