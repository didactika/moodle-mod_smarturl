/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The pager of the catalogue: the page size, the rows on show and the four arrows to the first, the previous, the next and the
 * last page.
 *
 * @module     mod_smarturl/components/admin/CataloguePager
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useId} from 'react';
import Pix from '../common/Pix';

interface Props {
    sizes: number[];
    size: number;
    range: string;
    first: boolean;
    last: boolean;
    icons: Record<string, string>;
    strings: Record<string, string>;
    onSize: (size: number) => void;
    onPage: (to: Move) => void;
}

/** Where an arrow of the pager goes. */
export type Move = 'first' | 'prev' | 'next' | 'last';

/**
 * Draws the pager.
 *
 * @param props The sizes offered and chosen, the rows on show, whether the page is the first or the last, the icons and texts.
 * @returns The pager.
 */
const CataloguePager = ({sizes, size, range, first, last, icons, strings: t, onSize, onPage}: Props) => {
    const id = useId();

    const arrows: [Move, boolean, string, string][] = [
        ['first', first, t.firstpage, 't/angles-left'],
        ['prev', first, t.previous, 'i/previous'],
        ['next', last, t.next, 'i/next'],
        ['last', last, t.lastpage, 't/angles-right'],
    ];

    return <div className="d-flex flex-wrap align-items-center justify-content-between gap-3 small text-body-secondary"
        data-region="pager">
        <div className="d-none d-sm-flex align-items-center gap-2">
            <label htmlFor={id} className="mb-0">{t.pagerlabel}</label>
            <select className="form-select form-select-sm" id={id} data-region="perpage" value={size}
                onChange={event => onSize(Number(event.target.value))}>
                {sizes.map(option => <option key={option} value={option}>{option || t.all}</option>)}
            </select>
        </div>
        <div className="d-flex flex-wrap align-items-center gap-3 ms-auto">
            <span className="text-body text-nowrap" role="status" data-region="range">{range}</span>
            <div className="btn-group">
                {arrows.map(([move, nowhere, label, icon]) => <button key={move} type="button"
                    className={'btn btn-outline-secondary btn-sm btn-icon' + (nowhere ? ' invisible' : '')} data-action={move}
                    title={label} aria-label={label} aria-hidden={nowhere} tabIndex={nowhere ? -1 : undefined}
                    onClick={() => onPage(move)}><Pix html={icons[icon]}/></button>)}
            </div>
        </div>
    </div>;
};

export default CataloguePager;
