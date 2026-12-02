/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * Shared TypeScript types for mod_smarturl frontend modules.
 *
 * @module     mod_smarturl/types
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** What the page of a resource draws: its stage, the bar under it and its description. */
export interface ResourceViewProps {
    /** The course module. */
    cmid: number;
    /** The name of the resource. */
    name: string;
    /** The description, already formatted by Moodle. */
    intro: string;
    /** The player, already rendered by Moodle. */
    playerHtml: string;
    /** The address that opens the resource elsewhere. */
    goUrl: string;
    /** How the page shows the resource: EMBED, INLINE_IFRAME, MODAL or a direct launch. */
    displayMode: string;
    /** The ratio of the player, as CSS reads it ("16 / 9"). */
    ratio: string;
    /** The cover of the resource, if it has one. */
    thumbnailUrl: string | null;
    /** How long the resource lasts, ready to read, if it says so. */
    durationLabel: string | null;
    /** The label of a launch that opens the resource elsewhere. */
    primaryLabel: string;
    /** The icons Moodle rendered: the one of the launch and the one of a link that opens elsewhere. */
    icons: {launch: string; external: string};
    /** The texts of the page. */
    strings: Record<string, string>;
}
