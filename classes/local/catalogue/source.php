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

/**
 * Contract implemented by a Smart URL resource catalogue.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
interface source {
    /**
     * Lists resources the current user may select in the given course.
     *
     * Each item has a `title` and a `url`, and may have a `description` in plain text that helps tell it apart in the
     * picker of the activity form.
     *
     * @param \context_course $context Course context.
     * @return array Each item contains a title and a URL, and optionally a description.
     */
    public function resources(\context_course $context): array;
}
