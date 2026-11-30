/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @copyright 2026 Didactika.org
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Modal from 'core/modal';
import Notification from 'core/notification';

/**
 * Opens the resource information in a Moodle dialog.
 *
 * @param {string} id Unique region ID.
 */
export const init = id => {
    const root = document.getElementById(id);
    const trigger = root?.querySelector('[data-action="show-details"]');
    const source = root?.querySelector('template');
    if (!trigger || !source) {
        return;
    }

    const show = async() => {
        const dialog = await Modal.create({
            title: source.dataset.title,
            removeOnClose: true,
            returnElement: trigger,
            scrollable: true,
        });
        dialog.getBody()[0].replaceChildren(source.content.cloneNode(true));
        dialog.getRoot().find('[data-region="footer"]').addClass('d-none');
        dialog.show();
    };
    trigger.addEventListener('click', () => show().catch(Notification.exception));
};
