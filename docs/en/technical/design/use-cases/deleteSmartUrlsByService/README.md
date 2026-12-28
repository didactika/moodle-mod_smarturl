---
id: DES-UC-032
status: draft
origin: code
sourceOfTruth: code
---

# UC-032 Delete Smart URLs by web service — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteSmartUrlsByService/README.md) | [Analysis](../../../analysis/use-cases/deleteSmartUrlsByService/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteSmartUrlsByService/README.md) | [Tests](../../../implementation/use-cases/deleteSmartUrlsByService/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteSmartUrlsByService/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `external\delete_instances` | web service | `classes/external/delete_instances.php:52` |
| `course_module_actions::delete` | method | `classes/local/compat/course_module_actions.php:34` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `mod_smarturl_delete_instances` | `cmids[]` | `cmid`, `deleted` | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| course_modules, smarturl, smarturl_meta_value | delete |
