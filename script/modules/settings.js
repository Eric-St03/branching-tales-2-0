import { state } from "./state.js";
import { dispatch } from "./dispatch.js";
import { reloadBranch } from "./load-branch.js";

// update story data

export async function saveStoryName() {

	const storyName = document.getElementById("story-name").value;

	const result = await dispatch({
		type: "SAVE_STORY_NAME",
		payload: {
			storyId: state.storyId,
			storyName: storyName
		}
	});
	
	if (!result) return;

	updateStoryName(storyName);
}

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

export async function saveBranchTileSize() {

	const branchTileSize = document.getElementById("branch-max-width").value;
	
	const result = await dispatch({
		type: "SAVE_BRANCH_TILE_SIZE",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			branchTileSize: branchTileSize
		}
	});
	
	if (!result) return;

	updateBranchTileSize(branchTileSize, result.crossWidthType);
}

export async function saveBranchOrientation(el) {

	const branchOrientation = el.value;
	
	const result = await dispatch({
		type: "SAVE_BRANCH_ORIENTATION",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			branchOrientation: branchOrientation
		}
	});
	
	if (!result) return;

	reloadBranch();
}

export async function saveBranchFullscreen(el) {

	const branchFullscreen = el.checked;
	
	const result = await dispatch({
		type: "SAVE_BRANCH_FULLSCREEN",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			branchFullscreen: branchFullscreen
		}
	});
	
	if (!result) return;

	reloadBranch();

}

// update ui / preview

export function updateStoryName(storyName) {
	const els = document.querySelectorAll(".story-name");

	if (!els.length || storyName == null ) return;

	els.forEach(el => {
		el.textContent = storyName;
	});
}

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


export function updateBranchTileSize(branchTileSize, crossWidthType, fullscreen) {
	const els = document.querySelectorAll(".tile");
	if (!els.length || crossWidthType == null || branchTileSize == null) return;
  
	let size;

	if (fullscreen) size = branchTileSize + "%";
	else size = branchTileSize + "px";
  
	const map = { "max-width": "maxWidth", "width": "width", "height": "height" };
	const prop = map[crossWidthType];
  
	els.forEach(el => {
	  if (prop) el.style[prop] = size;
	  else el.style.setProperty(crossWidthType, size);
	});
  }
  