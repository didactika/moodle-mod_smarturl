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

/**
 * Renders every template of the plugin with the example context it documents, as the check of Mustache templates does, so a
 * template that no longer matches its example, or breaks, is caught here.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversNothing]
final class template_examples_test extends \advanced_testcase {
    /**
     * Lists the templates of the plugin.
     *
     * @return array Each template by its name.
     */
    public static function template_provider(): array {
        $templates = [];
        foreach (glob(__DIR__ . '/../templates/*.mustache') as $file) {
            $name = basename($file, '.mustache');
            $templates[$name] = [$name];
        }
        return $templates;
    }

    /**
     * Documents a valid example and renders it into markup that keeps the design system: no class of its own.
     *
     * @param string $name Template name.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('template_provider')]
    public function test_example_renders(string $name): void {
        global $PAGE;
        $this->resetAfterTest();
        $source = file_get_contents(__DIR__ . "/../templates/{$name}.mustache");
        $this->assertStringContainsString("@template mod_smarturl/{$name}", $source);
        $this->assertStringContainsString('@copyright', $source);
        $this->assertStringContainsString('GNU General Public License', $source);
        $this->assertMatchesRegularExpression('~Example context \(json\):\s*(\{.*?\})\s*\}\}~s', $source);
        preg_match('~Example context \(json\):\s*(\{.*?\})\s*\}\}~s', $source, $match);
        $context = json_decode($match[1], true);
        $this->assertIsArray($context, "The example context of {$name} is not valid JSON.");

        $PAGE->set_url('/mod/smarturl/view.php');
        $PAGE->set_context(\context_system::instance());
        $html = $PAGE->get_renderer('mod_smarturl')->render_from_template("mod_smarturl/{$name}", $context);
        $this->assertIsString($html);
        $this->assertDoesNotMatchRegularExpression('~class="[^"]*\bsmu-~', $html, "{$name} uses a class of its own.");
    }
}
