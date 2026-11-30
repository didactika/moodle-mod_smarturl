/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/lib/schemaModal
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {requireAsync} from '@moodle/lms/core/amd';

/** The part of a Moodle modal form the catalogue uses. */
interface ModalForm {
    events: {FORM_SUBMITTED: string};
    addEventListener: (event: string, handler: (event: Event) => void) => void;
    show: () => Promise<void>;
}

/** The class of Moodle modal forms. */
interface ModalFormClass {
    new(config: Options): ModalForm;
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
 * Opens a site schema form, drawn by Moodle, and reports the returned catalogue rows.
 *
 * @param options Moodle modal form options.
 * @param update Receives the result of saving.
 * @param failed Reports a loading error.
 */
export function openSchemaModal<T>(options: Options, update: (rows: T) => void, failed: (message: string) => void): void {
    void requireAsync<ModalFormClass>('core_form/modalform').then(Modal => {
        const form = new Modal(options);
        form.addEventListener(form.events.FORM_SUBMITTED, event => update((event as CustomEvent<T>).detail));
        return form.show();
    }).catch((error: Error) => failed(error.message));
}
