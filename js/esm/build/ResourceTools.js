import{useEffect as s,useRef as a}from"react";import{requireAsync as c}from"@moodle/lms/core/amd";import{jsx as u}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 *
 * Opens the information of a resource in a Moodle dialog. It is mounted inside the tools a resource draws
 * (mod_smarturl/resource_tools) and only listens to their button; it changes nothing Moodle draws.
 *
 * @module     mod_smarturl/ResourceTools
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const i=t=>{const e=t.querySelector('[data-action="show-details"]'),o=t.querySelector("template");if(!(e instanceof HTMLElement)||!o)return;const l=async()=>{const n=await(await c("core/modal")).create({title:o.dataset.title,removeOnClose:!0,returnElement:e,scrollable:!0});n.getBody()[0].replaceChildren(o.content.cloneNode(!0)),n.getFooter().addClass("d-none"),n.show()},r=()=>void l().catch(()=>{});return e.addEventListener("click",r),()=>e.removeEventListener("click",r)};function d(){const t=a(null);return s(()=>{const e=t.current?.closest('[data-region="resource-tools"]');return e?i(e):void 0},[]),u("span",{ref:t,hidden:!0})}export{d as default};
