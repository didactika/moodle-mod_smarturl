/**
 * This file is part of Moodle - https://moodle.org/
 *
 * A dialog of Moodle (core/modal) whose body and foot hold React content. The dialog keeps the markup Moodle draws; a dialog
 * with no foot hides it through the API of the modal.
 *
 * @module     mod_smarturl/components/common/MoodleModal
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {useEffect, useRef, useState, type ReactNode} from 'react';
import {createPortal} from 'react-dom';
import {requireAsync} from '@moodle/lms/core/amd';

/** The part of a jQuery collection the dialog uses. */
interface Collection {
    0?: HTMLElement;
    addClass: (classes: string) => void;
    removeClass: (classes: string) => void;
}

/** The part of a Moodle dialog the component uses. */
interface CoreModal {
    getRoot: () => {
        on: (event: string, action: () => void) => void;
        off: (event: string) => void;
    };
    getBody: () => {0: HTMLElement};
    getFooter: () => Collection;
    show: () => void;
    hide: () => void;
    destroy: () => void;
}

/** The factory of Moodle dialogs. */
interface ModalClass {
    create: (config: {title: string; large?: boolean; removeOnClose: boolean; returnElement?: HTMLElement}) => Promise<CoreModal>;
}

interface Props {
    title: string;
    large?: boolean;
    children: ReactNode;
    footer?: ReactNode;
    onClose: () => void;
}

/**
 * Opens a Moodle dialog while it is mounted and closes it when it unmounts.
 *
 * @param props The title, its size, the content of its body and of its foot, and what happens when it closes.
 * @returns The content, rendered into the dialog.
 */
export default function MoodleModal({title, large, children, footer, onClose}: Props) {
    const [mount, setMount] = useState<{body: HTMLElement; footer: Collection}>();
    const close = useRef(onClose);
    close.current = onClose;
    useEffect(() => {
        let active = true;
        let instance: CoreModal | undefined;
        const opener = document.activeElement instanceof HTMLElement ? document.activeElement : undefined;
        const safe = document.createElement('span');
        safe.textContent = title;
        void requireAsync<ModalClass>('core/modal').then(Modal =>
            Modal.create({title: safe.innerHTML, large, removeOnClose: false, returnElement: opener})).then(modal => {
            if (!active) {
                modal.destroy();
                return null;
            }
            instance = modal;
            modal.getRoot().on('modal:hidden', () => close.current());
            setMount({body: modal.getBody()[0], footer: modal.getFooter()});
            modal.show();
            return modal;
        }).catch(() => close.current());
        return () => {
            active = false;
            if (instance) {
                instance.getRoot().off('modal:hidden');
                instance.hide();
                instance.destroy();
            }
        };
    }, [title, large]);
    useEffect(() => {
        if (footer) {
            mount?.footer.removeClass('d-none');
        } else {
            mount?.footer.addClass('d-none');
        }
    }, [mount, footer]);
    return mount ? <>
        {createPortal(children, mount.body)}
        {footer && mount.footer[0] && createPortal(footer, mount.footer[0])}
    </> : null;
}
