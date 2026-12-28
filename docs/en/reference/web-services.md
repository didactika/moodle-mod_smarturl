---
title: Web services
summary: The functions of Smart URL, their parameters and the capabilities they need.
order: 40
---

The service **Smart URL External API** (`mod_smarturl`) holds these functions and is restricted to its authorised users. See [Let an integration manage Smart URLs](page:guides/administrators/let-an-integration-manage-smart-urls).

## Activities

| Function | Parameters | Returns | Needs |
|---|---|---|---|
| `mod_smarturl_create_instances` | `instances[]`: `courseid`, `section`, `name`, `externalurl`, and optionally `idnumber`, `intro`, `showdescription`, `visible`, `displaymode`, `popupwidth`, `popupheight`, `aspectratio`, `thumbnailurl`, `durationseconds`, `completion`, `completionview`, `completionexpected`, `availability`, `presentationjson`, `translationsjson`, `parametersjson`, `metadata[]` (`key`, `value`) | `cmid`, `smarturlid`, `idnumber`, `created`; an existing ID number returns `created=false` | `manageexternal`, `addinstance` |
| `mod_smarturl_update_instances` | `instances[]`: `cmid` and any of the fields above; only the ones sent change, and `metadata` replaces the details; `displaymode` without `presentationjson` also sets where the resource opens and its viewer layout | Result per item | `manageexternal` |
| `mod_smarturl_delete_instances` | `cmids[]` | `cmid`, `deleted` | `manageexternal` |
| `mod_smarturl_get_instances` | `courseids[]`, `page`, `perpage` (1 to 200, default 50), `includedetails` | Activities | `manageexternal` |
| `mod_smarturl_save_instances` | `items[]` (up to 100): `reference`, `data` (JSON of one create or update item); an item whose ID number exists in the course updates it | `reference`, `cmid`, `saved`, `error` per item | `manageexternal` |
| `mod_smarturl_get_editor_context` | `courseid`, `cmid` (0 for a new one) | The catalogue as JSON | Manage activities on the activity, or `addinstance` in the course |

## Details, views and catalogues

| Function | Parameters | Needs |
|---|---|---|
| `mod_smarturl_get_metadata` | `cmid`, `query`, `group`, `page`, `perpage`; hidden fields are left out | `view` |
| `mod_smarturl_set_metadata` | `cmid`, `entries[]`, `mode` (`replace` or `merge`) | `manageexternal` or `editmetadata` |
| `mod_smarturl_track_view` | `cmid`, `fromviewer` | `view` |
| `mod_smarturl_get_catalogue_resources` | `courseid`, `cmid`, `catalogue`; returns `title`, `url`, `host`, `description` | `editurl`, and `addinstance` for a new activity |

## Catalogue of fields and variables

| Function | Parameters | Needs |
|---|---|---|
| `mod_smarturl_list_meta_types` | `enabledonly`, `page`, `perpage` | `manageschema`, `manageexternal` or `addinstance` at system level |
| `mod_smarturl_save_meta_type` | `id`, `shortname`, `name`, `description`, `group_name`, `datatype`, `display_priority` (`PRIMARY`, `SECONDARY`, `HIDDEN`), `searchable`, `filterable`, `enabled`, `categoryid` | `manageschema` |
| `mod_smarturl_delete_meta_type` | `id` | `manageschema` |
| `mod_smarturl_list_param_defs` | `enabledonly`, `page`, `perpage` | As `list_meta_types` |
| `mod_smarturl_save_param_def` | `id`, `shortname`, `name`, `description`, `source_type`, `source_key`, `default_query_param`, `enabled` | `manageschema` |
| `mod_smarturl_delete_param_def` | `id` | `manageschema` |
| `mod_smarturl_preview_url` | `template`, `courseid`, `bindings[]` (`param`, `mode` `def` or `static`, `var`, `value`); returns the resolved address | `manageschema` |

Capabilities are `mod/smarturl:<name>`.

## Presentation values

`presentationjson` accepts `course` (`LINK`, `CARD`, `IMAGE`), `launch` (`AUTO`, `ACTIVITY`, `VIEWERTAB`, `VIEWERWINDOW`, `EXTERNAL`, `EXTERNALTAB`, `EXTERNALWINDOW`, `INLINE`), `viewer` (`AUTO`, `EMBED`, `POSTER`, `LINK`, `MODAL`), `poster` (`AUTO`, `UPLOAD`, `URL`, `PROVIDER`, `NONE`), `title`, `icon`, `play`, `deferred`, `coursefields`, `viewerfields`, `cardwidth` and `coverratio`.
