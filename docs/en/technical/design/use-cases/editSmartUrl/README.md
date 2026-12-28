---
id: DES-UC-007
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Change a Smart URL — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editSmartUrl/README.md) | [Analysis](../../../analysis/use-cases/editSmartUrl/README.md) | **Design** | [Implementation](../../../implementation/use-cases/editSmartUrl/README.md) | [Tests](../../../implementation/use-cases/editSmartUrl/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/editSmartUrl/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `mod_form::definition_after_data` | method | `mod_form.php:273` |
| `mod_form::keep_submitted_rows` | method | `mod_form.php:378` |
| `mod_form::validation` | method | `mod_form.php:412` |
| `smarturl_update_instance` | function | `lib.php:157` |
| `field_access::can_edit` | method | `classes/local/field_access.php:46` |
| `presentation::from_submission` | method | `classes/local/presentation.php:155` |
| `metadata_repository::replace_for_instance` | method | `classes/local/metadata/metadata_repository.php:34` |
| `metadata_repository::validate_for_instance` | method | `classes/local/metadata/metadata_repository.php:57` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `smarturl_update_instance(data, mform)` | form data | `true` | invalid link; invalid value; `protectedmissing` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| smarturl, smarturl_meta_value | update |
| files: poster, translation | update |
