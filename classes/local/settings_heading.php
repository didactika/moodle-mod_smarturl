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
 * Lays the settings page of Smart URL or of one of its extensions out with the design system and adds its select menu.
 *
 * @package mod_smarturl
 * @copyright 2026 Didactika.org
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class settings_heading extends \admin_setting_heading {
    /**
     * Renders the settings heading and activates the select menus for this form.
     *
     * @param mixed $data Current settings.
     * @param string $query Admin search.
     * @return string
     */
    public function output_html($data, $query = '') {
        global $PAGE;
        $PAGE->requires->js_call_amd('mod_smarturl/settings_layout', 'installSettingsLayout', [[
            'unsaved' => get_string('settingsunsaved', 'smarturl'),
            'discard' => get_string('settingsdiscard', 'smarturl'),
            'save' => get_string('savechanges'),
        ]]);
        $PAGE->requires->js_call_amd('mod_smarturl/select_menus', 'installSettingsMenus');
        return parent::output_html($data, $query);
    }
}
