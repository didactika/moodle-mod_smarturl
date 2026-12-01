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

use mod_smarturl\form\schema_item;
use mod_smarturl\local\metadata\category_manager;

/**
 * Covers the dialog that edits a resource field of the catalogue.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_smarturl\form\schema_item::class)]
final class schema_item_form_test extends \advanced_testcase {
    /**
     * Returns the options of the category menu of a new field, and the one chosen.
     *
     * @return array The labels by value, and the chosen value.
     */
    private function category_menu(): array {
        $form = new schema_item(null, null, 'post', '', [], true, ['section' => 'fields', 'id' => 0, 'remove' => 0]);
        $form->set_data_for_dynamic_submission();
        $mform = (new \ReflectionProperty($form, '_form'))->getValue($form);
        $select = $mform->getElement('categoryid');
        $labels = [];
        foreach ($select->_options as $option) {
            $labels[$option['attr']['value']] = $option['text'];
        }
        return [$labels, $select->getValue()[0] ?? null];
    }

    /**
     * Lists General once, as the category it is, and starts a new field on it.
     */
    public function test_general_shows_once(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $general = category_manager::for_name('General');
        category_manager::save(0, 'Smart URL test category', true);

        [$labels, $chosen] = $this->category_menu();
        $this->assertSame(1, count(array_keys($labels, 'General', true)));
        $this->assertArrayNotHasKey(0, $labels);
        $this->assertEquals($general->id, $chosen);
    }

    /**
     * Offers General, which a save creates, while no category of that name exists.
     */
    public function test_general_is_offered_before_it_exists(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $DB->delete_records('smarturl_meta_category', ['name' => 'General']);
        category_manager::save(0, 'Smart URL test category', true);

        [$labels] = $this->category_menu();
        $this->assertSame(get_string('defaultcategory', 'smarturl'), $labels[0]);
        $this->assertContains('Smart URL test category', $labels);
    }
}
