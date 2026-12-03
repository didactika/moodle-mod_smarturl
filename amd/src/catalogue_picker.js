/**
 * This file is part of Moodle - https://moodle.org/
 *
 * The button of the activity form that opens the catalogues of Smart URL in a dialog, as the file picker of Moodle opens its
 * repositories: the catalogues on one side, the resources of the one chosen on the other, with a search. The resources of a
 * catalogue are asked for when it is opened, once. Choosing one fills the link, and the title when it is empty.
 *
 * @module     mod_smarturl/catalogue_picker
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Ajax from 'core/ajax';
import Modal from 'core/modal';
import Notification from 'core/notification';
import Templates from 'core/templates';
import {getStrings} from 'core/str';

/**
 * Folds a text for a search that ignores case and accents.
 *
 * @param {string} value The text.
 * @returns {string}
 */
const fold = value => value.normalize('NFD').replace(/[̀-ͯ]/g, '').toLocaleLowerCase();

/**
 * Fills the link of the form with a resource, and its title when it is empty.
 *
 * @param {HTMLFormElement} form The activity form.
 * @param {{title: string, url: string}} resource The resource chosen.
 */
const apply = (form, resource) => {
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
};

/**
 * Draws one resource as an entry of the list: its title, its link and its description.
 *
 * @param {{title: string, url: string, description: string}} resource The resource.
 * @returns {HTMLButtonElement}
 */
const entry = resource => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'list-group-item list-group-item-action';
    button.dataset.region = 'catalogue-resource';
    const title = document.createElement('span');
    title.className = 'fw-semibold font-weight-bold';
    title.textContent = resource.title;
    const link = document.createElement('span');
    link.className = 'small text-muted text-body-secondary';
    link.dataset.region = 'catalogue-link';
    link.textContent = resource.url;
    button.append(title, link);
    if (resource.description) {
        const description = document.createElement('span');
        description.className = 'small';
        description.textContent = resource.description;
        button.append(description);
    }
    return button;
};

/**
 * Draws a line of text in the list: loading, empty or failed.
 *
 * @param {string} text The text.
 * @param {boolean} loading Whether it shows the spinner of loading.
 * @returns {HTMLDivElement}
 */
const message = (text, loading = false) => {
    const line = document.createElement('div');
    line.className = 'list-group-item text-muted text-body-secondary';
    line.dataset.region = 'catalogue-message';
    if (loading) {
        const spinner = document.createElement('span');
        spinner.className = 'spinner-border spinner-border-sm me-2 mr-2';
        spinner.setAttribute('aria-hidden', 'true');
        line.append(spinner);
    }
    line.append(text);
    return line;
};

/**
 * Makes the catalogue button of the form open the dialog.
 *
 * @param {string} id The id of the marker in the form.
 * @param {number} courseid Course of the activity.
 * @param {number} cmid Course module of the activity, 0 while it is being created.
 * @param {Array<{name: string, title: string}>} catalogues The enabled catalogues.
 */
export const init = (id, courseid, cmid, catalogues) => {
    const form = document.getElementById(id)?.closest('form');
    const button = form?.querySelector('[name="smu_catalogue"]');
    if (!form || !button || !catalogues.length) {
        return;
    }
    const cache = new Map();
    const load = name => {
        if (!cache.has(name)) {
            cache.set(name, Ajax.call([{
                methodname: 'mod_smarturl_get_catalogue_resources',
                args: {courseid, cmid, catalogue: name},
            }])[0].then(response => response.resources).catch(error => {
                cache.delete(name);
                throw error;
            }));
        }
        return cache.get(name);
    };

    const open = async() => {
        const [title, list, search, none, nomatch, failed, loading] = await getStrings([
            {key: 'catalogueresource', component: 'smarturl'},
            {key: 'cataloguelist', component: 'smarturl'},
            {key: 'cataloguesearch', component: 'smarturl'},
            {key: 'cataloguenone', component: 'smarturl'},
            {key: 'cataloguenomatch', component: 'smarturl'},
            {key: 'catalogueerror', component: 'smarturl'},
            {key: 'loading', component: 'core'},
        ]);
        const {html} = await Templates.renderForPromise('mod_smarturl/catalogue_picker', {
            catalogues,
            strings: {catalogues: list, search},
        });
        const modal = await Modal.create({title, body: html, large: true, removeOnClose: true, returnElement: button});
        const root = modal.getRoot()[0].querySelector('[data-region="catalogue-picker"]');
        const field = root.querySelector('[data-region="catalogue-search"]');
        const results = root.querySelector('[data-region="catalogue-resources"]');
        let resources = [];
        let current = '';

        const draw = () => {
            const words = fold(field.value.trim()).split(/\s+/).filter(Boolean);
            const shown = resources.filter(resource =>
                words.every(word => fold(`${resource.title} ${resource.url} ${resource.description}`).includes(word)));
            if (!shown.length) {
                results.replaceChildren(message(resources.length ? nomatch : none));
                return;
            }
            results.replaceChildren(...shown.map(resource => {
                const item = entry(resource);
                item.addEventListener('click', () => {
                    apply(form, resource);
                    // Destroyed, not only hidden: removeOnClose only takes away a dialog closed by its own buttons.
                    modal.destroy();
                });
                return item;
            }));
        };

        const choose = async name => {
            current = name;
            root.querySelectorAll('[data-catalogue]').forEach(item => {
                const active = item.dataset.catalogue === name;
                item.classList.toggle('active', active);
                item.toggleAttribute('aria-current', active);
            });
            resources = [];
            results.replaceChildren(message(loading, true));
            try {
                const loaded = await load(name);
                if (current === name) {
                    resources = loaded;
                    draw();
                }
            } catch (error) {
                if (current === name) {
                    results.replaceChildren(message(failed));
                }
            }
        };

        root.querySelectorAll('[data-catalogue]').forEach(item => {
            item.addEventListener('click', () => choose(item.dataset.catalogue));
        });
        field.addEventListener('input', draw);
        modal.show();
        await choose(catalogues[0].name);
        field.focus();
    };
    button.addEventListener('click', () => open().catch(Notification.exception));
};
