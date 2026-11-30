var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/SettingsControls
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect } from "react";
import { installSettingsMenus } from "./lib/selectMenus";
import { installSettingsLayout } from "./lib/settingsLayout";
function SettingsControls({ strings }) {
  useEffect(() => {
    installSettingsLayout(strings);
    return installSettingsMenus();
  }, [strings]);
  return null;
}
__name(SettingsControls, "SettingsControls");
export {
  SettingsControls as default
};
//# sourceMappingURL=SettingsControls.dev.js.map
