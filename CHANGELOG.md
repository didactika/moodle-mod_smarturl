# Changelog

All notable changes to this project will be documented in this file.

## [1.0.0-m405] - 2026-11-26

### Added
- The plugin follows the Didactika design system where the two differed: icon-only buttons (the button that launches a resource over its cover, the quick actions of a list, the cross of a search or a filter and the close button of a dialog) are rounded squares, the large ones 2.75rem tall; the pager of the catalogue has the four arrows of the system (first, previous, next and last page) and says "Rows per page"; the cover of a resource keeps the same corners wherever the course page puts it. Strings that nothing uses any more are gone.
- Nothing changes the markup of Moodle, so an update of Moodle cannot break the plugin: the settings pages of Smart URL and of its extensions, the activity form and the dialogs of the catalogue are drawn by Moodle and take the look of the Didactika design system (sections, rows apart by a line, switches, the fields, selects, checkboxes and radios of the system) through CSS scoped to the pages of the plugin; the form shows the size of a window only for the launches that open one through `hideIf`. A resource that hides the name or the icon of its activity draws its own head in its content (Moodle draws no link for it), and the button of its information sits beside its name there, or under the name Moodle draws, instead of being moved into the markup of the course page.
- Initial release of `mod_smarturl` for Moodle 4.5 (`MOODLE_405_STABLE` line).
- Normalized database schema for activity instances, dynamic URL parameter definitions, configurable metadata types, and high-volume metadata values.
- Native `moodleform_mod` with granular capabilities.
- Didactika Design System UI implemented with Mustache templates and ES6 AMD modules (`resource_view` and `admin_config`).
- Extensible completion architecture via `smarturlcomp_*` subplugins and PSR-14 hooks.
- Full external REST Web Services, backup/restore, Privacy API, PHPUnit tests, and selective event-emitting `cli/migrate_from_url.php`.

- Add independent course and viewer presentations, including a compact external tab and window.
- Render audio, documents, images, websites, and normalised YouTube links.
- Add categories, draft previews, translated content, site defaults, and file type icon controls.
- Manage installed player, metadata, catalogue and completion extensions from site administration.
- Consolidate editor reads and batch resource writes while preserving existing integration calls.
- Load external resources on click after Moodle checks access.
- Show the description in the course information dialog and group metadata on the resource page.
- Stop showing the integration that manages a resource and its count of protected fields on the resource page: they are for the integration, not for teachers or students; an image card now opens the details chosen for the course page from its information button.
- Store no external governance: no policy table, field locks, revisions or override events. An integration governs a Smart URL through standard Moodle mechanisms (idnumber, availability, capabilities and form elements frozen from `coursemodule_standard_elements`); the parameter builder shows read-only when `externalurl` is frozen, and each builder when its capability is prohibited on the module. The web services take and return the standard `availability` of the course module, and `create_instances` returns the existing activity of an idnumber instead of creating it again.
