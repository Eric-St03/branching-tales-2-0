import { loadBranch } from "./modules/scr-load-branch.js";

const url = new URL(window.location);

const storyId = url.searchParams.get("story") || window.storyId;
const branchId = url.searchParams.get("branch") || window.branchId;

// initial load
loadBranch(storyId, branchId);

// branch navigation
document.addEventListener('click', e => {
    const link = e.target.closest('.link[data-branch]');
    if (!link) return;

    const newBranchId = link.dataset.branch;

    // update URL
    const url = new URL(window.location);
    url.searchParams.set('branch', newBranchId);
    history.pushState({ branchId: newBranchId }, '', url);

    loadBranch(storyId, newBranchId);
});

// browser navigation
window.addEventListener('popstate', e => {
    const branchId = e.state?.branchId 
        ?? new URL(window.location).searchParams.get('branch');

    if (branchId) loadBranch(storyId, branchId);
});