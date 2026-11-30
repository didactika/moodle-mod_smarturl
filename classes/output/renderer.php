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

namespace mod_smarturl\output;

use core\output\plugin_renderer_base;

/**
 * Theme extension points for Smart URL screens and fragments.
 *
 * @package mod_smarturl
 * @copyright 2026 Didactika.org
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class renderer extends plugin_renderer_base {
    /**
     * Renders the activity viewer.
     *
     * @param resource_page $page Presentation data.
     * @return string
     */
    protected function render_resource_page(resource_page $page): string {
        return $this->render_react_component($page->get_react_component_name(), $page->get_react_component_props($this));
    }

    /**
     * Renders the site catalogue.
     *
     * @param admin_config_page $page Presentation data.
     * @return string
     */
    protected function render_admin_config_page(admin_config_page $page): string {
        return $this->render_react_component($page->get_react_component_name(), $page->get_react_component_props($this));
    }

    /**
     * Renders the appearance preview button.
     *
     * @param preview_widget $page Presentation data.
     * @return string
     */
    protected function render_preview_widget(preview_widget $page): string {
        return $this->render_react_component($page->get_react_component_name(), $page->get_react_component_props($this));
    }

    /**
     * Renders the resource field and variable builder.
     *
     * @param form_builder_widget $page Presentation data.
     * @return string
     */
    protected function render_form_builder_widget(form_builder_widget $page): string {
        return $this->render_react_component($page->get_react_component_name(), $page->get_react_component_props($this));
    }

    /**
     * Renders the inline player in the course.
     *
     * @param course_preview $page Presentation data.
     * @return string
     */
    protected function render_course_preview(course_preview $page): string {
        return $this->render_react_component($page->get_react_component_name(), $page->get_react_component_props($this));
    }

    /**
     * Renders the resource card on a course page.
     *
     * @param array $data Course card template data.
     * @return string
     */
    public function course_card(array $data): string {
        return $this->render_from_template('mod_smarturl/course_card', $data);
    }

    /**
     * Renders the head a resource draws for itself in a course when it hides the name or the icon Moodle would draw.
     *
     * @param array $data The name, the address and its attributes, the icon (empty for none), its purpose and the tools.
     * @return string
     */
    public function course_title(array $data): string {
        $icon = '';
        if ($data['iconurl'] !== '') {
            $icon = \html_writer::div(
                \html_writer::empty_tag('img', ['src' => $data['iconurl'], 'class' => 'activityicon', 'alt' => '']),
                'activityiconcontainer smaller ' . s($data['purpose'])
            );
        }
        $link = \html_writer::link($data['url'], s($data['name']), $data['attributes'] + ['class' => 'fw-bold']);
        return \html_writer::div($icon . $link . $data['tools'], 'd-flex align-items-center gap-2', [
            'data-region' => 'course-title',
        ]);
    }

    /**
     * Renders the body of the draft preview.
     *
     * @param array $data Draft preview template data.
     * @return string
     */
    public function draft_preview(array $data): string {
        return $this->render_from_template('mod_smarturl/draft_preview', $data);
    }

    /**
     * Renders the button and dialog content for resource information.
     *
     * @param array $fields Visible resource metadata.
     * @param string $description Formatted course resource description.
     * @param string $placement Where it sits: 'cover' over the cover image, or 'title' beside the name or under it.
     * @return string
     */
    public function resource_tools(array $fields, string $description = '', string $placement = 'title'): string {
        if (!$fields && trim($description) === '') {
            return '';
        }
        $data = [
            'placement' => $placement === 'cover' ? 'cover' : 'title',
            'detailhtml' => $this->resource_details($fields, $description),
            'details' => get_string('resourceinformation', 'smarturl'),
            'mount' => $this->render_react_component('mod_smarturl/ResourceTools', (object)[]),
        ];
        return $this->render_from_template('mod_smarturl/resource_tools', $data);
    }

    /**
     * Renders what a resource of the link style shows under its name in a course: its description and its metadata as chips.
     *
     * @param array $fields Visible metadata.
     * @param string $description Formatted resource description.
     * @return string Empty when there is nothing to show.
     */
    public function resource_summary(array $fields, string $description = ''): string {
        $chips = [];
        foreach ($fields as $field) {
            $value = (string)$field['value'];
            if ($field['datatype'] === 'BOOLEAN') {
                $value = get_string(in_array(strtolower($value), ['1', 'true', 'yes', 'si'], true) ? 'yes' : 'no');
            }
            if ($value !== '') {
                $chips[] = ['label' => $field['label'], 'value' => $value];
            }
        }
        if ($chips === [] && trim($description) === '') {
            return '';
        }
        return $this->render_from_template('mod_smarturl/resource_summary', [
            'description' => $description,
            'haschips' => $chips !== [],
            'chips' => $chips,
        ]);
    }

    /**
     * Renders the grouped resource data for an activity or information modal.
     *
     * @param array $fields Visible metadata.
     * @param string $description Formatted resource description.
     * @return string
     */
    public function resource_details(array $fields, string $description = ''): string {
        $groups = [];
        foreach ($fields as $field) {
            $group = $field['group'] ?: get_string('metadataheading', 'smarturl');
            if ($field['datatype'] === 'URL' && preg_match('~^https?://~i', $field['value'])) {
                $field['url'] = $field['value'];
            } else if ($field['datatype'] === 'BOOLEAN') {
                $truth = in_array(strtolower($field['value']), ['1', 'true', 'yes', 'si'], true);
                $field['value'] = get_string($truth ? 'yes' : 'no');
            }
            $groups[$group][] = $field;
        }
        return $this->render_from_template('mod_smarturl/resource_details', [
            'groups' => array_map(
                static fn($name, $items) => ['name' => $name, 'items' => $items],
                array_keys($groups),
                array_values($groups),
            ),
            'hasgroups' => !empty($groups),
            'description' => $description,
            'descriptionlabel' => get_string('description'),
        ]);
    }
}
