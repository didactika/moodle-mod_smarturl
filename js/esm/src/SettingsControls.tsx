/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/SettingsControls
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useEffect} from 'react';
import {installSettingsMenus} from './lib/selectMenus';
import {installSettingsLayout, type SettingsLayoutStrings} from './lib/settingsLayout';

/**
 * Lays the settings page of Smart URL or of one of its extensions out with the design system and gives its selects the
 * menu of the system.
 *
 * @param props What the save bar says.
 * @returns Nothing visible of its own.
 */
export default function SettingsControls({strings}: {strings: SettingsLayoutStrings}) {
    useEffect(() => {
        installSettingsLayout(strings);
        return installSettingsMenus();
    }, [strings]);
    return null;
}
