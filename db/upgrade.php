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

/**
 * Upgrade steps for mod_smarturl.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Executes upgrade steps between versions.
 *
 * @param int $oldversion Previously installed version.
 * @return bool True on completion.
 */
function xmldb_smarturl_upgrade(int $oldversion): bool {
    global $DB;

    if ($oldversion < 2026112502) {
        $manager = $DB->get_manager();
        if (!$manager->table_exists('smarturl_meta_category')) {
            $manager->install_one_table_from_xmldb_file(__DIR__ . '/install.xml', 'smarturl_meta_category');
        }
        foreach (
            [
            'smarturl' => [
                new xmldb_field('presentation_json', XMLDB_TYPE_TEXT, null, null, null, null, null, 'duration_seconds'),
                new xmldb_field('translations_json', XMLDB_TYPE_TEXT, null, null, null, null, null, 'presentation_json'),
            ],
            'smarturl_meta_type' => [
                new xmldb_field('categoryid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'description'),
            ],
            'smarturl_meta_value' => [
                new xmldb_field('archived', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'custom_key'),
            ],
            ] as $tablename => $fields
        ) {
            $table = new xmldb_table($tablename);
            foreach ($fields as $field) {
                if (!$manager->field_exists($table, $field)) {
                    $manager->add_field($table, $field);
                }
            }
        }

        \mod_smarturl\local\metadata\category_manager::backfill();
        foreach (get_config('mod_smarturl') as $name => $value) {
            if ($name === 'lockadmins' || str_starts_with($name, 'adminperm_')) {
                unset_config($name, 'mod_smarturl');
            }
        }
        upgrade_mod_savepoint(true, 2026112502, 'smarturl');
    }

    if ($oldversion < 2026112700) {
        // The combined open mode was replaced by the independent launch, viewer and poster defaults.
        unset_config('defaultdisplay', 'mod_smarturl');
        upgrade_mod_savepoint(true, 2026112700, 'smarturl');
    }
    if ($oldversion < 2026112701) {
        $manager = $DB->get_manager();
        $table = new xmldb_table('smarturl_policy');
        if ($manager->table_exists($table)) {
            $manager->drop_table($table);
        }
        upgrade_mod_savepoint(true, 2026112701, 'smarturl');
    }
    if ($oldversion < 2026112705) {
        $moduleid = $DB->get_field('modules', 'id', ['name' => 'smarturl']);
        $rows = $DB->get_recordset_sql(
            'SELECT cm.id, cm.course, s.display_mode, s.show_description, s.presentation_json
               FROM {course_modules} cm
               JOIN {smarturl} s ON s.id = cm.instance
              WHERE cm.module = :moduleid AND cm.showdescription = 0',
            ['moduleid' => $moduleid],
        );
        $courses = [];
        foreach ($rows as $row) {
            try {
                $show = \mod_smarturl\local\presentation::for_instance($row)['description'];
            } catch (\invalid_parameter_exception) {
                $show = !empty($row->show_description);
            }
            if ($show) {
                $DB->set_field('course_modules', 'showdescription', 1, ['id' => $row->id]);
                $courses[(int)$row->course] = true;
            }
        }
        $rows->close();
        foreach (array_keys($courses) as $courseid) {
            rebuild_course_cache($courseid, true);
        }
        upgrade_mod_savepoint(true, 2026112705, 'smarturl');
    }
    return true;
}
