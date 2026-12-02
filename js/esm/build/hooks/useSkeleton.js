import{useEffect as u,useRef as i,useState as c}from"react";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * @module     mod_smarturl/hooks/useSkeleton
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const w=300,a=300,m=t=>{const[e,o]=c(!1),n=i(0);return u(()=>{if(t&&e)return;if(t){const s=window.setTimeout(()=>{n.current=Date.now(),o(!0)},w);return()=>window.clearTimeout(s)}if(!e)return;const r=window.setTimeout(()=>o(!1),Math.max(0,n.current+a-Date.now()));return()=>window.clearTimeout(r)},[t,e]),e};export{m as useSkeleton};
