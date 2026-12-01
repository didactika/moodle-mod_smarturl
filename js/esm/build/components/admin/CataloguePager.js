import{useId as f}from"react";import x from"../common/Pix";import{jsx as a,jsxs as n}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The pager of the catalogue: the page size, the rows on show and the four arrows to the first, the previous, the next and the
 * last page.
 *
 * @module     mod_smarturl/components/admin/CataloguePager
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const y=({sizes:g,size:d,range:p,first:i,last:r,icons:m,strings:t,onSize:c,onPage:b})=>{const o=f(),u=[["first",i,t.firstpage,"t/angles-left"],["prev",i,t.previous,"i/previous"],["next",r,t.next,"i/next"],["last",r,t.lastpage,"t/angles-right"]];return n("div",{className:"d-flex flex-wrap align-items-center justify-content-between gap-3 small text-body-secondary","data-region":"pager",children:[n("div",{className:"d-none d-sm-flex align-items-center gap-2",children:[a("label",{htmlFor:o,className:"mb-0",children:t.pagerlabel}),a("select",{className:"form-select form-select-sm",id:o,"data-region":"perpage",value:d,onChange:e=>c(Number(e.target.value)),children:g.map(e=>a("option",{value:e,children:e||t.all},e))})]}),n("div",{className:"d-flex flex-wrap align-items-center gap-3 ms-auto",children:[a("span",{className:"text-body text-nowrap",role:"status","data-region":"range",children:p}),a("div",{className:"btn-group",children:u.map(([e,s,l,v])=>a("button",{type:"button",className:"btn btn-outline-secondary btn-sm btn-icon"+(s?" invisible":""),"data-action":e,title:l,"aria-label":l,"aria-hidden":s,tabIndex:s?-1:void 0,onClick:()=>b(e),children:a(x,{html:m[v]})},e))})]})]})};var z=y;export{z as default};
