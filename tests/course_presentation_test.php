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
use mod_smarturl\local\presentation;

/**
 * Covers how a resource shows on the course page: its size, its description and its metadata.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\local\presentation::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\output\renderer::class)]
#[\PHPUnit\Framework\Attributes\CoversFunction('smarturl_cm_info_view')]
#[\PHPUnit\Framework\Attributes\CoversFunction('xmldb_smarturl_upgrade')]
final class course_presentation_test extends \advanced_testcase {
    /**
     * Keeps the presentations that do not say a size as they were, and validates the sizes that are given.
     */
    public function test_size_keys_are_optional_and_validated(): void {
        $legacy = (object)['display_mode' => 'CARD', 'presentation_json' => '{"course":"CARD"}'];
        $profile = presentation::for_instance($legacy);
        $this->assertSame(100, $profile['cardwidth']);
        $this->assertSame('2:1', $profile['coverratio']);
        $this->assertSame('--smu-card-width: 100%; --smu-cover-ratio: 2 / 1;', presentation::course_style($profile));

        $sized = (object)['presentation_json' => presentation::from_submission(
            (object)['smu_cardwidth' => '50', 'smu_coverratio' => '1:1'],
            $legacy,
        )];
        $profile = presentation::for_instance($sized);
        $this->assertSame(50, $profile['cardwidth']);
        $this->assertSame('1:1', $profile['coverratio']);
        $this->assertSame('CARD', $profile['course']);
        $this->assertSame('--smu-card-width: 50%; --smu-cover-ratio: 1 / 1;', presentation::course_style($profile));

        $api = (object)['presentation_json' => presentation::from_submission(
            (object)['presentation_json' => '{"launch":"EXTERNALTAB"}'],
            $sized,
        )];
        $this->assertSame(50, presentation::for_instance($api)['cardwidth']);
        $original = array_replace($profile, ['coverratio' => 'ORIGINAL']);
        $this->assertStringContainsString('--smu-cover-ratio: auto;', presentation::course_style($original));
        $this->assertSame('', presentation::course_style(array_replace($profile, ['course' => 'LINK'])));

        foreach (['{"cardwidth":40}', '{"coverratio":"3:2"}'] as $invalid) {
            try {
                presentation::from_submission((object)['presentation_json' => $invalid], $sized);
                $this->fail('An invalid size is accepted: ' . $invalid);
            } catch (\invalid_parameter_exception $error) {
                $this->assertStringContainsString('Invalid presentation option', $error->getMessage());
            }
        }
    }

    /**
     * Draws a link as Moodle draws an activity, with the description only when the activity shows it and the metadata as
     * badges, three at most and one that counts the rest.
     */
    public function test_link_shows_description_and_badges_as_moodle(): void {
        global $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $PAGE->set_url(new \moodle_url('/course/view.php', ['id' => $course->id]));
        $PAGE->set_context(\context_course::instance($course->id));
        foreach (['testauthor', 'testlevel', 'testlanguage', 'testformat', 'testlicence'] as $order => $key) {
            metadata_type_manager::save([
                'shortname' => $key,
                'name' => ucfirst($key),
                'display_priority' => 'PRIMARY',
                'sortorder' => $order,
            ]);
        }
        $shown = $this->getDataGenerator()->create_module('smarturl', [
            'course' => $course->id,
            'name' => 'Shown description',
            'intro' => '<p>About the shown resource.</p>',
            'showdescription' => 1,
            'presentation_json' => '{"course":"LINK","title":false,"icon":false}',
        ]);
        metadata_repository::replace_for_instance((int)$shown->id, array_map(
            static fn($key) => ['key' => $key, 'value' => 'Value of ' . $key],
            ['testauthor', 'testlevel', 'testlanguage', 'testformat', 'testlicence'],
        ));
        $hidden = $this->getDataGenerator()->create_module('smarturl', [
            'course' => $course->id,
            'name' => 'Hidden description',
            'intro' => '<p>About the hidden resource.</p>',
            'showdescription' => 0,
            'presentation_json' => '{"course":"LINK"}',
        ]);
        metadata_repository::replace_for_instance((int)$hidden->id, [['key' => 'testauthor', 'value' => 'Ada']]);

        $modinfo = get_fast_modinfo($course);
        $cm = $modinfo->get_cm($shown->cmid);
        $this->assertNotNull($cm->url, 'A link keeps the link Moodle draws, even with the name or the icon of a card hidden.');
        $content = $cm->get_formatted_content();
        $this->assertStringContainsString('About the shown resource.', $content);
        $this->assertSame(3, substr_count($content, 'badge rounded-pill text-bg-secondary'));
        $this->assertStringContainsString('>+2</button>', $content);
        $this->assertStringContainsString('data-title="Shown description"', $content);
        $this->assertStringNotContainsString('data-region="course-title"', $content);
        $this->assertStringNotContainsString('data-region="launch"', $cm->afterlink . $content);

        $cm = $modinfo->get_cm($hidden->cmid);
        $content = $cm->get_formatted_content();
        $this->assertStringNotContainsString('About the hidden resource.', $content);
        $this->assertSame(1, substr_count($content, 'badge rounded-pill text-bg-secondary'));
        $this->assertStringNotContainsString('data-action="show-details"', $content);
    }

    /**
     * Counts the badges the course page does not show and lists every detail, grouped, in the dialog.
     */
    public function test_badges_overflow_into_the_dialog(): void {
        global $PAGE;
        $this->resetAfterTest();
        $PAGE->set_url(new \moodle_url('/'));
        $PAGE->set_context(\context_system::instance());
        $renderer = $PAGE->get_renderer('mod_smarturl');
        $field = static fn($key, $value, $group = 'General', $datatype = 'TEXT') => [
            'key' => $key, 'label' => ucfirst($key), 'value' => $value, 'group' => $group, 'datatype' => $datatype,
        ];
        $three = [$field('author', 'Ada'), $field('level', 'Beginner'), $field('open', '1', 'Access', 'BOOLEAN')];
        $html = $renderer->resource_summary($three, '', 'Reference');
        $this->assertSame(3, substr_count($html, 'badge rounded-pill text-bg-secondary'));
        $this->assertStringNotContainsString('data-action="show-details"', $html);

        $five = array_merge($three, [
            $field('tags', 'AI, Data', 'Topics', 'TAGS'),
            $field('site', 'https://example.org', 'Access', 'URL'),
        ]);
        $html = $renderer->resource_summary($five, '<p>Text</p>', 'Reference');
        $this->assertStringContainsString('<p>Text</p>', $html);
        $this->assertStringContainsString('>+2</button>', $html);
        $this->assertStringContainsString(get_string('moredetails', 'smarturl', 2), $html);
        $this->assertStringContainsString('data-title="Reference"', $html);
        foreach (['General', 'Access', 'Topics'] as $group) {
            $this->assertStringContainsString('>' . $group . '</h3>', $html);
        }
        $this->assertStringContainsString('href="https://example.org"', $html);
        $this->assertStringContainsString('>AI</span>', $html);
        $this->assertStringContainsString('>Data</span>', $html);
        $this->assertMatchesRegularExpression('~>\s*' . get_string('yes') . '\s*<~', $html);
    }

    /**
     * Keeps showing the description of an activity whose presentation said to show it, as the standard setting takes over.
     */
    public function test_upgrade_moves_the_description_flag_to_showdescription(): void {
        global $CFG, $DB;
        $this->resetAfterTest();
        require_once($CFG->libdir . '/upgradelib.php');
        require_once($CFG->dirroot . '/mod/smarturl/db/upgrade.php');
        $course = $this->getDataGenerator()->create_course();
        $flagged = $this->getDataGenerator()->create_module('smarturl', ['course' => $course->id, 'showdescription' => 0]);
        $plain = $this->getDataGenerator()->create_module('smarturl', ['course' => $course->id, 'showdescription' => 0]);
        $DB->set_field('smarturl', 'presentation_json', '{"course":"CARD","description":true}', ['id' => $flagged->id]);
        $DB->set_field('smarturl', 'presentation_json', '{"course":"CARD","description":false}', ['id' => $plain->id]);

        set_config('version', 2026112704, 'mod_smarturl');
        $this->assertTrue(xmldb_smarturl_upgrade(2026112704));

        $this->assertEquals(1, $DB->get_field('course_modules', 'showdescription', ['id' => $flagged->cmid]));
        $this->assertEquals(0, $DB->get_field('course_modules', 'showdescription', ['id' => $plain->cmid]));
    }
}
