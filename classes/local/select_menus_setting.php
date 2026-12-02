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
 * A heading of a settings page of Smart URL, or of one of its extensions, that adds the menu of the design system to the selects
 * of the page.
 *
 * The heading writes its title and its description as Moodle does, and a hidden marker that loads the menu. The menu is a
 * progressive enhancement: each select stays in its place and keeps its value, its events and its validation.
 *
 * @package mod_smarturl
 * @copyright 2026 Didactika.org
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class select_menus_setting extends \admin_setting_heading {
    /**
     * Writes the heading and the marker that loads the menu.
     *
     * @param mixed $data Unused.
     * @param string $query Admin search.
     * @return string
     */
    public function output_html($data, $query = '') {
        global $PAGE;
        return parent::output_html($data, $query) . $PAGE->get_renderer('mod_smarturl')->select_menus();
    }
}
