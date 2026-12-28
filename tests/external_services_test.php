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

use mod_smarturl\external\create_instances;
use mod_smarturl\external\delete_instances;
use mod_smarturl\external\get_instances;
use mod_smarturl\external\get_metadata;
use mod_smarturl\external\list_meta_types;
use mod_smarturl\external\list_param_defs;
use mod_smarturl\external\set_metadata;
use mod_smarturl\external\track_view;
use mod_smarturl\external\update_instances;
use mod_smarturl\local\presentation;

/**
 * Tests Smart URL external web services.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\external\create_instances::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\external\set_metadata::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\external\get_instances::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\external\update_instances::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\external\delete_instances::class)]
final class external_services_test extends \advanced_testcase {
    /**
     * Tests full WS lifecycle: create, create again by idnumber, get, update availability, metadata, track_view, delete.
     */
    public function test_external_lifecycle_roundtrip(): void {
        global $DB;
        $this->resetAfterTest(true);
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course(['enablecompletion' => 1]);
        $user = $this->getDataGenerator()->create_and_enrol($course, 'student');

        $created = create_instances::execute([[
            'courseid' => (int)$course->id,
            'section' => 1,
            'name' => 'IA Chapter 1',
            'externalurl' => 'https://example.org/watch?u={{user_username}}',
            'idnumber' => 'catalogue-item-1',
            'displaymode' => 'POPUP',
            'popupwidth' => 1200,
            'popupheight' => 800,
            'completion' => 2,
            'completionview' => 1,
            'availability' => '{"op":"|","c":[{"type":"date","d":">=","t":1700000000}],"show":false}',
            'metadata' => [
                ['key' => 'category', 'value' => 'campus-capitulo IA'],
                ['key' => 'language', 'value' => 'es'],
                ['key' => 'custom_topic', 'value' => 'Architecture'],
            ],
        ]]);

        $this->assertCount(1, $created);
        $this->assertTrue($created[0]['created']);
        $cmid = $created[0]['cmid'];

        $again = create_instances::execute([[
            'courseid' => (int)$course->id,
            'section' => 1,
            'name' => 'IA Chapter 1',
            'externalurl' => 'https://example.org/other',
            'idnumber' => 'catalogue-item-1',
        ]]);
        $this->assertFalse($again[0]['created']);
        $this->assertSame($cmid, $again[0]['cmid']);
        $this->assertSame(
            json_decode('{"op":"|","c":[{"type":"date","d":">=","t":1700000000}],"show":false}', true),
            json_decode((string)$DB->get_field('course_modules', 'availability', ['id' => $cmid]), true),
        );

        $listed = get_instances::execute([(int)$course->id], 0, 10);
        $this->assertSame(1, $listed['total']);
        $this->assertFalse($listed['hasmore']);
        $this->assertCount(1, $listed['items']);
        $this->assertEquals('POPUP', $listed['items'][0]['displaymode']);
        $this->assertCount(3, $listed['items'][0]['metadata']);
        $this->assertArrayNotHasKey('lockedfields', $listed['items'][0]);
        $this->assertArrayNotHasKey('managedby', $listed['items'][0]);

        // Schema catalog endpoints support pagination cleanly.
        $mtypes = list_meta_types::execute(true, 0, 5);
        $this->assertGreaterThan(5, $mtypes['total']);
        $this->assertTrue($mtypes['hasmore']);
        $this->assertCount(5, $mtypes['items']);

        $pdefs = list_param_defs::execute(true, 0, 5);
        $this->assertGreaterThan(5, $pdefs['total']);
        $this->assertTrue($pdefs['hasmore']);
        $this->assertCount(5, $pdefs['items']);

        // The availability sent replaces the one of the course module, and an empty one clears it.
        $updated = update_instances::execute([[
            'cmid' => $cmid,
            'name' => 'IA Chapter 1 Updated',
            'availability' => '{"op":"&","c":[{"type":"date","d":">=","t":1750000000}],"showc":[false]}',
        ]]);
        $this->assertTrue($updated[0]['updated']);
        $avail = json_decode((string)$DB->get_field('course_modules', 'availability', ['id' => $cmid]), true);
        $this->assertSame('&', $avail['op']);
        $this->assertCount(1, $avail['c']);
        update_instances::execute([['cmid' => $cmid, 'availability' => '']]);
        $this->assertNull($DB->get_field('course_modules', 'availability', ['id' => $cmid]));

        // Metadata filtering & merge/replace WS.
        $merged = set_metadata::execute($cmid, [['key' => 'reviewer', 'value' => 'QA Team']], 'merge');
        $this->assertSame(4, $merged['count']);

        $meta = get_metadata::execute($cmid, 'Architecture', 'Custom', 0, 10);
        $this->assertSame(1, $meta['total']);
        $this->assertFalse($meta['hasmore']);
        $this->assertSame('custom_topic', $meta['items'][0]['key']);

        // Track view completion WS as student.
        $this->setUser($user);
        $tracked = track_view::execute($cmid);
        $this->assertTrue($tracked['tracked']);

        $this->setAdminUser();
        $deleted = delete_instances::execute([$cmid]);
        $this->assertTrue($deleted[0]['deleted']);
        $this->assertSame(0, get_instances::execute([(int)$course->id])['total']);
    }

    /**
     * A display mode changes how a saved presentation opens and keeps the rest of it.
     */
    public function test_display_mode_updates_a_saved_presentation(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module('smarturl', ['course' => $course->id]);
        update_instances::execute([['cmid' => (int)$module->cmid, 'presentationjson' => '{"course":"CARD","play":true}']]);

        update_instances::execute([['cmid' => (int)$module->cmid, 'displaymode' => 'popup']]);

        $instance = $DB->get_record('smarturl', ['id' => $module->id], '*', MUST_EXIST);
        $profile = presentation::for_instance($instance);
        $this->assertSame('EXTERNALWINDOW', $profile['launch']);
        $this->assertSame('LINK', $profile['viewer']);
        $this->assertSame('CARD', $profile['course']);
        $this->assertTrue($profile['play']);

        update_instances::execute([[
            'cmid' => (int)$module->cmid,
            'displaymode' => 'EMBED',
            'presentationjson' => '{"launch":"INLINE"}',
        ]]);
        $instance = $DB->get_record('smarturl', ['id' => $module->id], '*', MUST_EXIST);
        $this->assertSame('INLINE', presentation::for_instance($instance)['launch']);
    }

    /**
     * A refused metadata value creates no course module.
     */
    public function test_create_with_a_rejected_value_leaves_no_course_module(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();

        try {
            create_instances::execute([[
                'courseid' => (int)$course->id,
                'section' => 1,
                'name' => 'Refused',
                'externalurl' => 'https://example.org',
                'metadata' => [['key' => 'year', 'value' => 'soon']],
            ]]);
            $this->fail('The value should be refused.');
        } catch (\invalid_parameter_exception) {
            $this->assertFalse($DB->record_exists('course_modules', ['course' => $course->id]));
        }
    }
}
