import { state } from "./state.js";
import { dispatch } from "./dispatch.js";

export function setActiveTool(el) {
  if (!(el instanceof Element)) return;
  const prev = document.querySelector('.tool.active-tool');
  if (prev && prev !== el) prev.classList.remove('active-tool');
  el.classList.add('active-tool');
}