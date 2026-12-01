/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/lib/schemaModal
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {requireAsync} from '@moodle/lms/core/amd';
import {installSelectMenus} from './selectMenus';

/** The part of a Moodle modal form the catalogue uses. */
interface ModalForm {
    events: {FORM_SUBMITTED: string; LOADED: string};
    modal: {getRoot: () => {0: HTMLElement; on: (event: string, handler: () => void) => void}};
    addEventListener: (event: string, handler: (event: Event) => void) => void;
    show: () => Promise<void>;
}

/** The class of Moodle modal forms. */
interface ModalFormClass {
    new(config: Options): ModalForm;
}

/** The events of Moodle dialogs the catalogue listens to. */
interface ModalEvents {
    hidden: string;
}

/** What the modal form of a catalogue item is opened with. */
interface Options {
    formClass: string;
    args: Record<string, string | number | boolean>;
    modalConfig: {title: string; large: boolean; scrollable: boolean};
    saveButtonText: string;
    saveButtonClasses?: string;
    returnFocus: HTMLElement;
}

/**
 * Opens a site schema form, drawn by Moodle, and reports the returned catalogue rows. The selects of the dialog take the menu
 * of the design system, which goes away with the dialog.
 *
 * @param options Moodle modal form options.
 * @param update Receives the result of saving.
 * @param failed Reports a loading error.
 */
export function openSchemaModal<T>(options: Options, update: (rows: T) => void, failed: (message: string) => void): void {
    void Promise.all([
        requireAsync<ModalFormClass>('core_form/modalform'),
        requireAsync<ModalEvents>('core/modal_events'),
    ]).then(([Modal, Events]) => {
        const form = new Modal(options);
        form.addEventListener(form.events.LOADED, () => {
            const root = form.modal.getRoot();
            root.on(Events.hidden, installSelectMenus(root[0]));
        });
        form.addEventListener(form.events.FORM_SUBMITTED, event => update((event as CustomEvent<T>).detail));
        return form.show();
    }).catch((error: Error) => failed(error.message));
}
