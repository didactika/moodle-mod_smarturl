var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 *
 * The button of the activity form that opens the catalogues of Smart URL in a dialog, as the file picker of Moodle opens its
 * repositories: the catalogues on one side, the resources of the one chosen on the other, with a search. The resources of a
 * catalogue are asked for when it is opened, once. Choosing one copies its link, and its title when the title is empty.
 *
 * @module     mod_smarturl/CataloguePicker
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useMemo, useRef, useState } from "react";
import MoodleModal from "./components/common/MoodleModal";
import { getCatalogueResources } from "./services/api";
const fold = /* @__PURE__ */ __name((value) => value.normalize("NFD").replace(/[̀-ͯ]/g, "").toLocaleLowerCase(), "fold");
function applyResource(form, resource) {
  const link = form.elements.namedItem("externalurl");
  const title = form.elements.namedItem("name");
  if (link instanceof HTMLInputElement) {
    link.value = resource.url;
    link.dispatchEvent(new Event("input", { bubbles: true }));
    link.dispatchEvent(new Event("change", { bubbles: true }));
  }
  if (title instanceof HTMLInputElement && title.value.trim() === "") {
    title.value = resource.title;
    title.dispatchEvent(new Event("input", { bubbles: true }));
    title.dispatchEvent(new Event("change", { bubbles: true }));
  }
}
__name(applyResource, "applyResource");
function Picker({ courseid, cmid, catalogues, strings, onChoose }) {
  const cache = useRef(/* @__PURE__ */ new Map());
  const [current, setCurrent] = useState(catalogues[0]?.name ?? "");
  const [state, setState] = useState({ status: "loading" });
  const [search, setSearch] = useState("");
  const field = useRef(null);
  useEffect(() => {
    let active = true;
    setState({ status: "loading" });
    let request = cache.current.get(current);
    if (!request) {
      request = getCatalogueResources(courseid, cmid, current).then((response) => response.resources);
      request.catch(() => cache.current.delete(current));
      cache.current.set(current, request);
    }
    request.then((resources) => {
      if (active) {
        setState({ status: "ready", resources });
      }
    }).catch(() => {
      if (active) {
        setState({ status: "failed" });
      }
    });
    return () => {
      active = false;
    };
  }, [courseid, cmid, current]);
  useEffect(() => {
    field.current?.focus();
  }, []);
  const shown = useMemo(() => {
    if (state.status !== "ready") {
      return [];
    }
    const words = fold(search.trim()).split(/\s+/).filter(Boolean);
    return state.resources.filter((resource) => words.every((word) => fold(`${resource.title} ${resource.url} ${resource.description}`).includes(word)));
  }, [state, search]);
  const line = /* @__PURE__ */ __name((text, loading = false) => /* @__PURE__ */ jsxDEV(
    "div",
    {
      className: "list-group-item text-muted text-body-secondary",
      "data-region": "catalogue-message",
      children: [
        loading && /* @__PURE__ */ jsxDEV("span", { className: "spinner-border spinner-border-sm me-2", "aria-hidden": "true" }, void 0, false, {
          fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
          lineNumber: 111,
          columnNumber: 21
        }, this),
        text
      ]
    },
    void 0,
    true,
    {
      fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
      lineNumber: 109,
      columnNumber: 53
    },
    this
  ), "line");
  return /* @__PURE__ */ jsxDEV("div", { className: "mod-smarturl", "data-region": "dialog-content", children: /* @__PURE__ */ jsxDEV("div", { className: "row", "data-region": "catalogue-picker", children: [
    /* @__PURE__ */ jsxDEV("nav", { className: "col-md-4 mb-3 mb-md-0", "aria-label": strings.cataloguelist, children: /* @__PURE__ */ jsxDEV("div", { className: "list-group", children: catalogues.map((catalogue) => /* @__PURE__ */ jsxDEV(
      "button",
      {
        type: "button",
        "data-catalogue": catalogue.name,
        className: "list-group-item list-group-item-action" + (catalogue.name === current ? " active" : ""),
        "aria-current": catalogue.name === current ? "true" : void 0,
        onClick: () => setCurrent(catalogue.name),
        children: catalogue.title
      },
      catalogue.name,
      false,
      {
        fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
        lineNumber: 119,
        columnNumber: 50
      },
      this
    )) }, void 0, false, {
      fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
      lineNumber: 118,
      columnNumber: 17
    }, this) }, void 0, false, {
      fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
      lineNumber: 117,
      columnNumber: 13
    }, this),
    /* @__PURE__ */ jsxDEV("div", { className: "col-md-8", children: [
      /* @__PURE__ */ jsxDEV("div", { className: "mb-3", role: "search", children: /* @__PURE__ */ jsxDEV(
        "input",
        {
          ref: field,
          type: "search",
          className: "form-control",
          "data-region": "catalogue-search",
          placeholder: strings.cataloguesearch,
          "aria-label": strings.cataloguesearch,
          value: search,
          onChange: (event) => setSearch(event.target.value)
        },
        void 0,
        false,
        {
          fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
          lineNumber: 127,
          columnNumber: 21
        },
        this
      ) }, void 0, false, {
        fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
        lineNumber: 126,
        columnNumber: 17
      }, this),
      /* @__PURE__ */ jsxDEV("div", { className: "list-group", "data-region": "catalogue-resources", "aria-live": "polite", children: [
        state.status === "loading" && line(strings.loading, true),
        state.status === "failed" && line(strings.catalogueerror),
        state.status === "ready" && !shown.length && line(state.resources.length ? strings.cataloguenomatch : strings.cataloguenone),
        shown.map((resource) => /* @__PURE__ */ jsxDEV(
          "button",
          {
            type: "button",
            "data-region": "catalogue-resource",
            className: "list-group-item list-group-item-action",
            onClick: () => onChoose(resource),
            children: [
              /* @__PURE__ */ jsxDEV("span", { className: "fw-semibold", children: resource.title }, void 0, false, {
                fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
                lineNumber: 138,
                columnNumber: 25
              }, this),
              /* @__PURE__ */ jsxDEV("span", { className: "small text-body-secondary", "data-region": "catalogue-link", children: resource.url }, void 0, false, {
                fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
                lineNumber: 139,
                columnNumber: 25
              }, this),
              resource.description && /* @__PURE__ */ jsxDEV("span", { className: "small", children: resource.description }, void 0, false, {
                fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
                lineNumber: 140,
                columnNumber: 50
              }, this)
            ]
          },
          resource.url,
          true,
          {
            fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
            lineNumber: 136,
            columnNumber: 44
          },
          this
        ))
      ] }, void 0, true, {
        fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
        lineNumber: 131,
        columnNumber: 17
      }, this)
    ] }, void 0, true, {
      fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
      lineNumber: 125,
      columnNumber: 13
    }, this)
  ] }, void 0, true, {
    fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
    lineNumber: 116,
    columnNumber: 9
  }, this) }, void 0, false, {
    fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
    lineNumber: 115,
    columnNumber: 12
  }, this);
}
__name(Picker, "Picker");
function CataloguePicker(props) {
  const marker = useRef(null);
  const [open, setOpen] = useState(false);
  useEffect(() => {
    const button = marker.current?.closest("form")?.querySelector('[name="smu_catalogue"]');
    if (!(button instanceof HTMLElement) || !props.catalogues.length) {
      return void 0;
    }
    const show = /* @__PURE__ */ __name(() => setOpen(true), "show");
    button.addEventListener("click", show);
    return () => button.removeEventListener("click", show);
  }, [props.catalogues.length]);
  const choose = /* @__PURE__ */ __name((resource) => {
    const form = marker.current?.closest("form");
    if (form) {
      applyResource(form, resource);
    }
    setOpen(false);
  }, "choose");
  return /* @__PURE__ */ jsxDEV("span", { ref: marker, hidden: true, children: open && /* @__PURE__ */ jsxDEV(MoodleModal, { title: props.strings.catalogueresource, large: true, onClose: () => setOpen(false), children: /* @__PURE__ */ jsxDEV(Picker, { ...props, onChoose: choose }, void 0, false, {
    fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
    lineNumber: 178,
    columnNumber: 13
  }, this) }, void 0, false, {
    fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
    lineNumber: 177,
    columnNumber: 18
  }, this) }, void 0, false, {
    fileName: "public/mod/smarturl/js/esm/src/CataloguePicker.tsx",
    lineNumber: 176,
    columnNumber: 12
  }, this);
}
__name(CataloguePicker, "CataloguePicker");
export {
  applyResource,
  CataloguePicker as default
};
//# sourceMappingURL=CataloguePicker.dev.js.map
