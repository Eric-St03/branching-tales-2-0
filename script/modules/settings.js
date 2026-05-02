import { state } from "./state.js";
import { dispatch } from "./dispatch.js";

export async function saveBranchName() {

	const branchName = document.getElementById("branch-name").value;
	
	const result = await dispatch({
		type: "SAVE_BRANCH_NAME",
		payload: {
			storyId: state.storyId,
			branchId: branchId,
			branchName: branchName
		}
	});
	
	if (!result) return;

	updateBranchName(branchName);
}

export function updateBranchName(branchName) {
	const el = document.getElementById("current-branch-name");
    if (el && branchName) {
        el.textContent = branchName;
    }
}