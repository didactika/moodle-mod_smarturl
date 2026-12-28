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

use mod_smarturl\local\metadata\metadata_repository;
use mod_smarturl\local\metadata\metadata_type_manager;

/**
 * Tests configurable metadata schemas and high-volume normalized metadata queries.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\local\metadata\metadata_type_manager::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\local\metadata\metadata_repository::class)]
final class metadata_manager_test extends \advanced_testcase {
    /**
     * Tests metadata type CRUD and storing/querying 60+ metadata entries efficiently.
     */
    public function test_high_volume_metadata_and_type_lifecycle(): void {
        global $DB;
        $this->resetAfterTest(true);

        $course = $this->getDataGenerator()->create_course();
        $smarturl = $this->getDataGenerator()->create_module('smarturl', ['course' => $course->id]);

        $customtype = metadata_type_manager::save([
            'shortname' => 'resolution_profile',
            'name' => 'Resolution Profile',
            'group_name' => 'Technical',
            'datatype' => 'BADGE',
            'display_priority' => 'PRIMARY',
        ]);
        $this->assertEquals('resolution_profile', $customtype->shortname);

        $hiddentype = metadata_type_manager::save([
            'shortname' => 'internal_checksum',
            'name' => 'Internal Checksum',
            'group_name' => 'Technical',
            'datatype' => 'TEXT',
            'display_priority' => 'HIDDEN',
        ]);

        $entries = [
            ['key' => 'category', 'value' => 'campus-capitulo IA'],
            ['key' => 'resolution_profile', 'value' => '1080p'],
            ['key' => $hiddentype->shortname, 'value' => 'sha256:abc'],
            ['key' => 'adhoc_custom_field', 'value' => 'Custom attribute value'],
        ];
        for ($i = 1; $i <= 60; $i++) {
            $entries[] = ['key' => "custom_attr_{$i}", 'value' => "Value {$i}"];
        }

        metadata_repository::replace_for_instance((int)$smarturl->id, $entries);

        $visible = metadata_repository::for_instance((int)$smarturl->id, false);
        $this->assertCount(63, $visible); // Excludes HIDDEN internal_checksum.

        $all = metadata_repository::for_instance((int)$smarturl->id, true);
        $this->assertCount(64, $all);

        // Deleting a type preserves existing stored values under custom_key.
        metadata_type_manager::delete((int)$customtype->id);
        $afterdelete = metadata_repository::for_instance((int)$smarturl->id, false);
        $keys = array_column($afterdelete, 'key');
        $this->assertContains('resolution_profile', $keys);
        $this->assertFalse($DB->record_exists('smarturl_meta_type', ['id' => $customtype->id]));
    }

    /**
     * A value its field type refuses is rejected before anything is written; a stored value is not checked again and a
     * disabled field is skipped.
     */
    public function test_rejected_value_leaves_nothing_half_saved(): void {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/mod/smarturl/lib.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $smarturl = $this->getDataGenerator()->create_module('smarturl', ['course' => $course->id, 'name' => 'Original']);
        $refused = [['key' => 'year', 'value' => 'soon']];

        try {
            smarturl_update_instance((object)[
                'instance' => $smarturl->id,
                'coursemodule' => $smarturl->cmid,
                'name' => 'Changed',
                'metadata_entries' => $refused,
            ]);
            $this->fail('The value should be refused.');
        } catch (\invalid_parameter_exception) {
            $this->assertSame('Original', $DB->get_field('smarturl', 'name', ['id' => $smarturl->id]));
        }

        $count = $DB->count_records('smarturl');
        try {
            smarturl_add_instance((object)[
                'course' => $course->id,
                'name' => 'New',
                'externalurl' => 'https://example.org',
                'metadata_entries' => $refused,
            ]);
            $this->fail('The value should be refused.');
        } catch (\invalid_parameter_exception) {
            $this->assertSame($count, $DB->count_records('smarturl'));
        }

        $DB->insert_record('smarturl_meta_value', (object)[
            'smarturlid' => $smarturl->id,
            'typeid' => $DB->get_field('smarturl_meta_type', 'id', ['shortname' => 'year']),
            'value_text' => 'soon',
            'sortorder' => 1,
            'timemodified' => time(),
        ]);
        metadata_repository::validate_for_instance((int)$smarturl->id, $refused);

        $DB->set_field('smarturl_meta_type', 'enabled', 0, ['shortname' => 'year']);
        metadata_repository::validate_for_instance((int)$smarturl->id, [['key' => 'year', 'value' => 'later']]);
    }

    /**
     * The activity form reports a refused value on the resource details section.
     */
    public function test_form_reports_a_rejected_value(): void {
        global $CFG, $PAGE;
        require_once($CFG->dirroot . '/course/modlib.php');
        require_once($CFG->dirroot . '/mod/smarturl/mod_form.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $smarturl = $this->getDataGenerator()->create_module('smarturl', ['course' => $course->id]);
        $PAGE->set_course($course);
        $cm = get_coursemodule_from_instance('smarturl', $smarturl->id, $course->id, false, MUST_EXIST);
        [$cm, , , $data, $section] = get_moduleinfo_data($cm, $course);
        $form = new \mod_smarturl_mod_form($data, $section->section, $cm, $course);

        $submitted = [
            'metadata_json' => '[{"key":"year","value":"soon"}]',
            'availabilityconditionsjson' => '',
        ] + (array)$data;
        $this->assertArrayHasKey('metadatainfo', $form->validation($submitted, []));
        $submitted['metadata_json'] = '[{"key":"year","value":"2026"}]';
        $this->assertArrayNotHasKey('metadatainfo', $form->validation($submitted, []));
    }
}
