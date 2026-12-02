var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The page of a resource, drawn with the Didactika design system: the stage, a bar with its duration and the link that opens
 * it elsewhere, and its description.
 *
 * @module     mod_smarturl/ResourceView
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import PlayerStage from "./components/viewer/PlayerStage";
import Pix from "./components/common/Pix";
const ResourceView = /* @__PURE__ */ __name((props) => {
  const embed = props.displayMode === "EMBED";
  return /* @__PURE__ */ jsxDEV("div", { className: "d-grid gap-3", "data-region": "resource", children: [
    /* @__PURE__ */ jsxDEV(PlayerStage, { props }, void 0, false, {
      fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
      lineNumber: 27,
      columnNumber: 9
    }),
    (props.durationLabel || embed) && /* @__PURE__ */ jsxDEV(
      "div",
      {
        className: "d-flex flex-wrap align-items-center justify-content-between gap-3",
        "data-region": "resource-bar",
        children: [
          /* @__PURE__ */ jsxDEV("div", { children: props.durationLabel && /* @__PURE__ */ jsxDEV("span", { className: "badge badge-soft rounded-pill text-bg-secondary", children: props.durationLabel }, void 0, false, {
            fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
            lineNumber: 31,
            columnNumber: 42
          }) }, void 0, false, {
            fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
            lineNumber: 31,
            columnNumber: 13
          }),
          embed && /* @__PURE__ */ jsxDEV(
            "a",
            {
              className: "btn btn-outline-secondary btn-sm",
              href: props.goUrl,
              target: "_blank",
              rel: "noopener noreferrer",
              children: [
                /* @__PURE__ */ jsxDEV(Pix, { html: props.icons.external }, void 0, false, {
                  fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
                  lineNumber: 35,
                  columnNumber: 43
                }),
                props.strings.openresource
              ]
            },
            void 0,
            true,
            {
              fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
              lineNumber: 34,
              columnNumber: 23
            }
          )
        ]
      },
      void 0,
      true,
      {
        fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
        lineNumber: 29,
        columnNumber: 44
      }
    ),
    props.intro && /* @__PURE__ */ jsxDEV("section", { className: "d-grid gap-2", "data-region": "description", children: [
      /* @__PURE__ */ jsxDEV("h2", { className: "h5 mb-0", children: props.strings.description }, void 0, false, {
        fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
        lineNumber: 39,
        columnNumber: 13
      }),
      /* @__PURE__ */ jsxDEV("div", { className: "description", dangerouslySetInnerHTML: { __html: props.intro } }, void 0, false, {
        fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
        lineNumber: 40,
        columnNumber: 13
      })
    ] }, void 0, true, {
      fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
      lineNumber: 38,
      columnNumber: 25
    })
  ] }, void 0, true, {
    fileName: "public/mod/smarturl/js/esm/src/ResourceView.tsx",
    lineNumber: 26,
    columnNumber: 12
  });
}, "ResourceView");
var ResourceView_default = ResourceView;
export {
  ResourceView_default as default
};
//# sourceMappingURL=ResourceView.dev.js.map
