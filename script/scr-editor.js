import { state } from "./modules/scr-state.js";
import { loadBranch } from "./modules/scr-load-branch.js";
import { actions } from "./modules/scr-actions.js";

// init state
state.init();

// initial load
loadBranch(state.storyId, state.branchId);


// manage branch changes
document.addEventListener("branchChanged", () => {
  loadBranch(state.storyId, state.branchId);
});


// button actions
document.addEventListener("click", (e) => {
  const button = e.target.closest("[data-action]");
  if (!button) return;

  const action = button.dataset.action;

  if (actions[action]) {
    actions[action](button, state);
  }
});


// browser navigation
window.addEventListener("popstate", (e) => {
  const branchId =
    e.state?.branchId ||
    new URL(window.location).searchParams.get("branch");

  if (branchId) {
    state.branchId = branchId;
    loadBranch(state.storyId, state.branchId);
  }
});