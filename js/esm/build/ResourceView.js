import{useState as i}from"react";import d from"./components/viewer/PlayerStage";import{formatDuration as l}from"./lib/metadata";import{jsx as s,jsxs as a}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * Main Smart URL view mounted via core/react_autoinit on Moodle 5.3+.
 *
 * @module     mod_smarturl/ResourceView
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const c=e=>{const[r,o]=i(!1),n=typeof e.durationSeconds=="number"&&e.durationSeconds>0,t=e.displayMode==="EMBED";return a("div",{className:"smu-resource-shell",children:[s(d,{props:e,modalOpen:r,onOpenModal:()=>o(!0),onCloseModal:()=>o(!1)}),(n||t)&&a("div",{className:"smu-resource-bar",children:[s("div",{className:"dd-tags",children:n&&s("span",{className:"dd-tag",children:l(e.durationSeconds)})}),t&&s("a",{href:e.goUrl,target:"_blank",rel:"noopener noreferrer",className:"btn btn-outline-secondary btn-sm",children:e.strings.openresource??"Open in new tab"})]}),e.intro&&a("section",{className:"smu-description",children:[s("h2",{className:"h5",children:e.strings.description}),s("div",{className:"description",dangerouslySetInnerHTML:{__html:e.intro}})]})]})};var g=c;export{g as default};
