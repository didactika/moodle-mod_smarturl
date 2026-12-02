/**
 * This file is part of Moodle - https://moodle.org/
 *
 * Adds the menu of the design system to the selects of the form or the page it is mounted in: the activity form and the settings
 * pages of the plugin and of its extensions. It is a progressive enhancement: each select stays in its place and keeps its value,
 * its events and its validation. Outside a form it does nothing.
 *
 * @module     mod_smarturl/SelectMenus
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useEffect, useRef} from 'react';
import {installSelectMenus} from './lib/selectMenus';

/**
 * Finds the form it is mounted in and adds the menu to its selects.
 *
 * @returns A hidden marker.
 */
export default function SelectMenus() {
    const marker = useRef<HTMLSpanElement>(null);
    useEffect(() => {
        const form = marker.current?.closest('form');
        return form ? installSelectMenus(form) : undefined;
    }, []);
    return <span ref={marker} hidden/>;
}
