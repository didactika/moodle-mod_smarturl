/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The player of a resource on the course page, folded until it is opened: it loads and counts the view on its first opening.
 *
 * @module     mod_smarturl/CoursePreview
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useState, type CSSProperties} from 'react';
import {trackView} from './services/api';

interface CoursePreviewProps {
    cmid: number;
    label: string;
    player: string;
    ratio: string;
}

/**
 * Draws the folded player.
 *
 * @param props The activity, the label of the button, the player Moodle rendered and its ratio.
 * @returns The folded player.
 */
const CoursePreview = ({cmid, label, player, ratio}: CoursePreviewProps) => {
    const [loaded, setLoaded] = useState(false);
    return <details data-region="course-preview" onToggle={event => {
        if (event.currentTarget.open && !loaded) {
            setLoaded(true);
            void trackView(cmid, false).catch(() => undefined);
        }
    }}>
        <summary className="btn btn-outline-secondary btn-sm">{label}</summary>
        <div className="mt-2 overflow-hidden rounded" data-region="player" style={{'--smu-ratio': ratio} as CSSProperties}
            dangerouslySetInnerHTML={{__html: loaded ? player : ''}}/>
    </details>;
};

export default CoursePreview;
