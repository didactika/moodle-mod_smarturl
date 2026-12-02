var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 *
 * Adds the menu of the design system to the selects of the form or the page it is mounted in: the activity form and the settings
 * pages of the plugin and of its extensions. It is a progressive enhancement: each select stays in its place and keeps its value,
 * its events and its validation. Outside a form it does nothing.
 *
 * @module     mod_smarturl/SelectMenus
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useRef } from "react";
import { installSelectMenus } from "./lib/selectMenus";
function SelectMenus() {
  const marker = useRef(null);
  useEffect(() => {
    const form = marker.current?.closest("form");
    return form ? installSelectMenus(form) : void 0;
  }, []);
  return /* @__PURE__ */ jsxDEV("span", { ref: marker, hidden: true }, void 0, false, {
    fileName: "public/mod/smarturl/js/esm/src/SelectMenus.tsx",
    lineNumber: 26,
    columnNumber: 12
  }, this);
}
__name(SelectMenus, "SelectMenus");
export {
  SelectMenus as default
};
//# sourceMappingURL=SelectMenus.dev.js.map
