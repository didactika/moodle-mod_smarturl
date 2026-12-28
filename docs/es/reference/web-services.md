---
title: Servicios web
summary: Las funciones de Smart URL, sus parámetros y las capacidades que necesitan.
order: 40
---

El servicio **Smart URL External API** (`mod_smarturl`) reúne estas funciones y está restringido a sus usuarios autorizados. Consulte [Permitir que una integración gestione Smart URL](page:guides/administrators/let-an-integration-manage-smart-urls).

## Actividades

| Función | Parámetros | Devuelve | Necesita |
|---|---|---|---|
| `mod_smarturl_create_instances` | `instances[]`: `courseid`, `section`, `name`, `externalurl` y, opcionalmente, `idnumber`, `intro`, `showdescription`, `visible`, `displaymode`, `popupwidth`, `popupheight`, `aspectratio`, `thumbnailurl`, `durationseconds`, `completion`, `completionview`, `completionexpected`, `availability`, `presentationjson`, `translationsjson`, `parametersjson`, `metadata[]` (`key`, `value`) | `cmid`, `smarturlid`, `idnumber`, `created`; un número de ID existente devuelve `created=false` | `manageexternal`, `addinstance` |
| `mod_smarturl_update_instances` | `instances[]`: `cmid` y cualquiera de los campos anteriores; solo cambian los enviados, y `metadata` sustituye los datos; `displaymode` sin `presentationjson` fija además dónde se abre el recurso y la vista del visor | Resultado de cada elemento | `manageexternal` |
| `mod_smarturl_delete_instances` | `cmids[]` | `cmid`, `deleted` | `manageexternal` |
| `mod_smarturl_get_instances` | `courseids[]`, `page`, `perpage` (1 a 200, 50 por defecto), `includedetails` | Actividades | `manageexternal` |
| `mod_smarturl_save_instances` | `items[]` (hasta 100): `reference`, `data` (JSON de un elemento de creación o actualización); un elemento cuyo número de ID existe en el curso lo actualiza | `reference`, `cmid`, `saved`, `error` de cada elemento | `manageexternal` |
| `mod_smarturl_get_editor_context` | `courseid`, `cmid` (0 para una nueva) | El catálogo en JSON | Gestionar actividades en la actividad, o `addinstance` en el curso |

## Datos, vistas y catálogos

| Función | Parámetros | Necesita |
|---|---|---|
| `mod_smarturl_get_metadata` | `cmid`, `query`, `group`, `page`, `perpage`; no incluye los campos ocultos | `view` |
| `mod_smarturl_set_metadata` | `cmid`, `entries[]`, `mode` (`replace` o `merge`) | `manageexternal` o `editmetadata` |
| `mod_smarturl_track_view` | `cmid`, `fromviewer` | `view` |
| `mod_smarturl_get_catalogue_resources` | `courseid`, `cmid`, `catalogue`; devuelve `title`, `url`, `host`, `description` | `editurl`, y `addinstance` para una actividad nueva |

## Catálogo de campos y variables

| Función | Parámetros | Necesita |
|---|---|---|
| `mod_smarturl_list_meta_types` | `enabledonly`, `page`, `perpage` | `manageschema`, `manageexternal` o `addinstance` a nivel de sistema |
| `mod_smarturl_save_meta_type` | `id`, `shortname`, `name`, `description`, `group_name`, `datatype`, `display_priority` (`PRIMARY`, `SECONDARY`, `HIDDEN`), `searchable`, `filterable`, `enabled`, `categoryid` | `manageschema` |
| `mod_smarturl_delete_meta_type` | `id` | `manageschema` |
| `mod_smarturl_list_param_defs` | `enabledonly`, `page`, `perpage` | Como `list_meta_types` |
| `mod_smarturl_save_param_def` | `id`, `shortname`, `name`, `description`, `source_type`, `source_key`, `default_query_param`, `enabled` | `manageschema` |
| `mod_smarturl_delete_param_def` | `id` | `manageschema` |
| `mod_smarturl_preview_url` | `template`, `courseid`, `bindings[]` (`param`, `mode` `def` o `static`, `var`, `value`); devuelve la dirección resuelta | `manageschema` |

Las capacidades son `mod/smarturl:<nombre>`.

## Valores de presentación

`presentationjson` admite `course` (`LINK`, `CARD`, `IMAGE`), `launch` (`AUTO`, `ACTIVITY`, `VIEWERTAB`, `VIEWERWINDOW`, `EXTERNAL`, `EXTERNALTAB`, `EXTERNALWINDOW`, `INLINE`), `viewer` (`AUTO`, `EMBED`, `POSTER`, `LINK`, `MODAL`), `poster` (`AUTO`, `UPLOAD`, `URL`, `PROVIDER`, `NONE`), `title`, `icon`, `play`, `deferred`, `coursefields`, `viewerfields`, `cardwidth` y `coverratio`.
