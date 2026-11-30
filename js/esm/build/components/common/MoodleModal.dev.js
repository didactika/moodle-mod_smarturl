var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { Fragment, jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 *
 * A dialog of Moodle (core/modal) whose body and foot hold React content. The dialog keeps the markup Moodle draws; a dialog
 * with no foot hides it through the API of the modal.
 *
 * @module     mod_smarturl/components/common/MoodleModal
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useRef, useState } from "react";
import { createPortal } from "react-dom";
import { requireAsync } from "@moodle/lms/core/amd";
function MoodleModal({ title, large, children, footer, onClose }) {
  const [mount, setMount] = useState();
  const close = useRef(onClose);
  close.current = onClose;
  useEffect(() => {
    let active = true;
    let instance;
    const opener = document.activeElement instanceof HTMLElement ? document.activeElement : void 0;
    const safe = document.createElement("span");
    safe.textContent = title;
    void requireAsync("core/modal").then((Modal) => Modal.create({ title: safe.innerHTML, large, removeOnClose: false, returnElement: opener })).then((modal) => {
      if (!active) {
        modal.destroy();
        return null;
      }
      instance = modal;
      modal.getRoot().on("modal:hidden", () => close.current());
      setMount({ body: modal.getBody()[0], footer: modal.getFooter() });
      modal.show();
      return modal;
    }).catch(() => close.current());
    return () => {
      active = false;
      if (instance) {
        instance.getRoot().off("modal:hidden");
        instance.hide();
        instance.destroy();
      }
    };
  }, [title, large]);
  useEffect(() => {
    if (footer) {
      mount?.footer.removeClass("d-none");
    } else {
      mount?.footer.addClass("d-none");
    }
  }, [mount, footer]);
  return mount ? /* @__PURE__ */ jsxDEV(Fragment, { children: [
    createPortal(children, mount.body),
    footer && mount.footer[0] && createPortal(footer, mount.footer[0])
  ] }, void 0, true, {
    fileName: "public/mod/smarturl/js/esm/src/components/common/MoodleModal.tsx",
    lineNumber: 92,
    columnNumber: 20
  }, this) : null;
}
__name(MoodleModal, "MoodleModal");
export {
  MoodleModal as default
};
//# sourceMappingURL=MoodleModal.dev.js.map
