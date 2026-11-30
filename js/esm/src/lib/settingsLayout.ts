/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/lib/settingsLayout
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** What the save bar says. */
export interface SettingsLayoutStrings {
    unsaved: string;
    discard: string;
    save: string;
}

/** The settings pages of Smart URL and of its extensions, by the id Moodle gives their body. */
const PAGES = /^page-admin-setting-(modsettingsmarturl|modsmarturl_)/;

/**
 * Builds a card for one section of settings, with the heading Moodle drew, and puts it where the heading was.
 *
 * @param before The node the card goes before.
 * @param title The heading of the section, when it has one.
 * @returns The card and the place of its rows.
 */
const section = (before: Element, title: HTMLElement | null): {card: HTMLElement; rows: HTMLElement} => {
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
        card.setAttribute('aria-label', title.textContent?.trim() ?? '');
    }
    body.append(rows);
    card.append(body);

    return {card, rows};
};

/**
 * Lays one setting out as the design system draws a row: its name and what it does on the left, its control on the
 * right; a checkbox reads as a switch.
 *
 * @param item The row Moodle drew.
 */
const row = (item: HTMLElement) => {
    const label = item.querySelector<HTMLElement>(':scope > .form-label');
    const description = item.querySelector<HTMLElement>(':scope > .form-setting > :is(.form-text, .form-description)');

    label?.classList.remove('text-sm-end', 'text-sm-right', 'col-sm-3');
    item.querySelector(':scope > .form-setting')?.classList.remove('col-sm-9');
    if (label && description && description.textContent?.trim()) {
        label.append(description);
    }
    item.querySelectorAll<HTMLInputElement>('.form-checkbox input[type="checkbox"]').forEach(box => {
        box.setAttribute('role', 'switch');
        box.closest('.form-checkbox')?.setAttribute('data-region', 'dd-switch');
    });
};

/**
 * Turns the button that saves the page into the save bar of the design system: it appears with the first change and
 * offers to discard or save it.
 *
 * @param form The settings form.
 * @param strings What the bar says.
 */
const saveBar = (form: HTMLFormElement, strings: SettingsLayoutStrings) => {
    const button = form.querySelector<HTMLButtonElement>('.settingsform > .row button[type="submit"]');
    const place = button?.closest<HTMLElement>('.row');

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
    text.className = 'fw-semibold me-auto';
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
        form.querySelectorAll('select').forEach(select => select.dispatchEvent(new Event('change', {bubbles: true})));
        resetting = false;
        bar.hidden = true;
    });
};

/**
 * Lays the settings page of Smart URL or of one of its extensions out as the settings page of the design system:
 * sections as cards with their heading, rows with the name and what it does next to the control, switches, and a save
 * bar. Only the layout changes: every control keeps its name, value and form, so the page saves as Moodle saves it.
 *
 * @param strings What the save bar says.
 */
export const installSettingsLayout = (strings: SettingsLayoutStrings) => {
    const form = document.getElementById('adminsettings') as HTMLFormElement | null;
    const fieldset = form?.querySelector<HTMLElement>('.settingsform > fieldset');

    if (!form || !fieldset || !PAGES.test(document.body.id) || form.dataset.region === 'dd-settings') {
        return;
    }
    form.dataset.region = 'dd-settings';
    form.classList.add('mod-smarturl');

    let current: {card: HTMLElement; rows: HTMLElement} | null = null;
    [...fieldset.children].forEach(node => {
        if (!(node instanceof HTMLElement)) {
            return;
        }
        if (node.matches('h3.main')) {
            current = section(node, node);
        } else if (node.matches('.formsettingheading') && current) {
            node.dataset.region = 'dd-settings-description';
            current.rows.before(node);
        } else if (node.matches('.form-item')) {
            current ??= section(node, null);
            row(node);
            current.rows.append(node);
        }
    });
    saveBar(form, strings);
};
