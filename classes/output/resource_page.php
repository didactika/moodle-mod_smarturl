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

use core\output\react_component_renderable;
use mod_smarturl\local\viewer_data;

/**
 * Renders the Smart URL viewer and high-volume metadata explorer via React (Moodle 5.3+).
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class resource_page implements react_component_renderable, \renderable {
    /**
     * Constructor.
     *
     * @param \stdClass $smarturl Activity instance record.
     * @param \stdClass $course Course record.
     * @param \cm_info|\stdClass $cm Course module.
     * @param \context_module $context Module context.
     * @param \stdClass $user Current user.
     */
    public function __construct(
        /** @var \stdClass Activity record. */
        private readonly \stdClass $smarturl,
        /** @var \stdClass Course record. */
        private readonly \stdClass $course,
        /** @var \cm_info|\stdClass Course module. */
        private readonly \cm_info|\stdClass $cm,
        /** @var \context_module Activity context. */
        private readonly \context_module $context,
        /** @var \stdClass Current user. */
        private readonly \stdClass $user,
    ) {
    }

    /**
     * Component name mounted by core/react_autoinit.
     *
     * @return string
     */
    #[\Override]
    public function get_react_component_name(): string {
        return 'mod_smarturl/ResourceView';
    }

    /**
     * Initial props passed to ResourceView.tsx.
     *
     * @param \renderer_base $renderer Moodle renderer.
     * @return \stdClass
     */
    #[\Override]
    public function get_react_component_props(\renderer_base $renderer): \stdClass {
        $view = viewer_data::prepare($this->smarturl, $this->course, $this->user, $this->context);
        $displaymode = $view['mode'];
        $duration = $this->smarturl->duration_seconds !== null ? (int)$this->smarturl->duration_seconds : null;
        $durationlabel = null;
        if ($duration !== null && $duration > 0) {
            $mins = intdiv($duration, 60);
            $secs = $duration % 60;
            $durationlabel = $mins > 0 ? "{$mins}m {$secs}s" : "{$secs}s";
        }
        $playable = !empty($view['target']['playable']) || in_array($view['target']['kind'], ['video', 'audio'], true);

        return (object)[
            'cmid' => (int)$this->cm->id,
            'name' => $view['name'],
            'intro' => $view['intro'],
            'playerHtml' => $view['player'],
            'goUrl' => (new \moodle_url('/mod/smarturl/go.php', ['id' => $this->cm->id, 'fromviewer' => 1]))->out(false),
            'displayMode' => $displaymode,
            'ratio' => viewer_data::aspect_ratio($this->smarturl),
            'thumbnailUrl' => $view['poster'] ?: null,
            'durationLabel' => $durationlabel,
            'primaryLabel' => $displaymode === 'POPUP'
                ? get_string('launchpopup', 'smarturl')
                : get_string('openexternal', 'smarturl'),
            'icons' => [
                'launch' => $renderer->render_from_template('mod_smarturl/launch_icon', ['playable' => $playable]),
                'external' => $renderer->pix_icon('i/externallink', ''),
            ],
            'strings' => [
                'openresource' => get_string('openexternal', 'smarturl'),
                'launchiframe' => get_string('launchiframe', 'smarturl'),
                'launchmodal' => get_string('launchmodal', 'smarturl'),
                'description' => get_string('description'),
            ],
        ];
    }
}
