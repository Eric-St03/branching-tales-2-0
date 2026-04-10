import { api } from "./scr-api.js";
import {
    getPrevBranchId,
    getNextBranchId
} from "./scr-navigation.js";


export const actions = {
	preview: (el, state) => {
		const url = `view-prototype.php?story=${state.storyId}&branch=${state.branchId}`;
		window.open(url, "_blank");
	},
  
	previousBranch: (el, state) => {
        const prev = getPrevBranchId(state.branchId);
        if (!prev) return;

        state.setBranch(prev);
    },

    nextBranch: (el, state) => {
        const next = getNextBranchId(state.branchId);
        if (!next) return;

        state.setBranch(next);
    }
};