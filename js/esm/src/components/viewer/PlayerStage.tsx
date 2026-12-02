/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The stage of a resource, drawn with the Didactika design system: a card that holds its player, or its cover with the button
 * that launches it on the page, in a dialog or elsewhere.
 *
 * @module     mod_smarturl/components/viewer/PlayerStage
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useEffect, useRef, useState, type CSSProperties} from 'react';
import MoodleModal from '../common/MoodleModal';
import Pix from '../common/Pix';
import {trackView} from '../../services/api';
import type {ResourceViewProps} from '../../types';

/**
 * Draws the stage.
 *
 * @param props What the page of the resource draws.
 * @returns The stage.
 */
const PlayerStage = ({props}: {props: ResourceViewProps}) => {
    const embed = props.displayMode === 'EMBED';
    const inline = props.displayMode === 'INLINE_IFRAME';
    const modal = props.displayMode === 'MODAL';
    const [mounted, setMounted] = useState(embed);
    const [modalOpen, setModalOpen] = useState(false);
    const playerRef = useRef<HTMLDivElement>(null);
    const launched = useRef(false);

    useEffect(() => {
        if (mounted && launched.current) {
            playerRef.current?.focus();
        }
    }, [mounted]);

    const player = (focusable: boolean) => <div data-region="player" ref={focusable ? playerRef : undefined}
        tabIndex={focusable ? -1 : undefined} style={{'--smu-ratio': props.ratio} as CSSProperties}
        dangerouslySetInnerHTML={{__html: props.playerHtml}}/>;

    const launch = () => {
        launched.current = true;
        void trackView(props.cmid).catch(() => undefined);
        if (modal) {
            setModalOpen(true);
        } else {
            setMounted(true);
        }
    };

    const icon = <Pix html={props.icons.launch}/>;
    const label = modal ? props.strings.launchmodal : props.strings.launchiframe;

    return <section className="card overflow-hidden" data-region="stage">
        {mounted ? player(!embed) : <div data-region="cover"
            className={props.thumbnailUrl ? undefined : 'd-flex align-items-center justify-content-center bg-light py-5'}>
            {props.thumbnailUrl && <img className="img-fluid w-100 d-block" data-region="cover-image" src={props.thumbnailUrl}
                alt="" referrerPolicy="strict-origin-when-cross-origin"/>}
            {modal || inline
                ? <button type="button" className="btn btn-primary btn-icon btn-lg" data-region="launch"
                    data-action={modal ? 'open-modal' : 'launch-inline'} aria-label={label} title={label}
                    onClick={launch}>{icon}</button>
                : <a className="btn btn-primary btn-icon btn-lg" data-region="launch" data-action="launch" href={props.goUrl}
                    target="_blank" rel="noopener noreferrer" aria-label={props.primaryLabel}
                    title={props.primaryLabel}>{icon}</a>}
        </div>}
        {modalOpen && <MoodleModal title={props.name} large onClose={() => setModalOpen(false)}>
            <div className="mod-smarturl" data-region="dialog-content">{player(false)}</div>
        </MoodleModal>}
    </section>;
};

export default PlayerStage;
