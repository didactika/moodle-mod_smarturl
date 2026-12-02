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
 * Checks the availability a web service sends for a Smart URL: a standard Moodle availability tree.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class availability_tree {
    /**
     * The availability to keep on the course module.
     *
     * @param string|null $json What was sent; empty means no restriction.
     * @return string|null The tree, or null for no restriction.
     * @throws \invalid_parameter_exception When it is not an availability tree.
     */
    public static function normalise(?string $json): ?string {
        if ($json === null || trim($json) === '') {
            return null;
        }

        $tree = json_decode($json, true);

        if (
            !is_array($tree) || !isset($tree['c']) || !is_array($tree['c'])
                || !in_array($tree['op'] ?? '', ['&', '|', '!&', '!|'], true)
        ) {
            throw new \invalid_parameter_exception('Invalid availability tree.');
        }

        return $tree['c'] === [] ? null : json_encode($tree, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
