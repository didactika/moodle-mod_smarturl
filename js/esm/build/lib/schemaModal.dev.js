var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/lib/schemaModal
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { requireAsync } from "@moodle/lms/core/amd";
import { installSelectMenus } from "./selectMenus";
function openSchemaModal(options, update, failed) {
  void Promise.all([
    requireAsync("core_form/modalform"),
    requireAsync("core/modal_events")
  ]).then(([Modal, Events]) => {
    const form = new Modal(options);
    form.addEventListener(form.events.LOADED, () => {
      const root = form.modal.getRoot();
      root.on(Events.hidden, installSelectMenus(root[0]));
    });
    form.addEventListener(form.events.FORM_SUBMITTED, (event) => update(event.detail));
    return form.show();
  }).catch((error) => failed(error.message));
}
__name(openSchemaModal, "openSchemaModal");
export {
  openSchemaModal
};
//# sourceMappingURL=schemaModal.dev.js.map
