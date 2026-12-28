---
id: MAP
status: draft
origin: code
sourceOfTruth: code
---

# Code map

| Model element | Kind | Code location | Verified |
| --- | --- | --- | --- |
| `view.php` | page | `view.php:60` | yes |
| `presentation::for_instance` | method | `classes/local/presentation.php:57` | yes |
| `viewer_data::target` | method | `classes/local/viewer_data.php:41` | yes |
| `viewer_data::prepare` | method | `classes/local/viewer_data.php:62` | yes |
| `url_resolver::resolve` | method | `classes/local/url/url_resolver.php:37` | yes |
| `resource_target::describe` | method | `classes/local/url/resource_target.php:64` | yes |
| `smarturl_view` | function | `lib.php:624` | yes |
| `output\resource_page` | class | `classes/output/resource_page.php:30` | yes |
| `external\track_view` | web service | `classes/external/track_view.php:56` | yes |
| `mod_smarturl/resource_view` | AMD module | `amd/src/resource_view.js:33` | yes |
| `go.php` | page | `go.php:45` | yes |
| `smarturl_cm_info_view` | function | `lib.php:417` | yes |
| `viewer_data::player_markup` | method | `classes/local/viewer_data.php:197` | yes |
| `mod_smarturl/course_preview` | AMD module | `amd/src/course_preview.js:16` | yes |
| `metadata_repository::for_instance` | method | `classes/local/metadata/metadata_repository.php:131` | yes |
| `mod_smarturl/resource_tools` | AMD module | `amd/src/resource_tools.js:15` | yes |
| `index.php` | page | `index.php:34` | yes |
| `mod_form::definition` | method | `mod_form.php:63` | yes |
| `mod_form::validation` | method | `mod_form.php:412` | yes |
| `mod_form::keep_submitted_rows` | method | `mod_form.php:378` | yes |
| `smarturl_add_instance` | function | `lib.php:78` | yes |
| `presentation::from_submission` | method | `classes/local/presentation.php:155` | yes |
| `activity_content::from_submission` | method | `classes/local/activity_content.php:75` | yes |
| `metadata_repository::replace_for_instance` | method | `classes/local/metadata/metadata_repository.php:34` | yes |
| `metadata_repository::prepare` | method | `classes/local/metadata/metadata_repository.php:69` | yes |
| `metadata_repository::validate_for_instance` | method | `classes/local/metadata/metadata_repository.php:57` | yes |
| `mod_smarturl/form_builders` | AMD module | `amd/src/form_builders.js:51` | yes |
| `mod_form::definition_after_data` | method | `mod_form.php:273` | yes |
| `smarturl_update_instance` | function | `lib.php:157` | yes |
| `presentation::legacy` | method | `classes/local/presentation.php:70` | yes |
| `field_access::can_edit` | method | `classes/local/field_access.php:46` | yes |
| `smarturl_delete_instance` | function | `lib.php:269` | yes |
| `preview.php` | page | `preview.php:43` | yes |
| `preview_draft::from_request` | method | `classes/local/preview_draft.php:47` | yes |
| `url_resolver::preview_sample` | method | `classes/local/url/url_resolver.php:122` | yes |
| `mod_smarturl/appearance_preview` | AMD module | `amd/src/appearance_preview.js:19` | yes |
| `mod_form::add_catalogue_picker` | method | `mod_form.php:351` | yes |
| `external\get_catalogue_resources` | web service | `classes/external/get_catalogue_resources.php:55` | yes |
| `catalogue::resources` | method | `classes/local/catalogue/catalogue.php:54` | yes |
| `local\catalogue\source` | interface | `classes/local/catalogue/source.php:26` | yes |
| `mod_smarturl/catalogue_picker` | AMD module | `amd/src/catalogue_picker.js:104` | yes |
| `backup_smarturl_activity_structure_step` | class | `backup/moodle2/backup_smarturl_stepslib.php:31` | yes |
| `restore_smarturl_activity_structure_step` | class | `backup/moodle2/restore_smarturl_stepslib.php:78` | yes |
| `admin.php` | page | `admin.php:29` | yes |
| `schema_catalogue::props` | method | `classes/local/metadata/schema_catalogue.php:143` | yes |
| `external\list_meta_types` | web service | `classes/external/list_meta_types.php:56` | yes |
| `external\list_param_defs` | web service | `classes/external/list_param_defs.php:56` | yes |
| `mod_smarturl/admin_config` | AMD module | `amd/src/admin_config.js:24` | yes |
| `schema_item::process_dynamic_submission` | method | `classes/form/schema_item.php:238` | yes |
| `category_manager::save` | method | `classes/local/metadata/category_manager.php:81` | yes |
| `category_manager::delete` | method | `classes/local/metadata/category_manager.php:112` | yes |
| `metadata_type_manager::save` | method | `classes/local/metadata/metadata_type_manager.php:58` | yes |
| `external\save_meta_type` | web service | `classes/external/save_meta_type.php:71` | yes |
| `metadata_type_manager::delete` | method | `classes/local/metadata/metadata_type_manager.php:121` | yes |
| `external\delete_meta_type` | web service | `classes/external/delete_meta_type.php:51` | yes |
| `param_def_manager::save` | method | `classes/local/metadata/param_def_manager.php:50` | yes |
| `external\save_param_def` | web service | `classes/external/save_param_def.php:65` | yes |
| `param_def_manager::delete` | method | `classes/local/metadata/param_def_manager.php:130` | yes |
| `external\delete_param_def` | web service | `classes/external/delete_param_def.php:51` | yes |
| `settings.php` | page | `settings.php:49` | yes |
| `plugins.php` | page | `plugins.php:45` | yes |
| `subplugins::register_settings` | method | `classes/local/subplugins.php:56` | yes |
| `cli/migrate_from_url.php` | CLI script | `cli/migrate_from_url.php:67` | yes |
| `url_migrator::run` | method | `classes/local/migration/url_migrator.php:59` | yes |
| `url_migrator::convert_legacy_parameters` | method | `classes/local/migration/url_migrator.php:370` | yes |
| `url_migrator::migrate` | method | `classes/local/migration/url_migrator.php:260` | yes |
| `course_module_actions::delete` | method | `classes/local/compat/course_module_actions.php:34` | yes |
| `external\get_editor_context` | web service | `classes/external/get_editor_context.php:56` | yes |
| `external\preview_url` | web service | `classes/external/preview_url.php:66` | yes |
| `url_resolver::preview` | method | `classes/local/url/url_resolver.php:52` | yes |
| `external\create_instances` | web service | `classes/external/create_instances.php:97` | yes |
| `external\save_instances` | web service | `classes/external/save_instances.php:53` | yes |
| `external\update_instances` | web service | `classes/external/update_instances.php:92` | yes |
| `external\get_instances` | web service | `classes/external/get_instances.php:58` | yes |
| `external\delete_instances` | web service | `classes/external/delete_instances.php:52` | yes |
| `external\set_metadata` | web service | `classes/external/set_metadata.php:59` | yes |
| `external\get_metadata` | web service | `classes/external/get_metadata.php:60` | yes |
| `local\url\player` | interface | `classes/local/url/player.php:26` | yes |
| `local\metadata\field_type` | interface | `classes/local/metadata/field_type.php:26` | yes |
| `field_types::extensions` | method | `classes/local/metadata/field_types.php:35` | yes |
| `completion\rule_provider` | interface | `classes/completion/rule_provider.php:27` | yes |
| `rule_registry::providers` | method | `classes/completion/rule_registry.php:33` | yes |
| `hook\collect_completion_rules` | hook | `classes/hook/collect_completion_rules.php:30` | yes |
| `hook\evaluate_completion_rule` | hook | `classes/hook/evaluate_completion_rule.php:28` | yes |
| `custom_completion::get_state` | method | `classes/completion/custom_completion.php:38` | yes |
| `mod_form::add_completion_rules` | method | `mod_form.php:215` | yes |
| `smarturl_extract_custom_completion_json` | function | `lib.php:748` | yes |
| `local\appearance_fields` | class | `classes/local/appearance_fields.php:35` | yes |
