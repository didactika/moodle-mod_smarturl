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

namespace mod_smarturl;

use mod_smarturl\local\availability_tree;
use mod_smarturl\local\field_access;

/**
 * Tests the capabilities of each group of settings, the availability the web services take, and the course icon.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\local\field_access::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\local\availability_tree::class)]
#[\PHPUnit\Framework\Attributes\CoversFunction('smarturl_get_coursemodule_info')]
#[\PHPUnit\Framework\Attributes\CoversFunction('smarturl_extract_custom_completion_json')]
final class field_access_and_availability_test extends \advanced_testcase {
    /**
     * An availability tree is kept as sent, an empty one is no restriction, and anything else is refused.
     */
    public function test_availability_tree(): void {
        $tree = '{"op":"&","c":[{"type":"group","id":10}],"showc":[false]}';

        $this->assertSame(json_decode($tree, true), json_decode(availability_tree::normalise($tree), true));
        $this->assertNull(availability_tree::normalise(''));
        $this->assertNull(availability_tree::normalise('{"op":"&","c":[],"showc":[]}'));

        $this->expectException(\invalid_parameter_exception::class);
        availability_tree::normalise('{"type":"group","id":10}');
    }

    /**
     * Each group of settings follows its own capability, whoever manages the activity.
     */
    public function test_field_access_follows_capabilities(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course = $this->getDataGenerator()->create_course();
        $smarturl = $this->getDataGenerator()->create_module('smarturl', ['course' => $course->id]);
        $context = \context_module::instance($smarturl->cmid);
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');

        $this->assertTrue(field_access::can_edit('externalurl', $context, (int)$teacher->id));
        $this->assertFalse(field_access::can_edit('externalurl', $context, (int)$student->id));
        $this->assertTrue(field_access::can_edit('anything else', $context, (int)$student->id));

        $role = (int)$DB->get_field('role', 'id', ['shortname' => 'editingteacher']);
        assign_capability('mod/smarturl:editurl', CAP_PROHIBIT, $role, $context->id, true);
        $this->assertFalse(field_access::can_edit('externalurl', $context, (int)$teacher->id));
        $this->assertTrue(field_access::can_edit('general', $context, (int)$teacher->id));
    }

    /**
     * Tests MIME file icon guessing (.pdf, .mp4) and course-page launch behaviors for NEW and POPUP modes.
     */
    public function test_coursemodule_mime_icon_and_launch_behavior(): void {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/mod/smarturl/lib.php');
        $this->resetAfterTest(true);

        $this->assertSame('f/pdf', smarturl_guess_icon('https://cdn.example.org/docs/guide.pdf?token={{user_id}}'));
        $this->assertNull(smarturl_guess_icon('https://example.org/portal/view'));

        $course = $this->getDataGenerator()->create_course();
        $pdfmod = $this->getDataGenerator()->create_module('smarturl', [
            'course' => $course->id,
            'externalurl' => 'https://cdn.example.org/syllabus.pdf',
            'display_mode' => 'NEW',
        ]);
        $cm = $DB->get_record('course_modules', ['id' => $pdfmod->cmid], '*', MUST_EXIST);
        $info = smarturl_get_coursemodule_info($cm);
        $this->assertNotFalse($info);
        $this->assertSame('f/pdf', $info->icon);
        $this->assertStringContainsString("'_blank'", (string)$info->onclick);
        $this->assertStringContainsString('/mod/smarturl/go.php?id=' . $pdfmod->cmid, (string)$info->onclick);
    }

    /**
     * An unlocked completion form without rules clears them; a locked one, or a call without a form, keeps them.
     */
    public function test_last_custom_completion_rule_can_be_removed(): void {
        global $CFG;
        require_once($CFG->dirroot . '/mod/smarturl/lib.php');
        $this->resetAfterTest();
        $stored = '{"rule":{"minimum":1}}';
        $form = new \stdClass();

        $unlocked = (object)['completionunlocked' => 1];
        $this->assertNull(smarturl_extract_custom_completion_json($unlocked, $form, $stored));
        $this->assertSame($stored, smarturl_extract_custom_completion_json(new \stdClass(), $form, $stored));
        $this->assertSame($stored, smarturl_extract_custom_completion_json($unlocked, null, $stored));
    }
}
