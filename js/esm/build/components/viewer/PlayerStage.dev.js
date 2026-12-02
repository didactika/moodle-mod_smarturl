var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The stage of a resource, drawn with the Didactika design system: a card that holds its player, or its cover with the button
 * that launches it on the page, in a dialog or elsewhere.
 *
 * @module     mod_smarturl/components/viewer/PlayerStage
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import { useEffect, useRef, useState } from "react";
import MoodleModal from "../common/MoodleModal";
import Pix from "../common/Pix";
import { trackView } from "../../services/api";
const PlayerStage = /* @__PURE__ */ __name(({ props }) => {
  const embed = props.displayMode === "EMBED";
  const inline = props.displayMode === "INLINE_IFRAME";
  const modal = props.displayMode === "MODAL";
  const [mounted, setMounted] = useState(embed);
  const [modalOpen, setModalOpen] = useState(false);
  const playerRef = useRef(null);
  const launched = useRef(false);
  useEffect(() => {
    if (mounted && launched.current) {
      playerRef.current?.focus();
    }
  }, [mounted]);
  const player = /* @__PURE__ */ __name((focusable) => /* @__PURE__ */ jsxDEV(
    "div",
    {
      "data-region": "player",
      ref: focusable ? playerRef : void 0,
      tabIndex: focusable ? -1 : void 0,
      style: { "--smu-ratio": props.ratio },
      dangerouslySetInnerHTML: { __html: props.playerHtml }
    },
    void 0,
    false,
    {
      fileName: "public/mod/smarturl/js/esm/src/components/viewer/PlayerStage.tsx",
      lineNumber: 40,
      columnNumber: 44
    }
  ), "player");
  const launch = /* @__PURE__ */ __name(() => {
    launched.current = true;
    void trackView(props.cmid).catch(() => void 0);
    if (modal) {
      setModalOpen(true);
    } else {
      setMounted(true);
    }
  }, "launch");
  const icon = /* @__PURE__ */ jsxDEV(Pix, { html: props.icons.launch }, void 0, false, {
    fileName: "public/mod/smarturl/js/esm/src/components/viewer/PlayerStage.tsx",
    lineNumber: 54,
    columnNumber: 18
  });
  const label = modal ? props.strings.launchmodal : props.strings.launchiframe;
  return /* @__PURE__ */ jsxDEV("section", { className: "card overflow-hidden", "data-region": "stage", children: [
    mounted ? player(!embed) : /* @__PURE__ */ jsxDEV(
      "div",
      {
        "data-region": "cover",
        className: props.thumbnailUrl ? void 0 : "d-flex align-items-center justify-content-center bg-light py-5",
        children: [
          props.thumbnailUrl && /* @__PURE__ */ jsxDEV(
            "img",
            {
              className: "img-fluid w-100 d-block",
              "data-region": "cover-image",
              src: props.thumbnailUrl,
              alt: "",
              referrerPolicy: "strict-origin-when-cross-origin"
            },
            void 0,
            false,
            {
              fileName: "public/mod/smarturl/js/esm/src/components/viewer/PlayerStage.tsx",
              lineNumber: 60,
              columnNumber: 36
            }
          ),
          modal || inline ? /* @__PURE__ */ jsxDEV(
            "button",
            {
              type: "button",
              className: "btn btn-primary btn-icon btn-lg",
              "data-region": "launch",
              "data-action": modal ? "open-modal" : "launch-inline",
              "aria-label": label,
              title: label,
              onClick: launch,
              children: icon
            },
            void 0,
            false,
            {
              fileName: "public/mod/smarturl/js/esm/src/components/viewer/PlayerStage.tsx",
              lineNumber: 63,
              columnNumber: 19
            }
          ) : /* @__PURE__ */ jsxDEV(
            "a",
            {
              className: "btn btn-primary btn-icon btn-lg",
              "data-region": "launch",
              "data-action": "launch",
              href: props.goUrl,
              target: "_blank",
              rel: "noopener noreferrer",
              "aria-label": props.primaryLabel,
              title: props.primaryLabel,
              children: icon
            },
            void 0,
            false,
            {
              fileName: "public/mod/smarturl/js/esm/src/components/viewer/PlayerStage.tsx",
              lineNumber: 66,
              columnNumber: 19
            }
          )
        ]
      },
      void 0,
      true,
      {
        fileName: "public/mod/smarturl/js/esm/src/components/viewer/PlayerStage.tsx",
        lineNumber: 58,
        columnNumber: 37
      }
    ),
    modalOpen && /* @__PURE__ */ jsxDEV(MoodleModal, { title: props.name, large: true, onClose: () => setModalOpen(false), children: /* @__PURE__ */ jsxDEV("div", { className: "mod-smarturl", "data-region": "dialog-content", children: player(false) }, void 0, false, {
      fileName: "public/mod/smarturl/js/esm/src/components/viewer/PlayerStage.tsx",
      lineNumber: 71,
      columnNumber: 13
    }) }, void 0, false, {
      fileName: "public/mod/smarturl/js/esm/src/components/viewer/PlayerStage.tsx",
      lineNumber: 70,
      columnNumber: 23
    })
  ] }, void 0, true, {
    fileName: "public/mod/smarturl/js/esm/src/components/viewer/PlayerStage.tsx",
    lineNumber: 57,
    columnNumber: 12
  });
}, "PlayerStage");
var PlayerStage_default = PlayerStage;
export {
  PlayerStage_default as default
};
//# sourceMappingURL=PlayerStage.dev.js.map
