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

use mod_smarturl\local\migration\url_migrator;

/**
 * Tests selective event-emitting migration from mod_url to mod_smarturl.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\local\migration\url_migrator::class)]
final class migration_service_test extends \advanced_testcase {
    /**
     * Tests that selective migration converts only matching URLs, migrates completions, rewires availability, and emits events.
     */
    public function test_selective_migration_preserves_completion_and_emits_events(): void {
        global $CFG, $DB;
        require_once($CFG->libdir . '/completionlib.php');

        $this->resetAfterTest(true);
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course(['enablecompletion' => 1]);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');

        // Two URLs: one from a catalogue (idnumber prefix catalogue-) and one manual teacher URL.
        $catalogueurl = $this->getDataGenerator()->create_module('url', [
            'course' => $course->id,
            'name' => 'Catalogue Video',
            'externalurl' => 'https://cdn.example.org/video/1',
            'completion' => COMPLETION_TRACKING_MANUAL,
        ], ['idnumber' => 'catalogue-abc-123']);

        $manualurl = $this->getDataGenerator()->create_module('url', [
            'course' => $course->id,
            'name' => 'Manual Teacher Link',
            'externalurl' => 'https://example.org/manual',
        ], ['idnumber' => 'teacher-link']);

        // Mark the catalogue URL completed for the student.
        $completion = new \completion_info($course);
        $cataloguecm = get_fast_modinfo($course)->get_cm($catalogueurl->cmid);
        $completion->update_state($cataloguecm, COMPLETION_COMPLETE, (int)$student->id, true);

        // Downstream page depending on the catalogue URL completion.
        $page = $this->getDataGenerator()->create_module('page', [
            'course' => $course->id,
            'name' => 'Follow-up Quiz Prep',
            'availability' => json_encode([
                'op' => '&',
                'c' => [['type' => 'completion', 'cm' => (int)$catalogueurl->cmid, 'e' => 1]],
                'showc' => [true],
            ]),
        ]);

        // Dry run first.
        $dry = url_migrator::run([
            'courseid' => (int)$course->id,
            'idnumberprefix' => 'catalogue-',
            'dryrun' => true,
        ]);
        $this->assertSame(1, $dry['matched']);
        $this->assertSame(0, $dry['migrated']);
        $this->assertSame(1, $dry['completions']);

        // Execute live migration and capture core Moodle events.
        $sink = $this->redirectEvents();
        $live = url_migrator::run([
            'courseid' => (int)$course->id,
            'idnumberprefix' => 'catalogue-',
        ]);
        $events = $sink->get_events();
        $sink->close();

        $this->assertSame(1, $live['matched']);
        $this->assertSame(1, $live['migrated']);
        $this->assertSame(1, $live['completions']);
        $this->assertSame(1, $live['rewired']);

        $newcmid = $live['items'][0]['newcmid'];
        $this->assertNotEquals((int)$catalogueurl->cmid, $newcmid);

        // Old catalogue URL gone, manual URL untouched.
        $this->assertFalse($DB->record_exists('course_modules', ['id' => $catalogueurl->cmid]));
        $this->assertTrue($DB->record_exists('course_modules', ['id' => $manualurl->cmid]));

        // Student completion migrated cleanly onto new cmid.
        $newcomp = $DB->get_record('course_modules_completion', ['coursemoduleid' => $newcmid, 'userid' => $student->id]);
        $this->assertNotFalse($newcomp);
        $this->assertEquals(COMPLETION_COMPLETE, (int)$newcomp->completionstate);

        // Downstream availability now points to new cmid.
        $rewiredavail = json_decode((string)$DB->get_field('course_modules', 'availability', ['id' => $page->cmid]), true);
        $this->assertSame($newcmid, $rewiredavail['c'][0]['cm']);

        // Core Moodle events fired for Overwatch.
        $eventnames = array_map(static fn($e) => $e->eventname, $events);
        $this->assertContains('\\core\\event\\course_module_created', $eventnames);
        $this->assertContains('\\core\\event\\course_module_completion_updated', $eventnames);
        $this->assertContains('\\core\\event\\course_module_deleted', $eventnames);
    }

    /**
     * Every variable with an equivalent is mapped, and a URL with one that has none stays and is reported.
     */
    public function test_parameters_are_mapped_or_the_activity_is_skipped(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $mapped = $this->getDataGenerator()->create_module('url', [
            'course' => $course->id,
            'parameter_0' => 'cm',
            'variable_0' => 'urlcmid',
            'parameter_1' => 'server',
            'variable_1' => 'serverurl',
        ]);
        $skipped = $this->getDataGenerator()->create_module('url', [
            'course' => $course->id,
            'parameter_0' => 'site',
            'variable_0' => 'sitename',
        ]);

        $dry = url_migrator::run(['courseid' => (int)$course->id, 'dryrun' => true]);
        $this->assertSame([(int)$mapped->cmid], array_column($dry['items'], 'oldcmid'));
        $this->assertSame([(int)$skipped->cmid], array_column($dry['skipped'], 'oldcmid'));

        $report = url_migrator::run(['courseid' => (int)$course->id]);

        $this->assertSame(2, $report['matched']);
        $this->assertSame(1, $report['migrated']);
        $this->assertSame([['parameter' => 'site', 'variable' => 'sitename']], $report['skipped'][0]['parameters']);
        $this->assertStringContainsString('"site"', $report['skipped'][0]['reason']);
        $this->assertTrue($DB->record_exists('course_modules', ['id' => $skipped->cmid]));
        $bindings = json_decode(
            $DB->get_field('smarturl', 'parameters_json', ['id' => $report['items'][0]['smarturlid']]),
            true
        );
        $this->assertSame(['cm_id', 'site_url'], array_column($bindings, 'var'));
    }

    /**
     * A URL that cannot be migrated stays with its idnumber, is reported, and the others are migrated.
     */
    public function test_a_failure_keeps_the_original_and_goes_on(): void {
        global $DB;
        $this->resetAfterTest();
        $this->preventResetByRollback();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $broken = $this->getDataGenerator()->create_module('url', [
            'course' => $course->id,
            'externalurl' => 'ftp://example.org/file',
        ], ['idnumber' => 'broken']);
        $this->getDataGenerator()->create_module('url', ['course' => $course->id]);

        $report = url_migrator::run(['courseid' => (int)$course->id]);

        $this->assertSame(1, $report['migrated']);
        $this->assertSame([(int)$broken->cmid], array_column($report['failed'], 'oldcmid'));
        $this->assertNotEmpty($report['failed'][0]['reason']);
        $this->assertSame('broken', $DB->get_field('course_modules', 'idnumber', ['id' => $broken->cmid]));
        $this->assertSame(1, $DB->count_records('smarturl', ['course' => $course->id]));
        $this->assertSame(2, $DB->count_records('course_modules', ['course' => $course->id]));
        $this->assertFalse($DB->is_transaction_started());
    }
}
