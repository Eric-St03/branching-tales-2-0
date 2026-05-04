import { dispatch } from "./dispatch.js";
import { enableTileEditMode } from "./edit.js";

export async function addBranch(el, state) {
	const name = prompt("Branch name?");
	if (!name) return;
	
	const result = await dispatch({
		type: "CREATE_BRANCH",
		payload: {
			storyId: state.storyId,
			branchName: name
		}
	});
	
	if (!result) return;
	
	state.setBranch(result.branchId);
}

export async function deleteBranch(el, state) {
	const branchId = state.branchId;
		  
	if (!confirm("Delete this branch?")) return;
	
	const result = await dispatch({
		type: "DELETE_BRANCH",
		payload: {
			storyId: state.storyId,
			branchId: branchId
		}
	});
	
	if (!result || !result.success) {
		if (result?.error === "last_branch") {
			alert("You cannot delete the last branch.");
		}
		return;
	}
	
	if (result.nextBranchId) {
		state.setBranch(result.nextBranchId);
		if (state.activeTool == "cursor" || state.activeTool == null) {
			enableTileEditMode();
		}
	}
}