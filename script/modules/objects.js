import { state } from "./state.js";
import { dispatch } from "./dispatch.js";
import { reloadBranch } from "./load-branch.js";
import { closeModalDialog } from "./modal.js";

export async function changeObjectOrder(el, position) {
	const tileId = el.closest('[data-tile-id]').dataset.tileId;
	const branch = document.querySelector(".branch-container");
	const tile = branch.querySelector('[data-tile-id="' + tileId + '"]');
	const objectId = el.closest('[data-object-id]').dataset.objectId;

	const allObjects = Array.from(tile.querySelectorAll('[data-object-id]'));
	const objectsWithZIndex = allObjects.map(obj => ({
		element: obj,
		id: obj.dataset.objectId,
		zIndex: parseInt(obj.style.zIndex) || 0
	})).sort((a, b) => a.zIndex - b.zIndex);

	
	const currentPositionIndex = objectsWithZIndex.findIndex(obj => obj.id === objectId);
	if (currentPositionIndex === -1) return;

	const totalObjects = objectsWithZIndex.length;
	let newPositionIndex = currentPositionIndex;

	switch (position) {
		case "up":
			newPositionIndex = Math.min(totalObjects - 1, currentPositionIndex + 1);
			break;
		case "top":
			newPositionIndex = totalObjects - 1;
			break;
		case "down":
			newPositionIndex = Math.max(0, currentPositionIndex - 1);
			break;
		case "bottom":
			newPositionIndex = 0;
			break;
	}

	if (newPositionIndex === currentPositionIndex) return;

	const result = await dispatch({
		type: "CHANGE_OBJECT_ORDER",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			tileId: tileId,
			objectId: objectId,
			position: position
		}
	});

	if (!result || !result.success) return;

	const movedObject = objectsWithZIndex.splice(currentPositionIndex, 1)[0];
	objectsWithZIndex.splice(newPositionIndex, 0, movedObject);

	objectsWithZIndex.forEach((obj, index) => {
		obj.element.style.zIndex = index + 1;
	});
}

export async function addElement(el, elementType) {

	const modal = el.closest('[data-tile-id]');
	
	const tileId = modal.dataset.tileId;
	const left = modal.dataset.left;
	const top = modal.dataset.top;
	const width = modal.dataset.width;
	const height = modal.dataset.height;

	const formData = await getUpdatedElementData(elementType);

	formData.append("type", "ADD_ELEMENT");

	formData.append("storyId", state.storyId);
	formData.append("branchId", state.branchId);
	formData.append("tileId", tileId);
	formData.append("elementType", elementType);
	formData.append("left", left);
	formData.append("top", top);
	formData.append("width", width);
	formData.append("height", height);

	const result = await dispatch(formData);

	if (!result || !result.success) return;
	
	reloadBranch()

	closeModalDialog("modal-medium")
}

export async function deleteObject(el, type) {

	const tileId = el.closest('[data-tile-id]').dataset.tileId;
	const branch = document.querySelector(".branch-container");
	const tile = branch.querySelector('[data-tile-id="' + tileId + '"]');

	let elementId;
	let element;

	if (type == "object") {
		elementId = el.closest('[data-object-id]').dataset.objectId;
		element = tile.querySelector('[data-object-id="' + elementId + '"]');

	} else if(type == "link") {
		elementId = el.closest('[data-link-id]').dataset.linkId;
		element = tile.querySelector('[data-link-id="' + elementId + '"]');

	} else {
		return;
	}

	if (!confirm("Delete this object?")) return;

	const result = await dispatch({
		type: "DELETE_OBJECT",
		payload: {
			storyId: state.storyId,
			branchId: state.branchId,
			tileId: tileId,
			type: type,
			elementId: elementId
        }
    });

	
	if (!result || !result.success) return;
	
	element.remove();

}

export async function updateElement(el, elementType) {

	const { tileId, elementId } = resolveTileAndObject(el, elementType);

	const formData = await getUpdatedElementData(elementType);

	formData.append("type", "UPDATE_ELEMENT");

	formData.append("storyId", state.storyId);
	formData.append("branchId", state.branchId);
	formData.append("tileId", tileId);
	formData.append("elementId", elementId);
	formData.append("elementType", elementType);

	const result = await dispatch(formData);

	if (!result || !result.success) return;
	
	reloadBranch()

	closeModalDialog("modal-medium")
	
}


function getUpdatedElementData(elementType) {

	const formData = new FormData();

	if (elementType == "image") {
		const files = Array.from(document.getElementById("image-file").files);

		files.forEach(file => {
			formData.append("files[]", file);
		});
		
	} else if (elementType == "text") {
		formData.append(
			"text",
			document.getElementById("text-content").value
		);
	} else if (elementType == "video") {
		formData.append(
			"videoContent",
			document.getElementById("video-content").value
		);
		formData.append(
			"fullscreen",
			document.getElementById("fullscreen").value
		);
	}

	if (elementType == "image" || elementType == "text") {
		formData.append(
			"custom-css",
			document.getElementById("custom-css").value
		);
	} else if (elementType == "link") {
		formData.append(
			"linkContent",
			document.getElementById("link-content").value
		);
		formData.append(
			"linkText",
			document.getElementById("link-text").value
		);
		formData.append(
			"linkTarget",
			document.getElementById("link-target").value
		);
	}



	return formData;
}

export function resolveTileAndObject(el, elementType = "image") {
	const tileEl = el.closest('[data-tile-id]');
	if (!tileEl) return {};
	const tileId = tileEl.dataset.tileId;
	const branch = document.querySelector('.branch-container');
	const tile = branch?.querySelector(`[data-tile-id="${tileId}"]`);

	let elementId;
	let element;

	if (elementType == "image" || elementType == "text") {
		const objEl = el.closest('[data-object-id]');
		elementId = objEl?.dataset.objectId;
		element = tile?.querySelector(`[data-object-id="${elementId}"]`);
	} else if (elementType == "link") {
		const linkEl = el.closest('[data-link-id]');
		elementId = linkEl?.dataset.linkId;
		element = tile?.querySelector(`[data-link-id="${elementId}"]`);
	} else {
		return;
	}
	
	return { tileId, tile, elementId, element };
}