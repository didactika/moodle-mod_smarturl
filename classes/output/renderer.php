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
    /** @var int Badges a link shows on the course page before the one that counts the rest. */
    private const COURSE_BADGES = 3;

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
     * @param string $placement Where it sits: 'cover' over the cover image, 'title' beside the name or under it, or 'badges'
     *     after the badges of a link, as a badge that counts the details not shown.
     * @param string $title Title of the dialog: the title of the resource.
     * @param int $more Details not shown, counted by the badge of the 'badges' placement.
     * @return string
     */
    public function resource_tools(
        array $fields,
        string $description = '',
        string $placement = 'title',
        string $title = '',
        int $more = 0,
    ): string {
        if (!$fields && trim($description) === '') {
            return '';
        }
        $placement = in_array($placement, ['cover', 'badges'], true) ? $placement : 'title';
        $data = [
            'placement' => $placement,
            'detailhtml' => $this->resource_details($fields, $description),
            'details' => $placement === 'badges'
                ? get_string('moredetails', 'smarturl', $more) : get_string('resourceinformation', 'smarturl'),
            'title' => $title !== '' ? $title : get_string('resourceinformation', 'smarturl'),
            'more' => $placement === 'badges' ? '+' . $more : '',
            'mount' => $this->render_react_component('mod_smarturl/ResourceTools', (object)[]),
        ];
        return $this->render_from_template('mod_smarturl/resource_tools', $data);
    }

    /**
     * Renders what a resource of the link layout shows under its name in a course: its description, when the activity shows
     * it, and its metadata as badges, three at most and a badge that opens all of them in a dialog when there are more.
     *
     * @param array $fields Visible metadata.
     * @param string $description Formatted resource description.
     * @param string $title Title of the resource, for the dialog with all the details.
     * @return string Empty when there is nothing to show.
     */
    public function resource_summary(array $fields, string $description = '', string $title = ''): string {
        $badges = [];
        foreach (self::detail_entries($fields) as $entry) {
            $badges[] = ['label' => $entry['label'], 'value' => implode(', ', $entry['values'])];
        }
        if ($badges === [] && trim($description) === '') {
            return '';
        }
        $shown = array_slice($badges, 0, self::COURSE_BADGES);
        $more = count($badges) - count($shown);
        return $this->render_from_template('mod_smarturl/resource_summary', [
            'description' => $description,
            'hasbadges' => $badges !== [],
            'badges' => $shown,
            'more' => $more > 0 ? $this->resource_tools($fields, '', 'badges', $title, $more) : '',
        ]);
    }

    /**
     * Renders the grouped resource data for an activity or information dialog: the description first, then each group with its
     * title and its details as a description list, whose lists of values are badges.
     *
     * @param array $fields Visible metadata.
     * @param string $description Formatted resource description.
     * @return string
     */
    public function resource_details(array $fields, string $description = ''): string {
        $groups = [];
        foreach (self::detail_entries($fields) as $entry) {
            $groups[$entry['group']][] = [
                'label' => $entry['label'],
                'value' => implode(', ', $entry['values']),
                'url' => $entry['url'],
                'list' => $entry['list'],
                'values' => array_map(static fn($value) => ['value' => $value], $entry['values']),
            ];
        }
        return $this->render_from_template('mod_smarturl/resource_details', [
            'groups' => array_map(
                static fn($name, $items) => ['name' => $name, 'items' => $items],
                array_keys($groups),
                array_values($groups),
            ),
            'hasgroups' => !empty($groups),
            'description' => $description,
        ]);
    }

    /**
     * Returns the hidden marker that adds the menu of the design system to the selects of the form or the page it is in.
     *
     * @return string
     */
    public function select_menus(): string {
        return \html_writer::span(
            $this->render_react_component('mod_smarturl/SelectMenus', (object)[]),
            '',
            ['hidden' => 'hidden', 'data-region' => 'select-menus'],
        );
    }

    /**
     * Returns the hidden marker that makes the catalogue button of the activity form open its dialog.
     *
     * @param int $courseid Course of the activity.
     * @param int $cmid Course module of the activity, 0 while it is being created.
     * @param array $catalogues The enabled catalogues, with their plugin name and visible name.
     * @return string
     */
    public function catalogue_picker(int $courseid, int $cmid, array $catalogues): string {
        $keys = ['catalogueresource', 'cataloguelist', 'cataloguesearch', 'cataloguenone', 'cataloguenomatch', 'catalogueerror'];
        $strings = [];
        foreach ($keys as $key) {
            $strings[$key] = get_string($key, 'smarturl');
        }
        $strings['loading'] = get_string('loading');
        return \html_writer::span(
            $this->render_react_component('mod_smarturl/CataloguePicker', (object)[
                'courseid' => $courseid,
                'cmid' => $cmid,
                'catalogues' => $catalogues,
                'strings' => $strings,
            ]),
            '',
            ['hidden' => 'hidden', 'data-region' => 'catalogue-picker'],
        );
    }

    /**
     * Joins the values of a field, readable as words: yes or no for a boolean, a link for a web address, a list for tags.
     *
     * @param array $fields Visible metadata.
     * @return array Label, group, values, the address of a link and whether the values are a list, by field.
     */
    private static function detail_entries(array $fields): array {
        $entries = [];
        foreach ($fields as $field) {
            $value = trim((string)$field['value']);
            if ($value === '') {
                continue;
            }
            $datatype = (string)($field['datatype'] ?? 'TEXT');
            $values = [$value];
            if ($datatype === 'BOOLEAN') {
                $values = [get_string(in_array(strtolower($value), ['1', 'true', 'yes', 'si'], true) ? 'yes' : 'no')];
            } else if (in_array($datatype, ['TAGS', 'BADGE'], true)) {
                $values = array_values(array_filter(array_map('trim', explode(',', $value)), 'strlen'));
            }
            $key = (string)($field['key'] ?? $field['label']);
            if (!isset($entries[$key])) {
                $entries[$key] = [
                    'label' => (string)$field['label'],
                    'group' => (string)($field['group'] ?? '') ?: get_string('metadataheading', 'smarturl'),
                    'values' => [],
                    'url' => '',
                    'list' => in_array($datatype, ['TAGS', 'BADGE'], true),
                ];
            }
            array_push($entries[$key]['values'], ...$values);
            $entries[$key]['list'] = $entries[$key]['list'] || count($entries[$key]['values']) > 1;
            if ($datatype === 'URL' && count($entries[$key]['values']) === 1 && preg_match('~^https?://~i', $value)) {
                $entries[$key]['url'] = $value;
            } else {
                $entries[$key]['url'] = '';
            }
        }
        return array_values($entries);
    }
}
