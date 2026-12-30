<div align="center">

<img src="docs/_assets/icon.svg" width="96" alt="Smart URL icon">

# Smart URL for Moodle

*A URL activity that shows the resource inside Moodle, describes it and builds its link for each learner*

[![Release](https://img.shields.io/github/v/release/didactika/moodle-mod_smarturl?filter=v*-m503&style=flat-square)](https://github.com/didactika/moodle-mod_smarturl/releases)
[![Moodle](https://img.shields.io/badge/Moodle-5.3-f98012?style=flat-square&logo=moodle&logoColor=white)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777bb4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL_v3-blue?style=flat-square)](LICENSE)

[Overview](#overview) • [Installation](#installation) • [Usage](#usage) • [URL variables](#url-variables) • [Configuration](#configuration) • [Extensions](#extensions) • [Web service API](#web-service-api) • [Migrating from URL](#migrating-from-url) • [Development](#development) • [Troubleshooting](#troubleshooting)

</div>

Smart URL (**mod_smarturl**) is a Moodle activity for websites, documents, images, audio, video and any other resource that lives at a URL. Where the standard URL activity is a link, Smart URL decides how the resource looks on the course page, where it opens and how it is shown once opened: as a card with a cover, embedded in the activity, in a compact viewer in another tab or window, or straight on the external site. Each resource carries the details a site defines for it (author, language, licence, level…), its link can take values of the course and of the learner who opens it, and its title and description can be translated.

## Overview

- **Three course layouts**: the standard activity **Link**, a **Card** with a cover and its details below, or **Image only**. Cards and images take a width (25 to 100 % of the activity) and a cover proportion (the original one, 2:1, 16:9, 4:3, 1:1 or 21:9).
- **Eight ways to open**: the activity page, a viewer tab or window without course navigation, the external site in the same tab, a new tab or a window, or **In the course**, below the activity on the course page. **Automatic** picks the activity page when the resource can be shown there and the external site when it cannot.
- **A viewer for each kind of resource**: images, PDF, audio, video and pages that allow framing are embedded. YouTube links become privacy-enhanced embeds, and links of `vimeo.com` use the Moodle media player. A resource that cannot be embedded can always be opened at its destination.
- **Covers**: an uploaded image, an image URL or the provider's thumbnail, with an optional play button over audio and video.
- **Resource details**: fields defined by the site, grouped by category, with types such as text, tags, badges, dates, durations and web addresses. Each activity chooses which details show on the course page and which in the viewer; the course page shows up to three as badges and opens the rest in a dialog.
- **URL variables**: insert `{{course_shortname}}` or `{{user_lang}}` in a link, or add them as query parameters, and each learner opens the address built for them.
- **Translations**: a translated title and description for each installed language. An empty field falls back to the original text.
- **Preview before saving**: the activity form shows the draft on the course page, in the activity, in the auxiliary viewer and on a mobile screen, in any language, with sample values for the URL parameters and without recording any activity.
- **Extensions**: players, metadata types, resource catalogues and completion rules are Moodle subplugins that can be enabled, disabled and configured from one page.
- **Integration**: a web service creates, reads, updates and deletes Smart URLs in batches, with their presentation, availability, metadata and translations, and a CLI migrates existing URL activities with their completions.

## Installation

**Requirements:** Moodle 5.3 and PHP 8.3 or newer, as Moodle 5.3 itself requires. Moodle 4.5 to 5.2 have a line of their own (`MOODLE_405_STABLE`) with the same features; this line does not run on Moodle 5.2, which lacks `core\output\react_component_renderable`.

**From a release:** download the release ZIP of this line (`-m503`), open **Site administration → Plugins → Install plugins**, upload the package and follow the prompts.

**From Git:**

```bash
cd /path/to/moodle
git clone --branch main https://github.com/didactika/moodle-mod_smarturl.git public/mod/smarturl
php admin/cli/upgrade.php --non-interactive
```

The plugin directory in Moodle 5.3 is `public/mod/smarturl`.

The installation fills the catalogue with eleven URL variables (course, user, activity and site values) and fourteen resource fields in the categories *General*, *Academic*, *Bibliographic* and *Technical*. All of them can be edited, disabled or removed.

### Branches and releases

| Branch | Moodle | Interface | Release |
|--------|--------|-----------|---------|
| `main` | 5.3 | React and TypeScript (ESM) | `X.Y.Z-m503` |
| `MOODLE_405_STABLE` | 4.5 to 5.2 | AMD modules and Mustache templates | `X.Y.Z-m405` |

A release is named after the delivery and the lowest Moodle version of the line, so `1.0.0-m405` and `1.0.0-m503` carry the same functions for different Moodle versions. Extensions follow the same lines: install the one that matches your Moodle.

## Usage

### Add a Smart URL to a course (teachers)

1. Turn editing on, choose **Add an activity or resource** and pick **Smart URL**.
2. Enter the **Title** and the **Link**, or press **Choose a resource...** under the link when a catalogue extension is installed (for example one with the URL activities of the course): a dialog lists its resources, and choosing one copies its link, and its title when the title is empty. The Smart URL keeps its own copy and is not linked to the resource. Insert variables in the link or add URL parameters below it (see [URL variables](#url-variables)); the **Link preview** shows the address with each parameter and variable name in place, and **Preview appearance** shows the address with sample values in place of the variables and URL parameters.
3. Under **Appearance**, set the **Course layout**, where the resource **Opens in**, the **Viewer layout** and the **Cover source**. The defaults come from the site settings.
4. Fill in the **Resource details** and choose which of them show on the course page and in the viewer.
5. Open **Preview appearance** to see the draft before saving, then save.

**Display description on course page**, the standard Moodle setting, is the one control of the description for every layout.

### Display options

| Option | Choices |
|---|---|
| Course layout | Link, Card, Image only |
| Open in | Automatic, Activity page, Viewer tab, Viewer window, External site, External tab, External window, In the course |
| Viewer layout | Automatic, Embedded, Cover with button, External link, Dialog |
| Cover source | Automatic (uploaded image, then image URL, then provider image), Uploaded image, Image URL, Provider image, No image |

> [!NOTE]
> **Embedded** frames every resource, web pages included, and some sites refuse to be framed. **Automatic** embeds media, images and PDFs and links to other web pages, which is the safe choice.

### Manage the catalogue (administrators)

Open **Site administration → Plugins → Activity modules → Smart URL → Configuration** (site administrators only). The page has three tabs:

- **Categories** group the resource fields in the activity form and on the resource page. Deleting a category asks whether to move its fields to another one or keep them inactive.
- **Resource fields** describe each resource. A field has a key, a type (text, long text, number, date, duration, yes or no, web address, tags, badge, or a type added by an extension), a category, a display priority (*Highlighted*, *Standard* or *Hidden*) and whether it is searchable and filterable.
- **URL variables** are the values a link can take.

A disabled field is hidden and its stored values are kept. Deleting a field removes it from the catalogue, and the values already stored remain as custom details; those of a disabled or hidden field, or of a disabled category, are archived and stay hidden. A deleted variable reaches the site empty; a disabled one is no longer offered in the form, but links that already use it still take its value. Each list filters as you type and pages its rows.

## URL variables

A variable has a key, a source and a suggested query parameter. Its source is one of:

| Source | Takes |
|---|---|
| Moodle information | A value of the course, the user, the activity or the site: `course.id`, `course.shortname`, `course.idnumber`, `user.id`, `user.username`, `user.email`, `user.idnumber`, `user.lang`, `user.roles`, `cm.id`, `site.url`… |
| Custom course field | A custom field of the course |
| Custom profile field | A custom profile field of the user |
| Constant value | The same text everywhere |

A link uses a variable in two ways, and they can be combined:

```text
https://library.example.org/course/{{course_shortname}}/reading-list?lang={{user_lang}}
```

- **In the address**: `{{key}}` is replaced by the value of the variable for the person who opens the resource.
- **As a URL parameter**: each row under the link adds a query parameter with a variable or a fixed value, which takes the variable's suggested name when the row has none yet. A row without a name is ignored.

> [!WARNING]
> A variable taken from the user, such as the email, the username or a profile field, is sent to the external site in the address. Smart URL does not store it, and its privacy declaration says so, but only use those variables with sites that are meant to receive them.

## Configuration

**Site administration → Plugins → Activity modules → Smart URL** holds the **General settings**, the catalogue (**Configuration**) and the **Extensions** page.

| Setting | Default | Meaning |
|---|---|---|
| `usemimeicons` | On | Show Moodle's file type icons for recognised extensions, such as PDF or audio. |
| `defaultcoursestyle` | Link | Course layout preselected for new activities. |
| `defaultlaunch` | Automatic | Where new activities open. |
| `defaultviewer` | Automatic | Viewer layout of new activities. |
| `defaultposter` | Automatic | Cover source of new activities. |
| `defaultpopupwidth` | 1200 | Width in pixels of **Viewer window** and **External window**. |
| `defaultpopupheight` | 800 | Height in pixels of **Viewer window** and **External window**. |

The defaults are preselected for new activities only: teachers can change them, and existing activities keep their values.

### Permissions

Editing is split by area, so a role, or an integration that manages an activity, can be kept from changing only part of it. A builder whose capability is prohibited on the module shows read-only.

| Capability | Context | Given by default to | Allows |
|---|---|---|---|
| `mod/smarturl:view` | Activity | Guest, authenticated user, student, teachers, manager | Opening a Smart URL |
| `mod/smarturl:addinstance` | Course | Editing teacher, manager | Adding a Smart URL |
| `mod/smarturl:editgeneral` | Activity | Editing teacher, manager | Title, description and cover |
| `mod/smarturl:editurl` | Activity | Editing teacher, manager | Link and URL parameters |
| `mod/smarturl:editdisplay` | Activity | Editing teacher, manager | How the resource opens and displays |
| `mod/smarturl:editmetadata` | Activity | Editing teacher, manager | Resource details |
| `mod/smarturl:editcompletion` | Activity | Editing teacher, manager | Completion conditions |
| `mod/smarturl:editavailability` | Activity | Editing teacher, manager | Access restrictions |
| `mod/smarturl:manageschema` | System | Manager | Managing resource fields and URL variables through the web services; the **Configuration** page is for site administrators |
| `mod/smarturl:manageexternal` | System | Manager | Managing Smart URLs through the web services |

### Completion, backup and privacy

- **Completion:** a Smart URL is complete when it is viewed, and completion rule extensions add their own conditions.
- **Backup and restore:** an activity's link, presentation, translations, cover and resource details are included in its backup, together with the data of its completion rule extensions.
- **Privacy:** Smart URL stores no personal data. It implements the Privacy API and declares the user data that URL variables send to external sites. Whoever administers the site chooses which personal data its links send.

## Extensions

Smart URL declares four subplugin types. Open **Site administration → Plugins → Activity modules → Smart URL → Extensions** to enable or disable the installed ones and open their settings.

| Type | Directory inside `public/mod/smarturl` | Adds | Example |
|---|---|---|---|
| `smarturlplayer` | `media/player/<name>` | A player for a kind of media | [YouTube player](https://github.com/didactika/moodle-smarturlplayer_youtube) |
| `smarturlmeta` | `metadata/type/<name>` | A type of resource field | [Bibliographic identifiers (ISBN)](https://github.com/didactika/moodle-smarturlmeta_identifier) |
| `smarturlsource` | `catalogue/source/<name>` | Resources to choose from with **Choose a resource...** in the activity form | [Course links](https://github.com/didactika/moodle-smarturlsource_courseurls) |
| `smarturlcomp` | `completion/rule/<name>` | A completion condition | |

An extension implements the contract of its type (`local\url\player`, `local\metadata\field_type`, `local\catalogue\source` or `completion\rule_provider`) and declares a dependency on `mod_smarturl`.

## Web service API

The plugin installs an external service, **Smart URL External API** (`mod_smarturl`), restricted to the users it authorises. Authorise a user with `mod/smarturl:manageexternal` on it and use their token.

| Function | Type | Does |
|---|---|---|
| `mod_smarturl_get_editor_context` | read | Returns the effective catalogue for the editor (categories, fields and variables) in one request. |
| `mod_smarturl_get_instances` | read | Reads Smart URLs, optionally with a lightweight projection of their metadata. |
| `mod_smarturl_save_instances` | write | Creates or updates a batch of complete resources, with a result for each item. |
| `mod_smarturl_create_instances` | write | Creates Smart URLs with their availability, parameters, metadata, presentation and translations. An idnumber that already exists returns its activity instead of creating another one. |
| `mod_smarturl_update_instances` | write | Updates Smart URLs. A `displaymode` sent without `presentationjson` also sets where the resource opens and its viewer layout. |
| `mod_smarturl_delete_instances` | write | Deletes Smart URLs by course module id. |

The service also carries functions for metadata, the catalogues of fields and variables, resource catalogues, link preview and view tracking. Every function checks the capabilities of whoever calls it.

Smart URL stores no governance of its own. An integration that manages an activity uses the standard mechanisms of Moodle: the idnumber of the course module, its availability, capabilities, and form elements frozen from the `coursemodule_standard_elements` callback. The link builder shows read-only when `externalurl` is frozen.

### Presentation

The write functions take the presentation of a resource as the JSON object `presentationjson`, and the read functions return it. Every key is optional: a key that is left out keeps its stored value, or its default for a new resource.

| Key | Values | Default |
|---|---|---|
| `course` | `LINK`, `CARD`, `IMAGE` | `LINK` |
| `launch` | `AUTO`, `ACTIVITY`, `VIEWERTAB`, `VIEWERWINDOW`, `EXTERNAL`, `EXTERNALTAB`, `EXTERNALWINDOW`, `INLINE` | `AUTO` |
| `viewer` | `AUTO`, `EMBED`, `POSTER`, `LINK`, `MODAL` | `AUTO` |
| `poster` | `AUTO`, `UPLOAD`, `URL`, `PROVIDER`, `NONE` | `AUTO` |
| `title`, `icon` | Whether a card shows the name and the icon of the activity | `true` |
| `play` | A play button over the cover of audio and video | `false` |
| `deferred` | The resource loads when someone opens it, after Moodle checks access | `false` |
| `coursefields`, `viewerfields` | `null` for the defaults, or the keys of the fields to show, in order | `null` |
| `cardwidth` | Width of a card or an image on the course page, in %: `100`, `75`, `66`, `50`, `33` or `25` | `100` |
| `coverratio` | `ORIGINAL`, `2:1`, `16:9`, `4:3`, `1:1` or `21:9` | `2:1` |

The description shows on the course page when the standard `showdescription` of the course module is on. `deferred` is no longer offered in the activity form: an activity keeps the value it has, and an integration can still set it.

```bash
curl -X POST "https://yourmoodle.example.com/webservice/rest/server.php" \
  -d "wstoken=YOUR_TOKEN" \
  -d "wsfunction=mod_smarturl_get_editor_context" \
  -d "moodlewsrestformat=json" \
  -d "courseid=2"
```

## Migrating from URL

`cli/migrate_from_url.php` replaces activities of the standard URL module with Smart URLs. Each new activity keeps its course, section, position, idnumber, availability and completion settings, the learners' completions are replayed, the completion conditions of other activities that pointed at the URL are rewired, and the URL is deleted. A URL with a parameter whose variable has no equivalent in Smart URL, such as the full name of the site, is left as it is and reported as skipped, with the parameter and the reason. A URL that fails to migrate is left as it was and reported as failed, and the others are migrated. Everything goes through the core APIs, so every observer of Moodle events sees each change.

```bash
# See what would change, without writing anything
php public/mod/smarturl/cli/migrate_from_url.php --courseid=42 --dry-run

# Migrate the URLs of one category whose address contains a domain
php public/mod/smarturl/cli/migrate_from_url.php --categoryid=7 --url-pattern=library.example.org
```

| Option | Selects |
|---|---|
| `--courseid=<id>` | The URLs of one course |
| `--categoryid=<id>` | The URLs of the courses in one category |
| `--cmids=1,2,3` | Explicit course module ids |
| `--idnumber-prefix=<text>` | The URLs whose idnumber starts with the prefix |
| `--url-pattern=<text or regex>` | The URLs whose address contains the text or matches the PCRE pattern |
| `--all-urls` | Every URL of the site; required to run without any other filter |
| `--dry-run` | Reports what would be migrated without changing anything |

The report is printed as JSON.

> [!CAUTION]
> The migration deletes the URL activities it replaces. Run it with `--dry-run` first and take a backup of the courses involved.

## Development

The interface is a set of React components written in TypeScript (`js/esm/src`), mounted by Moodle's own `core/react_autoinit` from output classes that implement `core\output\react_component_renderable`. The build that Moodle serves is committed in `js/esm/build`; rebuild it with `npx grunt esm` from the root of Moodle. Each component can be overridden with the swizzle mechanism of Moodle 5.3 (`js/esm/src/swizzle.json`). The activity form and the settings pages stay Moodle forms, and the plugin follows the [Didactika Moodle Design System](https://moodle-design.didactika.org/) through CSS scoped to its pages, without changing the markup Moodle draws. The styles are written as nested SCSS (`styles.scss` and the partials in `scss/`) and compiled into `styles.css`:

```bash
node tools/build-styles.mjs /path/to/moodle          # writes styles.css
node tools/build-styles.mjs /path/to/moodle --check  # fails when styles.css is out of date, as the CI does
```

The tests run in a Moodle checkout:

```bash
vendor/bin/phpunit --testsuite mod_smarturl_testsuite
php public/admin/tool/behat/cli/init.php
php public/admin/tool/behat/cli/run.php --tags=@mod_smarturl
```

Pull requests to `main` and `MOODLE_*_STABLE` run `moodle-plugin-ci` against every Moodle version in `$plugin->supported`, and a change of `$plugin->release` on those branches publishes the release.

## Troubleshooting

| Problem | Check |
|---|---|
| An embedded web page is blank | The site refuses to be framed. Use **Automatic** or **External link** as the viewer layout, or open it on the external site. |
| A variable reaches the site empty | The variable was deleted, or the course or the user has no value for it (an empty idnumber or profile field). |
| The viewer window does not open | The browser blocked the pop-up. Allow pop-ups for the site or choose **Viewer tab**. |
| The link or the details cannot be edited | `mod/smarturl:editurl` or `mod/smarturl:editmetadata` is prohibited on the activity, or an integration froze `externalurl`. |
| A YouTube resource has no cover | The cover source is **No image**, no image was given, or the provider has no thumbnail for it (Vimeo resources have none). |
| An extension has no settings button | The extension has no settings of its own. |
| The web service is denied | The user needs `mod/smarturl:manageexternal` and must be authorised on **Smart URL External API**, which is restricted to the users it lists. |

## Getting help

Open an [issue](https://github.com/didactika/moodle-mod_smarturl/issues) with your Moodle and PHP versions, the settings of the activity and what you expected to happen.
