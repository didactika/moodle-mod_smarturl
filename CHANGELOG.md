# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

## [1.0.4-m405] - 2026-12-28

### Fixed
- The Spanish interface addresses the person as *usted* everywhere; some texts used *tú*.
- The text of a warning reads on its yellow tint: its contrast reaches the 4.5:1 that WCAG 2 AA asks for.

## [1.0.3-m405] - 2026-12-28

### Fixed
- A metadata value its field type does not accept is reported in the **Resource details** section of the activity form, which keeps what was typed, instead of an error page. The web services refuse it before writing anything.
- The preview of the activity form shows a link with a `{{variable}}` written inside the address, with a sample value, instead of an invalid address.
- The last custom completion rule of an activity can be removed.
- `displaymode` of `mod_smarturl_update_instances` also changes where the resource opens and the viewer layout of an activity with a saved presentation, unless `presentationjson` comes with it.
- The migration of URL activities maps every parameter variable that has an equivalent, including the course module id and the address of the site; the full name of the site is no longer mapped to its address. A URL with a parameter that has no equivalent is left as it is and reported, and a failure leaves the URL as it was, is reported and does not stop the rest.
- The help of the field selection and the description of `mod_smarturl_delete_instances` say what they do.

### Removed
- The capabilities `mod/smarturl:reorder`, `mod/smarturl:movesection` and `mod/smarturl:delete`, and the events `resource_moved` and `section_reordered`, which nothing used.
- The names of two field types that do not exist.

## [1.0.2-m405] - 2026-12-02

### Fixed
- The activity form offers again the resources of the catalogue extensions (such as Course links), which 1.0.0 left out by mistake. A **Choose a resource...** button under the link opens them in a dialog, as the file picker of Moodle opens its repositories: the catalogues on one side and, on the other, the resources of the one chosen with their link and description and a search. The resources of a catalogue are loaded when it is opened, through the new web service `mod_smarturl_get_catalogue_resources`. Choosing one copies its link, and its title when the title is empty; the Smart URL is not linked to the resource. The button is shown when at least one catalogue is enabled and the link can be edited.
- A metadata type extension that is disabled stops being offered and checking values at once, also within the run that disabled it: Smart URL no longer keeps the types it found earlier in the same run, which in a test run, a scheduled task or a script could still list a disabled type and validate its values.
- The **Field type** of a resource field shows each metadata type extension by the name the extension gives it, translated, instead of its code.

## [1.0.1-m405] - 2026-12-02

### Fixed
- A player extension can name the browser features its player needs besides autoplay and full screen (the key `allow` of the target it describes, such as `encrypted-media` or `gyroscope`), and the frame that holds it lends them, also when the resource loads on request. Videos with DRM and 360° videos of a player that asks for them play inside the activity; any other frame lends autoplay and full screen only, as before.
- Covers and images of other sites always tell them the site that shows them, whatever the referrer policy of the site, so the thumbnails of hosts that refuse direct access, such as a Bunny Stream library, load.

## [1.0.0-m405] - 2026-11-26

### Changed
- The preview of the activity form reads each field of the draft with its own type instead of one raw JSON parameter; the retired delivery page is removed; the form builders take every text from the language strings.
- The appearance fields of the activity form are a public class, `mod_smarturl\local\appearance_fields`, that any Moodle form editing a Smart URL can use: the same options, defaults and rules, and its uploaded cover through `save_poster()`.
- The lists the selects of the plugin open take the measures and states of the select menu of the design system, and the dialogs of the plugin scroll only inside their body.
- A resource of the link layout looks exactly like an activity of Moodle on the course page: Moodle draws its icon and its name, with no head of its own, no launch button and no information button. Under them go the description, when **Display description on course page** (the standard setting of Moodle, now the one control of the description for every layout) is on, and up to three metadata as soft badges, with a badge that counts the rest and opens all of them, grouped, in a Moodle dialog. An activity whose presentation said to show the description keeps showing it after the upgrade.
- Cards and images take a width on the course page (25 to 100 % of the activity, 100 % by default) and a proportion for their cover (the one of the image, or 2:1 as before, 16:9, 4:3, 1:1 or 21:9), shown in the form only for those layouts and in the appearance preview. They are stored in the presentation as the optional keys `cardwidth` and `coverratio`.
- The information dialog of a resource is titled with the resource and reads as a record: the description first, then each group with its title and its details side by side, lists of values as badges, with no cards; the page of a resource shows its details the same way.
- The information button over a cover is a rounded square, and the launch button over a cover takes a deeper primary under the pointer instead of turning white.
- The selects of the activity form, of the settings pages of Smart URL and of its extensions and of the dialogs of the catalogue open the menu of the design system again, as a progressive enhancement: the select of Moodle stays in place and keeps its value, its events and its validation. The checkboxes of the dialogs of the catalogue take the look of the system, as their page is now matched by its real id.
- The catalogue opens on its first tab, Categories, and its dialogs follow a logical order: name, key and description; category and type, or source; priority, a short display order and the options as a group.
- The extensions page lays out every table with the same columns, enables or disables an extension with a switch and shows the settings button only for an extension that has settings.
- **Load on click** is no longer offered in the activity form; an activity keeps the value it has, and one that used the retired server delivery moves to loading on request when it is saved.
- An action of a row that a person cannot use is not shown: a read-only builder has no row actions and the preview draws its buttons as pictures. The controls of a list stay in their place and are disabled while they cannot act: the arrows of a pager that lead nowhere and the button that clears the filters while nothing narrows the list.
- Strings that nothing used are gone, and the Spanish translation is complete.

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
