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
 * Behat data generator for mod_smarturl: the metadata of an activity.
 *
 * @package    mod_smarturl
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_mod_smarturl_generator extends behat_generator_base {
    /**
     * Lists what a feature can create.
     *
     * @return array
     */
    protected function get_creatable_entities(): array {
        return [
            'metadata' => [
                'singular' => 'metadata',
                'datagenerator' => 'metadata',
                'required' => ['activity', 'key', 'value'],
                'switchids' => ['activity' => 'smarturlid'],
            ],
        ];
    }

    /**
     * Looks up the instance of a Smart URL activity from its name.
     *
     * @param string $name The name of the activity.
     * @return int The instance ID.
     */
    protected function get_activity_id(string $name): int {
        return (int)$this->get_cm_by_activity_name('smarturl', $name)->instance;
    }
}
