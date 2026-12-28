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

/**
 * The draft of an activity the preview of the activity form shows, read from the request field by field, each with its
 * own type: the preview never takes a parameter it does not clean.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class preview_draft {
    /** @var array<string, string> The plain fields of the draft, with the type each is cleaned with. */
    private const FIELDS = [
        'name' => PARAM_TEXT,
        'externalurl' => PARAM_RAW_TRIMMED,
        'thumbnail_url' => PARAM_URL,
        'aspect_ratio' => PARAM_TEXT,
        'parameters_json' => PARAM_TEXT,
        'metadata_json' => PARAM_TEXT,
        'poster_filemanager' => PARAM_INT,
        'showdescription' => PARAM_BOOL,
        'smu_resourcefile' => PARAM_INT,
        'smu_language' => PARAM_ALPHANUMEXT,
    ];

    /**
     * Reads the draft the form sent.
     *
     * @return \stdClass The fields of the draft that came, as the activity form submits them.
     */
    public static function from_request(): \stdClass {
        $data = new \stdClass();
        foreach (self::FIELDS as $field => $type) {
            $value = optional_param($field, null, $type);
            if ($value !== null) {
                $data->$field = $value;
            }
        }
        foreach (array_merge(array_keys(presentation::OPTIONS), presentation::FLAGS, ['cardwidth', 'coverratio']) as $key) {
            $value = optional_param('smu_' . $key, null, PARAM_TEXT);
            if ($value !== null) {
                $data->{'smu_' . $key} = $value;
            }
        }
        foreach (['coursefields', 'viewerfields'] as $key) {
            $mode = optional_param('smu_' . $key . 'mode', null, PARAM_ALPHA);
            if ($mode !== null) {
                $data->{'smu_' . $key . 'mode'} = $mode;
                $data->{'smu_' . $key} = optional_param_array('smu_' . $key, [], PARAM_ALPHANUMEXT);
            }
        }
        foreach (array_keys(get_string_manager()->get_list_of_translations()) as $lang) {
            $title = optional_param('smu_i18n_' . $lang . '_title', null, PARAM_TEXT);
            if ($title !== null) {
                $data->{'smu_i18n_' . $lang . '_title'} = $title;
            }
            $description = optional_param_array('smu_i18n_' . $lang . '_description', null, PARAM_CLEANHTML);
            if ($description !== null) {
                $data->{'smu_i18n_' . $lang . '_description'} = [
                    'text' => (string)($description['text'] ?? ''),
                    'format' => (int)($description['format'] ?? FORMAT_HTML),
                ];
            }
        }
        $intro = optional_param_array('introeditor', [], PARAM_CLEANHTML);
        $data->intro = (string)($intro['text'] ?? '');
        $data->introformat = (int)($intro['format'] ?? FORMAT_HTML);
        return $data;
    }
}
