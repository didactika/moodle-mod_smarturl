---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Domain

## Purpose

A Smart URL is a resource of a course that lives at a web address. The domain is that resource, what says how it looks and where it goes, and the catalogue of the site that describes it.

## Hierarchy of entities

| Level | Meaning | Entities | Why they are here |
| --- | --- | --- | --- |
| 1 | Core | SmartUrl | Everything else describes it. |
| 2 | Structural | Presentation, ParameterBinding, MetadataValue | Each resource has them and they go with it. |
| 3 | Detail | Translation, UrlVariable, ResourceField, Category | They belong to the site or add to a resource. |
| 4 | Support | Extension, SiteDefaults | They change behaviour, not the content of a course. |

## Diagrams

![Domain model](./domain-model.svg)

![Domain model, names only](./domain-model-simple.svg)

## Entity dictionary

| Entity | Level | Definition | Key attributes | Omitted attributes and why |
| --- | --- | --- | --- | --- |
| SmartUrl | 1 | The activity: a resource that lives at a web address, in a course. | name, externalurl, intro, timemodified | Window size, frame proportion and duration: in the data model. |
| Presentation | 2 | How the resource looks on the course page, where it opens and how it is shown. | course, launch, viewer, poster, coursefields, viewerfields | Flags and sizes: read with the presentation. |
| ParameterBinding | 2 | A query parameter added to the link, with a variable or a fixed value. | param, mode, var, value | None. |
| MetadataValue | 2 | A detail of one resource: the value of a field or of a key of its own. | value_text, custom_key, archived, sortorder | Dates. |
| Translation | 3 | Title and description of a resource in one language. | lang, title, description | Text format. |
| UrlVariable | 3 | A named value that changes with the course or the person, for links. | shortname, source_type, source_key, enabled | Order and dates. |
| ResourceField | 3 | A field of the site that describes resources, with its type and priority. | shortname, datatype, display_priority, enabled | Icon, search and filter marks. |
| Category | 3 | A group of resource fields. | name, enabled, sortorder | None. |
| Extension | 4 | A subplugin that adds a player, a field type, a catalogue or a completion rule. | type, name, disabled | What each one holds is its own. |
| SiteDefaults | 4 | What a new activity starts with, and the file type icons. | defaultcoursestyle, defaultlaunch, defaultviewer, defaultposter, usemimeicons | Window size. |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | A link is an `http` or `https` address with a host and no user, password or spaces, or a path of the site starting with one slash. Without a scheme, `https` is added. |
| RN-002 | Every \{\{key\}\} of a link and every parameter is replaced by the value for the person and the course, encoded for a URL. Nothing is replaced after `#`. |
| RN-003 | A disabled variable is not offered in the form, and links that use it still take its value. A deleted variable arrives empty. |
| RN-004 | A parameter row without a name is ignored. |
| RN-005 | Each group of settings is frozen in the form and is not saved without its `mod/smarturl:edit*` capability. |
| RN-006 | A saved presentation takes precedence over the old display mode. |
| RN-007 | The automatic launch goes to the external site when the target is a plain link. |
| RN-008 | An address is embedded when a player or the built-in detection recognises it as media or a document; otherwise it is a link. |
| RN-009 | On the course page the description follows the Moodle option to show it there. |
| RN-010 | A detail is checked and normalised by the type of its field when it is saved. Values already stored are not checked again. |
| RN-011 | The values of a disabled field or category, and archived values, are kept and not shown. |
| RN-012 | Deleting a field keeps its values as details of their own under its key; if the field was disabled, hidden or in a disabled category, they are archived. |
| RN-013 | A private copy is served by Moodle and only to who may view the activity. |
| RN-014 | The retired server delivery is not shown; saving the activity turns it into loading on request. |
| RN-015 | Creating with an ID number that a Smart URL of the course already has returns that activity. |
| RN-016 | The migration deletes each URL activity it replaces. |
| RN-017 | The title and description follow the translation of the language of the person, when there is one. |
| RN-018 | Keys of fields and variables and names of categories are unique; a category name has at most 64 characters. |
| RN-019 | A disabled extension is not used. |
| RN-020 | Player extensions are asked before the built-in detection. |
| RN-021 | A catalogue only copies a link and a name; addresses that are not valid or repeat are dropped. |
| RN-022 | A backup carries the details by field key; the catalogue of the site is not in it. |
| RN-023 | Deleting a category moves its fields to another one or leaves them disabled. |
| RN-024 | A field type key has 2 to 24 capitals, digits or underscores and cannot replace a built-in type. |
| RN-025 | A completion rule of an extension is offered in the completion section and saved with the activity; saving with completion unlocked and no rule enabled removes the stored ones. |

## Lifecycles

![States of the entities](./entity-states/entity-states.svg)

![States of an extension](./entity-states/extension-states.svg)
