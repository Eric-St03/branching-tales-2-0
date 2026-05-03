import { dispatch } from "./dispatch.js";
import { getPrevBranchId, getNextBranchId } from "./navigation.js";
import { setActiveTool, enableTileInsertMode, enableTileEditMode } from './edit.js';
import { showModalDialog, changeModalContent, closeModalDialog } from './modal.js';
import { saveStoryName, saveBranchName, saveBranchBackground, saveBranchTileSize, saveBranchOrientation, saveBranchFullscreen } from './settings.js';
import { addBranch, deleteBranch } from "./branches.js";
import { scrollToStartTile,	scrollToPreviousTile, scrollToNextTile, scrollToEndTile } from "./tiles.js";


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

	// tool selection
	setToolCursor: (el, state) => {
		state.setTool("cursor");
		setActiveTool(el);
		enableTileEditMode();
	},
	
	setToolImage: (el, state) => {
		state.setTool("image");
		setActiveTool(el);
	},
	
	setToolText: (el, state) => {
		state.setTool("text");
		setActiveTool(el);
	},
	
	setToolVideo: (el, state) => {
		state.setTool("video");
		setActiveTool(el);
	},
	
	setToolAudio: (el, state) => {
		state.setTool("audio");
		setActiveTool(el);
	},
	
	setToolLink: (el, state) => {
		state.setTool("link");
		setActiveTool(el);
	},

	setToolCanvasTile: (el, state) => {
		state.setTool("canvasTile");
		setActiveTool(el);
		enableTileInsertMode("canvasTile");
	},
	
	setToolTextTile: (el, state) => {
		state.setTool("textTile");
		setActiveTool(el);
		enableTileInsertMode("textTile");
	},
	
	setToolBlankTile: (el, state) => {
		state.setTool("blankTile");
		setActiveTool(el);
		enableTileInsertMode("blankTile");
	},
	
	// modals 
	openModal: () => {
		showModalDialog(modal, "modal-small");
	},

	closeModal: () => {
		closeModalDialog("modal-small");
	},

	openSettings: () => {
		showModalDialog("settings", "modal-large");
	},

	closeSettings: () => {
		closeModalDialog("modal-large");
	},

	openBranchSettings: () => {
		changeModalContent("settings", "modal-large", "branch");
	},

	openStorySettings: () => {
		changeModalContent("settings", "modal-large", "story");
	},

	// note to me: store branch functions in a branch.js file for cleaner structure
	// edit story actions
	addBranch: async (el, state) => {
		addBranch(el, state);
	},
	
	deleteBranch: async (el, state) => {
		deleteBranch(el, state);
		
	},

	// settings
	saveStoryName: async () => {
		saveStoryName();
	},

	saveBranchName: async () => {
		saveBranchName();
	},

	saveBranchBackground: async () => {
		saveBranchBackground();
	},

	saveBranchTileSize: async () => {
		saveBranchTileSize();
	},

	saveBranchOrientation: async (el) => {
		saveBranchOrientation(el);
	},
	
	saveBranchFullscreen: async (el) => {
		saveBranchFullscreen(el);
	}
};