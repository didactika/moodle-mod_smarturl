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

use core\output\named_templatable;
use mod_smarturl\local\viewer_data;

/**
 * Renders the Smart URL viewer and high-volume metadata explorer via Mustache + AMD (Moodle 4.5 - 5.2).
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class resource_page implements named_templatable, \renderable {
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
     * Returns the Mustache template name.
     *
     * @param \renderer_base $renderer Renderer.
     * @return string
     */
    public function get_template_name(\renderer_base $renderer): string {
        return 'mod_smarturl/resource_view';
    }

    /**
     * Exports template variables and JSON state payload for Mustache + AMD hydration.
     *
     * @param \renderer_base $output Renderer.
     * @return array<string, mixed>
     */
    public function export_for_template(\renderer_base $output): array {
        $view = viewer_data::prepare($this->smarturl, $this->course, $this->user, $this->context);
        $displaymode = $view['mode'];
        $poster = $view['poster'];
        $duration = $this->smarturl->duration_seconds !== null ? (int)$this->smarturl->duration_seconds : null;

        $primarylabel = $displaymode === 'POPUP'
            ? get_string('launchpopup', 'smarturl')
            : get_string('openexternal', 'smarturl');

        $playable = !empty($view['target']['playable']) || in_array($view['target']['kind'], ['video', 'audio'], true);
        $ratio = viewer_data::aspect_ratio($this->smarturl);
        $gourl = new \moodle_url('/mod/smarturl/go.php', ['id' => $this->cm->id, 'fromviewer' => 1]);
        $payload = [
            'cmid' => (int)$this->cm->id,
            'name' => $view['name'],
            'playerHtml' => $view['player'],
            'ratio' => $ratio,
        ];

        $durationlabel = null;
        if ($duration !== null && $duration > 0) {
            $mins = intdiv($duration, 60);
            $secs = $duration % 60;
            $durationlabel = $mins > 0 ? "{$mins}m {$secs}s" : "{$secs}s";
        }

        return [
            'cmid' => (int)$this->cm->id,
            'name' => $view['name'],
            'intro' => $view['intro'],
            'playable' => $playable,
            'playerhtml' => $view['player'],
            'gourl' => $gourl->out(false),
            'primarylabel' => $primarylabel,
            'isembed' => $displaymode === 'EMBED',
            'isinline' => $displaymode === 'INLINE_IFRAME',
            'ismodal' => $displaymode === 'MODAL',
            'isdirect' => !in_array($displaymode, ['EMBED', 'INLINE_IFRAME', 'MODAL'], true),
            'thumbnailurl' => $poster,
            'hasthumbnail' => !empty($poster),
            'durationlabel' => $durationlabel,
            'hasduration' => $durationlabel !== null,
            // The bar under the stage shows only when it has something: the duration, or the link of an embedded resource.
            'hasbar' => $durationlabel !== null || $displaymode === 'EMBED',
            'ratio' => $ratio,
            'strings' => [
                'openresource' => get_string('openexternal', 'smarturl'),
                'launchiframe' => get_string('launchiframe', 'smarturl'),
                'launchmodal' => get_string('launchmodal', 'smarturl'),
                'description' => get_string('description'),
            ],
            'payloadjson' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ];
    }
}
