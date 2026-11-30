import{useId as f}from"react";import x from"../common/Pix";import{jsx as a,jsxs as s}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The pager of the catalogue: the page size, the rows on show and the four arrows to the first, the previous, the next and the
 * last page.
 *
 * @module     mod_smarturl/components/admin/CataloguePager
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const y=({sizes:l,size:g,range:d,first:n,last:r,icons:p,strings:t,onSize:m,onPage:c})=>{const i=f(),b=[["first",n,t.firstpage,"t/angles-left"],["prev",n,t.previous,"i/previous"],["next",r,t.next,"i/next"],["last",r,t.lastpage,"t/angles-right"]];return s("div",{className:"d-flex flex-wrap align-items-center justify-content-between gap-3 small text-body-secondary","data-region":"pager",children:[s("div",{className:"d-none d-sm-flex align-items-center gap-2",children:[a("label",{htmlFor:i,className:"mb-0",children:t.pagerlabel}),a("select",{className:"form-select form-select-sm",id:i,"data-region":"perpage",value:g,onChange:e=>m(Number(e.target.value)),children:l.map(e=>a("option",{value:e,children:e||t.all},e))})]}),s("div",{className:"d-flex flex-wrap align-items-center gap-3 ms-auto",children:[a("span",{className:"text-body text-nowrap",role:"status","data-region":"range",children:d}),a("div",{className:"btn-group",children:b.map(([e,u,o,v])=>a("button",{type:"button",className:"btn btn-outline-secondary btn-sm btn-icon","data-action":e,disabled:u,title:o,"aria-label":o,onClick:()=>c(e),children:a(x,{html:p[v]})},e))})]})]})};var P=y;export{P as default};
