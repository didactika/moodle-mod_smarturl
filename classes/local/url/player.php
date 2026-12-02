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

namespace mod_smarturl\local\url;

/**
 * Contract implemented by an installable resource player.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
interface player {
    /**
     * Returns a resource descriptor when the provider supports a validated URL.
     *
     * A frame target may name in `allow` the browser features its player needs besides autoplay and full screen, such
     * as `encrypted-media`; the frame that holds it lends them to the player.
     *
     * @param string $url Resolved URL.
     * @return array|null Target with a recognised kind, destination, optional poster, markup and frame features.
     */
    public function describe(string $url): ?array;
}
