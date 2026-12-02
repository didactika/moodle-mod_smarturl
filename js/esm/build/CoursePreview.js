import{useState as d}from"react";import{trackView as l}from"./services/api";import{jsx as r,jsxs as m}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The player of a resource on the course page, folded until it is opened: it loads and counts the view on its first opening.
 *
 * @module     mod_smarturl/CoursePreview
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const u=({cmid:t,label:o,player:s,ratio:a})=>{const[e,i]=d(!1);return m("details",{"data-region":"course-preview",onToggle:n=>{n.currentTarget.open&&!e&&(i(!0),l(t,!1).catch(()=>{}))},children:[r("summary",{className:"btn btn-outline-secondary btn-sm",children:o}),r("div",{className:"mt-2 overflow-hidden rounded","data-region":"player",style:{"--smu-ratio":a},dangerouslySetInnerHTML:{__html:e?s:""}})]})};var f=u;export{f as default};
