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
 * Dynamic single-row form builder for URL parameters and structured metadata (Moodle 4.5 - 5.2).
 *
 * @module     mod_smarturl/form_builders
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Templates from 'core/templates';

/**
 * Escapes HTML special characters safely.
 *
 * @param {string} value Raw value.
 * @returns {string}
 */
const esc = (value) => String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');

/**
 * Creates a clean empty row state object.
 *
 * @returns {Object}
 */
const emptyRow = () => ({key: '', varName: '', customKey: '', value: ''});

/**
 * Initializes a Didactika dynamic row builder inside mod_form.
 *
 * @param {string} rootId Mount container ID.
 */
export const init = async(rootId) => {
    const root = document.getElementById(rootId);
    if (!root) {
        return;
    }

    const cfg = JSON.parse(root.dataset.payload || '{}');
    const kind = cfg.kind === 'metadata' ? 'metadata' : 'params';
    const catalog = Array.isArray(cfg.catalog) ? cfg.catalog : [];
    const locked = Boolean(cfg.locked);
    const strings = cfg.strings || {};
    const knownKeys = new Set(catalog.map((c) => c.shortname));

    const initial = Array.isArray(cfg.initialRows) && cfg.initialRows.length > 0
        ? cfg.initialRows.map((r) => {
            if (kind === 'params') {
                const isStatic = (r.mode || 'def') === 'static';
                return {
                    key: r.param || '',
                    varName: isStatic ? '__static__' : (r.var || ''),
                    customKey: '',
                    value: r.value || '',
                };
            }
            const raw = r.key || '';
            const known = knownKeys.has(raw);
            return {
                key: known ? raw : '__custom__',
                varName: '',
                customKey: known ? '' : raw,
                value: r.value || '',
            };
        })
        : [emptyRow()];

    let rows = initial;
    // The icons of the actions of a row, as the theme draws them; with no title they are hidden from assistive technology, as the
    // button that holds them is labelled.
    const [addIcon, removeIcon] = await Promise.all([
        Templates.renderPix('t/add', 'core'),
        Templates.renderPix('t/delete', 'core'),
    ]);
    const urlInput = document.getElementById('id_externalurl');
    const hidden = document.querySelector(`input[name="${kind === 'params' ? 'parameters_json' : 'metadata_json'}"]`);

    const syncHidden = () => {
        if (!hidden) {
            return;
        }
        if (kind === 'params') {
            hidden.value = JSON.stringify(
                rows
                    .filter((r) => r.key.trim() !== '' && (
                        r.varName === '__static__' ? r.value.trim() !== '' : r.varName.trim() !== ''
                    ))
                    .map((r) => (r.varName === '__static__'
                        ? {param: r.key.trim(), mode: 'static', "var": '', value: r.value.trim()}
                        : {param: r.key.trim(), mode: 'def', "var": r.varName.trim(), value: ''}))
            );
        } else {
            hidden.value = JSON.stringify(
                rows
                    .map((r) => ({
                        key: (r.key === '__custom__' ? r.customKey : r.key).trim(),
                        value: r.value.trim(),
                    }))
                    .filter((r) => r.key !== '' && r.value !== '')
            );
        }
    };

    const groupedMeta = () => {
        const groups = {};
        catalog.forEach((mt) => {
            const g = mt.group || 'General';
            if (!groups[g]) {
                groups[g] = [];
            }
            groups[g].push(mt);
        });
        return Object.entries(groups);
    };

    const buildPreview = () => {
        if (kind !== 'params') {
            return '';
        }
        const base = urlInput ? urlInput.value.trim() : '';
        const query = rows
            .filter((r) => r.key.trim() !== '' && r.varName.trim() !== '')
            .map((r) => `${encodeURIComponent(r.key.trim())}=${r.varName === '__static__' ? r.value.trim() : `{${r.varName}}`}`);
        if (!base && query.length === 0) {
            return '';
        }
        if (query.length === 0) {
            return base;
        }
        return `${base || 'https://...'}${base.includes('?') ? '&' : '?'}${query.join('&')}`;
    };

    const updatePreviewDom = () => {
        const pv = root.querySelector('[data-region="preview"]');
        if (!pv) {
            return;
        }
        const out = buildPreview();
        pv.hidden = !out;
        if (out) {
            pv.querySelector('code').textContent = out;
        }
    };

    const render = () => {
        const dis = locked ? ' disabled' : '';
        let html = '';


        const groups = kind === 'metadata' ? groupedMeta() : [];
        const rowsHtml = rows.map((row, idx) => {
            let fields = '';
            if (kind === 'params') {
                const opts = catalog.map((c) =>
                    `<option value="${esc(c.shortname)}"${row.varName === c.shortname ? ' selected' : ''}>` +
                    `${esc(c.name)} (${esc(c.shortname)})</option>`
                ).join('');
                fields = `<input type="text" class="form-control" data-idx="${idx}" data-field="key" ` +
                    `placeholder="${esc(strings.paramqueryname || 'Parameter name')}" value="${esc(row.key)}"${dis}>` +
                    `<select class="form-select custom-select" data-idx="${idx}" data-field="varName"${dis}>` +
                    `<option value="">${esc(strings.paramchoose || 'Choose variable...')}</option>${opts}` +
                    `<option value="__static__"${row.varName === '__static__' ? ' selected' : ''}>` +
                    `${esc(strings.paramstatic || 'Custom fixed value')}</option></select>`;
                if (row.varName === '__static__') {
                    fields += `<input type="text" class="form-control" data-idx="${idx}" ` +
                        `data-field="value" placeholder="${esc(strings.paramstatic || 'Fixed value')}" ` +
                        `value="${esc(row.value)}"${dis}>`;
                }
            } else {
                const opts = groups.map(([g, list]) =>
                    `<optgroup label="${esc(g)}">` +
                    list.map((mt) =>
                        `<option value="${esc(mt.shortname)}"${row.key === mt.shortname ? ' selected' : ''}>` +
                        `${esc(mt.name)}</option>`
                    ).join('') +
                    `</optgroup>`
                ).join('');
                fields = `<select class="form-select custom-select" data-idx="${idx}" data-field="key"${dis}>` +
                    `<option value="">${esc(strings.choose || 'Choose...')}</option>${opts}` +
                    `<option value="__custom__"${row.key === '__custom__' ? ' selected' : ''}>` +
                    `${esc(strings.customkey || 'Custom key...')}</option></select>`;
                if (row.key === '__custom__') {
                    fields += `<input type="text" class="form-control" data-idx="${idx}" ` +
                        `data-field="customKey" placeholder="${esc(strings.customkey || 'custom_key')}" ` +
                        `value="${esc(row.customKey)}"${dis}>`;
                }
                fields += `<input type="text" class="form-control" data-idx="${idx}" ` +
                    `data-field="value" placeholder="${esc(strings.metavalue || 'Value')}" value="${esc(row.value)}"${dis}>`;
            }

            // The actions of a row, as the quick actions of a list: an icon button in the colour of what it does.
            const addLabel = esc(strings.addrow || 'Add row');
            const removeLabel = esc(strings.removerow || 'Remove row');
            // A read-only builder has no actions: its rows cannot be added or removed.
            const actions = locked ? '' : `<div class="d-flex align-items-center flex-shrink-0" data-region="row-actions">` +
                `<button type="button" class="btn btn-link btn-icon text-primary" data-add="${idx}" ` +
                `title="${addLabel}" aria-label="${addLabel}">${addIcon}</button>` +
                `<button type="button" class="btn btn-link btn-icon text-danger" data-del="${idx}" ` +
                `title="${removeLabel}" aria-label="${removeLabel}">${removeIcon}</button></div>`;
            return `<div class="d-flex flex-wrap align-items-center gap-2" data-region="row">${fields}${actions}</div>`;
        }).join('');

        html += `<div class="d-grid gap-2" data-region="rows">${rowsHtml}</div>`;
        // The address the variables resolve to. Shown and hidden with the hidden attribute, so its layout goes in a child.
        if (kind === 'params') {
            html += `<div data-region="preview" hidden>` +
                `<div class="d-flex flex-wrap align-items-baseline gap-2 px-3 py-2 small bg-light border rounded">` +
                `<span class="fw-bold font-weight-bold text-muted">${esc(strings.previewlabel || 'Resolved URL preview:')}</span>` +
                `<code class="text-break"></code></div></div>`;
        }
        root.innerHTML = html;
        syncHidden();
        updatePreviewDom();
    };

    render();

    if (kind === 'params' && urlInput) {
        urlInput.addEventListener('input', updatePreviewDom);
    }

    root.addEventListener('input', (e) => {
        const el = e.target.closest('[data-idx][data-field]');
        if (!el) {
            return;
        }
        const idx = Number(el.dataset.idx);
        const field = el.dataset.field;
        if (rows[idx]) {
            rows[idx][field] = el.value;
            syncHidden();
            updatePreviewDom();
        }
    });

    root.addEventListener('change', (e) => {
        const el = e.target.closest('select[data-idx][data-field]');
        if (!el) {
            return;
        }
        const idx = Number(el.dataset.idx);
        const field = el.dataset.field;
        if (!rows[idx]) {
            return;
        }
        rows[idx][field] = el.value;
        if (kind === 'params' && field === 'varName' && !rows[idx].key) {
            const match = catalog.find((c) => c.shortname === el.value);
            if (match && match.default_query_param) {
                rows[idx].key = match.default_query_param;
            }
        }
        render();
    });

    root.addEventListener('click', (e) => {
        if (locked) {
            return;
        }
        const addBtn = e.target.closest('[data-add]');
        if (addBtn) {
            const idx = Number(addBtn.dataset.add);
            rows.splice(idx + 1, 0, emptyRow());
            render();
            return;
        }
        const delBtn = e.target.closest('[data-del]');
        if (delBtn) {
            const idx = Number(delBtn.dataset.del);
            rows = rows.length <= 1 ? [emptyRow()] : rows.filter((_, i) => i !== idx);
            render();
        }
    });
};
