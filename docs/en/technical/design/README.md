---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Design

## Architecture

Smart URL is an activity module of Moodle. Pages, web services, forms and the callbacks of `lib.php` are thin entry points; the classes of `classes/local` build links, presentation and details. Four subplugin types and two hooks add behaviour. The interface in the browser is React: the output classes pass their properties to the components of `js/esm/src`.

[Project configuration](./project-configuration.md)

## Extension points

| Point | Contract | Found by | Filled by |
| --- | --- | --- | --- |
| Player (`smarturlplayer`) | `classes/local/url/player.php:26` | `classes/local/url/resource_target.php:64` | `smarturlplayer_youtube`, `smarturlplayer_bunny` |
| Field type (`smarturlmeta`) | `classes/local/metadata/field_type.php:26` | `classes/local/metadata/field_types.php:35` | `smarturlmeta_identifier` |
| Catalogue (`smarturlsource`) | `classes/local/catalogue/source.php:26` | `classes/local/catalogue/catalogue.php:34` | `smarturlsource_courseurls` |
| Completion rule (`smarturlcomp`) | `classes/completion/rule_provider.php:27` | `classes/completion/rule_registry.php:33` | none published |
| Hooks | `classes/hook/collect_completion_rules.php:30`, `classes/hook/evaluate_completion_rule.php:28` | `classes/completion/rule_registry.php:33` | any plugin |
| Appearance fields | `classes/local/appearance_fields.php:35` | called by the other plugin | any plugin |

## Design classes

![Packages](./class-diagram.svg)

![Viewing](./class-diagram-viewing.svg)

![Authoring](./class-diagram-authoring.svg)

![Catalogue](./class-diagram-catalogue.svg)

![Extension points](./class-diagram-extension.svg)

## Components

![Components](./components/components.svg)

## Data model

![Data model](./data-model/data-model.svg)

## Deployment

![Deployment](./deployment/deployment.svg)

## Use-case realizations

| ID | Use case | Sequence |
| --- | --- | --- |
| UC-001 | Open a resource | [openResource](./use-cases/openResource/README.md) |
| UC-002 | Open a resource on its site | [openDestination](./use-cases/openDestination/README.md) |
| UC-003 | Show a resource inside the course page | [showResourceInCourse](./use-cases/showResourceInCourse/README.md) |
| UC-004 | Read the details of a resource on the course page | [openResourceDetails](./use-cases/openResourceDetails/README.md) |
| UC-005 | See the Smart URLs of a course | [openSmartUrls](./use-cases/openSmartUrls/README.md) |
| UC-006 | Add a Smart URL | [createSmartUrl](./use-cases/createSmartUrl/README.md) |
| UC-007 | Change a Smart URL | [editSmartUrl](./use-cases/editSmartUrl/README.md) |
| UC-008 | Delete a Smart URL | [deleteSmartUrl](./use-cases/deleteSmartUrl/README.md) |
| UC-009 | Preview a Smart URL before saving | [previewSmartUrl](./use-cases/previewSmartUrl/README.md) |
| UC-010 | Choose the link from a catalogue | [chooseCatalogueResource](./use-cases/chooseCatalogueResource/README.md) |
| UC-011 | Duplicate a Smart URL | [duplicateSmartUrl](./use-cases/duplicateSmartUrl/README.md) |
| UC-012 | Restore a Smart URL from a backup | [restoreSmartUrl](./use-cases/restoreSmartUrl/README.md) |
| UC-013 | Look through the catalogue of the site | [openCatalogue](./use-cases/openCatalogue/README.md) |
| UC-014 | Add a category | [createCategory](./use-cases/createCategory/README.md) |
| UC-015 | Change a category | [editCategory](./use-cases/editCategory/README.md) |
| UC-016 | Delete a category | [deleteCategory](./use-cases/deleteCategory/README.md) |
| UC-017 | Add a resource field | [createField](./use-cases/createField/README.md) |
| UC-018 | Change a resource field | [editField](./use-cases/editField/README.md) |
| UC-019 | Delete a resource field | [deleteField](./use-cases/deleteField/README.md) |
| UC-020 | Add a URL variable | [createVariable](./use-cases/createVariable/README.md) |
| UC-021 | Change a URL variable | [editVariable](./use-cases/editVariable/README.md) |
| UC-022 | Delete a URL variable | [deleteVariable](./use-cases/deleteVariable/README.md) |
| UC-023 | Set the display defaults | [setDisplayDefaults](./use-cases/setDisplayDefaults/README.md) |
| UC-024 | Enable or disable an extension | [changeExtensionStatus](./use-cases/changeExtensionStatus/README.md) |
| UC-025 | Migrate URL activities | [migrateUrlActivities](./use-cases/migrateUrlActivities/README.md) |
| UC-026 | Read what an editor of resources needs | [readEditorContext](./use-cases/readEditorContext/README.md) |
| UC-027 | Check how a link is built | [resolveLink](./use-cases/resolveLink/README.md) |
| UC-028 | Create Smart URLs by web service | [createSmartUrlsByService](./use-cases/createSmartUrlsByService/README.md) |
| UC-029 | Save a batch of Smart URLs | [saveSmartUrlBatch](./use-cases/saveSmartUrlBatch/README.md) |
| UC-030 | List the Smart URLs of courses | [listSmartUrlsByService](./use-cases/listSmartUrlsByService/README.md) |
| UC-031 | Update Smart URLs by web service | [updateSmartUrlsByService](./use-cases/updateSmartUrlsByService/README.md) |
| UC-032 | Delete Smart URLs by web service | [deleteSmartUrlsByService](./use-cases/deleteSmartUrlsByService/README.md) |
| UC-033 | Set the details of a resource | [setResourceDetails](./use-cases/setResourceDetails/README.md) |
| UC-034 | Search the details of a resource | [searchResourceDetails](./use-cases/searchResourceDetails/README.md) |
| UC-035 | Add a player for a kind of media | [addPlayer](./use-cases/addPlayer/README.md) |
| UC-036 | Add a type of resource field | [addFieldType](./use-cases/addFieldType/README.md) |
| UC-037 | Add a resource catalogue | [addCatalogue](./use-cases/addCatalogue/README.md) |
| UC-038 | Add a completion condition | [addCompletionRule](./use-cases/addCompletionRule/README.md) |
| UC-039 | Offer the appearance fields in another form | [reuseAppearance](./use-cases/reuseAppearance/README.md) |
