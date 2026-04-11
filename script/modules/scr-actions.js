import { api } from "./scr-api.js";
import {
    getPrevBranchId,
    getNextBranchId
} from "./scr-navigation.js";

import {
    scrollToStartTile,
    scrollToPreviousTile,
    scrollToNextTile,
    scrollToEndTile
} from "./scr-tiles.js";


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
        const id = Number(el.dataset.branchId);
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
    }
};