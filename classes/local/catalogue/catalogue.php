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

namespace mod_smarturl\local\catalogue;

use mod_smarturl\local\url\resource_target;

/**
 * The resources the enabled catalogue extensions offer to the editor of a Smart URL.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class catalogue {
    /**
     * The enabled catalogues, by their name.
     *
     * @return array<int, array{name: string, title: string}> The plugin name and the visible name of each catalogue.
     */
    public static function catalogues(): array {
        $catalogues = [];
        foreach (\mod_smarturl\plugininfo\smarturlsource::get_enabled_plugins() as $name) {
            if (self::source($name)) {
                $catalogues[] = ['name' => (string)$name, 'title' => get_string('pluginname', 'smarturlsource_' . $name)];
            }
        }
        \core_collator::asort_array_of_arrays_by_key($catalogues, 'title');
        return array_values($catalogues);
    }

    /**
     * The resources of one enabled catalogue the current user may choose in a course, with a valid link each and no link
     * twice.
     *
     * @param \context_course $context Course context.
     * @param string $name The plugin name of the catalogue.
     * @return array<int, array{title: string, url: string, host: string, description: string}>
     * @throws \invalid_parameter_exception When the catalogue is not an enabled one.
     */
    public static function resources(\context_course $context, string $name): array {
        if (!in_array($name, array_column(self::catalogues(), 'name'), true)) {
            throw new \invalid_parameter_exception('Unknown catalogue: ' . $name);
        }
        $resources = [];
        foreach (self::source($name)->resources($context) as $item) {
            try {
                $url = resource_target::normalise((string)($item['url'] ?? ''), true);
            } catch (\invalid_parameter_exception) {
                continue;
            }
            if (isset($resources[$url])) {
                continue;
            }
            $resources[$url] = [
                'title' => format_string((string)($item['title'] ?? ''), true, ['context' => $context]),
                'url' => $url,
                'host' => (string)parse_url($url, PHP_URL_HOST),
                'description' => shorten_text(trim((string)($item['description'] ?? '')), 200),
            ];
        }
        return array_values($resources);
    }

    /**
     * Collects a deduplicated set of links for the editor, from every enabled catalogue.
     *
     * @param \context_course $context Course context.
     * @return array URL to title.
     */
    public static function choices(\context_course $context): array {
        $choices = [];
        foreach (self::catalogues() as $catalogue) {
            foreach (self::resources($context, $catalogue['name']) as $resource) {
                $choices[$resource['url']] ??= $resource['title'];
            }
        }
        return $choices;
    }

    /**
     * The source of a catalogue, when it is installed and implements the contract.
     *
     * @param string $name The plugin name of the catalogue.
     * @return source|null
     */
    private static function source(string $name): ?source {
        $class = "\\smarturlsource_{$name}\\source";
        return is_subclass_of($class, source::class) ? new $class() : null;
    }
}
