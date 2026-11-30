import{useEffect as c,useRef as g,useState as C}from"react";import{createPortal as f}from"react-dom";import{requireAsync as M}from"@moodle/lms/core/amd";import{Fragment as h,jsxs as y}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 *
 * A dialog of Moodle (core/modal) whose body and foot hold React content. The dialog keeps the markup Moodle draws; a dialog
 * with no foot hides it through the API of the modal.
 *
 * @module     mod_smarturl/components/common/MoodleModal
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */function E({title:s,large:l,children:u,footer:n,onClose:i}){const[o,m]=C(),r=g(i);return r.current=i,c(()=>{let d=!0,t;const v=document.activeElement instanceof HTMLElement?document.activeElement:void 0,a=document.createElement("span");return a.textContent=s,M("core/modal").then(e=>e.create({title:a.innerHTML,large:l,removeOnClose:!1,returnElement:v})).then(e=>d?(t=e,e.getRoot().on("modal:hidden",()=>r.current()),m({body:e.getBody()[0],footer:e.getFooter()}),e.show(),e):(e.destroy(),null)).catch(()=>r.current()),()=>{d=!1,t&&(t.getRoot().off("modal:hidden"),t.hide(),t.destroy())}},[s,l]),c(()=>{n?o?.footer.removeClass("d-none"):o?.footer.addClass("d-none")},[o,n]),o?y(h,{children:[f(u,o.body),n&&o.footer[0]&&f(n,o.footer[0])]}):null}export{E as default};
