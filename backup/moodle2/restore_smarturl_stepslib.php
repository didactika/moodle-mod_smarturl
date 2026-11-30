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

use mod_smarturl\local\metadata\metadata_repository;

/**
 * Structure step to restore a mod_smarturl activity.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_smarturl_activity_structure_step extends restore_activity_structure_step {
    /** @var array<int, array{key: string, value: string}> */
    private array $metadatabuffer = [];

    /**
     * Defines restore paths.
     *
     * @return array
     */
    protected function define_structure(): array {
        $smarturl = new restore_path_element('smarturl', '/activity/smarturl');
        $metavalue = new restore_path_element('metavalue', '/activity/smarturl/metavalues/metavalue');

        $this->add_subplugin_structure('smarturlcomp', $smarturl);

        return $this->prepare_activity_structure([$smarturl, $metavalue]);
    }

    /**
     * Restores base smarturl record.
     *
     * @param array $data Backup row data.
     */
    protected function process_smarturl($data): void {
        global $DB;

        $data = (object)$data;
        $data->course = $this->get_courseid();
        $newitemid = $DB->insert_record('smarturl', $data);
        $this->apply_activity_instance($newitemid);
    }

    /**
     * Buffers metadata entry until files/cmid are finalized.
     *
     * @param array $data Backup metadata entry.
     */
    protected function process_metavalue($data): void {
        $data = (object)$data;
        if (!empty($data->key) && isset($data->value_text)) {
            $this->metadatabuffer[] = [
                'key' => (string)$data->key,
                'value' => (string)$data->value_text,
                'archived' => (int)($data->archived ?? 0),
            ];
        }
    }

    /**
     * Restores files and metadata entries.
     */
    protected function after_execute(): void {
        global $DB;

        $this->add_related_files('mod_smarturl', 'intro', null);
        $this->add_related_files('mod_smarturl', 'poster', null);
        $this->add_related_files('mod_smarturl', 'resource', null);
        $this->add_related_files('mod_smarturl', 'translation', null);

        $smarturlid = (int)$this->get_new_parentid('smarturl');
        if ($smarturlid > 0 && !empty($this->metadatabuffer)) {
            metadata_repository::replace_for_instance($smarturlid, array_filter(
                $this->metadatabuffer,
                static fn($entry) => !$entry['archived']
            ));
            foreach ($this->metadatabuffer as $entry) {
                if ($entry['archived']) {
                    $DB->insert_record('smarturl_meta_value', (object)[
                        'smarturlid' => $smarturlid,
                        'custom_key' => $entry['key'],
                        'value_text' => $entry['value'],
                        'archived' => 1,
                        'timemodified' => time(),
                    ]);
                }
            }
        }
    }
}
