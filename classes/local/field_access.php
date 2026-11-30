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

namespace mod_smarturl\local;

/**
 * Says whether a person may change a group of settings of a Smart URL, from the capabilities of the plugin.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class field_access {
    /** @var array<string, string> The capability that governs each group of settings. */
    public const CAPABILITIES = [
        'general' => 'mod/smarturl:editgeneral',
        'externalurl' => 'mod/smarturl:editurl',
        'display' => 'mod/smarturl:editdisplay',
        'completion' => 'mod/smarturl:editcompletion',
        'availability' => 'mod/smarturl:editavailability',
        'metadata' => 'mod/smarturl:editmetadata',
    ];

    /**
     * Whether a person may change a group of settings.
     *
     * @param string $group One of the keys of {@see self::CAPABILITIES}; any other group is free.
     * @param \context $context The module, or the course when the activity is being created.
     * @param int $userid The person.
     * @return bool
     */
    public static function can_edit(string $group, \context $context, int $userid): bool {
        $capability = self::CAPABILITIES[$group] ?? null;

        return $capability === null || has_capability($capability, $context, $userid);
    }
}
