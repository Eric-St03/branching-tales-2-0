import { api } from "./scr-api.js";

export const actions = {
	preview: (el, state) => {
		const url = `view-prototype.php?story=${state.storyId}&branch=${state.branchId}`;
		window.open(url, "_blank");
	},
  
	previousBranch: async (el, state) => {
		const newBranchId = parseInt(state.branchId) - 1;

		if (newBranchId < 1) return; // optional safety

		const exists = await api.branchExists(state.storyId, newBranchId);

		if (!exists) {
			console.warn("No previous branch");
			return;
		}

		state.setBranch(newBranchId);
	},

	nextBranch: async (el, state) => {
		const newBranchId = parseInt(state.branchId) + 1;

		const exists = await api.branchExists(state.storyId, newBranchId);

		if (!exists) {
			console.warn("No next branch");
			return;
		}

		state.setBranch(newBranchId);
		}
};