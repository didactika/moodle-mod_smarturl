var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * This file is part of Moodle - https://moodle.org/
 *
 * @module     mod_smarturl/lib/settingsLayout
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
const PAGES = /^page-admin-setting-(modsettingsmarturl|modsmarturl_)/;
const section = /* @__PURE__ */ __name((before, title) => {
  const card = document.createElement("section");
  const body = document.createElement("div");
  const rows = document.createElement("div");
  card.className = "card";
  card.dataset.region = "dd-settings-section";
  body.className = "card-body";
  rows.dataset.region = "dd-settings-rows";
  before.before(card);
  if (title) {
    const head = document.createElement("div");
    head.dataset.region = "dd-settings-head";
    title.classList.add("h5");
    head.append(title);
    body.append(head);
    card.setAttribute("aria-label", title.textContent?.trim() ?? "");
  }
  body.append(rows);
  card.append(body);
  return { card, rows };
}, "section");
const row = /* @__PURE__ */ __name((item) => {
  const label = item.querySelector(":scope > .form-label");
  const description = item.querySelector(":scope > .form-setting > :is(.form-text, .form-description)");
  label?.classList.remove("text-sm-end", "text-sm-right", "col-sm-3");
  item.querySelector(":scope > .form-setting")?.classList.remove("col-sm-9");
  if (label && description && description.textContent?.trim()) {
    label.append(description);
  }
  item.querySelectorAll('.form-checkbox input[type="checkbox"]').forEach((box) => {
    box.setAttribute("role", "switch");
    box.closest(".form-checkbox")?.setAttribute("data-region", "dd-switch");
  });
}, "row");
const saveBar = /* @__PURE__ */ __name((form, strings) => {
  const button = form.querySelector('.settingsform > .row button[type="submit"]');
  const place = button?.closest(".row");
  if (!button || !place) {
    return;
  }
  const bar = document.createElement("div");
  const text = document.createElement("span");
  const discard = document.createElement("button");
  let resetting = false;
  bar.className = "card";
  bar.dataset.region = "dd-savebar";
  bar.setAttribute("role", "region");
  bar.setAttribute("aria-label", strings.unsaved);
  bar.hidden = true;
  text.className = "fw-semibold me-auto";
  text.setAttribute("role", "status");
  text.textContent = strings.unsaved;
  discard.type = "button";
  discard.className = "btn btn-outline-secondary";
  discard.textContent = strings.discard;
  button.textContent = strings.save;
  bar.append(text, discard, button);
  place.replaceWith(bar);
  const changed = /* @__PURE__ */ __name(() => {
    if (!resetting) {
      bar.hidden = false;
    }
  }, "changed");
  form.addEventListener("input", changed);
  form.addEventListener("change", changed);
  discard.addEventListener("click", () => {
    resetting = true;
    form.reset();
    form.querySelectorAll("select").forEach((select) => select.dispatchEvent(new Event("change", { bubbles: true })));
    resetting = false;
    bar.hidden = true;
  });
}, "saveBar");
const installSettingsLayout = /* @__PURE__ */ __name((strings) => {
  const form = document.getElementById("adminsettings");
  const fieldset = form?.querySelector(".settingsform > fieldset");
  if (!form || !fieldset || !PAGES.test(document.body.id) || form.dataset.region === "dd-settings") {
    return;
  }
  form.dataset.region = "dd-settings";
  form.classList.add("mod-smarturl");
  let current = null;
  [...fieldset.children].forEach((node) => {
    if (!(node instanceof HTMLElement)) {
      return;
    }
    if (node.matches("h3.main")) {
      current = section(node, node);
    } else if (node.matches(".formsettingheading") && current) {
      node.dataset.region = "dd-settings-description";
      current.rows.before(node);
    } else if (node.matches(".form-item")) {
      current ??= section(node, null);
      row(node);
      current.rows.append(node);
    }
  });
  saveBar(form, strings);
}, "installSettingsLayout");
export {
  installSettingsLayout
};
//# sourceMappingURL=settingsLayout.dev.js.map
