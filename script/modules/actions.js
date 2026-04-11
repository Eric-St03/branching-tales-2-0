import { api } from "./api.js";
import { dispatch } from "./dispatch.js";
import {
	getPrevBranchId,
	getNextBranchId
} from "./navigation.js";

import {
	scrollToStartTile,
	scrollToPreviousTile,
	scrollToNextTile,
	scrollToEndTile
} from "./tiles.js";


export const actions = {
	preview: (el, state) => {
		const url = `view-prototype.php?story=${state.storyId}&branch=${state.branchId}`;
		window.open(url, "_blank");
	},

	// branch navigation  
	previousBranch: (el, state) => {
		const prev = getPrevBranchId(state.branchId);
		if (!prev) return;

		state.setBranch(prev);
	},

	nextBranch: (el, state) => {
		const next = getNextBranchId(state.branchId);
		if (!next) return;

		state.setBranch(next);
	},

	switchBranch: (el, state) => {
		const id = String(el.dataset.branchId);
		if (!id) return;

		state.setBranch(id);
	},

	// scroll navigation
	scrollToStartTile: () => {
		scrollToStartTile();
	},

	scrollToPreviousTile: () => {
		scrollToPreviousTile();
	},

	scrollToNextTile: () => {
		scrollToNextTile();
	},

	scrollToEndTile: () => {
		scrollToEndTile();
	},

	// edit story actions
	addBranch: async (el, state) => {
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
	},

	deleteBranch: async (el, state) => {
		const branchId = state.branchId;
	  
		if (!confirm("Delete this branch?")) return;
	  
		const result = await dispatch({
		  type: "DELETE_BRANCH",
		  payload: {
			storyId: state.storyId,
			branchId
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
			location.reload(); // keep it simple for now
		}
	  }
};