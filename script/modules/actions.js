import { state } from "./state.js";
import { getPrevBranchId, getNextBranchId, preview, openStory, closeStory } from "./navigation.js";
import { setActiveTool, enableTileInsertMode, enableTileEditMode, enableAddElementMode, showEditElementModal, toggleAdvancedDropdown } from './edit.js';
import { showModalDialog, changeModalContent, closeModalDialog, positionModal } from './modal.js';
import { saveStoryName, saveBranchName, saveBranchBackground, saveBranchTileSize, saveBranchOrientation, saveBranchFullscreen } from './settings.js';
import { addBranch, deleteBranch } from "./branches.js";
import { createTile, moveTile, deleteTile, scrollToStartTile,	scrollToPreviousTile, scrollToNextTile, scrollToEndTile } from "./tiles.js";
import { changeObjectOrder, addElement, deleteObject, updateElement } from "./objects.js";
import { createStory, importStory, deleteStory } from "./story-list.js";


export const actions = {
	preview: (el) => {
		preview(el);
	},

	open: (el) => {
		openStory(el);
	},

	close: () => {
		closeStory();
	},

	newStory: () => {
		createStory();
	},

	importStory: () => {
		importStory();
	},
	
	exportStory: (el) => {
		let storyId;
		if (state.storyId) {
			storyId = state.storyId;
		} else {
			storyId = el.closest("[data-story-id]").dataset.storyId;
		}
		window.location = `api/story/export.php?storyId=${storyId}`;
	},

	deleteStory: (el) => {
		deleteStory(el);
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
		enableAddElementMode();
	},
	
	setToolText: (el, state) => {
		state.setTool("text");
		setActiveTool(el);
		enableAddElementMode();
	},
	
	setToolVideo: (el, state) => {
		state.setTool("video");
		setActiveTool(el);
		enableAddElementMode();
	},
	
	setToolAudio: (el, state) => {
		state.setTool("audio");
		setActiveTool(el);
	},
	
	setToolLink: (el, state) => {
		state.setTool("link");
		setActiveTool(el);
		enableAddElementMode();
	},
	
	setToolNewTile: (el, state) => {
		state.setTool("newTile");
		setActiveTool(el);
		enableTileInsertMode("newTile");
	},
	
	// modals 
	openModal: () => {
		showModalDialog(modal, "modal-medium");
	},

	closeModal: () => {
		closeModalDialog("modal-medium");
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
	openTileSettings: (el) => {
		positionModal(el)
		showModalDialog("tile-settings", "modal-small");
	},

	openStoryListSettings: (el) => {
		positionModal(el, "list")
		showModalDialog("story-list-settings", "modal-small");
	},

	showImportModal: () => {
		showModalDialog("import-story", "modal-medium");
	},

	// edit story actions
	addBranch: async (el, state) => {
		addBranch(el, state);
	},
	
	deleteBranch: async (el, state) => {
		deleteBranch(el, state);
		
	},

	createCanvaskTile: async () => {
		createTile("canvas")
	},

	createBlankTile: async () => {
		createTile("blank")
	},

	createTextTile: async () => {
		createTile("text")
	},

	moveTileUp: (el) => {
		moveTile(el, "up");
	},

	moveTileDown: (el) => {
		moveTile(el, "down");
	},

	deleteTile: (el) => {
		deleteTile(el);
	},
	
	addImage: (el) => {
		addElement(el, "image");
	},

	addText: (el) => {
		addElement(el, "text");
	},

	addVideo: (el) => {
		addElement(el, "video");
	},

	addLink: (el) => {
		addElement(el, "link");
	},

	editObject: (el) => {
		showEditElementModal(el, "image");
	},

	editLink: (el) => {
		showEditElementModal(el, "link");
	},

	updateImage: (el) => {
		updateElement(el, "image");
	},
	
	updateText: (el) => {
		updateElement(el, "text");
	},
	
	updateLink: (el) => {
		updateElement(el, "link");
	},

	toggleAdvancedDropdown: (el) => {
		toggleAdvancedDropdown(el);
	},

	moveObjectUp: (el) => {
		changeObjectOrder(el, "up");
	},

	moveObjectDown: (el) => {
		changeObjectOrder(el, "down");
	},

	moveObjectToTop: (el) => {
		changeObjectOrder(el, "top");
	},

	moveObjectToBottom: (el) => {
		changeObjectOrder(el, "bottom");
	},

	deleteObject: (el) => {
		deleteObject(el, "object");
	},

	deleteLink: (el) => {
		deleteObject(el, "link");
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