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

namespace mod_smarturl\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use mod_smarturl\local\catalogue\catalogue;

/**
 * Lists the resources of one catalogue for the picker of the activity form, to whoever may write the link of the activity.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_catalogue_resources extends external_api {
    /**
     * Parameter schema.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course of the activity'),
            'cmid' => new external_value(PARAM_INT, 'Course module of the activity, 0 while it is being created', VALUE_DEFAULT, 0),
            'catalogue' => new external_value(PARAM_ALPHANUMEXT, 'Plugin name of the catalogue, such as courseurls'),
        ]);
    }

    /**
     * The resources of the catalogue the user may choose in the course.
     *
     * @param int $courseid Course of the activity.
     * @param int $cmid Course module of the activity, 0 while it is being created.
     * @param string $catalogue Plugin name of the catalogue.
     * @return array<string, mixed>
     */
    public static function execute(int $courseid, int $cmid, string $catalogue): array {
        $params = self::validate_parameters(
            self::execute_parameters(),
            ['courseid' => $courseid, 'cmid' => $cmid, 'catalogue' => $catalogue]
        );
        $coursecontext = \context_course::instance((int)$params['courseid']);
        if ($params['cmid']) {
            $cm = get_coursemodule_from_id('smarturl', (int)$params['cmid'], (int)$params['courseid'], false, MUST_EXIST);
            $context = \context_module::instance($cm->id);
        } else {
            $context = $coursecontext;
        }
        self::validate_context($context);
        // The same rule as the link of the activity form: who may write the link, and may add the activity when it is new.
        require_capability('mod/smarturl:editurl', $context);
        if (!$params['cmid']) {
            require_capability('mod/smarturl:addinstance', $coursecontext);
        }

        return ['resources' => catalogue::resources($coursecontext, $params['catalogue'])];
    }

    /**
     * Return schema.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'resources' => new external_multiple_structure(new external_single_structure([
                'title' => new external_value(PARAM_TEXT, 'Title of the resource, formatted'),
                'url' => new external_value(PARAM_RAW_TRIMMED, 'Link of the resource, already validated by Smart URL'),
                'host' => new external_value(PARAM_TEXT, 'Host of the link'),
                'description' => new external_value(PARAM_TEXT, 'Plain description, empty when it has none'),
            ])),
        ]);
    }
}
