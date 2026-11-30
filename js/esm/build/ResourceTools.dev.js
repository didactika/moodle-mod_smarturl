var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 *
 * Opens the information of a resource in a Moodle dialog. It is mounted inside the tools a resource draws
 * (mod_smarturl/resource_tools) and only listens to their button; it changes nothing Moodle draws.
 *
 * @module     mod_smarturl/ResourceTools
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useRef } from "react";
import { requireAsync } from "@moodle/lms/core/amd";
const install = /* @__PURE__ */ __name((root) => {
  const trigger = root.querySelector('[data-action="show-details"]');
  const source = root.querySelector("template");
  if (!(trigger instanceof HTMLElement) || !source) {
    return void 0;
  }
  const show = /* @__PURE__ */ __name(async () => {
    const Modal = await requireAsync("core/modal");
    const dialog = await Modal.create({
      title: source.dataset.title,
      removeOnClose: true,
      returnElement: trigger,
      scrollable: true
    });
    dialog.getBody()[0].replaceChildren(source.content.cloneNode(true));
    dialog.getFooter().addClass("d-none");
    dialog.show();
  }, "show");
  const click = /* @__PURE__ */ __name(() => void show().catch(() => void 0), "click");
  trigger.addEventListener("click", click);
  return () => trigger.removeEventListener("click", click);
}, "install");
function ResourceTools() {
  const marker = useRef(null);
  useEffect(() => {
    const root = marker.current?.closest('[data-region="resource-tools"]');
    return root ? install(root) : void 0;
  }, []);
  return /* @__PURE__ */ jsxDEV("span", { ref: marker, hidden: true }, void 0, false, {
    fileName: "public/mod/smarturl/js/esm/src/ResourceTools.tsx",
    lineNumber: 63,
    columnNumber: 12
  }, this);
}
__name(ResourceTools, "ResourceTools");
export {
  ResourceTools as default
};
//# sourceMappingURL=ResourceTools.dev.js.map
