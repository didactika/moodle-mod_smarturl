import{requireAsync as i}from"@moodle/lms/core/amd";/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/lib/schemaModal
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */function l(n,r,t){i("core_form/modalform").then(e=>{const o=new e(n);return o.addEventListener(o.events.FORM_SUBMITTED,s=>r(s.detail)),o.show()}).catch(e=>t(e.message))}export{l as openSchemaModal};
