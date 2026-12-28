---
id: MAP
status: draft
origin: code
sourceOfTruth: code
---

# Mapa del código

| Elemento del modelo | Tipo | Ubicación en el código | Verificado |
| --- | --- | --- | --- |
| `view.php` | página | `view.php:60` | sí |
| `presentation::for_instance` | método | `classes/local/presentation.php:57` | sí |
| `viewer_data::target` | método | `classes/local/viewer_data.php:41` | sí |
| `viewer_data::prepare` | método | `classes/local/viewer_data.php:62` | sí |
| `url_resolver::resolve` | método | `classes/local/url/url_resolver.php:37` | sí |
| `resource_target::describe` | método | `classes/local/url/resource_target.php:64` | sí |
| `smarturl_view` | función | `lib.php:624` | sí |
| `output\resource_page` | clase | `classes/output/resource_page.php:30` | sí |
| `external\track_view` | servicio web | `classes/external/track_view.php:56` | sí |
| `mod_smarturl/resource_view` | módulo AMD | `amd/src/resource_view.js:33` | sí |
| `go.php` | página | `go.php:45` | sí |
| `smarturl_cm_info_view` | función | `lib.php:417` | sí |
| `viewer_data::player_markup` | método | `classes/local/viewer_data.php:197` | sí |
| `mod_smarturl/course_preview` | módulo AMD | `amd/src/course_preview.js:16` | sí |
| `metadata_repository::for_instance` | método | `classes/local/metadata/metadata_repository.php:131` | sí |
| `mod_smarturl/resource_tools` | módulo AMD | `amd/src/resource_tools.js:15` | sí |
| `index.php` | página | `index.php:34` | sí |
| `mod_form::definition` | método | `mod_form.php:63` | sí |
| `mod_form::validation` | método | `mod_form.php:412` | sí |
| `mod_form::keep_submitted_rows` | método | `mod_form.php:378` | sí |
| `smarturl_add_instance` | función | `lib.php:78` | sí |
| `presentation::from_submission` | método | `classes/local/presentation.php:155` | sí |
| `activity_content::from_submission` | método | `classes/local/activity_content.php:75` | sí |
| `metadata_repository::replace_for_instance` | método | `classes/local/metadata/metadata_repository.php:34` | sí |
| `metadata_repository::prepare` | método | `classes/local/metadata/metadata_repository.php:69` | sí |
| `metadata_repository::validate_for_instance` | método | `classes/local/metadata/metadata_repository.php:57` | sí |
| `mod_smarturl/form_builders` | módulo AMD | `amd/src/form_builders.js:51` | sí |
| `mod_form::definition_after_data` | método | `mod_form.php:273` | sí |
| `smarturl_update_instance` | función | `lib.php:157` | sí |
| `presentation::legacy` | método | `classes/local/presentation.php:70` | sí |
| `field_access::can_edit` | método | `classes/local/field_access.php:46` | sí |
| `smarturl_delete_instance` | función | `lib.php:269` | sí |
| `preview.php` | página | `preview.php:43` | sí |
| `preview_draft::from_request` | método | `classes/local/preview_draft.php:47` | sí |
| `url_resolver::preview_sample` | método | `classes/local/url/url_resolver.php:122` | sí |
| `mod_smarturl/appearance_preview` | módulo AMD | `amd/src/appearance_preview.js:19` | sí |
| `mod_form::add_catalogue_picker` | método | `mod_form.php:351` | sí |
| `external\get_catalogue_resources` | servicio web | `classes/external/get_catalogue_resources.php:55` | sí |
| `catalogue::resources` | método | `classes/local/catalogue/catalogue.php:54` | sí |
| `local\catalogue\source` | interfaz | `classes/local/catalogue/source.php:26` | sí |
| `mod_smarturl/catalogue_picker` | módulo AMD | `amd/src/catalogue_picker.js:104` | sí |
| `backup_smarturl_activity_structure_step` | clase | `backup/moodle2/backup_smarturl_stepslib.php:31` | sí |
| `restore_smarturl_activity_structure_step` | clase | `backup/moodle2/restore_smarturl_stepslib.php:78` | sí |
| `admin.php` | página | `admin.php:29` | sí |
| `schema_catalogue::props` | método | `classes/local/metadata/schema_catalogue.php:143` | sí |
| `external\list_meta_types` | servicio web | `classes/external/list_meta_types.php:56` | sí |
| `external\list_param_defs` | servicio web | `classes/external/list_param_defs.php:56` | sí |
| `mod_smarturl/admin_config` | módulo AMD | `amd/src/admin_config.js:24` | sí |
| `schema_item::process_dynamic_submission` | método | `classes/form/schema_item.php:238` | sí |
| `category_manager::save` | método | `classes/local/metadata/category_manager.php:81` | sí |
| `category_manager::delete` | método | `classes/local/metadata/category_manager.php:112` | sí |
| `metadata_type_manager::save` | método | `classes/local/metadata/metadata_type_manager.php:58` | sí |
| `external\save_meta_type` | servicio web | `classes/external/save_meta_type.php:71` | sí |
| `metadata_type_manager::delete` | método | `classes/local/metadata/metadata_type_manager.php:121` | sí |
| `external\delete_meta_type` | servicio web | `classes/external/delete_meta_type.php:51` | sí |
| `param_def_manager::save` | método | `classes/local/metadata/param_def_manager.php:50` | sí |
| `external\save_param_def` | servicio web | `classes/external/save_param_def.php:65` | sí |
| `param_def_manager::delete` | método | `classes/local/metadata/param_def_manager.php:130` | sí |
| `external\delete_param_def` | servicio web | `classes/external/delete_param_def.php:51` | sí |
| `settings.php` | página | `settings.php:49` | sí |
| `plugins.php` | página | `plugins.php:45` | sí |
| `subplugins::register_settings` | método | `classes/local/subplugins.php:56` | sí |
| `cli/migrate_from_url.php` | script de consola | `cli/migrate_from_url.php:67` | sí |
| `url_migrator::run` | método | `classes/local/migration/url_migrator.php:59` | sí |
| `url_migrator::convert_legacy_parameters` | método | `classes/local/migration/url_migrator.php:370` | sí |
| `url_migrator::migrate` | método | `classes/local/migration/url_migrator.php:260` | sí |
| `course_module_actions::delete` | método | `classes/local/compat/course_module_actions.php:34` | sí |
| `external\get_editor_context` | servicio web | `classes/external/get_editor_context.php:56` | sí |
| `external\preview_url` | servicio web | `classes/external/preview_url.php:66` | sí |
| `url_resolver::preview` | método | `classes/local/url/url_resolver.php:52` | sí |
| `external\create_instances` | servicio web | `classes/external/create_instances.php:97` | sí |
| `external\save_instances` | servicio web | `classes/external/save_instances.php:53` | sí |
| `external\update_instances` | servicio web | `classes/external/update_instances.php:92` | sí |
| `external\get_instances` | servicio web | `classes/external/get_instances.php:58` | sí |
| `external\delete_instances` | servicio web | `classes/external/delete_instances.php:52` | sí |
| `external\set_metadata` | servicio web | `classes/external/set_metadata.php:59` | sí |
| `external\get_metadata` | servicio web | `classes/external/get_metadata.php:60` | sí |
| `local\url\player` | interfaz | `classes/local/url/player.php:26` | sí |
| `local\metadata\field_type` | interfaz | `classes/local/metadata/field_type.php:26` | sí |
| `field_types::extensions` | método | `classes/local/metadata/field_types.php:35` | sí |
| `completion\rule_provider` | interfaz | `classes/completion/rule_provider.php:27` | sí |
| `rule_registry::providers` | método | `classes/completion/rule_registry.php:33` | sí |
| `hook\collect_completion_rules` | hook | `classes/hook/collect_completion_rules.php:30` | sí |
| `hook\evaluate_completion_rule` | hook | `classes/hook/evaluate_completion_rule.php:28` | sí |
| `custom_completion::get_state` | método | `classes/completion/custom_completion.php:38` | sí |
| `mod_form::add_completion_rules` | método | `mod_form.php:215` | sí |
| `smarturl_extract_custom_completion_json` | función | `lib.php:748` | sí |
| `local\appearance_fields` | clase | `classes/local/appearance_fields.php:35` | sí |
