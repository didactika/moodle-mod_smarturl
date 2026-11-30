import{Columns as u}from"./CatalogueTable";import{jsx as a,jsxs as e}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The columns and the header of a section with rows of placeholders, drawn while a slow change of the list is on its way, so
 * a filter never shows rows it does not match for long. Each placeholder is as tall as what it stands for: the two bars of a
 * name stand in a column, the second on a line of small text as the short name does, so nothing moves when the rows arrive.
 *
 * @module     mod_smarturl/components/admin/CatalogueSkeleton
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const h=8,g=({section:t,detailed:r,strings:s})=>{const m=[["w-75",r?"w-50":""],...t.columns.map(()=>["w-75"]),["w-50"]];return e("table",{className:"table w-100",children:[a("caption",{className:"visually-hidden",children:t.title}),a(u,{section:t}),a("thead",{children:e("tr",{children:[[s.name,...t.columns,s.status].map(l=>a("th",{scope:"col",children:l},l)),a("th",{scope:"col",className:"text-end","data-column":"actions"})]})}),a("tbody",{children:Array.from({length:h},(l,d)=>e("tr",{"aria-hidden":"true",children:[m.map((p,o)=>{const n=p.filter(Boolean).map((c,i)=>a("span",{className:"placeholder "+c+(i?" small":"")},c));return a("td",{children:o?n:a("span",{className:"d-flex flex-column",children:n})},o)}),e("td",{className:"text-end","data-column":"actions",children:[a("span",{className:"placeholder"}),a("span",{className:"placeholder"})]})]},d))})]})};var b=g;export{b as default};
