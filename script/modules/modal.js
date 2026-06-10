import { state, getStoryData, getBranchData } from "./state.js";
import { updateStoryName } from "./settings.js";

export async function showModalDialog(modal, modalType) {
	const body = document.getElementsByTagName("body")[0];
	const dialog = document.getElementById(modalType);
	const modalFile = "include/modal/" + modal + ".php";

	const res = await fetch(modalFile, { cache: 'no-store' });
	if (!res.ok) throw new Error(`Failed to load ${modal}: ${res.status}`);
  
	const modalContentElement = await res.text();
  
	dialog.innerHTML = modalContentElement;

	dialog.classList.add("loading");

	if (modalType == "modal-large") {
		const storyData = await getStoryData();
		updateStoryName(storyData["storyName"]);
		changeModalContent(modal, modalType, "branch")
	} else {
		await populateModalContent(modal);
	}

	dialog.classList.remove("loading");
  
	if (typeof dialog.showModal === 'function') {
	  	dialog.showModal();
		if (modalType != "modal-small") {
			body.classList.add("modal-open");
		}
	} 
}
  

export async function changeModalContent(modal, modalType, modalContent) {
	let dialog;
	let modalFile;
	let modalName = modalContent + "-" + modal;

	if (modalType == "modal-large") {

		dialog = document.getElementsByClassName("modal-content")[0];
		modalFile = "include/modal/" + modalName + ".php";

		const buttons = document.getElementById("settings-navigation").querySelectorAll('button.active');
		buttons.forEach(btn => btn.classList.remove('active'));

		document.getElementById(modalName + "-button").classList.add("active")
	} else {
		dialog = document.getElementById(modalType);
		modalFile = "include/modal/" + modalContent + ".php";
	}

	const res = await fetch(modalFile, { cache: 'no-store' });
	if (!res.ok) throw new Error(`Failed to load ${modal}: ${res.status}`);
  
	const modalContentElement = await res.text();
  
	dialog.innerHTML = modalContentElement;

	await populateModalContent(modalName);

}

export async function closeModalDialog(modalType) {
	const body = document.getElementsByTagName("body")[0];
	const dialog = document.getElementById(modalType);
  
	dialog.innerHTML = "";
  
	if (typeof dialog.showModal === 'function') {
	  	dialog.close();
		body.classList.remove("modal-open");
	} 
}


export function positionModal(el, target = "tile") {

	document.querySelectorAll("*").forEach(el => {
		if (el.style && el.style.anchorName === "--modal-small") {
			
			el.style.anchorName = "";
			
		}
	});
	
	const modal = document.getElementById("modal-small");

	if (target == "tile") {
		modal.dataset.tileId = el.closest(".tile").dataset.tileId;
	} else if (target == "list") {
		modal.dataset.storyId = el.dataset.storyId;
	}
	
	el.style.anchorName = "--modal-small";
}


// populate modal content

async function populateModalContent(modal) {
	switch (modal) {
		
		// settings
		case "branch-settings":
			await populateBranchSettings();
			break;
		
		case "story-settings":
			await populateStorySettings();
			break;
			
		}
	}
		
async function populateBranchSettings() {

	const branch = await getBranchData();

	document.getElementById("branch-name").value = branch.branchName || "";
	document.getElementById("branch-background").value = branch.branchBackground || "";
	document.getElementById("branch-orientation").value = branch.branchOrientation || "vertical";
	document.getElementById("branch-fullscreen").checked = !!branch.branchFullscreen;
	document.getElementById("branch-max-width").value = branch.branchTileSize || 960;
}

async function populateStorySettings() {

	const story = await getStoryData();

	document.getElementById("story-name").value = story.storyName || "";
}