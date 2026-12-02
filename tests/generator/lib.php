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
 * Data generator for mod_smarturl PHPUnit and Behat tests.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mod_smarturl_generator extends testing_module_generator {
    /**
     * Creates a Smart URL activity instance in a test course.
     *
     * @param \stdClass|array|null $record Instance fields.
     * @param array|null $options Module creation options.
     * @return \stdClass Created instance with cmid property.
     */
    public function create_instance($record = null, ?array $options = null): \stdClass {
        $record = (object)(array)$record;

        if (!isset($record->externalurl)) {
            $record->externalurl = 'https://example.org/resource/{{course_shortname}}';
        }
        if (!isset($record->display_mode)) {
            $record->display_mode = 'AUTO';
        }
        if (!isset($record->popup_width)) {
            $record->popup_width = 1200;
        }
        if (!isset($record->popup_height)) {
            $record->popup_height = 800;
        }
        if (!isset($record->aspect_ratio)) {
            $record->aspect_ratio = '16:9';
        }

        return parent::create_instance($record, (array)$options);
    }

    /**
     * Adds a metadata value to a Smart URL activity, keeping the values it already has.
     *
     * @param array|\stdClass $record The smarturlid of the activity, and the key and the value of the field.
     * @return \stdClass The record given.
     */
    public function create_metadata($record): \stdClass {
        $record = (object)(array)$record;
        if (empty($record->smarturlid) || !isset($record->key, $record->value)) {
            throw new coding_exception('Metadata needs the smarturlid of the activity, a key and a value.');
        }
        $entries = array_map(
            static fn($entry) => ['key' => $entry['key'], 'value' => $entry['value']],
            \mod_smarturl\local\metadata\metadata_repository::for_instance((int)$record->smarturlid, true),
        );
        $entries[] = ['key' => (string)$record->key, 'value' => (string)$record->value];
        \mod_smarturl\local\metadata\metadata_repository::replace_for_instance((int)$record->smarturlid, $entries);
        return $record;
    }
}
