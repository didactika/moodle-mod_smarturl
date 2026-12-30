---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements catalogue

## Functional

| ID | Requirement | Priority | Origin | Confirmed by | Use cases |
| --- | --- | --- | --- | --- | --- |
| RF-001 | Open a resource and read its details, embedded, loaded on request or at its site. | Must | `view.php:60` | Product owner | UC-001 |
| RF-002 | Reach the site of a resource with an address built for the person and the course. | Must | `go.php:45` | Product owner | UC-002 |
| RF-003 | Use a resource without leaving the course page. | Must | `lib.php:417` | Product owner | UC-003 |
| RF-004 | See on the course page what a resource is, with a few details and a dialog with all. | Must | `lib.php:417` | Product owner | UC-004 |
| RF-005 | List the Smart URLs of a course. | Must | `index.php:34` | Product owner | UC-005 |
| RF-006 | Add a Smart URL with its link, look, variables, details and translations. | Must | `mod_form.php:63` | Product owner | UC-006 |
| RF-007 | Change each group of settings only with its capability. | Must | `mod_form.php:273` | Product owner | UC-007 |
| RF-008 | Delete a Smart URL with its details. | Must | `lib.php:269` | Product owner | UC-008 |
| RF-009 | See a draft before saving it, without recording anything. | Must | `preview.php:43` | Product owner | UC-009 |
| RF-010 | Fill in a link from a catalogue of resources. | Must | `mod_form.php:351` | Product owner | UC-010 |
| RF-011 | Duplicate, back up and restore a Smart URL with its files and details. | Must | `backup/moodle2/backup_smarturl_stepslib.php:31`, `backup/moodle2/restore_smarturl_stepslib.php:78` | Product owner | UC-011, UC-012 |
| RF-012 | Look through the categories, fields and variables of the site. | Must | `admin.php:29` | Product owner | UC-013 |
| RF-013 | Add, change and delete categories. | Must | `classes/form/schema_item.php:238` | Product owner | UC-014, UC-015, UC-016 |
| RF-014 | Add, change and delete resource fields, keeping stored values. | Must | `classes/form/schema_item.php:238` | Product owner | UC-017, UC-018, UC-019 |
| RF-015 | Add, change and delete URL variables. | Must | `classes/form/schema_item.php:238` | Product owner | UC-020, UC-021, UC-022 |
| RF-016 | Set what new resources start with. | Must | `settings.php:49` | Product owner | UC-023 |
| RF-017 | Enable and disable the installed extensions. | Must | `plugins.php:45` | Product owner | UC-024 |
| RF-018 | Replace URL activities with Smart URLs, keeping completion and restrictions. | Must | `cli/migrate_from_url.php:67` | Product owner | UC-025 |
| RF-019 | Give another system what it needs to edit resources and to try a link. | Must | `classes/external/get_editor_context.php:56`, `classes/external/preview_url.php:66` | Product owner | UC-026, UC-027 |
| RF-020 | Create, update and delete Smart URLs from another system. | Must | `classes/external/create_instances.php:97`, `classes/external/save_instances.php:53`, `classes/external/update_instances.php:92` | Product owner | UC-028, UC-029, UC-031, UC-032 |
| RF-021 | List the Smart URLs of courses from another system. | Must | `classes/external/get_instances.php:58` | Product owner | UC-030 |
| RF-022 | Write and search the details of a resource by web service. | Must | `classes/external/set_metadata.php:59`, `classes/external/get_metadata.php:60` | Product owner | UC-033, UC-034 |
| RF-023 | Let subplugins add players, field types and catalogues. | Must | `classes/local/url/player.php:26`, `classes/local/metadata/field_type.php:26`, `classes/local/catalogue/source.php:26` | Product owner | UC-035, UC-036, UC-037 |
| RF-024 | Let plugins add completion conditions. | Must | `classes/completion/rule_provider.php:27` | Product owner | UC-038 |
| RF-025 | Let other plugins offer the appearance fields in their forms. | Must | `classes/local/appearance_fields.php:35` | Product owner | UC-039 |

## Non-functional

| ID | Quality attribute | Requirement | Measure | Priority |
| --- | --- | --- | --- | --- |
| RNF-001 | Compatibility | The plugin works on Moodle 4.5 - 5.2, on PostgreSQL and MariaDB. | 10 automated test jobs, with PHP 8.1 - 8.4 (`version.php:33`). | Must |
| RNF-002 | Accessibility | The target is WCAG 2.2 AA. The catalogue page, a course page and the viewer pass the automated checks of WCAG 2.0 A and AA. | 3 Behat scenarios tagged `@accessibility`. | Must |
| RNF-003 | Privacy | The plugin stores no personal data and declares what a link may send to another site. Whoever administers the site chooses which personal data its links send. | 8 data fields declared (`classes/privacy/provider.php:48`). | Must |
| RNF-004 | Localisation | The interface is in English, Spanish, French, Italian and Portuguese. | 5 languages with 255 strings each. | Must |
| RNF-005 | Performance | The course page reads the resources and their details once per course. | One read per course (`lib.php:417`). | Should |

## Business rules

| ID | Rule | Origin |
| --- | --- | --- |
| RN-001 | A link is an `http` or `https` address with a host and no user, password or spaces, or a path of the site starting with one slash. Without a scheme, `https` is added. | `classes/local/url/resource_target.php:34` |
| RN-002 | Every \{\{key\}\} of a link and every parameter is replaced by the value for the person and the course, encoded for a URL. Nothing is replaced after `#`. | `classes/local/url/url_resolver.php:52` |
| RN-003 | A disabled variable is not offered in the form, and links that use it still take its value. A deleted variable arrives empty. | `classes/local/url/url_resolver.php:69` |
| RN-004 | A parameter row without a name is ignored. | `classes/local/url/url_resolver.php:141` |
| RN-005 | Each group of settings is frozen in the form and is not saved without its `mod/smarturl:edit*` capability. | `classes/local/field_access.php:46` |
| RN-006 | A saved presentation takes precedence over the old display mode. | `classes/local/presentation.php:57` |
| RN-007 | The automatic launch goes to the external site when the target is a plain link. | `view.php:58` |
| RN-008 | An address is embedded when a player or the built-in detection recognises it as media or a document; otherwise it is a link. | `classes/local/url/resource_target.php:64` |
| RN-009 | On the course page the description follows the Moodle option to show it there. | `lib.php:417` |
| RN-010 | A detail is checked and normalised by the type of its field when it is saved. Values already stored are not checked again. | `classes/local/metadata/field_types.php:57` |
| RN-011 | The values of a disabled field or category, and archived values, are kept and not shown. | `classes/local/metadata/metadata_repository.php:34` |
| RN-012 | Deleting a field keeps its values as details of their own under its key; if the field was disabled, hidden or in a disabled category, they are archived. | `classes/local/metadata/metadata_type_manager.php:121` |
| RN-013 | A private copy is served by Moodle and only to who may view the activity. | `lib.php:586` |
| RN-014 | The retired server delivery is not shown; saving the activity turns it into loading on request. | `classes/local/viewer_data.php:43` |
| RN-015 | Creating with an ID number that a Smart URL of the course already has returns that activity. | `classes/external/create_instances.php:97` |
| RN-016 | The migration deletes each URL activity it replaces. | `classes/local/migration/url_migrator.php:59` |
| RN-017 | The title and description follow the translation of the language of the person, when there is one. | `classes/local/activity_content.php:132` |
| RN-018 | Keys of fields and variables and names of categories are unique; a category name has at most 64 characters. | `classes/local/metadata/category_manager.php:81` |
| RN-019 | A disabled extension is not used. | `classes/plugininfo/smarturlplayer.php:45` |
| RN-020 | Player extensions are asked before the built-in detection. | `classes/local/url/resource_target.php:64` |
| RN-021 | A catalogue only copies a link and a name; addresses that are not valid or repeat are dropped. | `classes/local/catalogue/catalogue.php:54` |
| RN-022 | A backup carries the details by field key; the catalogue of the site is not in it. | `backup/moodle2/backup_smarturl_stepslib.php:31` |
| RN-023 | Deleting a category moves its fields to another one or leaves them disabled. | `classes/local/metadata/category_manager.php:112` |
| RN-024 | A field type key has 2 to 24 capitals, digits or underscores and cannot replace a built-in type. | `classes/local/metadata/field_types.php:35` |
| RN-025 | A completion rule of an extension is offered in the completion section and saved with the activity; saving with completion unlocked and no rule enabled removes the stored ones. | `classes/completion/rule_registry.php:33` |
