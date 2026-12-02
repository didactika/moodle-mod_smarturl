var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * @module     mod_smarturl/hooks/useSkeleton
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useRef, useState } from "react";
const SKELETON_DELAY = 300;
const SKELETON_MIN = 300;
const useSkeleton = /* @__PURE__ */ __name((pending) => {
  const [shown, setShown] = useState(false);
  const since = useRef(0);
  useEffect(() => {
    if (pending && shown) {
      return void 0;
    }
    if (pending) {
      const timer2 = window.setTimeout(() => {
        since.current = Date.now();
        setShown(true);
      }, SKELETON_DELAY);
      return () => window.clearTimeout(timer2);
    }
    if (!shown) {
      return void 0;
    }
    const timer = window.setTimeout(() => setShown(false), Math.max(0, since.current + SKELETON_MIN - Date.now()));
    return () => window.clearTimeout(timer);
  }, [pending, shown]);
  return shown;
}, "useSkeleton");
export {
  useSkeleton
};
//# sourceMappingURL=useSkeleton.dev.js.map
