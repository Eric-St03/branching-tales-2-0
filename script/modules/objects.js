import { state } from "./state.js";
import { dispatch } from "./dispatch.js";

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