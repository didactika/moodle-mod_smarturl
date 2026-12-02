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

namespace mod_smarturl\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\metadata\types\external_location;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;
use core_privacy\tests\provider_testcase;

/**
 * Covers what Smart URL declares to the privacy subsystem: the data sent to the external site of a resource, and nothing stored.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\privacy\provider::class)]
final class provider_test extends provider_testcase {
    /**
     * Declares the external site of a resource with every user field a URL variable can send to it.
     */
    public function test_metadata_declares_the_external_site(): void {
        $items = provider::get_metadata(new collection('mod_smarturl'))->get_collection();
        $this->assertCount(1, $items);
        $location = reset($items);
        $this->assertInstanceOf(external_location::class, $location);
        $this->assertSame('externalresource', $location->get_name());
        $this->assertSame(
            ['userid', 'username', 'email', 'idnumber', 'fullname', 'lang', 'roles', 'profilefields'],
            array_keys($location->get_privacy_fields()),
        );
    }

    /**
     * Keeps no data of a user who opens resources, so there is nothing to find, export or delete.
     */
    public function test_nothing_is_stored_for_a_user(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_and_enrol($course);
        $smarturl = $this->getDataGenerator()->create_module('smarturl', ['course' => $course->id]);
        $context = \context_module::instance($smarturl->cmid);

        $this->assertEmpty(provider::get_contexts_for_userid((int)$user->id)->get_contextids());
        $userlist = new userlist($context, 'mod_smarturl');
        provider::get_users_in_context($userlist);
        $this->assertCount(0, $userlist);

        provider::delete_data_for_users(new approved_userlist($context, 'mod_smarturl', [(int)$user->id]));
        provider::delete_data_for_all_users_in_context($context);
        $this->assertTrue((new \core_privacy\manager())->component_is_compliant('mod_smarturl'));
    }
}
