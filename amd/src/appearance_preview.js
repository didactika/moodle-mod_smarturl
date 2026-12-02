/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * @module mod_smarturl/appearance_preview
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Modal from 'core/modal';
import ModalEvents from 'core/modal_events';
import {installSelectMenus} from './select_menus';

/**
 * Mounts the appearance controls.
 *
 * @param {string} id Widget ID.
 */
export const init = (id) => {
    const root = document.getElementById(id);
    const editor = root?.closest('form');
    if (!editor) {
        return;
    }
    const trigger = root.querySelector('[data-open]');
    const refresh = (frame, surface, language) => {
        window.tinymce?.triggerSave();
        // The fields of the draft go as the form names them, so the preview cleans each with its own type.
        // An autocomplete with nothing chosen sends a marker in place of its list, which Moodle reads as a list only when the
        // whole form is submitted; the preview reads each field on its own, so the marker stays out and no choice is an
        // empty list.
        const shared = ['name', 'externalurl', 'parameters_json', 'metadata_json', 'thumbnail_url', 'poster_filemanager',
            'aspect_ratio', 'showdescription', 'introeditor[text]', 'introeditor[format]'];
        const fields = [...new FormData(editor)].filter(([name, value]) => value !== '_qf__force_multiselect_submission'
            && (name.startsWith('smu_') || shared.includes(name)));
        const form = document.createElement('form');
        form.method = 'post';
        form.action = root.dataset.url;
        form.target = frame.name;
        form.hidden = true;
        const values = {surface: surface.value, language: language.value,
            sesskey: root.dataset.sesskey, courseid: root.dataset.courseid, cmid: root.dataset.cmid};
        for (const [key, value] of [...fields, ...Object.entries(values)]) {
            const field = document.createElement('input');
            field.type = 'hidden';
            field.name = key;
            field.value = String(value);
            form.append(field);
        }
        document.body.append(form);
        form.submit();
        form.remove();
    };

    trigger.addEventListener('click', async() => {
        const content = root.querySelector('template').content.cloneNode(true);
        const modal = await Modal.create({title: trigger.textContent.trim(), large: true, removeOnClose: true,
            returnElement: trigger});
        const body = modal.getBody()[0];
        body.replaceChildren(content);
        const clear = installSelectMenus(body);
        const frame = body.querySelector('iframe');
        const surface = body.querySelector('[data-surface]');
        const language = body.querySelector('[data-language]');
        const update = () => refresh(frame, surface, language);
        surface.addEventListener('change', update);
        language.addEventListener('change', update);
        const viewportToggle = body.querySelector('[data-mobile]');
        viewportToggle.addEventListener('change', ({target}) => {
            frame.dataset.viewport = target.checked ? 'mobile' : '';
        });
        modal.getRoot().on(ModalEvents.hidden, clear);
        modal.getFooter().addClass('d-none');
        modal.show();
        update();
    });
};
