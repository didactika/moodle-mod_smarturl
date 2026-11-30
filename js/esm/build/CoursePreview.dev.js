var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The player of a resource on the course page, folded until it is opened: it loads and counts the view on its first opening.
 *
 * @module     mod_smarturl/CoursePreview
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useState } from "react";
import { trackView } from "./services/api";
const CoursePreview = /* @__PURE__ */ __name(({ cmid, label, player, ratio }) => {
  const [loaded, setLoaded] = useState(false);
  return /* @__PURE__ */ jsxDEV("details", { "data-region": "course-preview", onToggle: (event) => {
    if (event.currentTarget.open && !loaded) {
      setLoaded(true);
      void trackView(cmid, false).catch(() => void 0);
    }
  }, children: [
    /* @__PURE__ */ jsxDEV("summary", { className: "btn btn-outline-secondary btn-sm", children: label }, void 0, false, {
      fileName: "public/mod/smarturl/js/esm/src/CoursePreview.tsx",
      lineNumber: 35,
      columnNumber: 9
    }),
    /* @__PURE__ */ jsxDEV(
      "div",
      {
        className: "mt-2 overflow-hidden rounded",
        "data-region": "player",
        style: { "--smu-ratio": ratio },
        dangerouslySetInnerHTML: { __html: loaded ? player : "" }
      },
      void 0,
      false,
      {
        fileName: "public/mod/smarturl/js/esm/src/CoursePreview.tsx",
        lineNumber: 36,
        columnNumber: 9
      }
    )
  ] }, void 0, true, {
    fileName: "public/mod/smarturl/js/esm/src/CoursePreview.tsx",
    lineNumber: 29,
    columnNumber: 12
  });
}, "CoursePreview");
var CoursePreview_default = CoursePreview;
export {
  CoursePreview_default as default
};
//# sourceMappingURL=CoursePreview.dev.js.map
