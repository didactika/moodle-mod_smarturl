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

    // Beside the name of the activity, as the pencil of editing is, instead of alone under it. The name stays the link of the
    // resource; the button sits over its stretched area, so pressing it opens the information and not the resource.
    const title = root.dataset.placement === 'title' ? root.closest('li, .activity-item')?.querySelector('.activitytitle') : null;
    if (title && getComputedStyle(title.querySelector('.activityname') ?? title).display !== 'none'
        && !title.closest('.smu-hide-course-title')) {
        title.classList.add('d-flex', 'align-items-center', 'gap-1');
        trigger.dataset.placed = 'title';
        trigger.classList.add('btn-sm');
        title.append(trigger);
        root.hidden = true;
    }
};
