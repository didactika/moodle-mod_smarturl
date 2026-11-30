// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Lays the settings page of Smart URL or of one of its extensions out as the settings page of the Didactika design system.
 *
 * @module     mod_smarturl/settings_layout
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @type {RegExp} The settings pages of Smart URL and of its extensions, by the id Moodle gives their body. */
const PAGES = /^page-admin-setting-(modsettingsmarturl|modsmarturl_)/;

/**
 * Builds a card for one section of settings, with the heading Moodle drew, and puts it where the heading was.
 *
 * @param {Element} before The node the card goes before.
 * @param {HTMLElement|null} title The heading of the section, when it has one.
 * @returns {{card: HTMLElement, rows: HTMLElement}}
 */
const section = (before, title) => {
    const card = document.createElement('section');
    const body = document.createElement('div');
    const rows = document.createElement('div');

    card.className = 'card';
    card.dataset.region = 'dd-settings-section';
    body.className = 'card-body';
    rows.dataset.region = 'dd-settings-rows';
    before.before(card);
    if (title) {
        const head = document.createElement('div');

        head.dataset.region = 'dd-settings-head';
        title.classList.add('h5');
        head.append(title);
        body.append(head);
        card.setAttribute('aria-label', (title.textContent || '').trim());
    }
    body.append(rows);
    card.append(body);

    return {card, rows};
};

/**
 * Lays one setting out as the design system draws a row: its name and what it does on the left, its control on the
 * right; a checkbox reads as a switch.
 *
 * @param {HTMLElement} item The row Moodle drew.
 */
const row = (item) => {
    const label = item.querySelector(':scope > .form-label');
    const setting = item.querySelector(':scope > .form-setting');
    const description = item.querySelector(':scope > .form-setting > :is(.form-text, .form-description)');

    if (label) {
        label.classList.remove('text-sm-end', 'text-sm-right', 'col-sm-3');
    }
    if (setting) {
        setting.classList.remove('col-sm-9');
    }
    if (label && description && (description.textContent || '').trim()) {
        label.append(description);
    }
    item.querySelectorAll('.form-checkbox input[type="checkbox"]').forEach((box) => {
        box.setAttribute('role', 'switch');
        box.closest('.form-checkbox').setAttribute('data-region', 'dd-switch');
    });
};

/**
 * Turns the button that saves the page into the save bar of the design system: it appears with the first change and
 * offers to discard or save it.
 *
 * @param {HTMLFormElement} form The settings form.
 * @param {Object} strings What the bar says: unsaved, discard and save.
 */
const saveBar = (form, strings) => {
    const button = form.querySelector('.settingsform > .row button[type="submit"]');
    const place = button ? button.closest('.row') : null;

    if (!button || !place) {
        return;
    }
    const bar = document.createElement('div');
    const text = document.createElement('span');
    const discard = document.createElement('button');
    let resetting = false;

    bar.className = 'card';
    bar.dataset.region = 'dd-savebar';
    bar.setAttribute('role', 'region');
    bar.setAttribute('aria-label', strings.unsaved);
    bar.hidden = true;
    text.className = 'font-weight-bold mr-auto';
    text.setAttribute('role', 'status');
    text.textContent = strings.unsaved;
    discard.type = 'button';
    discard.className = 'btn btn-outline-secondary';
    discard.textContent = strings.discard;
    button.textContent = strings.save;
    bar.append(text, discard, button);
    place.replaceWith(bar);

    const changed = () => {
        if (!resetting) {
            bar.hidden = false;
        }
    };
    form.addEventListener('input', changed);
    form.addEventListener('change', changed);
    discard.addEventListener('click', () => {
        resetting = true;
        form.reset();
        form.querySelectorAll('select').forEach((select) => select.dispatchEvent(new Event('change', {bubbles: true})));
        resetting = false;
        bar.hidden = true;
    });
};

/**
 * Lays the settings page out: sections as cards with their heading, rows with the name and what it does next to the
 * control, switches, and a save bar. Only the layout changes: every control keeps its name, value and form, so the page
 * saves as Moodle saves it.
 *
 * @param {Object} strings What the save bar says: unsaved, discard and save.
 */
export const installSettingsLayout = (strings) => {
    const form = document.getElementById('adminsettings');
    const fieldset = form ? form.querySelector('.settingsform > fieldset') : null;

    if (!form || !fieldset || !PAGES.test(document.body.id) || form.dataset.region === 'dd-settings') {
        return;
    }
    form.dataset.region = 'dd-settings';
    form.classList.add('mod-smarturl');

    let current = null;
    [...fieldset.children].forEach((node) => {
        if (node.matches('h3.main')) {
            current = section(node, node);
        } else if (node.matches('.formsettingheading') && current) {
            node.dataset.region = 'dd-settings-description';
            current.rows.before(node);
        } else if (node.matches('.form-item')) {
            if (!current) {
                current = section(node, null);
            }
            row(node);
            current.rows.append(node);
        }
    });
    saveBar(form, strings);
};
