import{useEffect as r,useRef as t}from"react";import{installSelectMenus as f}from"./lib/selectMenus";import{jsx as u}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 *
 * Adds the menu of the design system to the selects of the form or the page it is mounted in: the activity form and the settings
 * pages of the plugin and of its extensions. It is a progressive enhancement: each select stays in its place and keeps its value,
 * its events and its validation. Outside a form it does nothing.
 *
 * @module     mod_smarturl/SelectMenus
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */function o(){const e=t(null);return r(()=>{const n=e.current?.closest("form");return n?f(n):void 0},[]),u("span",{ref:e,hidden:!0})}export{o as default};
