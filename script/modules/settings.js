import { state } from "./state.js";
import { dispatch } from "./dispatch.js";

// update story data

export async function saveBranchName() {

	const branchName = document.getElementById("branch-name").value;
	
	const result = await dispatch({
		type: "SAVE_BRANCH_NAME",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			branchName: branchName
		}
	});
	
	if (!result) return;

	updateBranchName(branchName);
}

export async function saveBranchBackground() {

	const branchBackground = document.getElementById("branch-background").value;
	
	const result = await dispatch({
		type: "SAVE_BRANCH_BACKGROUND",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			branchBackground: branchBackground
		}
	});
	
	if (!result) return;

	updateBranchBackground(branchBackground);
}

// update ui / preview

export function updateBranchName(branchName) {
	const el = document.getElementById("current-branch-name");
    if (el && branchName) {
        el.textContent = branchName;
    }
}

export function updateBranchBackground(branchBackground) {
	const el = document.querySelector(".branch-container");
	if (el && branchBackground) {
		el.style.background = branchBackground;
	}
}