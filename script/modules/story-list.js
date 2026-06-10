import { dispatch } from "./dispatch.js";
import { closeStory, openStory } from "./navigation.js";
import { state } from "./state.js";

export function createStoryListElement(story, i) {
	const listElement = document.createElement("div");
	listElement.classList.add("list-item");

	const listImage = document.createElement("div");
	listImage.classList.add("list-image");
	listImage.style.background = getRandomGradient(story.id);
	listImage.dataset.storyId = story.id;
	listImage.dataset.action = "openStory";
	
	const initials = story.name.substring(0, 2).toUpperCase();
	listImage.innerText = initials;

	const listNumber = document.createElement("span");
	listNumber.innerText = (i + 1) + ".";
	listNumber.classList.add("list-number");

	const storyName = document.createElement("h3");
	storyName.innerText = story.name;
	storyName.dataset.storyId = story.id;
	storyName.dataset.action = "open";

	const listButtons = document.createElement("div");
	listButtons.classList.add("list-buttons");

	const previewButton = document.createElement("button");
	previewButton.classList.add("tool");
	previewButton.dataset.storyId = story.id;
	previewButton.dataset.action = "preview";

	const previewImg = document.createElement("img");
	previewImg.src = "media/eye.svg";
	previewImg.alt = "Preview Story";

	const moreButton = document.createElement("button");
	moreButton.classList.add("tool");
	moreButton.dataset.storyId = story.id;
	moreButton.dataset.action = "openStoryListSettings";

	const moreImg = document.createElement("img");
	moreImg.src = "media/more.svg";
	moreImg.alt = "Show more options";

	previewButton.appendChild(previewImg);
	moreButton.appendChild(moreImg);

	listButtons.appendChild(previewButton);
	listButtons.appendChild(moreButton);

	listElement.appendChild(listNumber);
	listElement.appendChild(listImage);
	listElement.appendChild(storyName);
	listElement.appendChild(listButtons);

	return listElement;
}

function getRandomGradient(storyId) {
	const colors = generateColorsFromId(storyId);
	const [c1, c2, c3, c4] = colors;

	return `
		linear-gradient(0deg, rgba(232, 235, 226, 0.4), rgba(232, 235, 226, 0.4)),
		radial-gradient(circle at ${getPositionFromId(storyId, 0)}% ${getPositionFromId(storyId, 1)}%, ${c1} 0%, transparent 50%),
		radial-gradient(circle at ${getPositionFromId(storyId, 2)}% ${getPositionFromId(storyId, 3)}%, ${c2} 0%, transparent 50%),
		radial-gradient(circle at ${getPositionFromId(storyId, 4)}% ${getPositionFromId(storyId, 5)}%, ${c3} 0%, transparent 50%),
		linear-gradient(${getAngleFromId(storyId)}deg, ${c4}, ${c1})
	`;
}


function generateColorsFromId(storyId) {
	// Convert ID to a hash number for consistent color generation
	let hash = 0;
	for (let i = 0; i < storyId.length; i++) {
		hash = ((hash << 5) - hash) + storyId.charCodeAt(i);
		hash = hash & hash; // Convert to 32-bit integer
	}

	// Generate 4 colors from the hash
	const colors = [];
	for (let i = 0; i < 4; i++) {
		const hue = ((hash >> (i * 8)) & 0xff) % 360;
		const saturation = 70 + ((hash >> (i * 4)) & 0xf) % 30; // 70-100%
		const lightness = 50 + ((hash >> (i * 6)) & 0xf) % 20; // 50-70%
		colors.push(`hsl(${hue}, ${saturation}%, ${lightness}%)`);
	}

	return colors;
}

function getPositionFromId(storyId, index) {
	// Generate consistent positions based on ID
	let hash = 0;
	for (let i = 0; i < storyId.length; i++) {
		hash = ((hash << 5) - hash) + storyId.charCodeAt(i) + index;
		hash = hash & hash;
	}
	return 20 + (Math.abs(hash) % 60); // 20-80% range for better positioning
}

function getAngleFromId(storyId) {
	// Generate consistent angle based on ID
	let hash = 0;
	for (let i = 0; i < storyId.length; i++) {
		hash = ((hash << 5) - hash) + storyId.charCodeAt(i);
		hash = hash & hash;
	}
	return Math.abs(hash) % 360;
}

export async function createStory() {
	const name = prompt("Story name?");
	if (!name) return;

	const result = await dispatch({
		type: "CREATE_STORY",
		payload: {
			storyName: name
		}
	});
	
	if (!result || !result.success) return;

	

	state.storyId = result.storyId;
	state.branchId = result.branchId;
	
	openStory();
}


export async function importStory() {

	const input = document.getElementById("story-file");
	const file = input?.files?.[0];

	if (!file) {
		console.error("No file selected");
		return;
	}

	const formData = new FormData();
	formData.append("type", "IMPORT_STORY");
	formData.append("storyFile", file); // MUST match PHP

	console.log("IMPORT FILE:", file);

	const result = await dispatch(formData);

	if (!result || !result.success) return;

	state.storyId = result.storyId;

	openStory();
}

export async function deleteStory(el) {

	let storyId;
	if (state.storyId) {
		storyId = state.storyId;
	} else {
		storyId = el.closest("[data-story-id]").dataset.storyId;
	}
		  
	if (!confirm("Delete this story?")) return;
	
	const result = await dispatch({
		type: "DELETE_STORY",
		payload: {
			storyId: storyId
		}
	});
	
	if (!result || !result.success) return;
		
	closeStory();
}