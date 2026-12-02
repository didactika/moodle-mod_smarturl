import{useEffect as v,useRef as u,useState as f}from"react";import N from"../common/MoodleModal";import P from"../common/Pix";import{trackView as S}from"../../services/api";import{jsx as t,jsxs as g}from"react/jsx-runtime";/**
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
 */const w=({props:e})=>{const l=e.displayMode==="EMBED",b=e.displayMode==="INLINE_IFRAME",a=e.displayMode==="MODAL",[n,y]=f(l),[h,i]=f(!1),o=u(null),r=u(!1);v(()=>{n&&r.current&&o.current?.focus()},[n]);const c=m=>t("div",{"data-region":"player",ref:m?o:void 0,tabIndex:m?-1:void 0,style:{"--smu-ratio":e.ratio},dangerouslySetInnerHTML:{__html:e.playerHtml}}),M=()=>{r.current=!0,S(e.cmid).catch(()=>{}),a?i(!0):y(!0)},d=t(P,{html:e.icons.launch}),s=a?e.strings.launchmodal:e.strings.launchiframe;return g("section",{className:"card overflow-hidden","data-region":"stage",children:[n?c(!l):g("div",{"data-region":"cover",className:e.thumbnailUrl?void 0:"d-flex align-items-center justify-content-center bg-light py-5",children:[e.thumbnailUrl&&t("img",{className:"img-fluid w-100 d-block","data-region":"cover-image",src:e.thumbnailUrl,alt:"",referrerPolicy:"strict-origin-when-cross-origin"}),a||b?t("button",{type:"button",className:"btn btn-primary btn-icon btn-lg","data-region":"launch","data-action":a?"open-modal":"launch-inline","aria-label":s,title:s,onClick:M,children:d}):t("a",{className:"btn btn-primary btn-icon btn-lg","data-region":"launch","data-action":"launch",href:e.goUrl,target:"_blank",rel:"noopener noreferrer","aria-label":e.primaryLabel,title:e.primaryLabel,children:d})]}),h&&t(N,{title:e.name,large:!0,onClose:()=>i(!1),children:t("div",{className:"mod-smarturl","data-region":"dialog-content",children:c(!1)})})]})};var k=w;export{k as default};
