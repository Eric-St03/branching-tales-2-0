import { state } from "./state.js";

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
		changeModalContent(modal, modalType, "branch")
	} else {
		await populateModalContent(modal);
	}

	dialog.classList.remove("loading");
  
	if (typeof dialog.showModal === 'function') {
	  	dialog.showModal();
		body.classList.add("modal-open");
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
	
	const res = await fetch("./api/branch/data.php", {
		method: "POST",
		headers: {"Content-Type": "application/json"},
		body: JSON.stringify({
			storyId: state.storyId,
			branchId: state.branchId
		})
	});

	const data = await res.json();
	if (!data.success) return;

	const branch = data.branch;

	document.getElementById("branch-name").value = branch.branchName || "";
	document.getElementById("branch-background").value = branch.branchBackground || "";
	document.getElementById("branch-orientation").value = branch.branchOrientation || "vertical";
	document.getElementById("branch-fullscreen").checked = !!branch.branchFullscreen;
	document.getElementById("branch-max-width").value = branch.branchTileSize || 960;
}

async function populateStorySettings() {
	
	const res = await fetch("./api/story/data.php", {
		method: "POST",
		headers: {"Content-Type": "application/json"},
		body: JSON.stringify({
			storyId: state.storyId
		})
	});

	const data = await res.json();
	if (!data.success) return;

	const story = data.story;

	document.getElementById("story-name").value = story.storyName || "";
}