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

namespace mod_smarturl\local;

use mod_smarturl\local\metadata\metadata_type_manager;

/**
 * The appearance fields of a Smart URL in a Moodle form: how it shows on the course page (layout, card width, image
 * proportion, how it opens, the size of its window, its title, icon and play button, and its details), how the resource
 * page shows it (layout, details, frame proportion, duration) and its cover (source, image address, uploaded image),
 * with the defaults of the site or of the instance and the rules that show each field only when it applies.
 *
 * The activity form uses it, and so may a form of another plugin that edits a Smart URL: what such a form submits is
 * saved by smarturl_update_instance() as the activity form is (the smu_ fields, aspect_ratio, duration_seconds and
 * thumbnail_url), and its uploaded cover through save_poster().
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class appearance_fields {
    /** @var string[] The fields it adds that are not smu_ fields, as the instance stores them. */
    public const INSTANCE_FIELDS = ['popup_width', 'popup_height', 'aspect_ratio', 'duration_seconds', 'thumbnail_url'];

    /**
     * Adds the appearance fields to a form, with the values of an instance or the defaults of the site.
     *
     * @param \MoodleQuickForm $mform The form.
     * @param \stdClass $current The instance, as the form edits it; an empty object for a new one.
     */
    public static function add(\MoodleQuickForm $mform, \stdClass $current): void {
        $defaults = presentation::for_instance($current);
        if (empty($current->id)) {
            $defaults = presentation::legacy('AUTO');
            $defaults['course'] = get_config('mod_smarturl', 'defaultcoursestyle') ?: $defaults['course'];
            foreach (['launch', 'viewer', 'poster'] as $key) {
                $defaults[$key] = get_config('mod_smarturl', 'default' . $key) ?: $defaults[$key];
            }
        }
        $present = static function (string $key) use ($mform, $defaults): void {
            $choices = presentation::OPTIONS[$key];
            $options = [];
            foreach ($choices as $choice) {
                $options[$choice] = get_string($key . '_' . strtolower($choice), 'smarturl');
            }
            $mform->addElement('select', 'smu_' . $key, get_string('presentation_' . $key, 'smarturl'), $options);
            $mform->addHelpButton('smu_' . $key, 'presentation_' . $key, 'smarturl');
            $mform->setDefault('smu_' . $key, $defaults[$key]);
        };
        $mform->addElement('html', \html_writer::tag('h3', get_string('courseappearance', 'smarturl'), ['class' => 'h5 mt-3']));
        $present('course');
        $widths = [];
        foreach (presentation::CARD_WIDTHS as $width) {
            $widths[$width] = get_string('percents', 'moodle', $width);
        }
        $mform->addElement('select', 'smu_cardwidth', get_string('presentation_cardwidth', 'smarturl'), $widths);
        $mform->addHelpButton('smu_cardwidth', 'presentation_cardwidth', 'smarturl');
        $mform->setDefault('smu_cardwidth', $defaults['cardwidth']);
        $ratios = [];
        foreach (presentation::COVER_RATIOS as $ratio) {
            $ratios[$ratio] = $ratio === 'ORIGINAL' ? get_string('coverratio_original', 'smarturl') : $ratio;
        }
        $mform->addElement('select', 'smu_coverratio', get_string('presentation_coverratio', 'smarturl'), $ratios);
        $mform->addHelpButton('smu_coverratio', 'presentation_coverratio', 'smarturl');
        $mform->setDefault('smu_coverratio', $defaults['coverratio']);
        foreach (['smu_cardwidth', 'smu_coverratio'] as $size) {
            $mform->hideIf($size, 'smu_course', 'eq', 'LINK');
        }
        $present('launch');
        foreach (['width' => 1200, 'height' => 800] as $dimension => $value) {
            $field = 'popup_' . $dimension;
            $mform->addElement('text', $field, get_string('popup' . $dimension, 'smarturl'), ['size' => 6]);
            $mform->addHelpButton($field, 'windowdimensions', 'smarturl');
            $mform->setType($field, PARAM_INT);
            $mform->setDefault($field, (int)get_config('mod_smarturl', 'defaultpopup' . $dimension) ?: $value);
            $mform->hideIf($field, 'smu_launch', 'in', array_values(array_diff(
                presentation::OPTIONS['launch'],
                ['VIEWERWINDOW', 'EXTERNALWINDOW']
            )));
        }
        foreach (presentation::FLAGS as $key) {
            if (in_array($key, ['protected', 'gateway', 'deferred', 'description'], true)) {
                if ($mform->elementExists('smu_' . $key)) {
                    $mform->setDefault('smu_' . $key, (int)$defaults[$key]);
                }
                continue;
            }
            $mform->addElement('advcheckbox', 'smu_' . $key, get_string('presentation_' . $key, 'smarturl'));
            $mform->addHelpButton('smu_' . $key, 'presentation_' . $key, 'smarturl');
            $mform->setDefault('smu_' . $key, (int)$defaults[$key]);
        }
        foreach (['title', 'icon'] as $key) {
            $mform->hideIf('smu_' . $key, 'smu_course', 'neq', 'CARD');
        }
        $mform->hideIf('smu_play', 'smu_course', 'eq', 'LINK');
        $fields = [];
        foreach (metadata_type_manager::list_all(true) as $definition) {
            $fields[$definition->shortname] = format_string($definition->name, true);
        }
        foreach (['coursefields', 'viewerfields'] as $key) {
            if ($key === 'viewerfields') {
                $mform->addElement('html', \html_writer::tag(
                    'h3',
                    get_string('viewerappearance', 'smarturl'),
                    ['class' => 'h5 mt-4'],
                ));
                $present('viewer');
            }
            $selected = $defaults[$key];
            $fieldoptions = $fields + array_combine($selected ?? [], $selected ?? []);
            $mform->addElement('select', 'smu_' . $key . 'mode', get_string($key . 'mode', 'smarturl'), [
                'DEFAULT' => get_string('fieldmode_default', 'smarturl'),
                'NONE' => get_string('fieldmode_none', 'smarturl'),
                'SELECT' => get_string('fieldmode_select', 'smarturl'),
            ]);
            $mform->addHelpButton('smu_' . $key . 'mode', 'fieldsmode', 'smarturl');
            $mform->setDefault('smu_' . $key . 'mode', $selected === null ? 'DEFAULT' : ($selected ? 'SELECT' : 'NONE'));
            $mform->addElement('autocomplete', 'smu_' . $key, get_string('fieldselection', 'smarturl'), $fieldoptions, [
                'multiple' => true,
            ]);
            $mform->setType('smu_' . $key, PARAM_ALPHANUMEXT);
            $mform->setDefault('smu_' . $key, $selected ?? []);
            $mform->hideIf('smu_' . $key, 'smu_' . $key . 'mode', 'neq', 'SELECT');
        }
        $mform->addElement('select', 'aspect_ratio', get_string('aspectratio', 'smarturl'), array_combine(
            ['16:9', '4:3', '1:1', '21:9'],
            ['16:9', '4:3', '1:1', '21:9']
        ));
        $mform->addHelpButton('aspect_ratio', 'aspectratio', 'smarturl');
        $mform->setDefault('aspect_ratio', '16:9');
        $mform->hideIf('aspect_ratio', 'smu_viewer', 'eq', 'LINK');

        $mform->addElement('text', 'duration_seconds', get_string('durationseconds', 'smarturl'), ['size' => 8]);
        $mform->addHelpButton('duration_seconds', 'durationseconds', 'smarturl');
        $mform->setType('duration_seconds', PARAM_INT);
        $mform->hideIf('duration_seconds', 'smu_viewer', 'eq', 'LINK');
        $mform->addElement('html', \html_writer::tag('h3', get_string('presentation_poster', 'smarturl'), [
            'class' => 'h5 mt-4', 'data-region' => 'cover-heading',
        ]));
        $present('poster');
        $mform->addElement('text', 'thumbnail_url', get_string('thumbnailurl', 'smarturl'), ['size' => 80]);
        $mform->addHelpButton('thumbnail_url', 'thumbnailurl', 'smarturl');
        $mform->setType('thumbnail_url', PARAM_URL);
        $mform->hideIf('thumbnail_url', 'smu_poster', 'neq', 'URL');
        $mform->addElement('filemanager', 'poster_filemanager', get_string('posterimage', 'smarturl'), null, [
            'subdirs' => 0,
            'maxfiles' => 1,
            'accepted_types' => ['image'],
        ]);
        $mform->hideIf('poster_filemanager', 'smu_poster', 'neq', 'UPLOAD');
        foreach (self::INSTANCE_FIELDS as $field) {
            if (isset($current->$field) && $current->$field !== '') {
                $mform->setDefault($field, $current->$field);
            }
        }
    }

    /**
     * The names of every field it adds, to freeze them together.
     *
     * @return string[]
     */
    public static function field_names(): array {
        $fields = [];
        $keys = array_merge(array_keys(presentation::OPTIONS), [
            'title', 'icon', 'play', 'cardwidth', 'coverratio',
            'coursefieldsmode', 'coursefields', 'viewerfieldsmode', 'viewerfields',
        ]);
        foreach ($keys as $key) {
            $fields[] = 'smu_' . $key;
        }
        return array_merge($fields, self::INSTANCE_FIELDS, ['poster_filemanager']);
    }

    /**
     * A draft area with the uploaded cover of a Smart URL, for the poster_filemanager field.
     *
     * @param \context $context The context of the module.
     * @return int The draft item id.
     */
    public static function poster_draft(\context $context): int {
        $draftitemid = file_get_submitted_draft_itemid('poster_filemanager');
        file_prepare_draft_area($draftitemid, $context->id, 'mod_smarturl', 'poster', 0, ['subdirs' => 0, 'maxfiles' => 1]);
        return (int)$draftitemid;
    }

    /**
     * Saves the uploaded cover a form submitted.
     *
     * @param int $draftitemid The draft item id of poster_filemanager.
     * @param \context $context The context of the module.
     */
    public static function save_poster(int $draftitemid, \context $context): void {
        file_save_draft_area_files($draftitemid, $context->id, 'mod_smarturl', 'poster', 0, ['subdirs' => 0, 'maxfiles' => 1]);
    }
}
