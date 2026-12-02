/**
 * This file is part of Moodle - https://moodle.org/
 *
 * The button of the activity form that opens the catalogues of Smart URL in a dialog, as the file picker of Moodle opens its
 * repositories: the catalogues on one side, the resources of the one chosen on the other, with a search. The resources of a
 * catalogue are asked for when it is opened, once. Choosing one copies its link, and its title when the title is empty.
 *
 * @module     mod_smarturl/CataloguePicker
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useEffect, useMemo, useRef, useState} from 'react';
import MoodleModal from './components/common/MoodleModal';
import {getCatalogueResources, type CatalogueResource} from './services/api';

interface Catalogue {
    name: string;
    title: string;
}

interface Props {
    courseid: number;
    cmid: number;
    catalogues: Catalogue[];
    strings: Record<'catalogueresource' | 'cataloguelist' | 'cataloguesearch' | 'cataloguenone' | 'cataloguenomatch'
        | 'catalogueerror' | 'loading', string>;
}

type State = {status: 'loading'} | {status: 'failed'} | {status: 'ready'; resources: CatalogueResource[]};

/**
 * Folds a text for a search that ignores case and accents.
 *
 * @param value The text.
 * @returns The folded text.
 */
const fold = (value: string): string => value.normalize('NFD').replace(/[̀-ͯ]/g, '').toLocaleLowerCase();

/**
 * Copies a resource into the form: its link, and its title when the title is empty.
 *
 * @param form The activity form.
 * @param resource The resource chosen.
 */
export function applyResource(form: HTMLFormElement, resource: CatalogueResource): void {
    const link = form.elements.namedItem('externalurl');
    const title = form.elements.namedItem('name');
    if (link instanceof HTMLInputElement) {
        link.value = resource.url;
        link.dispatchEvent(new Event('input', {bubbles: true}));
        link.dispatchEvent(new Event('change', {bubbles: true}));
    }
    if (title instanceof HTMLInputElement && title.value.trim() === '') {
        title.value = resource.title;
        title.dispatchEvent(new Event('input', {bubbles: true}));
        title.dispatchEvent(new Event('change', {bubbles: true}));
    }
}

/**
 * The content of the dialog: the catalogues, the search and the resources of the catalogue open.
 *
 * @param props What the button knows, and what happens when a resource is chosen.
 * @returns The content.
 */
function Picker({courseid, cmid, catalogues, strings, onChoose}: Props & {onChoose: (resource: CatalogueResource) => void}) {
    const cache = useRef(new Map<string, Promise<CatalogueResource[]>>());
    const [current, setCurrent] = useState(catalogues[0]?.name ?? '');
    const [state, setState] = useState<State>({status: 'loading'});
    const [search, setSearch] = useState('');
    const field = useRef<HTMLInputElement>(null);

    useEffect(() => {
        let active = true;
        setState({status: 'loading'});
        let request = cache.current.get(current);
        if (!request) {
            request = getCatalogueResources(courseid, cmid, current).then(response => response.resources);
            request.catch(() => cache.current.delete(current));
            cache.current.set(current, request);
        }
        request.then(resources => {
            if (active) {
                setState({status: 'ready', resources});
            }
        }).catch(() => {
            if (active) {
                setState({status: 'failed'});
            }
        });
        return () => {
            active = false;
        };
    }, [courseid, cmid, current]);

    useEffect(() => {
        field.current?.focus();
    }, []);

    const shown = useMemo(() => {
        if (state.status !== 'ready') {
            return [];
        }
        const words = fold(search.trim()).split(/\s+/).filter(Boolean);
        return state.resources.filter(resource =>
            words.every(word => fold(`${resource.title} ${resource.url} ${resource.description}`).includes(word)));
    }, [state, search]);

    const line = (text: string, loading = false) => <div className="list-group-item text-muted text-body-secondary"
        data-region="catalogue-message">
        {loading && <span className="spinner-border spinner-border-sm me-2" aria-hidden="true"/>}
        {text}
    </div>;

    return <div className="mod-smarturl" data-region="dialog-content">
        <div className="row" data-region="catalogue-picker">
            <nav className="col-md-4 mb-3 mb-md-0" aria-label={strings.cataloguelist}>
                <div className="list-group">
                    {catalogues.map(catalogue => <button key={catalogue.name} type="button" data-catalogue={catalogue.name}
                        className={'list-group-item list-group-item-action' + (catalogue.name === current ? ' active' : '')}
                        aria-current={catalogue.name === current ? 'true' : undefined}
                        onClick={() => setCurrent(catalogue.name)}>{catalogue.title}</button>)}
                </div>
            </nav>
            <div className="col-md-8">
                <div className="mb-3" role="search">
                    <input ref={field} type="search" className="form-control" data-region="catalogue-search"
                        placeholder={strings.cataloguesearch} aria-label={strings.cataloguesearch} value={search}
                        onChange={event => setSearch(event.target.value)}/>
                </div>
                <div className="list-group" data-region="catalogue-resources" aria-live="polite">
                    {state.status === 'loading' && line(strings.loading, true)}
                    {state.status === 'failed' && line(strings.catalogueerror)}
                    {state.status === 'ready' && !shown.length
                        && line(state.resources.length ? strings.cataloguenomatch : strings.cataloguenone)}
                    {shown.map(resource => <button key={resource.url} type="button" data-region="catalogue-resource"
                        className="list-group-item list-group-item-action" onClick={() => onChoose(resource)}>
                        <span className="fw-semibold">{resource.title}</span>
                        <span className="small text-body-secondary" data-region="catalogue-link">{resource.url}</span>
                        {resource.description && <span className="small">{resource.description}</span>}
                    </button>)}
                </div>
            </div>
        </div>
    </div>;
}

/**
 * Finds the catalogue button of the form it is mounted in and opens the dialog when it is pressed.
 *
 * @param props The course, the activity, the enabled catalogues and the words of the dialog.
 * @returns A hidden marker, and the dialog while it is open.
 */
export default function CataloguePicker(props: Props) {
    const marker = useRef<HTMLSpanElement>(null);
    const [open, setOpen] = useState(false);

    useEffect(() => {
        const button = marker.current?.closest('form')?.querySelector('[name="smu_catalogue"]');
        if (!(button instanceof HTMLElement) || !props.catalogues.length) {
            return undefined;
        }
        const show = () => setOpen(true);
        button.addEventListener('click', show);
        return () => button.removeEventListener('click', show);
    }, [props.catalogues.length]);

    const choose = (resource: CatalogueResource) => {
        const form = marker.current?.closest('form');
        if (form) {
            applyResource(form, resource);
        }
        setOpen(false);
    };

    return <span ref={marker} hidden>
        {open && <MoodleModal title={props.strings.catalogueresource} large onClose={() => setOpen(false)}>
            <Picker {...props} onChoose={choose}/>
        </MoodleModal>}
    </span>;
}
