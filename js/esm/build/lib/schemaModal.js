import{requireAsync as t}from"@moodle/lms/core/amd";import{installSelectMenus as d}from"./selectMenus";/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/lib/schemaModal
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */function v(r,s,i){Promise.all([t("core_form/modalform"),t("core/modal_events")]).then(([n,a])=>{const e=new n(r);return e.addEventListener(e.events.LOADED,()=>{const o=e.modal.getRoot();o.on(a.hidden,d(o[0]))}),e.addEventListener(e.events.FORM_SUBMITTED,o=>s(o.detail)),e.show()}).catch(n=>i(n.message))}export{v as openSchemaModal};
