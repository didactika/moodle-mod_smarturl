/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The button of the activity form that previews the activity as it will look, in a Moodle dialog: on the course page, on its
 * page or in its own window, in a language and at the width of a phone. It reads the form and changes nothing in it.
 *
 * @module     mod_smarturl/AppearancePreview
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useEffect, useId, useRef, useState} from 'react';
import MoodleModal from './components/common/MoodleModal';
import Pix from './components/common/Pix';
import {installSelectMenus} from './lib/selectMenus';

interface PreviewProps {
    url: string;
    courseid: number;
    cmid: number;
    sesskey: string;
    languages: Array<{code: string; name: string}>;
    previewresource: string;
    previewcourse: string;
    previewactivity: string;
    previewauxiliary: string;
    previewmobile: string;
    translationlanguage: string;
    previewcurrentlanguage: string;
    previewicon: string;
}

/** The fields of the activity form a draft is made of, besides those of its appearance (smu_*). */
const DRAFT_FIELDS = ['name', 'externalurl', 'parameters_json', 'metadata_json', 'thumbnail_url', 'poster_filemanager',
    'aspect_ratio', 'showdescription', 'introeditor[text]', 'introeditor[format]'];

/**
 * Draws the button and, once pressed, the dialog of the preview.
 *
 * @param props Where the preview is rendered, the activity, the languages and the texts.
 * @returns The button and its dialog.
 */
const AppearancePreview = (props: PreviewProps) => {
    const trigger = useRef<HTMLButtonElement>(null);
    const iframe = useRef<HTMLIFrameElement>(null);
    const id = useId();
    const [open, setOpen] = useState(false);
    const [surface, setSurface] = useState('course');
    const [language, setLanguage] = useState('');
    const [mobile, setMobile] = useState(false);
    const [previewPane, setPreviewPane] = useState<HTMLDivElement | null>(null);

    useEffect(() => previewPane ? installSelectMenus(previewPane) : undefined, [previewPane]);

    useEffect(() => {
        const editor = trigger.current?.closest('form');
        if (!open || !editor || !previewPane || !iframe.current) {
            return;
        }
        const tiny = (window as Window & {tinymce?: {triggerSave: () => void}}).tinymce;
        tiny?.triggerSave();
        const draft: Record<string, FormDataEntryValue | FormDataEntryValue[]> = {};
        for (const [name, value] of new FormData(editor)) {
            if (name.startsWith('smu_') && name.endsWith('[]')) {
                const key = name.slice(0, -2);
                draft[key] = [...(Array.isArray(draft[key]) ? draft[key] : []), value];
            } else if (name.startsWith('smu_') || DRAFT_FIELDS.includes(name)) {
                draft[name] = value;
            }
        }
        const form = document.createElement('form');
        form.method = 'post';
        form.action = props.url;
        form.target = iframe.current.name;
        form.hidden = true;
        const values = {draft: JSON.stringify(draft), surface, language, sesskey: props.sesskey,
            courseid: props.courseid, cmid: props.cmid};
        for (const [key, value] of Object.entries(values)) {
            const field = document.createElement('input');
            field.type = 'hidden';
            field.name = key;
            field.value = String(value);
            form.append(field);
        }
        document.body.append(form);
        form.submit();
        form.remove();
    }, [open, previewPane, surface, language, props.url, props.courseid, props.cmid, props.sesskey]);

    return <>
        <div className="d-flex flex-wrap align-items-center gap-2">
            <button ref={trigger} className="btn btn-outline-secondary" type="button" onClick={() => setOpen(true)}>
                <Pix html={props.previewicon}/>{props.previewresource}
            </button>
        </div>
        {open && <MoodleModal title={props.previewresource} large onClose={() => setOpen(false)}>
            <div ref={setPreviewPane} className="mod-smarturl d-grid gap-3">
                <div className="d-flex flex-wrap align-items-center gap-2 pb-3 border-bottom" data-region="preview-toolbar">
                    <select className="form-select w-auto" aria-label={props.previewresource} value={surface}
                        onChange={e => setSurface(e.target.value)}>
                        <option value="course">{props.previewcourse}</option>
                        <option value="activity">{props.previewactivity}</option>
                        <option value="auxiliary">{props.previewauxiliary}</option>
                    </select>
                    <select className="form-select w-auto" aria-label={props.translationlanguage} value={language}
                        onChange={e => setLanguage(e.target.value)}>
                        <option value="">{props.previewcurrentlanguage}</option>
                        {props.languages.map(lang => <option key={lang.code} value={lang.code}>{lang.name}</option>)}
                    </select>
                    <div className="form-check form-switch mb-0 ms-2">
                        <input id={id + '-mobile'} type="checkbox" role="switch" className="form-check-input"
                            checked={mobile} onChange={e => setMobile(e.target.checked)}/>
                        <label className="form-check-label" htmlFor={id + '-mobile'}>{props.previewmobile}</label>
                    </div>
                </div>
                <iframe ref={iframe} name={'smu-preview' + id} title={props.previewresource} className="border rounded"
                    data-region="preview-frame" data-viewport={mobile ? 'mobile' : undefined}/>
            </div>
        </MoodleModal>}
    </>;
};

export default AppearancePreview;
