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

use PHPUnit\Framework\Attributes\CoversClass;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/webservice/tests/helpers.php');

#[CoversClass(get_catalogue_resources::class)]
/**
 * Tests the web service that lists the resources of a catalogue for the picker of the activity form.
 *
 * @package    mod_smarturl
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_smarturl\external\get_catalogue_resources
 */
final class get_catalogue_resources_test extends \externallib_advanced_testcase {
    /**
     * A student, who may not write the link of a Smart URL, is refused.
     */
    public function test_refuses_who_may_not_write_the_link(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'student'));

        $this->expectException(\required_capability_exception::class);
        get_catalogue_resources::execute((int)$course->id, 0, 'courseurls');
    }

    /**
     * A teacher is refused a catalogue that is not installed and enabled.
     */
    public function test_refuses_a_catalogue_that_is_not_enabled(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'editingteacher'));

        $this->expectException(\invalid_parameter_exception::class);
        get_catalogue_resources::execute((int)$course->id, 0, 'notacatalogue');
    }

    /**
     * The activity named must be a Smart URL of the course.
     */
    public function test_refuses_an_activity_of_another_course(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $other = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('smarturl', ['course' => $other->id]);
        $this->setAdminUser();

        $this->expectException(\dml_missing_record_exception::class);
        get_catalogue_resources::execute((int)$course->id, (int)$activity->cmid, 'courseurls');
    }
}
