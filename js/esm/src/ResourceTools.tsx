/**
 * This file is part of Moodle - https://moodle.org/
 *
 * Opens the information of a resource in a Moodle dialog. It is mounted inside the tools a resource draws
 * (mod_smarturl/resource_tools) and only listens to their button; it changes nothing Moodle draws.
 *
 * @module     mod_smarturl/ResourceTools
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useEffect, useRef} from 'react';
import {requireAsync} from '@moodle/lms/core/amd';

/** The part of the Moodle dialogs the tools use. */
interface CoreModal {
    create: (options: {title?: string; removeOnClose: boolean; returnElement: HTMLElement; scrollable: boolean}) => Promise<{
        getBody: () => {0: HTMLElement};
        getFooter: () => {addClass: (name: string) => void};
        show: () => void;
    }>;
}

/**
 * Opens the dialog of the information when the button of the tools is pressed.
 *
 * @param root The tools of a resource.
 * @returns The cleanup callback.
 */
const install = (root: Element) => {
    const trigger = root.querySelector('[data-action="show-details"]');
    const source = root.querySelector('template');
    if (!(trigger instanceof HTMLElement) || !source) {
        return undefined;
    }
    const show = async() => {
        const Modal = await requireAsync<CoreModal>('core/modal');
        const dialog = await Modal.create({
            title: source.dataset.title,
            removeOnClose: true,
            returnElement: trigger,
            scrollable: true,
        });
        dialog.getBody()[0].replaceChildren(source.content.cloneNode(true));
        dialog.getFooter().addClass('d-none');
        dialog.show();
    };
    const click = () => void show().catch(() => undefined);
    trigger.addEventListener('click', click);
    return () => trigger.removeEventListener('click', click);
};

/**
 * Finds the tools it is mounted in and makes their button open the information.
 *
 * @returns A hidden marker.
 */
export default function ResourceTools() {
    const marker = useRef<HTMLSpanElement>(null);
    useEffect(() => {
        const root = marker.current?.closest('[data-region="resource-tools"]');
        return root ? install(root) : undefined;
    }, []);
    return <span ref={marker} hidden/>;
}
