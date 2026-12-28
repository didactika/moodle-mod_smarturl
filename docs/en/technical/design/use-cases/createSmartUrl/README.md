---
id: DES-UC-006
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Add a Smart URL — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/createSmartUrl/README.md) | **Design** | [Implementation](../../../implementation/use-cases/createSmartUrl/README.md) | [Tests](../../../implementation/use-cases/createSmartUrl/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/createSmartUrl/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `mod_form::definition` | method | `mod_form.php:63` |
| `mod_form::validation` | method | `mod_form.php:412` |
| `mod_form::keep_submitted_rows` | method | `mod_form.php:378` |
| `smarturl_add_instance` | function | `lib.php:78` |
| `presentation::from_submission` | method | `classes/local/presentation.php:155` |
| `activity_content::from_submission` | method | `classes/local/activity_content.php:75` |
| `metadata_repository::replace_for_instance` | method | `classes/local/metadata/metadata_repository.php:34` |
| `metadata_repository::validate_for_instance` | method | `classes/local/metadata/metadata_repository.php:57` |
| `mod_smarturl/form_builders` | AMD module | `amd/src/form_builders.js:51` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `smarturl_add_instance(data, mform)` | form data | instance id | invalid link; invalid value; `protectedmissing` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_meta_value | create |
| files: poster, translation, intro | create |
