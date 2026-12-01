var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The button of the activity form that previews the activity as it will look, in a Moodle dialog: on the course page, on its
 * page or in its own window, in a language and at the width of a phone. It reads the form and changes nothing in it.
 *
 * @module     mod_smarturl/AppearancePreview
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useId, useRef, useState } from "react";
import MoodleModal from "./components/common/MoodleModal";
import Pix from "./components/common/Pix";
import { installSelectMenus } from "./lib/selectMenus";
const DRAFT_FIELDS = [
  "name",
  "externalurl",
  "parameters_json",
  "metadata_json",
  "thumbnail_url",
  "poster_filemanager",
  "aspect_ratio",
  "showdescription",
  "introeditor[text]",
  "introeditor[format]"
];
const AppearancePreview = /* @__PURE__ */ __name((props) => {
  const trigger = useRef(null);
  const iframe = useRef(null);
  const id = useId();
  const [open, setOpen] = useState(false);
  const [surface, setSurface] = useState("course");
  const [language, setLanguage] = useState("");
  const [mobile, setMobile] = useState(false);
  const [previewPane, setPreviewPane] = useState(null);
  useEffect(() => previewPane ? installSelectMenus(previewPane) : void 0, [previewPane]);
  useEffect(() => {
    const editor = trigger.current?.closest("form");
    if (!open || !editor || !previewPane || !iframe.current) {
      return;
    }
    const tiny = window.tinymce;
    tiny?.triggerSave();
    const draft = {};
    for (const [name, value] of new FormData(editor)) {
      if (name.startsWith("smu_") && name.endsWith("[]")) {
        const key = name.slice(0, -2);
        draft[key] = [...Array.isArray(draft[key]) ? draft[key] : [], value];
      } else if (name.startsWith("smu_") || DRAFT_FIELDS.includes(name)) {
        draft[name] = value;
      }
    }
    const form = document.createElement("form");
    form.method = "post";
    form.action = props.url;
    form.target = iframe.current.name;
    form.hidden = true;
    const values = {
      draft: JSON.stringify(draft),
      surface,
      language,
      sesskey: props.sesskey,
      courseid: props.courseid,
      cmid: props.cmid
    };
    for (const [key, value] of Object.entries(values)) {
      const field = document.createElement("input");
      field.type = "hidden";
      field.name = key;
      field.value = String(value);
      form.append(field);
    }
    document.body.append(form);
    form.submit();
    form.remove();
  }, [open, previewPane, surface, language, props.url, props.courseid, props.cmid, props.sesskey]);
  return /* @__PURE__ */ jsxDEV(Fragment, { children: [
    /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-wrap align-items-center gap-2", children: /* @__PURE__ */ jsxDEV("button", { ref: trigger, className: "btn btn-outline-secondary", type: "button", onClick: () => setOpen(true), children: [
      /* @__PURE__ */ jsxDEV(Pix, { html: props.previewicon }, void 0, false, {
        fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
        lineNumber: 93,
        columnNumber: 17
      }),
      props.previewresource
    ] }, void 0, true, {
      fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
      lineNumber: 92,
      columnNumber: 13
    }) }, void 0, false, {
      fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
      lineNumber: 91,
      columnNumber: 9
    }),
    open && /* @__PURE__ */ jsxDEV(MoodleModal, { title: props.previewresource, large: true, onClose: () => setOpen(false), children: /* @__PURE__ */ jsxDEV("div", { ref: setPreviewPane, className: "mod-smarturl d-grid gap-3", children: [
      /* @__PURE__ */ jsxDEV("div", { className: "d-flex flex-wrap align-items-center gap-2 pb-3 border-bottom", "data-region": "preview-toolbar", children: [
        /* @__PURE__ */ jsxDEV(
          "select",
          {
            className: "form-select w-auto",
            "aria-label": props.previewresource,
            value: surface,
            onChange: (e) => setSurface(e.target.value),
            children: [
              /* @__PURE__ */ jsxDEV("option", { value: "course", children: props.previewcourse }, void 0, false, {
                fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
                lineNumber: 101,
                columnNumber: 25
              }),
              /* @__PURE__ */ jsxDEV("option", { value: "activity", children: props.previewactivity }, void 0, false, {
                fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
                lineNumber: 102,
                columnNumber: 25
              }),
              /* @__PURE__ */ jsxDEV("option", { value: "auxiliary", children: props.previewauxiliary }, void 0, false, {
                fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
                lineNumber: 103,
                columnNumber: 25
              })
            ]
          },
          void 0,
          true,
          {
            fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
            lineNumber: 99,
            columnNumber: 21
          }
        ),
        /* @__PURE__ */ jsxDEV(
          "select",
          {
            className: "form-select w-auto",
            "aria-label": props.translationlanguage,
            value: language,
            onChange: (e) => setLanguage(e.target.value),
            children: [
              /* @__PURE__ */ jsxDEV("option", { value: "", children: props.previewcurrentlanguage }, void 0, false, {
                fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
                lineNumber: 107,
                columnNumber: 25
              }),
              props.languages.map((lang) => /* @__PURE__ */ jsxDEV("option", { value: lang.code, children: lang.name }, lang.code, false, {
                fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
                lineNumber: 108,
                columnNumber: 54
              }))
            ]
          },
          void 0,
          true,
          {
            fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
            lineNumber: 105,
            columnNumber: 21
          }
        ),
        /* @__PURE__ */ jsxDEV("div", { className: "form-check form-switch mb-0 ms-2", children: [
          /* @__PURE__ */ jsxDEV(
            "input",
            {
              id: id + "-mobile",
              type: "checkbox",
              role: "switch",
              className: "form-check-input",
              checked: mobile,
              onChange: (e) => setMobile(e.target.checked)
            },
            void 0,
            false,
            {
              fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
              lineNumber: 111,
              columnNumber: 25
            }
          ),
          /* @__PURE__ */ jsxDEV("label", { className: "form-check-label", htmlFor: id + "-mobile", children: props.previewmobile }, void 0, false, {
            fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
            lineNumber: 113,
            columnNumber: 25
          })
        ] }, void 0, true, {
          fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
          lineNumber: 110,
          columnNumber: 21
        })
      ] }, void 0, true, {
        fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
        lineNumber: 98,
        columnNumber: 17
      }),
      /* @__PURE__ */ jsxDEV(
        "iframe",
        {
          ref: iframe,
          name: "smu-preview" + id,
          title: props.previewresource,
          className: "border rounded",
          "data-region": "preview-frame",
          "data-viewport": mobile ? "mobile" : void 0
        },
        void 0,
        false,
        {
          fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
          lineNumber: 116,
          columnNumber: 17
        }
      )
    ] }, void 0, true, {
      fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
      lineNumber: 97,
      columnNumber: 13
    }) }, void 0, false, {
      fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
      lineNumber: 96,
      columnNumber: 18
    })
  ] }, void 0, true, {
    fileName: "public/mod/smarturl/js/esm/src/AppearancePreview.tsx",
    lineNumber: 90,
    columnNumber: 12
  });
}, "AppearancePreview");
var AppearancePreview_default = AppearancePreview;
export {
  AppearancePreview_default as default
};
//# sourceMappingURL=AppearancePreview.dev.js.map
