import { state } from "./modules/scr-state.js";
import { loadBranch } from "./modules/scr-load-branch.js";

// init state
state.init();

// initial load
loadBranch(state.storyId, state.branchId);


// manage branch changes
document.addEventListener("branchChanged", () => {
  loadBranch(state.storyId, state.branchId);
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