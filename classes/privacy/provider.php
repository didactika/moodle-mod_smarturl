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
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;

/**
 * Privacy Subsystem implementation for mod_smarturl.
 *
 * The activity keeps no personal data in its own tables. When a teacher puts URL variables in the address of a resource, the
 * address sent to the external site can carry data of the user who opens it, so that data is declared as sent to an external
 * location. As nothing is stored, there is nothing to export or delete.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describes the data the activity sends to the external site of a resource.
     *
     * @param collection $collection The collection to add the description to.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->link_external_location('externalresource', [
            'userid' => 'privacy:metadata:externalresource:userid',
            'username' => 'privacy:metadata:externalresource:username',
            'email' => 'privacy:metadata:externalresource:email',
            'idnumber' => 'privacy:metadata:externalresource:idnumber',
            'fullname' => 'privacy:metadata:externalresource:fullname',
            'lang' => 'privacy:metadata:externalresource:lang',
            'roles' => 'privacy:metadata:externalresource:roles',
            'profilefields' => 'privacy:metadata:externalresource:profilefields',
        ], 'privacy:metadata:externalresource');
        return $collection;
    }

    /**
     * The activity stores no data of any user, so no context holds any.
     *
     * @param int $userid The user to search.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        return new contextlist();
    }

    /**
     * The activity stores no data of any user, so no user has data in a context.
     *
     * @param userlist $userlist The list to fill.
     */
    public static function get_users_in_context(userlist $userlist): void {
    }

    /**
     * Nothing to export: what is sent to an external site is not kept.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
    }

    /**
     * Nothing to delete.
     *
     * @param \context $context The context.
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
    }

    /**
     * Nothing to delete.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
    }

    /**
     * Nothing to delete.
     *
     * @param approved_userlist $userlist The approved users.
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
    }
}
