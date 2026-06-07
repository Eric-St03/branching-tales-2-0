import { state } from "./state.js";
import { dispatch } from "./dispatch.js";

export async function deleteObject(el, type) {

	const tileId = el.closest('[data-tile-id]').dataset.tileId;
	const branch = document.querySelector(".branch-container");
	const tile = branch.querySelector('[data-tile-id="' + tileId + '"]');

	let objectId;
	let object;

	if (type == "object") {
		objectId = el.closest('[data-object-id]').dataset.objectId;
		object = tile.querySelector('[data-object-id="' + objectId + '"]');
	

	} else if(type == "link") {
		objectId = el.closest('[data-link-id]').dataset.linkId;
		object = tile.querySelector('[data-link-id="' + objectId + '"]');

		console.log(objectId);
		console.log(object);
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
			objectId: objectId
        }
    });

	
	if (!result || !result.success) return;
	
	object.remove();

}