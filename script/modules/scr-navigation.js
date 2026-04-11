let branchIds = [];
let branchList = [];

export function setBranchList(list) {
	branchIds = list.map(Number);
}

export function getCurrentIndex(branchId) {
	return branchIds.indexOf(Number(branchId));
}

export function hasPrev(branchId) {
	return getCurrentIndex(branchId) > 0;
}

export function hasNext(branchId) {
	return getCurrentIndex(branchId) < branchIds.length - 1;
}

export function getPrevBranchId(branchId) {
	const i = getCurrentIndex(branchId);
	return i > 0 ? branchIds[i - 1] : null;
}

export function getNextBranchId(branchId) {
	const i = getCurrentIndex(branchId);
	return (i >= 0 && i < branchIds.length - 1)
		? branchIds[i + 1]
		: null;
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
        branchEl.textContent = branch.branchId + ". " + branch.branchName;
        
        branchListEl.appendChild(branchEl);
    });
    
    updateCurrentBranchName(currentId)

}

export function updateCurrentBranchName(currentId) {
    let currentName = getBranchName(currentId);    

    const el = document.getElementById("current-branch-name");
    if (el && currentId && currentName) {
        el.textContent = currentId + ". " + currentName;
    }
}