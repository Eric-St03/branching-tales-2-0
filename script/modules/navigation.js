import { getStoryData, state } from "./state.js";
import { updateBranchName } from "./settings.js";

let branchIds = [];
let branchList = [];

export function setBranchList(list) {
  branchIds = Array.from(list, String);
}

export function getCurrentIndex(branchId) {
  return branchIds.indexOf(String(branchId));
}

export function hasPrev(branchId) {
  return getCurrentIndex(branchId) > 0;
}

export function hasNext(branchId) {
  const i = getCurrentIndex(branchId);
  return i >= 0 && i < branchIds.length - 1;
}

export function getPrevBranchId(branchId) {
  const i = getCurrentIndex(branchId);
  return i > 0 ? branchIds[i - 1] : null;
}

export function getNextBranchId(branchId) {
  const i = getCurrentIndex(branchId);
  return i >= 0 && i < branchIds.length - 1 ? branchIds[i + 1] : null;
}

export function getBranchName(currentId) {
  for (const branch of branchList) {
    if (branch.branchId == currentId) return branch.branchName;
  }
  return undefined;
}

export function renderBranchDropdown(branches, currentId) {
    branchList = branches;
    const branchListEl = document.getElementById("branch-list");
    const dropDown = document.getElementById("branch-dropdown");
    if (!branchListEl) return;

    branchListEl.innerHTML = "";

    branches.forEach(branch => {
        const branchEl = document.createElement("button");
        branchEl.type = "button";
        branchEl.dataset.action = "switchBranch";
        branchEl.dataset.branchId = branch.branchId;
        branchEl.popoverTargetElement = dropDown;
        branchEl.popoverTargetAction = "hide";
        branchEl.textContent = branch.branchName;
        
        branchListEl.appendChild(branchEl);
    });
    
    updateCurrentBranchName(currentId)

}

export function updateCurrentBranchName(currentId) {
    let currentName = getBranchName(currentId);    
    updateBranchName(currentName);
}

export async function preview(el) {
  let url;
  if (state.storyId && state.branchId) {
    url = `view-prototype.php?story=${state.storyId}&branch=${state.branchId}`;
  }  else if (el) {
    const storyId = el.closest("[data-story-id]").dataset.storyId;
    console.log(storyId);
    
    const storyData = await getStoryData(storyId);
    const branchId = Object.keys(storyData.branches[0])[0];
    url = `view-prototype.php?story=${storyId}&branch=${branchId}`;
  } else {
    return;
  }
  window.open(url, "_blank");
}

export async function openStory(el) {
  let url;
  if (state.storyId && state.branchId) {
    url = `edit-prototype.php?story=${state.storyId}&branch=${state.branchId}`;
  }  else if (el) {
    const storyId = el.closest("[data-story-id]").dataset.storyId;
    console.log(storyId);
    
    const storyData = await getStoryData(storyId);
    const branchId = Object.keys(storyData.branches[0])[0];
    url = `edit-prototype.php?story=${storyId}&branch=${branchId}`;
  } else {
    return;
  }
  window.open(url, "_self");
}

export async function closeStory() {
  window.open("stories.php", "_self");
}