# Smart URL

Smart URL is a Moodle activity for websites, documents, images, audio, video, and other resources identified by a URL.

- Choose a link, card, or cover image for the course page.
- Open the activity, show a course preview, use a compact Moodle viewer in another tab or window, or visit the external site.
- Show a cover or embed a supported resource, followed by its description and selected metadata.
- Build links from site-managed variables and save translated titles and descriptions.
- Manage categories, metadata fields, variables, and defaults from site administration. Disable definitions to retain their values.
- Preview a draft before saving. The preview uses sample values for link variables.
- Integrate through Moodle web services and installed completion, player, and metadata-type subplugins.

## Administration

Open **Site administration → Plugins → Activity modules → Smart URL** for display defaults, popup dimensions, and file type icons. Follow **Smart URL configuration** to manage the catalogue.

Editing permissions use the standard Moodle capabilities. An integration with `mod/smarturl:manageexternal` creates, reads and updates Smart URLs through the web services. The plugin stores no external governance: an integration that manages activities uses the standard Moodle mechanisms (the idnumber of the course module, its availability, capabilities, and form elements frozen from the `coursemodule_standard_elements` callback). The parameter builder shows read-only when `externalurl` is frozen or `mod/smarturl:editurl` is prohibited on the module, and the metadata builder when `mod/smarturl:editmetadata` is. Moodle site administrators use their normal administrative access.

## Resource display

The viewer supports images, PDF, audio, video, and frame-compatible web pages. YouTube links are converted to a privacy-enhanced embed URL. Vimeo and other recognised media can use an installed Moodle media player. A resource that cannot be embedded can always be opened at its destination.

## Extensions

The component declares these Moodle subplugin types:

| Type | Installation path relative to `mod/smarturl` | Contract |
| --- | --- | --- |
| `smarturlcomp` | `completion/rule/<name>` | `completion\rule_provider` |
| `smarturlplayer` | `media/player/<name>` | `local\url\player` |
| `smarturlmeta` | `metadata/type/<name>` | `local\metadata\field_type` |
| `smarturlsource` | `catalogue/source/<name>` | `local\catalogue\source` |

An extension should declare a dependency on `mod_smarturl` and test its supported Moodle versions. Site configuration defines the meaning and visibility of metadata fields. A metadata extension supplies an additional field type.

## Integration

`mod_smarturl_get_editor_context` returns the effective editor catalogue in one request. `mod_smarturl_save_instances` accepts complete resources, with an independent result for each item. Existing creation, update, reading, and metadata operations remain available. Create and update accept presentation and translation data. Instance reads accept an optional lightweight metadata projection.

### Presentation

`create_instances`, `update_instances` and `save_instances` take the presentation of a resource as the JSON object `presentationjson`, and `get_instances` and `get_editor_context` return it. Every key is optional: a key that is left out keeps its stored value, or its default for a new resource.

| Key | Values | Default |
| --- | --- | --- |
| `course` | `LINK`, `CARD`, `IMAGE` | `LINK` |
| `launch` | `AUTO`, `ACTIVITY`, `VIEWERTAB`, `VIEWERWINDOW`, `EXTERNAL`, `EXTERNALTAB`, `EXTERNALWINDOW`, `INLINE` | `AUTO` |
| `viewer` | `AUTO`, `EMBED`, `POSTER`, `LINK`, `MODAL` | `AUTO` |
| `poster` | `AUTO`, `UPLOAD`, `URL`, `PROVIDER`, `NONE` | `AUTO` |
| `title`, `icon` | Booleans: whether a card shows the name and the icon of the activity | `true` |
| `play` | Boolean: a play button over the cover of audio and video | `false` |
| `deferred` | Boolean: the resource loads when someone opens it, after Moodle checks access | `false` |
| `coursefields`, `viewerfields` | `null` for the defaults, or the keys of the fields to show, in order | `null` |
| `cardwidth` | Width of a card or an image on the course page, as a percentage: `100`, `75`, `66`, `50`, `33` or `25` | `100` |
| `coverratio` | Proportion of the cover of a card or an image on the course page: `ORIGINAL` (the one of the image), `2:1`, `16:9`, `4:3`, `1:1` or `21:9` (the image is cropped to it) | `2:1` |

The description shows on the course page when the standard `showdescription` of the course module is on (the `showdescription` field of `create_instances` and `update_instances`). The `description` key of older presentations is still accepted and has no effect.

The module uses the [Didactika Moodle Design System](https://moodle-design.didactika.org/).

## Moodle compatibility

This distribution uses the Moodle 4.5-compatible Mustache and AMD interface. Check the release metadata for its declared Moodle range.

### Extensions

Open **Site administration → Plugins → Activity modules → Smart URL extensions** to enable or disable installed extensions and open their configuration pages. Smart URL recognises player, metadata type, catalogue source and completion rule extensions.

- [YouTube player](https://github.com/didactika/moodle-smarturlplayer_youtube)
- [ISBN metadata type](https://github.com/didactika/moodle-smarturlmeta_identifier)
- [Course link catalogue](https://github.com/didactika/moodle-smarturlsource_courseurls)

Choose the extension distribution for the installed Moodle line. Install each one inside its corresponding Smart URL subplugin directory.

### Loading on request

A resource with `deferred` in its presentation loads when the learner opens it: Moodle checks access and then hands the request to the source, so the destination is visible to the browser only after activation. The activity form no longer offers it; an activity keeps the value it has, and an integration can still set it through the web services.

## License

GNU GPL v3 or later. See [LICENSE](LICENSE).
