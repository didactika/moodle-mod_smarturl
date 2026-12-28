<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Library functions for mod_smarturl.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use mod_smarturl\completion\rule_registry;
use mod_smarturl\local\activity_content;
use mod_smarturl\local\field_access;
use mod_smarturl\local\metadata\metadata_repository;
use mod_smarturl\local\presentation;
use mod_smarturl\local\protected_resource;
use mod_smarturl\local\viewer_data;
use mod_smarturl\local\url\resource_target;

/**
 * Declares features supported by mod_smarturl.
 *
 * @param string $feature FEATURE_* constant.
 * @return mixed True/false/constant or null if unknown.
 */
function smarturl_supports(string $feature) {
    switch ($feature) {
        case FEATURE_MOD_ARCHETYPE:
            return MOD_ARCHETYPE_RESOURCE;
        case FEATURE_GROUPS:
            return false;
        case FEATURE_GROUPINGS:
            return false;
        case FEATURE_MOD_INTRO:
            return true;
        case FEATURE_COMPLETION_TRACKS_VIEWS:
            return true;
        case FEATURE_COMPLETION_HAS_RULES:
            return true;
        case FEATURE_GRADE_HAS_GRADE:
            return false;
        case FEATURE_GRADE_OUTCOMES:
            return false;
        case FEATURE_BACKUP_MOODLE2:
            return true;
        case FEATURE_SHOW_DESCRIPTION:
            return true;
        default:
            if (defined('FEATURE_MOD_PURPOSE') && $feature === FEATURE_MOD_PURPOSE && defined('MOD_PURPOSE_CONTENT')) {
                return MOD_PURPOSE_CONTENT;
            }
            return null;
    }
}

/**
 * Adds a new Smart URL instance.
 *
 * @param \stdClass $data Form or API data.
 * @param mixed $mform Optional form instance.
 * @return int Newly created instance ID.
 */
function smarturl_add_instance(\stdClass $data, $mform = null): int {
    global $DB;

    $now = time();
    $record = (object)[
        'course' => (int)$data->course,
        'name' => trim((string)$data->name),
        'intro' => (string)($data->intro ?? ''),
        'introformat' => (int)($data->introformat ?? FORMAT_HTML),
        'externalurl' => resource_target::normalise((string)$data->externalurl, true),
        'display_mode' => strtoupper((string)($data->display_mode ?? 'AUTO')),
        'popup_width' => !empty($data->popup_width) ? (int)$data->popup_width : ((int)get_config(
            'mod_smarturl',
            'defaultpopupwidth',
        ) ?: 1200),
        'popup_height' => !empty($data->popup_height) ? (int)$data->popup_height : ((int)get_config(
            'mod_smarturl',
            'defaultpopupheight',
        ) ?: 800),
        'aspect_ratio' => !empty($data->aspect_ratio) ? (string)$data->aspect_ratio : '16:9',
        'show_description' => (int)!empty($data->showdescription),
        'thumbnail_url' => !empty($data->thumbnail_url) ? trim((string)$data->thumbnail_url) : null,
        'duration_seconds' => isset($data->duration_seconds) && $data->duration_seconds !== ''
            ? (int)$data->duration_seconds : null,
        'parameters_json' => smarturl_extract_parameters_json($data),
        'presentation_json' => presentation::from_submission($data),
        'translations_json' => activity_content::from_submission($data),
        'completion_custom_json' => smarturl_extract_custom_completion_json($data, $mform),
        'timemodified' => $now,
    ];

    if (
        presentation::for_instance($record)['protected'] && (!$mform || empty($data->coursemodule)
            || !protected_resource::draft((int)($data->smu_resourcefile ?? 0)))
    ) {
        throw new \moodle_exception('protectedmissing', 'smarturl');
    }
    $entries = smarturl_extract_metadata_entries($data);
    metadata_repository::validate_for_instance(0, $entries);
    $id = $DB->insert_record('smarturl', $record);

    if (!empty($data->coursemodule)) {
        $cmid = (int)$data->coursemodule;
        $context = \context_module::instance($cmid);
        if ($mform && property_exists($data, 'smu_language')) {
            $DB->set_field(
                'smarturl',
                'translations_json',
                activity_content::from_submission($data, null, $context),
                ['id' => $id],
            );
        }
        if ($mform && !empty($data->poster_filemanager)) {
            file_save_draft_area_files(
                $data->poster_filemanager,
                $context->id,
                'mod_smarturl',
                'poster',
                0,
                ['subdirs' => 0, 'maxfiles' => 1]
            );
        }
        if (presentation::for_instance($record)['protected']) {
            file_save_draft_area_files($data->smu_resourcefile, $context->id, 'mod_smarturl', protected_resource::AREA, 0);
        }
    }

    metadata_repository::replace_for_instance($id, $entries);

    return $id;
}

/**
 * Updates an existing Smart URL instance; from the form, each group of settings only with its capability.
 *
 * @param \stdClass $data Form or API data.
 * @param mixed $mform Optional form instance.
 * @return bool True on success.
 */
function smarturl_update_instance(\stdClass $data, $mform = null): bool {
    global $DB, $USER;

    $id = (int)$data->instance;
    $existing = $DB->get_record('smarturl', ['id' => $id], '*', MUST_EXIST);
    $cmid = (int)($data->coursemodule ?? 0);
    $context = $cmid > 0 ? \context_module::instance($cmid) : \context_course::instance((int)$existing->course);

    $can = static fn(string $field): bool => !empty($data->_skipfieldaccess)
        || field_access::can_edit($field, $context, (int)$USER->id);

    $entries = $can('metadata') ? smarturl_extract_metadata_entries($data, true) : null;
    if ($entries !== null) {
        metadata_repository::validate_for_instance($id, $entries);
    }

    $record = clone $existing;
    $record->timemodified = time();

    if ($can('general')) {
        $record->name = trim((string)($data->name ?? $existing->name));
        $record->intro = (string)($data->intro ?? $existing->intro);
        $record->introformat = (int)($data->introformat ?? $existing->introformat);
        $record->show_description = isset($data->showdescription)
            ? (int)!empty($data->showdescription) : $existing->show_description;
        $record->translations_json = activity_content::from_submission(
            $data,
            $existing,
            $mform && $context instanceof \context_module ? $context : null
        );
        if (property_exists($data, 'thumbnail_url')) {
            $record->thumbnail_url = !empty($data->thumbnail_url) ? trim((string)$data->thumbnail_url) : null;
        }
    }

    if ($can('externalurl')) {
        if (isset($data->externalurl)) {
            $record->externalurl = resource_target::normalise((string)$data->externalurl, true);
        }
        $record->parameters_json = smarturl_extract_parameters_json($data, $existing->parameters_json);
    }

    $resourcefile = 0;
    if ($can('display')) {
        $record->presentation_json = presentation::from_submission($data, $existing);
        $wasprotected = presentation::for_instance($existing)['protected'];
        $protected = presentation::for_instance($record)['protected'];
        if ($protected && $mform && $cmid > 0 && property_exists($data, 'smu_resourcefile')) {
            if (!protected_resource::draft((int)$data->smu_resourcefile)) {
                throw new \moodle_exception('protectedmissing', 'smarturl');
            }
            $resourcefile = (int)$data->smu_resourcefile;
        } else if ($protected && !$wasprotected) {
            throw new \moodle_exception('protectedmissing', 'smarturl');
        }
        if (isset($data->display_mode)) {
            $record->display_mode = strtoupper((string)$data->display_mode);
        }
        if (isset($data->popup_width)) {
            $record->popup_width = (int)$data->popup_width ?: 1200;
        }
        if (isset($data->popup_height)) {
            $record->popup_height = (int)$data->popup_height ?: 800;
        }
        if (isset($data->aspect_ratio)) {
            $record->aspect_ratio = (string)$data->aspect_ratio ?: '16:9';
        }
        if (property_exists($data, 'duration_seconds')) {
            $record->duration_seconds = ($data->duration_seconds !== '' && $data->duration_seconds !== null)
                ? (int)$data->duration_seconds
                : null;
        }
    }

    if ($can('completion')) {
        $customjson = smarturl_extract_custom_completion_json($data, $mform, $existing->completion_custom_json);
        $record->completion_custom_json = $customjson;
    }

    if ($resourcefile) {
        $transaction = $DB->start_delegated_transaction();
        file_save_draft_area_files($resourcefile, $context->id, 'mod_smarturl', protected_resource::AREA, 0);
        $DB->update_record('smarturl', $record);
        $transaction->allow_commit();
    } else {
        $DB->update_record('smarturl', $record);
    }

    if ($can('general') && $mform && $cmid > 0 && !empty($data->poster_filemanager)) {
        file_save_draft_area_files(
            $data->poster_filemanager,
            $context->id,
            'mod_smarturl',
            'poster',
            0,
            ['subdirs' => 0, 'maxfiles' => 1]
        );
    }

    if ($entries !== null) {
        metadata_repository::replace_for_instance($id, $entries);
    }

    return true;
}

/**
 * Deletes a Smart URL instance and its metadata.
 *
 * @param int $id Instance ID.
 * @return bool True if deleted.
 */
function smarturl_delete_instance(int $id): bool {
    global $DB;

    if (!$DB->record_exists('smarturl', ['id' => $id])) {
        return false;
    }

    $DB->delete_records('smarturl_meta_value', ['smarturlid' => $id]);
    $DB->delete_records('smarturl', ['id' => $id]);

    return true;
}

/**
 * Guesses a Moodle core MIME file-type icon (e.g. PDF, video, document) from the external URL.
 *
 * Returns null for generic pages, directory URLs, or unknown extensions so the module icon is used.
 *
 * @param string $rawurl External URL or template.
 * @return string|null Icon identifier accepted by cached_cm_info::$icon.
 */
function smarturl_guess_icon(string $rawurl): ?string {
    global $CFG;
    require_once($CFG->libdir . '/filelib.php');

    $cleanurl = preg_replace('/\{\{[a-z0-9_.-]+\}\}/i', 'token', trim($rawurl));
    if ($cleanurl === '' || substr_count($cleanurl, '/') < 3 || substr($cleanurl, -1) === '/') {
        return null;
    }

    try {
        $moodleurl = new \moodle_url($cleanurl);
        $cleanurl = $moodleurl->out_omit_querystring();
    } catch (\moodle_exception $e) {
        return null;
    }

    $icon = file_extension_icon($cleanurl);
    $htmlicon = file_extension_icon('.htm');
    $unknownicon = file_extension_icon('');
    $phpicon = file_extension_icon('.php');

    if ($icon === $unknownicon || $icon === $htmlicon || $icon === $phpicon) {
        return null;
    }

    return $icon;
}

/**
 * Checks whether an external URL is likely suitable for inline embedding under AUTO mode.
 *
 * @param string $rawurl External URL or template.
 * @return bool
 */
function smarturl_is_embeddable_url(string $rawurl): bool {
    $lower = strtolower(trim($rawurl));
    return (bool)preg_match('/\.(mp4|webm|ogg|m3u8|pdf)(\?.*|#.*)?$/i', $lower)
        || str_contains($lower, 'youtube.com')
        || str_contains($lower, 'youtu.be')
        || str_contains($lower, 'vimeo.com')
        || str_contains($lower, '/embed');
}

/**
 * Populates cached course module information including MIME icon, launch behaviour, and completion rules.
 *
 * @param \stdClass $coursemodule Course module DB record.
 * @return cached_cm_info|false
 */
function smarturl_get_coursemodule_info(\stdClass $coursemodule) {
    global $DB;

    $smarturl = $DB->get_record(
        'smarturl',
        ['id' => $coursemodule->instance],
        'id, name, intro, introformat, externalurl, display_mode, popup_width, popup_height, duration_seconds, ' .
            'completion_custom_json, presentation_json, translations_json'
    );
    if (!$smarturl) {
        return false;
    }

    $info = new cached_cm_info();
    $info->name = $smarturl->name;
    $profile = presentation::for_instance($smarturl);
    $usemimeicons = get_config('mod_smarturl', 'usemimeicons');
    $info->icon = !$profile['protected'] && !$profile['gateway'] && ($usemimeicons === false || $usemimeicons)
        ? smarturl_guess_icon((string)$smarturl->externalurl) : null;

    $custom = [
        'display_mode' => $smarturl->display_mode,
        'filtericon' => true,
        'titles' => array_map(static fn($translation) => $translation['title'], activity_content::translations($smarturl)),
    ];
    if (!empty($smarturl->completion_custom_json)) {
        $decoded = json_decode((string)$smarturl->completion_custom_json, true);
        if (is_array($decoded)) {
            $custom['customcompletionrules'] = $decoded;
        }
    }
    // A card or an image that hides the name or the icon of its activity draws its own head in its content, as Moodle draws no
    // link for it (see smarturl_cm_info_dynamic): nothing of the markup of Moodle is hidden or moved. A link is always the link
    // of Moodle, with its icon and its name.
    $custom['ownheader'] = $profile['course'] !== 'LINK'
        && (!$profile['icon'] || !$profile['title'] || $profile['course'] === 'IMAGE');
    $info->customdata = $custom;
    if (!empty($coursemodule->showdescription)) {
        $info->content = format_module_intro('smarturl', $smarturl, $coursemodule->id, false);
    }

    $gourl = (new moodle_url('/mod/smarturl/go.php', ['id' => $coursemodule->id]))->out(false);
    if ($profile['launch'] === 'VIEWERTAB' || $profile['launch'] === 'VIEWERWINDOW') {
        $gourl = (new moodle_url('/mod/smarturl/view.php', ['id' => $coursemodule->id, 'aux' => 1]))->out(false);
    }
    if (in_array($profile['launch'], ['EXTERNALWINDOW', 'VIEWERWINDOW'], true)) {
        $w = (int)($smarturl->popup_width ?: 1200);
        $h = (int)($smarturl->popup_height ?: 800);
        $info->onclick = "window.open('{$gourl}', 'smarturl{$coursemodule->id}', 'width={$w},height={$h}," .
            "toolbar=no,location=no,menubar=no,scrollbars=yes,resizable=yes'); return false;";
    } else if (in_array($profile['launch'], ['EXTERNALTAB', 'VIEWERTAB'], true)) {
        $info->onclick = "window.open('{$gourl}', '_blank', 'noopener'); return false;";
    }

    return $info;
}

/**
 * Adapts the module name and presentation to the active view of a course.
 *
 * @param cm_info $cm Course module.
 */
function smarturl_cm_info_dynamic(cm_info $cm): void {
    $data = (array)$cm->customdata;
    if (!empty($data['titles'][current_language()])) {
        $cm->set_name($data['titles'][current_language()]);
    }
    if (!empty($data['ownheader'])) {
        $cm->set_no_view_link();
    }
}

/**
 * Enhances the course activity according to its layout: a link as Moodle draws it, with the description and the metadata as
 * badges under its name, or a card or an image with its cover, its tools and its size.
 *
 * @param cm_info $cm Course module info.
 */
function smarturl_cm_info_view(cm_info $cm): void {
    global $DB, $COURSE, $USER, $PAGE;

    if (!$cm->uservisible || !has_capability('mod/smarturl:view', $cm->context)) {
        return;
    }
    static $resources = [];
    static $metadata = [];
    if (!isset($resources[$cm->course])) {
        $resources[$cm->course] = $DB->get_records('smarturl', ['course' => $cm->course]);
        $metadata[$cm->course] = metadata_repository::for_instances(array_keys($resources[$cm->course]));
    }
    $instance = $resources[$cm->course][$cm->instance] ?? null;
    if (!$instance) {
        return;
    }
    $profile = presentation::for_instance($instance);
    $name = activity_content::title($instance);
    $entries = $metadata[$cm->course][$cm->instance] ?? [];
    $renderer = $PAGE->get_renderer('mod_smarturl');
    $courseintro = activity_content::description($instance, $cm->context, (int)$cm->id);
    $description = !empty($cm->showdescription) ? $courseintro : '';
    $launch = $profile['launch'];

    if ($profile['course'] === 'LINK') {
        $fields = presentation::select_fields($entries, $profile['coursefields'], true, 0);
        $cm->set_content($renderer->resource_summary($fields, $description, $name), true);
        if ($launch === 'INLINE') {
            $course = (int)$COURSE->id === (int)$instance->course ? $COURSE : $DB->get_record('course', ['id' => $cm->course]);
            try {
                $target = viewer_data::target($instance, $course, $USER, (int)$cm->id, $profile);
            } catch (\moodle_exception) {
                $target = ['kind' => 'link'];
            }
            if ($target['kind'] !== 'link') {
                $embed = viewer_data::player_markup($target, $name, (int)$cm->id, $profile['deferred']);
                $preview = new \mod_smarturl\output\course_preview((int)$cm->id, $embed, viewer_data::aspect_ratio($instance));
                $cm->set_after_link(html_writer::div($renderer->render($preview), 'mod-smarturl my-2', [
                    'data-region' => 'course-resource',
                ]));
            }
        }
        return;
    }

    $fields = presentation::select_fields($entries, $profile['coursefields'], true);
    $viewurl = new moodle_url('/mod/smarturl/view.php', ['id' => $cm->id]);
    $attributes = [];
    $action = match ($launch) {
        'VIEWERTAB', 'VIEWERWINDOW' => new moodle_url($viewurl, ['aux' => 1]),
        'EXTERNAL', 'EXTERNALTAB', 'EXTERNALWINDOW' => new moodle_url('/mod/smarturl/go.php', ['id' => $cm->id]),
        default => $viewurl,
    };
    if (in_array($launch, ['VIEWERTAB', 'VIEWERWINDOW', 'EXTERNALTAB', 'EXTERNALWINDOW'], true)) {
        $attributes += ['target' => '_blank', 'rel' => 'noopener noreferrer'];
    }
    if (in_array($launch, ['VIEWERWINDOW', 'EXTERNALWINDOW'], true)) {
        $width = max(320, min(2400, (int)$instance->popup_width));
        $height = max(240, min(1600, (int)$instance->popup_height));
        $attributes['onclick'] = "const viewer = window.open('', '_blank', 'popup,width={$width},height={$height}');"
            . "if (viewer) { viewer.opener = null; viewer.location.href = this.href; return false; } return true;";
    }
    $actionlabel = in_array($launch, ['VIEWERTAB', 'VIEWERWINDOW', 'EXTERNALTAB', 'EXTERNALWINDOW'], true)
        ? get_string('launch_' . strtolower($launch), 'smarturl')
        : get_string('openactivity', 'smarturl');
    $ownheader = !empty(((array)$cm->customdata)['ownheader']);
    $titlehidden = !$profile['title'] || $profile['course'] === 'IMAGE';
    $iconhidden = !$profile['icon'] || $profile['course'] === 'IMAGE';
    $titletools = '';
    $parts = [];
    $course = (int)$COURSE->id === (int)$instance->course ? $COURSE : $DB->get_record('course', ['id' => $cm->course]);
    try {
        $target = viewer_data::target($instance, $course, $USER, (int)$cm->id, $profile);
    } catch (\moodle_exception) {
        $target = ['kind' => 'link', 'poster' => null];
    }
    $source = ($profile['protected'] || $profile['deferred']) ? 'UPLOAD' : $profile['poster'];
    $poster = viewer_data::poster($instance, $cm->context, $source, $target['poster']);
    $cover = '';
    if ($poster) {
        $media = !empty($target['playable']) || in_array($target['kind'], ['media', 'video', 'audio'], true);
        $picture = html_writer::empty_tag('img', [
            'src' => $poster,
            'class' => 'img-fluid w-100 d-block',
            'data-region' => 'cover-image',
            'alt' => '',
            'loading' => 'lazy',
            'referrerpolicy' => 'strict-origin-when-cross-origin',
        ]);
        if (!$media || $profile['play']) {
            $icon = $renderer->render_from_template('mod_smarturl/launch_icon', ['playable' => $media]);
            $picture .= html_writer::span($icon, 'btn btn-primary btn-icon btn-lg', [
                'data-region' => 'launch',
            ]);
        }
        // The name of the activity is the link of the resource, as in a link of Moodle. The cover is the same link for those
        // who point at it, so it is left out of the keyboard and of assistive technology while the name shows.
        $cover = html_writer::link($action, $picture, $attributes + [
            'class' => 'd-block rounded',
            'data-action' => 'launch',
        ] + ($titlehidden
            ? ['aria-label' => $name . ' · ' . $actionlabel]
            : ['tabindex' => '-1', 'aria-hidden' => 'true']));
    }
    // Without a cover a resource shows its icon and its name, as any activity of Moodle does, whatever hides them on a card:
    // it never stands as a lone button.
    if (!$cover) {
        $titlehidden = false;
        $iconhidden = false;
    }
    // Over the cover when there is one. Otherwise beside the name when the resource draws its own head, or on a line of its
    // own under the name Moodle draws.
    $tools = $renderer->resource_tools($fields, $courseintro, $cover ? 'cover' : 'title', $name);
    if (!$cover && !$titlehidden) {
        $titletools = $tools;
        $tools = '';
    }
    if ($cover || $tools !== '') {
        $parts[] = $renderer->course_card(['cover' => $cover, 'tools' => $tools, 'actions' => '']);
    }
    if ($launch === 'INLINE' && $target['kind'] !== 'link') {
        $embed = viewer_data::player_markup($target, $name, (int)$cm->id, $profile['deferred']);
        $preview = new \mod_smarturl\output\course_preview((int)$cm->id, $embed, viewer_data::aspect_ratio($instance));
        $parts[] = $renderer->render($preview);
    }
    $header = '';
    if ($ownheader && !$titlehidden) {
        $header = $renderer->course_title([
            'name' => $name,
            'url' => $action->out(false),
            'attributes' => $attributes,
            'iconurl' => $iconhidden ? '' : $cm->get_icon_url()->out(false),
            'purpose' => (string)plugin_supports('mod', 'smarturl', FEATURE_MOD_PURPOSE, MOD_PURPOSE_CONTENT),
            'tools' => $titletools,
        ]);
        $titletools = '';
    }
    $body = $header;
    if ($parts) {
        $body .= html_writer::div(implode('', $parts), 'd-grid gap-2');
    }
    if ($titletools !== '') {
        $body .= html_writer::div($titletools, '', ['data-region' => 'title-tools']);
    }
    $summary = trim($description) !== '' ? html_writer::div($description, 'no-overflow') : '';
    $region = ['data-region' => 'course-resource', 'style' => presentation::course_style($profile)];
    if ($ownheader) {
        $content = $body !== '' ? html_writer::div($body, 'mod-smarturl d-grid gap-2', $region) : '';
        $cm->set_content($content . $summary, true);
        return;
    }
    $cm->set_content($summary, true);
    if ($body !== '') {
        $cm->set_after_link(html_writer::div($body, 'mod-smarturl my-2 d-grid gap-2', $region));
    }
}

/**
 * Serves uploaded poster files for Smart URL activities.
 *
 * @param \stdClass $course Course record.
 * @param \stdClass $cm Course module record.
 * @param \context $context Context.
 * @param string $filearea File area.
 * @param array $args File path args.
 * @param bool $forcedownload Force download.
 * @param array $options Additional options.
 * @return bool
 */
function smarturl_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []): bool {
    $areas = ['poster', 'translation', protected_resource::AREA];
    if ($context->contextlevel !== CONTEXT_MODULE || !in_array($filearea, $areas, true)) {
        return false;
    }
    require_login($course, true, $cm);
    require_capability('mod/smarturl:view', $context);

    $itemid = array_shift($args);
    $filename = array_pop($args);
    $filepath = $args ? '/' . implode('/', $args) . '/' : '/';

    $fs = get_file_storage();
    $file = $fs->get_file($context->id, 'mod_smarturl', $filearea, (int)$itemid, $filepath, $filename);
    if (!$file || $file->is_directory()) {
        return false;
    }
    if ($filearea === protected_resource::AREA) {
        global $DB;
        $instance = $DB->get_record('smarturl', ['id' => $cm->instance], 'presentation_json, display_mode', MUST_EXIST);
        if (!presentation::for_instance($instance)['protected'] || !protected_resource::kind($file)) {
            return false;
        }
        send_stored_file($file, 0, 0, $forcedownload, $options);
    } else {
        send_stored_file($file, null, 0, $forcedownload, $options);
    }
    return true;
}

/**
 * Marks a Smart URL as viewed and fires Moodle core events/completion.
 *
 * @param \stdClass $smarturl Instance record.
 * @param \stdClass $course Course record.
 * @param \cm_info|\stdClass $cm Course module.
 * @param \context_module $context Module context.
 */
function smarturl_view(\stdClass $smarturl, \stdClass $course, $cm, \context_module $context): void {
    $event = \mod_smarturl\event\course_module_viewed::create([
        'objectid' => $smarturl->id,
        'context' => $context,
    ]);
    $event->add_record_snapshot('course_modules', $cm);
    $event->add_record_snapshot('course', $course);
    $event->add_record_snapshot('smarturl', $smarturl);
    $event->trigger();

    $completion = new completion_info($course);
    $completion->set_module_viewed($cm);
}

/**
 * Extracts dynamic URL parameter bindings from form data or preserves raw JSON when supplied via API.
 *
 * @param \stdClass $data Input data.
 * @param string|null $fallback Existing JSON.
 * @return string|null JSON array or null.
 */
function smarturl_extract_parameters_json(\stdClass $data, ?string $fallback = null): ?string {
    if (isset($data->parameters_json)) {
        return $data->parameters_json ?: null;
    }

    $bindings = [];
    for ($i = 0; $i < 25; $i++) {
        $pfield = "param_name_{$i}";
        $vfield = "param_var_{$i}";
        $sfield = "param_static_{$i}";
        if (!property_exists($data, $pfield)) {
            continue;
        }
        $pname = trim((string)($data->$pfield ?? ''));
        if ($pname === '') {
            continue;
        }
        $selected = trim((string)($data->$vfield ?? ''));
        $staticval = trim((string)($data->$sfield ?? ''));
        if ($selected === '__static__') {
            $bindings[] = ['param' => $pname, 'mode' => 'static', 'var' => '', 'value' => $staticval];
        } else if ($selected !== '') {
            $bindings[] = ['param' => $pname, 'mode' => 'def', 'var' => $selected, 'value' => ''];
        }
    }

    if (!empty($bindings)) {
        return json_encode($bindings, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    return property_exists($data, 'param_name_0') ? null : $fallback;
}

/**
 * Extracts metadata rows from form data or returns null if form metadata fields are absent.
 *
 * @param \stdClass $data Input data.
 * @param bool $nullwhenabsent Whether to return null if metadata form fields were not submitted.
 * @return array<int, array{key: string, value: string}>|null
 */
function smarturl_extract_metadata_entries(\stdClass $data, bool $nullwhenabsent = false): ?array {
    if (isset($data->metadata_entries) && is_array($data->metadata_entries)) {
        return $data->metadata_entries;
    }

    if (property_exists($data, 'metadata_json')) {
        $rawjson = trim((string)$data->metadata_json);
        if ($rawjson === '') {
            return [];
        }
        $decoded = json_decode($rawjson, true);
        if (is_array($decoded)) {
            $entries = [];
            foreach ($decoded as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $key = trim((string)($row['key'] ?? ''));
                $val = trim((string)($row['value'] ?? ''));
                if ($key !== '' && $val !== '') {
                    $entries[] = ['key' => $key, 'value' => $val];
                }
            }
            return $entries;
        }
    }

    $foundany = false;
    $entries = [];
    for ($i = 0; $i < 40; $i++) {
        $kfield = "meta_key_{$i}";
        $cfield = "meta_customkey_{$i}";
        $vfield = "meta_val_{$i}";
        if (!property_exists($data, $kfield)) {
            continue;
        }
        $foundany = true;
        $key = trim((string)($data->$kfield ?? ''));
        if ($key === '__custom__') {
            $key = trim((string)($data->$cfield ?? ''));
        }
        $val = trim((string)($data->$vfield ?? ''));
        if ($key !== '' && $val !== '') {
            $entries[] = ['key' => $key, 'value' => $val];
        }
    }

    if (!$foundany && $nullwhenabsent) {
        return null;
    }
    return $entries;
}

/**
 * Collects custom completion rule settings from installed providers.
 *
 * A form whose completion is unlocked and enables no rule clears them; otherwise the fallback stays.
 *
 * @param \stdClass $data Form data.
 * @param mixed $mform Optional form instance.
 * @param string|null $fallback Existing JSON when called programmatically.
 * @return string|null JSON string or null.
 */
function smarturl_extract_custom_completion_json(\stdClass $data, $mform = null, ?string $fallback = null): ?string {
    if (isset($data->completion_custom_json)) {
        return $data->completion_custom_json ?: null;
    }
    $suffix = ($mform && method_exists($mform, 'get_suffix')) ? $mform->get_suffix() : '';
    $rules = [];
    foreach (rule_registry::providers() as $key => $provider) {
        $config = $provider->extract_config($data, $suffix);
        if ($config !== null) {
            $rules[$key] = $config;
        }
    }
    if (!empty($rules)) {
        return json_encode($rules, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    return $mform && !empty($data->completionunlocked) ? null : $fallback;
}
