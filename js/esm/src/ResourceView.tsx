/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The page of a resource, drawn with the Didactika design system: the stage, a bar with its duration and the link that opens
 * it elsewhere, and its description.
 *
 * @module     mod_smarturl/ResourceView
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import PlayerStage from './components/viewer/PlayerStage';
import Pix from './components/common/Pix';
import type {ResourceViewProps} from './types';

/**
 * Draws the page of a resource.
 *
 * @param props What the page draws.
 * @returns The page.
 */
const ResourceView = (props: ResourceViewProps) => {
    const embed = props.displayMode === 'EMBED';

    return <div className="d-grid gap-3" data-region="resource">
        <PlayerStage props={props}/>

        {(props.durationLabel || embed) && <div className="d-flex flex-wrap align-items-center justify-content-between gap-3"
            data-region="resource-bar">
            <div>{props.durationLabel && <span className="badge badge-soft rounded-pill text-bg-secondary">
                {props.durationLabel}
            </span>}</div>
            {embed && <a className="btn btn-outline-secondary btn-sm" href={props.goUrl} target="_blank"
                rel="noopener noreferrer"><Pix html={props.icons.external}/>{props.strings.openresource}</a>}
        </div>}

        {props.intro && <section className="d-grid gap-2" data-region="description">
            <h2 className="h5 mb-0">{props.strings.description}</h2>
            <div className="description" dangerouslySetInnerHTML={{__html: props.intro}}/>
        </section>}
    </div>;
};

export default ResourceView;
