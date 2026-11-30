import n from"./components/viewer/PlayerStage";import i from"./components/common/Pix";import{jsx as a,jsxs as r}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The page of a resource, drawn with the Didactika design system: the stage, a bar with its duration and the link that opens
 * it elsewhere, and its description.
 *
 * @module     mod_smarturl/ResourceView
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const o=e=>{const t=e.displayMode==="EMBED";return r("div",{className:"d-grid gap-3","data-region":"resource",children:[a(n,{props:e}),(e.durationLabel||t)&&r("div",{className:"d-flex flex-wrap align-items-center justify-content-between gap-3","data-region":"resource-bar",children:[a("div",{children:e.durationLabel&&a("span",{className:"badge badge-soft rounded-pill text-bg-secondary",children:e.durationLabel})}),t&&r("a",{className:"btn btn-outline-secondary btn-sm",href:e.goUrl,target:"_blank",rel:"noopener noreferrer",children:[a(i,{html:e.icons.external}),e.strings.openresource]})]}),e.intro&&r("section",{className:"d-grid gap-2","data-region":"description",children:[a("h2",{className:"h5 mb-0",children:e.strings.description}),a("div",{className:"description",dangerouslySetInnerHTML:{__html:e.intro}})]})]})};var l=o;export{l as default};
