/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * @module     mod_smarturl/hooks/useSkeleton
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useEffect, useRef, useState} from 'react';

/** How long a change may take before its placeholders show, in milliseconds. */
const SKELETON_DELAY = 300;

/** How long placeholders stay once they show, in milliseconds, so they never flash. */
const SKELETON_MIN = 300;

/**
 * Whether a list shows its placeholders while it changes: only when the change is slow, and then for a moment at least. Until
 * then the rows on show stay, dimmed.
 *
 * @param pending Whether the list is changing.
 * @returns Whether to show the placeholders.
 */
export const useSkeleton = (pending: boolean): boolean => {
    const [shown, setShown] = useState(false);
    const since = useRef(0);

    useEffect(() => {
        if (pending && shown) {
            return undefined;
        }
        if (pending) {
            const timer = window.setTimeout(() => {
                since.current = Date.now();
                setShown(true);
            }, SKELETON_DELAY);
            return () => window.clearTimeout(timer);
        }
        if (!shown) {
            return undefined;
        }
        const timer = window.setTimeout(() => setShown(false), Math.max(0, since.current + SKELETON_MIN - Date.now()));
        return () => window.clearTimeout(timer);
    }, [pending, shown]);

    return shown;
};
