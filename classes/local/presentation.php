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

namespace mod_smarturl\local;

/**
 * Presentation settings shared by the activity, course, and auxiliary viewer.
 *
 * @package    mod_smarturl
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class presentation {
    /** @var array Supported configuration values and their language string keys. */
    public const OPTIONS = [
        'course' => ['LINK', 'CARD', 'IMAGE'],
        'launch' => ['AUTO', 'ACTIVITY', 'VIEWERTAB', 'VIEWERWINDOW', 'EXTERNAL', 'EXTERNALTAB', 'EXTERNALWINDOW', 'INLINE'],
        'viewer' => ['AUTO', 'EMBED', 'POSTER', 'LINK', 'MODAL'],
        'poster' => ['AUTO', 'UPLOAD', 'URL', 'PROVIDER', 'NONE'],
    ];

    /** @var array Boolean configuration keys. */
    public const FLAGS = ['title', 'icon', 'description', 'play', 'protected', 'gateway', 'deferred'];

    /** @var int[] Widths of a card or an image on the course page, as a percentage of the room of the activity. */
    public const CARD_WIDTHS = [100, 75, 66, 50, 33, 25];

    /** @var string[] Proportions of the cover on the course page: the one of the image, or a fixed one it is cropped to. */
    public const COVER_RATIOS = ['2:1', 'ORIGINAL', '16:9', '4:3', '1:1', '21:9'];

    /**
     * Refreshes affected course icons after the administrator changes the setting.
     */
    public static function refresh_course_cache(): void {
        rebuild_course_cache(0, true);
    }

    /**
     * Resolves stored or legacy settings into a complete profile.
     *
     * @param \stdClass $instance Activity record.
     * @return array
     */
    public static function for_instance(\stdClass $instance): array {
        $legacy = self::legacy((string)($instance->display_mode ?? 'AUTO'), !empty($instance->show_description));
        $saved = json_decode($instance->presentation_json ?? '', true);
        return is_array($saved) ? array_replace($legacy, self::validate($saved)) : $legacy;
    }

    /**
     * Maps the original combined display modes to independent settings.
     *
     * @param string $mode Original display mode.
     * @param bool $description Whether the course description is enabled.
     * @return array
     */
    public static function legacy(string $mode, bool $description = false): array {
        [$launch, $viewer] = match ($mode) {
            'NEW' => ['EXTERNALTAB', 'LINK'],
            'OPEN' => ['EXTERNAL', 'LINK'],
            'POPUP' => ['EXTERNALWINDOW', 'LINK'],
            'EMBED' => ['ACTIVITY', 'EMBED'],
            'INLINE_IFRAME' => ['INLINE', 'POSTER'],
            'MODAL' => ['ACTIVITY', 'MODAL'],
            'CARD' => ['ACTIVITY', 'POSTER'],
            default => ['AUTO', 'AUTO'],
        };
        return [
            'course' => $mode === 'CARD' ? 'CARD' : 'LINK',
            'launch' => $launch,
            'viewer' => $viewer,
            'poster' => 'AUTO',
            'title' => true,
            'icon' => true,
            'description' => $description,
            'play' => false,
            'protected' => false,
            'gateway' => false,
            'deferred' => false,
            'coursefields' => null,
            'viewerfields' => null,
            'cardwidth' => 100,
            'coverratio' => '2:1',
        ];
    }

    /**
     * Validates the submitted settings, preserving omitted options.
     *
     * @param array $input Submitted options.
     * @return array
     */
    public static function validate(array $input): array {
        $validated = [];
        foreach (self::OPTIONS as $key => $options) {
            if (array_key_exists($key, $input)) {
                if (!in_array($input[$key], $options, true)) {
                    throw new \invalid_parameter_exception('Invalid presentation option: ' . $key);
                }
                $validated[$key] = $input[$key];
            }
        }
        foreach (self::FLAGS as $key) {
            if (array_key_exists($key, $input)) {
                $validated[$key] = (bool)$input[$key];
            }
        }
        if (array_key_exists('cardwidth', $input)) {
            if (!is_numeric($input['cardwidth']) || !in_array((int)$input['cardwidth'], self::CARD_WIDTHS, true)) {
                throw new \invalid_parameter_exception('Invalid presentation option: cardwidth');
            }
            $validated['cardwidth'] = (int)$input['cardwidth'];
        }
        if (array_key_exists('coverratio', $input)) {
            if (!in_array($input['coverratio'], self::COVER_RATIOS, true)) {
                throw new \invalid_parameter_exception('Invalid presentation option: coverratio');
            }
            $validated['coverratio'] = $input['coverratio'];
        }
        foreach (['coursefields', 'viewerfields'] as $key) {
            if (!array_key_exists($key, $input)) {
                continue;
            }
            if ($input[$key] !== null && !is_array($input[$key])) {
                throw new \invalid_parameter_exception('Invalid metadata selection: ' . $key);
            }
            $validated[$key] = $input[$key] === null ? null : array_values(array_unique(array_map(
                static fn($field) => clean_param((string)$field, PARAM_ALPHANUMEXT),
                $input[$key]
            )));
        }
        return $validated;
    }

    /**
     * Encodes native form controls or applies a partial API update.
     *
     * @param \stdClass $data Submitted fields.
     * @param \stdClass|null $existing Current activity record.
     * @return string|null
     */
    public static function from_submission(\stdClass $data, ?\stdClass $existing = null): ?string {
        $changes = [];
        if (property_exists($data, 'presentation_json')) {
            $changes = json_decode($data->presentation_json ?: "{}", true, 512, JSON_THROW_ON_ERROR);
        } else {
            foreach (array_merge(array_keys(self::OPTIONS), self::FLAGS, ['cardwidth', 'coverratio']) as $key) {
                $field = 'smu_' . $key;
                if (property_exists($data, $field)) {
                    $changes[$key] = $data->$field;
                }
            }
            foreach (['coursefields', 'viewerfields'] as $key) {
                $mode = 'smu_' . $key . 'mode';
                $items = 'smu_' . $key;
                if (property_exists($data, $mode)) {
                    $changes[$key] = match ($data->$mode) {
                        'NONE' => [],
                        'SELECT' => (array)($data->$items ?? []),
                        default => null,
                    };
                }
            }
        }
        if (!$changes) {
            return $existing->presentation_json ?? null;
        }
        $base = $existing ? self::for_instance($existing) : self::legacy($data->display_mode ?? "AUTO");
        $updated = array_replace($base, self::validate($changes));
        if (!empty($changes['deferred'])) {
            $updated['gateway'] = false;
        }
        return json_encode($updated, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Returns the CSS variables that size a card or an image on the course page.
     *
     * @param array $profile Resolved presentation.
     * @return string Inline style, empty for the link layout.
     */
    public static function course_style(array $profile): string {
        if ($profile['course'] === 'LINK') {
            return '';
        }
        $ratio = $profile['coverratio'] === 'ORIGINAL' ? 'auto' : str_replace(':', ' / ', $profile['coverratio']);
        return '--smu-card-width: ' . (int)$profile['cardwidth'] . '%; --smu-cover-ratio: ' . $ratio . ';';
    }

    /**
     * Selects visible fields in the requested order.
     *
     * @param array $entries Visible metadata.
     * @param array|null $keys Selected field keys, or null for defaults.
     * @param bool $primaryonly Use primary entries only by default.
     * @param int $limit Most primary entries taken by default, or zero for all of them.
     * @return array
     */
    public static function select_fields(array $entries, ?array $keys, bool $primaryonly = false, int $limit = 3): array {
        if ($keys === null) {
            if (!$primaryonly) {
                return $entries;
            }
            $primary = array_values(array_filter($entries, static fn($entry) => $entry['priority'] === 'PRIMARY'));
            return $limit > 0 ? array_slice($primary, 0, $limit) : $primary;
        }

        $ordered = [];
        $bykey = [];
        foreach ($entries as $entry) {
            $bykey[$entry['key']][] = $entry;
        }
        foreach ($keys as $key) {
            array_push($ordered, ...($bykey[$key] ?? []));
        }
        return $ordered;
    }
}
