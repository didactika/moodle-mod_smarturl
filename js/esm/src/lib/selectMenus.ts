/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/lib/selectMenus
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {requireAsync} from '@moodle/lms/core/amd';

/** The part of core/str the menus use. */
interface CoreStrings {
    getStrings: (requests: Array<{key: string; component: string}>) => Promise<string[]>;
}

/** The part of core/templates the menus use. */
interface CoreTemplates {
    renderPix: (key: string, component: string) => Promise<string>;
}

/** The words and the icons of the menus. */
interface Resources {
    searchLabel: string;
    clearLabel: string;
    noResults: string;
    searchIcon: string;
    clearIcon: string;
    checkIcon: string;
}

let resources: Promise<Resources> | undefined;

/** The roots that have the menu, with the callback that takes it away: a root gets it once, however often it is asked. */
const installed: WeakMap<HTMLElement, () => void> = new WeakMap();

/**
 * Loads once the words and the icons of the menus: the label of their search, of the button that clears it and of a search
 * that finds nothing, and the icons of the search, of that button and of the chosen option.
 *
 * @returns The words and the icons.
 */
const loadResources = (): Promise<Resources> => {
    resources ??= Promise.all([requireAsync<CoreStrings>('core/str'), requireAsync<CoreTemplates>('core/templates')])
        .then(([Str, Templates]) => Promise.all([
            Str.getStrings([
                {key: 'search', component: 'core'},
                {key: 'clearsearch', component: 'core'},
                {key: 'noresults', component: 'core'},
            ]),
            Templates.renderPix('a/search', 'core'),
            Templates.renderPix('e/cancel', 'core'),
            Templates.renderPix('t/check', 'core'),
        ])).then(([[searchLabel, clearLabel, noResults], searchIcon, clearIcon, checkIcon]) =>
            ({searchLabel, clearLabel, noResults, searchIcon, clearIcon, checkIcon}));
    return resources;
};

/**
 * Adds the Didactika select menu to the selects of a form or a component of the plugin. The select stays in its place and
 * retains its label, validation, value and change events; the menu only adds its own list next to it. A root that already has
 * the menu keeps it.
 *
 * @param root The markup of the plugin which owns the selects.
 * @returns The cleanup callback.
 */
export const installSelectMenus = (root: HTMLElement) => {
    const existing = installed.get(root);
    if (existing) {
        return existing;
    }
    loadResources().catch(() => null);
    let menu: HTMLElement | undefined;
    let control: HTMLSelectElement | undefined;
    let entries: HTMLButtonElement[] = [];
    let search: HTMLInputElement | undefined;
    const close = (focus = false) => {
        menu?.remove();
        control?.removeAttribute('aria-expanded');
        control?.removeAttribute('aria-controls');
        if (focus) {
            control?.focus();
        }
        control = undefined;
        menu = undefined;
        entries = [];
        search = undefined;
    };
    const place = () => {
        if (!menu || !control?.isConnected || !control.getClientRects().length) {
            close();
            return;
        }
        const box = control.getBoundingClientRect();
        const parent = menu.offsetParent;
        const origin = parent instanceof HTMLElement ? parent.getBoundingClientRect() : {left: 0, top: 0};
        menu.style.minWidth = Math.min(box.width, window.innerWidth - 16) + 'px';
        const left = Math.min(box.left, window.innerWidth - menu.offsetWidth - 8) - origin.left;
        menu.style.left = Math.max(8 - origin.left, left) + 'px';
        const above = window.innerHeight - box.bottom < menu.offsetHeight && box.top > window.innerHeight - box.bottom;
        menu.style.top = (above ? box.top - menu.offsetHeight - 2 : box.bottom + 2) - origin.top + 'px';
    };
    const keyboard = (event: KeyboardEvent) => {
        if (event.key === 'Escape' || event.key === 'Tab') {
            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
            }
            close(true);
            return;
        }
        if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) {
            if (event.target !== search && event.key.length === 1 && /\S/.test(event.key) && event.key !== ' ') {
                const visible = entries.filter(item => !item.disabled && !item.hidden);
                const index = visible.indexOf(document.activeElement as HTMLButtonElement) + 1;
                const match = [...visible.slice(index), ...visible.slice(0, index)].find(item =>
                    item.textContent?.trim().toLocaleLowerCase().startsWith(event.key.toLocaleLowerCase()));
                if (match) {
                    event.preventDefault();
                    match.focus();
                }
            }
            return;
        }
        event.preventDefault();
        event.stopPropagation();
        const visible = entries.filter(entry => !entry.disabled && !entry.hidden);
        if (!visible.length) {
            return;
        }
        const index = visible.indexOf(document.activeElement as HTMLButtonElement);
        const last = event.key === 'End' || (index < 0 && event.key === 'ArrowUp');
        let next = (index + (event.key === 'ArrowUp' ? -1 : 1) + visible.length) % visible.length;
        if (event.key === 'Home') {
            next = 0;
        } else if (last) {
            next = visible.length - 1;
        }
        visible[next]?.focus();
    };
    const open = async(select: HTMLSelectElement) => {
        if (select === control) {
            close(true);
            return;
        }
        close();
        control = select;
        const {searchLabel, clearLabel, noResults, searchIcon, clearIcon, checkIcon} = await loadResources();
        if (control !== select) {
            return;
        }
        menu = document.createElement('div');
        menu.className = 'mod-smarturl dropdown-menu show';
        menu.id = 'smu-select-menu-' + (select.id || Math.random().toString(36).slice(2));
        menu.dataset.region = 'select-menu';
        menu.setAttribute('role', 'group');
        menu.setAttribute('aria-label', select.labels?.[0]?.textContent?.trim() ?? select.getAttribute('aria-label') ?? '');
        const label = select.getAttribute('data-search-label') || searchLabel;
        const options = [...select.options].filter(option => !option.hidden);
        if (options.length > 10) {
            search = document.createElement('input');
            search.type = 'search';
            search.className = 'form-control';
            search.setAttribute('aria-label', label);
            if (label) {
                search.placeholder = label;
            }
            const searchBox = document.createElement('div');
            searchBox.className = 'px-3 py-2';
            const row = document.createElement('div');
            row.className = 'position-relative d-flex align-items-center';
            row.setAttribute('role', 'search');
            const clear = document.createElement('button');
            clear.type = 'button';
            clear.className = 'btn btn-link btn-icon btn-sm';
            clear.dataset.action = 'clear-search';
            clear.hidden = true;
            clear.setAttribute('aria-label', clearLabel);
            clear.title = clearLabel;
            clear.innerHTML = clearIcon;
            const field = search;
            field.addEventListener('input', () => {
                clear.hidden = field.value === '';
            });
            clear.addEventListener('click', () => {
                field.value = '';
                field.dispatchEvent(new Event('input', {bubbles: true}));
                field.focus();
            });
            row.insertAdjacentHTML('beforeend', searchIcon);
            row.append(search, clear);
            searchBox.append(row);
            menu.append(searchBox);
        }
        const list = document.createElement('div');
        list.setAttribute('role', 'listbox');
        list.dataset.region = 'menu-options';
        list.setAttribute('aria-label', menu.getAttribute('aria-label') ?? '');
        let group: string | undefined;
        options.forEach(option => {
            const parent = option.parentElement;
            if (parent instanceof HTMLOptGroupElement && group !== parent.label) {
                group = parent.label;
                const header = document.createElement('div');
                header.className = 'dropdown-header';
                header.textContent = parent.label;
                list.append(header);
            }
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'dropdown-item';
            button.disabled = option.disabled || (parent instanceof HTMLOptGroupElement && parent.disabled);

            button.setAttribute('role', 'option');
            button.setAttribute('aria-selected', String(option.selected));
            const text = document.createElement('span');
            text.textContent = option.textContent;
            button.append(text);
            if (option.selected) {
                button.insertAdjacentHTML('beforeend', checkIcon);
            }
            button.addEventListener('click', () => {
                const changed = select.selectedIndex !== option.index;
                close(true);
                if (changed) {
                    select.selectedIndex = option.index;
                    select.dispatchEvent(new Event('input', {bubbles: true}));
                    select.dispatchEvent(new Event('change', {bubbles: true}));
                }
            });
            entries.push(button);
            list.append(button);
        });
        const empty = document.createElement('div');
        empty.className = 'px-3 py-2 text-body-secondary';
        empty.hidden = true;
        empty.textContent = select.getAttribute('data-noresults') || noResults;
        search?.addEventListener('input', () => {
            const fold = (value: string) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase();
            const words = fold(search?.value.trim() ?? '').split(/\s+/);
            entries.forEach(entry => {
                entry.hidden = !words.every(word => fold(entry.textContent ?? '').includes(word));
            });
            list.querySelectorAll('.dropdown-header').forEach(header => {
                if (!(header instanceof HTMLElement)) {
                    return;
                }
                let option = header.nextElementSibling;
                let found = false;
                while (option instanceof HTMLElement && !option.classList.contains('dropdown-header')) {
                    found ||= !option.hidden;
                    option = option.nextElementSibling;
                }
                header.hidden = !found;
            });
            empty.hidden = entries.some(entry => !entry.hidden);
            place();
        });
        menu.append(list, empty);
        (select.closest('.modal') ?? document.body).append(menu);
        select.setAttribute('aria-expanded', 'true');
        select.setAttribute('aria-controls', menu.id);
        search?.addEventListener('keydown', event => {
            if (event.key === 'Enter') {
                event.preventDefault();
                entries.find(entry => !entry.hidden && !entry.disabled)?.click();
            }
        });
        menu.addEventListener('keydown', keyboard);
        place();
        (search ?? entries.find(entry => entry.getAttribute('aria-selected') === 'true' && !entry.disabled)
            ?? entries.find(entry => !entry.disabled) ?? menu).focus();
    };
    const trigger = (event: MouseEvent | KeyboardEvent) => {
        const select = event.target;
        if (!(select instanceof HTMLSelectElement) || select.disabled || select.multiple
            || select.size > 1 || select.matches('[data-native-select], [data-fieldtype="autocomplete"] select')) {
            return;
        }
        if (event instanceof KeyboardEvent && !['Enter', ' ', 'ArrowDown', 'ArrowUp'].includes(event.key)) {
            return;
        }
        event.preventDefault();
        open(select).catch(() => close());
    };
    const outside = (event: PointerEvent) => {
        if (menu && event.target instanceof Node && !menu.contains(event.target) && event.target !== control) {
            close();
        }
    };
    const scroll = (event: Event) => {
        if (menu && (!(event.target instanceof Node) || !menu.contains(event.target))) {
            place();
        }
    };
    root.addEventListener('mousedown', trigger);
    root.addEventListener('keydown', trigger);
    document.addEventListener('pointerdown', outside);
    document.addEventListener('scroll', scroll, true);
    window.addEventListener('resize', place);
    const remove = () => {
        installed.delete(root);
        close();
        root.removeEventListener('mousedown', trigger);
        root.removeEventListener('keydown', trigger);
        document.removeEventListener('pointerdown', outside);
        document.removeEventListener('scroll', scroll, true);
        window.removeEventListener('resize', place);
    };
    installed.set(root, remove);
    return remove;
};

